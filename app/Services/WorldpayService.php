<?php

namespace App\Services;

use App\Models\Restaurant;
use App\Models\WorldpayPaymentLog;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class WorldpayService
{
    /**
     * Get Authentication URL based on environment config
     */
    protected function getAuthUrl(): string
    {
        return config('services.worldpay.auth_url', 'https://sandbox.auth.paymentsapi.io');
    }

    /**
     * Get REST API URL based on environment config
     */
    protected function getApiUrl(): string
    {
        return config('services.worldpay.api_url', 'https://sandbox.rest.paymentsapi.io');
    }

    /**
     * Record API Call Log into Database for Audit Trail
     */
    public function recordLog(array $data): void
    {
        try {
            $requestPayload = $data['request_payload'] ?? null;
            if (is_array($requestPayload)) {
                if (isset($requestPayload['Password'])) {
                    $requestPayload['Password'] = '******';
                }
                if (isset($requestPayload['Username'])) {
                    $requestPayload['Username'] = substr($requestPayload['Username'], 0, 3) . '***';
                }
            }

            $headers = $data['request_headers'] ?? [];
            $sanitizedHeaders = [];
            foreach ($headers as $header) {
                if (is_string($header) && str_contains(strtolower($header), 'authorization')) {
                    $sanitizedHeaders[] = 'Authorization: Bearer ***MASKED***';
                } else {
                    $sanitizedHeaders[] = $header;
                }
            }

            $responsePayload = $data['response_payload'] ?? null;
            if (is_string($responsePayload)) {
                $decoded = json_decode($responsePayload, true);
                $responsePayload = ($decoded !== null) ? $decoded : ['raw' => $responsePayload];
            }

            WorldpayPaymentLog::create([
                'restaurant_id'     => $data['restaurant_id'] ?? null,
                'payment_id'        => $data['payment_id'] ?? null,
                'order_id'          => $data['order_id'] ?? null,
                'reference'         => $data['reference'] ?? null,
                'action'            => $data['action'],
                'endpoint_url'      => $data['endpoint_url'],
                'http_method'       => $data['http_method'] ?? 'POST',
                'http_status_code'  => $data['http_status_code'] ?? null,
                'request_headers'   => $sanitizedHeaders,
                'request_payload'   => $requestPayload,
                'response_payload'  => $responsePayload,
                'error_message'     => $data['error_message'] ?? null,
                'ip_address'        => request()->ip(),
                'execution_time_ms' => $data['execution_time_ms'] ?? null,
            ]);
        } catch (\Throwable $e) {
            Log::error('Worldpay Audit Log Save Error: ' . $e->getMessage());
        }
    }

    /**
     * Send Worldpay HTTP API request with unified audit logging and error handling.
     */
    protected function sendRequest(
        string $method,
        string $url,
        array $headers,
        ?array $payload,
        array $logMeta,
        string $connectionErrPrefix,
        string $httpErrLogLabel,
        string $httpErrMsgPrefix,
        string $auditErrPrefix,
        bool $requireExact200 = false
    ): string {
        $startTime = microtime(true);
        $logHeaders = [];
        foreach ($headers as $key => $value) {
            $logHeaders[] = "{$key}: {$value}";
        }

        try {
            $client = Http::withHeaders($headers)->timeout(30);
            $response = strtoupper($method) === 'GET'
                ? $client->get($url)
                : $client->asJson()->post($url, $payload ?? []);
        } catch (\Throwable $e) {
            $executionTimeMs = (int) round((microtime(true) - $startTime) * 1000);

            $this->recordLog(array_merge($logMeta, [
                'endpoint_url'      => $url,
                'http_method'       => strtoupper($method),
                'http_status_code'  => 0,
                'request_headers'   => $logHeaders,
                'request_payload'   => $payload,
                'response_payload'  => null,
                'error_message'     => 'HTTP Error: ' . $e->getMessage(),
                'execution_time_ms' => $executionTimeMs,
            ]));

            throw new \Exception($connectionErrPrefix . ': ' . $e->getMessage());
        }

        $status = $response->status();
        $body = $response->body();
        $executionTimeMs = (int) round((microtime(true) - $startTime) * 1000);
        $failed = $requireExact200 ? ($status !== 200) : ($status < 200 || $status >= 300);

        $this->recordLog(array_merge($logMeta, [
            'endpoint_url'      => $url,
            'http_method'       => strtoupper($method),
            'http_status_code'  => $status,
            'request_headers'   => $logHeaders,
            'request_payload'   => $payload,
            'response_payload'  => $body,
            'error_message'     => $failed ? "{$auditErrPrefix} (Status {$status})" : null,
            'execution_time_ms' => $executionTimeMs,
        ]));

        if ($failed) {
            Log::error($httpErrLogLabel, ['status' => $status, 'response' => $body]);
            throw new \Exception("{$httpErrMsgPrefix} (Status {$status}): " . $body);
        }

        return $body;
    }

    /**
     * Login to Worldpay & cache token for 3500 seconds (~1 hour)
     * If $restaurant is provided and has credentials, authenticates with restaurant credentials.
     * Otherwise, authenticates using HYST Platform master credentials from config/services.php (.env).
     */
    public function login(?Restaurant $restaurant = null): string
    {
        $isPlatform = ($restaurant === null || empty($restaurant->worldpay_username));
        $cacheKey = $isPlatform ? 'worldpay_token_platform' : ('worldpay_token_' . $restaurant->id);

        return Cache::remember($cacheKey, 3500, function () use ($restaurant, $isPlatform) {
            $authUrl = $this->getAuthUrl() . '/login';

            $headers = [
                'Content-Type' => 'application/json',
                'Accept'       => 'application/json',
            ];

            $username = $isPlatform
                ? config('services.worldpay.platform_username')
                : $restaurant->worldpay_username;

            $password = $isPlatform
                ? config('services.worldpay.platform_password')
                : $restaurant->worldpay_password;

            if (empty($username) || empty($password)) {
                $err = $isPlatform
                    ? "HYST Platform Worldpay credentials missing in .env (HYST_WORLDPAY_USERNAME / HYST_WORLDPAY_PASSWORD)."
                    : "Worldpay credentials missing for restaurant #{$restaurant->id}.";
                throw new \Exception($err);
            }

            $payload = [
                'Username' => $username,
                'Password' => $password,
            ];

            $response = $this->sendRequest(
                'POST',
                $authUrl,
                $headers,
                $payload,
                [
                    'restaurant_id' => $restaurant?->id ?? null,
                    'action'        => 'LOGIN',
                ],
                'Worldpay Auth Connection Error',
                'Worldpay Login Failed',
                'Worldpay Authentication Failed',
                'Authentication Failed',
                true
            );

            $data = json_decode($response, true);

            if (empty($data['access_token'])) {
                throw new \Exception("Worldpay Auth Token Missing in Response.");
            }

            return $data['access_token'];
        });
    }

    /**
     * Dedicated Platform Login helper using HYST credentials
     */
    public function loginPlatform(): string
    {
        return $this->login(null);
    }

    /**
     * Generate Hosted Payment Page Token
     * If $restaurant is provided and not in platform mode, uses restaurant's business ID.
     * Otherwise, uses HYST platform master business ID from .env (e.g. 24785).
     */
    public function generateHostedPayment(
        ?Restaurant $restaurant,
        string $accessToken,
        array $data
    ): array {
        $isPlatform = ($restaurant === null || !empty($data['is_platform']));
        $businessId = ($restaurant && !empty($restaurant->worldpay_business_id) && !$isPlatform)
            ? $restaurant->worldpay_business_id
            : config('services.worldpay.platform_business_id', 24785);

        $apiUrl = $this->getApiUrl() . "/businesses/{$businessId}/services/tokens/hpp/";

        $country = !empty($data['country']) ? $data['country'] : 'GB';
        $postcode = !empty($data['postcode']) ? $data['postcode'] : 'SW1A 1AA';
        $suburb = !empty($data['suburb']) ? $data['suburb'] : (!empty($data['city']) ? $data['city'] : 'London');
        $state = !empty($data['state']) ? $data['state'] : 'Greater London';

        if (!empty($data['disbursements']) && is_array($data['disbursements'])) {
            $disbursements = $data['disbursements'];
        } elseif ($isPlatform) {
            $disbursements = [];
        } else {
            $isDineIn   = ($data['order_type'] ?? '') === 'dine_in';
            $isTakeaway = ($data['order_type'] ?? '') === 'takeaway';
            $isDelivery = ($data['order_type'] ?? '') === 'delivery';
            $deliveryCharge = ($isDineIn || $isTakeaway) ? 0.0 : (float) ($data['delivery_charge'] ?? 0);
            $platformCharge = (float) ($data['platform_charge'] ?? 0);
            $serviceCharge  = (float) ($data['service_charge'] ?? 0);
            $hystCharge     = $isDineIn ? 0.0 : (float) ($data['hyst_charge'] ?? 0);
            $productCharge  = (float) ($data['product_charge'] ?? 0);
            $extraCharge    = (float) ($data['extra_charge'] ?? 0);
            $miscFee        = ($isDineIn || $isTakeaway || $isDelivery) ? 0.20 : 0.0;

            $calculatedExtraAmount = $deliveryCharge + $platformCharge + $serviceCharge + $hystCharge + $productCharge + $extraCharge + $miscFee;

            if (isset($data['disbursement_amount'])) {
                $disbursementAmount = (float) $data['disbursement_amount'];
            } elseif ($calculatedExtraAmount > 0) {
                $disbursementAmount = $calculatedExtraAmount;
            } else {
                $disbursementAmount = (float) ($data['default_disbursement_amount'] ?? 2.25);
            }

            $businessIdDisb = $data['disbursement_business_id'] ?? $data['business_id'] ?? config('services.worldpay.platform_business_id', 24785);
            $type = $data['disbursement_type'] ?? 'MISC_FEE';

            $disbursements = [
                [
                    "BusinessId" => (int) $businessIdDisb,
                    "Type"       => $type,
                    "Amount"     => (float) $disbursementAmount,
                ]
            ];
        }
        $addressLine1 = Str::limit($data['address'] ?? '1 Main Street', 100, '');

        $transaction = [
            "ProcessType" => "COMPLETE",
            "Reference" => $data['reference'],
            "Description" => $data['description'] ?? 'Online Order',
            "Amount" => (float) $data['amount'],
            "ServiceDate" => now()->toIso8601String(),
        ];

        if (!empty($disbursements)) {
            $transaction["Disbursements"] = $disbursements;
        }

        $payload = [
            "ReturnUrl" => $data['return_url'] ?? route('payment.callback'),
            "CardAuthorizationType" => "RECURRING",
            "Template" => "Basic",
            "Transaction" => $transaction,
            "Payer" => [
                "SavePayer" => true,
                "UniqueReference" => "USER-" . $data['user_id'],
                "GroupReference" => "USER-" . $data['user_id'],
                "FamilyOrBusinessName" => $data['name'],
                "GivenName" => $data['name'],
                "Email" => $data['email'],
                "Phone" => $data['phone'] ?? '',
                "Mobile" => $data['phone'] ?? '',
                "Address" => [
                    "Line1" => $addressLine1,
                    "Line2" => null,
                    "Suburb" => $suburb,
                    "State" => $state,
                    "PostCode" => $postcode,
                    "Country" => $country,
                ],
            ],
            "Audit" => [
                "Username" => $data['name'],
                "UserIP" => request()->ip(),
            ],
        ];

        Log::info('Worldpay HPP Payload', $payload);

        $headers = [
            'Content-Type'  => 'application/json',
            'Accept'        => 'application/json',
            'Authorization' => 'Bearer ' . $accessToken,
        ];

        $response = $this->sendRequest(
            'POST',
            $apiUrl,
            $headers,
            $payload,
            [
                'restaurant_id' => $restaurant?->id ?? null,
                'payment_id'    => $data['payment_id'] ?? null,
                'order_id'      => $data['order_id'] ?? null,
                'reference'     => $data['reference'],
                'action'        => 'GENERATE_HPP',
            ],
            'Worldpay HPP Error',
            'Worldpay HPP Generation Failed',
            'Worldpay HPP Generation Failed',
            'HPP Generation Failed'
        );

        return json_decode($response, true);
    }

    /**
     * Retrieve Hosted Payment Status
     */
    public function getHostedPaymentStatus(
        ?Restaurant $restaurant,
        string $accessToken,
        string $webPageToken,
        ?int $paymentId = null,
        ?int $orderId = null,
        bool $isPlatform = false
    ): array {
        $isPlatform = ($restaurant === null || $isPlatform);
        $businessId = ($restaurant && !empty($restaurant->worldpay_business_id) && !$isPlatform)
            ? $restaurant->worldpay_business_id
            : config('services.worldpay.platform_business_id', 24785);

        $apiUrl = $this->getApiUrl() . "/businesses/{$businessId}/services/tokens/{$webPageToken}";

        $headers = [
            'Authorization' => 'Bearer ' . $accessToken,
            'Accept'        => 'application/json',
        ];

        $response = $this->sendRequest(
            'GET',
            $apiUrl,
            $headers,
            null,
            [
                'restaurant_id' => $restaurant?->id ?? null,
                'payment_id'    => $paymentId,
                'order_id'      => $orderId,
                'reference'     => $webPageToken,
                'action'        => 'GET_HPP_STATUS',
            ],
            'Worldpay Status Check Error',
            'Worldpay Status Check Failed',
            'Worldpay Status Check Failed',
            'Status Check Failed'
        );

        return json_decode($response, true);
    }

    /**
     * Charge Saved Card for Payer (CIT)
     */
    public function chargeSavedCard(
        Restaurant $restaurant,
        string $accessToken,
        string $payerReference,
        array $data
    ): array {
        $apiUrl = $this->getApiUrl() . "/businesses/{$restaurant->worldpay_business_id}/payers/{$payerReference}/transactions/card";

        $payload = [
            "ProcessType" => "COMPLETE",
            "Reference" => $data['reference'],
            "Amount" => (float) $data['amount'],
            "Description" => $data['description'] ?? 'Online Order',
            "CardStorageType" => "CIT_PAYFAC_STORED",
            "ServiceDate" => now()->toIso8601String(),
            "Audit" => [
                "Username" => $data['name'],
                "UserIP" => request()->ip(),
            ],
        ];

        Log::info('Worldpay Saved Card Payload', [
            'payer_reference' => $payerReference,
            'payload' => $payload,
        ]);

        $headers = [
            'Content-Type'  => 'application/json',
            'Accept'        => 'application/json',
            'Authorization' => 'Bearer ' . $accessToken,
        ];

        $response = $this->sendRequest(
            'POST',
            $apiUrl,
            $headers,
            $payload,
            [
                'restaurant_id' => $restaurant->id,
                'payment_id'    => $data['payment_id'] ?? null,
                'order_id'      => $data['order_id'] ?? null,
                'reference'     => $data['reference'],
                'action'        => 'CHARGE_SAVED_CARD',
            ],
            'Worldpay Saved Card Error',
            'Worldpay Saved Card Charge Failed',
            'Worldpay Charge Failed',
            'Saved Card Charge Failed'
        );

        return json_decode($response, true);
    }

    /**
     * Finalize 3D Secure Saved Card Payment
     */
    public function finalize3DSavedCardPayment(
        Restaurant $restaurant,
        string $accessToken,
        string $redirectId,
        ?int $paymentId = null,
        ?int $orderId = null
    ): array {
        $apiUrl = $this->getApiUrl() . "/businesses/{$restaurant->worldpay_business_id}/transactions/saved-card-payments/finalize/{$redirectId}";

        $payload = [
            "Audit" => [
                "Username" => auth()->check() ? auth()->user()->name : "System",
                "UserIP" => request()->ip(),
            ],
        ];

        $headers = [
            'Content-Type'  => 'application/json',
            'Accept'        => 'application/json',
            'Authorization' => 'Bearer ' . $accessToken,
        ];

        $response = $this->sendRequest(
            'POST',
            $apiUrl,
            $headers,
            $payload,
            [
                'restaurant_id' => $restaurant->id,
                'payment_id'    => $paymentId,
                'order_id'      => $orderId,
                'reference'     => $redirectId,
                'action'        => 'FINALIZE_3D_SECURE',
            ],
            'Worldpay 3DS Finalize Error',
            'Worldpay 3DS Finalize Failed',
            'Worldpay 3DS Finalize Failed',
            '3DS Finalize Failed'
        );

        return json_decode($response, true);
    }

    /**
     * Refund Payment
     */
    public function refundPayment(
        Restaurant $restaurant,
        string $accessToken,
        string $transactionId,
        float $amount,
        string $paymentType,
        string $description = 'Order Refund',
        ?int $paymentId = null,
        ?int $orderId = null
    ): array {
        $endpoint = strtolower($paymentType) === 'card' ? 'card-payments' : 'bank-payments';
        $apiUrl = $this->getApiUrl() . "/businesses/{$restaurant->worldpay_business_id}/transactions/{$endpoint}/{$transactionId}/refunds";

        $refundRef = "REFUND-" . strtoupper(Str::random(10));

        $payload = [
            "Reference" => $refundRef,
            "Description" => $description,
            "Amount" => (float) $amount,
            "Audit" => [
                "Username" => auth()->check() ? auth()->user()->name : "Restaurant",
                "UserIP" => request()->ip(),
            ],
        ];

        $headers = [
            'Authorization' => 'Bearer ' . $accessToken,
            'Content-Type'  => 'application/json',
            'Accept'        => 'application/json',
        ];

        $response = $this->sendRequest(
            'POST',
            $apiUrl,
            $headers,
            $payload,
            [
                'restaurant_id' => $restaurant->id,
                'payment_id'    => $paymentId,
                'order_id'      => $orderId,
                'reference'     => $refundRef,
                'action'        => 'REFUND_PAYMENT',
            ],
            'Worldpay Refund Error',
            'Worldpay Refund Failed',
            'Worldpay Refund Failed',
            'Refund Failed'
        );

        return json_decode($response, true);
    }
}
