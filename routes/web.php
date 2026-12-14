<?php
use App\Http\Controllers\Auth\UsersController;
use App\Http\Controllers\Auth\SsoController;
use App\Http\Controllers\FCMController;
use App\Http\Controllers\Front\CartController;
use App\Http\Controllers\Front\OrderController;
use App\Http\Controllers\Front\PaymentController;
use App\Http\Controllers\Front\ProfileController as FrontProfileController;
// use App\Http\Controllers\PaymentController;

use App\Http\Controllers\RestaurantAdmin\ItemController;
use App\Http\Controllers\RestaurantAdmin\OfferController;
use App\Http\Controllers\Admin\PageVisitController;
use App\Http\Controllers\Admin\PaymentReportController;
use App\Http\Controllers\RestaurantAdmin\RestaurantPaymentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\UserRegisterController;
use App\Http\Controllers\Admin\VendorController;
use App\Http\Controllers\RestaurantAdmin\DashboardController as RestaurantDashboardController;
use App\Http\Controllers\RestaurantAdmin\OrderController as RestaurantOrderController;

use App\Http\Controllers\SitemapController;
use App\Http\Controllers\Front\CuisineController;
use App\Http\Controllers\Front\LocationController;
use App\Http\Controllers\Front\InfoPageController;
// use App\Http\Controllers\Front\MatchdayController;

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

Route::get('/robots.txt', function () {
    $path = public_path('robots.txt');
    return response()->file($path, ['Content-Type' => 'text/plain; charset=utf-8']);
});

Route::get('/llms.txt', function () {
    $path = public_path('llms.txt');
    return response()->file($path, ['Content-Type' => 'text/plain; charset=utf-8']);
});

// Primary Clean SEO Routes
Route::get('/restaurants', [HomeController::class, 'restaurants'])->name('front.restaurants');
Route::get('/restaurants/{slug}', [HomeController::class, 'restaurantProducts'])->name('front.restaurants.show');

Route::get('/cuisine', [CuisineController::class, 'index'])->name('front.cuisine.index');
Route::get('/cuisine/{slug}', [CuisineController::class, 'show'])->name('front.cuisine.show');

Route::get('/locations', [LocationController::class, 'index'])->name('front.location.index');
Route::get('/locations/{slug}', [LocationController::class, 'show'])->name('front.location.show');

Route::get('/about', [InfoPageController::class, 'about'])->name('front.about');
Route::get('/contact', [InfoPageController::class, 'contact'])->name('front.contact');

// Hyst Foodie Community & Circles
Route::get('/community', [\App\Http\Controllers\Front\CommunityController::class, 'index'])->name('front.community.index');
Route::get('/community/join/{code}', [\App\Http\Controllers\Front\CommunityController::class, 'showJoinModal'])->name('front.community.join');
Route::post('/community/join', [\App\Http\Controllers\Front\CommunityController::class, 'joinCommunity'])->name('front.community.join.submit');
Route::post('/community/posts', [\App\Http\Controllers\Front\CommunityController::class, 'storePost'])->name('front.community.post');
Route::post('/community/posts/{id}/like', [\App\Http\Controllers\Front\CommunityController::class, 'toggleLike'])->name('front.community.post.like');
Route::get('/community/restaurant/{id}/products', [\App\Http\Controllers\Front\CommunityController::class, 'getRestaurantProducts'])->name('front.community.restaurant.products');

Route::get('/offline', function () {
    return view('vendor.laravelpwa.offline');
})->name('laravelpwa.offline');
use App\Http\Controllers\RestaurantAdmin\ComplaintController as RestaurantComplaintController;
use App\Http\Controllers\Ambassador\CategoryController as AmbassadorCategoryController;
use App\Http\Controllers\Ambassador\ProductController as AmbassadorProductController;
use App\Http\Controllers\Ambassador\ProfileController as AmbassadorProfileController;


use App\Http\Controllers\RestaurantAdmin\ProfileController;
use App\Http\Controllers\Front\UserDashboardController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GiftCardController;
use App\Http\Controllers\Admin\MarketingBannerCategoryController;
use App\Http\Controllers\Admin\MarketingBannerController;
use App\Http\Controllers\RestaurantAdmin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\RestaurantController;
use App\Http\Controllers\Admin\OrdersController;
use App\Http\Controllers\Admin\ComplaintController as AdminComplaintController;
use App\Http\Controllers\RestaurantAdmin\ProductController as RestaurantProductController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\Front\MarketingBannerController as FrontMarketingBannerController;
use App\Http\Controllers\RestaurantAdmin\OrderOfferController;
use App\Http\Controllers\RestaurantInvoiceController;
use App\Http\Controllers\UserInvoiceController;
use Illuminate\Support\Facades\Artisan;

use App\Http\Controllers\Admin\TermsAndConditionController;
use App\Http\Controllers\Admin\PrivacyPolicyController;
use App\Http\Controllers\Admin\RestaurantCategoryController;
use App\Http\Controllers\Admin\RestaurantPolicyController;
use App\Http\Controllers\Admin\RestaurantRefundPolicyController;
use App\Http\Controllers\Admin\RestaurantTermsConditionController;
use App\Http\Controllers\Admin\GoogleDriveController;
use App\Http\Controllers\Admin\UberAdminController;
use App\Http\Controllers\RestaurantAdmin\PlatformOrderController;
use App\Http\Controllers\Api\PlatformWebhookController;

use App\Http\Controllers\NotificationController;
use App\Http\Controllers\RestaurantAdmin\RestaurantBannerController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

use App\Http\Controllers\Ambassador\DashboardController as AmbassadorDashboardController;
use App\Http\Controllers\Ambassador\RestaurantController as AmbassadorRestaurantController;

use Illuminate\Http\JsonResponse;

use App\Http\Controllers\RestaurantAdmin\ProductAddonController;
use App\Http\Controllers\RestaurantAdmin\CustomerController;
use App\Http\Controllers\RestaurantAdmin\MarketingController;
use App\Http\Controllers\RestaurantAdmin\LoyaltyRewardController;
use App\Http\Controllers\RestaurantAdmin\RestaurantDeliveryChargeController;
use App\Http\Controllers\Auth\SocialAuthController;
use App\Http\Controllers\Auth\AmbassadorRegisterController;
use App\Http\Controllers\MarketingPageController;



Route::controller(MarketingPageController::class)->group(function () {

    Route::get('/hyst-vs-deliveroo', 'hystVsDeliveroo')
        ->name('marketing.hyst-vs-deliveroo');

    Route::get('/hyst-vs-just-eat', 'hystVsJustEat')
        ->name('marketing.hyst-vs-just-eat');

    Route::get('/why-food-is-more-expensive-on-marketplaces', 'whyFoodIsMoreExpensive')
        ->name('marketing.why-food-is-more-expensive');

    Route::get('/commission-free-restaurant-ordering', 'commissionFreeRestaurantOrdering')
        ->name('marketing.commission-free-restaurant-ordering');

    Route::get('/restaurant-ordering-platform-uk', 'restaurantOrderingPlatformUk')
        ->name('marketing.restaurant-ordering-platform-uk');

    Route::get('/restaurant-marketing-guide', 'restaurantMarketingGuide')
        ->name('marketing.restaurant-marketing-guide');

    Route::get('/restaurant-loyalty-programme', 'restaurantLoyaltyProgramme')
        ->name('marketing.restaurant-loyalty-programme');

    Route::get('/restaurant-qr-ordering', 'restaurantQrOrdering')
        ->name('marketing.restaurant-qr-ordering');

    Route::get('/direct-online-ordering-for-restaurants', 'directOnlineOrderingForRestaurants')
        ->name('marketing.direct-online-ordering');

    Route::get('/restaurant-pos-integration', 'restaurantPosIntegration')
        ->name('marketing.restaurant-pos-integration');

    Route::get('/food-ordering-platform-hounslow', 'foodOrderingPlatformHounslow')
        ->name('marketing.food-ordering-platform-hounslow');

});
Route::get('/auth/{provider}/redirect', [SocialAuthController::class, 'redirect'])->name('social.redirect');
Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'callback'])->name('social.callback');

Route::get('/become-a-partner', [HomeController::class, 'becomePartnerPage'])->name('front.become.partner.page');
Route::get('/become-ambassador', [HomeController::class, 'becomeAmbassadorPage'])->name('front.become.ambassador');
Route::post('/become-a-partner', [HomeController::class, 'becomePartner'])->name('front.become.partner');




