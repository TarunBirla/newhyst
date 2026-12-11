{{--
    Partial: front/partials/restaurant-menu-item.blade.php
    Supports 'desktop' (featured wide, 2-col horizontal, 3-col vertical) and 'mobile' modes.
--}}
@php
    $mode       = $mode ?? 'desktop';
    $cardLayout = $cardLayout ?? 'horizontal'; // 'featured' | 'horizontal' | 'compact'
    $type       = $product->product_type ?? $product->type ?? 'veg';
    $isVeg      = $type === 'veg';
    $isBev      = $type === 'beverage';
    $dotClass   = $isVeg ? 'veg' : ($isBev ? 'bev' : 'nonveg');

    $hasImage = !empty($product->image);
    $imgUrl   = $hasImage ? config('services.google_drive.image_url') . $product->image : null;

    $arImg = !empty($product->image_3d)
        ? asset('storage/' . $product->image_3d)
        : ($hasImage ? $imgUrl : null);

    $rawVariants = $product->variants ?? collect();
    $addons      = $product->addons   ?? collect();
    $hystPct     = $hystPct ?? \App\Models\ProductCharge::getActivePercentage();

    $variants = $rawVariants->map(function ($v) use ($hystPct) {
        $vCopy = clone $v;
        if ($hystPct > 0) {
            $vCopy->price = round($v->price + ($v->price * $hystPct / 100), 2);
        }
        return $vCopy;
    });

    $hasCustom = $variants->count() > 0 || $addons->count() > 0;

    $rawBasePrice = $rawVariants->count() ? $rawVariants->first()->price : ($product->price ?? 0);
    $price        = $hystPct > 0 ? round($rawBasePrice + ($rawBasePrice * $hystPct / 100), 2) : (float) $rawBasePrice;
    $appPrice     = round($price * 1.28, 2);
    $saveAmount   = max(0, round($appPrice - $price, 2));

    $avgRating = $product->reviews_avg_rating ?? null;
    $jsArImg   = addslashes($arImg ?? '');

    $allergies      = isset($product->allergies) ? $product->allergies->pluck('allergy')->values()->toArray() : [];
    $dietaries      = isset($product->dietaries) ? $product->dietaries->pluck('dietary')->values()->toArray() : [];
    $allergiesCount = count($allergies);
    $dietariesCount = count($dietaries);

    $isStoreOpen = isset($restaurant) ? ($restaurant->is_open ?? true) : ($product->restaurant->is_open ?? true);
    $cleanDesc   = trim(strip_tags($product->description ?? ''));
@endphp

