{{--
    Partial: front/partials/restaurant-products-grid.blade.php
    Renders grouped menu sections for both desktop and mobile layouts.
    Used by both initial page render and AJAX fetchProducts().
--}}
@php
    $mode       = $mode ?? 'desktop';
    $hystPct    = \App\Models\ProductCharge::getActivePercentage();
    $grouped    = $products->groupBy('category_id');
    $catMap     = isset($categories) ? $categories->keyBy('id') : collect();
@endphp

@forelse($grouped as $categoryId => $catProducts)
    @php
        $categoryObj  = $catMap->get($categoryId) ?? optional($catProducts->first())->category;
        $categoryName = $categoryObj->name ?? 'Menu';
        $categorySlug = $categoryObj->slug ?? ('cat-' . $categoryId);

        $isCompactCategory = preg_match('/\b(bread|naan|roti|side|sides|sundries|chaat|starter|drink|drinks|beverage|beverages|dessert|desserts|sweet|lassi|rice)\b/i', $categoryName) === 1;
        $useCompactGrid    = $mode === 'desktop' && $isCompactCategory && $catProducts->count() >= 3;
    @endphp

    @if($mode === 'mobile')
        <section id="mob-cat-{{ $categorySlug }}" class="menu-section px-page-margin flex flex-col gap-gutter-md" data-section="{{ $categoryId }}">
            <div class="flex items-baseline justify-between">
                <h2 class="font-headline text-headline-md text-light-on-surface">{{ $categoryName }}</h2>
                <span class="font-label text-label-md text-success">0% Markup</span>
            </div>

            <div class="flex flex-col gap-gutter-md">
                @foreach($catProducts as $product)
                    @include('front.partials.restaurant-menu-item', [
                        'product'    => $product,
                        'isAdmin'    => $isAdmin ?? false,
                        'restaurant' => $restaurant ?? null,
                        'hystPct'    => $hystPct,
                        'mode'       => 'mobile',
                    ])
                @endforeach
            </div>
        </section>
    @else
        <section id="desk-cat-{{ $categorySlug }}" class="menu-section flex flex-col gap-gutter-md" data-section="{{ $categoryId }}">
            <div class="flex items-baseline justify-between">
                <h2 class="font-headline text-headline-md text-light-on-surface">{{ $categoryName }}</h2>
                <span class="font-label text-label-md text-light-on-surface-variant">{{ $catProducts->count() }} {{ Str::plural('dish', $catProducts->count()) }}</span>
            </div>

            @if($useCompactGrid)
                <div class="grid grid-cols-3 gap-gutter-md items-stretch">
                    @foreach($catProducts as $product)
                        @include('front.partials.restaurant-menu-item', [
                            'product'    => $product,
                            'isAdmin'    => $isAdmin ?? false,
                            'restaurant' => $restaurant ?? null,
                            'hystPct'    => $hystPct,
                            'mode'       => 'desktop',
                            'cardLayout' => 'compact',
                        ])
                    @endforeach
                </div>
            @else
                <div class="grid grid-cols-2 gap-gutter-md items-stretch">
                    @foreach($catProducts as $idx => $product)
                        @php
                            $isSingleOrFirstSpecial = ($catProducts->count() === 1)
                                || ($idx === 0 && ($catProducts->count() % 2 === 1) && (!empty($product->is_restaurant_special) || !empty($product->is_todays_special) || !empty($product->is_popular)));
                        @endphp
                        @include('front.partials.restaurant-menu-item', [
                            'product'    => $product,
                            'isAdmin'    => $isAdmin ?? false,
                            'restaurant' => $restaurant ?? null,
                            'hystPct'    => $hystPct,
                            'mode'       => 'desktop',
                            'cardLayout' => $isSingleOrFirstSpecial ? 'featured' : 'horizontal',
                        ])
                    @endforeach
                </div>
            @endif
        </section>
    @endif
@empty
    <div class="rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-section text-center text-light-on-surface-variant font-body text-body-md {{ $mode === 'mobile' ? 'mx-page-margin' : '' }}">
        No dishes match — try clearing your search or filter.
    </div>
@endforelse