Route::get('/ambassador/register', [AmbassadorRegisterController::class, 'showRegister'])
    ->name('ambassador.register');

Route::post('/ambassador/register', [AmbassadorRegisterController::class, 'register'])
    ->name('ambassador.register.store');

Route::get('/ambassador/verify-email', [AmbassadorRegisterController::class,'verifyEmailLink'])
    ->name('ambassador.verify.email');

Route::post('/ambassador/verify-otp', [AmbassadorRegisterController::class,'verifyOtp'])
    ->name('ambassador.verify.otp');

Route::post('/ambassador/resend-otp', [AmbassadorRegisterController::class,'resendOtp'])
    ->name('ambassador.resend.otp');


// ---use when migrate image db to drive-----
// Route::get(
//     '/admin/products/migrate-remaining-images',
//     [ProductController::class, 'migrateRemainingImages']
// )->name('products.migrate-remaining-images');
// ----------------------------------------------



Route::post(
    '/driverwebhook',
    [RestaurantOrderController::class, 'driverwebhook']
);

Route::get('/cart/summary', [CartController::class, 'summary']);

use App\Http\Controllers\UberWebhookController;

Route::post('/uber/webhook', [UberWebhookController::class, 'handle']);




use App\Http\Controllers\Front\UserAddressController;
use App\Http\Controllers\RestaurantAdmin\PageVisitController as RestaurantAdminPageVisitController;

Route::post('/checkout/uber/quote', [UserAddressController::class, 'generateUberQuote'])
    ->name('checkout.uber.quote');

Route::post(
    '/checkout/self-delivery-quote',
    [UserAddressController::class, 'selfDeliveryQuote']
)->name('checkout.self.delivery.quote');    

Route::middleware('auth')->group(function () {
    Route::get('/addresses/{id}', [UserAddressController::class, 'show'])->name('addresses.show');
    Route::get('/addresses', [UserAddressController::class, 'index'])->name('addresses.index');

    Route::post('/addresses', [UserAddressController::class, 'store'])->name('addresses.store');

    Route::put('/addresses/{id}', [UserAddressController::class, 'update'])->name('addresses.update');

    Route::delete('/addresses/{id}', [UserAddressController::class, 'destroy'])->name('addresses.destroy');

    Route::post('/addresses/{id}/default', [UserAddressController::class, 'setDefault'])->name('addresses.default');
});




Route::post(

    '/submit-review/{id}',
    [OrderController::class, 'submitReview']

)->middleware('auth');

Route::get(
    '/notifications/latest',
    [NotificationController::class, 'latest']
)->middleware('auth');

Route::middleware('auth')->group(function () {

    // Customer
    Route::post('/complaints', [ComplaintController::class, 'store'])
        ->name('complaints.store');
    
    Route::post('/complaints/message/{id}', [ComplaintController::class, 'sendMessage'])
        ->name('complaints.message');    

    Route::get('/my-complaints', [ComplaintController::class, 'myComplaints'])
        ->name('complaints.my');


    // Restaurant
    Route::get('/restaurant/complaints', [ComplaintController::class, 'restaurantComplaints'])
        ->name('restaurant.complaints');

    Route::post('/restaurant/complaints/{id}/reply', [ComplaintController::class, 'reply'])
        ->name('restaurant.complaints.reply');

});

Route::get(
    '/restaurant/orders/{id}/invoice',
    [RestaurantInvoiceController::class, 'show']
)->name('restaurant.invoice.show');

Route::get(
    '/my-orders/{id}/invoice',
    [UserInvoiceController::class,'show']
)->name('user.invoice.show');

// Route::get('/payment', [PaymentController::class, 'index'])->name('payment.form');
// Route::post('/payment/pay', [PaymentController::class, 'pay'])->name('payment.pay');
// Route::post('/payment/notify', [PaymentController::class, 'notify'])->name('payment.notify');
// Route::post('/payment/success', [PaymentController::class, 'success'])->name('payment.success');
// Route::post('/payment/failure', [PaymentController::class, 'failure'])->name('payment.failure');
// Route::get('/payment/successpage', [PaymentController::class, 'successPage'])->name('payment.successpage');

Route::get(
    '/payment',
    [PaymentController::class, 'index']
)->name('payment.form');

Route::post(
    '/payment/pay',
    [PaymentController::class, 'pay']
)->name('payment.pay');

Route::get('/payment/callback',[PaymentController::class,'callback'])
    ->name('payment.callback');

Route::get('/payment/3ds/callback/{redirectId}', [PaymentController::class, 'threeDSCallback'])
    ->name('payment.3ds.callback');

Route::match(
    ['get', 'post'],
    '/payment/notify',
    [PaymentController::class, 'notify']
)->name('payment.notify');

Route::match(
    ['get', 'post'],
    '/payment/success',
    [PaymentController::class, 'success']
)->name('payment.success');

Route::match(
    ['get', 'post'],
    '/payment/failure',
    [PaymentController::class, 'failure']
)->name('payment.failure');

Route::get(
    '/payment/successpage',
    [PaymentController::class, 'successPage']
)->name('payment.successpage');

Route::get(
    '/',
    [HomeController::class, 'home']
);

Route::get(
    '/home',
    [HomeController::class, 'home']
);

Route::get(
    '/category/{id}',
    [HomeController::class, 'categoryProducts']
);

Route::get(
    '/product/{id}',
    [HomeController::class, 'productDetails']
);

Route::post('/cart/clear', [CartController::class, 'clear']);
// STEP 10: 1-Tap "Order Your Usual" Deep-Link Route
Route::get('/order/usual/{userId}/{restaurantId}', [CartController::class, 'orderUsual'])->name('order.usual');

// Route::get(
//     '/restaurants',
//     [HomeController::class, 'restaurants']
// );

Route::get('/offers/{id}', [FrontMarketingBannerController::class, 'show'])
    ->name('front.banners.show');

Route::post('/offers/contact', [FrontMarketingBannerController::class, 'contact'])
    ->name('front.banners.contact');

Route::post('/referral/apply', [\App\Http\Controllers\Front\OrderController::class, 'applyReferralCode'])
    ->name('referral.apply');

// Register in routes/web.php:
Route::get('/offers', [FrontMarketingBannerController::class, 'index'])
     ->name('front.banners.index');

Route::get('/blogs', [\App\Http\Controllers\Front\BlogController::class, 'index'])
     ->name('front.blogs.index');
Route::get('/blog/{slug}', [\App\Http\Controllers\Front\BlogController::class, 'show'])
     ->name('front.blogs.show');

Route::post('/save-fcm-token', [FCMController::class, 'saveToken']);

 Route::get(
        '/cart',
        [CartController::class, 'index']
    )->name('cart.index');

    Route::post(
        '/cart/add',
        [CartController::class, 'add']
    );

    Route::get(
        '/cart/remove-addon/{cartKey}/{addonId}',
        [CartController::class,'removeAddon']
    )->name('cart.removeAddon');
    
    Route::get(
        '/cart/increase/{id}',
        [CartController::class, 'increase']
    );

    Route::get(
        '/cart/decrease/{id}',
        [CartController::class, 'decrease']
    );

    Route::get(
        '/cart/remove/{id}',
        [CartController::class, 'remove']
    );

    Route::post('/cart/quick-checkout-register', [UserRegisterController::class, 'quickCheckoutRegister'])
        ->name('cart.quickRegister');

    Route::post('/guest-checkout', [OrderController::class, 'storeGuestInfo'])
    ->name('guest.checkout.store');

    Route::get(
        '/checkout',
        [OrderController::class, 'checkout']
    )->name('checkout');

    Route::get('/checkout/success', [PaymentController::class, 'callsuccess'])
    ->name('checkout.success');

    Route::get('/checkout/failed', [PaymentController::class, 'callfailed'])
        ->name('checkout.failed');

    Route::post(
        '/payment/finalize/{payment}',
        [PaymentController::class,'finalize']
    )->name('payment.finalize');

    Route::post(
        '/place-order',
        [OrderController::class, 'placeOrder']
    )->name('place.order');