@if($mode === 'mobile')
    <article class="menu-card rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md flex items-center justify-between gap-gutter-md cursor-pointer transition-colors hover:border-light-primary/50"
             onclick="openItemModalFromElement(this)"
             data-product-id="{{ $product->id }}"
             data-name="{{ $product->name }}"
             data-price="{{ (float) $price }}"
             data-app-price="{{ (float) $appPrice }}"
             data-desc="{{ $cleanDesc }}"
             data-img="{{ $imgUrl }}"
             data-is-veg="{{ $isVeg ? 'true' : 'false' }}"
             data-is-bev="{{ $isBev ? 'true' : 'false' }}"
             data-has-custom="{{ $hasCustom ? 'true' : 'false' }}"
             data-rating="{{ $avgRating ? number_format($avgRating, 1) : '' }}"
             data-ar-img="{{ $arImg }}"
             data-allergies='@json($allergies)'
             data-dietaries='@json($dietaries)'
             data-veg="{{ $isVeg ? '1' : '0' }}"
             data-is-restaurant-special="{{ !empty($product->is_restaurant_special) ? '1' : '0' }}"
             data-is-todays-special="{{ !empty($product->is_todays_special) ? '1' : '0' }}">
        <div class="flex flex-col gap-gutter-xs min-w-0 flex-1">
            <div class="flex items-center gap-gutter-xs flex-wrap">
                <span class="veg-dot-wrap {{ $dotClass }}" title="{{ $isVeg ? 'Vegetarian' : ($isBev ? 'Beverage' : 'Non-Vegetarian') }}"><span></span></span>
                @if(!empty($product->is_todays_special))
                    <span class="font-label text-label-md rounded-full bg-light-secondary-container text-light-on-secondary-container px-gutter-sm py-gutter-xs">Today's Special</span>
                @elseif(!empty($product->is_restaurant_special))
                    <span class="font-label text-label-md rounded-full bg-light-secondary-container text-light-on-secondary-container px-gutter-sm py-gutter-xs">Chef's Special</span>
                @elseif($product->is_popular ?? false)
                    <span class="font-label text-label-md rounded-full bg-light-secondary-container text-light-on-secondary-container px-gutter-sm py-gutter-xs">Popular</span>
                @endif
                @if($dietariesCount > 0)
                    <span class="font-label text-label-md text-light-on-surface-variant">{{ implode(' · ', array_slice($dietaries, 0, 2)) }}</span>
                @endif
            </div>

            <h3 class="font-title text-title-md text-light-on-surface">{{ $product->name }}</h3>

            @if($cleanDesc)
                <p class="font-body text-body-sm text-light-on-surface-variant line-clamp-2">{{ $cleanDesc }}</p>
            @endif

            @if($allergiesCount || $arImg)
                <div class="flex items-center gap-gutter-sm flex-wrap" onclick="event.stopPropagation()">
                    @if($allergiesCount)
                        <span class="font-label text-label-sm text-light-on-surface-variant underline decoration-dotted cursor-pointer"
                              onclick="openItemModalFromElement(this.closest('.menu-card'))">
                            Allergens ({{ $allergiesCount }})
                        </span>
                    @endif
                    @if($arImg)
                        <button type="button" onclick="openAR('{{ $jsArImg }}')"
                                class="font-label text-label-sm text-light-primary underline decoration-dotted bg-transparent border-0 p-0 cursor-pointer">
                            3D View
                        </button>
                    @endif
                </div>
            @endif

            <div class="flex items-center gap-gutter-sm pt-gutter-xs flex-wrap">
                <span class="font-title text-title-md text-light-on-surface tabular-nums">
                    £{{ number_format($price, 2) }}@if($variants->count())<span class="font-body text-body-sm text-light-on-surface-variant font-normal"> +</span>@endif
                </span>
                @if($price > 0)
                    <span class="font-body text-body-sm text-light-on-surface-variant line-through tabular-nums">£{{ number_format($appPrice, 2) }} apps</span>
                @endif
            </div>
        </div>

        <div class="flex flex-col items-center gap-gutter-xs shrink-0 w-24">
            @if($hasImage)
                <img src="{{ $imgUrl }}"
                     alt="{{ $product->name }}"
                     loading="lazy"
                     onerror="this.style.display='none'"
                     class="w-24 h-24 rounded object-cover bg-light-surface-container">
            @else
                <div class="w-24 h-20 rounded bg-light-surface-container-low border border-light-outline-variant/50 flex items-center justify-center text-light-on-surface-variant">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">restaurant</span>
                </div>
            @endif

            @if(!($isAdmin ?? false))
                @if(!$isStoreOpen)
                    <button type="button" disabled onclick="event.stopPropagation()"
                            class="w-full rounded-full bg-light-surface-container text-light-on-surface-variant py-gutter-xs px-gutter-sm text-center cursor-not-allowed opacity-70">
                        <span class="font-label text-label-md">Closed</span>
                    </button>
                @else
                    <form class="addCartForm w-full"
                          data-no-loader="true"
                          data-product="{{ $product->id }}"
                          data-product-id="{{ $product->id }}"
                          data-product-name="{{ $product->name }}"
                          data-variants='@json($variants)'
                          data-addons='@json($addons)'>
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="quantity" value="1" class="qtyInput">
                        <input type="hidden" name="variant_id" value="" class="variantId">

                        @if($hasCustom)
                            <button type="submit" onclick="event.stopPropagation()"
                                    class="w-full rounded-full bg-light-primary text-light-on-primary py-gutter-xs px-gutter-sm text-center hover:bg-light-primary-container transition-colors">
                                <span class="font-label text-label-md">Customize</span>
                            </button>
                        @else
                            <button type="submit" onclick="event.stopPropagation()"
                                    class="w-full rounded-full bg-light-surface-container-low border border-light-outline-variant py-gutter-xs px-gutter-sm text-center hover:bg-light-surface-container transition-colors">
                                <span class="font-label text-label-md text-light-primary">+ Add</span>
                            </button>
                        @endif
                    </form>
                @endif
            @endif
        </div>
    </article>
