@extends('front.layouts.app')

@section('content')
@php
    $isAdmin = auth()->check() &&
        in_array(auth()->user()->role, ['super_admin', 'restaurant_admin']);
    $activeCat = $activeCat ?? request()->segment(3);
    $deliveryFee = (float) ($deliveryFee ?? $restaurant->delivery_fee ?? optional($restaurant->deliveryCharges->first())->delivery_charge ?? 1.99);
    $deliveryLabel = $restaurant->self_delivery ? 'Direct Delivery' : 'Uber Direct';
@endphp

<script id="tailwind-config">
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'spiced-crimson': '#B8292F',
        'cardamom-gold': '#D99B26',
        'success': '#1F7A4C',
        'on-success': '#FFFFFF',
        'success-container': '#D3F4E0',
        'on-success-container': '#0B3D22',
        'light-primary': '#950A1A',
        'light-on-primary': '#FFFFFF',
        'light-primary-container': '#B8292F',
        'light-on-primary-container': '#FFD3D0',
        'light-secondary': '#7F5700',
        'light-on-secondary': '#FFFFFF',
        'light-secondary-container': '#FDBA45',
        'light-on-secondary-container': '#6F4B00',
        'light-tertiary': '#005161',
        'light-on-tertiary': '#FFFFFF',
        'light-tertiary-container': '#006B7F',
        'light-on-tertiary-container': '#9EE9FF',
        'light-error': '#BA1A1A',
        'light-on-error': '#FFFFFF',
        'light-error-container': '#FFDAD6',
        'light-on-error-container': '#93000A',
        'light-background': '#FDF9F4',
        'light-on-background': '#1C1C19',
        'light-surface': '#FDF9F4',
        'light-surface-dim': '#DDD9D5',
        'light-surface-bright': '#FDF9F4',
        'light-surface-container-lowest': '#FFFFFF',
        'light-surface-container-low': '#F7F3EE',
        'light-surface-container': '#F1EDE8',
        'light-surface-container-high': '#EBE8E3',
        'light-surface-container-highest': '#E6E2DD',
        'light-on-surface': '#1C1C19',
        'light-surface-variant': '#FFDAD7',
        'light-on-surface-variant': '#5A403F',
        'light-outline': '#8E706E',
        'light-outline-variant': '#E2BEBC',
        'light-inverse-surface': '#31302D',
        'light-inverse-on-surface': '#F4F0EB',
        'light-inverse-primary': '#FFB3AF',
      },
      borderRadius: {
        'sm': '8px',
        'DEFAULT': '12px',
        'md': '16px',
        'lg': '20px',
        'xl': '24px',
        'full': '9999px',
      },
      spacing: {
        'gutter-xs': '4px',
        'gutter-sm': '8px',
        'gutter-md': '12px',
        'gutter-lg': '16px',
        'gutter-xl': '20px',
        'section': '24px',
        'page-margin': '16px',
      },
      fontFamily: {
        'display': ['"Outfit"', 'sans-serif'],
        'headline': ['"Outfit"', 'sans-serif'],
        'title': ['"Outfit"', 'sans-serif'],
        'body': ['"Work Sans"', 'sans-serif'],
        'label': ['"Work Sans"', 'sans-serif'],
        'mono': ['"Chivo Mono"', 'monospace'],
      },
      fontSize: {
        'display-lg': ['40px', { lineHeight: '44px', letterSpacing: '-0.75px', fontWeight: '800' }],
        'display-lg-mobile': ['28px', { lineHeight: '32px', letterSpacing: '-0.5px', fontWeight: '800' }],
        'headline-lg': ['34px', { lineHeight: '40px', letterSpacing: '-0.5px', fontWeight: '700' }],
        'headline-lg-mobile': ['24px', { lineHeight: '28px', letterSpacing: '-0.25px', fontWeight: '700' }],
        'headline-md': ['20px', { lineHeight: '24px', letterSpacing: '-0.2px', fontWeight: '700' }],
        'title-lg': ['18px', { lineHeight: '22px', letterSpacing: '-0.1px', fontWeight: '600' }],
        'title-md': ['16px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '600' }],
        'body-lg': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '400' }],
        'body-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
        'body-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.1px', fontWeight: '400' }],
        'label-lg': ['14px', { lineHeight: '18px', letterSpacing: '0.1px', fontWeight: '600' }],
        'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.2px', fontWeight: '600' }],
        'label-sm': ['11px', { lineHeight: '14px', letterSpacing: '0.3px', fontWeight: '600' }],
        'mono-md': ['13px', { lineHeight: '16px', letterSpacing: '0px', fontWeight: '600' }],
      },
      transitionDuration: {
        'state-change': '100ms',
        'surface-enter': '250ms',
        'surface-exit': '150ms',
      },
      transitionTimingFunction: {
        'state-change': 'ease-out',
        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
        'surface-exit': 'cubic-bezier(0.3, 0, 1, 1)',
      },
    },
  },
};
</script>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Work+Sans:wght@400;500;600&family=Chivo+Mono:wght@600&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