Route::middleware(['auth'])->group(function () {
    Route::post(
        '/notifications/{id}/clear',
        [NotificationController::class, 'clear']
    )->name('notifications.clear');

    Route::post(
        '/notifications/clear-all',
        [NotificationController::class, 'clearAll']
    )->name('notifications.clearAll');
    
    Route::get(
        '/dashboard',
        [UserDashboardController::class, 'index']
    );

   
    Route::get(
        '/my-orders',
        [OrderController::class, 'myOrders']
    )->name('my.orders');
    Route::get(
        '/my-orders/{id}',
        [OrderController::class, 'orderDetails']
    );

    Route::get(
        '/my-orders/{id}/status',
        [OrderController::class, 'orderStatus']
    )->middleware('auth');

    Route::post(
        '/my-orders/{id}/update-dropoff-notes',
        [OrderController::class, 'updateDropoffNotes']
    )->middleware('auth')->name('my.orders.update_notes');


    Route::post(

        '/order/cancel/{id}',

        [OrderController::class, 'cancelOrder']

    )->middleware('auth');

    Route::get(
        '/profile',
        [FrontProfileController::class, 'index']
    )->name('profile');
    

    Route::post(
        '/profile/update',
        [FrontProfileController::class, 'update']
    );
    Route::get(
        '/transactions',
        [OrderController::class, 'transactions']
    );

    Route::post(
        '/my-orders/{id}/evidence',
        [OrderController::class, 'uploadCustomerEvidence']
    )->name('user.orders.evidence');

    // HYST Fantasy XI / Matchday Routes (Temporarily commented out)
    /*
    Route::prefix('matchday')->name('matchday.')->group(function () {
        Route::get('/', [MatchdayController::class, 'index'])->name('index');
        Route::get('/unlock', [MatchdayController::class, 'unlock'])->name('unlock');
        Route::post('/claim-player', [MatchdayController::class, 'claimPlayer'])->name('claim-player');
        Route::get('/collection', [MatchdayController::class, 'collection'])->name('collection');
        Route::post('/gift', [MatchdayController::class, 'gift'])->name('gift');
        Route::post('/share', [MatchdayController::class, 'share'])->name('share');
        Route::get('/team', [MatchdayController::class, 'team'])->name('team');
        Route::post('/save-team', [MatchdayController::class, 'saveTeam'])->name('save-team');
        Route::get('/challenges', [MatchdayController::class, 'challenges'])->name('challenges');
        Route::post('/create-challenge', [MatchdayController::class, 'createChallenge'])->name('create-challenge');
        Route::post('/play-challenge/{id}', [MatchdayController::class, 'playChallenge'])->name('play-challenge');
        Route::get('/match-result/{id}', [MatchdayController::class, 'matchResult'])->name('match-result');
        Route::get('/leaderboard', [MatchdayController::class, 'leaderboard'])->name('leaderboard');
    });
    */

    

    Route::prefix('restaurant/order-offers')->group(function () {

        Route::get('/', [OrderOfferController::class, 'index']);
        Route::get('/create', [OrderOfferController::class, 'create']);
        Route::post('/', [OrderOfferController::class, 'store']);

        Route::get('/{id}/edit', [OrderOfferController::class, 'edit']);
        Route::put('/{id}', [OrderOfferController::class, 'update']);

        Route::delete('/{id}', [OrderOfferController::class, 'destroy']);

    });

    Route::prefix('restaurant/loyalty-rules')->group(function () {
        Route::get('/', [\App\Http\Controllers\RestaurantAdmin\LoyaltyRuleController::class, 'index'])->name('restaurant.loyalty.rules.index');
        Route::post('/', [\App\Http\Controllers\RestaurantAdmin\LoyaltyRuleController::class, 'store'])->name('restaurant.loyalty.rules.store');
        Route::put('/{id}', [\App\Http\Controllers\RestaurantAdmin\LoyaltyRuleController::class, 'update'])->name('restaurant.loyalty.rules.update');
        Route::delete('/{id}', [\App\Http\Controllers\RestaurantAdmin\LoyaltyRuleController::class, 'destroy'])->name('restaurant.loyalty.rules.destroy');
        Route::patch('/{id}/toggle', [\App\Http\Controllers\RestaurantAdmin\LoyaltyRuleController::class, 'toggleStatus'])->name('restaurant.loyalty.rules.toggle');
    });

});

Route::middleware(['auth'])
    ->prefix('vendor')
    ->name('vendor.')
    ->group(function () {

        Route::get('/dashboard', function () {

            return view('vendor.dashboard');

        });

        Route::resource(
            'products',
            \App\Http\Controllers\Vendor\ProductController::class
        );

    });

Route::middleware(['auth', 'system_admin'])
    ->prefix('system-admin')
    ->name('system_admin.')
    ->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\SystemAdmin\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/product-charges', [\App\Http\Controllers\SystemAdmin\ProductChargeController::class, 'index'])->name('product-charges.index');
        Route::post('/product-charges', [\App\Http\Controllers\SystemAdmin\ProductChargeController::class, 'storeOrUpdate'])->name('product-charges.update');
    });

Route::middleware(['auth', 'super_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

       
        Route::get(
            '/google-drive',
            [GoogleDriveController::class,'index']
        )->name('google-drive.index');

        Route::post(
            '/google-drive/generate-url',
            [GoogleDriveController::class,'generateUrl']
        )->name('google-drive.generate-url');

        Route::post(
            '/google-drive/generate-token',
            [GoogleDriveController::class,'generateToken']
        )->name('google-drive.generate-token');

		 // Admin Send Message
        Route::post(
            'orders/{id}/message',
            [OrdersController::class, 'sendMessage']
        )->name('orders.message');
				
        Route::get('/dashboard', [DashboardController::class, 'index']);

        Route::resource('restaurants', RestaurantController::class);


        Route::resource('products', ProductController::class);

        Route::resource(
            'restaurant-categories',
            RestaurantCategoryController::class
        );
        Route::resource('orders', OrdersController::class);
        Route::post('/orders/{id}/uber-update', [UberAdminController::class, 'updateDelivery'])->name('orders.uber.update');
        Route::post('/orders/{id}/uber-refresh', [UberAdminController::class, 'refreshDeliveryStatus'])->name('orders.uber.refresh');
        Route::post('/orders/{id}/uber-refund', [UberAdminController::class, 'requestRefund'])->name('orders.uber.refund');
        Route::get('/orders/{id}/uber-proof', [UberAdminController::class, 'proofOfDelivery'])->name('orders.uber.proof');
        Route::post('/restaurants/{id}/uber-create-org', [UberAdminController::class, 'createOrganization'])->name('restaurants.uber.create_org');
        Route::post('/restaurants/{id}/uber-invite', [UberAdminController::class, 'inviteMember'])->name('restaurants.uber.invite');
        Route::resource('complaint', AdminComplaintController::class);


        Route::get('/complaint/{order}', [AdminComplaintController::class, 'show'])
            ->name('complaint.show');

        Route::post('/complaints/{id}/reply', [AdminComplaintController::class, 'complaintReply'])
            ->name('complaints.reply');

        Route::post('/complaints/{id}/status', [AdminComplaintController::class, 'changeStatus'])
            ->name('complaints.status');

        Route::post('/complaints/{id}/resolve', [AdminComplaintController::class, 'resolve'])
            ->name('complaints.resolve');

        Route::post('/complaints/{id}/reject', [AdminComplaintController::class, 'reject'])
            ->name('complaints.reject');

        Route::resource('vendor', VendorController::class);
		Route::get(

            '/page-visits',

            [PageVisitController::class,'index']

        )->name('page-visits.index');

        Route::resource('marketing-banners', MarketingBannerController::class);

        Route::resource(
            'marketing-banner-categories',
            MarketingBannerCategoryController::class
        );

        Route::resource('blogs', \App\Http\Controllers\Admin\BlogController::class);

        Route::put('/restaurants/{restaurant}/display-order', [RestaurantController::class, 'updateOrder'])
            ->name('restaurants.updateOrder');
        Route::post('/restaurants/{id}/toggle-status', [RestaurantController::class, 'toggleStatus'])
            ->name('restaurants.toggleStatus');
        Route::post('/restaurants/{id}/verify-email', [RestaurantController::class, 'verifyEmail'])
            ->name('restaurants.verifyEmail');
        Route::get('/restaurants/{restaurant}/verifone', [RestaurantController::class, 'verifone'])
            ->name('restaurants.verifone');
        Route::post('/restaurants/{restaurant}/verifone', [RestaurantController::class, 'updateVerifone'])
            ->name('restaurants.verifone.update');
        Route::match(['get', 'post'], '/restaurants/{restaurant}/verifone/status', [RestaurantController::class, 'checkVerifoneStatus'])
            ->name('restaurants.verifone.status');
        Route::get(
            '/users',
            [UserController::class, 'index']
        )->name('users.index');
        Route::delete(
            '/users/{id}',
            [UserController::class, 'destroy']
        )
            ->name('users.destroy');
        Route::post(
            '/orders/status/{id}',
            [OrdersController::class, 'updateStatus']
        )->name('orders.status');

        Route::get('/terms-and-conditions', [TermsAndConditionController::class, 'edit'])
            ->name('terms.edit');
        Route::post('/terms-and-conditions', [TermsAndConditionController::class, 'update'])
            ->name('terms.update');

        Route::get('/privacy-policy', [PrivacyPolicyController::class, 'edit'])
            ->name('privacy.edit');
        Route::post('/privacy-policy', [PrivacyPolicyController::class, 'update'])
            ->name('privacy.update');


        Route::get('/restaurant/privacy-policy/{restaurant}', [RestaurantPolicyController::class, 'edit'])
            ->name('restaurant.privacy-policy.edit');
        Route::post('/restaurant/privacy-policy/{restaurant}', [RestaurantPolicyController::class, 'update'])
            ->name('restaurant.privacy-policy.update');


        Route::get(
            '/restaurant/terms/{restaurant}',
            [RestaurantTermsConditionController::class, 'edit']
        )->name('restaurant.terms.edit');

        Route::post(
            '/restaurant/terms/{restaurant}',
            [RestaurantTermsConditionController::class, 'update']
        )->name('restaurant.terms.update'); 

        // Admin
        Route::get(
            '/restaurant/refund-policy/{restaurant}',
            [RestaurantRefundPolicyController::class, 'edit']
        )->name('restaurant.refund-policy.edit');

        Route::post(
            '/restaurant/refund-policy/{restaurant}',
            [RestaurantRefundPolicyController::class, 'update']
        )->name('restaurant.refund-policy.update');

        Route::resource('gift-cards', GiftCardController::class);

        // Payment History & Production Report
        Route::get('/payments', [PaymentReportController::class, 'index'])->name('payments.index');
        Route::get('/payments/realtime', [PaymentReportController::class, 'realtimeData'])->name('payments.realtime');
        Route::get('/payments/export', [PaymentReportController::class, 'exportCsv'])->name('payments.export');
        Route::get('/payments/export-pdf', [PaymentReportController::class, 'exportPdf'])->name('payments.export-pdf');

        // Order Reports & Analytics for Super Admin
        Route::get('/order-reports', [\App\Http\Controllers\Admin\OrderReportController::class, 'index'])->name('order_reports.index');
        Route::get('/order-reports/export-pdf', [\App\Http\Controllers\Admin\OrderReportController::class, 'exportPdf'])->name('order_reports.export_pdf');

        // England Fantasy XI / Matchday Administration (Temporarily commented out)
        /*
        Route::prefix('matchday')->name('matchday.')->group(function () {
            // Players CRUD & Actions
            Route::post('players/seed-defaults', [\App\Http\Controllers\Admin\MatchdayPlayerController::class, 'seedDefaults'])->name('players.seed-defaults');
            Route::post('players/{id}/toggle-status', [\App\Http\Controllers\Admin\MatchdayPlayerController::class, 'toggleStatus'])->name('players.toggle-status');
            Route::resource('players', \App\Http\Controllers\Admin\MatchdayPlayerController::class);

            // Campaigns CRUD & Actions
            Route::post('campaigns/{id}/toggle-status', [\App\Http\Controllers\Admin\MatchdayCampaignController::class, 'toggleStatus'])->name('campaigns.toggle-status');
            Route::resource('campaigns', \App\Http\Controllers\Admin\MatchdayCampaignController::class);
        });
        */

    });

    Route::post(
        '/restaurant/orders/{id}/message',
        [RestaurantOrderController::class, 'sendMessage']
    )->name('restaurant.orders.message');