@elseif($cardLayout === 'featured')
    <article class="menu-card h-full rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md flex items-center justify-between gap-gutter-md col-span-2 cursor-pointer transition-colors hover:border-light-primary/50"
             onclick="openItemModalFromElement(this)"
             data-product-id="{{ $product->id }}"
             data-name="{{ $product->name }}"
             data-price="{{ (float) $price }}"
             data-app-price="{{ (float) $appPrice }}"
             data-desc="{{ $cleanDesc }}"
             data-img="{{ $imgUrl }}"
             data-is-veg="{{ $isVeg ? 'true' : 'false' }}"
             data-is-bev="{{ $isBev ? 'true' : 'false' }}"
             data-has-custom="{{ $hasCustom ? 'true' : 'false' }}"
             data-rating="{{ $avgRating ? number_format($avgRating, 1) : '' }}"
             data-ar-img="{{ $arImg }}"
             data-allergies='@json($allergies)'
             data-dietaries='@json($dietaries)'
             data-veg="{{ $isVeg ? '1' : '0' }}"
             data-is-restaurant-special="{{ !empty($product->is_restaurant_special) ? '1' : '0' }}"
             data-is-todays-special="{{ !empty($product->is_todays_special) ? '1' : '0' }}">
        <div class="flex flex-col gap-gutter-xs flex-1 min-w-0">
            <div class="flex items-center gap-gutter-xs flex-wrap">
                <span class="veg-dot-wrap {{ $dotClass }}" title="{{ $isVeg ? 'Vegetarian' : ($isBev ? 'Beverage' : 'Non-Vegetarian') }}"><span></span></span>
                @if(!empty($product->is_todays_special))
                    <span class="font-label text-label-md rounded-full bg-light-secondary-container text-light-on-secondary-container px-gutter-sm py-gutter-xs">Today's Special</span>
                @elseif(!empty($product->is_restaurant_special))
                    <span class="font-label text-label-md rounded-full bg-light-secondary-container text-light-on-secondary-container px-gutter-sm py-gutter-xs">Chef's Signature</span>
                @elseif($product->is_popular ?? false)
                    <span class="font-label text-label-md rounded-full bg-light-secondary-container text-light-on-secondary-container px-gutter-sm py-gutter-xs">Popular</span>
                @else
                    <span class="font-label text-label-md rounded-full bg-light-secondary-container text-light-on-secondary-container px-gutter-sm py-gutter-xs">House Favourite</span>
                @endif
                @if($saveAmount > 0)
                    <span class="font-label text-label-md text-success">Save £{{ number_format($saveAmount, 2) }} vs. apps</span>
                @endif
            </div>

            <h3 class="font-title text-title-lg text-light-on-surface">{{ $product->name }}</h3>

            @if($cleanDesc)
                <p class="font-body text-body-md text-light-on-surface-variant line-clamp-2">{{ $cleanDesc }}</p>
            @endif

            @if($allergiesCount || $dietariesCount || $arImg)
                <div class="flex items-center gap-gutter-md flex-wrap pt-gutter-xs" onclick="event.stopPropagation()">
                    @if($allergiesCount || $dietariesCount)
                        <div class="info-tooltip">
                            <span class="font-label text-label-sm text-light-on-surface-variant underline decoration-dotted inline-flex items-center gap-1">
                                <span class="material-symbols-outlined text-body-md" aria-hidden="true">info</span>
                                Allergens &amp; Dietary
                            </span>
                            <div class="tooltip-content">
                                <h6>Allergy Information</h6>
                                @if($allergiesCount)
                                    <p>{{ implode(', ', $allergies) }}</p>
                                @else
                                    <p>May contain common allergens.</p>
                                @endif
                                <h6 class="mt-2">Dietary</h6>
                                <p>{{ $dietariesCount ? implode(', ', $dietaries) : ($isVeg ? 'Vegetarian' : ($isBev ? 'Beverage' : 'Non-Vegetarian')) }}</p>
                            </div>
                        </div>
                    @endif
                    @if($arImg)
                        <button type="button" onclick="openAR('{{ $jsArImg }}')"
                                class="font-label text-label-sm text-light-primary underline decoration-dotted bg-transparent border-0 p-0 cursor-pointer">
                            3D View
                        </button>
                    @endif
                </div>
            @endif

            <div class="flex items-center gap-gutter-sm pt-gutter-xs">
                <span class="font-title text-title-lg text-light-on-surface tabular-nums">
                    £{{ number_format($price, 2) }}@if($variants->count())<span class="font-body text-body-sm text-light-on-surface-variant font-normal"> onwards</span>@endif
                </span>
                @if($price > 0)
                    <span class="font-body text-body-md text-light-on-surface-variant line-through tabular-nums">£{{ number_format($appPrice, 2) }} apps</span>
                @endif
            </div>
        </div>

        <div class="flex flex-col items-center gap-gutter-xs shrink-0 w-28">
            @if($hasImage)
                <img src="{{ $imgUrl }}"
                     alt="{{ $product->name }}"
                     loading="lazy"
                     onerror="this.style.display='none'"
                     class="w-28 h-28 rounded object-cover bg-light-surface-container">
            @else
                <div class="w-28 h-24 rounded bg-light-surface-container-low border border-light-outline-variant/50 flex items-center justify-center text-light-on-surface-variant">
                    <span class="material-symbols-outlined text-headline-md" aria-hidden="true">restaurant</span>
                </div>
            @endif

            @if(!($isAdmin ?? false))
                @if(!$isStoreOpen)
                    <button type="button" disabled onclick="event.stopPropagation()"
                            class="w-full rounded-full bg-light-surface-container text-light-on-surface-variant py-gutter-xs px-gutter-md cursor-not-allowed opacity-70">
                        <span class="font-label text-label-md">Closed</span>
                    </button>
                @else
                    <form class="addCartForm w-full"
                          data-no-loader="true"
                          data-product="{{ $product->id }}"
                          data-product-id="{{ $product->id }}"
                          data-product-name="{{ $product->name }}"
                          data-variants='@json($variants)'
                          data-addons='@json($addons)'>
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="quantity" value="1" class="qtyInput">
                        <input type="hidden" name="variant_id" value="" class="variantId">

                        <button type="submit" onclick="event.stopPropagation()"
                                class="w-full rounded-full bg-light-primary text-light-on-primary py-gutter-xs px-gutter-md hover:bg-light-primary-container transition-colors">
                            <span class="font-label text-label-md">{{ $hasCustom ? 'Customize' : '+ Add £' . number_format($price, 2) }}</span>
                        </button>
                    </form>
                @endif
            @endif
        </div>
    </article>
