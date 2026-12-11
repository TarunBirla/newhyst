@php
    $activeCat      = $activeCat ?? request()->segment(3);
    $reviewsCount   = $restaurant->reviews ? $restaurant->reviews->count() : 0;
    $avgRatingVal   = $reviewsCount > 0 ? $restaurant->reviews->avg('rating') : 0;
    $ratingText     = $avgRatingVal > 0 ? number_format($avgRatingVal, 1) : 'New';
    $dietaryBadges  = !empty($restaurant->dietary_categories) && is_array($restaurant->dietary_categories)
        ? array_map('ucfirst', array_slice($restaurant->dietary_categories, 0, 2))
        : [];
    $cuisineLabel   = $restaurant->cuisine ?: (!empty($dietaryBadges) ? implode(' & ', $dietaryBadges) : 'Local Kitchen');
    $fullAddress    = collect([$restaurant->address, $restaurant->location, $restaurant->city, $restaurant->postcode])
        ->filter()->unique()->implode(', ');
    $deliveryLabel  = $restaurant->self_delivery ? 'Direct Delivery' : 'Uber Direct';
    $deliveryTime   = $restaurant->delivery_time ?? '25–35 min';
    $deliveryFee    = (float) ($deliveryFee ?? $restaurant->delivery_fee ?? optional($restaurant->deliveryCharges->first())->delivery_charge ?? 1.99);
    $isFav          = auth()->check() && \App\Models\RestaurantFavorite::where('restaurant_id', $restaurant->id)->where('user_id', auth()->id())->exists();
    $isStoreOpen    = $restaurant->is_open ?? true;
    $foodiePosts    = $foodieCirclePosts ?? collect();
    $circleCount    = $foodiePosts->count() > 0 ? $foodiePosts->count() : ($recentOrdersCount ?? 0);
    $circleInitials = $foodiePosts->pluck('user.name')->filter()->unique()->take(3)->map(fn($n) => strtoupper(substr($n, 0, 1)))->values();
    $activeCoupons  = $activeCoupons ?? collect();
    $todaysSpecialCount     = $products->where('is_todays_special', 1)->count();
    $restaurantSpecialCount = $products->where('is_restaurant_special', 1)->count();
@endphp