// Multi-platform Order Ingestion Webhooks
Route::post('/api/webhooks/ubereats/{restaurantId}', [PlatformWebhookController::class, 'handleUberEats']);
Route::post('/api/webhooks/deliveroo/{restaurantId}', [PlatformWebhookController::class, 'handleDeliveroo']);
Route::post('/api/webhooks/justeat/{restaurantId}', [PlatformWebhookController::class, 'handleJustEat']);

Route::middleware(['auth', 'restaurant_admin'])
    ->prefix('restaurant')
    ->name('restaurant.')
    ->group(function () {

        // Multi-Platform Orders Dashboard & Integration Setup
        Route::get('/platform-orders', [PlatformOrderController::class, 'index'])->name('platform_orders.index');
        Route::post('/platform-orders/save-credentials', [PlatformOrderController::class, 'saveCredentials'])->name('platform_orders.save_credentials');
        Route::post('/platform-orders/{id}/accept', [PlatformOrderController::class, 'acceptOrder'])->name('platform_orders.accept');
        Route::post('/platform-orders/{id}/mark-prepared', [PlatformOrderController::class, 'markPrepared'])->name('platform_orders.mark_prepared');
        Route::post('/platform-orders/toggle-status', [PlatformOrderController::class, 'toggleStoreStatus'])->name('platform_orders.toggle_status');

        // Order Reports & Analytics
        Route::get('/order-reports', [\App\Http\Controllers\RestaurantAdmin\OrderReportController::class, 'index'])->name('order_reports.index');
        Route::get('/order-reports/export-csv', [\App\Http\Controllers\RestaurantAdmin\OrderReportController::class, 'exportCsv'])->name('order_reports.export_csv');
        Route::get('/order-reports/export-pdf', [\App\Http\Controllers\RestaurantAdmin\OrderReportController::class, 'exportPdf'])->name('order_reports.export_pdf');

        Route::get(
            '/dashboard',
            [RestaurantDashboardController::class, 'index']
        );

        // HYST AI Customer Growth & Analytics Engine
        Route::get(
            '/ai-analytics',
            [\App\Http\Controllers\RestaurantAdmin\AiAnalyticsController::class, 'index']
        )->name('ai_analytics.index');
        Route::post(
            '/ai-analytics/sync',
            [\App\Http\Controllers\RestaurantAdmin\AiAnalyticsController::class, 'sync']
        )->name('ai_analytics.sync');
        Route::post(
            '/ai-analytics/dispatch-campaigns',
            [\App\Http\Controllers\RestaurantAdmin\AiAnalyticsController::class, 'dispatchCampaigns']
        )->name('ai_analytics.dispatch_campaigns');
        Route::get(

            '/page-visits',

            [RestaurantAdminPageVisitController::class,'index']

        )->name('page-visits.index');
        Route::resource('items', ItemController::class);
        Route::resource('categories', CategoryController::class);
        Route::resource('payments', RestaurantPaymentController::class);
        Route::resource('products', RestaurantProductController::class);
        Route::post('/products/{id}/toggle-special', [RestaurantProductController::class, 'toggleSpecial'])
            ->name('products.toggle_special');
        Route::resource('offers', OfferController::class);
        Route::resource('banners', RestaurantBannerController::class)
        ->names('banners');
        Route::get(

            '/reviews',

            [RestaurantOrderController::class, 'reviews']

        )->name('reviews');

         Route::get('/customers', [CustomerController::class, 'index']);

        Route::get('/customers/{id}', [CustomerController::class, 'show']);
        Route::get(
            '/marketing',
            [MarketingController::class, 'index']
        )->name('marketing.index');

        Route::post(
            '/marketing/send',
            [MarketingController::class, 'send']
        )->name('marketing.send');
        Route::get(
            '/ordering',
            [CustomerController::class, 'onlineOrdering']
        )->name('ordering.index');
        Route::get(

            '/loyalty-rewards',

            [
                LoyaltyRewardController::class,

                'index'
            ]

        )->name('loyalty.index');


        Route::post(

            'restaurantloyalty-rewards/send',

            [
                LoyaltyRewardController::class,

                'send'
            ]

        )->name('loyalty.send');
        Route::post(

            '/reviews/{id}/approve',

            [RestaurantOrderController::class, 'approveReview']

        )->name('reviews.approve');


        Route::post(

            '/reviews/{id}/reject',

            [RestaurantOrderController::class, 'rejectReview']

        )->name('reviews.reject');
        Route::post(
            '/offers/{id}/featured',
            [OfferController::class, 'featured']
        )->name('offers.featured');
        Route::get(
            '/orders',
            [RestaurantOrderController::class, 'index']
        )->name('orders.index');
        Route::get(
            '/orders/create-order',
            [RestaurantOrderController::class, 'createOrder']
        )->name('orders.create_order');
        Route::post(
            '/orders/store-offline',
            [RestaurantOrderController::class, 'storeOfflineOrder']
        )->name('orders.store_offline');
        Route::post(
            '/orders/store-miscellaneous',
            [RestaurantOrderController::class, 'storeMiscellaneousOrder']
        )->name('orders.store_miscellaneous');

        // Direct Delivery via Uber Direct with 20% Markup & Worldpay Payment
        Route::get(
            '/orders/create-direct-delivery',
            [RestaurantOrderController::class, 'createDirectDelivery']
        )->name('orders.create_direct_delivery');
        Route::post(
            '/orders/direct-delivery/quote',
            [RestaurantOrderController::class, 'getDirectDeliveryQuote']
        )->name('orders.direct_delivery_quote');
        Route::post(
            '/orders/direct-delivery/store',
            [RestaurantOrderController::class, 'storeDirectDelivery']
        )->name('orders.direct_delivery_store');
        Route::match(
            ['get', 'post'],
            '/orders/direct-delivery/callback',
            [RestaurantOrderController::class, 'directDeliveryPaymentCallback']
        )->name('orders.direct_delivery_callback');
        Route::get(
            '/orders/direct-delivery/{id}/track',
            [RestaurantOrderController::class, 'trackDirectDelivery']
        )->name('orders.direct_delivery_track');
        Route::get(
            '/verifone/terminal-status',
            [RestaurantOrderController::class, 'checkVerifoneStatus']
        )->name('verifone.status');
        Route::post(
            '/verifone/abort',
            [RestaurantOrderController::class, 'abortVerifonePayment']
        )->name('verifone.abort');
        Route::post(
            '/orders/{id}/verifone-print',
            [RestaurantOrderController::class, 'printVerifoneReceipt']
        )->name('orders.verifone_print');
        Route::post(
            '/orders/{id}/verifone-refund',
            [RestaurantOrderController::class, 'refundVerifonePayment']
        )->name('orders.verifone_refund');
        Route::post(
            '/orders/{id}/verifone-reversal',
            [RestaurantOrderController::class, 'reversalVerifonePayment']
        )->name('orders.verifone_reversal');
        Route::get(
            '/all-orders',
            [RestaurantOrderController::class, 'allOrders']
        );
        Route::get(
            '/orders/{id}',
            [RestaurantOrderController::class, 'show']
        )->name('orders.show');

        Route::post(
            '/orders/{id}/status',
            [RestaurantOrderController::class, 'updateStatus']
        )->name('orders.status');

         Route::get(
            '/complaint',
            [RestaurantComplaintController::class, 'index']
        );
        
        Route::get(
            '/complaint/{id}',
            [RestaurantComplaintController::class, 'show']
        )->name('complaint.show');

        Route::post('/complaint/{id}/reply',
        [RestaurantComplaintController::class,'complaintReply'])
        ->name('complaint.reply');

        Route::post('/complaint/{id}/status',
        [RestaurantComplaintController::class,'updateComplaintStatus'])
        ->name('complaint.status');

        Route::get('/referral-settings', [\App\Http\Controllers\RestaurantAdmin\ReferralSettingController::class, 'index'])->name('referral.settings');
        Route::post('/referral-settings', [\App\Http\Controllers\RestaurantAdmin\ReferralSettingController::class, 'update'])->name('referral.settings.update');

        Route::post(
            '/restaurant/complaint/{id}/message',
            [RestaurantComplaintController::class, 'sendMessage']
        )->name('restaurant.complaint.message');

        Route::get(
            '/profile',
            [ProfileController::class, 'index']
        );

        Route::post(
            '/profile/update',
            [ProfileController::class, 'update']
        );

        Route::post(
            '/profile/change-password',
            [ProfileController::class, 'changePassword']
        )->name('profile.change-password');
        // ✅ ADD THIS
        Route::post(
            '/orders/payment-status/{id}',
            [RestaurantOrderController::class, 'updatePaymentStatus']
        )->name('orders.payment.status');

        Route::post(
            '/orders/{order}/refund',
            [PaymentController::class, 'refundPayment']
        )->name('orders.refund');

        Route::post(
            '/payment-settings',
            [RestaurantController::class, 'updatePaymentSettings']
        )->name('payment.settings.update');

        Route::get(
            '/all-payments',
            [RestaurantPaymentController::class, 'allPayments']
        );

        Route::post(
            '/orders/{id}/evidence',
            [RestaurantOrderController::class, 'uploadEvidence']
        )->name('orders.evidence');


        Route::post('/status/update', [ProfileController::class, 'updateStatus'])
            ->name('status.update');


        Route::resource('coupons', \App\Http\Controllers\RestaurantAdmin\CouponController::class);    

        Route::post('/self-delivery', [RestaurantBannerController::class, 'updateSelfDelivery'])
        ->name('self-delivery');

        Route::resource('delivery-charges', RestaurantDeliveryChargeController::class);


});


