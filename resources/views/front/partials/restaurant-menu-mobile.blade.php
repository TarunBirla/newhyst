@php
    $activeCat      = $activeCat ?? request()->segment(3);
    $reviewsCount   = $restaurant->reviews ? $restaurant->reviews->count() : 0;
    $avgRatingVal   = $reviewsCount > 0 ? $restaurant->reviews->avg('rating') : 0;
    $ratingText     = $avgRatingVal > 0 ? number_format($avgRatingVal, 1) : 'New';
    $dietaryBadges  = !empty($restaurant->dietary_categories) && is_array($restaurant->dietary_categories)
        ? array_map('ucfirst', array_slice($restaurant->dietary_categories, 0, 2))
        : [];
    $cuisineLabel   = $restaurant->cuisine ?: (!empty($dietaryBadges) ? implode(' & ', $dietaryBadges) : 'Local Kitchen');
    $deliveryLabel  = $restaurant->self_delivery ? 'Direct Delivery' : 'Uber Direct';
    $deliveryTime   = $restaurant->delivery_time ?? '25–35 min';
    $deliveryFee    = (float) ($deliveryFee ?? $restaurant->delivery_fee ?? optional($restaurant->deliveryCharges->first())->delivery_charge ?? 1.99);
    $isFav          = auth()->check() && \App\Models\RestaurantFavorite::where('restaurant_id', $restaurant->id)->where('user_id', auth()->id())->exists();
    $isStoreOpen    = $restaurant->is_open ?? true;
    $foodiePosts    = $foodieCirclePosts ?? collect();
    $circleCount    = $foodiePosts->count() > 0 ? $foodiePosts->count() : ($recentOrdersCount ?? 0);
    $circleNames    = $foodiePosts->pluck('user.name')->filter()->unique()->take(2)->values();
    $circleInitials = $foodiePosts->pluck('user.name')->filter()->unique()->take(3)->map(fn($n) => strtoupper(substr($n, 0, 1)))->values();
    $activeCoupons  = $activeCoupons ?? collect();
    $todaysSpecialCount     = $products->where('is_todays_special', 1)->count();
    $restaurantSpecialCount = $products->where('is_restaurant_special', 1)->count();
@endphp

