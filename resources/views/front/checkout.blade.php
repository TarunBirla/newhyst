@extends('front.layouts.app')

@section('content')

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
        'headline-md': ['20px', { lineHeight: '24px', letterSpacing: '-0.2px', fontWeight: '700' }],
        'title-lg': ['18px', { lineHeight: '22px', letterSpacing: '-0.1px', fontWeight: '600' }],
        'title-md': ['16px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '600' }],
        'body-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
        'body-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.1px', fontWeight: '400' }],
        'label-lg': ['14px', { lineHeight: '18px', letterSpacing: '0.1px', fontWeight: '600' }],
        'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.2px', fontWeight: '600' }],
        'label-sm': ['11px', { lineHeight: '14px', letterSpacing: '0.3px', fontWeight: '600' }],
        'mono-md': ['13px', { lineHeight: '16px', letterSpacing: '0px', fontWeight: '600' }],
      },
      transitionDuration: {
        'state-change': '100ms',
      },
      transitionTimingFunction: {
        'state-change': 'ease-out',
      },
    },
  },
};
</script>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Work+Sans:wght@400;500;600&family=Chivo+Mono:wght@600&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

<style>
    :root {
        --primary: #950A1A;
        --primary-hover: #B8292F;
        --primary-light: #F7F3EE;
        --primary-border: #E2BEBC;
        --green: #1F7A4C;
        --green-light: #D3F4E0;
        --green-border: #A7F3D0;
        --bg: #FDF9F4;
        --white: #FFFFFF;
        --border: #E2BEBC;
        --border-soft: #F1EDE8;
        --text: #1C1C19;
        --muted: #5A403F;
        --label: #1C1C19;
        --input-bg: #F7F3EE;
    }

    #hyst-checkout-page {
        background: #FDF9F4;
        color: #1C1C19;
        font-family: 'Work Sans', system-ui, -apple-system, sans-serif;
        min-height: 100vh;
        padding-bottom: 48px;
    }

    #hyst-checkout-page .material-symbols-outlined,
    #mobileFooter .material-symbols-outlined,
    #foodQualityModal .material-symbols-outlined {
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

    /* ── SHARED / ADDRESS PARTIAL COMPATIBLE CARD STYLES ── */
    #hyst-checkout-page .co-card {
        background: #FFFFFF;
        border-radius: 20px;
        padding: 18px 20px;
        border: 1px solid #E2BEBC;
        box-shadow: 0 1px 3px rgba(28, 28, 25, 0.03);
    }

    #hyst-checkout-page .co-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
    }

    #hyst-checkout-page .co-card-title {
        font-family: 'Outfit', sans-serif;
        font-size: 18px;
        font-weight: 700;
        color: #1C1C19;
        display: flex;
        align-items: center;
        gap: 10px;
        letter-spacing: -0.2px;
    }

    #hyst-checkout-page .step-num {
        width: 24px;
        height: 24px;
        background: #950A1A;
        color: #FFFFFF;
        border-radius: 9999px;
        font-family: 'Chivo Mono', monospace;
        font-size: 11px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    /* ── ORDER ITEMS ── */
    #hyst-checkout-page .co-item {
        display: flex;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid rgba(226, 190, 188, 0.6);
        align-items: flex-start;
    }
    #hyst-checkout-page .co-item:first-child { padding-top: 2px; }
    #hyst-checkout-page .co-item:last-child { border-bottom: none; padding-bottom: 0; }

    #hyst-checkout-page .co-item-img {
        width: 56px;
        height: 56px;
        border-radius: 12px;
        object-fit: cover;
        border: 1px solid #E2BEBC;
        background: #F7F3EE;
        flex-shrink: 0;
    }
    #hyst-checkout-page .co-item-body {
        flex: 1;
        min-width: 0;
    }
    #hyst-checkout-page .co-item-name {
        font-family: 'Outfit', sans-serif;
        font-size: 15px;
        font-weight: 600;
        color: #1C1C19;
        line-height: 1.25;
    }

    #hyst-checkout-page .qty-controls {
        display: inline-flex;
        align-items: center;
        border: 1px solid #E2BEBC;
        border-radius: 9999px;
        overflow: hidden;
        background: #F7F3EE;
        padding: 2px;
        gap: 2px;
    }
    #hyst-checkout-page .qty-btn {
        width: 26px;
        height: 26px;
        border-radius: 9999px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        font-size: 14px;
        font-weight: 700;
        transition: all 0.15s ease;
    }
    #hyst-checkout-page .qty-btn.minus {
        background: #FFFFFF;
        color: #1C1C19;
    }
    #hyst-checkout-page .qty-btn.plus {
        background: #950A1A;
        color: #FFFFFF;
    }
    #hyst-checkout-page .qty-btn.minus:hover { background: #F1EDE8; }
    #hyst-checkout-page .qty-btn.plus:hover { background: #B8292F; }
    #hyst-checkout-page .qty-num {
        min-width: 24px;
        text-align: center;
        font-family: 'Chivo Mono', monospace;
        font-size: 12px;
        font-weight: 600;
        color: #1C1C19;
    }

    #hyst-checkout-page .co-remove-btn {
        color: #8E706E;
        font-size: 11.5px;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.15s;
        white-space: nowrap;
    }
    #hyst-checkout-page .co-remove-btn:hover { color: #950A1A; }

    /* ── ORDER TYPE & DELIVERY SCHEDULE GRID (ALSO USED BY address/index.blade.php) ── */
    #hyst-checkout-page .ot-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
    }
    @media (max-width: 1024px) {
        #hyst-checkout-page .ot-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    @media (max-width: 480px) {
        #hyst-checkout-page .ot-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
        }
    }

    #hyst-checkout-page .ot-label,
    #hyst-checkout-page .dt-label {
        border: 1.5px solid #E2BEBC;
        border-radius: 14px;
        padding: 12px;
        cursor: pointer;
        transition: all 0.15s ease-out;
        display: flex;
        align-items: center;
        gap: 10px;
        background: #FFFFFF;
        position: relative;
        min-height: 68px;
        width: 100%;
    }
    #hyst-checkout-page .ot-label input[type=radio],
    #hyst-checkout-page .dt-label input[type=radio] { display: none; }

    #hyst-checkout-page .ot-label:hover,
    #hyst-checkout-page .dt-label:hover {
        border-color: #950A1A;
        background: #F7F3EE;
    }

    #hyst-checkout-page .ot-label.checked,
    #hyst-checkout-page .dt-label.checked {
        border-color: #950A1A;
        background: #F7F3EE;
        box-shadow: 0 0 0 1px #950A1A;
    }

    #hyst-checkout-page .ot-label .selected-badge {
        display: none;
        position: absolute;
        top: 6px;
        right: 6px;
        background: #950A1A;
        color: #FFFFFF;
        font-size: 9.5px;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 9999px;
        line-height: 1.2;
        white-space: nowrap;
    }
    #hyst-checkout-page .ot-label.checked .selected-badge { display: inline-block; }

    #hyst-checkout-page .ot-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: #F1EDE8;
        color: #5A403F;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
        transition: all 0.15s;
    }
    #hyst-checkout-page .ot-label.checked .ot-icon,
    #hyst-checkout-page .dt-label.checked .ot-icon {
        background: #FFDAD7;
        color: #950A1A;
    }

    #hyst-checkout-page .ot-text-wrap {
        flex: 1;
        min-width: 0;
        padding-right: 10px;
    }
    #hyst-checkout-page .ot-title {
        font-family: 'Outfit', sans-serif;
        font-size: 13.5px;
        font-weight: 600;
        color: #1C1C19;
        line-height: 1.2;
    }
    #hyst-checkout-page .ot-sub {
        font-size: 11px;
        color: #5A403F;
        margin-top: 2px;
        line-height: 1.2;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    #hyst-checkout-page .co-hidden { display: none !important; }

    /* Address component inner harmony */
    #hyst-checkout-page #deliveryFields {
        margin-top: 16px;
        padding-top: 16px;
        border-top: 1px solid rgba(226, 190, 188, 0.7);
    }
    #hyst-checkout-page #deliveryFields .section-label {
        font-family: 'Outfit', sans-serif;
        font-size: 15px;
        font-weight: 700;
        color: #1C1C19;
        margin-bottom: 10px;
    }
    #hyst-checkout-page .address-option-row {
        border-radius: 12px !important;
        border-color: #E2BEBC !important;
        background: #F7F3EE !important;
    }
    #hyst-checkout-page .address-option-row.selected {
        border-color: #950A1A !important;
        background: #FFFFFF !important;
        box-shadow: 0 0 0 1px #950A1A !important;
    }
    #hyst-checkout-page .co-btn-add-address {
        border-radius: 9999px !important;
        border: 1.5px dashed #950A1A !important;
        color: #950A1A !important;
        background: #FDF9F4 !important;
        font-weight: 600 !important;
    }
    #hyst-checkout-page .co-btn-add-address:hover {
        background: #F7F3EE !important;
    }

    /* Inputs & Promo buttons */
    #hyst-checkout-page .co-input,
    #hyst-checkout-page .co-textarea {
        width: 100%;
        border: 1px solid #E2BEBC;
        border-radius: 12px;
        padding: 10px 14px;
        font-size: 13.5px;
        font-family: 'Work Sans', sans-serif;
        color: #1C1C19;
        background: #FFFFFF;
        outline: none;
        transition: border-color 0.15s, box-shadow 0.15s;
    }
    #hyst-checkout-page .co-input:focus,
    #hyst-checkout-page .co-textarea:focus {
        border-color: #950A1A;
        box-shadow: 0 0 0 2px rgba(149, 10, 26, 0.12);
    }

    #hyst-checkout-page .co-promo-btn {
        width: 84px;
        flex-shrink: 0;
        background: #950A1A;
        color: #FFFFFF;
        border: none;
        border-radius: 9999px;
        padding: 9px 14px;
        font-family: 'Work Sans', sans-serif;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.15s;
        text-align: center;
    }
    #hyst-checkout-page .co-promo-btn:hover { background: #B8292F; }

    /* Summary Card */
    #hyst-checkout-page .co-summary {
        background: #FFFFFF;
        border-radius: 24px;
        padding: 20px;
        border: 1px solid #E2BEBC;
        box-shadow: 0 2px 12px rgba(28, 28, 25, 0.04);
    }
    #hyst-checkout-page .summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
        font-size: 13px;
    }
    #hyst-checkout-page .summary-row .sr-label {
        color: #5A403F;
        font-weight: 500;
    }
    #hyst-checkout-page .summary-row .sr-value {
        font-family: 'Chivo Mono', monospace;
        font-weight: 600;
        color: #1C1C19;
        font-variant-numeric: tabular-nums;
    }
    #hyst-checkout-page .summary-row .sr-value.green { color: #1F7A4C; }

    #hyst-checkout-page .summary-divider {
        border: none;
        border-top: 1px dashed #E2BEBC;
        margin: 10px 0;
    }

    /* Payment Options */
    #hyst-checkout-page .pay-option-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        border: 1.5px solid #E2BEBC;
        border-radius: 12px;
        padding: 14px 16px;
        cursor: pointer;
        background: #FFFFFF;
        transition: all 0.15s ease-out;
        width: 100%;
    }
    #hyst-checkout-page .pay-option-card.checked {
        border-color: #950A1A;
        background: #F7F3EE;
    }
    #hyst-checkout-page .pay-option-card .pay-check-icon {
        color: #8E706E;
        font-variation-settings: 'FILL' 0;
    }
    #hyst-checkout-page .pay-option-card.checked .pay-check-icon {
        color: #950A1A;
        font-variation-settings: 'FILL' 1;
    }

    /* Desktop CTA */
    #hyst-checkout-page .co-place-btn {
        width: 100%;
        background: #950A1A;
        color: #FFFFFF;
        border: none;
        border-radius: 9999px;
        padding: 14px 20px;
        font-family: 'Work Sans', sans-serif;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.15s, transform 0.1s;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        text-decoration: none;
    }
    #hyst-checkout-page .co-place-btn:hover { background: #B8292F; }
    #hyst-checkout-page .co-place-btn:active { transform: scale(0.99); }

    /* Mobile Sticky Bottom Bar */
    .mobile-footer {
        display: none;
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        background: #FDF9F4;
        border-top: 1px solid #E2BEBC;
        padding: 12px 16px calc(12px + env(safe-area-inset-bottom));
        z-index: 9990;
        box-shadow: 0 -6px 24px rgba(28, 28, 25, 0.08);
    }
    .mobile-footer-inner {
        max-width: 448px;
        margin: 0 auto;
    }
    .mobile-footer-btn {
        width: 100%;
        background: #950A1A;
        color: #FFFFFF;
        border: none;
        border-radius: 9999px;
        padding: 14px 20px;
        font-family: 'Work Sans', sans-serif;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        transition: transform 0.1s ease-out, background 0.15s;
    }
    .mobile-footer-btn:active { transform: scale(0.97); }
    .mobile-footer-amount {
        font-family: 'Chivo Mono', monospace;
        font-size: 14px;
        font-weight: 600;
        color: #FFFFFF;
        font-variant-numeric: tabular-nums;
    }

    @media (max-width: 1023px) {
        .mobile-footer { display: block; }
        #hyst-checkout-page { padding-bottom: 120px; }
    }
    @media (min-width: 1024px) {
        .mobile-footer { display: none !important; }
    }

    @media (max-width: 480px) {
        #hyst-checkout-page .co-card { padding: 16px; border-radius: 18px; }
        #hyst-checkout-page .ot-label { padding: 10px 8px; min-height: 60px; gap: 8px; }
        #hyst-checkout-page .ot-icon { width: 32px; height: 32px; font-size: 16px; }
        #hyst-checkout-page .ot-title { font-size: 12.5px; }
        #hyst-checkout-page .ot-sub { font-size: 10px; }
        #hyst-checkout-page .ot-label .selected-badge { font-size: 8.5px; top: 4px; right: 4px; padding: 1px 5px; }
    }

    /* ── FOOD QUALITY DISCLAIMER MODAL ── */
    .fq-modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(28, 28, 25, 0.65);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        z-index: 99999;
        align-items: center;
        justify-content: center;
        padding: 16px;
        animation: fqFadeIn 0.2s ease-out;
    }
    .fq-modal-overlay.open { display: flex; }
    @keyframes fqFadeIn { from { opacity: 0; } to { opacity: 1; } }

    .fq-modal-card {
        background: #FFFFFF;
        width: 100%;
        max-width: 500px;
        border-radius: 24px;
        border: 1px solid #E2BEBC;
        padding: 26px 24px 22px;
        position: relative;
        box-shadow: 0 25px 50px -12px rgba(28, 28, 25, 0.25);
        max-height: 90vh;
        overflow-y: auto;
    }
    .fq-modal-close {
        position: absolute;
        top: 18px;
        right: 18px;
        width: 34px;
        height: 34px;
        border: 1px solid #E2BEBC;
        border-radius: 9999px;
        background: #F7F3EE;
        color: #5A403F;
        font-size: 16px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .fq-modal-close:hover { background: #F1EDE8; color: #1C1C19; }
    .fq-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #D3F4E0;
        color: #0B3D22;
        font-size: 12px;
        font-weight: 600;
        padding: 4px 12px;
        border-radius: 9999px;
        margin-bottom: 12px;
    }
    .fq-title {
        font-family: 'Outfit', sans-serif;
        font-size: 20px;
        font-weight: 700;
        color: #1C1C19;
        margin-bottom: 6px;
    }
    .fq-subtitle {
        font-size: 13.5px;
        color: #5A403F;
        margin-bottom: 18px;
        line-height: 1.45;
    }
    .fq-checkbox-card {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 14px 16px;
        background: #F7F3EE;
        border: 1.5px solid #E2BEBC;
        border-radius: 14px;
        cursor: pointer;
        transition: border-color 0.15s, background 0.15s;
        margin-bottom: 20px;
        user-select: none;
    }
    .fq-checkbox-card:hover { border-color: #950A1A; }
    .fq-checkbox-card input[type="checkbox"] {
        width: 19px;
        height: 19px;
        accent-color: #950A1A;
        cursor: pointer;
        margin-top: 2px;
        flex-shrink: 0;
    }
    .fq-checkbox-card label {
        font-size: 13.5px;
        font-weight: 500;
        color: #1C1C19;
        cursor: pointer;
        line-height: 1.45;
    }
    .fq-actions { display: flex; gap: 10px; align-items: center; }
    .fq-btn-cancel {
        flex: 1;
        height: 46px;
        border: 1px solid #E2BEBC;
        border-radius: 9999px;
        background: #FFFFFF;
        color: #5A403F;
        font-size: 13.5px;
        font-weight: 600;
        cursor: pointer;
    }
    .fq-btn-cancel:hover { background: #F7F3EE; }
    .fq-btn-continue {
        flex: 1.5;
        height: 46px;
        border: none;
        border-radius: 9999px;
        background: #E6E2DD;
        color: #8E706E;
        font-size: 13.5px;
        font-weight: 600;
        cursor: not-allowed;
        transition: all 0.15s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }
    .fq-btn-continue.active {
        background: #950A1A;
        color: #FFFFFF;
        cursor: pointer;
    }
    .fq-btn-continue.active:hover { background: #B8292F; }
    @media (max-width: 580px) {
        .fq-actions { flex-direction: column-reverse; }
        .fq-btn-cancel, .fq-btn-continue { width: 100%; }
    }
</style>

@php
    $totalItemQty = collect($cart)->sum('quantity');
    $restaurantCity = $restaurant->city ? ' • ' . $restaurant->city : '';
    $etaLabel = !empty($restaurant->delivery_time) ? $restaurant->delivery_time : '20–30 min';
@endphp

<div id="hyst-checkout-page">

    <!-- FOCUSED CHECKOUT SUB-BAR (BELOW SITE HEADER) -->
    <div class="border-b border-light-outline-variant bg-light-surface">
        <!-- Desktop Sub-Bar -->
        <div class="hidden lg:flex max-w-6xl mx-auto px-5 py-3 items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ url('/restaurant/' . $restaurant->slug) }}"
                   class="inline-flex items-center gap-1.5 rounded-full bg-light-surface-container-low border border-light-outline-variant px-3 py-1.5 text-light-on-surface hover:bg-light-surface-container transition-colors no-underline">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
                    <span class="font-label text-[12px] font-semibold">Back to {{ $restaurant->name }}</span>
                </a>
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-light-primary text-light-on-primary font-display text-[16px] font-bold">H</span>
                    <h1 class="font-title text-[18px] font-semibold text-light-on-surface m-0">HYST Checkout</h1>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-[16px] text-success" aria-hidden="true">lock</span>
                <span class="font-label text-[12px] font-semibold text-light-on-surface-variant">Worldpay PCI-DSS Encrypted</span>
            </div>
        </div>

        <!-- Mobile Sub-Bar -->
        <div class="flex lg:hidden max-w-md mx-auto px-4 py-3 items-center justify-between gap-2">
            <div class="flex items-center gap-2.5 min-w-0">
                <a href="{{ url('/restaurant/' . $restaurant->slug) }}"
                   aria-label="Back to {{ $restaurant->name }} menu"
                   class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-light-surface-container-low border border-light-outline-variant text-light-on-surface shrink-0 no-underline">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                </a>
                <div class="flex flex-col min-w-0">
                    <h1 class="font-title text-[17px] font-semibold text-light-on-surface leading-tight m-0">Checkout</h1>
                    <span class="font-body text-[12px] text-light-on-surface-variant truncate">{{ $restaurant->name }}{{ $restaurantCity }}</span>
                </div>
            </div>

            <span class="font-label text-[11px] font-semibold rounded-full bg-success-container text-on-success-container px-3 py-1 shrink-0">
                0% Platform Fee
            </span>
        </div>
    </div>

    <form method="POST" action="/place-order" id="checkoutForm">
        @csrf
        <input type="hidden" name="restaurant_id" value="{{ $restaurant->id }}">

        <div class="max-w-md lg:max-w-6xl w-full mx-auto px-4 lg:px-5 py-4 lg:py-6 grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

            <!-- ══════════ LEFT 7 COLUMNS: DELIVERY, ITEMS, NOTES & PAYMENT ══════════ -->
            <div class="lg:col-span-7 flex flex-col gap-4">

                <!-- ERRORS -->
                @if ($errors->any())
                <div class="rounded-xl bg-light-error-container border border-light-error/30 text-light-on-error-container px-4 py-3.5 text-[13.5px]">
                    <strong class="font-semibold">Please check the required fields:</strong>
                    <ul class="mt-1.5 ml-4 list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <!-- RESTAURANT INFO & DELIVERY ZONE STRIP -->
                <section aria-label="Restaurant information" class="rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-4 lg:p-5 flex flex-col gap-3">
                    <div class="flex items-start justify-between gap-3 flex-wrap">
                        <div class="flex items-start gap-3 min-w-0">
                            <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-light-primary text-light-on-primary shrink-0">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">storefront</span>
                            </span>
                            <div class="min-w-0">
                                <div class="font-headline text-[16px] font-bold text-light-on-surface leading-snug">{{ $restaurant->name }}</div>
                                <div class="font-body text-[12px] text-light-on-surface-variant mt-0.5 leading-snug">
                                    {{ $restaurant->address ?? 'Main Address' }}@if($restaurant->city), {{ $restaurant->city }}@endif @if($restaurant->postcode), {{ $restaurant->postcode }}@endif, United Kingdom
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="inline-flex items-center gap-1 rounded-full bg-light-surface-container-low border border-light-outline-variant px-2.5 py-1 font-label text-[11px] font-semibold text-light-primary">
                                <span class="material-symbols-outlined text-[14px]" aria-hidden="true">location_on</span>
                                Max 10 Miles Radius
                            </span>
                            @if($restaurant->self_delivery && $restaurant->deliveryCharges()->exists())
                                @php
                                    $maxSelfDeliveryMiles = $restaurant->deliveryCharges()->max('to_distance');
                                    $minSelfDeliveryMiles = $restaurant->deliveryCharges()->min('from_distance');
                                @endphp
                                @if($maxSelfDeliveryMiles)
                                <span class="inline-flex items-center gap-1 rounded-full bg-success-container text-on-success-container px-2.5 py-1 font-label text-[11px] font-semibold">
                                    <span class="material-symbols-outlined text-[14px]" aria-hidden="true">directions_bike</span>
                                    Self Delivery: Up to {{ number_format($maxSelfDeliveryMiles, 2) }} mi
                                </span>
                                @endif
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <div class="rounded bg-light-surface-container-low px-3 py-2.5 flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[18px] text-light-primary shrink-0" aria-hidden="true">directions_bike</span>
                            <div class="min-w-0">
                                <div class="font-title text-[13px] font-semibold text-light-on-surface truncate">
                                    {{ $restaurant->self_delivery ? 'Direct Delivery' : 'Uber Direct' }} • {{ $etaLabel }}
                                </div>
                                <div class="font-body text-[11.5px] text-light-on-surface-variant truncate">
                                    {{ $restaurant->self_delivery ? 'Delivered by restaurant team' : 'Live GPS courier tracking' }}
                                </div>
                            </div>
                        </div>

                        <div class="rounded bg-light-surface-container-low px-3 py-2.5 flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[18px] text-success shrink-0" aria-hidden="true">verified</span>
                            <div class="min-w-0">
                                <div class="font-title text-[13px] font-semibold text-light-on-surface truncate">10 Miles UK Zone</div>
                                <div class="font-body text-[11.5px] text-light-on-surface-variant truncate">
                                    @if($restaurant->self_delivery && isset($maxSelfDeliveryMiles) && $maxSelfDeliveryMiles)
                                        Self zone: {{ number_format($minSelfDeliveryMiles, 2) }}–{{ number_format($maxSelfDeliveryMiles, 2) }} mi
                                    @else
                                        Orders valid within 10 miles
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                

                <!-- ── STEP 2: ORDER ITEMS ── -->
                <section aria-label="Order items" class="rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-4 lg:p-5 flex flex-col gap-3">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <span class="step-num">1</span>
                            <h2 class="font-headline text-[18px] lg:text-[20px] font-bold text-light-on-surface m-0 truncate">
                                {{ $restaurant->name }} order ({{ $totalItemQty ?: count($cart) }})
                            </h2>
                        </div>
                        <div class="flex items-center gap-3 shrink-0">
                            <span class="hidden sm:inline font-label text-[12px] font-semibold text-success">True Menu Prices</span>
                            <a href="{{ url('/restaurant/' . $restaurant->slug) }}" class="font-label text-[12px] font-semibold text-light-primary no-underline hover:underline">
                                + Add more
                            </a>
                        </div>
                    </div>

                    <div class="flex flex-col">
                    @forelse($cart as $cartKey => $item)
                    @php
                        $offer = $item['offer'];
                        $itemPrice = ($item['base_price'] ?? 0) + ($item['hyst_charge_per_unit'] ?? 0) + ($item['addon_total'] ?? 0);
                        $subtotal = $item['subtotal'] ?? ($itemPrice * $item['quantity']);
                    @endphp

                    <div class="co-item" id="co-item-{{ $cartKey }}" data-key="{{ $cartKey }}">
                        <img src="{{ $item['image'] ? config('services.google_drive.image_url') . $item['image'] : asset('default.png') }}"
                             class="co-item-img"
                             alt="{{ $item['name'] }}"
                             loading="lazy">

                        <div class="co-item-body">
                            <div class="flex justify-between items-start gap-2">
                                <div class="min-w-0">
                                    <div class="co-item-name" title="{{ $item['name'] }}">{{ $item['name'] }}</div>
                                    @if(!empty($item['variant_name']))
                                        <div class="font-body text-[12px] text-light-on-surface-variant mt-0.5">
                                            {{ $item['variant_name'] }}
                                        </div>
                                    @endif
                                </div>
                                <a href="javascript:void(0)" class="co-remove-btn" data-action="remove" data-key="{{ $cartKey }}">Remove ✕</a>
                            </div>

                            @if(!empty($item['addons']))
                                @php
                                    $groupedAddons = collect($item['addons'])->groupBy('category_name');
                                @endphp
                                <div class="mt-1.5 flex flex-wrap gap-1">
                                    @foreach($groupedAddons as $category => $addons)
                                        @foreach($addons as $addon)
                                            <span class="inline-flex items-center gap-1 rounded-full bg-light-surface-container-low border border-light-outline-variant/60 px-2 py-0.5 text-[11px] text-light-on-surface-variant">
                                                <span>{{ $addon['addon_name'] }}</span>
                                                <span class="font-mono text-light-primary font-semibold">+£{{ number_format($addon['price'], 2) }}</span>
                                            </span>
                                        @endforeach
                                    @endforeach
                                </div>
                            @endif

                            <div class="flex justify-between items-center mt-2.5">
                                <div class="qty-controls">
                                    <a href="javascript:void(0)" class="qty-btn minus" data-action="decrease" data-key="{{ $cartKey }}" aria-label="Decrease quantity">−</a>
                                    <span class="qty-num" id="qty-{{ $cartKey }}" aria-label="Quantity">{{ $item['quantity'] }}</span>
                                    <a href="javascript:void(0)" class="qty-btn plus" data-action="increase" data-key="{{ $cartKey }}" aria-label="Increase quantity">+</a>
                                </div>

                                <div class="text-right">
                                    <span class="font-mono text-[14px] font-semibold text-light-on-surface tabular-nums" id="item-subtotal-{{ $cartKey }}">£{{ number_format($subtotal, 2) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    @empty
                    <div class="text-center py-8 px-4">
                        <span class="material-symbols-outlined text-[40px] text-light-outline mb-2" aria-hidden="true">shopping_bag</span>
                        <h3 class="font-title text-[17px] font-bold text-light-on-surface">Your Cart is Empty</h3>
                        <p class="font-body text-[13px] text-light-on-surface-variant mt-1">Add items to your cart to proceed with checkout.</p>
                    </div>
                    @endforelse
                    </div>
                </section>

                <!-- ── STEP 1 / ORDER TYPE & DELIVERY DETAILS ── -->
                <section aria-label="Delivery details" class="rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-4 lg:p-5 flex flex-col gap-3">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5">
                            <span class="step-num">2</span>
                            <h2 class="font-headline text-[18px] lg:text-[20px] font-bold text-light-on-surface m-0">Delivery &amp; Order type</h2>
                        </div>
                        <span class="font-label text-[12px] font-semibold text-light-primary hidden sm:inline">Choose option</span>
                    </div>

                    <div class="ot-grid">
                        @if($restaurant->dine_in)
                        <label class="ot-label" id="ot-dinein">
                            <input type="radio" name="order_type" value="dine_in">
                            <div class="ot-icon">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">restaurant</span>
                            </div>
                            <div class="ot-text-wrap">
                                <div class="ot-title">Dine In</div>
                                <div class="ot-sub">Eat at restaurant</div>
                            </div>
                            <span class="selected-badge">✓ Selected</span>
                        </label>
                        @endif

                        @if($restaurant->table_book)
                        <label class="ot-label" id="ot-tablebook">
                            <input type="radio" name="order_type" value="table_book">
                            <div class="ot-icon">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">table_restaurant</span>
                            </div>
                            <div class="ot-text-wrap">
                                <div class="ot-title">Table Booking</div>
                                <div class="ot-sub">Book a table</div>
                            </div>
                            <span class="selected-badge">✓ Selected</span>
                        </label>
                        @endif

                        @if($restaurant->takeaway)
                        <label class="ot-label" id="ot-takeaway">
                            <input type="radio" name="order_type" value="takeaway">
                            <div class="ot-icon">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">storefront</span>
                            </div>
                            <div class="ot-text-wrap">
                                <div class="ot-title">Takeaway</div>
                                <div class="ot-sub">Pick up order</div>
                            </div>
                            <span class="selected-badge">✓ Selected</span>
                        </label>
                        @endif

                        @php
                            $showDelivery = $restaurant->home_delivery &&
                                (
                                    !$restaurant->self_delivery ||
                                    $restaurant->deliveryCharges()->exists()
                                );
                        @endphp

                        @if($showDelivery)
                            <label class="ot-label checked" id="ot-delivery">
                                <input type="radio" name="order_type" value="delivery" checked>
                                <div class="ot-icon">
                                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">directions_bike</span>
                                </div>
                                <div class="ot-text-wrap">
                                    <div class="ot-title">Home Delivery</div>
                                    <div class="ot-sub">Delivered to door</div>
                                </div>
                                <span class="selected-badge">✓ Selected</span>
                            </label>
                        @endif
                    </div>

                    <!-- TABLE BOOKING FIELDS INCLUSION -->
                    <div id="tableBookingFields" style="display:none;" class="mt-3 p-4 rounded-xl bg-light-surface-container-low border border-light-outline-variant">
                        <div class="font-title text-[15px] font-semibold text-light-on-surface mb-3 flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px] text-light-primary" aria-hidden="true">event_seat</span>
                            <span>Table Reservation Details</span>
                        </div>
                        <div class="tb-grid grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-label text-[12px] font-semibold text-light-on-surface-variant mb-1.5">Booking Date *</label>
                                <input type="date" name="booking_date" id="booking_date" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}" class="co-input">
                            </div>
                            <div>
                                <label class="block font-label text-[12px] font-semibold text-light-on-surface-variant mb-1.5">Booking Time *</label>
                                <input type="time" name="booking_time" id="booking_time" value="19:00" class="co-input">
                            </div>
                            <div>
                                <label class="block font-label text-[12px] font-semibold text-light-on-surface-variant mb-1.5">Number of People *</label>
                                <input type="number" name="number_of_people" id="number_of_people" min="1" max="50" value="2" placeholder="e.g. 4" class="co-input">
                            </div>
                            <div>
                                <label class="block font-label text-[12px] font-semibold text-light-on-surface-variant mb-1.5">Occasion *</label>
                                <select name="occasion" id="occasion" class="co-input">
                                    <option value="Birthday">Birthday</option>
                                    <option value="Family Dinner" selected>Family Dinner</option>
                                    <option value="Anniversary">Anniversary</option>
                                    <option value="Business Meeting">Business Meeting</option>
                                    <option value="Date Night">Date Night</option>
                                    <option value="Celebration">Celebration / Party</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- DELIVERY ADDRESS & SCHEDULE INCLUSION -->
                    <div id="addressContainer">
                    @auth
                        @include('front.address.index')
                    @endauth
                    </div>
                </section>

                <!-- ── STEP 3: ORDER NOTES & DELIVERY HANDOVER ── -->
                <section aria-label="Order notes and courier instructions" class="rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-4 lg:p-5 flex flex-col gap-3">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <span class="step-num">3</span>
                            <h2 class="font-headline text-[18px] lg:text-[20px] font-bold text-light-on-surface m-0">
                                Order Notes <span class="font-body text-[12px] text-light-on-surface-variant font-normal">(Optional)</span>
                            </h2>
                        </div>
                        <small id="description-count" class="font-mono text-[11px] text-light-outline tabular-nums">0 / 500</small>
                    </div>

                    <div>
                        <label for="description" class="block font-label text-[12.5px] font-semibold text-light-on-surface-variant mb-1.5">
                            Special Instructions
                        </label>
                        <textarea id="description"
                                  name="description"
                                  rows="3"
                                  maxlength="500"
                                  placeholder="Example: No onions, extra spicy, ring the doorbell once, leave at reception..."
                                  class="co-textarea">{{ old('description') }}</textarea>
                        <small class="block font-body text-[11.5px] text-light-on-surface-variant mt-1">
                            Add any kitchen or courier instructions for this order.
                        </small>
                    </div>

                    @if(!$restaurant->self_delivery)
                    <!-- Delivery Options (Uber Direct) -->
                    <div id="uberDeliveryOptions" style="display:none;" class="mt-2 pt-3 border-t border-light-outline-variant/60">
                        <div class="font-title text-[14px] font-semibold text-light-on-surface mb-2.5 flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[17px] text-light-primary" aria-hidden="true">local_shipping</span>
                            <span>Uber Direct Handover Options</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
                            <div>
                                <label for="deliverable_action" class="block font-label text-[12px] font-semibold text-light-on-surface-variant mb-1">
                                    Dropoff Handover
                                </label>
                                <select id="deliverable_action" name="deliverable_action" class="co-input cursor-pointer">
                                    <option value="deliverable_action_meet_at_door" selected>Meet at door</option>
                                    <option value="deliverable_action_leave_at_door">Leave at door</option>
                                </select>
                            </div>

                            <div>
                                <label for="undeliverable_action" class="block font-label text-[12px] font-semibold text-light-on-surface-variant mb-1">
                                    If Not Answered
                                </label>
                                <select id="undeliverable_action" name="undeliverable_action" class="co-input cursor-pointer">
                                    <option value="leave_at_door" selected>Leave at door</option>
                                    <option value="return">Return to restaurant</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="dropoff_notes" class="block font-label text-[12px] font-semibold text-light-on-surface-variant mb-1">
                                Courier Dropoff Instructions
                            </label>
                            <input type="text" id="dropoff_notes" name="dropoff_notes" placeholder="e.g. Ring bell, gate code 1234, 2nd floor black door" maxlength="255" class="co-input">
                        </div>
                    </div>
                    @endif
                </section>

                <!-- Hidden Payment Method (Always Online Worldpay) -->
                <input type="hidden" name="payment_method" value="online">
                <input type="hidden" name="amount" value="{{ $finalTotal }}">
                <input type="hidden" name="service_charge" value="{{ $serviceCharge }}">
                <input type="hidden" name="hyst_charge" value="{{ $hystCharge }}">

                <!-- ── STEP 4: PAYMENT METHOD (WORLDPAY) ── -->
                <section aria-label="Payment method" class="rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-4 lg:p-5 flex flex-col gap-3">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="font-headline text-[18px] lg:text-[20px] font-bold text-light-on-surface m-0">Payment method</h2>
                        <span class="font-label text-[12px] font-semibold text-light-on-surface-variant inline-flex items-center gap-1">
                            <span class="material-symbols-outlined text-[15px] text-success" aria-hidden="true">verified_user</span>
                            PCI-DSS Secured
                        </span>
                    </div>

                    @if(auth()->check() && auth()->user()->worldpay_unique_reference)
                        <div class="pay-option-grid grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <label class="pay-option-card checked" id="payOptionSaved">
                                <input type="radio" name="use_saved_card" value="1" checked class="sr-only">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="material-symbols-outlined text-[20px] text-light-primary shrink-0" aria-hidden="true">credit_card</span>
                                    <div class="flex flex-col min-w-0">
                                        <span class="font-label text-[13.5px] font-semibold text-light-on-surface truncate">Pay with Saved Card</span>
                                        <span class="font-body text-[11px] text-light-on-surface-variant truncate">Worldpay vaulted card</span>
                                    </div>
                                </div>
                                <span class="material-symbols-outlined pay-check-icon text-[20px] shrink-0" aria-hidden="true">check_circle</span>
                            </label>

                            <label class="pay-option-card" id="payOptionNew">
                                <input type="radio" name="use_saved_card" value="0" class="sr-only">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="material-symbols-outlined text-[20px] text-light-on-surface shrink-0" aria-hidden="true">add_card</span>
                                    <div class="flex flex-col min-w-0">
                                        <span class="font-label text-[13.5px] font-semibold text-light-on-surface truncate">Pay with New Card</span>
                                        <span class="font-body text-[11px] text-light-on-surface-variant truncate">Enter debit or credit card</span>
                                    </div>
                                </div>
                                <span class="material-symbols-outlined pay-check-icon text-[20px] shrink-0" aria-hidden="true">radio_button_unchecked</span>
                            </label>
                        </div>
                    @else
                        <input type="hidden" name="use_saved_card" value="0">
                        <div class="rounded bg-light-surface-container-low border border-light-primary p-3.5 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="material-symbols-outlined text-[20px] text-light-primary shrink-0" aria-hidden="true">credit_card</span>
                                <div class="flex flex-col min-w-0">
                                    <span class="font-label text-[13.5px] font-semibold text-light-on-surface">Pay with Worldpay (Card / Online)</span>
                                    <span class="font-body text-[11.5px] text-light-on-surface-variant">Secure encrypted card checkout on next step</span>
                                </div>
                            </div>
                            <span class="material-symbols-outlined text-[20px] text-light-primary shrink-0" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">check_circle</span>
                        </div>
                    @endif
                </section>

            </div>
            <!-- ══════════ END LEFT ══════════ -->


            <!-- ══════════ RIGHT 5 COLUMNS: FEE COMPARISON, PROMOS & ORDER SUMMARY ══════════ -->
            <aside class="lg:col-span-5 lg:sticky lg:top-6 flex flex-col gap-4">
                <div class="co-summary flex flex-col gap-4">

                    <!-- FEE COMPARISON CARD -->
                    <div class="flex flex-col gap-3 pb-3 border-b border-light-outline-variant">
                        <div class="flex items-center justify-between gap-2">
                            <div>
                                <span class="font-label text-[11px] font-semibold text-success uppercase tracking-wide block">0% Commission Breakdown</span>
                                <h2 class="font-headline text-[19px] font-bold text-light-on-surface m-0">Fee comparison</h2>
                            </div>
                            <span id="feeCompareSaveBadge" class="font-mono text-[12px] font-semibold rounded-full bg-success-container text-on-success-container px-3 py-1 tabular-nums shrink-0">
                                Save £0.00
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-2.5">
                            <!-- HYST Direct -->
                            <div class="rounded-lg bg-success-container p-3 flex flex-col gap-1.5">
                                <span class="font-label text-[12px] font-semibold text-on-success-container">HYST Direct</span>
                                <div class="flex items-center justify-between">
                                    <span class="font-body text-[11.5px] text-on-success-container">Menu</span>
                                    <span id="compareHystMenu" class="font-mono text-[12.5px] font-semibold text-on-success-container tabular-nums">£{{ number_format($originalTotal, 2) }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="font-body text-[11.5px] text-on-success-container">Delivery</span>
                                    <span id="compareHystDelivery" class="font-mono text-[12.5px] font-semibold text-on-success-container tabular-nums">£0.00</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="font-body text-[11.5px] text-on-success-container">Op. fee</span>
                                    <span id="compareHystFee" class="font-mono text-[12.5px] font-semibold text-on-success-container tabular-nums">£0.00</span>
                                </div>
                                <div class="flex items-center justify-between pt-1.5 border-t border-on-success-container/20">
                                    <span class="font-label text-[13px] font-semibold text-on-success-container">Total</span>
                                    <span id="compareHystTotal" class="font-title text-[16px] font-bold text-on-success-container tabular-nums">£{{ number_format($finalTotal, 2) }}</span>
                                </div>
                            </div>

                            <!-- Major Apps Comparison -->
                            <div class="rounded-lg bg-light-surface-container p-3 flex flex-col gap-1.5">
                                <span class="font-label text-[12px] font-semibold text-light-on-surface-variant">Major Apps</span>
                                <div class="flex items-center justify-between">
                                    <span class="font-body text-[11.5px] text-light-on-surface-variant">+21% est.</span>
                                    <span id="compareAppMenu" class="font-mono text-[12.5px] font-semibold text-light-on-surface-variant tabular-nums">£{{ number_format($originalTotal * 1.21, 2) }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="font-body text-[11.5px] text-light-on-surface-variant">Delivery</span>
                                    <span id="compareAppDelivery" class="font-mono text-[12.5px] font-semibold text-light-on-surface-variant tabular-nums">£2.49</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="font-body text-[11.5px] text-light-on-surface-variant">Service</span>
                                    <span id="compareAppService" class="font-mono text-[12.5px] font-semibold text-light-on-surface-variant tabular-nums">£1.95</span>
                                </div>
                                <div class="flex items-center justify-between pt-1.5 border-t border-light-outline-variant">
                                    <span class="font-label text-[13px] font-semibold text-light-on-surface-variant">Total</span>
                                    <span id="compareAppTotal" class="font-title text-[16px] font-bold text-light-on-surface-variant line-through tabular-nums">£{{ number_format(($originalTotal * 1.21) + 2.49 + 1.95, 2) }}</span>
                                </div>
                            </div>
                        </div>

                        <p id="compareSubtotalNote" class="font-body text-[12px] text-light-on-surface-variant m-0 text-center">
                            100% of your £{{ number_format($originalTotal, 2) }} food subtotal goes straight to {{ $restaurant->name }}.
                        </p>
                    </div>

                    <!-- ── LOYALTY REWARDS BANNER ── -->
                    @if(isset($activeLoyaltyReward) && $activeLoyaltyReward)
                        @php
                            $rewardValueText = $activeLoyaltyReward->reward_type === 'percentage'
                                ? number_format($activeLoyaltyReward->reward_value, 0) . '% OFF'
                                : '£' . number_format($activeLoyaltyReward->reward_value, 2) . ' OFF';
                            $loyaltyApplied = (isset($loyaltyDiscount) && $loyaltyDiscount > 0);
                        @endphp
                        <div style="background: {{ $loyaltyApplied ? '#D3F4E0' : '#FEF3C7' }}; border:1px solid {{ $loyaltyApplied ? '#1F7A4C' : '#F59E0B' }}; border-radius:14px; padding:12px 14px;">
                            <div style="font-size:13px; font-weight:700; color: {{ $loyaltyApplied ? '#0B3D22' : '#92400E' }}; display:flex; align-items:center; justify-content:space-between; gap:6px;">
                                <span>🎁 Active Loyalty Reward Available</span>
                                <span style="background: {{ $loyaltyApplied ? '#1F7A4C' : '#D99B26' }}; color:#fff; padding:2px 8px; border-radius:999px; font-size:11px; font-weight:700;">-{{ $rewardValueText }}</span>
                            </div>
                            <p style="font-size:12px; color: {{ $loyaltyApplied ? '#0B3D22' : '#92400E' }}; margin:6px 0 0 0; line-height:1.4;">
                                @if($loyaltyApplied)
                                    You earned a {{ $rewardValueText }} reward from a previous qualifying order at {{ $restaurant->name }}. It has been automatically applied to this order!
                                @else
                                    You have a {{ $rewardValueText }} reward available! Since your subtotal is already covered by another offer discount, it remains saved for your next order.
                                @endif
                            </p>
                            @if($loyaltyApplied)
                                <input type="hidden" name="loyalty_reward_id" value="{{ $activeLoyaltyReward->id }}">
                            @endif
                        </div>
                    @elseif(isset($loyaltyRule) && $loyaltyRule && $loyaltyRule->is_active)
                        @php
                            $ruleRewardText = $loyaltyRule->reward_type === 'percentage'
                                ? number_format($loyaltyRule->reward_value, 0) . '% reward'
                                : '£' . number_format($loyaltyRule->reward_value, 2) . ' reward';
                            $isQualifiedForReward = ($originalTotal >= $loyaltyRule->minimum_order_amount);
                        @endphp
                        <div id="loyaltyRuleBox"
                             data-min="{{ $loyaltyRule->minimum_order_amount }}"
                             data-reward="{{ $ruleRewardText }}"
                             style="background: {{ $isQualifiedForReward ? '#D3F4E0' : '#F7F3EE' }}; border: 1px solid {{ $isQualifiedForReward ? '#1F7A4C' : '#E2BEBC' }}; border-radius:14px; padding:12px 14px;">
                            <div id="loyaltyRuleTitle" style="font-size:12.5px; font-weight:700; color: {{ $isQualifiedForReward ? '#0B3D22' : '#1C1C19' }}; display:flex; align-items:center; gap:6px;">
                                <span>{{ $isQualifiedForReward ? '🎉 Congratulations! You qualified for Loyalty Rewards.' : '⭐ Loyalty Rewards Opportunity' }}</span>
                            </div>
                            <p id="loyaltyRuleDesc" style="font-size:12px; color: {{ $isQualifiedForReward ? '#0B3D22' : '#5A403F' }}; margin:4px 0 0 0; line-height:1.4;">
                                @if($isQualifiedForReward)
                                    Complete this order to earn a <strong>{{ $ruleRewardText }}</strong> for your next order!
                                @else
                                    Spend <strong>£{{ number_format($loyaltyRule->minimum_order_amount, 2) }}</strong> or more on this order to earn a <strong>{{ $ruleRewardText }}</strong> for your next order!
                                @endif
                            </p>
                        </div>
                    @endif

                    <!-- ── PROMOTIONS & REFERRALS ── -->
                    <div class="rounded-lg bg-light-surface-container-low border border-light-outline-variant p-3.5 flex flex-col gap-2.5">
                        <div class="font-title text-[13.5px] font-semibold text-light-on-surface flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[16px] text-light-primary" aria-hidden="true">sell</span>
                            <span>Referral Code, Coupon or Gift Card</span>
                        </div>

                        <!-- Referral Code Input -->
                        <div class="p-2.5 rounded bg-light-surface-container-lowest border border-dashed border-light-outline-variant">
                            <label for="referral_code_input" class="block font-label text-[10.5px] font-semibold text-light-primary uppercase mb-1">
                                Referral Code from a Friend
                            </label>
                            <div class="flex gap-2">
                                <input type="text" id="referral_code_input" class="co-input uppercase text-[12.5px]" placeholder="Enter Referral Code (e.g. ALEX-9821)">
                                <button type="button" id="applyReferralCode" class="co-promo-btn">Apply</button>
                            </div>
                            <div id="referralMessage" class="mt-1 text-[11.5px] font-semibold"></div>
                        </div>

                        <!-- Coupon Input -->
                        <div>
                            <div class="flex gap-2">
                                <input type="text" id="coupon_code" class="co-input uppercase text-[12.5px]" placeholder="Coupon Code">
                                <button type="button" id="applyCoupon" class="co-promo-btn">Apply</button>
                            </div>
                            <div id="couponMessage" class="mt-1 text-[11.5px] font-semibold"></div>
                        </div>

                        <!-- Gift Card Input -->
                        <div>
                            <div class="flex gap-2">
                                <input type="text" id="gift_card_code" class="co-input uppercase text-[12.5px]" placeholder="Gift Card Code">
                                <button type="button" id="applyGiftCard" class="co-promo-btn" style="background:#31302D;">Apply</button>
                            </div>
                            <div id="giftCardMessage" class="mt-1 text-[11.5px] font-semibold"></div>
                        </div>
                    </div>

                    <!-- ── ITEMIZED SUMMARY & CHARGES ── -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="font-title text-[14px] font-semibold text-light-on-surface">Order Summary</span>
                            <span class="font-label text-[12px] font-semibold text-light-primary">{{ count($cart) }} {{ Str::plural('item', count($cart)) }}</span>
                        </div>

                        @foreach($cart as $cartKey => $item)
                        @php
                            $itemPrice = ($item['base_price'] ?? 0) + ($item['hyst_charge_per_unit'] ?? 0) + ($item['addon_total'] ?? 0);
                            $subtotal = $item['subtotal'] ?? ($itemPrice * $item['quantity']);
                        @endphp
                        <div class="summary-row" id="summary-item-{{ $cartKey }}">
                            <span class="sr-label truncate pr-2 flex-1">
                                {{ $item['name'] }} <span id="summary-qty-{{ $cartKey }}" class="text-light-outline">×{{ $item['quantity'] }}</span>
                            </span>
                            <span class="sr-value" id="summary-subtotal-{{ $cartKey }}">£{{ number_format($subtotal, 2) }}</span>
                        </div>
                        @endforeach

                        <hr class="summary-divider">

                        <div class="summary-row">
                            <span class="sr-label">Cart Subtotal</span>
                            <span class="sr-value" id="cartSubtotalText">£{{ number_format($originalTotal, 2) }}</span>
                        </div>

                        @if(isset($discount) && $discount > 0)
                            <div class="summary-row">
                                <span class="sr-label text-light-primary">
                                    Offer Discount
                                    @if(isset($orderOffer) && $orderOffer)
                                        ({{ $orderOffer->title }})
                                    @endif
                                </span>
                                <span class="sr-value green">-£{{ number_format($discount, 2) }}</span>
                            </div>
                        @endif

                        @if(isset($loyaltyDiscount) && $loyaltyDiscount > 0)
                            <div class="summary-row">
                                <span class="sr-label text-success font-semibold">Loyalty Reward Discount</span>
                                <span class="sr-value green">-£{{ number_format($loyaltyDiscount, 2) }}</span>
                            </div>
                        @endif

                        <div class="summary-row" id="referralRow" style="display:none;">
                            <span class="sr-label text-light-primary font-semibold">Referral Discount</span>
                            <span class="sr-value green" id="referralDiscountText">-£0.00</span>
                        </div>

                        <div class="summary-row" id="couponRow" style="display:none;">
                            <span class="sr-label text-success font-semibold">Coupon Discount</span>
                            <span class="sr-value green" id="couponDiscountText">-£0.00</span>
                        </div>

                        <div class="summary-row" id="giftCardRow" style="display:none;">
                            <span class="sr-label text-success font-semibold">Gift Card</span>
                            <span class="sr-value green" id="giftCardDiscountText">-£0.00</span>
                        </div>

                        <div class="summary-row" id="deliveryChargeRow">
                            <span class="sr-label">Delivery Charge</span>
                            <span class="sr-value" id="deliveryChargeText">£0.00</span>
                        </div>

                        <div class="summary-row" id="handlingChargeRow" style="display:none;">
                            <span class="sr-label">Handling Charge</span>
                            <span class="sr-value" id="handlingChargeText">£0.00</span>
                        </div>

                        <div class="summary-row">
                            <span class="sr-label">Operation Charge</span>
                            <span class="sr-value" id="hystChargeText">£0.00</span>
                        </div>

                        <!-- Hidden Price State Inputs -->
                        <input type="hidden" id="raw_cart_subtotal" value="{{ $originalTotal }}">
                        <input type="hidden" id="offer_discount" value="{{ $discount }}">
                        <input type="hidden" id="loyalty_discount" value="{{ $loyaltyDiscount ?? 0 }}">
                        <input type="hidden" id="referralCodeHidden" name="referral_code">
                        <input type="hidden" id="referralDiscountHidden" name="referral_discount" value="0">
                        <input type="hidden" id="delivery_charge" name="delivery_charge" value="0">
                        <input type="hidden" id="hyst_charge" name="hyst_charge" value="0">
                        <input type="hidden" id="product_charge" name="product_charge" value="{{ $productChargeTotal ?? 0 }}">
                        <input type="hidden" id="uber_quote_id" name="uber_quote_id" value="">
                        <input type="hidden" id="cartSubtotal" value="{{ max($originalTotal - $discount - ($loyaltyDiscount ?? 0), 0) }}">
                        <input type="hidden" id="couponIdHidden" name="coupon_id">
                        <input type="hidden" id="couponCodeHidden" name="coupon_code">
                        <input type="hidden" id="couponDiscountHidden" name="coupon_discount" value="0">
                        <input type="hidden" id="giftCardIdHidden" name="gift_card_id">
                        <input type="hidden" id="giftCardCodeHidden" name="gift_card_code">
                        <input type="hidden" id="giftCardAmountHidden" name="gift_card_amount" value="0">
                        <input type="hidden" name="is_scheduled" id="is_scheduled" value="0">
                        <input type="hidden" name="scheduled_for" id="scheduled_for">

                        <hr class="summary-divider">

                        <div class="flex items-center justify-between rounded-lg bg-light-surface-container-low border border-light-outline-variant px-3.5 py-2.5 my-2">
                            <span class="font-title text-[14px] font-bold text-light-on-surface">Total to Pay</span>
                            <span id="finalTotalText" class="font-mono text-[20px] font-bold text-light-primary tabular-nums">£{{ number_format($finalTotal, 2) }}</span>
                        </div>
                    </div>

                    @if(isset($orderOffer) && $orderOffer)
                    <div class="rounded-lg bg-success-container text-on-success-container px-3.5 py-2.5 text-[12.5px] font-semibold flex items-center gap-2">
                        <span id="totalSavingText">🎉 You're saving £{{ number_format($orderOfferDiscount ?? 0, 2) }} on this order!</span>
                    </div>
                    @endif

                    <div id="takeawayLimitAlert" style="display:none;" class="rounded-lg bg-light-error-container border border-light-error text-light-on-error-container px-3.5 py-2.5 text-[12.5px] font-semibold">
                        ⚠️ Takeaway orders cannot exceed £250. Please adjust your order amount or choose another order type.
                    </div>

                    <div id="deliveryAddressRequiredAlert" style="display:none;" class="rounded-lg bg-light-error-container border border-light-error text-light-on-error-container px-3.5 py-2.5 text-[12.5px] font-semibold items-center gap-2">
                        <span id="deliveryAddressRequiredText">⚠️ Please add a delivery address to place your order.</span>
                    </div>

                    <!-- Desktop Pill CTA -->
                    <button type="submit" id="placeOrderBtn" class="co-place-btn hidden lg:flex" form="checkoutForm">
                        <span class="font-label text-[14px] font-semibold">Pay with Worldpay</span>
                        <span id="placeOrderBtnTotal" class="font-mono text-[13px] font-semibold tabular-nums">£{{ number_format($finalTotal, 2) }}</span>
                    </button>

                    <div class="hidden lg:flex items-center justify-center gap-1.5 text-[11px] text-light-on-surface-variant font-medium">
                        <span class="material-symbols-outlined text-[14px] text-success" aria-hidden="true">lock</span>
                        <span>Worldpay 256-Bit PCI-DSS Encrypted Checkout</span>
                    </div>
                </div>
            </aside>
            <!-- ══════════ END RIGHT ══════════ -->

        </div>
    </form>
</div>

<!-- ══════════ MOBILE STICKY BOTTOM BAR ══════════ -->
<div class="mobile-footer lg:hidden" id="mobileFooter">
    <div id="mobileDeliveryAddressRequiredAlert" style="display:none; background:#FFDAD6; border-bottom:1px solid #BA1A1A; padding:6px 12px; margin-bottom:8px; border-radius:8px; font-size:12px; font-weight:700; color:#93000A; text-align:center;">
        ⚠️ Please add a delivery address to place your order.
    </div>
    <div class="mobile-footer-inner">
        <button type="submit" id="mobilePlaceOrderBtn" class="mobile-footer-btn" form="checkoutForm">
            <span class="font-label text-[14px] font-semibold">Pay with Worldpay</span>
            <span class="mobile-footer-amount" id="mobileFinalTotalText">£{{ number_format($finalTotal, 2) }}</span>
        </button>
    </div>
</div>

<!-- ══════════ FOOD QUALITY DISCLAIMER MODAL ══════════ -->
<div class="fq-modal-overlay" id="foodQualityModal">
    <div class="fq-modal-card">
        <button type="button" class="fq-modal-close" onclick="closeFoodQualityModal()" title="Close">✕</button>

        <div class="fq-badge">
            <span>🍲 Food &amp; Quality Notice</span>
        </div>

        <div class="fq-title">Important Order Disclaimer</div>
        <div class="fq-subtitle">Please acknowledge the following terms before placing your order.</div>

        <div class="fq-checkbox-card" onclick="document.getElementById('foodQualityCheckbox').click();">
            <input type="checkbox" id="foodQualityCheckbox" onclick="event.stopPropagation();">
            <label for="foodQualityCheckbox" onclick="event.stopPropagation();">
                I understand and agree that HYST is not responsible for food quality or restaurant preparation, and I wish to place this order.
            </label>
        </div>

        <div class="fq-actions">
            <button type="button" class="fq-btn-cancel" onclick="closeFoodQualityModal()">
                Back to Order
            </button>
            <button type="button" class="fq-btn-continue" id="disclaimerContinueBtn" disabled>
                <span>Continue &amp; Place Order →</span>
            </button>
        </div>
    </div>
</div>


<script>
    (function () {
        /* ── PLACE ORDER BUTTON VALIDATION ── */
        window.validateCheckoutPlaceOrderButton = function() {
            const orderTypeInput = document.querySelector('input[name="order_type"]:checked');
            const orderType = orderTypeInput ? orderTypeInput.value : 'delivery';
            const placeBtns = document.querySelectorAll('button[form="checkoutForm"].co-place-btn, button[form="checkoutForm"].mobile-footer-btn, #placeOrderBtn, #mobilePlaceOrderBtn');
            const addrAlert = document.getElementById('deliveryAddressRequiredAlert');
            const mobileAddrAlert = document.getElementById('mobileDeliveryAddressRequiredAlert');

            function setPlaceOrderState(enabled) {
                placeBtns.forEach(btn => {
                    btn.disabled = !enabled;
                    btn.style.opacity = enabled ? '1' : '0.45';
                    btn.style.pointerEvents = enabled ? 'auto' : 'none';
                    btn.style.cursor = enabled ? 'pointer' : 'not-allowed';
                });
            }

            // 1. Takeaway / Delivery £250 limit check
            const limitAlert = document.getElementById("takeawayLimitAlert");
            if (limitAlert && limitAlert.style.display !== 'none') {
                if (addrAlert) addrAlert.style.display = 'none';
                if (mobileAddrAlert) mobileAddrAlert.style.display = 'none';
                setPlaceOrderState(false);
                return false;
            }

            // 2. Dine In, Takeaway, or Table Booking: No delivery address validation required
            if (orderType === 'dine_in' || orderType === 'takeaway' || orderType === 'table_book') {
                if (addrAlert) addrAlert.style.display = 'none';
                if (mobileAddrAlert) mobileAddrAlert.style.display = 'none';
                setPlaceOrderState(true);
                return true;
            }

            // 3. Home Delivery: Validate delivery address presence and quote status
            const addressId = document.getElementById('address_id')?.value?.trim();
            const addressVal = document.getElementById('address')?.value?.trim();
            const hasAddress = Boolean(addressId || addressVal);

            const quoteStatus = document.getElementById('uberQuoteStatus');
            const hasErrorDisplay = quoteStatus && quoteStatus.style.display !== 'none' && quoteStatus.classList.contains('uber-quote-error');

            if (!hasAddress) {
                const hasSavedRows = document.querySelectorAll('.address-option-row').length > 0;
                const msg = hasSavedRows
                    ? '⚠️ Please select a delivery address to place your order.'
                    : '⚠️ Please add a delivery address to place your order.';

                if (addrAlert) {
                    addrAlert.innerHTML = `<span>${msg}</span>`;
                    addrAlert.style.display = 'flex';
                }
                if (mobileAddrAlert) {
                    mobileAddrAlert.textContent = msg;
                    mobileAddrAlert.style.display = 'block';
                }

                setPlaceOrderState(false);
                return false;
            }

            // Address exists, hide missing address alerts
            if (addrAlert) addrAlert.style.display = 'none';
            if (mobileAddrAlert) mobileAddrAlert.style.display = 'none';

            if (hasErrorDisplay) {
                setPlaceOrderState(false);
                return false;
            }

            setPlaceOrderState(true);
            return true;
        };

        const description = document.getElementById('description');
        const counter = document.getElementById('description-count');

        if (description) {
            const updateCounter = () => {
                counter.textContent = `${description.value.length} / 500`;
            };
            updateCounter();
            description.addEventListener('input', updateCounter);
        }

        /* ── PAYMENT CARD OPTION HIGHLIGHT ── */
        document.querySelectorAll('input[name="use_saved_card"]').forEach(function(radio) {
            radio.addEventListener('change', function () {
                document.querySelectorAll('.pay-option-card').forEach(function(card) {
                    card.classList.remove('checked');
                    var icon = card.querySelector('.pay-check-icon');
                    if (icon) icon.textContent = 'radio_button_unchecked';
                });
                var parentLabel = this.closest('.pay-option-card');
                if (parentLabel) {
                    parentLabel.classList.add('checked');
                    var icon = parentLabel.querySelector('.pay-check-icon');
                    if (icon) icon.textContent = 'check_circle';
                }
            });
        });

        /* ── ORDER TYPE RADIO HIGHLIGHT & SYNC ── */
        document.querySelectorAll('.ot-label').forEach(function(label) {
            label.addEventListener('click', function () {
                var radio = this.querySelector('input[type="radio"]');
                if (radio && !radio.checked) {
                    radio.checked = true;
                    radio.dispatchEvent(new Event('change', { bubbles: true }));
                }
            });
        });

        function updateScheduleUI(orderType) {
            const container = document.getElementById('deliveryScheduleContainer');
            if (!container) return;

            const cardTitle     = document.getElementById('scheduleCardTitle');
            const nowTitle      = document.getElementById('dtNowTitle');
            const nowSub        = document.getElementById('dtNowSub');
            const scheduleTitle = document.getElementById('dtScheduleTitle');
            const scheduleSub   = document.getElementById('dtScheduleSub');
            const dateLabel     = document.getElementById('scheduledDateLabel');
            const timeLabel     = document.getElementById('scheduledTimeLabel');

            if (orderType === 'delivery') {
                container.style.display = 'block';
                if (cardTitle)     cardTitle.textContent     = '🕒 Delivery Time';
                if (nowTitle)      nowTitle.textContent      = 'Deliver Now';
                if (nowSub)        nowSub.textContent        = 'Deliver immediately';
                if (scheduleTitle) scheduleTitle.textContent = 'Schedule Delivery';
                if (scheduleSub)   scheduleSub.textContent   = 'Choose date & time';
                if (dateLabel)     dateLabel.textContent     = 'Delivery Date';
                if (timeLabel)     timeLabel.textContent     = 'Delivery Time';
            } else if (orderType === 'takeaway') {
                container.style.display = 'block';
                if (cardTitle)     cardTitle.textContent     = '🕒 Takeaway Time';
                if (nowTitle)      nowTitle.textContent      = 'Takeaway Now';
                if (nowSub)        nowSub.textContent        = 'Pick up immediately';
                if (scheduleTitle) scheduleTitle.textContent = 'Schedule Takeaway';
                if (scheduleSub)   scheduleSub.textContent   = 'Choose date & time';
                if (dateLabel)     dateLabel.textContent     = 'Pick Up Date';
                if (timeLabel)     timeLabel.textContent     = 'Pick Up Time';
            } else {
                container.style.display = 'none';
            }
        }

        document.querySelectorAll('input[name="order_type"]').forEach(function(radio) {
            radio.addEventListener('change', function () {
                document.querySelectorAll('.ot-label').forEach(function(l) { l.classList.remove('checked'); });
                var label = this.closest('.ot-label');
                if (label) label.classList.add('checked');

                var df          = document.getElementById('deliveryFields');
                var deliveryRow = document.getElementById('deliveryChargeRow');
                var addr        = document.getElementById('address');
                var pin         = document.getElementById('postcode');

                var tbBox       = document.getElementById('tableBookingFields');
                var uberDevOpts = document.getElementById('uberDeliveryOptions');

                if (uberDevOpts) {
                    uberDevOpts.style.display = (this.value === 'delivery') ? 'block' : 'none';
                }

                if (this.value === 'table_book') {
                    if (tbBox) tbBox.style.display = 'block';
                    if (df) df.classList.add('co-hidden');
                    if (deliveryRow) deliveryRow.style.display = "none";
                    if (addr) addr.required = false;
                    if (pin) pin.required = false;

                    updateScheduleUI('table_book');

                    document.querySelectorAll('.address-option-row').forEach(row => {
                        row.classList.remove('selected');
                    });

                    if (document.getElementById('address_id')) document.getElementById('address_id').value = "";
                    if (document.getElementById('address')) document.getElementById('address').value = "";
                    if (document.getElementById('pincode')) document.getElementById('pincode').value = "";
                    if (document.getElementById('city')) document.getElementById('city').value = "";
                    if (document.getElementById('state')) document.getElementById('state').value = "";
                    if (document.getElementById('country')) document.getElementById('country').value = "";
                    if (document.getElementById('latitude')) document.getElementById('latitude').value = "";
                    if (document.getElementById('longitude')) document.getElementById('longitude').value = "";

                    if (document.getElementById("delivery_charge")) document.getElementById("delivery_charge").value = 0;
                    if (document.getElementById("deliveryChargeText")) document.getElementById("deliveryChargeText").innerHTML = "£0.00";
                    if (document.getElementById("uber_quote_id")) document.getElementById("uber_quote_id").value = "";

                    const quoteBox = document.getElementById("uberQuoteStatus");
                    if (quoteBox) {
                        quoteBox.style.display = "none";
                        quoteBox.innerHTML = "";
                    }
                } else {
                    if (tbBox) tbBox.style.display = 'none';
                }

                if (this.value === 'delivery') {
                    if (df) df.classList.remove('co-hidden');
                    if (deliveryRow) deliveryRow.style.display = "flex";

                    if (addr) addr.required = true;
                    if (pin)  pin.required  = true;

                    updateScheduleUI('delivery');

                    if (typeof window.fetchUberQuote === 'function') {
                        window.fetchUberQuote();
                    }

                } else if (this.value === 'takeaway') {

                    if (df) df.classList.add('co-hidden');
                    if (deliveryRow) deliveryRow.style.display = "none";
                    if (addr) addr.required = false;
                    if (pin) pin.required = false;

                    updateScheduleUI('takeaway');

                    document.querySelectorAll('.address-option-row').forEach(row => {
                        row.classList.remove('selected');
                    });

                    if (document.getElementById('address_id')) document.getElementById('address_id').value = "";
                    if (document.getElementById('address')) document.getElementById('address').value = "";
                    if (document.getElementById('pincode')) document.getElementById('pincode').value = "";
                    if (document.getElementById('city')) document.getElementById('city').value = "";
                    if (document.getElementById('state')) document.getElementById('state').value = "";
                    if (document.getElementById('country')) document.getElementById('country').value = "";
                    if (document.getElementById('latitude')) document.getElementById('latitude').value = "";
                    if (document.getElementById('longitude')) document.getElementById('longitude').value = "";
                    if (document.getElementById('building_type')) document.getElementById('building_type').value = "";
                    if (document.getElementById('landmark')) document.getElementById('landmark').value = "";
                    if (document.getElementById('label')) document.getElementById('label').value = "";

                    if (document.getElementById("delivery_charge")) document.getElementById("delivery_charge").value = 0;
                    if (document.getElementById("deliveryChargeText")) document.getElementById("deliveryChargeText").innerHTML = "£0.00";
                    if (document.getElementById("uber_quote_id")) document.getElementById("uber_quote_id").value = "";

                    const quoteBox = document.getElementById("uberQuoteStatus");
                    if (quoteBox) {
                        quoteBox.style.display = "none";
                        quoteBox.innerHTML = "";
                    }

                } else if (this.value !== 'table_book') {

                    if (df) df.classList.add('co-hidden');
                    if (deliveryRow) deliveryRow.style.display = "none";
                    if (addr) addr.required = false;
                    if (pin) pin.required = false;

                    updateScheduleUI('dine_in');

                    document.querySelectorAll('.address-option-row').forEach(row => {
                        row.classList.remove('selected');
                    });

                    if (document.getElementById('address_id')) document.getElementById('address_id').value = "";
                    if (document.getElementById('address')) document.getElementById('address').value = "";
                    if (document.getElementById('pincode')) document.getElementById('pincode').value = "";
                    if (document.getElementById('city')) document.getElementById('city').value = "";
                    if (document.getElementById('state')) document.getElementById('state').value = "";
                    if (document.getElementById('country')) document.getElementById('country').value = "";
                    if (document.getElementById('latitude')) document.getElementById('latitude').value = "";
                    if (document.getElementById('longitude')) document.getElementById('longitude').value = "";
                    if (document.getElementById('building_type')) document.getElementById('building_type').value = "";
                    if (document.getElementById('landmark')) document.getElementById('landmark').value = "";
                    if (document.getElementById('label')) document.getElementById('label').value = "";

                    if (document.getElementById("delivery_charge")) document.getElementById("delivery_charge").value = 0;
                    if (document.getElementById("deliveryChargeText")) document.getElementById("deliveryChargeText").innerHTML = "£0.00";
                    if (document.getElementById("uber_quote_id")) document.getElementById("uber_quote_id").value = "";

                    const quoteBox = document.getElementById("uberQuoteStatus");
                    if (quoteBox) {
                        quoteBox.style.display = "none";
                        quoteBox.innerHTML = "";
                    }
                }

                updateGrandTotal();

                const gcCodeVal = document.getElementById("gift_card_code")?.value?.trim() || document.getElementById("giftCardCodeHidden")?.value?.trim();
                if (gcCodeVal) {
                    const applyBtn = document.getElementById("applyGiftCard");
                    if (applyBtn) applyBtn.click();
                }
                window.validateCheckoutPlaceOrderButton();
            });
        });

        function updateDeliveryTimeUI() {
            document.querySelectorAll('input[name="delivery_time_type"]').forEach(r => {
                const label = r.closest('.dt-label');
                if (label) label.classList.toggle('checked', r.checked);
            });

            const scheduleRadio = document.querySelector('input[name="delivery_time_type"][value="schedule"]');
            const isSchedule = scheduleRadio ? scheduleRadio.checked : false;

            const scheduleFields = document.getElementById('scheduleFields');
            if (scheduleFields) {
                scheduleFields.classList.toggle('co-hidden', !isSchedule);
            }

            const dateElem = document.getElementById('scheduled_date');
            const timeElem = document.getElementById('scheduled_time');
            if (dateElem) dateElem.required = isSchedule;
            if (timeElem) timeElem.required = isSchedule;
        }

        document.querySelectorAll('input[name="delivery_time_type"]').forEach(radio => {
            radio.addEventListener('change', updateDeliveryTimeUI);
        });

        document.addEventListener('DOMContentLoaded', updateDeliveryTimeUI);

        document.addEventListener('DOMContentLoaded', function() {
            window.validateCheckoutPlaceOrderButton();
        });

        /* ── FORM SUBMISSION ROUTING (ALWAYS ONLINE) ── */
        document.getElementById('checkoutForm').addEventListener('submit', function (e) {
            const orderType = document.querySelector('input[name="order_type"]:checked');

            if (!orderType) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Order Type Required',
                    text: 'Please select how you would like your order.',
                    confirmButtonColor: '#950A1A'
                });
                return;
            }

            if (orderType.value === 'delivery') {
                const isValid = window.validateCheckoutPlaceOrderButton();
                if (!isValid) {
                    e.preventDefault();
                    const hasAddress = Boolean(document.getElementById('address_id')?.value?.trim() || document.getElementById('address')?.value?.trim());
                    const quoteStatus = document.getElementById('uberQuoteStatus');
                    const hasErrorDisplay = quoteStatus && quoteStatus.style.display !== 'none' && quoteStatus.classList.contains('uber-quote-error');

                    let swalTitle = 'Delivery Address Required';
                    let swalText = 'Please add or select a delivery address to place your order.';

                    if (hasAddress && hasErrorDisplay) {
                        swalTitle = 'Delivery Address Unavailable';
                        swalText = 'The selected delivery address is outside the delivery area or unavailable. Please choose a deliverable address or select Dine In / Takeaway.';
                    }

                    Swal.fire({
                        icon: 'warning',
                        title: swalTitle,
                        text: swalText,
                        confirmButtonColor: '#950A1A'
                    });
                    return;
                }
            }

            const typeElem = document.querySelector('input[name="delivery_time_type"]:checked');
            const type = typeElem ? typeElem.value : 'now';

            if (type === 'schedule') {
                document.getElementById('is_scheduled').value = 1;
                document.getElementById('scheduled_for').value =
                    document.getElementById('scheduled_date').value +
                    ' ' +
                    document.getElementById('scheduled_time').value +
                    ':00';
            } else {
                document.getElementById('is_scheduled').value = 0;
                document.getElementById('scheduled_for').value = '';
            }

            if (!window.disclaimerAccepted) {
                e.preventDefault();
                window.openFoodQualityModal();
                return;
            }

            e.preventDefault();
            this.action = "{{ route('payment.pay') }}";
            this.submit();
        });

        window.disclaimerAccepted = false;

        window.openFoodQualityModal = function() {
            const modal = document.getElementById('foodQualityModal');
            if (modal) {
                modal.classList.add('open');
                document.body.style.overflow = 'hidden';
            }
        };

        window.closeFoodQualityModal = function() {
            const modal = document.getElementById('foodQualityModal');
            if (modal) {
                modal.classList.remove('open');
                document.body.style.overflow = '';
            }
        };

        document.addEventListener('DOMContentLoaded', function() {
            const chk = document.getElementById('foodQualityCheckbox');
            const btn = document.getElementById('disclaimerContinueBtn');
            if (chk && btn) {
                chk.addEventListener('change', function() {
                    btn.disabled = !this.checked;
                    if (this.checked) {
                        btn.classList.add('active');
                    } else {
                        btn.classList.remove('active');
                    }
                });

                btn.addEventListener('click', function() {
                    if (chk.checked) {
                        window.disclaimerAccepted = true;
                        window.closeFoodQualityModal();
                        const form = document.getElementById('checkoutForm');
                        if (form) {
                            form.action = "{{ route('payment.pay') }}";
                            form.submit();
                        }
                    }
                });
            }
        });

        @if(count($cart) === 0)
        var mf = document.getElementById('mobileFooter');
        if (mf) mf.style.display = 'none';
        @endif
    })();
</script>

<script>
    function updateTotalSaving() {
        const offer = parseFloat(document.getElementById('offer_discount')?.value || 0);
        const loyalty = parseFloat(document.getElementById('loyalty_discount')?.value || 0);
        const coupon = parseFloat(document.getElementById('couponDiscountHidden')?.value || 0);
        const gift = parseFloat(document.getElementById('giftCardAmountHidden')?.value || 0);

        const total = offer + loyalty + coupon + gift;

        const totalSavingElem = document.getElementById('totalSavingText');
        if (totalSavingElem) {
            totalSavingElem.textContent = `🎉 You're saving £${total.toFixed(2)} on this order!`;
        }
    }

    let referralDiscount = 0;

    document.getElementById('applyReferralCode').onclick = function () {
        const refCode = document.getElementById('referral_code_input').value;
        if (!refCode || refCode.trim() === '') {
            document.getElementById('referralMessage').innerHTML = "<span style='color:#BA1A1A;'>Please enter a referral code.</span>";
            return;
        }

        fetch("{{ route('referral.apply') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                code: refCode,
                restaurant_id: "{{ $restaurant->id }}"
            })
        })
        .then(r => r.json())
        .then(res => {
            if (!res.success) {
                referralDiscount = 0;
                document.getElementById('referralMessage').innerHTML = "<span style='color:#BA1A1A;'>" + res.message + "</span>";
                document.getElementById("referralRow").style.display = "none";
                document.getElementById("referralDiscountHidden").value = 0;
                document.getElementById("referralCodeHidden").value = "";
                updateGrandTotal();
                return;
            }

            referralDiscount = parseFloat(res.discount);
            document.getElementById('referralMessage').innerHTML = "<span style='color:#1F7A4C;'>✓ Referral Code Applied! (£" + referralDiscount.toFixed(2) + " OFF)</span>";
            document.getElementById("referralRow").style.display = "flex";
            document.getElementById("referralDiscountText").innerHTML = "-£" + referralDiscount.toFixed(2);
            document.getElementById("referralCodeHidden").value = res.referral_code;
            document.getElementById("referralDiscountHidden").value = referralDiscount;
            updateGrandTotal();
            updateTotalSaving();
        });
    };

    let couponDiscount = 0;

    document.getElementById('applyCoupon').onclick = function () {
        fetch("{{ route('coupon.apply') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                code: document.getElementById('coupon_code').value,
                restaurant_id: "{{ $restaurant->id }}",
                offer_discount: parseFloat(document.getElementById('offer_discount').value || 0)
            })
        })
        .then(r => r.json())
        .then(res => {
            if (!res.success) {
                couponDiscount = 0;
                document.getElementById('couponMessage').innerHTML = "<span style='color:#BA1A1A;'>" + res.message + "</span>";
                document.getElementById("couponRow").style.display = "none";
                document.getElementById("couponDiscountHidden").value = 0;
                updateGrandTotal();
                return;
            }

            couponDiscount = parseFloat(res.discount);
            document.getElementById('couponMessage').innerHTML = "<span style='color:#1F7A4C;'>✓ Coupon Applied Successfully</span>";
            document.getElementById("couponRow").style.display = "flex";
            document.getElementById("couponDiscountText").innerHTML = "-£" + couponDiscount.toFixed(2);
            document.getElementById("couponCodeHidden").value = res.coupon;
            document.getElementById("couponIdHidden").value = res.coupon_id;
            document.getElementById("couponDiscountHidden").value = couponDiscount;
            updateGrandTotal();
            updateTotalSaving();
        });
    };

    let giftCardDiscount = 0;

    document.getElementById("applyGiftCard").onclick = function () {
        const orderTypeInput = document.querySelector('input[name="order_type"]:checked');
        const currentOrderType = orderTypeInput ? orderTypeInput.value : 'delivery';
        const giftCardCode = document.getElementById("gift_card_code")?.value || '';

        if (!giftCardCode || giftCardCode.trim() === '') {
            document.getElementById("giftCardMessage").innerHTML = "<span style='color:#BA1A1A;'>Please enter a Gift Card code.</span>";
            return;
        }

        fetch("{{ route('gift-card.apply') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                code: giftCardCode,
                order_type: currentOrderType,
                offer_discount: parseFloat(document.getElementById('offer_discount').value || 0),
                coupon_discount: couponDiscount
            })
        })
        .then(r => r.json())
        .then(res => {
            if (!res.success) {
                giftCardDiscount = 0;
                document.getElementById("giftCardRow").style.display = "none";
                document.getElementById("giftCardAmountHidden").value = 0;
                document.getElementById("giftCardIdHidden").value = "";
                document.getElementById("giftCardCodeHidden").value = "";
                document.getElementById("giftCardMessage").innerHTML = "<span style='color:#BA1A1A;'>" + res.message + "</span>";
                updateGrandTotal();
                return;
            }

            giftCardDiscount = parseFloat(res.discount);
            document.getElementById("giftCardMessage").innerHTML = "<span style='color:#1F7A4C;'>✓ Gift Card Applied Successfully</span>";
            document.getElementById("giftCardRow").style.display = "flex";
            document.getElementById("giftCardDiscountText").innerHTML = "-£" + giftCardDiscount.toFixed(2);
            document.getElementById("giftCardIdHidden").value = res.gift_card_id;
            document.getElementById("giftCardCodeHidden").value = res.gift_card;
            document.getElementById("giftCardAmountHidden").value = giftCardDiscount;
            updateGrandTotal();
            updateTotalSaving();
        });
    };

    function updateLoyaltyRuleMessage() {
        const box = document.getElementById("loyaltyRuleBox");
        if (!box) return;

        const minAmount = parseFloat(box.dataset.min || 0);
        const rewardText = box.dataset.reward || "";
        const rawSubtotal = parseFloat(document.getElementById("raw_cart_subtotal")?.value || 0);

        const titleEl = document.getElementById("loyaltyRuleTitle");
        const descEl = document.getElementById("loyaltyRuleDesc");

        if (rawSubtotal >= minAmount) {
            box.style.background = "#D3F4E0";
            box.style.border = "1px solid #1F7A4C";
            if (titleEl) {
                titleEl.style.color = "#0B3D22";
                titleEl.innerHTML = "<span>🎉 Congratulations! You qualified for Loyalty Rewards.</span>";
            }
            if (descEl) {
                descEl.style.color = "#0B3D22";
                descEl.innerHTML = "Complete this order to earn a <strong>" + rewardText + "</strong> for your next order!";
            }
        } else {
            box.style.background = "#F7F3EE";
            box.style.border = "1px solid #E2BEBC";
            if (titleEl) {
                titleEl.style.color = "#1C1C19";
                titleEl.innerHTML = "<span>⭐ Loyalty Rewards Opportunity</span>";
            }
            if (descEl) {
                descEl.style.color = "#5A403F";
                descEl.innerHTML = "Spend <strong>£" + minAmount.toFixed(2) + "</strong> or more on this order to earn a <strong>" + rewardText + "</strong> for your next order!";
            }
        }
    }

    function updateFeeComparison(rawSubtotal, finalSubtotal, displayDelivery, totalHystCharge, hystTotal, currentType) {
        const hystMenuEl = document.getElementById("compareHystMenu");
        const hystDelEl  = document.getElementById("compareHystDelivery");
        const hystFeeEl  = document.getElementById("compareHystFee");
        const hystTotEl  = document.getElementById("compareHystTotal");

        if (hystMenuEl) hystMenuEl.textContent = "£" + finalSubtotal.toFixed(2);
        if (hystDelEl)  hystDelEl.textContent  = "£" + displayDelivery.toFixed(2);
        if (hystFeeEl)  hystFeeEl.textContent  = "£" + totalHystCharge.toFixed(2);
        if (hystTotEl)  hystTotEl.textContent  = "£" + hystTotal.toFixed(2);

        const appMenu = parseFloat((rawSubtotal * 1.21).toFixed(2));
        const appDelivery = (currentType === 'delivery')
            ? Math.max(displayDelivery > 0 ? displayDelivery + 0.50 : 2.49, 2.49)
            : 0;
        const appService = rawSubtotal > 0 ? Math.max(1.95, parseFloat((rawSubtotal * 0.10).toFixed(2))) : 0;
        const appTotal = appMenu + appDelivery + appService;
        const savings = Math.max(0, appTotal - hystTotal);

        const appMenuEl = document.getElementById("compareAppMenu");
        const appDelEl  = document.getElementById("compareAppDelivery");
        const appSvcEl  = document.getElementById("compareAppService");
        const appTotEl  = document.getElementById("compareAppTotal");
        const saveBadge = document.getElementById("feeCompareSaveBadge");
        const noteEl    = document.getElementById("compareSubtotalNote");

        if (appMenuEl) appMenuEl.textContent = "£" + appMenu.toFixed(2);
        if (appDelEl)  appDelEl.textContent  = "£" + appDelivery.toFixed(2);
        if (appSvcEl)  appSvcEl.textContent  = "£" + appService.toFixed(2);
        if (appTotEl)  appTotEl.textContent  = "£" + appTotal.toFixed(2);
        if (saveBadge) saveBadge.textContent = "Save £" + savings.toFixed(2);
        if (noteEl)    noteEl.textContent    = `100% of your £${rawSubtotal.toFixed(2)} food subtotal goes straight to {{ addslashes($restaurant->name) }}.`;
    }

    function updateGrandTotal() {
        let rawSubtotal = parseFloat(document.getElementById("raw_cart_subtotal").value || 0);
        let offerDiscount = parseFloat(document.getElementById("offer_discount").value || 0);
        let loyaltyDiscount = parseFloat(document.getElementById("loyalty_discount") ? document.getElementById("loyalty_discount").value : 0) || 0;
        let delivery = parseFloat(document.getElementById("delivery_charge").value || 0);

        updateLoyaltyRuleMessage();

        let subtotalAfterOffer = Math.max(rawSubtotal - offerDiscount, 0);
        let subtotalAfterLoyalty = Math.max(subtotalAfterOffer - loyaltyDiscount, 0);
        let subtotalAfterReferral = Math.max(subtotalAfterLoyalty - referralDiscount, 0);
        let subtotalAfterCoupon = Math.max(subtotalAfterReferral - couponDiscount, 0);
        let finalSubtotal = Math.max(subtotalAfterCoupon - giftCardDiscount, 0);

        let orderType = document.querySelector('input[name="order_type"]:checked');
        let isDelivery = false;

        if (orderType && orderType.value === 'delivery') {
            isDelivery = true;
        } else if (document.getElementById('ot-delivery') && document.getElementById('ot-delivery').classList.contains('checked')) {
            isDelivery = true;
        }

        let hyst = 0;
        let handlingCharge = 0;
        let displayDelivery = delivery;

        if (orderType && orderType.value === 'dine_in') {
            hyst = 0;
            displayDelivery = 0;
        } else if (orderType && orderType.value === 'takeaway') {
            displayDelivery = 0;
            if (finalSubtotal < 20) {
                hyst = 0.99;
            } else if (finalSubtotal < 50) {
                hyst = 1.99;
            } else if (finalSubtotal < 100) {
                hyst = 3.99;
            } else {
                hyst = 3.99;
                handlingCharge = parseFloat((finalSubtotal * 0.05).toFixed(2));
            }
        } else if (orderType && orderType.value === 'delivery') {
            if (finalSubtotal < 20) {
                if (delivery > 3.99) {
                    let offset = 1.99;
                    displayDelivery = Math.max(0, delivery - offset);
                    hyst = 1.99 + offset;
                } else {
                    hyst = 1.99;
                }
            } else if (finalSubtotal < 50) {
                if (delivery > 3.99) {
                    let offset = 1.99;
                    displayDelivery = Math.max(0, delivery - offset);
                    hyst = 1.99 + offset;
                } else {
                    hyst = 1.99;
                }
            } else if (finalSubtotal < 100) {
                if (delivery > 3.99) {
                    let offset = 1.00;
                    displayDelivery = Math.max(0, delivery);
                    hyst = 3.99 + offset;
                } else {
                    hyst = 3.99;
                }
            } else {
                hyst = 3.99;
                handlingCharge = parseFloat((finalSubtotal * 0.05).toFixed(2));
            }
        } else {
            if (finalSubtotal < 20) {
                hyst = 1.00;
            } else if (finalSubtotal < 50) {
                hyst = 2.00;
            } else if (finalSubtotal < 100) {
                hyst = 4.00;
            } else {
                hyst = 8.00;
            }
        }

        let deliveryText = document.getElementById("deliveryChargeText");
        if (deliveryText) deliveryText.innerHTML = "£" + displayDelivery.toFixed(2);

        let handlingRow = document.getElementById("handlingChargeRow");
        let handlingText = document.getElementById("handlingChargeText");
        if (handlingCharge > 0) {
            if (handlingRow) handlingRow.style.display = "flex";
            if (handlingText) handlingText.innerHTML = "£" + handlingCharge.toFixed(2);
        } else {
            if (handlingRow) handlingRow.style.display = "none";
        }

        let totalHystCharge = hyst + handlingCharge;
        let hystInput = document.getElementById("hyst_charge");
        if (hystInput) hystInput.value = totalHystCharge.toFixed(2);

        let hystText = document.getElementById("hystChargeText");
        if (hystText) hystText.innerHTML = "£" + totalHystCharge.toFixed(2);

        let limitAlert = document.getElementById("takeawayLimitAlert");
        let currentType = orderType ? orderType.value : '';
        if ((currentType === 'takeaway' || currentType === 'delivery') && finalSubtotal > 250) {
            if (limitAlert) {
                limitAlert.style.display = "block";
                limitAlert.innerHTML = "⚠️ " + (currentType === 'takeaway' ? 'Takeaway' : 'Delivery') + " orders cannot exceed £250. Please adjust your order amount or choose another order type.";
            }
        } else {
            if (limitAlert) limitAlert.style.display = "none";
        }

        if (typeof window.validateCheckoutPlaceOrderButton === 'function') {
            window.validateCheckoutPlaceOrderButton();
        }

        let productChargePct = {{ $hystPercentage ?? 0 }};
        let productCharge = productChargePct > 0 ? parseFloat(((subtotalAfterOffer) * productChargePct / 100).toFixed(2)) : 0;

        let productChargeInput = document.getElementById("product_charge");
        if (productChargeInput) productChargeInput.value = productCharge.toFixed(2);

        let total = finalSubtotal + displayDelivery + totalHystCharge;

        if (document.getElementById("subtotalAfterOfferText")) {
            document.getElementById("subtotalAfterOfferText").innerHTML = "£" + subtotalAfterOffer.toFixed(2);
        }

        document.getElementById("finalTotalText").innerHTML = "£" + total.toFixed(2);
        if (document.getElementById("placeOrderBtnTotal")) {
            document.getElementById("placeOrderBtnTotal").innerHTML = "£" + total.toFixed(2);
        }
        if (document.getElementById("mobileFinalTotalText")) {
            document.getElementById("mobileFinalTotalText").innerHTML = "£" + total.toFixed(2);
        }

        if (document.querySelector("input[name='amount']")) {
            document.querySelector("input[name='amount']").value = total.toFixed(2);
        }

        updateFeeComparison(rawSubtotal, finalSubtotal, displayDelivery, totalHystCharge, total, currentType);
    }

    document.addEventListener("DOMContentLoaded", function() {
        var checkedRadio = document.querySelector('input[name="order_type"]:checked');
        if (checkedRadio) {
            checkedRadio.dispatchEvent(new Event('change', { bubbles: true }));
        } else {
            var firstRadio = document.querySelector('input[name="order_type"]');
            if (firstRadio) {
                firstRadio.checked = true;
                firstRadio.dispatchEvent(new Event('change', { bubbles: true }));
            }
        }
        updateGrandTotal();
    });

    /* ── BACKGROUND AJAX QUANTITY & PRICE UPDATES ── */
    document.addEventListener('click', function(e) {
        let btn = e.target.closest('[data-action]');
        if (!btn) return;

        e.preventDefault();
        let action = btn.getAttribute('data-action');
        let key = btn.getAttribute('data-key');
        if (!action || !key) return;

        let url = '/cart/' + action + '/' + encodeURIComponent(key);

        btn.style.pointerEvents = 'none';
        btn.style.opacity = '0.5';

        let qtyEl = document.getElementById('qty-' + key);
        if (qtyEl && (action === 'increase' || action === 'decrease')) {
            let cur = parseInt(qtyEl.textContent) || 1;
            let next = action === 'increase' ? cur + 1 : Math.max(1, cur - 1);
            qtyEl.textContent = next;
        }

        fetch(url, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(res => res.json())
        .then(res => {
            btn.style.pointerEvents = '';
            btn.style.opacity = '';

            if (!res.success) return;

            if (res.cart_empty) {
                window.location.reload();
                return;
            }

            if (action === 'remove' || res.quantity === 0) {
                let itemRow = document.getElementById('co-item-' + key);
                let summaryRow = document.getElementById('summary-item-' + key);
                if (itemRow) itemRow.remove();
                if (summaryRow) summaryRow.remove();
            } else {
                let qtyEl = document.getElementById('qty-' + key);
                let summaryQtyEl = document.getElementById('summary-qty-' + key);
                let itemSubtotalEl = document.getElementById('item-subtotal-' + key);
                let summarySubtotalEl = document.getElementById('summary-subtotal-' + key);

                if (qtyEl) qtyEl.textContent = res.quantity;
                if (summaryQtyEl) summaryQtyEl.textContent = '×' + res.quantity;
                if (itemSubtotalEl) itemSubtotalEl.textContent = '£' + res.item_subtotal;
                if (summarySubtotalEl) summarySubtotalEl.textContent = '£' + res.item_subtotal;
            }

            let rawSubtotalInput = document.getElementById('raw_cart_subtotal');
            if (rawSubtotalInput) rawSubtotalInput.value = res.original_total;

            let cartSubtotalText = document.getElementById('cartSubtotalText');
            if (cartSubtotalText) cartSubtotalText.textContent = '£' + parseFloat(res.original_total).toFixed(2);

            let currentCouponCode = document.getElementById('couponCodeHidden').value;
            if (currentCouponCode && document.getElementById('applyCoupon')) {
                document.getElementById('applyCoupon').click();
            }

            let currentGiftCardCode = document.getElementById('giftCardCodeHidden').value;
            if (currentGiftCardCode && document.getElementById('applyGiftCard')) {
                document.getElementById('applyGiftCard').click();
            }

            updateGrandTotal();

            document.querySelectorAll('.cart-count, #cartCountBadge').forEach(el => {
                el.textContent = res.cart_count;
            });
        })
        .catch(err => {
            btn.style.pointerEvents = '';
            btn.style.opacity = '';
        });
    });
</script>

@endsection