Route::post('/coupon/apply', [\App\Http\Controllers\RestaurantAdmin\CouponController::class, 'apply'])
    ->name('coupon.apply');

Route::post('/gift-card/apply', [GiftCardController::class, 'apply'])
    ->name('gift-card.apply');    

Route::middleware(['auth', 'restaurant_admin'])
    ->prefix('restaurant')
    ->name('restaurant.addons.')
    ->group(function () {
        Route::get('/addons', [ProductAddonController::class,'index'])->name('index');
        Route::get('/addons/create', [ProductAddonController::class,'create'])->name('create');
        Route::post('/addons', [ProductAddonController::class,'store'])->name('store');
        Route::get('/addons/{addon}/edit', [ProductAddonController::class,'edit'])->name('edit');
        Route::put('/addons/{addon}', [ProductAddonController::class,'update'])->name('update');
        Route::delete('/addons/{addon}', [ProductAddonController::class,'destroy'])->name('destroy');
    });
    

    // Route::get(
    //     '/sign-in',
    //     [AdminLoginController::class, 'showLogin']
    // );

    // Route::post('/admin/login',[AdminLoginController::class, 'login'])->name('admin.login');


    Route::get('/cart-count', function () {

    return response()->json([
        'count' => collect(session('cart', []))->sum('quantity')
    ]);

});



Route::post('/verify-email',[UserRegisterController::class,'verifyEmailLink']);

// Route::get('/resend-otp',[UserRegisterController::class,'resendOtp']);
Route::get('/resend-otp', [UserRegisterController::class, 'resendOtp'])
    ->name('resend.otp');
// Route::get('/terms-and-conditions', function () {
//     return view('front.terms-and-conditions');
// })->name('terms.conditions');


Route::get('/terms-and-conditions', [TermsAndConditionController::class, 'termsAndConditions'])
    ->name('terms.conditions');

Route::get('/privacy-policy', [PrivacyPolicyController::class, 'privacy'])
    ->name('privacy.policy');

// HYST Customer Mobile App Privacy Policy (Separate dedicated page)
Route::get('/customer-privacy-policy', function () {
    return view('front.customer-privacy-policy');
})->name('front.customer.privacy');
 
Route::get('/restaurant/policy/{slug}', [RestaurantPolicyController::class, 'policy'])
    ->name('policy');   
Route::get('/restaurant/terms/{slug}', [RestaurantTermsConditionController::class, 'restaurantTerms'])
    ->name('restaurant.terms');  

Route::get('/faqs', function () {
    return view('front.faq');
})->name('faqs');    

// Front
Route::get(
    '/restaurant/refund-policy/{slug}',
    [RestaurantRefundPolicyController::class, 'show']
)->name('restaurant.refund-policy');    

Route::get('/refund-and-cancellation-policy', function () {
    return view('front.refund-and-cancellation-policy');
})->name('refund.policy');


Route::post(
    '/restaurant/{restaurant}/favorite',
    [RestaurantController::class, 'favorite']
)->name('restaurant.favorite');


Route::middleware('auth')
    ->get(
        '/favorite-restaurants',
        [RestaurantController::class, 'favorites']
    )
    ->name('favorite.restaurants');

Route::delete(
    '/favorite-restaurant/{restaurant}',
    [RestaurantController::class,
     'removeFavorite']
)->name(
    'favorite.remove'
);

// Mobile App WebView SSO Bridge
Route::get('/auth/sso', [SsoController::class, 'consumeToken'])->name('auth.sso');