<div class="block lg:hidden bg-light-surface text-light-on-surface font-body antialiased">
    <div class="max-w-md mx-auto bg-light-surface flex flex-col pb-24 relative">

        {{-- Contextual Detail Sub-Header (Below Existing Site Header) --}}
        <div class="bg-light-surface border-b border-light-outline-variant px-page-margin py-gutter-md flex items-center justify-between gap-gutter-sm">
            <div class="flex items-center gap-gutter-sm min-w-0">
                <a href="{{ route('front.restaurants') }}" aria-label="Back to restaurants"
                   class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-light-surface-container-low border border-light-outline-variant text-light-on-surface shrink-0">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                </a>
                <div class="flex flex-col min-w-0">
                    <span class="font-title text-title-md text-light-on-surface truncate">{{ $restaurant->name }}</span>
                    <span class="font-body text-body-sm text-light-on-surface-variant truncate">0% Markup • {{ $restaurant->location ?? $restaurant->city ?? 'Hounslow' }}</span>
                </div>
            </div>

            <div class="flex items-center gap-gutter-xs shrink-0">
                <button type="button" onclick="openCompareDrawer()"
                        class="inline-flex items-center gap-gutter-xs rounded-full bg-success-container text-on-success-container px-gutter-sm py-gutter-xs">
                    <span class="material-symbols-outlined text-body-md" aria-hidden="true">compare_arrows</span>
                    <span class="font-label text-label-md">Save 28%</span>
                </button>
                <button type="button"
                        aria-label="Save {{ $restaurant->name }} to favourites"
                        onclick="toggleRestaurantFavorite(this)"
                        class="fav-toggle-btn inline-flex items-center justify-center w-9 h-9 rounded-full bg-light-surface-container-lowest border border-light-outline-variant {{ $isFav ? 'text-light-primary' : 'text-light-on-surface' }}">
                    <span class="material-symbols-outlined text-title-md fav-icon"
                          style="font-variation-settings: 'FILL' {{ $isFav ? 1 : 0 }};"
                          aria-hidden="true">{{ $isFav ? 'favorite' : 'favorite_border' }}</span>
                </button>
            </div>
        </div>

        {{-- Restaurant Hero & Info --}}
        <main class="flex flex-col gap-gutter-lg">
            <section aria-label="Restaurant overview" class="px-page-margin pt-gutter-md flex flex-col gap-gutter-md">
                <div class="relative h-44 rounded-lg overflow-hidden border border-light-outline-variant bg-light-inverse-surface">
                    @if($restaurant->banners && $restaurant->banners->count())
                        <div class="hero-slider">
                            @foreach($restaurant->banners as $bIdx => $banner)
                                <div class="hero-slide {{ $bIdx === 0 ? 'active' : '' }}">
                                    <picture class="w-full h-full block">
                                        @if($banner->mobile_img && file_exists(public_path($banner->mobile_img)))
                                            <source media="(max-width: 767px)" srcset="{{ asset($banner->mobile_img) }}">
                                        @endif
                                        <img src="{{ asset($banner->image) }}" alt="{{ $restaurant->name }}" class="w-full h-44 object-cover">
                                    </picture>
                                </div>
                            @endforeach
                        </div>
                    @elseif($restaurant->image)
                        <img src="{{ asset('storage/' . $restaurant->image) }}"
                             alt="{{ $restaurant->name }}"
                             class="w-full h-44 object-cover">
                    @else
                        <div class="w-full h-44 bg-gradient-to-br from-light-inverse-surface via-light-primary-container/60 to-light-inverse-surface"></div>
                    @endif

                    <div class="absolute inset-0 bg-gradient-to-t from-light-inverse-surface via-light-inverse-surface/75 to-transparent z-[1]"></div>

                    <div class="absolute top-gutter-md left-gutter-md right-gutter-md flex items-center justify-between gap-gutter-sm z-[2]">
                        <span class="font-label text-label-md rounded-full bg-success text-on-success px-gutter-md py-gutter-xs">
                            True Menu Prices
                        </span>
                        <span class="font-mono text-mono-md rounded-full bg-light-inverse-surface/90 text-light-inverse-on-surface px-gutter-sm py-gutter-xs tabular-nums">
                            {{ $deliveryTime }}
                        </span>
                    </div>

                    <div class="absolute bottom-0 left-0 right-0 p-gutter-lg flex flex-col gap-gutter-xs z-[2]">
                        <h1 class="font-headline text-headline-lg-mobile text-light-on-primary truncate">
                            {{ $restaurant->name }}
                        </h1>
                        <p class="font-body text-body-sm text-light-inverse-on-surface truncate">
                            {{ $cuisineLabel }}
                            @if(!empty($dietaryBadges)) • {{ implode(' • ', $dietaryBadges) }} @endif
                            @if($restaurant->hygiene_rating) • {{ $restaurant->hygiene_rating }}/5 Hygiene @endif
                        </p>
                    </div>
                </div>

                {{-- Key Metrics & Foodie Circle Row --}}
                <div class="rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md flex flex-col gap-gutter-sm">
                    <div class="flex items-center justify-between gap-gutter-sm">
                        <div class="flex items-center gap-gutter-sm flex-wrap">
                            <span class="font-mono text-mono-md text-light-on-surface tabular-nums">{{ $ratingText }} ★ ({{ $reviewsCount }})</span>
                            <span id="mobileMetricDelivery" class="font-body text-body-sm text-light-on-surface-variant">• {{ $deliveryLabel }} £{{ number_format($deliveryFee, 2) }}</span>
                        </div>
                        <button id="fulfilment-toggle-mobile" type="button" onclick="toggleFulfilmentMode()"
                                class="rounded-full bg-light-surface-container-low border border-light-outline-variant px-gutter-md py-gutter-xs">
                            <span id="fulfilment-label-mobile" class="font-label text-label-md text-light-primary">Delivery</span>
                        </button>
                    </div>

                    <a href="{{ route('front.community.index') }}" class="flex items-center gap-gutter-sm pt-gutter-xs border-t border-light-outline-variant/60 no-underline">
                        <div class="flex -space-x-1.5 shrink-0">
                            @if($circleInitials->count())
                                @foreach($circleInitials as $ciIdx => $initial)
                                    <span class="w-6 h-6 rounded-full {{ $ciIdx === 0 ? 'bg-light-primary text-light-on-primary' : ($ciIdx === 1 ? 'bg-light-secondary text-light-on-secondary' : 'bg-light-tertiary text-light-on-tertiary') }} text-label-sm flex items-center justify-center border border-light-surface-container-lowest">{{ $initial }}</span>
                                @endforeach
                            @else
                                <span class="w-6 h-6 rounded-full bg-light-primary text-light-on-primary text-label-sm flex items-center justify-center border border-light-surface-container-lowest">H</span>
                                <span class="w-6 h-6 rounded-full bg-light-secondary text-light-on-secondary text-label-sm flex items-center justify-center border border-light-surface-container-lowest">C</span>
                            @endif
                        </div>
                        <span class="font-body text-body-sm text-light-on-surface-variant">
                            @if($circleNames->count() >= 2)
                                {{ $circleNames[0] }}, {{ $circleNames[1] }} &amp; Foodie Circle shared picks here
                            @elseif($circleCount > 0)
                                {{ $circleCount }} Foodie Circle {{ Str::plural('order', $circleCount) }} at {{ $restaurant->name }}
                            @else
                                Share your dining pick with Foodie Circle
                            @endif
                        </span>
                    </a>
                </div>

                @if(!$isStoreOpen)
                    <div class="rounded-lg bg-light-error-container border border-light-outline-variant p-gutter-md text-light-on-error-container">
                        <p class="font-title text-title-md">Store Currently Closed</p>
                        <p class="font-body text-body-sm mt-0.5">Today's Hours: {{ $restaurant->today_hours_text }}</p>
                    </div>
                @endif

                @if($eligibleOffer ?? false)
                    <div class="rounded-lg bg-success-container p-gutter-md text-on-success-container">
                        <p class="font-label text-label-md">
                            OFFER: {{ $eligibleOffer->title }} —
                            {{ $eligibleOffer->value_type === 'percentage' ? rtrim(rtrim($eligibleOffer->value, '0'), '.') . '% OFF' : '£' . rtrim(rtrim($eligibleOffer->value, '0'), '.') . ' OFF' }}
                        </p>
                        <p class="font-body text-body-sm">Min order £{{ number_format($eligibleOffer->min_order_value, 2) }}</p>
                    </div>
                @endif

                @if($activeCoupons->count())
                    <div class="flex items-center gap-gutter-sm overflow-x-auto no-scrollbar">
                        @foreach($activeCoupons as $coupon)
                            <div class="min-w-[240px] shrink-0 rounded-lg bg-light-surface-container-lowest border border-dashed border-light-primary/50 p-gutter-md flex items-center justify-between gap-gutter-sm">
                                <div>
                                    <span class="inline-block rounded-full bg-light-primary text-light-on-primary font-mono text-label-sm px-2 py-0.5">{{ strtoupper($coupon->code) }}</span>
                                    <p class="font-title text-title-md text-light-on-surface mt-1">
                                        {{ $coupon->type == 'percentage' ? rtrim(rtrim($coupon->value, '0'), '.') . '% OFF' : '£' . number_format($coupon->value, 2) . ' OFF' }}
                                    </p>
                                    <p class="font-body text-body-sm text-light-on-surface-variant">Min £{{ number_format($coupon->min_order_amount, 2) }}</p>
                                </div>
                                <button type="button" onclick="copyCouponCode(this, '{{ $coupon->code }}')"
                                        class="rounded-full bg-light-surface-container-low border border-light-outline-variant px-gutter-sm py-1 font-label text-label-sm text-light-primary shrink-0">
                                    Copy
                                </button>
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- Mobile Search & Quick Filters --}}
                <div class="flex flex-col gap-gutter-sm">
                    <form role="search" onsubmit="event.preventDefault();" class="flex items-center gap-gutter-sm rounded-full bg-light-surface-container-lowest border border-light-outline-variant pl-gutter-md pr-gutter-sm py-gutter-xs focus-within:border-light-primary">
                        <span class="material-symbols-outlined text-title-md text-light-on-surface-variant" aria-hidden="true">search</span>
                        <input id="liveSearchInputMobile"
                               type="search"
                               value="{{ $search ?? request('search') }}"
                               aria-label="Search {{ $restaurant->name }} menu"
                               placeholder="Search dishes..."
                               autocomplete="off"
                               class="hyst-search-input w-full border-0 bg-transparent p-0 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:ring-0 focus:outline-none">
                        <button id="clearSearchBtnMobile"
                                type="button"
                                onclick="clearMenuSearch()"
                                style="display: {{ request()->filled('search') ? 'inline-flex' : 'none' }};"
                                class="rounded-full bg-light-surface-container-low px-gutter-sm py-1 font-label text-label-sm text-light-on-surface-variant">
                            Clear
                        </button>
                    </form>

                    <div class="flex items-center gap-gutter-xs overflow-x-auto no-scrollbar">
                        <button id="vegToggleMobile"
                                type="button"
                                onclick="toggleVeg()"
                                class="veg-filter-btn shrink-0 inline-flex items-center gap-1.5 rounded-full bg-light-surface-container-lowest border border-light-outline-variant px-gutter-md py-gutter-xs font-label text-label-md text-light-on-surface">
                            <span class="w-2 h-2 rounded-full bg-success"></span>
                            <span>Veg only</span>
                        </button>
                        @if($todaysSpecialCount > 0)
                            <button type="button" data-filter="todays" onclick="filterBySpecial('todays', this)"
                                    class="special-filter-btn shrink-0 rounded-full bg-light-surface-container-lowest border border-light-outline-variant px-gutter-md py-gutter-xs font-label text-label-md text-light-on-surface">
                                ⚡ Today's ({{ $todaysSpecialCount }})
                            </button>
                        @endif
                        @if($restaurantSpecialCount > 0)
                            <button type="button" data-filter="restaurant" onclick="filterBySpecial('restaurant', this)"
                                    class="special-filter-btn shrink-0 rounded-full bg-light-surface-container-lowest border border-light-outline-variant px-gutter-md py-gutter-xs font-label text-label-md text-light-on-surface">
                                🌟 Special ({{ $restaurantSpecialCount }})
                            </button>
                        @endif
                        <span id="productCountMobile" class="product-count-badge shrink-0 rounded-full bg-light-surface-container px-gutter-md py-gutter-xs font-mono text-label-md text-light-on-surface-variant tabular-nums">
                            {{ $products->count() }} {{ Str::plural('item', $products->count()) }}
                        </span>
                    </div>
                </div>
            </section>

            {{-- Sticky Category Pills (Sits cleanly below site header) --}}
            <nav aria-label="Menu categories" class="sticky top-[68px] z-20 bg-light-surface border-b border-light-outline-variant px-page-margin py-gutter-sm flex items-center gap-gutter-sm overflow-x-auto no-scrollbar">
                <a href="{{ url('/restaurant/' . $restaurant->slug) }}"
                   data-slug=""
                   data-name="All Items"
                   class="cat-tab shrink-0 rounded-full px-gutter-md py-gutter-xs transition-colors {{ !$activeCat ? 'bg-light-primary text-light-on-primary active' : 'bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface' }}">
                    <span class="font-label text-label-md">All</span>
                </a>
                @foreach($categories as $cat)
                    <a href="{{ url('/restaurant/' . $restaurant->slug . '/' . $cat->slug) }}"
                       data-slug="{{ $cat->slug }}"
                       data-name="{{ $cat->name }}"
                       class="cat-tab shrink-0 rounded-full px-gutter-md py-gutter-xs transition-colors {{ $activeCat === $cat->slug ? 'bg-light-primary text-light-on-primary active' : 'bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface' }}">
                        <span class="font-label text-label-md">{{ $cat->name }}</span>
                    </a>
                @endforeach
            </nav>

            <div id="searchLoaderMobile" class="hidden px-page-margin font-body text-body-sm text-light-on-surface-variant">
                Updating menu…
            </div>

            {{-- Menu Sections --}}
            <div id="productsGridMobile" class="flex flex-col gap-gutter-lg">
                @include('front.partials.restaurant-products-grid', [
                    'products'   => $products,
                    'categories' => $categories,
                    'restaurant' => $restaurant,
                    'isAdmin'    => $isAdmin ?? false,
                    'mode'       => 'mobile',
                ])
            </div>
        </main>

        {{-- Floating Basket Pill --}}
        <div id="mobileBasketPill" class="hidden fixed bottom-4 left-0 right-0 z-30 max-w-md mx-auto px-page-margin">
            <button type="button" onclick="openCompareDrawer()"
                    class="w-full rounded-full bg-light-primary text-light-on-primary px-gutter-xl py-gutter-md flex items-center justify-between gap-gutter-md shadow-lg transition-transform duration-state-change ease-state-change active:scale-95">
                <span class="inline-flex items-center gap-gutter-sm">
                    <span id="mobileBasketCount" class="font-mono text-mono-md rounded-full bg-light-on-primary text-light-primary w-6 h-6 inline-flex items-center justify-center tabular-nums">0</span>
                    <span id="mobileBasketLabel" class="font-label text-label-lg">View basket • Save £0.00</span>
                </span>
                <span id="mobileBasketTotal" class="font-mono text-mono-md tabular-nums">£0.00</span>
            </button>
        </div>

    </div>
</div>