@elseif($cardLayout === 'compact')
    <article class="menu-card h-full rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md flex flex-col justify-between gap-gutter-sm cursor-pointer transition-colors hover:border-light-primary/50"
             onclick="openItemModalFromElement(this)"
             data-product-id="{{ $product->id }}"
             data-name="{{ $product->name }}"
             data-price="{{ (float) $price }}"
             data-app-price="{{ (float) $appPrice }}"
             data-desc="{{ $cleanDesc }}"
             data-img="{{ $imgUrl }}"
             data-is-veg="{{ $isVeg ? 'true' : 'false' }}"
             data-is-bev="{{ $isBev ? 'true' : 'false' }}"
             data-has-custom="{{ $hasCustom ? 'true' : 'false' }}"
             data-rating="{{ $avgRating ? number_format($avgRating, 1) : '' }}"
             data-ar-img="{{ $arImg }}"
             data-allergies='@json($allergies)'
             data-dietaries='@json($dietaries)'
             data-veg="{{ $isVeg ? '1' : '0' }}"
             data-is-restaurant-special="{{ !empty($product->is_restaurant_special) ? '1' : '0' }}"
             data-is-todays-special="{{ !empty($product->is_todays_special) ? '1' : '0' }}">
        @if($hasImage)
            <img src="{{ $imgUrl }}"
                 alt="{{ $product->name }}"
                 loading="lazy"
                 onerror="this.style.display='none'"
                 class="w-full h-28 rounded object-cover bg-light-surface-container">
        @else
            <div class="w-full h-24 rounded bg-light-surface-container-low border border-light-outline-variant/50 flex items-center justify-center text-light-on-surface-variant">
                <span class="material-symbols-outlined text-headline-md" aria-hidden="true">restaurant</span>
            </div>
        @endif

        <div class="flex flex-col gap-gutter-xs flex-1">
            <div class="flex items-center gap-gutter-xs flex-wrap">
                <span class="veg-dot-wrap {{ $dotClass }}" title="{{ $isVeg ? 'Vegetarian' : ($isBev ? 'Beverage' : 'Non-Vegetarian') }}"><span></span></span>
                @if(!empty($product->is_todays_special))
                    <span class="font-label text-label-sm rounded-full bg-light-secondary-container text-light-on-secondary-container px-gutter-sm py-0.5">Today's</span>
                @elseif(!empty($product->is_restaurant_special))
                    <span class="font-label text-label-sm rounded-full bg-light-secondary-container text-light-on-secondary-container px-gutter-sm py-0.5">Special</span>
                @endif
            </div>
            <h3 class="font-title text-title-md text-light-on-surface">{{ $product->name }}</h3>
            @if($cleanDesc)
                <p class="font-body text-body-sm text-light-on-surface-variant line-clamp-2">{{ $cleanDesc }}</p>
            @endif
        </div>

        <div class="flex items-center justify-between gap-gutter-xs pt-gutter-xs">
            <div class="flex items-baseline gap-1.5 min-w-0">
                <span class="font-title text-title-md text-light-on-surface tabular-nums">£{{ number_format($price, 2) }}</span>
                @if($price > 0)
                    <span class="font-body text-body-sm text-light-on-surface-variant line-through tabular-nums">£{{ number_format($appPrice, 2) }}</span>
                @endif
            </div>

            @if(!($isAdmin ?? false))
                @if(!$isStoreOpen)
                    <button type="button" disabled onclick="event.stopPropagation()"
                            class="rounded-full bg-light-surface-container text-light-on-surface-variant px-gutter-md py-gutter-xs cursor-not-allowed opacity-70">
                        <span class="font-label text-label-md">Closed</span>
                    </button>
                @else
                    <form class="addCartForm shrink-0"
                          data-no-loader="true"
                          data-product="{{ $product->id }}"
                          data-product-id="{{ $product->id }}"
                          data-product-name="{{ $product->name }}"
                          data-variants='@json($variants)'
                          data-addons='@json($addons)'>
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="quantity" value="1" class="qtyInput">
                        <input type="hidden" name="variant_id" value="" class="variantId">

                        <button type="submit" onclick="event.stopPropagation()"
                                class="rounded-full {{ $hasCustom ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface-container-low border border-light-outline-variant text-light-primary hover:bg-light-surface-container' }} px-gutter-md py-gutter-xs transition-colors">
                            <span class="font-label text-label-md">{{ $hasCustom ? 'Customize' : '+ Add' }}</span>
                        </button>
                    </form>
                @endif
            @endif
        </div>
    </article>