Route::middleware('guest')->group(function () {

    Route::get('/login', [UsersController::class, 'showLogin'])->name('login');

    // Route::post('/login-user', [UsersController::class, 'login']);
    Route::post('/login', [UsersController::class, 'login'])->name('login.submit');

    Route::get(
        '/register',
        [UserRegisterController::class, 'showRegister']
    );

    Route::post('/check-email', [UserRegisterController::class, 'checkEmail'])
    ->name('check.email');

    Route::post(
        '/register-user',
        [UserRegisterController::class, 'register']
    )->middleware('throttle:5,1');

    Route::get('/verify-email', function () {
        return view('auth.verify-email');
    });

});

Route::get('/forgot-password', [UsersController::class, 'showForgotPassword']);
Route::post('/forgot-password', [UsersController::class, 'forgotPassword'])->middleware('throttle:5,1');  

Route::get('/reset-password', [UsersController::class,'showResetPassword'])
    ->name('password.reset')
    ->middleware('signed');

Route::post('/reset-password', [UsersController::class,'resetPassword'])
    ->name('password.update');
    
// Route::get(
//     '/restaurant/{slug}',
//     [HomeController::class, 'restaurantProducts']
// );
Route::get(
    '/restaurant/{slug}',
    [HomeController::class, 'restaurantProducts']
)->name('restaurant.products');

Route::get(
    '/restaurant/{slug}/{category}',
    [HomeController::class, 'restaurantCategoryProducts']
);

Route::get('/storage-link', function () {
    Artisan::call('storage:link');
    return 'Storage Link Created Successfully';
});

Route::get('/setup-app-key/{token}', function (Request $request, string $token) {
    $expectedToken = 'hyst-key-setup-2026';
    if (!hash_equals($expectedToken, $token)) {
        abort(403, 'Unauthorized');
    }

    $envPath     = base_path('.env');
    $examplePath = base_path('.env.example');
    $envCreated  = false;

    if (!file_exists($envPath)) {
        if (file_exists($examplePath)) {
            copy($examplePath, $envPath);
            $envCreated = true;
        } else {
            return response()->json([
                'success' => false,
                'message' => '.env file not found at ' . $envPath,
            ], 500);
        }
    }

    $envContent = file_get_contents($envPath);
    if ($envContent === false) {
        return response()->json([
            'success' => false,
            'message' => 'Unable to read .env file (check file permissions).',
        ], 500);
    }

    preg_match('/^APP_KEY=(.*)$/m', $envContent, $matches);
    $currentKey = trim($matches[1] ?? '', " \t\n\r\0\x0B\"'");

    $generated = false;
    $force     = $request->boolean('force');

    if ($currentKey === '' || $force) {
        $newKey = 'base64:' . base64_encode(random_bytes(32));

        if (preg_match('/^APP_KEY=.*$/m', $envContent)) {
            $envContent = preg_replace('/^APP_KEY=.*$/m', 'APP_KEY=' . $newKey, $envContent);
        } else {
            $envContent = rtrim($envContent) . PHP_EOL . 'APP_KEY=' . $newKey . PHP_EOL;
        }

        if (file_put_contents($envPath, $envContent) === false) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to write APP_KEY to .env (check file permissions).',
            ], 500);
        }

        $currentKey = $newKey;
        $generated  = true;
    }

    // Remove stale bootstrap cache files directly (avoids hanging config:cache inside LiteSpeed HTTP)
    $clearedCaches = [];
    foreach (glob(base_path('bootstrap/cache/*.php')) ?: [] as $cacheFile) {
        $base = basename($cacheFile);
        if (in_array($base, ['config.php', 'events.php'], true) || str_starts_with($base, 'routes-')) {
            if (@unlink($cacheFile)) {
                $clearedCaches[] = $base;
            }
        }
    }

    if (function_exists('opcache_reset')) {
        @opcache_reset();
    }

    $preview = strlen($currentKey) > 16
        ? substr($currentKey, 0, 12) . '...' . substr($currentKey, -4)
        : '(set)';

    return response()->json([
        'success'        => $currentKey !== '',
        'env_exists'     => file_exists($envPath),
        'env_created'    => $envCreated,
        'app_key_action' => $generated ? 'generated' : 'already_set',
        'app_key_preview'=> $preview,
        'cleared_caches' => $clearedCaches,
        'note'           => 'Config cache cleared cleanly; Laravel will now read APP_KEY directly from .env.',
    ]);
})->withoutMiddleware([
    \App\Http\Middleware\ActivityLoggerMiddleware::class,
    \App\Http\Middleware\EncryptCookies::class,
    \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
    \Illuminate\Session\Middleware\StartSession::class,
    \Illuminate\View\Middleware\ShareErrorsFromSession::class,
    \App\Http\Middleware\VerifyCsrfToken::class,
]);