<div class="hidden lg:block bg-light-surface text-light-on-surface font-body antialiased">
    <main class="max-w-7xl w-full mx-auto px-gutter-xl py-section flex flex-col gap-gutter-xl">

        {{-- Back Link & Address --}}
        <div class="flex items-center justify-between gap-gutter-lg">
            <a href="{{ route('front.restaurants') }}" class="inline-flex items-center gap-gutter-xs text-light-primary hover:underline">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                <span class="font-label text-label-lg">All {{ $restaurant->city ?? 'Hounslow' }} restaurants</span>
            </a>
            @if($fullAddress)
                <span class="font-body text-body-md text-light-on-surface-variant">{{ $fullAddress }}</span>
            @endif
        </div>

        {{-- Restaurant Banner --}}
        <section aria-label="{{ $restaurant->name }} overview" class="relative h-64 rounded-xl overflow-hidden border border-light-outline-variant bg-light-inverse-surface">
            @if($restaurant->banners && $restaurant->banners->count())
                <div class="hero-slider">
                    @foreach($restaurant->banners as $bIdx => $banner)
                        <div class="hero-slide {{ $bIdx === 0 ? 'active' : '' }}">
                            <img src="{{ asset($banner->image) }}" alt="{{ $restaurant->name }}" class="w-full h-64 object-cover">
                        </div>
                    @endforeach
                </div>
            @elseif($restaurant->image)
                <img src="{{ asset('storage/' . $restaurant->image) }}"
                     alt="{{ $restaurant->name }}"
                     class="w-full h-64 object-cover">
            @else
                <div class="w-full h-64 bg-gradient-to-br from-light-inverse-surface via-light-primary-container/60 to-light-inverse-surface"></div>
            @endif

            <div class="absolute inset-0 bg-gradient-to-r from-light-inverse-surface via-light-inverse-surface/85 to-light-inverse-surface/25 z-[1]"></div>

            <div class="absolute inset-0 p-section flex flex-col justify-between z-[2]">
                <div class="flex items-center justify-between gap-gutter-md">
                    <div class="flex items-center gap-gutter-sm flex-wrap">
                        <span class="font-label text-label-md rounded-full bg-success text-on-success px-gutter-md py-gutter-xs">
                            0% Markup • True Menu Prices
                        </span>
                        @if($restaurant->hygiene_rating || !empty($dietaryBadges))
                            <span class="font-label text-label-md rounded-full bg-light-secondary-container text-light-on-secondary-container px-gutter-md py-gutter-xs">
                                @if($restaurant->hygiene_rating)
                                    {{ $restaurant->hygiene_rating }}/5 Hygiene
                                @endif
                                @if($restaurant->hygiene_rating && !empty($dietaryBadges)) • @endif
                                @if(!empty($dietaryBadges))
                                    {{ implode(' • ', $dietaryBadges) }}
                                @endif
                            </span>
                        @endif
                        @if(!$isStoreOpen)
                            <span class="font-label text-label-md rounded-full bg-light-error text-light-on-error px-gutter-md py-gutter-xs">
                                Currently Closed
                            </span>
                        @endif
                    </div>

                    <button type="button"
                            aria-label="Save {{ $restaurant->name }} to favourites"
                            onclick="toggleRestaurantFavorite(this)"
                            class="fav-toggle-btn inline-flex items-center justify-center w-10 h-10 rounded-full bg-light-surface-container-lowest border border-light-outline-variant {{ $isFav ? 'text-light-primary' : 'text-light-on-surface' }} transition-colors hover:border-light-primary">
                        <span class="material-symbols-outlined text-title-lg fav-icon"
                              style="font-variation-settings: 'FILL' {{ $isFav ? 1 : 0 }};"
                              aria-hidden="true">{{ $isFav ? 'favorite' : 'favorite_border' }}</span>
                    </button>
                </div>

                <div class="flex items-end justify-between gap-gutter-lg">
                    <div class="flex flex-col gap-gutter-xs min-w-0">
                        <h1 class="font-display text-display-lg text-light-on-primary truncate">
                            {{ $restaurant->name }}
                        </h1>
                        <p class="font-body text-body-lg text-light-inverse-on-surface">
                            {{ $cuisineLabel }} • {{ $ratingText }} ★ ({{ $reviewsCount }}) • {{ $deliveryTime }} {{ $deliveryLabel }}
                        </p>
                    </div>

                    <a href="{{ route('front.community.index') }}"
                       class="flex items-center gap-gutter-sm rounded-full bg-light-inverse-surface/90 border border-light-outline/30 px-gutter-md py-gutter-xs shrink-0 hover:bg-light-inverse-surface transition-colors">
                        <div class="flex -space-x-1.5">
                            @if($circleInitials->count())
                                @foreach($circleInitials as $ciIdx => $initial)
                                    <span class="w-6 h-6 rounded-full {{ $ciIdx % 2 === 0 ? 'bg-light-primary text-light-on-primary' : 'bg-light-secondary text-light-on-secondary' }} text-label-sm flex items-center justify-center">{{ $initial }}</span>
                                @endforeach
                            @else
                                <span class="w-6 h-6 rounded-full bg-light-primary text-light-on-primary text-label-sm flex items-center justify-center">H</span>
                                <span class="w-6 h-6 rounded-full bg-light-secondary text-light-on-secondary text-label-sm flex items-center justify-center">C</span>
                            @endif
                        </div>
                        <span class="font-label text-label-md text-light-inverse-on-surface">
                            @if($circleCount > 0)
                                {{ $circleCount }} Foodie Circle {{ Str::plural('order', $circleCount) }}
                            @else
                                Foodie Circle Verified
                            @endif
                        </span>
                    </a>
                </div>
            </div>
        </section>

        {{-- Store Closed Banner --}}
        @if(!$isStoreOpen)
            <div class="rounded-lg bg-light-error-container border border-light-outline-variant px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-md text-light-on-error-container">
                <div class="flex items-center gap-gutter-md">
                    <span class="material-symbols-outlined text-headline-md" aria-hidden="true">schedule</span>
                    <div>
                        <p class="font-title text-title-md">Store Currently Closed</p>
                        <p class="font-body text-body-sm">{{ $restaurant->name }} is not accepting orders right now. Today's hours: {{ $restaurant->today_hours_text }}</p>
                    </div>
                </div>
            </div>
        @endif

        {{-- Welcome Announcement Marquee --}}
        @php
            $welcomeMsg = trim($restaurant->welcome_message ?? '');
        @endphp
        @if($welcomeMsg)
            <div class="res-welcome-marquee-wrapper rounded-lg border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-gutter-sm flex items-center gap-gutter-md overflow-hidden">
                <span class="rounded-full bg-light-primary text-light-on-primary font-label text-label-sm px-gutter-md py-gutter-xs shrink-0 inline-flex items-center gap-1 uppercase tracking-wider">
                    <span class="material-symbols-outlined text-body-md" aria-hidden="true">campaign</span>
                    Welcome
                </span>
                <div class="res-welcome-marquee-track-container flex-1 overflow-hidden whitespace-nowrap">
                    <div class="res-welcome-marquee-content">
                        <span class="font-body text-body-md text-light-on-surface pr-12">{{ $welcomeMsg }}</span>
                        <span class="font-body text-body-md text-light-on-surface pr-12" aria-hidden="true">{{ $welcomeMsg }}</span>
                    </div>
                </div>
            </div>
        @endif

        {{-- Coupons & Eligible Offers --}}
        @if($activeCoupons->count() || ($eligibleOffer ?? false))
            <div class="flex flex-col gap-gutter-md">
                @if($eligibleOffer ?? false)
                    <div class="rounded-lg bg-success-container border border-success/20 px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-md">
                        <div class="flex items-center gap-gutter-sm">
                            <span class="rounded-full bg-success text-on-success font-label text-label-sm px-gutter-sm py-gutter-xs uppercase">Unlocked Offer</span>
                            <span class="font-label text-label-lg text-on-success-container">
                                {{ $eligibleOffer->title }} —
                                @if($eligibleOffer->value_type === 'percentage')
                                    {{ rtrim(rtrim($eligibleOffer->value, '0'), '.') }}% OFF
                                @else
                                    £{{ rtrim(rtrim($eligibleOffer->value, '0'), '.') }} OFF
                                @endif
                            </span>
                        </div>
                        <span class="font-body text-body-sm text-on-success-container">
                            Min order £{{ number_format($eligibleOffer->min_order_value, 2) }} • Valid until {{ \Carbon\Carbon::parse($eligibleOffer->end_date)->format('d M Y') }}
                        </span>
                    </div>
                @endif

                @if($activeCoupons->count())
                    <div class="flex items-center gap-gutter-md overflow-x-auto no-scrollbar pb-1">
                        @foreach($activeCoupons as $coupon)
                            <div class="min-w-[290px] shrink-0 rounded-lg bg-light-surface-container-lowest border border-dashed border-light-primary/50 p-gutter-md flex items-center justify-between gap-gutter-md">
                                <div class="flex flex-col gap-gutter-xs">
                                    <div class="flex items-center gap-gutter-sm">
                                        <span class="rounded-full bg-light-primary text-light-on-primary font-mono text-label-sm px-gutter-sm py-0.5">
                                            {{ strtoupper($coupon->code) }}
                                        </span>
                                        <span class="font-title text-title-md text-light-on-surface">
                                            @if($coupon->type == 'percentage')
                                                {{ rtrim(rtrim($coupon->value, '0'), '.') }}% OFF
                                            @else
                                                £{{ number_format($coupon->value, 2) }} OFF
                                            @endif
                                        </span>
                                    </div>
                                    <span class="font-body text-body-sm text-light-on-surface-variant">
                                        Min order £{{ number_format($coupon->min_order_amount, 2) }}
                                        @if($coupon->expires_at) • Ends {{ $coupon->expires_at->format('d M') }} @endif
                                    </span>
                                </div>
                                <button type="button"
                                        onclick="copyCouponCode(this, '{{ $coupon->code }}')"
                                        class="rounded-full bg-light-surface-container-low border border-light-outline-variant px-gutter-md py-gutter-xs font-label text-label-md text-light-primary hover:bg-light-primary hover:text-light-on-primary transition-colors shrink-0">
                                    Copy
                                </button>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        {{-- 12-Column Split: Menu (8 Cols) + Sticky Basket (4 Cols) --}}
        <div class="grid grid-cols-12 gap-gutter-xl items-start">

            {{-- Left 8 Columns: Search, Filters, Categories & Dish Grid --}}
            <div class="col-span-8 flex flex-col gap-gutter-lg min-w-0">

                {{-- Search + Filter Toolbar --}}
                <div class="flex flex-wrap items-center justify-between gap-gutter-md">
                    <form role="search" onsubmit="event.preventDefault();" class="flex-1 min-w-[260px] flex items-center gap-gutter-sm rounded-full bg-light-surface-container-lowest border border-light-outline-variant pl-gutter-lg pr-gutter-sm py-gutter-xs focus-within:border-light-primary">
                        <span class="material-symbols-outlined text-title-lg text-light-on-surface-variant" aria-hidden="true">search</span>
                        <input id="liveSearchInputDesktop"
                               type="search"
                               value="{{ $search ?? request('search') }}"
                               aria-label="Search {{ $restaurant->name }} menu"
                               placeholder="Search dishes, biryani, curries, naan..."
                               autocomplete="off"
                               class="hyst-search-input w-full border-0 bg-transparent p-0 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:ring-0 focus:outline-none">
                        <button id="clearSearchBtnDesktop"
                                type="button"
                                onclick="clearMenuSearch()"
                                style="display: {{ request()->filled('search') ? 'inline-flex' : 'none' }};"
                                class="rounded-full bg-light-surface-container-low px-gutter-sm py-1 font-label text-label-sm text-light-on-surface-variant hover:text-light-on-surface">
                            Clear
                        </button>
                    </form>

                    <div class="flex items-center gap-gutter-sm flex-wrap">
                        <button id="vegToggleDesktop"
                                type="button"
                                onclick="toggleVeg()"
                                class="veg-filter-btn inline-flex items-center gap-gutter-xs rounded-full bg-light-surface-container-lowest border border-light-outline-variant px-gutter-md py-gutter-xs font-label text-label-md text-light-on-surface transition-colors">
                            <span class="w-2.5 h-2.5 rounded-full bg-success"></span>
                            <span>Veg only</span>
                        </button>

                        @if($todaysSpecialCount > 0)
                            <button type="button"
                                    data-filter="todays"
                                    onclick="filterBySpecial('todays', this)"
                                    class="special-filter-btn inline-flex items-center gap-gutter-xs rounded-full bg-light-surface-container-lowest border border-light-outline-variant px-gutter-md py-gutter-xs font-label text-label-md text-light-on-surface transition-colors">
                                <span>⚡ Today's Special ({{ $todaysSpecialCount }})</span>
                            </button>
                        @endif

                        @if($restaurantSpecialCount > 0)
                            <button type="button"
                                    data-filter="restaurant"
                                    onclick="filterBySpecial('restaurant', this)"
                                    class="special-filter-btn inline-flex items-center gap-gutter-xs rounded-full bg-light-surface-container-lowest border border-light-outline-variant px-gutter-md py-gutter-xs font-label text-label-md text-light-on-surface transition-colors">
                                <span>🌟 Chef's Special ({{ $restaurantSpecialCount }})</span>
                            </button>
                        @endif

                        <span id="productCountDesktop" class="product-count-badge rounded-full bg-light-surface-container px-gutter-md py-gutter-xs font-mono text-mono-md text-light-on-surface-variant tabular-nums">
                            {{ $products->count() }} {{ Str::plural('item', $products->count()) }}
                        </span>
                    </div>
                </div>

                {{-- Category Pills --}}
                <nav aria-label="Menu categories" class="flex items-center gap-gutter-sm flex-wrap pb-gutter-sm border-b border-light-outline-variant">
                    <a href="{{ url('/restaurant/' . $restaurant->slug) }}"
                       data-slug=""
                       data-name="All Items"
                       class="cat-tab rounded-full px-gutter-md py-gutter-xs transition-colors {{ !$activeCat ? 'bg-light-primary text-light-on-primary active' : 'bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface hover:bg-light-surface-container-low' }}">
                        <span class="font-label text-label-lg">All</span>
                    </a>
                    @foreach($categories as $cat)
                        <a href="{{ url('/restaurant/' . $restaurant->slug . '/' . $cat->slug) }}"
                           data-slug="{{ $cat->slug }}"
                           data-name="{{ $cat->name }}"
                           class="cat-tab rounded-full px-gutter-md py-gutter-xs transition-colors {{ $activeCat === $cat->slug ? 'bg-light-primary text-light-on-primary active' : 'bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface hover:bg-light-surface-container-low' }}">
                            <span class="font-label text-label-lg">{{ $cat->name }}</span>
                        </a>
                    @endforeach
                </nav>

                <div id="searchLoaderDesktop" class="hidden font-body text-body-sm text-light-on-surface-variant">
                    Updating menu…
                </div>

                {{-- Menu Sections & Dish Grid --}}
                <div id="productsGridDesktop" class="flex flex-col gap-gutter-xl">
                    @include('front.partials.restaurant-products-grid', [
                        'products'   => $products,
                        'categories' => $categories,
                        'restaurant' => $restaurant,
                        'isAdmin'    => $isAdmin ?? false,
                        'mode'       => 'desktop',
                    ])
                </div>
            </div>

            {{-- Right 4 Columns: Sticky Basket & 0% Markup Comparison --}}
            <aside class="col-span-4 sticky top-24 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-gutter-xl flex flex-col gap-gutter-lg">
                <div class="flex items-center justify-between border-b border-light-outline-variant pb-gutter-md gap-gutter-sm">
                    <div class="min-w-0">
                        <h2 class="font-headline text-headline-md text-light-on-surface">Your Basket</h2>
                        <p id="cartRestaurantNameDesktop" class="font-body text-body-sm text-light-on-surface-variant truncate">{{ $restaurant->name }} • True menu prices</p>
                    </div>
                    <span class="font-label text-label-md rounded-full bg-success-container text-on-success-container px-gutter-sm py-gutter-xs shrink-0">
                        0% Fee
                    </span>
                </div>

                {{-- Delivery / Pickup Toggle --}}
                <div class="grid grid-cols-2 gap-gutter-xs rounded-full bg-light-surface-container-low p-1 border border-light-outline-variant">
                    <button type="button" onclick="setFulfilmentMode('delivery')"
                            class="fulfilment-btn-delivery rounded-full py-gutter-xs px-gutter-md font-label text-label-md bg-light-primary text-light-on-primary transition-colors inline-flex items-center justify-center gap-1.5">
                        <span class="material-symbols-outlined text-body-md" aria-hidden="true">directions_bike</span>
                        <span>Delivery</span>
                    </button>
                    <button type="button" onclick="setFulfilmentMode('pickup')"
                            class="fulfilment-btn-pickup rounded-full py-gutter-xs px-gutter-md font-label text-label-md text-light-on-surface-variant transition-colors inline-flex items-center justify-center gap-1.5">
                        <span class="material-symbols-outlined text-body-md" aria-hidden="true">storefront</span>
                        <span>Pickup</span>
                    </button>
                </div>

                {{-- Empty State --}}
                <div id="cartEmptyStateDesktop" class="py-8 flex flex-col items-center justify-center text-center gap-gutter-sm">
                    <div class="w-16 h-16 rounded-full bg-light-surface-container-low flex items-center justify-center text-light-on-surface-variant">
                        <span class="material-symbols-outlined text-headline-lg" aria-hidden="true">shopping_bag</span>
                    </div>
                    <p class="font-title text-title-md text-light-on-surface">Your basket is empty</p>
                    <p class="font-body text-body-sm text-light-on-surface-variant max-w-[24ch]">Add dishes from the menu to compare 0% markup savings and checkout.</p>
                </div>

                {{-- Active Basket Container --}}
                <div id="cartItemsContainerDesktop" class="hidden flex-col gap-gutter-lg">
                    <ul id="cartItemsListDesktop" class="flex flex-col gap-gutter-md max-h-[340px] overflow-y-auto pr-1"></ul>

                    <button type="button" onclick="openCompareDrawer()"
                            class="w-full rounded-lg bg-success-container p-gutter-md flex items-center justify-between text-left hover:opacity-95 transition-opacity">
                        <span class="font-label text-label-md text-on-success-container">Saved vs. Uber Eats / Deliveroo</span>
                        <span id="desktopSavedVal" class="font-mono text-mono-md text-on-success-container tabular-nums">-£0.00</span>
                    </button>

                    <div class="flex flex-col gap-gutter-xs border-t border-light-outline-variant pt-gutter-md">
                        <div class="flex items-center justify-between">
                            <span class="font-body text-body-md text-light-on-surface-variant">Subtotal (menu price)</span>
                            <span id="subtotal-val" class="font-mono text-mono-md text-light-on-surface tabular-nums">£0.00</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span id="desktopDeliveryLabel" class="font-body text-body-md text-light-on-surface-variant">{{ $deliveryLabel }} delivery</span>
                            <span id="desktopDeliveryVal" class="font-mono text-mono-md text-light-on-surface tabular-nums">£{{ number_format($deliveryFee, 2) }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="font-body text-body-md text-light-on-surface-variant">HYST platform fee</span>
                            <span class="font-mono text-mono-md text-success tabular-nums">£0.00</span>
                        </div>
                        <div class="flex items-center justify-between pt-gutter-sm border-t border-light-outline-variant">
                            <span class="font-title text-title-lg text-light-on-surface">Total</span>
                            <span id="total-val" class="font-headline text-headline-md text-light-on-surface tabular-nums">£0.00</span>
                        </div>
                    </div>

                    <div class="flex flex-col gap-gutter-sm">
                        <a href="{{ route('cart.index') }}"
                           class="w-full rounded-full bg-light-primary text-light-on-primary py-gutter-md px-gutter-lg font-label text-center hover:bg-light-primary-container transition-colors duration-state-change ease-state-change inline-flex items-center justify-center gap-gutter-sm no-underline">
                            <span id="checkout-btn-label" class="text-label-lg tabular-nums">Checkout with Worldpay • £0.00</span>
                        </a>
                        <button type="button" onclick="openCompareDrawer()"
                                class="w-full rounded-full bg-light-surface-container-low border border-light-outline-variant py-gutter-xs px-gutter-md font-label text-label-md text-light-on-surface hover:bg-light-surface-container transition-colors">
                            View Full Price Comparison
                        </button>
                    </div>
                </div>
            </aside>

        </div>
    </main>
</div>