<style>
    #hyst-menu-page .material-symbols-outlined {
        display: inline-block;
        width: 1em;
        height: 1em;
        line-height: 1 !important;
        box-sizing: content-box;
        overflow: hidden;
        white-space: nowrap;
        direction: ltr;
        vertical-align: middle;
    }

    #hyst-menu-page .no-scrollbar::-webkit-scrollbar { display: none; }
    #hyst-menu-page .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

    #hyst-menu-page input.hyst-search-input {
        border: 0 !important;
        padding: 0 !important;
        background: transparent !important;
        box-shadow: none !important;
        width: 100%;
    }

    /* Hero Slider */
    #hyst-menu-page .hero-slider {
        position: absolute;
        inset: 0;
        overflow: hidden;
        z-index: 0;
    }
    #hyst-menu-page .hero-slide {
        position: absolute;
        inset: 0;
        opacity: 0;
        visibility: hidden;
        transition: opacity .8s ease;
    }
    #hyst-menu-page .hero-slide.active {
        opacity: 1;
        visibility: visible;
    }
    #hyst-menu-page .hero-slide img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transform: scale(1);
        transition: transform 8s linear;
    }
    #hyst-menu-page .hero-slide.active img {
        transform: scale(1.06);
    }

    /* Welcome Marquee */
    #hyst-menu-page .res-welcome-marquee-track-container {
        mask-image: linear-gradient(to right, transparent 0%, black 2%, black 98%, transparent 100%);
        -webkit-mask-image: linear-gradient(to right, transparent 0%, black 2%, black 98%, transparent 100%);
    }
    #hyst-menu-page .res-welcome-marquee-content {
        display: inline-flex;
        align-items: center;
        white-space: nowrap;
        animation: hystMenuMarquee 28s linear infinite;
    }
    #hyst-menu-page .res-welcome-marquee-wrapper:hover .res-welcome-marquee-content {
        animation-play-state: paused;
    }
    @keyframes hystMenuMarquee {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }

    /* Veg / Non-Veg / Beverage Indicator */
    .veg-dot-wrap {
        width: 14px;
        height: 14px;
        border-radius: 3px;
        display: inline-grid;
        place-items: center;
        flex-shrink: 0;
    }
    .veg-dot-wrap.veg    { border: 1.5px solid #1F7A4C; }
    .veg-dot-wrap.nonveg { border: 1.5px solid #950A1A; }
    .veg-dot-wrap.bev    { border: 1.5px solid #D99B26; }
    .veg-dot-wrap span   { width: 7px; height: 7px; border-radius: 50%; display: block; }
    .veg-dot-wrap.veg span    { background: #1F7A4C; }
    .veg-dot-wrap.nonveg span { background: #950A1A; }
    .veg-dot-wrap.bev span    { background: #D99B26; }

    /* Allergy Tooltip */
    .info-tooltip { position: relative; display: inline-block; cursor: pointer; z-index: 15; }
    .tooltip-content {
        position: absolute;
        bottom: 100%;
        left: 0;
        margin-bottom: 6px;
        width: 210px;
        max-width: calc(100vw - 32px);
        background: #FFFFFF;
        border: 1px solid #E2BEBC;
        border-radius: 12px;
        padding: 10px 12px;
        box-shadow: 0 10px 25px rgba(28, 28, 25, 0.14);
        z-index: 60;
        display: none;
        text-align: left;
    }
    .info-tooltip:hover .tooltip-content { display: block; }
    .tooltip-content h6 { margin: 0 0 3px; font-size: 11px; font-weight: 700; color: #1C1C19; }
    .tooltip-content p  { font-size: 11px; color: #5A403F; line-height: 1.4; margin: 0; }

    /* Filter Active States */
    .veg-filter-btn.active {
        background: #D3F4E0 !important;
        border-color: #1F7A4C !important;
        color: #0B3D22 !important;
    }
    .special-filter-btn.active {
        background: #950A1A !important;
        border-color: #950A1A !important;
        color: #FFFFFF !important;
    }

    /* Modals */
    #variantModal.open,
    #cartReplaceModal.open,
    #favoriteModal.open {
        display: flex !important;
    }

    .hyst-cart-toast {
        border-radius: 18px !important;
        border: 1.5px solid #E2BEBC !important;
        box-shadow: 0 16px 36px rgba(149, 10, 26, 0.16) !important;
        background: #FDF9F4 !important;
        padding: 14px 18px !important;
    }
</style>

{{-- Celebration & Choice Reassurance Experience --}}
@include('front.partials.restaurant-celebration')

{{-- MAIN PAGE WRAPPER BETWEEN EXISTING SITE HEADER & FOOTER --}}
<div id="hyst-menu-page" class="bg-light-surface text-light-on-surface font-body antialiased">

    {{-- Desktop View --}}
    @include('front.partials.restaurant-menu-desktop')

    {{-- Mobile View --}}
    @include('front.partials.restaurant-menu-mobile')

    {{-- ════════════════════════════════════════════
         PRICE COMPARISON DRAWER / MODAL
         ════════════════════════════════════════════ --}}
    <div id="compare-drawer" class="hidden fixed inset-0 z-[120] bg-light-inverse-surface/60 backdrop-blur-sm flex items-end lg:items-center justify-center lg:p-gutter-xl" onclick="if(event.target === this) closeCompareDrawer()">
        <div role="dialog" aria-modal="true" aria-labelledby="compare-title"
             class="w-full max-w-md lg:max-w-lg rounded-t-xl lg:rounded-xl bg-light-surface-container-lowest p-gutter-xl flex flex-col gap-gutter-lg border-t lg:border border-light-outline-variant shadow-2xl">
            <div class="flex items-center justify-between gap-gutter-md">
                <div>
                    <span class="font-label text-label-md text-success uppercase">{{ $restaurant->name }} Basket Comparison</span>
                    <h2 id="compare-title" class="font-headline text-headline-md text-light-on-surface">You save £0.00 on HYST</h2>
                </div>
                <button type="button" onclick="closeCompareDrawer()" aria-label="Close comparison"
                        class="w-9 h-9 rounded-full bg-light-surface-container-low flex items-center justify-center text-light-on-surface hover:bg-light-surface-container">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
                </button>
            </div>

            <div class="grid grid-cols-2 gap-gutter-md">
                <div class="rounded-lg bg-success-container p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-on-success-container">HYST Direct</span>
                    <span id="compareHystTotal" class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-success-container tabular-nums">£0.00</span>
                    <span id="compareHystBreakdown" class="font-body text-body-sm text-on-success-container">Food £0.00 + £{{ number_format($deliveryFee, 2) }} delivery • £0 fee</span>
                </div>
                <div class="rounded-lg bg-light-surface-container p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-light-on-surface-variant">Other Apps</span>
                    <span id="compareOtherTotal" class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface-variant line-through tabular-nums">£0.00</span>
                    <span id="compareOtherBreakdown" class="font-body text-body-sm text-light-on-surface-variant">Inflated menu + £2.49 delivery + £1.95 fee</span>
                </div>
            </div>

            <a href="{{ route('cart.index') }}" id="compareCheckoutBtn"
               class="w-full rounded-full bg-light-primary text-light-on-primary py-gutter-md px-gutter-lg font-label text-center hover:bg-light-primary-container transition-colors no-underline">
                <span id="compareCheckoutLabel" class="text-label-lg tabular-nums">Proceed to Checkout • £0.00</span>
            </a>
        </div>
    </div>

    {{-- ════════════════════════════════════════════
         ITEM DETAIL MODAL
         ════════════════════════════════════════════ --}}
    <div id="itemDetailModal" class="hidden fixed inset-0 z-[120] bg-light-inverse-surface/60 backdrop-blur-sm flex items-end sm:items-center justify-center sm:p-gutter-lg" onclick="closeItemModal(event)">
        <div class="w-full max-w-md sm:max-w-xl max-h-[88vh] bg-light-surface-container-lowest rounded-t-xl sm:rounded-xl overflow-hidden flex flex-col border border-light-outline-variant shadow-2xl" onclick="event.stopPropagation()">
            <div class="relative h-48 sm:h-60 shrink-0 bg-light-surface-container overflow-hidden">
                <img id="modalImg" src="" alt="" class="hidden w-full h-full object-cover">
                <div id="modalImgPlaceholder" class="w-full h-full flex items-center justify-center text-light-on-surface-variant font-body text-body-md">
                    <span class="material-symbols-outlined text-headline-lg mr-2" aria-hidden="true">restaurant</span>
                    <span>Freshly Prepared</span>
                </div>
                <button type="button" onclick="closeItemModal()" aria-label="Close item details"
                        class="absolute top-3 right-3 w-9 h-9 rounded-full bg-light-surface-container-lowest/95 border border-light-outline-variant flex items-center justify-center text-light-on-surface shadow">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
                </button>
            </div>

            <div class="p-gutter-lg sm:p-gutter-xl overflow-y-auto flex-1 flex flex-col gap-gutter-md">
                <div class="flex items-start justify-between gap-gutter-md">
                    <div class="flex flex-col gap-gutter-xs min-w-0">
                        <div class="flex items-center gap-gutter-sm">
                            <span class="veg-dot-wrap" id="modalVegWrap"><span></span></span>
                            <span class="font-label text-label-md text-success uppercase">True Menu Price • 0% Markup</span>
                        </div>
                        <h2 id="modalName" class="font-headline text-headline-md text-light-on-surface"></h2>
                        <div class="flex items-center gap-gutter-sm">
                            <span id="modalPrice" class="font-title text-title-lg text-light-on-surface tabular-nums"></span>
                            <span id="modalAppPrice" class="font-body text-body-sm text-light-on-surface-variant line-through tabular-nums"></span>
                        </div>
                    </div>
                    <span id="modalRating" class="font-mono text-mono-md text-success shrink-0"></span>
                </div>

                <div class="rounded-lg bg-light-surface-container-low border border-light-outline-variant/60 p-gutter-md flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-sm uppercase text-light-primary">About this dish</span>
                    <p id="modalDesc" class="font-body text-body-md text-light-on-surface-variant leading-relaxed"></p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-sm">
                    <div class="rounded bg-light-surface-container-low p-gutter-md">
                        <span class="font-label text-label-sm uppercase text-light-on-surface-variant block mb-0.5">Allergens</span>
                        <span id="modalAllergy" class="font-body text-body-sm text-light-on-surface"></span>
                    </div>
                    <div class="rounded bg-light-surface-container-low p-gutter-md">
                        <span class="font-label text-label-sm uppercase text-light-on-surface-variant block mb-0.5">Dietary</span>
                        <span id="modalDietary" class="font-body text-body-sm text-light-on-surface"></span>
                    </div>
                </div>
            </div>

            @if(!($isAdmin ?? false))
                <div class="p-gutter-lg border-t border-light-outline-variant bg-light-surface-container-lowest flex items-center gap-gutter-md shrink-0">
                    <div class="inline-flex items-center rounded-full border border-light-outline-variant bg-light-surface-container-low overflow-hidden">
                        <button type="button" onclick="modalQtyChange(-1)" class="w-10 h-10 flex items-center justify-center font-bold text-title-md text-light-on-surface hover:bg-light-surface-container">−</button>
                        <span id="modalQty" class="w-8 text-center font-mono text-mono-md text-light-on-surface tabular-nums">1</span>
                        <button type="button" onclick="modalQtyChange(1)" class="w-10 h-10 flex items-center justify-center font-bold text-title-md text-light-on-surface hover:bg-light-surface-container">+</button>
                    </div>
                    <button type="button" id="modalAddBtn" onclick="modalAddToCart()"
                            class="flex-1 rounded-full bg-light-primary text-light-on-primary py-gutter-md px-gutter-lg flex items-center justify-between font-label text-label-lg hover:bg-light-primary-container transition-colors">
                        <span id="modalAddLabel">Add to order</span>
                        <span id="modalAddPrice" class="font-mono tabular-nums">£0.00</span>
                    </button>
                </div>
            @endif
        </div>
    </div>

    {{-- ════════════════════════════════════════════
         VARIANT / ADDON CUSTOMIZATION SHEET
         ════════════════════════════════════════════ --}}
    <div id="variantModal" class="hidden fixed inset-0 z-[125] bg-light-inverse-surface/60 backdrop-blur-sm items-end sm:items-center justify-center sm:p-gutter-lg" onclick="if(event.target === this) closeVariantModal()">
        <div role="dialog" aria-modal="true" aria-labelledby="variantModalProductName"
             class="w-full max-w-md sm:max-w-lg max-h-[88vh] rounded-t-xl sm:rounded-xl bg-light-surface-container-lowest p-gutter-xl flex flex-col gap-gutter-lg border-t sm:border border-light-outline-variant overflow-y-auto shadow-2xl">
            <div class="flex items-start justify-between gap-gutter-md">
                <div>
                    <span class="font-label text-label-md text-success uppercase">True Menu Price • 0% Markup</span>
                    <h2 id="variantModalProductName" class="font-headline text-headline-md text-light-on-surface">Customise your order</h2>
                </div>
                <button type="button" onclick="closeVariantModal()" aria-label="Close customization"
                        class="w-9 h-9 rounded-full bg-light-surface-container-low flex items-center justify-center text-light-on-surface shrink-0">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
                </button>
            </div>

            <div id="variantModalProductDesc" class="hidden rounded bg-light-surface-container-low p-gutter-md font-body text-body-sm text-light-on-surface-variant"></div>

            <div id="variantOptions" class="flex flex-col gap-gutter-md"></div>

            <div class="flex items-center gap-gutter-md pt-gutter-sm border-t border-light-outline-variant">
                <button type="button" onclick="closeVariantModal()"
                        class="rounded-full bg-light-surface-container-low border border-light-outline-variant px-gutter-lg py-gutter-md font-label text-label-lg text-light-on-surface">
                    Cancel
                </button>
                <button type="button" onclick="confirmVariant()"
                        class="flex-1 rounded-full bg-light-primary text-light-on-primary py-gutter-md px-gutter-lg font-label text-label-lg hover:bg-light-primary-container transition-colors">
                    <span id="variantConfirmLabel" class="tabular-nums">Add to basket • £0.00</span>
                </button>
            </div>
        </div>
    </div>

    {{-- ════════════════════════════════════════════
         CART REPLACE MODAL
         ════════════════════════════════════════════ --}}
    <div id="cartReplaceModal" class="hidden fixed inset-0 z-[130] bg-light-inverse-surface/60 backdrop-blur-sm items-center justify-center p-gutter-lg">
        <div class="w-full max-w-md rounded-xl bg-light-surface-container-lowest p-gutter-xl border border-light-outline-variant flex flex-col gap-gutter-lg shadow-2xl">
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-light-primary uppercase">Switch Restaurant</span>
                <h3 class="font-headline text-headline-md text-light-on-surface">Replace your current basket?</h3>
                <p id="cartReplaceText" class="font-body text-body-md text-light-on-surface-variant">
                    Your basket contains items from another restaurant.
                </p>
            </div>
            <div class="flex items-center gap-gutter-md">
                <button type="button" onclick="closeCartReplaceModal()"
                        class="flex-1 rounded-full bg-light-surface-container-low border border-light-outline-variant py-gutter-md font-label text-label-lg text-light-on-surface">
                    Cancel
                </button>
                <button type="button" id="confirmReplaceCart"
                        class="flex-1 rounded-full bg-light-primary text-light-on-primary py-gutter-md font-label text-label-lg">
                    Replace Basket
                </button>
            </div>
        </div>
    </div>

    {{-- ════════════════════════════════════════════
         FAVOURITE SIGN-IN / SAVE MODAL
         ════════════════════════════════════════════ --}}
    <div id="favoriteModal" class="hidden fixed inset-0 z-[130] bg-light-inverse-surface/60 backdrop-blur-sm items-center justify-center p-gutter-lg" onclick="if(event.target === this) closeFavoritePopup()">
        <div class="w-full max-w-sm rounded-xl bg-light-surface-container-lowest p-gutter-xl border border-light-outline-variant flex flex-col gap-gutter-lg shadow-2xl">
            <div class="flex flex-col gap-gutter-xs">
                <h2 class="font-headline text-headline-md text-light-on-surface">Save {{ $restaurant->name }}</h2>
                @guest
                    <p class="font-body text-body-md text-light-on-surface-variant">Sign in to save your favourite local restaurants on HYST.</p>
                @else
                    <p class="font-body text-body-md text-light-on-surface-variant">Add {{ $restaurant->name }} to your favourites list?</p>
                @endguest
            </div>
            <div class="flex items-center gap-gutter-md">
                @guest
                    <button type="button" onclick="closeFavoritePopup()"
                            class="flex-1 rounded-full bg-light-surface-container-low border border-light-outline-variant py-gutter-sm font-label text-label-lg text-light-on-surface">
                        Close
                    </button>
                    <a href="{{ route('login') }}"
                       class="flex-1 rounded-full bg-light-primary text-light-on-primary py-gutter-sm font-label text-label-lg text-center no-underline">
                        Sign in
                    </a>
                @else
                    <button type="button" onclick="closeFavoritePopup()"
                            class="flex-1 rounded-full bg-light-surface-container-low border border-light-outline-variant py-gutter-sm font-label text-label-lg text-light-on-surface">
                        Cancel
                    </button>
                    <button type="button" onclick="saveFavorite()"
                            class="flex-1 rounded-full bg-light-primary text-light-on-primary py-gutter-sm font-label text-label-lg">
                        Save
                    </button>
                @endguest
            </div>
        </div>
    </div>

    {{-- ════════════════════════════════════════════
         AR / 3D VIEW MODAL
         ════════════════════════════════════════════ --}}
    <div id="arModal" class="hidden fixed inset-0 z-[140] bg-black">
        <button type="button" onclick="closeAR()" aria-label="Close 3D view"
                class="fixed top-4 left-4 z-20 w-10 h-10 rounded-full bg-white text-black flex items-center justify-center shadow-lg">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
        </button>
        <video id="camera" autoplay playsinline class="absolute inset-0 w-full h-full object-cover"></video>
        <div class="relative z-10 w-full h-full flex flex-col justify-center items-center">
            <div class="w-[min(80vw,350px)] h-[min(80vw,350px)]" style="perspective: 1000px;">
                <div id="pizza" class="w-full h-full bg-contain bg-no-repeat bg-center cursor-grab transition-transform duration-200" style="transform-style: preserve-3d;"></div>
            </div>
            <p class="text-white mt-4 font-label text-label-md bg-black/60 px-4 py-2 rounded-full">Drag to rotate</p>
        </div>
    </div>
</div>

<script>
window.restaurantId   = @json($restaurant->id);
window.restaurantSlug = @json($restaurant->slug);
window.restaurantName = @json($restaurant->name);
window.deliveryFee    = {{ $deliveryFee }};
window.deliveryLabel  = @json($deliveryLabel);
window.isAuthUser     = @json(auth()->check());
window.isFavorite     = @json(
    auth()->check()
        ? \App\Models\RestaurantFavorite::where('restaurant_id', $restaurant->id)
              ->where('user_id', auth()->id())->exists()
        : false
);

(function () {
    /* ── HERO SLIDER ── */
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.hero-slider').forEach(slider => {
            const slides = slider.querySelectorAll('.hero-slide');
            if (slides.length <= 1) {
                if (slides.length === 1) slides[0].classList.add('active');
                return;
            }
            let current = 0;
            slides[current].classList.add('active');
            setInterval(function () {
                slides[current].classList.remove('active');
                current = (current + 1) % slides.length;
                slides[current].classList.add('active');
            }, 4000);
        });
    });

    /* ── STATE ── */
    let isVegOnly            = false;
    let currentSpecialFilter = null;
    let currentUrl           = location.href;
    let currentSlug          = @json($activeCat ?? '');
    let activeForm           = null;
    let pendingCartForm      = null;
    let fulfilmentMode       = 'delivery'; // 'delivery' | 'pickup'
    let latestCartData       = { items: [], count: 0, subtotal: 0 };

    let modalCurrentProductId    = null;
    let modalCurrentProductName  = '';
    let modalCurrentProductDesc  = '';
    let modalCurrentProductPrice = 0;
    let modalCurrentQty          = 1;

    let variantBasePrice = 0;
    let variantQty       = 1;
    window.selectedAddons = [];

    function csrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.content || '';
    }

    function escapeHtml(str) {
        if (!str) return '';
        return String(str).replace(/[&<>"']/g, m => ({ '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#39;' })[m]);
    }

    /* ── FULFILMENT TOGGLE (DELIVERY / PICKUP) ── */
    window.setFulfilmentMode = function (mode) {
        fulfilmentMode = mode === 'pickup' ? 'pickup' : 'delivery';
        const isPickup = fulfilmentMode === 'pickup';

        document.querySelectorAll('.fulfilment-btn-delivery').forEach(btn => {
            btn.className = isPickup
                ? 'fulfilment-btn-delivery rounded-full py-gutter-xs px-gutter-md font-label text-label-md text-light-on-surface-variant transition-colors inline-flex items-center justify-center gap-1.5'
                : 'fulfilment-btn-delivery rounded-full py-gutter-xs px-gutter-md font-label text-label-md bg-light-primary text-light-on-primary transition-colors inline-flex items-center justify-center gap-1.5';
        });
        document.querySelectorAll('.fulfilment-btn-pickup').forEach(btn => {
            btn.className = isPickup
                ? 'fulfilment-btn-pickup rounded-full py-gutter-xs px-gutter-md font-label text-label-md bg-light-primary text-light-on-primary transition-colors inline-flex items-center justify-center gap-1.5'
                : 'fulfilment-btn-pickup rounded-full py-gutter-xs px-gutter-md font-label text-label-md text-light-on-surface-variant transition-colors inline-flex items-center justify-center gap-1.5';
        });

        const mobLabel = document.getElementById('fulfilment-label-mobile');
        if (mobLabel) mobLabel.textContent = isPickup ? 'Pickup' : 'Delivery';

        const mobMetric = document.getElementById('mobileMetricDelivery');
        if (mobMetric) {
            mobMetric.textContent = isPickup
                ? '• Pickup Free'
                : '• ' + window.deliveryLabel + ' £' + Number(window.deliveryFee).toFixed(2);
        }

        updateBasketTotalsUI();
    };

    window.toggleFulfilmentMode = function () {
        window.setFulfilmentMode(fulfilmentMode === 'delivery' ? 'pickup' : 'delivery');
    };

    /* ── COUPON COPY ── */
    window.copyCouponCode = function (btn, code) {
        if (!navigator.clipboard) return;
        navigator.clipboard.writeText(code).then(() => {
            const orig = btn.textContent;
            btn.textContent = '✓ Copied';
            btn.classList.add('bg-success', 'text-on-success', 'border-success');
            setTimeout(() => {
                btn.textContent = orig;
                btn.classList.remove('bg-success', 'text-on-success', 'border-success');
            }, 2000);
        });
    };

    /* ── VEG & SPECIAL FILTERS ── */
    window.toggleVeg = function () {
        isVegOnly = !isVegOnly;
        document.querySelectorAll('.veg-filter-btn').forEach(btn => btn.classList.toggle('active', isVegOnly));
        filterProductsLocally();
    };

    window.filterBySpecial = function (type) {
        if (currentSpecialFilter === type) {
            currentSpecialFilter = null;
        } else {
            currentSpecialFilter = type;
        }
        document.querySelectorAll('.special-filter-btn[data-filter]').forEach(btn => {
            btn.classList.toggle('active', btn.dataset.filter === currentSpecialFilter);
        });
        filterProductsLocally();
    };

    window.clearSpecialFilter = function () {
        currentSpecialFilter = null;
        document.querySelectorAll('.special-filter-btn[data-filter]').forEach(btn => btn.classList.remove('active'));
        filterProductsLocally();
    };

    function filterProductsLocally() {
        const desktopGrid = document.getElementById('productsGridDesktop');
        const mobileGrid  = document.getElementById('productsGridMobile');

        [desktopGrid, mobileGrid].forEach(grid => {
            if (!grid) return;
            grid.querySelectorAll('.menu-card').forEach(card => {
                const veg          = card.dataset.veg === '1';
                const isTodays     = card.getAttribute('data-is-todays-special') === '1';
                const isRestaurant = card.getAttribute('data-is-restaurant-special') === '1';

                let show = true;
                if (isVegOnly && !veg) show = false;
                if (currentSpecialFilter === 'todays' && !isTodays) show = false;
                if (currentSpecialFilter === 'restaurant' && !isRestaurant) show = false;

                card.style.display = show ? '' : 'none';
            });

            grid.querySelectorAll('.menu-section').forEach(sec => {
                const anyVisible = Array.from(sec.querySelectorAll('.menu-card')).some(c => c.style.display !== 'none');
                sec.style.display = anyVisible ? '' : 'none';
            });
        });

        const countSource = desktopGrid || mobileGrid;
        if (countSource) {
            const visibleCount = Array.from(countSource.querySelectorAll('.menu-card')).filter(c => c.style.display !== 'none').length;
            const label = visibleCount + (visibleCount === 1 ? ' item' : ' items');
            document.querySelectorAll('.product-count-badge').forEach(el => el.textContent = label);
        }
    }

    /* ── CATEGORY TABS & AJAX SEARCH ── */
    function setActiveTab(slug) {
        document.querySelectorAll('.cat-tab').forEach(t => {
            const isActive = (t.dataset.slug || '') === (slug || '');
            t.classList.toggle('active', isActive);
            if (isActive) {
                t.classList.remove('bg-light-surface-container-lowest', 'border', 'border-light-outline-variant', 'text-light-on-surface', 'hover:bg-light-surface-container-low');
                t.classList.add('bg-light-primary', 'text-light-on-primary');
            } else {
                t.classList.remove('bg-light-primary', 'text-light-on-primary');
                t.classList.add('bg-light-surface-container-lowest', 'border', 'border-light-outline-variant', 'text-light-on-surface');
            }
        });
    }

    let searchDebounce;
    function fetchProducts(baseUrl, search, slug) {
        const loaders = [document.getElementById('searchLoaderDesktop'), document.getElementById('searchLoaderMobile')];
        loaders.forEach(l => l && l.classList.remove('hidden'));

        const url = new URL(baseUrl, window.location.origin);
        if (search && search.trim()) {
            url.searchParams.set('search', search.trim());
        } else {
            url.searchParams.delete('search');
        }

        fetch(url.toString(), { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } })
            .then(r => r.json())
            .then(data => {
                const desktopGrid = document.getElementById('productsGridDesktop');
                const mobileGrid  = document.getElementById('productsGridMobile');
                if (desktopGrid && data.html !== undefined) desktopGrid.innerHTML = data.html;
                if (mobileGrid) mobileGrid.innerHTML = data.mobile_html !== undefined ? data.mobile_html : data.html;

                const label = (data.count ?? 0) + (data.count === 1 ? ' item' : ' items');
                document.querySelectorAll('.product-count-badge').forEach(el => el.textContent = label);

                currentUrl  = baseUrl;
                currentSlug = slug || '';
                setActiveTab(currentSlug);
                window.history.pushState({}, '', url.toString());
                bindAddCartForms();
                if (isVegOnly || currentSpecialFilter) filterProductsLocally();
            })
            .catch(console.error)
            .finally(() => loaders.forEach(l => l && l.classList.add('hidden')));
    }

    document.querySelectorAll('.cat-tab').forEach(tab => {
        tab.addEventListener('click', function (e) {
            e.preventDefault();
            const search = document.getElementById('liveSearchInputDesktop')?.value
                || document.getElementById('liveSearchInputMobile')?.value
                || '';
            fetchProducts(this.getAttribute('href'), search, this.dataset.slug || '');
            this.scrollIntoView({ behavior: 'smooth', inline: 'nearest', block: 'nearest' });
        });
    });

    const searchDesktop = document.getElementById('liveSearchInputDesktop');
    const searchMobile  = document.getElementById('liveSearchInputMobile');
    const clearDesktop  = document.getElementById('clearSearchBtnDesktop');
    const clearMobile   = document.getElementById('clearSearchBtnMobile');

    function handleSearchInput(val) {
        if (searchDesktop && searchDesktop.value !== val) searchDesktop.value = val;
        if (searchMobile && searchMobile.value !== val) searchMobile.value = val;
        if (clearDesktop) clearDesktop.style.display = val ? 'inline-flex' : 'none';
        if (clearMobile)  clearMobile.style.display  = val ? 'inline-flex' : 'none';

        clearTimeout(searchDebounce);
        searchDebounce = setTimeout(() => fetchProducts(currentUrl, val, currentSlug), 380);
    }

    searchDesktop?.addEventListener('input', function () { handleSearchInput(this.value); });
    searchMobile?.addEventListener('input',  function () { handleSearchInput(this.value); });

    window.clearMenuSearch = function () {
        if (searchDesktop) searchDesktop.value = '';
        if (searchMobile)  searchMobile.value  = '';
        if (clearDesktop)  clearDesktop.style.display = 'none';
        if (clearMobile)   clearMobile.style.display  = 'none';
        fetchProducts(currentUrl, '', currentSlug);
    };

    /* ── ITEM DETAIL MODAL ── */
    window.openItemModalFromElement = function (el) {
        if (!el || !el.dataset) return;
        const ds = el.dataset;
        let allergies = [];
        let dietaries = [];
        try { allergies = JSON.parse(ds.allergies || '[]'); } catch (e) {}
        try { dietaries = JSON.parse(ds.dietaries || '[]'); } catch (e) {}

        modalCurrentProductId    = ds.productId;
        modalCurrentProductName  = ds.name || '';
        modalCurrentProductDesc  = ds.desc || '';
        modalCurrentProductPrice = parseFloat(ds.price) || 0;
        modalCurrentQty          = 1;

        const appPrice = parseFloat(ds.appPrice) || (modalCurrentProductPrice * 1.28);
        const isVeg    = ds.isVeg === 'true' || ds.isVeg === '1';
        const isBev    = ds.isBev === 'true' || ds.isBev === '1';

        const setTxt = (id, txt) => { const n = document.getElementById(id); if (n) n.textContent = txt; };
        setTxt('modalName', modalCurrentProductName);
        setTxt('modalPrice', '£' + modalCurrentProductPrice.toFixed(2));
        setTxt('modalAppPrice', modalCurrentProductPrice > 0 ? '£' + appPrice.toFixed(2) + ' apps' : '');
        setTxt('modalAllergy', allergies.length ? allergies.join(', ') : 'None listed — check with kitchen if severe');
        setTxt('modalDietary', dietaries.length ? dietaries.join(', ') : (isVeg ? 'Vegetarian' : (isBev ? 'Beverage' : 'Non-Vegetarian')));
        setTxt('modalDesc', (modalCurrentProductDesc && modalCurrentProductDesc.trim())
            ? modalCurrentProductDesc.trim()
            : 'Freshly prepared to order with authentic ingredients at true menu price.');
        setTxt('modalRating', ds.rating ? '★ ' + ds.rating : '');
        setTxt('modalQty', '1');
        setTxt('modalAddLabel', (ds.hasCustom === 'true') ? 'Customise & Add' : 'Add to order');
        setTxt('modalAddPrice', '£' + modalCurrentProductPrice.toFixed(2));

        const vegWrap = document.getElementById('modalVegWrap');
        if (vegWrap) {
            vegWrap.className = 'veg-dot-wrap ' + (isVeg ? 'veg' : (isBev ? 'bev' : 'nonveg'));
            vegWrap.innerHTML = '<span></span>';
        }

        const img = document.getElementById('modalImg');
        const ph  = document.getElementById('modalImgPlaceholder');
        if (img && ph) {
            if (ds.img) {
                img.src = ds.img;
                img.classList.remove('hidden');
                ph.classList.add('hidden');
            } else {
                img.classList.add('hidden');
                ph.classList.remove('hidden');
            }
        }

        const modal = document.getElementById('itemDetailModal');
        if (modal) modal.classList.remove('hidden');
    };

    window.closeItemModal = function (e) {
        const modal = document.getElementById('itemDetailModal');
        if (!modal) return;
        if (!e || e.target === modal) modal.classList.add('hidden');
    };

    window.modalQtyChange = function (delta) {
        modalCurrentQty = Math.max(1, modalCurrentQty + delta);
        const qtyEl   = document.getElementById('modalQty');
        const priceEl = document.getElementById('modalAddPrice');
        if (qtyEl)   qtyEl.textContent = String(modalCurrentQty);
        if (priceEl) priceEl.textContent = '£' + (modalCurrentProductPrice * modalCurrentQty).toFixed(2);
    };

    window.modalAddToCart = function () {
        if (!modalCurrentProductId) return;
        const form = document.querySelector(`.addCartForm[data-product-id="${modalCurrentProductId}"]`);
        if (form) {
            const qi = form.querySelector('[name="quantity"]');
            if (qi) qi.value = modalCurrentQty;

            const variants = JSON.parse(form.dataset.variants || '[]');
            const addons   = JSON.parse(form.dataset.addons   || '[]');
            document.getElementById('itemDetailModal')?.classList.add('hidden');

            if (variants.length || addons.length) {
                activeForm = form;
                buildVariantAddonModal(form, modalCurrentQty);
            } else {
                submitCart(form);
            }
        } else {
            document.getElementById('itemDetailModal')?.classList.add('hidden');
        }
    };

    /* ── VARIANT / ADDON CUSTOMIZATION MODAL ── */
    function updateVariantModalTotal() {
        const sel = document.getElementById('variantSelect');
        let unitPrice = variantBasePrice;
        if (sel && sel.selectedOptions.length) {
            const p = parseFloat(sel.selectedOptions[0].dataset.price);
            if (!isNaN(p)) unitPrice = p;
        }
        const addonsTotal = (window.selectedAddons || []).reduce((sum, a) => sum + (parseFloat(a.price) || 0), 0);
        const total = (unitPrice + addonsTotal) * variantQty;
        const lbl = document.getElementById('variantConfirmLabel');
        if (lbl) lbl.textContent = 'Add to basket • £' + total.toFixed(2);
    }

    function buildVariantAddonModal(form, initialQty) {
        if (typeof window.hideGlobalLoader === 'function') window.hideGlobalLoader();

        const card     = form.closest('.menu-card');
        const prodName = form.dataset.productName || card?.dataset.name || modalCurrentProductName || 'Customise Dish';
        const prodDesc = card?.dataset.desc || modalCurrentProductDesc || '';
        variantBasePrice = parseFloat(card?.dataset.price || 0) || 0;

        const nameEl = document.getElementById('variantModalProductName');
        if (nameEl) nameEl.textContent = prodName;

        const descEl = document.getElementById('variantModalProductDesc');
        if (descEl) {
            if (prodDesc && prodDesc.trim()) {
                descEl.textContent = prodDesc.trim();
                descEl.classList.remove('hidden');
            } else {
                descEl.classList.add('hidden');
            }
        }

        const variants = JSON.parse(form.dataset.variants || '[]');
        const addons   = JSON.parse(form.dataset.addons   || '[]');
        let html = '';

        if (variants.length) {
            html += `<div class="flex flex-col gap-gutter-sm">
                <span class="font-title text-title-md text-light-on-surface">Choose option</span>
                <select id="variantSelect" onchange="window._updateVariantModalTotal()"
                        class="w-full rounded-lg border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-gutter-sm font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-0">`;
            variants.forEach((v, i) => {
                const isRegular = (v.name || '').toLowerCase() === 'regular';
                const firstFallback = !variants.some(x => (x.name || '').toLowerCase() === 'regular') && i === 0;
                const sel = (isRegular || firstFallback) ? 'selected' : '';
                const vPrice = parseFloat(v.price || 0).toFixed(2);
                html += `<option value="${v.id}" data-price="${vPrice}" ${sel}>${escapeHtml(v.name)} — £${vPrice}</option>`;
            });
            html += `</select></div>`;
        }

        if (addons.length) {
            const grouped = {};
            addons.forEach(a => {
                const cat = a.category_name || a.addon_category?.name || (a.addon_category ? a.addon_category : null) || 'Add extras';
                (grouped[cat] = grouped[cat] || []).push(a);
            });

            Object.entries(grouped).forEach(([cat, items]) => {
                html += `<div class="flex flex-col gap-gutter-sm">
                    <span class="font-title text-title-md text-light-on-surface">${escapeHtml(cat)}</span>
                    <div class="flex flex-col gap-gutter-xs">`;
                items.forEach(a => {
                    const addonName  = a.addon_name || a.name || '';
                    const addonPrice = parseFloat(a.price || 0).toFixed(2);
                    html += `<button type="button"
                                     class="addon-card w-full flex items-center justify-between rounded bg-light-surface-container-low border border-light-outline-variant/70 p-gutter-md text-left transition-colors"
                                     data-id="${a.id}" data-name="${escapeHtml(addonName)}" data-price="${addonPrice}">
                                <span class="font-body text-body-md text-light-on-surface">${escapeHtml(addonName)}</span>
                                <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">+ £${addonPrice}</span>
                             </button>`;
                });
                html += `</div></div>`;
            });
        }

        variantQty = Math.max(1, parseInt(initialQty || 1, 10));
        html += `<div class="flex items-center justify-between pt-gutter-xs">
            <span class="font-title text-title-md text-light-on-surface">Quantity</span>
            <div class="inline-flex items-center rounded-full border border-light-outline-variant bg-light-surface-container-low overflow-hidden">
                <button type="button" onclick="changeVariantQty(-1)" class="w-10 h-10 flex items-center justify-center font-bold text-title-md text-light-on-surface hover:bg-light-surface-container">−</button>
                <span id="variantQty" class="w-8 text-center font-mono text-mono-md text-light-on-surface tabular-nums">${variantQty}</span>
                <button type="button" onclick="changeVariantQty(1)" class="w-10 h-10 flex items-center justify-center font-bold text-title-md text-light-on-surface hover:bg-light-surface-container">+</button>
            </div>
        </div>`;

        document.getElementById('variantOptions').innerHTML = html;
        window.selectedAddons = [];
        window._updateVariantModalTotal = updateVariantModalTotal;

        document.querySelectorAll('.addon-card').forEach(cardBtn => {
            cardBtn.addEventListener('click', function () {
                const id  = this.dataset.id;
                const idx = window.selectedAddons.findIndex(a => a.id === id);
                if (idx > -1) {
                    window.selectedAddons.splice(idx, 1);
                    this.classList.remove('border-light-primary', 'bg-light-surface-variant/30');
                    this.classList.add('border-light-outline-variant/70', 'bg-light-surface-container-low');
                } else {
                    window.selectedAddons.push({ id, name: this.dataset.name, price: this.dataset.price });
                    this.classList.remove('border-light-outline-variant/70', 'bg-light-surface-container-low');
                    this.classList.add('border-light-primary', 'bg-light-surface-variant/30');
                }
                updateVariantModalTotal();
            });
        });

        updateVariantModalTotal();
        const vm = document.getElementById('variantModal');
        if (vm) {
            vm.classList.remove('hidden');
            vm.classList.add('open');
        }
    }

    window.changeVariantQty = function (delta) {
        variantQty = Math.max(1, variantQty + delta);
        const el = document.getElementById('variantQty');
        if (el) el.textContent = String(variantQty);
        updateVariantModalTotal();
    };

    window.closeVariantModal = function () {
        const vm = document.getElementById('variantModal');
        if (vm) {
            vm.classList.remove('open');
            vm.classList.add('hidden');
        }
    };

    window.confirmVariant = function () {
        if (!activeForm) return;
        activeForm.querySelectorAll('.addonInput').forEach(e => e.remove());

        const vs = document.getElementById('variantSelect');
        if (vs && vs.value) {
            const vi = activeForm.querySelector('.variantId');
            if (vi) vi.value = vs.value;
        }

        (window.selectedAddons || []).forEach(a => {
            const inp = document.createElement('input');
            inp.type = 'hidden';
            inp.name = 'addons[]';
            inp.value = a.id;
            inp.className = 'addonInput';
            activeForm.appendChild(inp);
        });

        const qi = activeForm.querySelector('[name="quantity"]');
        if (qi) qi.value = variantQty;

        window.closeVariantModal();
        submitCart(activeForm);
    };

    /* ── CART ACTIONS ── */
    async function submitCart(form) {
        if (!form) return;
        try {
            if (typeof window.showGlobalLoader === 'function') {
                window.showGlobalLoader('Adding to Basket...', 'Please wait', 0);
            }
            const res = await fetch('/cart/add', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken(), 'Accept': 'application/json' },
                body: new FormData(form)
            });
            const data = await res.json();

            if (typeof window.hideGlobalLoader === 'function') window.hideGlobalLoader();

            if (data.different_restaurant) {
                showCartReplaceModal(data.message, form);
                return;
            }
            if (!data.success && data.message) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({ icon: 'info', title: 'Notice', text: data.message, confirmButtonColor: '#950A1A' });
                } else {
                    alert(data.message);
                }
                return;
            }
            if (data.success) {
                window.closeVariantModal();
                updateCounts(data.count);
                await refreshCartSidebar();

                const itemName = form.dataset.productName || form.closest('.menu-card')?.dataset.name || modalCurrentProductName || '';
                if (typeof window.showElegantCartToast === 'function') {
                    window.showElegantCartToast(itemName);
                }
            }
        } catch (e) {
            console.error(e);
            if (typeof window.hideGlobalLoader === 'function') window.hideGlobalLoader();
        }
    }

    function updateCounts(count) {
        const num = parseInt(count, 10) || 0;
        document.querySelectorAll('#cartCount, #mobileCartCount, #mobileToggleCartCount, #bottomBarCartCount, .cart-count-badge, .cart-count').forEach(el => {
            el.textContent = num;
            if (num > 0) {
                el.style.display = (el.id === 'mobileToggleCartCount' || el.style.position === 'absolute') ? 'flex' : 'inline-flex';
            } else {
                el.style.display = 'none';
            }
        });

        const mobCountEl = document.getElementById('mobileBasketCount');
        if (mobCountEl) mobCountEl.textContent = String(num);
        const mobPill = document.getElementById('mobileBasketPill');
        if (mobPill) mobPill.classList.toggle('hidden', num <= 0);
    }

    function updateBasketTotalsUI() {
        const subtotal = parseFloat(String(latestCartData.subtotal || 0).replace(/,/g, '')) || 0;
        const count    = parseInt(latestCartData.count || 0, 10) || 0;
        const isPickup = fulfilmentMode === 'pickup';
        const activeDelivery = (count > 0 && !isPickup) ? Number(window.deliveryFee || 0) : 0;
        const total = subtotal + activeDelivery;

        // Comparison vs Inflated Delivery Apps (~28% menu markup + £2.49 delivery + £1.95 service fee)
        const otherFood     = subtotal * 1.28;
        const otherDelivery = (count > 0 && !isPickup) ? 2.49 : 0;
        const otherFee      = count > 0 ? 1.95 : 0;
        const otherTotal    = otherFood + otherDelivery + otherFee;
        const saved         = count > 0 ? Math.max(0, otherTotal - total) : 0;

        const setTxt = (id, txt) => { const n = document.getElementById(id); if (n) n.textContent = txt; };
        setTxt('subtotal-val', '£' + subtotal.toFixed(2));
        setTxt('desktopDeliveryLabel', isPickup ? 'Store pickup' : (window.deliveryLabel + ' delivery'));
        setTxt('desktopDeliveryVal', isPickup ? '£0.00' : ('£' + Number(window.deliveryFee || 0).toFixed(2)));
        setTxt('total-val', '£' + total.toFixed(2));
        setTxt('desktopSavedVal', '-£' + saved.toFixed(2));
        setTxt('checkout-btn-label', 'Checkout with Worldpay • £' + total.toFixed(2));

        // Mobile floating pill
        setTxt('mobileBasketCount', String(count));
        setTxt('mobileBasketLabel', 'View basket • Save £' + saved.toFixed(2));
        setTxt('mobileBasketTotal', '£' + total.toFixed(2));
        const mobPill = document.getElementById('mobileBasketPill');
        if (mobPill) mobPill.classList.toggle('hidden', count <= 0);

        // Compare Drawer
        setTxt('compare-title', count > 0 ? ('You save £' + saved.toFixed(2) + ' on HYST') : '0% Markup Comparison');
        setTxt('compareHystTotal', '£' + total.toFixed(2));
        setTxt('compareHystBreakdown', 'Food £' + subtotal.toFixed(2) + (isPickup ? ' + £0.00 pickup' : (' + £' + Number(window.deliveryFee || 0).toFixed(2) + ' delivery')) + ' • £0 fee');
        setTxt('compareOtherTotal', '£' + otherTotal.toFixed(2));
        setTxt('compareOtherBreakdown', isPickup ? 'Inflated menu + £1.95 fee' : 'Inflated menu + £2.49 delivery + £1.95 fee');
        setTxt('compareCheckoutLabel', count > 0 ? ('Proceed to Checkout • £' + total.toFixed(2)) : 'View Basket');
    }

    async function refreshCartSidebar() {
        try {
            const res = await fetch('/cart/summary', {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            });
            if (!res.ok) return;
            const data = await res.json();
            latestCartData = data;
            renderCartSidebar(data);
        } catch (e) {}
    }

    function renderCartSidebar(data) {
        const empty = document.getElementById('cartEmptyStateDesktop');
        const cont  = document.getElementById('cartItemsContainerDesktop');
        const list  = document.getElementById('cartItemsListDesktop');

        updateCounts(data.count || 0);

        if (!data.items || data.items.length === 0) {
            if (empty) empty.classList.remove('hidden');
            if (cont)  { cont.classList.add('hidden'); cont.classList.remove('flex'); }
            updateBasketTotalsUI();
            return;
        }

        const rName = document.getElementById('cartRestaurantNameDesktop');
        if (rName && data.restaurant_name) {
            rName.textContent = data.restaurant_name + ' • True menu prices';
        }

        if (empty) empty.classList.add('hidden');
        if (cont)  { cont.classList.remove('hidden'); cont.classList.add('flex'); }

        if (list) {
            list.innerHTML = data.items.map(item => {
                const addonsList = (item.addons || []).map(a =>
                    `<span class="inline-block rounded-full bg-light-surface-container-low border border-light-outline-variant/60 px-2 py-0.5 font-body text-body-sm text-light-on-surface-variant">${escapeHtml(a.name)} (+£${parseFloat(a.price).toFixed(2)})</span>`
                ).join(' ');

                return `
                <li class="cart-row flex items-start justify-between gap-gutter-sm pb-gutter-sm border-b border-light-outline-variant/40 last:border-b-0" data-cart-key="${escapeHtml(item.cart_key)}">
                    <div class="flex flex-col gap-1 min-w-0 flex-1">
                        <span class="font-label text-label-lg text-light-on-surface truncate">${item.qty}x ${escapeHtml(item.name)}</span>
                        ${item.variant_name ? `<span class="font-body text-body-sm text-light-on-surface-variant">${escapeHtml(item.variant_name)}</span>` : ''}
                        ${addonsList ? `<div class="flex flex-wrap gap-1 mt-0.5">${addonsList}</div>` : ''}
                        <div class="flex items-center gap-gutter-sm mt-1">
                            <div class="inline-flex items-center rounded-full border border-light-outline-variant bg-light-surface-container-low overflow-hidden">
                                <button type="button" onclick="cartAdjust('${escapeHtml(item.cart_key)}', -1)" class="w-6 h-6 flex items-center justify-center font-bold text-body-md text-light-on-surface hover:bg-light-surface-container">−</button>
                                <span class="qty-val w-6 text-center font-mono text-label-md text-light-on-surface tabular-nums">${item.qty}</span>
                                <button type="button" onclick="cartAdjust('${escapeHtml(item.cart_key)}', 1)" class="w-6 h-6 flex items-center justify-center font-bold text-body-md text-light-on-surface hover:bg-light-surface-container">+</button>
                            </div>
                            <button type="button" onclick="removeCartItem('${escapeHtml(item.cart_key)}')" class="font-label text-label-sm text-light-error hover:underline bg-transparent border-0 p-0 cursor-pointer">
                                Remove
                            </button>
                        </div>
                    </div>
                    <span class="item-line-total font-mono text-mono-md text-light-on-surface tabular-nums shrink-0">£${parseFloat(item.line_total).toFixed(2)}</span>
                </li>`;
            }).join('');
        }

        updateBasketTotalsUI();
    }

    window.cartAdjust = async function (cartKey, delta) {
        try {
            const res = await fetch(`/cart/${delta > 0 ? 'increase' : 'decrease'}/${encodeURIComponent(cartKey)}`, {
                headers: {
                    'X-CSRF-TOKEN': csrfToken(),
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });
            const data = await res.json();
            if (data.success) {
                updateCounts(data.cart_count);
            }
        } catch (e) {}
        await refreshCartSidebar();
    };

    window.removeCartItem = async function (cartKey) {
        try {
            await fetch(`/cart/remove/${encodeURIComponent(cartKey)}`, {
                headers: {
                    'X-CSRF-TOKEN': csrfToken(),
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });
        } catch (e) {}
        await refreshCartSidebar();
    };

    /* ── CART REPLACE MODAL ── */
    function showCartReplaceModal(message, form) {
        pendingCartForm = form;
        const txt = document.getElementById('cartReplaceText');
        if (txt) txt.textContent = message;
        const m = document.getElementById('cartReplaceModal');
        if (m) { m.classList.remove('hidden'); m.classList.add('open'); }
    }

    window.closeCartReplaceModal = function () {
        const m = document.getElementById('cartReplaceModal');
        if (m) { m.classList.remove('open'); m.classList.add('hidden'); }
    };

    document.getElementById('confirmReplaceCart')?.addEventListener('click', async function () {
        window.closeCartReplaceModal();
        await fetch('/cart/clear', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken(), 'Accept': 'application/json' }
        });
        if (pendingCartForm) submitCart(pendingCartForm);
    });

    /* ── BIND FORMS ── */
    function bindAddCartForms() {
        document.querySelectorAll('.addCartForm').forEach(form => {
            if (form.dataset.bound === '1') return;
            form.dataset.bound = '1';

            form.addEventListener('submit', function (e) {
                e.preventDefault();
                e.stopPropagation();
                const variants = JSON.parse(form.dataset.variants || '[]');
                const addons   = JSON.parse(form.dataset.addons   || '[]');

                if (!variants.length && !addons.length) {
                    submitCart(form);
                    return;
                }
                activeForm = form;
                buildVariantAddonModal(form, 1);
            });
        });
    }

    /* ── COMPARE DRAWER ── */
    window.openCompareDrawer = function () {
        document.getElementById('compare-drawer')?.classList.remove('hidden');
    };
    window.closeCompareDrawer = function () {
        document.getElementById('compare-drawer')?.classList.add('hidden');
    };

    /* ── FAVOURITES ── */
    function updateFavButtonsUI(isFav) {
        document.querySelectorAll('.fav-toggle-btn').forEach(btn => {
            btn.classList.toggle('text-light-primary', isFav);
            btn.classList.toggle('text-light-on-surface', !isFav);
            const icon = btn.querySelector('.fav-icon');
            if (icon) {
                icon.textContent = isFav ? 'favorite' : 'favorite_border';
                icon.style.fontVariationSettings = isFav ? "'FILL' 1" : "'FILL' 0";
            }
        });
    }

    window.closeFavoritePopup = function () {
        const m = document.getElementById('favoriteModal');
        if (m) { m.classList.remove('open'); m.classList.add('hidden'); }
    };

    window.saveFavorite = async function () {
        try {
            const res = await fetch(`/restaurant/${window.restaurantId}/favorite`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken(), 'Accept': 'application/json' }
            });
            if (res.status === 401) {
                const m = document.getElementById('favoriteModal');
                if (m) { m.classList.remove('hidden'); m.classList.add('open'); }
                return;
            }
            window.isFavorite = true;
            updateFavButtonsUI(true);
            window.closeFavoritePopup();
        } catch (e) {}
    };

    window.toggleRestaurantFavorite = async function () {
        if (!window.isAuthUser) {
            const m = document.getElementById('favoriteModal');
            if (m) { m.classList.remove('hidden'); m.classList.add('open'); }
            return;
        }
        if (!window.isFavorite) {
            await window.saveFavorite();
        } else {
            try {
                await fetch(`/favorite-restaurant/${window.restaurantId}`, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': csrfToken(), 'Accept': 'application/json' }
                });
                window.isFavorite = false;
                updateFavButtonsUI(false);
            } catch (e) {}
        }
    };

    /* ── AR / 3D VIEW ── */
    const _video = document.getElementById('camera');
    const _pizza = document.getElementById('pizza');
    let _rotY = 0, _dragging = false, _startX = 0;

    window.openAR = async function (img) {
        const arModal = document.getElementById('arModal');
        if (arModal) arModal.classList.remove('hidden');
        if (_pizza) _pizza.style.backgroundImage = `url('${img}')`;
        try {
            const s = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' }, audio: false });
            if (_video) _video.srcObject = s;
        } catch (e) {
            alert('Please allow camera access to view in 3D AR.');
        }
    };

    window.closeAR = function () {
        const arModal = document.getElementById('arModal');
        if (arModal) arModal.classList.add('hidden');
        if (_video && _video.srcObject) _video.srcObject.getTracks().forEach(t => t.stop());
    };

    if (_pizza) {
        _pizza.addEventListener('mousedown', e => { _dragging = true; _startX = e.clientX; });
        document.addEventListener('mouseup', () => _dragging = false);
        document.addEventListener('mousemove', e => {
            if (!_dragging) return;
            _rotY += (e.clientX - _startX) * 0.7;
            _pizza.style.transform = `rotateY(${_rotY}deg)`;
            _startX = e.clientX;
        });
        _pizza.addEventListener('touchstart', e => { _dragging = true; _startX = e.touches[0].clientX; });
        _pizza.addEventListener('touchend', () => _dragging = false);
        _pizza.addEventListener('touchmove', e => {
            if (!_dragging) return;
            _rotY += (e.touches[0].clientX - _startX) * 0.7;
            _pizza.style.transform = `rotateY(${_rotY}deg)`;
            _startX = e.touches[0].clientX;
        });
    }

    /* ── INIT ── */
    document.addEventListener('DOMContentLoaded', function () {
        bindAddCartForms();
        refreshCartSidebar();
        fetch('/cart-count')
            .then(r => r.json())
            .then(d => updateCounts(d.count))
            .catch(() => {});
    });
})();
</script>
@endsection