Route::get('/fix-worldpay-autoload/{token}', function (string $token) {
    $expectedToken = 'hyst-fix-2026';
    if (!hash_equals($expectedToken, $token)) {
        abort(403, 'Unauthorized');
    }

    $servicesDir  = app_path('Services');
    $worldpayPath = $servicesDir . DIRECTORY_SEPARATOR . 'WorldpayService.php';
    $copyPath     = $servicesDir . DIRECTORY_SEPARATOR . 'WorldpayService copy.php';

    $report = [
        'worldpay_file_path'      => $worldpayPath,
        'worldpay_file_exists'    => file_exists($worldpayPath),
        'worldpay_file_readable'  => is_readable($worldpayPath),
        'duplicate_copy_handled'  => false,
        'composer_dump_ran'       => false,
        'composer_dump_exit'      => null,
        'autoload_files_patched'  => [],
        'cleared_caches'          => [],
        'class_exists_after'      => false,
        'controller_resolvable'   => false,
        'error'                   => null,
    ];

    // 1. Neutralize duplicate "WorldpayService copy.php" if it exists (prevents Composer classmap ambiguity)
    if (file_exists($worldpayPath) && file_exists($copyPath)) {
        $bakPath = $servicesDir . DIRECTORY_SEPARATOR . 'WorldpayService.copy.bak';
        if (@rename($copyPath, $bakPath)) {
            $report['duplicate_copy_handled'] = 'renamed_to_bak';
        }
    }

    // 2. Load WorldpayService.php directly once if present & check PSR-4 files
    if (!file_exists($worldpayPath)) {
        $report['services_listing'] = is_dir($servicesDir) ? array_values(array_diff(scandir($servicesDir) ?: [], ['.', '..'])) : [];
        $report['error'] = 'app/Services/WorldpayService.php server par missing hai. Pehle git pull ya WorldpayService.php upload karein.';
        return response()->json(['success' => false] + $report, 500);
    }

    // 3. Try running composer dump-autoload -o with a strict short timeout (never hang LiteSpeed)
    if (function_exists('proc_open')) {
        $composerBins = ['composer', '/usr/local/bin/composer', '/usr/bin/composer', base_path('composer.phar')];
        foreach ($composerBins as $bin) {
            if (str_starts_with($bin, '/') && !file_exists($bin)) {
                continue;
            }
            $cmd = ($bin === base_path('composer.phar') ? PHP_BINARY . ' ' : '') . escapeshellarg($bin) . ' dump-autoload -o --no-interaction 2>&1';
            if ($bin === 'composer') {
                $cmd = 'composer dump-autoload -o --no-interaction 2>&1';
            }
            $descriptors = [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']];
            $proc = @proc_open($cmd, $descriptors, $pipes, base_path());
            if (is_resource($proc)) {
                @fclose($pipes[0]);
                @stream_set_blocking($pipes[1], false);
                $output = '';
                $deadline = microtime(true) + 8.0;
                $finished = false;
                while (microtime(true) < $deadline) {
                    $status = proc_get_status($proc);
                    $chunk = stream_get_contents($pipes[1]);
                    if ($chunk !== false && $chunk !== '') {
                        $output .= $chunk;
                    }
                    if (!$status['running']) {
                        $finished = true;
                        $report['composer_dump_exit'] = $status['exitcode'];
                        break;
                    }
                    usleep(100000);
                }
                if (!$finished) {
                    @proc_terminate($proc);
                    $report['composer_dump_exit'] = 'timeout';
                }
                @fclose($pipes[1]);
                @fclose($pipes[2]);
                @proc_close($proc);
                $report['composer_dump_ran'] = true;
                $report['composer_dump_output'] = trim(substr($output, 0, 500));
                if ($report['composer_dump_exit'] === 0) {
                    break;
                }
            }
        }
    }

    // 4. Pure-PHP fallback: repair Composer autoload_classmap.php & autoload_static.php if WorldpayService missing or pointing to copy
    $classmapFile = base_path('vendor/composer/autoload_classmap.php');
    if (file_exists($classmapFile) && is_writable($classmapFile)) {
        $cm = file_get_contents($classmapFile);
        if ($cm !== false) {
            $needPatch = (strpos($cm, "'App\\\\Services\\\\WorldpayService'") === false) || (strpos($cm, 'WorldpayService copy.php') !== false);
            if ($needPatch) {
                $cm = preg_replace(
                    "/\s*'App\\\\\\\\Services\\\\\\\\WorldpayService'\s*=>\s*\\\$baseDir\s*\.\s*'[^']*',/",
                    '',
                    $cm
                );
                $entry = "\n    'App\\\\Services\\\\WorldpayService' => \$baseDir . '/app/Services/WorldpayService.php',";
                $cmPatched = preg_replace_callback('/return\s+array\s*\(/', fn ($m) => $m[0] . $entry, $cm, 1);
                if ($cmPatched !== null && @file_put_contents($classmapFile, $cmPatched) !== false) {
                    $report['autoload_files_patched'][] = 'autoload_classmap.php';
                }
            }
        }
    }

    $staticFile = base_path('vendor/composer/autoload_static.php');
    if (file_exists($staticFile) && is_writable($staticFile)) {
        $st = file_get_contents($staticFile);
        if ($st !== false) {
            $needPatch = (strpos($st, "'App\\\\Services\\\\WorldpayService'") === false) || (strpos($st, 'WorldpayService copy.php') !== false);
            if ($needPatch) {
                $st = preg_replace(
                    "/\s*'App\\\\\\\\Services\\\\\\\\WorldpayService'\s*=>\s*__DIR__\s*\.\s*'[^']*'\s*\.\s*'[^']*',/",
                    '',
                    $st
                );
                $entry = "\n        'App\\\\Services\\\\WorldpayService' => __DIR__ . '/../..' . '/app/Services/WorldpayService.php',";
                $stPatched = preg_replace_callback('/public\s+static\s+\$classMap\s*=\s*array\s*\(/', fn ($m) => $m[0] . $entry, $st, 1);
                if ($stPatched !== null && @file_put_contents($staticFile, $stPatched) !== false) {
                    $report['autoload_files_patched'][] = 'autoload_static.php';
                }
            }
        }
    }

    // 5. Clear stale bootstrap caches & OPcache cleanly
    foreach (glob(base_path('bootstrap/cache/*.php')) ?: [] as $cacheFile) {
        $base = basename($cacheFile);
        if (in_array($base, ['config.php', 'events.php'], true) || str_starts_with($base, 'routes-')) {
            if (@unlink($cacheFile)) {
                $report['cleared_caches'][] = $base;
            }
        }
    }

    if (function_exists('opcache_invalidate')) {
        @opcache_invalidate($worldpayPath, true);
        if (file_exists($classmapFile)) @opcache_invalidate($classmapFile, true);
        if (file_exists($staticFile)) @opcache_invalidate($staticFile, true);
    }
    if (function_exists('opcache_reset')) {
        @opcache_reset();
    }

    // 6. Deep inspection + verify autoload & direct require
    clearstatcache(true, $worldpayPath);
    $rawContent = (string) @file_get_contents($worldpayPath);
    $report['worldpay_filesize'] = @filesize($worldpayPath);
    $report['worldpay_mtime']    = file_exists($worldpayPath) ? @date('Y-m-d H:i:s', (int) @filemtime($worldpayPath)) : null;
    $report['worldpay_perms']    = file_exists($worldpayPath) ? substr(sprintf('%o', @fileperms($worldpayPath)), -4) : null;
    $report['worldpay_text']     = substr(preg_replace('/[\r\n\t]+/', ' ', $rawContent), 0, 500);
    $report['static_writable'] = file_exists($staticFile) ? is_writable($staticFile) : null;
    if (file_exists($staticFile)) {
        $stRaw = @file_get_contents($staticFile) ?: '';
        if (preg_match("/'App\\\\\\\\Services\\\\\\\\WorldpayService'\s*=>\s*([^,\n]+)/", $stRaw, $stm)) {
            $report['static_target'] = trim($stm[1]);
        } else {
            $report['static_target'] = 'NOT_FOUND_IN_STATIC';
        }
    }

    $mapOnDisk = file_exists($classmapFile) ? (@include $classmapFile) : null;
    $report['classmap_target'] = is_array($mapOnDisk) ? ($mapOnDisk[\App\Services\WorldpayService::class] ?? null) : null;

    try {
        if (file_exists(base_path('vendor/autoload.php'))) {
            $loader = include base_path('vendor/autoload.php');
            if ($loader instanceof \Composer\Autoload\ClassLoader) {
                $report['loader_find_file_before'] = $loader->findFile(\App\Services\WorldpayService::class);
                $loader->addClassMap([\App\Services\WorldpayService::class => $worldpayPath]);
                $report['loader_find_file_after'] = $loader->findFile(\App\Services\WorldpayService::class);
            }
        }
        $report['class_exists_via_autoload'] = class_exists(\App\Services\WorldpayService::class);
        if (!$report['class_exists_via_autoload']) {
            include_once $worldpayPath;
        }
        $report['class_exists_after'] = class_exists(\App\Services\WorldpayService::class, false);
        if ($report['class_exists_after']) {
            app()->make(\App\Services\WorldpayService::class);
            app()->make(\App\Http\Controllers\Front\OrderController::class);
            $report['controller_resolvable'] = true;
        }
    } catch (\Throwable $e) {
        $report['error'] = $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine();
    }

    $ok = ($report['class_exists_via_autoload'] ?? false)
        && $report['controller_resolvable'];

    return response()->json([
        'success' => $ok,
    ] + $report, $ok ? 200 : 500);
})->withoutMiddleware([
    \App\Http\Middleware\ActivityLoggerMiddleware::class,
    \App\Http\Middleware\EncryptCookies::class,
    \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
    \Illuminate\Session\Middleware\StartSession::class,
    \Illuminate\View\Middleware\ShareErrorsFromSession::class,
    \App\Http\Middleware\VerifyCsrfToken::class,
]);

Route::get('/run-git-restore/{token}', function (string $token) {
    $expectedToken = 'hyst-fix-2026';
    if (!hash_equals($expectedToken, $token)) {
        abort(403, 'Unauthorized');
    }

    $repoDir = base_path();
    $worldpayPath = app_path('Services/WorldpayService.php');

    $runCmd = function (string $cmd, float $timeoutSec = 12.0) use ($repoDir): array {
        if (!function_exists('proc_open')) {
            return ['exit' => -1, 'output' => 'proc_open disabled'];
        }
        $descriptors = [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']];
        $proc = @proc_open($cmd, $descriptors, $pipes, $repoDir);
        if (!is_resource($proc)) {
            return ['exit' => -1, 'output' => 'Failed to start process'];
        }
        @fclose($pipes[0]);
        @stream_set_blocking($pipes[1], false);
        @stream_set_blocking($pipes[2], false);

        $out = '';
        $deadline = microtime(true) + $timeoutSec;
        $exit = -1;
        while (microtime(true) < $deadline) {
            $status = proc_get_status($proc);
            $c1 = stream_get_contents($pipes[1]);
            $c2 = stream_get_contents($pipes[2]);
            if ($c1) $out .= $c1;
            if ($c2) $out .= $c2;
            if (!$status['running']) {
                $exit = $status['exitcode'];
                break;
            }
            usleep(100000);
        }
        if ($exit === -1) {
            @proc_terminate($proc);
            $out .= "\n[TIMEOUT]";
        }
        @fclose($pipes[1]);
        @fclose($pipes[2]);
        @proc_close($proc);
        return ['exit' => $exit, 'output' => trim($out)];
    };

    $gitBin = null;
    foreach (['/usr/bin/git', '/usr/local/bin/git', '/usr/local/cpanel/3rdparty/bin/git', 'git'] as $candidate) {
        if (str_starts_with($candidate, '/') && !is_executable($candidate)) {
            continue;
        }
        $probe = $runCmd(($candidate === 'git' ? 'git' : escapeshellarg($candidate)) . ' --version', 4.0);
        if ($probe['exit'] === 0) {
            $gitBin = ($candidate === 'git') ? 'git' : escapeshellarg($candidate);
            break;
        }
    }

    if (!$gitBin) {
        return response()->json([
            'success' => false,
            'error'   => 'git binary not found or proc_open unavailable on server.',
            'worldpay_filesize' => @filesize($worldpayPath),
        ], 500);
    }

    $checkoutRes = $runCmd($gitBin . ' checkout -- app/Services/WorldpayService.php 2>&1', 10.0);
    $pullRes     = $runCmd($gitBin . ' pull 2>&1', 15.0);

    $clearedCaches = [];
    foreach (glob(base_path('bootstrap/cache/*.php')) ?: [] as $cacheFile) {
        $base = basename($cacheFile);
        if (in_array($base, ['config.php', 'events.php'], true) || str_starts_with($base, 'routes-')) {
            if (@unlink($cacheFile)) {
                $clearedCaches[] = $base;
            }
        }
    }

    if (function_exists('opcache_invalidate') && file_exists($worldpayPath)) {
        @opcache_invalidate($worldpayPath, true);
    }
    if (function_exists('opcache_reset')) {
        @opcache_reset();
    }

    $classExists = false;
    $controllerOk = false;
    $verifyErr = null;
    try {
        if (!class_exists(\App\Services\WorldpayService::class) && file_exists($worldpayPath)) {
            include_once $worldpayPath;
        }
        $classExists = class_exists(\App\Services\WorldpayService::class, false);
        if ($classExists) {
            app()->make(\App\Services\WorldpayService::class);
            app()->make(\App\Http\Controllers\Front\OrderController::class);
            $controllerOk = true;
        }
    } catch (\Throwable $e) {
        $verifyErr = $e->getMessage();
    }

    $ok = $classExists && $controllerOk;

    return response()->json([
        'success'               => $ok,
        'git_bin'               => $gitBin,
        'git_dir_exists'        => is_dir(base_path('.git')),
        'checkout_result'       => $checkoutRes,
        'pull_result'           => $pullRes,
        'cleared_caches'        => $clearedCaches,
        'worldpay_filesize'     => @filesize($worldpayPath),
        'class_exists_after'    => $classExists,
        'controller_resolvable' => $controllerOk,
        'error'                 => $verifyErr,
    ], $ok ? 200 : 500);
})->withoutMiddleware([
    \App\Http\Middleware\ActivityLoggerMiddleware::class,
    \App\Http\Middleware\EncryptCookies::class,
    \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
    \Illuminate\Session\Middleware\StartSession::class,
    \Illuminate\View\Middleware\ShareErrorsFromSession::class,
    \App\Http\Middleware\VerifyCsrfToken::class,
]);

Route::post('/logout', function (Request $request) {
    auth()->logout();

    $request->session()->flush();
    $request->session()->regenerateToken();

    return redirect('/');
})->name('logout');

Route::middleware(['auth','ambassador'])
->prefix('ambassador')
->name('ambassador.')
->group(function(){

    Route::get('/dashboard',[AmbassadorDashboardController::class,'index'])->name('dashboard');
    Route::resource('restaurants',AmbassadorRestaurantController::class);
    
        Route::get(
            'restaurants/{restaurant}/categories',
            [AmbassadorCategoryController::class,'index']
        )->name('categories.index');

        Route::get(
            'restaurants/{restaurant}/categories/create',
            [AmbassadorCategoryController::class,'create']
        )->name('categories.create');

        Route::post(
            'restaurants/{restaurant}/categories',
            [AmbassadorCategoryController::class,'store']
        )->name('categories.store');

        Route::get(
            'restaurants/{restaurant}/categories/{category}/edit',
            [AmbassadorCategoryController::class,'edit']
        )->name('categories.edit');

        Route::put(
            'restaurants/{restaurant}/categories/{category}',
            [AmbassadorCategoryController::class,'update']
        )->name('categories.update');

        Route::delete(
            'restaurants/{restaurant}/categories/{category}',
            [AmbassadorCategoryController::class,'destroy']
        )->name('categories.destroy');



        Route::get(
            'restaurants/{restaurant}/products',
            [AmbassadorProductController::class,'index']
        )->name('products.index');

        Route::get(
            'restaurants/{restaurant}/products/create',
            [AmbassadorProductController::class,'create']
        )->name('products.create');

        Route::post(
            'restaurants/{restaurant}/products',
            [AmbassadorProductController::class,'store']
        )->name('products.store');

        Route::get(
            'restaurants/{restaurant}/products/{product}/edit',
            [AmbassadorProductController::class,'edit']
        )->name('products.edit');

        Route::put(
            'restaurants/{restaurant}/products/{product}',
            [AmbassadorProductController::class,'update']
        )->name('products.update');

        Route::delete(
            'restaurants/{restaurant}/products/{product}',
            [AmbassadorProductController::class,'destroy']
        )->name('products.destroy');

        Route::get('/profile', [AmbassadorProfileController::class,'index'])
            ->name('profile.index');

        Route::get('/profile/edit', [AmbassadorProfileController::class,'edit'])
            ->name('profile.edit');

        Route::put('/profile', [AmbassadorProfileController::class,'update'])
            ->name('profile.update');

});

/*
|--------------------------------------------------------------------------
| Support Panel & Ticket Routes
|--------------------------------------------------------------------------
*/
Route::post('/support/ticket/create', [\App\Http\Controllers\Support\TicketController::class, 'storePublicTicket'])
    ->name('support.ticket.store');

Route::middleware(['auth', 'support'])
    ->prefix('support')
    ->name('support.')
    ->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Support\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/tickets', [\App\Http\Controllers\Support\TicketController::class, 'index'])->name('tickets.index');
        Route::get('/tickets/{id}', [\App\Http\Controllers\Support\TicketController::class, 'show'])->name('tickets.show');
        Route::post('/tickets/{id}/reply', [\App\Http\Controllers\Support\TicketController::class, 'reply'])->name('tickets.reply');
        Route::post('/tickets/{id}/status', [\App\Http\Controllers\Support\TicketController::class, 'updateStatus'])->name('tickets.status');
        Route::get('/orders', [\App\Http\Controllers\Support\OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{id}', [\App\Http\Controllers\Support\OrderController::class, 'show'])->name('orders.show');
        Route::get('/users', [\App\Http\Controllers\Support\UserController::class, 'index'])->name('users.index');
    });












    //marketing pages
    Route::get('/crispy-dosa-marketingpage', function () {
        return view('pages.crispydosa');
    });
    Route::get('/afrikana-peri-kitchen-marketingpage', function () {
        return view('pages.afrikanaperikitchen');
    });
    Route::get('/americano-indian-fusion-marketingpage', function () {
        return view('pages.americanoindian');
    });
    Route::get('/cake-boutique-marketingpage', function () {
        return view('pages.cakeboutique');
    });
    Route::get('/chai-par-charcha-marketingpage', function () {
        return view('pages.chaiparcharcha');
    });
    Route::get('/cinnamon-lounge-marketingpage', function () {
        return view('pages.cinnamonlounge');
    });
    Route::get('/dragons-peri-peri-marketingpage', function () {
        return view('pages.dragonsperiperi');
    });
    Route::get('/go-grill-marketingpage', function () {
        return view('pages.gogrill');
    });
    Route::get('/hounslow-convenience-marketingpage', function () {
        return view('pages.hounslowconvenience');
    });
    Route::get('/hounslow-pizza-marketingpage', function () {
        return view('pages.hounslowpizza');
    });
    Route::get('/hyderabad-biryani-marketingpage', function () {
        return view('pages.hyderabadbiryani');
    });
    Route::get('/italian-restaurant-marketingpage', function () {
        return view('pages.italianrestaurant');
    });
    Route::get('/la-jawaab-marketingpage', function () {
        return view('pages.lajawaab');
    });
    Route::get('/roosters-chicken-marketingpage', function () {
        return view('pages.roosterschicken');
    });
    Route::get('/selekt-chicken-marketingpage', function () {
        return view('pages.selektchicken');
    });
    Route::get('/smoke-pepper-marketingpage', function () {
        return view('pages.smokepepper');
    });
    Route::get('/spicy-town-marketingpage', function () {
        return view('pages.spicytown');
    });
    Route::get('/sports-bar-marketingpage', function () {
        return view('pages.sportsbar');
    });
    Route::get('/the-royal-chilli-marketingpage', function () {
        return view('pages.theroyalchilli');
    });
    Route::get('/urban-suger-marketingpage', function () {
        return view('pages.urbansuger');
    });
    Route::get('/afghani-ice-cream-marketingpage', function () {
        return view('pages.afghaniicecream');
    });