@else
    <article class="menu-card h-full rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md flex items-center justify-between gap-gutter-md cursor-pointer transition-colors hover:border-light-primary/50"
             onclick="openItemModalFromElement(this)"
             data-product-id="{{ $product->id }}"
             data-name="{{ $product->name }}"
             data-price="{{ (float) $price }}"
             data-app-price="{{ (float) $appPrice }}"
             data-desc="{{ $cleanDesc }}"
             data-img="{{ $imgUrl }}"
             data-is-veg="{{ $isVeg ? 'true' : 'false' }}"
             data-is-bev="{{ $isBev ? 'true' : 'false' }}"
             data-has-custom="{{ $hasCustom ? 'true' : 'false' }}"
             data-rating="{{ $avgRating ? number_format($avgRating, 1) : '' }}"
             data-ar-img="{{ $arImg }}"
             data-allergies='@json($allergies)'
             data-dietaries='@json($dietaries)'
             data-veg="{{ $isVeg ? '1' : '0' }}"
             data-is-restaurant-special="{{ !empty($product->is_restaurant_special) ? '1' : '0' }}"
             data-is-todays-special="{{ !empty($product->is_todays_special) ? '1' : '0' }}">
        <div class="flex flex-col justify-between h-full gap-gutter-xs flex-1 min-w-0">
            <div>
                <div class="flex items-center gap-gutter-xs flex-wrap mb-1">
                    <span class="veg-dot-wrap {{ $dotClass }}" title="{{ $isVeg ? 'Vegetarian' : ($isBev ? 'Beverage' : 'Non-Vegetarian') }}"><span></span></span>
                    @if(!empty($product->is_todays_special))
                        <span class="font-label text-label-sm rounded-full bg-light-secondary-container text-light-on-secondary-container px-gutter-sm py-0.5">Today's Special</span>
                    @elseif(!empty($product->is_restaurant_special))
                        <span class="font-label text-label-sm rounded-full bg-light-secondary-container text-light-on-secondary-container px-gutter-sm py-0.5">Chef's Special</span>
                    @elseif($product->is_popular ?? false)
                        <span class="font-label text-label-sm rounded-full bg-light-secondary-container text-light-on-secondary-container px-gutter-sm py-0.5">Popular</span>
                    @endif
                </div>
                <h3 class="font-title text-title-md text-light-on-surface">{{ $product->name }}</h3>
                @if($cleanDesc)
                    <p class="font-body text-body-sm text-light-on-surface-variant line-clamp-2 mt-0.5">{{ $cleanDesc }}</p>
                @endif

                @if($allergiesCount || $dietariesCount || $arImg)
                    <div class="flex items-center gap-gutter-sm flex-wrap mt-1.5" onclick="event.stopPropagation()">
                        @if($allergiesCount || $dietariesCount)
                            <div class="info-tooltip">
                                <span class="font-label text-label-sm text-light-on-surface-variant underline decoration-dotted inline-flex items-center gap-1">
                                    <span class="material-symbols-outlined text-body-md" aria-hidden="true">info</span>
                                    Info
                                </span>
                                <div class="tooltip-content">
                                    <h6>Allergy Information</h6>
                                    @if($allergiesCount)
                                        <p>{{ implode(', ', $allergies) }}</p>
                                    @else
                                        <p>May contain common allergens.</p>
                                    @endif
                                    <h6 class="mt-2">Dietary</h6>
                                    <p>{{ $dietariesCount ? implode(', ', $dietaries) : ($isVeg ? 'Vegetarian' : ($isBev ? 'Beverage' : 'Non-Vegetarian')) }}</p>
                                </div>
                            </div>
                        @endif
                        @if($arImg)
                            <button type="button" onclick="openAR('{{ $jsArImg }}')"
                                    class="font-label text-label-sm text-light-primary underline decoration-dotted bg-transparent border-0 p-0 cursor-pointer">
                                3D View
                            </button>
                        @endif
                    </div>
                @endif
            </div>

            <div class="flex items-center gap-gutter-sm pt-gutter-xs">
                <span class="font-title text-title-md text-light-on-surface tabular-nums">
                    £{{ number_format($price, 2) }}@if($variants->count())<span class="font-body text-body-sm text-light-on-surface-variant font-normal"> +</span>@endif
                </span>
                @if($price > 0)
                    <span class="font-body text-body-sm text-light-on-surface-variant line-through tabular-nums">£{{ number_format($appPrice, 2) }}</span>
                @endif
            </div>
        </div>

        <div class="flex flex-col items-center gap-gutter-xs shrink-0 w-20">
            @if($hasImage)
                <img src="{{ $imgUrl }}"
                     alt="{{ $product->name }}"
                     loading="lazy"
                     onerror="this.style.display='none'"
                     class="w-20 h-20 rounded object-cover bg-light-surface-container">
            @else
                <div class="w-20 h-16 rounded bg-light-surface-container-low border border-light-outline-variant/50 flex items-center justify-center text-light-on-surface-variant">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">restaurant</span>
                </div>
            @endif

            @if(!($isAdmin ?? false))
                @if(!$isStoreOpen)
                    <button type="button" disabled onclick="event.stopPropagation()"
                            class="w-full rounded-full bg-light-surface-container text-light-on-surface-variant py-gutter-xs px-gutter-sm cursor-not-allowed opacity-70">
                        <span class="font-label text-label-md">Closed</span>
                    </button>
                @else
                    <form class="addCartForm w-full"
                          data-no-loader="true"
                          data-product="{{ $product->id }}"
                          data-product-id="{{ $product->id }}"
                          data-product-name="{{ $product->name }}"
                          data-variants='@json($variants)'
                          data-addons='@json($addons)'>
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="quantity" value="1" class="qtyInput">
                        <input type="hidden" name="variant_id" value="" class="variantId">

                        <button type="submit" onclick="event.stopPropagation()"
                                class="w-full rounded-full {{ $hasCustom ? 'bg-light-primary text-light-on-primary hover:bg-light-primary-container' : 'bg-light-surface-container-low border border-light-outline-variant text-light-primary hover:bg-light-surface-container' }} py-gutter-xs px-gutter-sm transition-colors">
                            <span class="font-label text-label-md">{{ $hasCustom ? 'Customize' : '+ Add' }}</span>
                        </button>
                    </form>
                @endif
            @endif
        </div>
    </article>
@endif
