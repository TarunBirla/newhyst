{{-- Desktop Homepage Sections 2 & 3 (Discovery Banner, Filters, Dish of the Day, Quick Cravings, Local Gems) --}}
<div class="hidden lg:block hyst-discovery-section bg-light-surface text-light-on-surface font-body antialiased py-section">
    <div class="max-w-7xl w-full mx-auto px-gutter-xl flex flex-col gap-section">

        {{-- Full-Width Editorial Header Banner --}}
        <section aria-label="HYST High Street Promise" class="relative rounded-xl overflow-hidden border border-light-outline-variant bg-light-inverse-surface">
            <img src="{{ asset('images/home/hero-food.jpg') }}"
                 alt="Independent restaurant spread with authentic dishes"
                 class="w-full h-80 object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-light-inverse-surface via-light-inverse-surface/90 to-light-inverse-surface/30"></div>

            <div class="absolute inset-0 p-section flex flex-col justify-between">
                <div class="flex items-center gap-gutter-sm">
                    <span class="font-label text-label-md rounded-full bg-light-secondary-container text-light-on-secondary-container px-gutter-md py-gutter-xs">
                        Hounslow Online High Street
                    </span>
                    <span class="font-label text-label-md rounded-full bg-success text-on-success px-gutter-md py-gutter-xs">
                        0% Commission • True Menu Pricing
                    </span>
                </div>

                <div class="max-w-xl flex flex-col gap-gutter-md">
                    <h2 class="font-display text-display-lg text-light-on-primary text-balance">
                        Order local favourites at true menu prices.
                    </h2>
                    <p class="font-body text-body-lg text-light-inverse-on-surface text-pretty">
                        Independent West London kitchens keep 100% of every order—so you skip the 30% app markups and get fast Uber Direct delivery.
                    </p>
                    <div class="flex items-center gap-gutter-md pt-gutter-xs">
                        <button type="button" onclick="openHomeCompareDrawer()"
                                class="inline-flex items-center justify-center gap-gutter-sm rounded-full bg-light-secondary-container text-light-on-secondary-container px-gutter-xl py-gutter-md font-label transition-transform duration-state-change ease-state-change hover:opacity-90 active:scale-95">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">compare_arrows</span>
                            <span class="text-label-lg">Compare vs. Uber Eats</span>
                        </button>
                        <span class="font-body text-body-md text-light-inverse-on-surface">
                            Uber Direct 20–25 min • Worldpay Secured
                        </span>
                    </div>
                </div>
            </div>
        </section>

        {{-- High Street Mode Tabs & Dietary Filter Chips --}}
        <section id="cuisines" aria-label="Categories and filters" class="flex flex-col gap-gutter-md !pt-0">
            <div class="flex flex-wrap items-center justify-between gap-gutter-lg">
                <nav aria-label="Store categories" class="inline-grid grid-cols-3 gap-gutter-xs bg-light-surface-container-low p-gutter-xs rounded-full border border-light-outline-variant">
                    <button type="button" data-vertical="restaurants"
                            class="vertical-tab rounded-full bg-light-surface-container-lowest text-light-on-surface py-gutter-xs px-gutter-lg text-center border border-light-outline-variant transition-colors">
                        <span class="font-label text-label-lg">Restaurants</span>
                    </button>
                    <button type="button" data-vertical="groceries"
                            class="vertical-tab rounded-full text-light-on-surface-variant py-gutter-xs px-gutter-lg text-center hover:text-light-on-surface transition-colors">
                        <span class="font-label text-label-lg">Groceries</span>
                    </button>
                    <button type="button" data-vertical="cakes"
                            class="vertical-tab rounded-full text-light-on-surface-variant py-gutter-xs px-gutter-lg text-center hover:text-light-on-surface transition-colors">
                        <span class="font-label text-label-lg">Party &amp; Cakes</span>
                    </button>
                </nav>

                <div class="flex flex-wrap items-center gap-gutter-sm">
                    <button aria-pressed="true" type="button" data-chip-filter="zero-markup"
                            class="filter-chip inline-flex items-center gap-gutter-xs rounded-full bg-light-primary text-light-on-primary px-gutter-md py-gutter-sm transition-colors duration-state-change ease-state-change">
                        <span class="font-label text-label-md">0% Markup</span>
                    </button>

                    <button aria-pressed="false" type="button" data-chip-filter="halal"
                            class="filter-chip inline-flex items-center gap-gutter-xs rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface px-gutter-md py-gutter-sm transition-colors duration-state-change ease-state-change">
                        <span class="font-label text-label-md">Halal</span>
                    </button>

                    <button aria-pressed="false" type="button" data-chip-filter="vegan"
                            class="filter-chip inline-flex items-center gap-gutter-xs rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface px-gutter-md py-gutter-sm transition-colors duration-state-change ease-state-change">
                        <span class="material-symbols-outlined text-body-md text-success" aria-hidden="true">eco</span>
                        <span class="font-label text-label-md">Vegan</span>
                    </button>

                    <button aria-pressed="false" type="button" data-chip-filter="under-10"
                            class="filter-chip inline-flex items-center gap-gutter-xs rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface px-gutter-md py-gutter-sm transition-colors duration-state-change ease-state-change">
                        <span class="font-label text-label-md">Under £10</span>
                    </button>

                    <button aria-pressed="false" type="button" data-chip-filter="top-rated"
                            class="filter-chip inline-flex items-center gap-gutter-xs rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface px-gutter-md py-gutter-sm transition-colors duration-state-change ease-state-change">
                        <span class="font-label text-label-md">4.8+ Rated</span>
                    </button>
                </div>
            </div>

            {{-- Dynamic Cuisine Categories Strip --}}
            @if($categories->count())
                <div class="flex items-center gap-gutter-sm overflow-x-auto no-scrollbar pb-gutter-xs">
                    @foreach($categories as $category)
                        @php
                            $imagePath = public_path($category->image);
                            $catImg = file_exists($imagePath)
                                ? asset($category->image)
                                : asset('restaurant/' . $category->image);
                        @endphp
                        <button type="button"
                                class="home-cat-btn shrink-0 inline-flex items-center gap-gutter-sm rounded-full bg-light-surface-container-lowest border border-light-outline-variant pl-1.5 pr-gutter-md py-1 transition-all hover:border-light-primary"
                                data-cat-id="{{ $category->id }}"
                                data-cat-name="{{ strtolower($category->name) }}">
                            <img src="{{ $catImg }}" alt="{{ $category->name }}" loading="lazy"
                                 onerror="this.style.display='none'"
                                 class="w-7 h-7 rounded-full object-cover bg-light-surface-container">
                            <span class="font-label text-label-md text-light-on-surface whitespace-nowrap">{{ $category->name }}</span>
                        </button>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Editorial Split Grid: Dish of the Day + Quick Cravings & Fantasy XI --}}
        <section aria-label="Featured dish and quick cravings" class="grid grid-cols-12 gap-gutter-xl items-stretch !pt-0">
            {{-- Left 7 Columns: Dish of the Day --}}
            <div class="col-span-7 relative rounded-lg overflow-hidden border border-light-outline-variant bg-light-inverse-surface h-[260px]">
                <img src="{{ $featuredDishImg }}"
                     alt="{{ $featuredDishName }}"
                     class="absolute inset-0 w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-light-inverse-surface via-light-inverse-surface/80 to-transparent"></div>

                <div class="absolute top-gutter-lg left-gutter-lg right-gutter-lg flex items-center justify-between">
                    <span class="font-label text-label-md rounded-full bg-success text-on-success px-gutter-md py-gutter-xs">
                        0% Markup • Save £{{ number_format($featuredDishSave, 2) }}
                    </span>
                    <span class="font-mono text-mono-md rounded-full bg-light-inverse-surface/90 text-light-inverse-on-surface px-gutter-md py-gutter-xs tabular-nums">
                        {{ $featuredRestTime }} • Uber Direct
                    </span>
                </div>

                <div class="absolute bottom-0 left-0 right-0 p-gutter-xl flex items-end justify-between gap-gutter-lg">
                    <div class="flex flex-col gap-gutter-xs min-w-0">
                        <span class="font-label text-label-md text-light-secondary-container uppercase tracking-wider truncate">
                            Dish of the day • {{ $featuredRestName }}
                        </span>
                        <h3 class="font-headline text-headline-lg text-light-on-primary truncate">
                            {{ $featuredDishName }}
                        </h3>
                    </div>

                    <div class="flex items-center gap-gutter-md shrink-0">
                        <div class="flex flex-col items-end">
                            <span class="font-body text-body-sm text-light-inverse-on-surface line-through tabular-nums">£{{ number_format($featuredDishAppPrice, 2) }} apps</span>
                            <span class="font-headline text-headline-md text-light-on-primary tabular-nums">£{{ number_format($featuredDishPrice, 2) }}</span>
                        </div>
                        <a href="{{ $featuredRestUrl }}"
                           class="inline-flex items-center justify-center gap-gutter-xs rounded-full bg-light-primary text-light-on-primary px-gutter-lg py-gutter-sm font-label transition-transform duration-state-change ease-state-change active:scale-95 no-underline">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                            <span class="text-label-lg">Order £{{ number_format($featuredDishPrice, 2) }}</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Right 5 Columns: Quick Cravings + Community / Fantasy XI --}}
            <div class="col-span-5 flex flex-col gap-gutter-md justify-between">
                <div class="grid grid-cols-2 gap-gutter-md items-stretch flex-1">
                    <button type="button" onclick="activateQuickFilter('under-10')"
                            class="h-full text-left rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-gutter-sm flex flex-col gap-gutter-sm transition-transform duration-state-change ease-state-change hover:-translate-y-0.5 cursor-pointer">
                        <img src="{{ $quickCraving1Img }}"
                             alt="Under £10 Meals"
                             class="w-full h-24 object-cover rounded">
                        <div class="px-gutter-xs pb-gutter-xs flex flex-col gap-gutter-xs">
                            <h3 class="font-title text-title-md text-light-on-surface">Under £10 Meals</h3>
                            <p class="font-body text-body-sm text-light-on-surface-variant">{{ $under10KitchenCount }} local kitchens</p>
                        </div>
                    </button>

                    <button type="button"
                            onclick="{{ $quickCraving2Cat ? "triggerHomeCategory('" . $quickCraving2Cat->id . "', '" . addslashes($quickCraving2Cat->name) . "')" : "activateQuickFilter('halal')" }}"
                            class="h-full text-left rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-gutter-sm flex flex-col gap-gutter-sm transition-transform duration-state-change ease-state-change hover:-translate-y-0.5 cursor-pointer">
                        <img src="{{ $quickCraving2Img }}"
                             alt="{{ $quickCraving2Title }}"
                             class="w-full h-24 object-cover rounded">
                        <div class="px-gutter-xs pb-gutter-xs flex flex-col gap-gutter-xs">
                            <h3 class="font-title text-title-md text-light-on-surface">{{ $quickCraving2Title }}</h3>
                            <p class="font-body text-body-sm text-light-on-surface-variant">{{ $quickCraving2Sub }}</p>
                        </div>
                    </button>
                </div>

                {{-- Foodie Circle / Matchday Compact Strip --}}
                <div class="rounded-lg bg-light-surface-container-low border border-light-outline-variant p-gutter-md flex items-center justify-between gap-gutter-md">
                    <div class="flex items-center gap-gutter-md min-w-0">
                        <div class="w-11 h-11 rounded-full bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">group</span>
                        </div>
                        <div class="flex flex-col min-w-0">
                            <span class="font-title text-title-md text-light-on-surface">HYST Foodie Circle</span>
                            <span class="font-body text-body-sm text-light-on-surface-variant truncate">Discover secret menu picks from friends nearby</span>
                        </div>
                    </div>
                    <a href="{{ route('front.community.index') }}"
                       class="rounded-full bg-light-surface-container-lowest border border-light-outline-variant px-gutter-md py-gutter-xs shrink-0 hover:bg-light-surface-container no-underline">
                        <span class="font-label text-label-md text-light-primary">Explore</span>
                    </a>
                </div>
            </div>
        </section>

        {{-- 3-Column Local Gems Grid (Section 3) --}}
        <section id="restaurants" aria-label="Hounslow local gems" class="flex flex-col gap-gutter-md !pt-0">
            <div class="flex items-baseline justify-between gap-gutter-md">
                <div>
                    <h2 class="font-headline text-headline-md text-light-on-surface">Restaurants You'll Love</h2>
                    <p class="font-body text-body-sm text-light-on-surface-variant">Discover the best local food at true menu prices.</p>
                </div>
                <span class="font-body text-body-md text-light-on-surface-variant shrink-0">Uber Direct • Open now</span>
            </div>

            <div id="activeFilterBar" class="filter-bar rounded-lg bg-light-surface-container-lowest border border-light-outline-variant px-gutter-lg py-gutter-sm">
                <span id="activeFilterText" class="font-label text-label-md text-light-on-surface">Showing matching restaurants</span>
                <button type="button" id="clearFilterBtn" class="filter-clear rounded-full bg-light-surface-variant text-light-primary px-gutter-md py-1 font-label text-label-sm">Clear filter</button>
            </div>

            <div class="grid grid-cols-3 gap-gutter-lg items-stretch" id="homeRestaurantGridDesktop">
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
                    <article class="home-rest-card home-rest-card-desktop h-full rounded-lg bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden flex flex-col transition-transform duration-state-change ease-state-change hover:-translate-y-0.5"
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
                                <img src="{{ $restImg }}" alt="{{ $restaurant->name }}" loading="lazy" class="w-full h-48 object-cover">
                            </a>

                            @if(!$restaurant->is_open)
                                <span class="font-label text-label-md absolute top-gutter-md left-gutter-md rounded-full bg-light-error-container text-light-on-error-container px-gutter-md py-gutter-xs">
                                    Closed • {{ $restaurant->today_hours_text ?: 'Opens soon' }}
                                </span>
                            @elseif($restaurant->featuredOffer)
                                <span class="font-label text-label-md absolute top-gutter-md left-gutter-md rounded-full bg-success-container text-on-success-container px-gutter-md py-gutter-xs">
                                    @if($restaurant->featuredOffer->value_type == 'percent' || $restaurant->featuredOffer->value_type == 'percentage')
                                        {{ rtrim(rtrim($restaurant->featuredOffer->value, '0'), '.') }}% OFF
                                    @else
                                        £{{ rtrim(rtrim($restaurant->featuredOffer->value, '0'), '.') }} OFF
                                    @endif
                                    • 0% Markup
                                </span>
                            @elseif($estSave && $estSave > 0)
                                <span class="font-label text-label-md absolute top-gutter-md left-gutter-md rounded-full bg-success-container text-on-success-container px-gutter-md py-gutter-xs">
                                    Save ~£{{ number_format($estSave, 2) }} vs. apps
                                </span>
                            @else
                                <span class="font-label text-label-md absolute top-gutter-md left-gutter-md rounded-full bg-success-container text-on-success-container px-gutter-md py-gutter-xs">
                                    0% Markup • Direct Menu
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

                        <div class="p-gutter-lg flex flex-col justify-between flex-1 gap-gutter-md">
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

                            <div class="flex items-center justify-between gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant/60">
                                <span class="font-body text-body-sm text-light-on-surface-variant truncate">
                                    @if($sigProd)
                                        {{ Str::limit($sigProd->name, 26) }} • Menu price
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
                    <div class="col-span-3 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-section text-center">
                        <h3 class="font-title text-title-lg text-light-on-surface">No Restaurants Found</h3>
                        <p class="font-body text-body-md text-light-on-surface-variant mt-1">Local restaurants will appear here soon.</p>
                    </div>
                @endforelse

                <div id="homeNoMatchDesktop" class="home-no-match col-span-3 hidden rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-section text-center">
                    <h3 class="font-title text-title-lg text-light-on-surface">No restaurants match your search</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant mt-1">Try a different postcode, restaurant name, or filter.</p>
                </div>
            </div>

            @php $totalRestCount = $restaurants->count(); @endphp
            <div class="home-load-more-container text-center pt-gutter-sm" style="{{ $totalRestCount > 9 ? '' : 'display:none;' }}">
                <button type="button" class="home-load-more-btn inline-flex items-center justify-center gap-gutter-sm rounded-full bg-light-primary text-light-on-primary px-gutter-xl py-gutter-md font-label text-label-lg hover:bg-light-primary-container transition-colors">
                    <span>View All Restaurants ({{ max(0, $totalRestCount - 9) }} more)</span>
                    <span class="material-symbols-outlined text-title-md transition-transform" aria-hidden="true">expand_more</span>
                </button>
            </div>
        </section>

    </div>
</div>
