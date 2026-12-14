{{-- Mobile Homepage Sections 2 & 3 (Editorial Banner, Filters, Dish of the Day, Quick Cravings, Local Gems) --}}
<div class="block lg:hidden hyst-discovery-section bg-light-surface text-light-on-surface font-body antialiased py-gutter-lg">
    <div class="max-w-md mx-auto bg-light-surface flex flex-col gap-gutter-xl px-page-margin">

        {{-- Editorial Header Banner --}}
        <section aria-label="HYST High Street Promise" class="relative rounded-lg overflow-hidden border border-light-outline-variant bg-light-inverse-surface">
            <img src="{{ asset('images/home/hero-food.jpg') }}"
                 alt="Independent restaurant spread with authentic dishes"
                 class="w-full h-44 object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-light-inverse-surface via-light-inverse-surface/85 to-light-inverse-surface/35"></div>
            <div class="absolute inset-0 p-gutter-lg flex flex-col justify-between">
                <div class="flex items-center justify-between gap-gutter-sm">
                    <span class="font-label text-label-md rounded-full bg-light-secondary-container text-light-on-secondary-container px-gutter-md py-gutter-xs">
                        Hounslow Online High Street
                    </span>
                    <span class="font-label text-label-md rounded-full bg-success text-on-success px-gutter-sm py-gutter-xs">
                        0% Markup
                    </span>
                </div>
                <div class="flex flex-col gap-gutter-xs max-w-xs">
                    <h2 class="font-headline text-headline-lg-mobile text-light-on-primary text-balance">
                        True menu prices. Zero middleman.
                    </h2>
                    <p class="font-body text-body-sm text-light-inverse-on-surface text-pretty">
                        Support local kitchens &amp; save up to 30% vs. major apps.
                    </p>
                </div>
            </div>
        </section>

        {{-- Store Category Tabs & Dietary Filter Chips --}}
        <section aria-label="Quick filters" class="flex flex-col gap-gutter-sm !pt-0">
            <nav aria-label="Store categories" class="grid grid-cols-3 gap-gutter-xs bg-light-surface-container-low p-gutter-xs rounded-full border border-light-outline-variant">
                <button type="button" data-vertical="restaurants"
                        class="vertical-tab rounded-full bg-light-surface-container-lowest text-light-on-surface py-gutter-xs px-gutter-sm text-center border border-light-outline-variant">
                    <span class="font-label text-label-md">Restaurants</span>
                </button>
                <button type="button" data-vertical="groceries"
                        class="vertical-tab rounded-full text-light-on-surface-variant py-gutter-xs px-gutter-sm text-center hover:text-light-on-surface">
                    <span class="font-label text-label-md">Groceries</span>
                </button>
                <button type="button" data-vertical="cakes"
                        class="vertical-tab rounded-full text-light-on-surface-variant py-gutter-xs px-gutter-sm text-center hover:text-light-on-surface">
                    <span class="font-label text-label-md">Party &amp; Cakes</span>
                </button>
            </nav>

            <div class="flex items-center gap-gutter-sm overflow-x-auto no-scrollbar pb-gutter-xs">
                <button aria-pressed="true" type="button" data-chip-filter="zero-markup"
                        class="filter-chip shrink-0 inline-flex items-center gap-gutter-xs rounded-full bg-light-primary text-light-on-primary px-gutter-md py-gutter-sm transition-colors duration-state-change ease-state-change">
                    <span class="font-label text-label-md">0% Markup</span>
                </button>

                <button aria-pressed="false" type="button" data-chip-filter="halal"
                        class="filter-chip shrink-0 inline-flex items-center gap-gutter-xs rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface px-gutter-md py-gutter-sm transition-colors duration-state-change ease-state-change">
                    <span class="font-label text-label-md">Halal</span>
                </button>

                <button aria-pressed="false" type="button" data-chip-filter="vegan"
                        class="filter-chip shrink-0 inline-flex items-center gap-gutter-xs rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface px-gutter-md py-gutter-sm transition-colors duration-state-change ease-state-change">
                    <span class="material-symbols-outlined text-body-md text-success" aria-hidden="true">eco</span>
                    <span class="font-label text-label-md">Vegan</span>
                </button>

                <button aria-pressed="false" type="button" data-chip-filter="under-10"
                        class="filter-chip shrink-0 inline-flex items-center gap-gutter-xs rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface px-gutter-md py-gutter-sm transition-colors duration-state-change ease-state-change">
                    <span class="font-label text-label-md">Under £10</span>
                </button>

                <button aria-pressed="false" type="button" data-chip-filter="top-rated"
                        class="filter-chip shrink-0 inline-flex items-center gap-gutter-xs rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface px-gutter-md py-gutter-sm transition-colors duration-state-change ease-state-change">
                    <span class="font-label text-label-md">4.8+ Rated</span>
                </button>
            </div>

            @if($categories->count())
                <div class="flex items-center gap-gutter-xs overflow-x-auto no-scrollbar pb-gutter-xs">
                    @foreach($categories as $category)
                        @php
                            $imagePath = public_path($category->image);
                            $catImg = file_exists($imagePath)
                                ? asset($category->image)
                                : asset('restaurant/' . $category->image);
                        @endphp
                        <button type="button"
                                class="home-cat-btn shrink-0 inline-flex items-center gap-1.5 rounded-full bg-light-surface-container-lowest border border-light-outline-variant pl-1 pr-gutter-md py-1"
                                data-cat-id="{{ $category->id }}"
                                data-cat-name="{{ strtolower($category->name) }}">
                            <img src="{{ $catImg }}" alt="{{ $category->name }}" loading="lazy"
                                 onerror="this.style.display='none'"
                                 class="w-6 h-6 rounded-full object-cover bg-light-surface-container">
                            <span class="font-label text-label-sm text-light-on-surface whitespace-nowrap">{{ $category->name }}</span>
                        </button>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Full-Bleed Dish-of-the-Day Hero with Price Comparison Pill --}}
        <section aria-label="Dish of the day" class="flex flex-col gap-gutter-sm !pt-0">
            <div class="relative rounded-lg overflow-hidden border border-light-outline-variant bg-light-inverse-surface">
                <img src="{{ $featuredDishImg }}"
                     alt="{{ $featuredDishName }}"
                     class="w-full h-64 object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-light-inverse-surface via-light-inverse-surface/85 to-transparent"></div>

                <div class="absolute top-gutter-md left-gutter-md right-gutter-md flex items-center justify-between gap-gutter-sm">
                    <span class="font-label text-label-md rounded-full bg-success text-on-success px-gutter-md py-gutter-xs">
                        0% Markup • Save £{{ number_format($featuredDishSave, 2) }}
                    </span>
                    <span class="font-mono text-mono-md rounded-full bg-light-inverse-surface/90 text-light-inverse-on-surface px-gutter-sm py-gutter-xs tabular-nums">
                        {{ $featuredRestTime }}
                    </span>
                </div>

                <div class="absolute bottom-0 left-0 right-0 p-gutter-lg flex flex-col gap-gutter-sm">
                    <div class="flex items-end justify-between gap-gutter-sm">
                        <div class="flex flex-col gap-gutter-xs min-w-0">
                            <span class="font-label text-label-md text-light-secondary-container uppercase tracking-wider truncate">
                                Dish of the day • {{ $featuredRestName }}
                            </span>
                            <h3 class="font-headline text-headline-lg-mobile text-light-on-primary text-balance truncate">
                                {{ $featuredDishName }}
                            </h3>
                        </div>
                        <div class="flex flex-col items-end shrink-0">
                            <span class="font-body text-body-sm text-light-inverse-on-surface/80 line-through tabular-nums">£{{ number_format($featuredDishAppPrice, 2) }} apps</span>
                            <span class="font-headline text-headline-md text-light-on-primary tabular-nums">£{{ number_format($featuredDishPrice, 2) }}</span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-gutter-sm pt-gutter-xs">
                        <button type="button" onclick="openHomeCompareDrawer()"
                                class="shrink-0 inline-flex items-center justify-center gap-gutter-xs rounded-full bg-light-secondary-container text-light-on-secondary-container px-gutter-md py-gutter-xs font-label transition-transform duration-state-change ease-state-change active:scale-95">
                            <span class="material-symbols-outlined text-body-md" aria-hidden="true">compare_arrows</span>
                            <span class="text-label-md">Compare apps</span>
                        </button>

                        <a href="{{ $featuredRestUrl }}"
                           class="shrink-0 inline-flex items-center justify-center gap-gutter-xs rounded-full bg-light-primary text-light-on-primary px-gutter-lg py-gutter-xs font-label transition-transform duration-state-change ease-state-change active:scale-95 no-underline">
                            <span class="material-symbols-outlined text-body-md" aria-hidden="true">add</span>
                            <span class="text-label-md">Order £{{ number_format($featuredDishPrice, 2) }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        {{-- 2-Column Quick-Craving Tiles --}}
        <section aria-label="Quick cravings" class="flex flex-col gap-gutter-md !pt-0">
            <div class="flex items-baseline justify-between">
                <h2 class="font-headline text-headline-md text-light-on-surface">Quick cravings</h2>
                <span class="font-label text-label-md text-light-primary">True menu prices</span>
            </div>

            <div class="grid grid-cols-2 gap-gutter-md items-stretch">
                <button type="button" onclick="activateQuickFilter('under-10')"
                        class="h-full text-left rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-gutter-sm flex flex-col gap-gutter-sm transition-transform duration-state-change ease-state-change hover:-translate-y-0.5">
                    <img src="{{ $quickCraving1Img }}" alt="Under £10 Meals" class="w-full h-24 object-cover rounded">
                    <div class="px-gutter-xs pb-gutter-xs flex flex-col gap-gutter-xs">
                        <h3 class="font-title text-title-md text-light-on-surface">Under £10 Meals</h3>
                        <p class="font-body text-body-sm text-light-on-surface-variant">{{ $under10KitchenCount }} local kitchens</p>
                    </div>
                </button>

                <button type="button"
                        onclick="{{ $quickCraving2Cat ? "triggerHomeCategory('" . $quickCraving2Cat->id . "', '" . addslashes($quickCraving2Cat->name) . "')" : "activateQuickFilter('halal')" }}"
                        class="h-full text-left rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-gutter-sm flex flex-col gap-gutter-sm transition-transform duration-state-change ease-state-change hover:-translate-y-0.5">
                    <img src="{{ $quickCraving2Img }}" alt="{{ $quickCraving2Title }}" class="w-full h-24 object-cover rounded">
                    <div class="px-gutter-xs pb-gutter-xs flex flex-col gap-gutter-xs">
                        <h3 class="font-title text-title-md text-light-on-surface">{{ $quickCraving2Title }}</h3>
                        <p class="font-body text-body-sm text-light-on-surface-variant">{{ $quickCraving2Sub }}</p>
                    </div>
                </button>
            </div>
        </section>

        {{-- Community / Foodie Circle Strip --}}
        <section aria-label="Community rewards" class="rounded-lg bg-light-surface-container-low border border-light-outline-variant p-gutter-md flex items-center justify-between gap-gutter-md !pt-gutter-md">
            <div class="flex items-center gap-gutter-md min-w-0">
                <div class="w-10 h-10 rounded-full bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">group</span>
                </div>
                <div class="flex flex-col min-w-0">
                    <span class="font-title text-title-md text-light-on-surface truncate">HYST Foodie Circle</span>
                    <span class="font-body text-body-sm text-light-on-surface-variant truncate">Discover secret picks from local foodies</span>
                </div>
            </div>
            <a href="{{ route('front.community.index') }}" class="rounded-full bg-light-surface-container-lowest border border-light-outline-variant px-gutter-md py-gutter-xs shrink-0 no-underline">
                <span class="font-label text-label-md text-light-primary">Explore</span>
            </a>
        </section>

        {{-- Local Gems Restaurant Feed (Section 3 Mobile) --}}
        <section id="restaurants-mobile" aria-label="Local restaurants" class="flex flex-col gap-gutter-md !pt-0">
            <div class="flex items-baseline justify-between">
                <h2 class="font-headline text-headline-md text-light-on-surface">Restaurants You'll Love</h2>
                <span class="font-body text-body-sm text-light-on-surface-variant">Uber Direct • Open now</span>
            </div>

            <div id="activeFilterBarMobile" class="filter-bar rounded-lg bg-light-surface-container-lowest border border-light-outline-variant px-gutter-md py-gutter-xs">
                <span id="activeFilterTextMobile" class="font-label text-label-sm text-light-on-surface">Showing matching restaurants</span>
                <button type="button" class="clear-filter-trigger rounded-full bg-light-surface-variant text-light-primary px-gutter-sm py-1 font-label text-label-sm">Clear</button>
            </div>

            <div class="flex flex-col gap-gutter-lg" id="homeRestaurantGridMobile">
                @forelse($restaurants as $rIdx => $restaurant)
                    @php
                        $avgRating   = $restaurant->reviews ? ($restaurant->reviews->avg('rating') ?? 0) : 0;
                        $isFav       = in_array($restaurant->id, $favoriteIds ?? []);
                        $restImg     = $restaurant->image ? asset('storage/' . $restaurant->image) : asset('images/home/hero-food.jpg');
                        $dietaryList = is_array($restaurant->dietary_categories) ? $restaurant->dietary_categories : [];
                        $catIds      = is_array($restaurant->category_ids) ? $restaurant->category_ids : [];
                        $metaParts   = array_filter([
                            $restaurant->cuisine ?: null,
                            $restaurant->location ?: null,
                            ...array_map(fn($d) => ucfirst($d), $dietaryList),
                        ]);
                        $metaText    = !empty($metaParts) ? implode(' • ', array_slice($metaParts, 0, 3)) : 'Local Kitchen';

                        $restProds   = $productsByRestaurant->get($restaurant->id, collect());
                        $sigProd     = $restProds->where('is_restaurant_special', 1)->first()
                            ?? $restProds->where('is_todays_special', 1)->first()
                            ?? $restProds->first();
                        $sigPrice    = $sigProd
                            ? ($hystPct > 0 ? round($sigProd->price + ($sigProd->price * $hystPct / 100), 2) : (float) $sigProd->price)
                            : null;
                        $estSave     = $sigPrice ? round($sigPrice * 0.28, 2) : null;
                        $hasUnder10  = $restProds->contains(fn($p) => ($hystPct > 0 ? ($p->price + $p->price * $hystPct / 100) : $p->price) <= 10);
                        $restUrl     = $restaurant->is_open ? url('/restaurant/' . $restaurant->slug) : 'javascript:void(0)';
                        $restTime    = $restaurant->delivery_time ?? '20–30 min';
                    @endphp
                    <article class="home-rest-card home-rest-card-mobile rounded-lg bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden flex flex-col"
                             style="{{ $rIdx >= 9 ? 'display:none;' : '' }}"
                             data-id="{{ $restaurant->id }}"
                             data-slug="{{ $restaurant->slug }}"
                             data-name="{{ strtolower($restaurant->name) }}"
                             data-location="{{ strtolower($restaurant->location ?? '') }}"
                             data-postcode="{{ strtolower($restaurant->postcode ?? '') }}"
                             data-categories="{{ implode(',', $catIds) }}"
                             data-dietary="{{ strtolower(implode(',', $dietaryList)) }}"
                             data-rating="{{ number_format((float) $avgRating, 2) }}"
                             data-under-10="{{ $hasUnder10 ? '1' : '0' }}"
                             data-initial-hidden="{{ $rIdx >= 9 ? '1' : '0' }}">
                        <div class="relative cov">
                            <a href="{{ $restUrl }}" style="{{ $restaurant->is_open ? '' : 'cursor:not-allowed;opacity:0.85;' }}">
                                <img src="{{ $restImg }}" alt="{{ $restaurant->name }}" loading="lazy" class="w-full h-44 object-cover">
                            </a>

                            @if(!$restaurant->is_open)
                                <span class="font-label text-label-md absolute top-gutter-md left-gutter-md rounded-full bg-light-error-container text-light-on-error-container px-gutter-md py-gutter-xs">
                                    Closed
                                </span>
                            @elseif($restaurant->featuredOffer)
                                <span class="font-label text-label-md absolute top-gutter-md left-gutter-md rounded-full bg-success-container text-on-success-container px-gutter-md py-gutter-xs">
                                    @if($restaurant->featuredOffer->value_type == 'percent' || $restaurant->featuredOffer->value_type == 'percentage')
                                        {{ rtrim(rtrim($restaurant->featuredOffer->value, '0'), '.') }}% OFF
                                    @else
                                        £{{ rtrim(rtrim($restaurant->featuredOffer->value, '0'), '.') }} OFF
                                    @endif
                                </span>
                            @elseif($estSave && $estSave > 0)
                                <span class="font-label text-label-md absolute top-gutter-md left-gutter-md rounded-full bg-success-container text-on-success-container px-gutter-md py-gutter-xs">
                                    Save ~£{{ number_format($estSave, 2) }} vs. apps
                                </span>
                            @else
                                <span class="font-label text-label-md absolute top-gutter-md left-gutter-md rounded-full bg-success-container text-on-success-container px-gutter-md py-gutter-xs">
                                    0% Markup
                                </span>
                            @endif

                            <button type="button"
                                    class="home-fav-btn absolute top-gutter-md right-gutter-md inline-flex items-center justify-center w-9 h-9 rounded-full bg-light-surface-container-lowest border border-light-outline-variant {{ $isFav ? 'text-light-primary' : 'text-light-on-surface' }} transition-colors"
                                    data-restaurant-id="{{ $restaurant->id }}"
                                    aria-pressed="{{ $isFav ? 'true' : 'false' }}"
                                    aria-label="Favourite {{ $restaurant->name }}">
                                <span class="material-symbols-outlined text-title-md fav-heart-icon"
                                      style="font-variation-settings: 'FILL' {{ $isFav ? 1 : 0 }};"
                                      aria-hidden="true">{{ $isFav ? 'favorite' : 'favorite_border' }}</span>
                            </button>
                        </div>

                        <div class="p-gutter-lg flex flex-col gap-gutter-sm">
                            <a href="{{ $restUrl }}" class="flex items-start justify-between gap-gutter-sm no-underline" style="{{ $restaurant->is_open ? '' : 'cursor:not-allowed;' }}">
                                <div class="min-w-0">
                                    <h3 class="font-title text-title-lg text-light-on-surface truncate">{{ $restaurant->name }}</h3>
                                    <p class="font-body text-body-sm text-light-on-surface-variant truncate">{{ $metaText }}</p>
                                </div>
                                <div class="flex items-center gap-gutter-xs shrink-0">
                                    <span class="font-mono text-mono-md text-light-on-surface tabular-nums">{{ $avgRating > 0 ? number_format($avgRating, 1) . ' ★' : 'New' }}</span>
                                    <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">• {{ $restTime }}</span>
                                </div>
                            </a>

                            <div class="flex items-center justify-between gap-gutter-sm pt-gutter-xs border-t border-light-outline-variant/60">
                                <span class="font-body text-body-sm text-light-on-surface-variant truncate">
                                    @if($sigProd)
                                        {{ Str::limit($sigProd->name, 24) }} • Menu price
                                    @else
                                        True menu prices
                                    @endif
                                </span>
                                @if($restaurant->is_open)
                                    <a href="{{ $restUrl }}"
                                       class="shrink-0 whitespace-nowrap rounded-full bg-light-surface-container-low border border-light-outline-variant px-gutter-md py-gutter-xs hover:bg-light-surface-container no-underline">
                                        <span class="font-label text-label-md text-light-primary tabular-nums">
                                            {{ $sigPrice ? ('+ £' . number_format($sigPrice, 2)) : 'View Menu' }}
                                        </span>
                                    </a>
                                @else
                                    <span class="shrink-0 rounded-full bg-light-surface-container px-gutter-md py-gutter-xs font-label text-label-md text-light-on-surface-variant">
                                        Closed
                                    </span>
                                @endif
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-section text-center">
                        <h3 class="font-title text-title-lg text-light-on-surface">No Restaurants Found</h3>
                        <p class="font-body text-body-md text-light-on-surface-variant mt-1">Local restaurants will appear here soon.</p>
                    </div>
                @endforelse

                <div id="homeNoMatchMobile" class="home-no-match hidden rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-section text-center">
                    <h3 class="font-title text-title-lg text-light-on-surface">No restaurants match your search</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant mt-1">Try a different postcode, restaurant name, or filter.</p>
                </div>
            </div>

            @php $totalRestCount = $restaurants->count(); @endphp
            <div class="home-load-more-container text-center pt-gutter-xs" style="{{ $totalRestCount > 9 ? '' : 'display:none;' }}">
                <button type="button" class="home-load-more-btn w-full inline-flex items-center justify-center gap-gutter-sm rounded-full bg-light-primary text-light-on-primary px-gutter-lg py-gutter-md font-label text-label-lg">
                    <span>View All Restaurants ({{ max(0, $totalRestCount - 9) }} more)</span>
                    <span class="material-symbols-outlined text-title-md transition-transform" aria-hidden="true">expand_more</span>
                </button>
            </div>
        </section>

    </div>
</div>
