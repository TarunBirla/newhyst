@extends('front.layouts.app')

@section('content')
<style>
/* Homepage Layout & Reference Theme */
.hyst-home .w {
    max-width: 1200px;
    margin: 0 auto;
    padding-left: max(16px, env(safe-area-inset-left, 0px));
    padding-right: max(16px, env(safe-area-inset-right, 0px));
}
.hyst-home h1:not(.hyst-discovery-section h1),
.hyst-home h2:not(.hyst-discovery-section h2),
.hyst-home h3:not(.hyst-discovery-section h3),
.hyst-home p:not(.hyst-discovery-section p) { margin: 0; }
.hyst-home h2:not(.hyst-discovery-section h2) {
    font-size: 26px;
    font-weight: 800;
    letter-spacing: -.02em;
    line-height: 1.2;
    text-wrap: balance;
    color: var(--ink);
}
.hyst-home .sub {
    color: var(--ink2);
    font-size: 14px;
    font-weight: 500;
    margin-top: 4px;
}
.hyst-home .eyebrow {
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .12em;
    text-transform: uppercase;
    color: var(--brand);
    display: inline-block;
}
.hyst-home .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    border: 1px solid transparent;
    border-radius: 12px;
    padding: 13px 22px;
    font: 700 14px var(--font);
    cursor: pointer;
    transition: transform .15s, background .15s, box-shadow .15s, border-color .15s;
    white-space: nowrap;
    text-decoration: none;
}
.hyst-home .btn:hover { transform: translateY(-1px); }
.hyst-home .btn:focus-visible,
.hyst-home .cat:focus-visible,
.hyst-home a:focus-visible,
.hyst-home input:focus-visible {
    outline: 3px solid var(--brand);
    outline-offset: 2px;
}
.hyst-home .btn-p { background: var(--brand); color: #fff; }
.hyst-home .btn-p:hover { background: var(--brand-d); }
.hyst-home .btn-o { background: var(--white); border-color: var(--line); color: var(--ink); }
.hyst-home .btn-o:hover { border-color: var(--brand); color: var(--brand); }
.hyst-home .btn-s { padding: 9px 16px; font-size: 13px; border-radius: 10px; }
.hyst-home svg.i {
    width: 1em;
    height: 1em;
    stroke: currentColor;
    fill: none;
    stroke-width: 2;
    stroke-linecap: round;
    stroke-linejoin: round;
    flex: none;
}

/* Hero */
.hyst-home .hero { background: var(--hero); }
.hyst-home .hero .w {
    display: grid;
    grid-template-columns: 1fr 1.05fr;
    gap: 56px;
    align-items: center;
    padding-top: 48px;
    padding-bottom: 56px;
}
.hyst-home .hero h1 {
    font-size: 54px;
    font-weight: 800;
    line-height: 1.07;
    letter-spacing: -.04em;
    text-wrap: balance;
    color: var(--ink);
}
.hyst-home .hero p.lead {
    font-size: 17px;
    color: var(--ink2);
    font-weight: 500;
    margin: 18px 0 22px;
    max-width: 520px;
}
.hyst-home .srch-wrap { position: relative; }
.hyst-home .srch { display: flex; gap: 10px; flex-wrap: wrap; }
.hyst-home .srch label {
    flex: 1 1 240px;
    display: flex;
    align-items: center;
    gap: 10px;
    background: var(--white);
    border: 1px solid var(--line);
    border-radius: 12px;
    padding: 0 16px;
    color: var(--brand);
    min-height: 52px;
    margin: 0;
}
.hyst-home .srch input {
    border: 0;
    outline: 0;
    font: 500 14px var(--font);
    color: var(--ink);
    width: 100%;
    background: none;
    padding: 0;
}
.hyst-home .srch input::placeholder { color: var(--mute); }

/* Search Suggestions Dropdown */
.hyst-home .srch-suggest {
    position: absolute;
    top: calc(100% + 6px);
    left: 0;
    right: 0;
    background: var(--white);
    border: 1px solid var(--line);
    border-radius: 14px;
    box-shadow: 0 16px 36px rgba(26, 20, 17, .14);
    z-index: 50;
    max-height: 340px;
    overflow-y: auto;
    display: none;
}
.hyst-home .srch-suggest.open { display: block; }
.hyst-home .srch-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 14px;
    text-decoration: none;
    color: var(--ink);
    border-bottom: 1px solid var(--line);
    cursor: pointer;
    transition: background .12s;
}
.hyst-home .srch-item:last-child { border-bottom: none; }
.hyst-home .srch-item:hover { background: var(--bg); }
.hyst-home .srch-item img {
    width: 40px;
    height: 40px;
    border-radius: 8px;
    object-fit: cover;
    flex: none;
}
.hyst-home .srch-item-meta { min-width: 0; flex: 1; }
.hyst-home .srch-item-title {
    font-size: 13.5px;
    font-weight: 700;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.hyst-home .srch-item-sub {
    font-size: 12px;
    color: var(--mute);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.hyst-home .pop {
    display: flex;
    gap: 14px;
    flex-wrap: wrap;
    margin-top: 16px;
    font-size: 13px;
    color: var(--ink2);
}
.hyst-home .pop b { color: var(--ink); }
.hyst-home .pop a { color: var(--ink2); text-decoration: none; cursor: pointer; }
.hyst-home .pop a:hover { color: var(--brand); }
.hyst-home .hv { position: relative; }
.hyst-home .hv img.main {
    width: 100%;
    aspect-ratio: 584/340;
    object-fit: cover;
    border-radius: 24px;
    box-shadow: 0 18px 44px rgba(26, 20, 17, .2);
}
.hyst-home .badge {
    position: absolute;
    display: flex;
    align-items: center;
    gap: 7px;
    background: var(--white);
    border-radius: 10px;
    padding: 9px 14px;
    font-size: 12px;
    font-weight: 700;
    color: var(--ink);
    box-shadow: 0 8px 24px rgba(26, 20, 17, .16);
}
.hyst-home .badge svg { color: var(--green); }
.hyst-home .badge.a { right: -12px; bottom: 68px; }
.hyst-home .badge.b { right: 24px; bottom: 16px; }
.hyst-home .badge.b svg { color: var(--brand); }

/* Sections */
.hyst-home section:not(.hyst-discovery-section section) { padding-top: 36px; }
.hyst-home .sh {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 20px;
}
.hyst-home .arrows { display: flex; gap: 8px; }
.hyst-home .arrows button {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    border: 1px solid var(--line);
    background: var(--white);
    color: var(--ink);
    cursor: pointer;
    display: grid;
    place-items: center;
    font-size: 16px;
}
.hyst-home .arrows button:hover { border-color: var(--brand); color: var(--brand); }

/* Categories */
.hyst-home .cats {
    display: grid;
    grid-auto-flow: column;
    grid-auto-columns: calc((100% - 108px) / 10);
    gap: 12px;
    overflow-x: auto;
    scroll-snap-type: x mandatory;
    padding-bottom: 4px;
    scrollbar-width: none;
}
.hyst-home .cats::-webkit-scrollbar { display: none; }
.hyst-home .cat {
    display: block;
    background: var(--white);
    border: 1px solid var(--line);
    border-radius: 14px;
    overflow: hidden;
    text-align: center;
    font-weight: 700;
    font-size: 12.5px;
    color: var(--ink);
    box-shadow: 0 2px 8px rgba(26, 20, 17, .06);
    transition: transform .2s, box-shadow .2s, border-color .2s;
    cursor: pointer;
    scroll-snap-align: start;
    text-decoration: none;
}
.hyst-home .cat:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 22px rgba(26, 20, 17, .12);
}
.hyst-home .cat.active {
    border-color: var(--brand);
    box-shadow: 0 0 0 2px var(--brand-t), 0 8px 20px rgba(217, 88, 43, .16);
    color: var(--brand);
}
.hyst-home .cat img { width: 100%; aspect-ratio: 1.18; object-fit: cover; }
.hyst-home .cat span {
    display: block;
    padding: 10px 4px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Active Filter Bar */
.hyst-home .filter-bar {
    display: none;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    background: var(--white);
    border: 1px solid var(--line);
    border-radius: 12px;
    padding: 10px 16px;
    margin-bottom: 18px;
    font-size: 13px;
    font-weight: 600;
    color: var(--ink2);
}
.hyst-home .filter-bar.active { display: flex; }
.hyst-home .filter-clear {
    background: var(--brand-t);
    color: var(--brand);
    border: none;
    border-radius: 8px;
    padding: 6px 12px;
    font: 700 12px var(--font);
    cursor: pointer;
}
.hyst-home .filter-clear:hover { background: var(--brand); color: #fff; }

/* Restaurants Grid 3 */
.hyst-home .grid3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 24px; }
.hyst-home .rc {
    min-width: 0;
    background: var(--white);
    border: 1px solid var(--line);
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 16px rgba(26, 20, 17, .07);
    transition: transform .2s, box-shadow .2s;
    display: flex;
    flex-direction: column;
    position: relative;
}
.hyst-home .rc:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 32px rgba(26, 20, 17, .13);
}
.hyst-home .cov { position: relative; display: block; }
.hyst-home .cov img { width: 100%; aspect-ratio: 384/150; object-fit: cover; }
.hyst-home .heart {
    position: absolute;
    top: 12px;
    right: 12px;
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: var(--white);
    border: 0;
    display: grid;
    place-items: center;
    cursor: pointer;
    color: var(--ink);
    z-index: 3;
    box-shadow: 0 2px 8px rgba(26, 20, 17, .14);
}
.hyst-home .heart[aria-pressed=true] { color: var(--brand); }
.hyst-home .heart[aria-pressed=true] svg { fill: var(--brand); }
.hyst-home .lgo {
    position: absolute;
    left: 16px;
    bottom: -24px;
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: var(--white);
    border: 3px solid var(--white);
    box-shadow: 0 2px 8px rgba(26, 20, 17, .15);
    display: grid;
    place-items: center;
    font-weight: 800;
    color: var(--brand);
    font-size: 18px;
}
.hyst-home .rb {
    padding: 14px 16px 16px;
    display: flex;
    flex-direction: column;
    gap: 6px;
    flex: 1;
    text-decoration: none;
    color: inherit;
}
.hyst-home .st {
    align-self: flex-end;
    font-size: 11px;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 999px;
    background: var(--green-t);
    color: var(--green);
}
.hyst-home .st.closed {
    background: var(--brand-t);
    color: var(--brand-d);
}
.hyst-home .rb h3 {
    font-size: 17px;
    font-weight: 700;
    margin-top: -4px;
    color: var(--ink);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.hyst-home .rt {
    display: flex;
    align-items: center;
    gap: 4px;
    font-size: 13px;
    font-weight: 700;
    color: var(--ink);
}
.hyst-home .rt svg { color: #F2B134; fill: #F2B134; stroke: #F2B134; }
.hyst-home .mt {
    font-size: 13px;
    color: var(--mute);
    font-weight: 500;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.hyst-home .mt2 {
    font-size: 13px;
    color: var(--ink2);
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 6px;
}
.hyst-home .off {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: var(--gold-t);
    color: var(--gold);
    font-size: 12px;
    font-weight: 700;
    padding: 6px 10px;
    border-radius: 8px;
    align-self: flex-start;
    margin-top: 2px;
}

/* Load More Restaurants Button */
.hyst-home .btn-load-more {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: var(--brand);
    color: var(--white);
    font-family: inherit;
    font-weight: 700;
    font-size: 15px;
    padding: 14px 32px;
    border-radius: 14px;
    border: none;
    cursor: pointer;
    transition: background .2s ease, transform .2s ease;
    box-shadow: 0 4px 14px rgba(217, 88, 43, .25);
}
.hyst-home .btn-load-more:hover {
    background: var(--brand-d);
    transform: translateY(-1px);
}

/* Popular Near You Grid 4 */
/* Trusted Partners Grid */
.hyst-home .partners-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 28px; }
.hyst-home .partner-card { min-width: 0; }
.hyst-home .partner-card:hover { transform: translateY(-4px); box-shadow: 0 18px 40px rgba(26, 20, 17, 0.08); }
.hyst-home .partner-card:hover .partner-banner-img { transform: scale(1.04); }
@media(max-width: 760px) {
    .hyst-home .partners-grid { grid-template-columns: minmax(0, 1fr); }
}
.hyst-home .grid4 { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; }
.hyst-home .nc {
    min-width: 0;
    display: flex;
    gap: 12px;
    align-items: center;
    background: var(--white);
    border: 1px solid var(--line);
    border-radius: 14px;
    padding: 10px;
    box-shadow: 0 2px 8px rgba(26, 20, 17, .06);
    transition: transform .2s;
    text-decoration: none;
    color: inherit;
}
.hyst-home .nc:hover { transform: translateY(-3px); }
.hyst-home .nc img { width: 64px; height: 64px; border-radius: 10px; object-fit: cover; flex: none; }
.hyst-home .nc > div { min-width: 0; flex: 1; }
.hyst-home .nc .r1 { display: flex; justify-content: space-between; gap: 6px; font-size: 13px; font-weight: 700; }
.hyst-home .nc .r1 span:first-child { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.hyst-home .nc p { font-size: 12px; color: var(--ink2); font-weight: 500; }
.hyst-home .nc p.m { color: var(--mute); font-size: 11px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

/* The HYST Difference */
.hyst-home .diff {
    display: grid;
    grid-template-columns: 260px repeat(3, 1fr);
    gap: 24px;
    align-items: center;
}
.hyst-home .diff h2 { font-size: 30px; line-height: 1.2; margin-top: 6px; }
.hyst-home .fc {
    background: var(--white);
    border: 1px solid var(--line);
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 2px 8px rgba(26, 20, 17, .06);
    transition: transform .25s;
}
.hyst-home .fc:hover { transform: translateY(-4px); }
.hyst-home .fc .ic {
    display: grid;
    place-items: center;
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: var(--brand-t);
    color: var(--brand);
    font-size: 24px;
    margin-bottom: 12px;
}
.hyst-home .fc .ic.g { background: var(--gold-t); color: var(--gold); }
.hyst-home .fc h3 { font-size: 15px; font-weight: 700; margin-bottom: 6px; color: var(--ink); }
.hyst-home .fc p { font-size: 13px; color: var(--ink2); font-weight: 500; line-height: 1.5; }

/* Foodie Circle */
.hyst-home .circle { background: var(--sand); margin-top: 48px; padding: 56px 0; }
.hyst-home .circle .w {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 64px;
    align-items: center;
}
.hyst-home .cv { position: relative; max-width: 420px; margin: 0 auto; padding: 16px 40px; }
.hyst-home .cv img {
    width: 100%;
    aspect-ratio: 340/300;
    object-fit: cover;
    border-radius: 24px;
    box-shadow: 0 14px 36px rgba(26, 20, 17, .18);
}
.hyst-home .cv .badge.c { top: 24px; right: 0; }
.hyst-home .cv .badge.d { bottom: 0; left: 0; }
.hyst-home .cv .badge.c svg { color: var(--brand); fill: var(--brand); }
.hyst-home .circle h2 { font-size: 38px; letter-spacing: -.03em; margin: 10px 0 14px; }
.hyst-home .circle p { font-size: 16px; color: var(--ink2); font-weight: 500; max-width: 500px; margin-bottom: 22px; }

/* Special Offers */
.hyst-home .offers { display: flex; align-items: center; gap: 28px; }
.hyst-home .offers h2 { white-space: nowrap; }
.hyst-home .ob {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    background: linear-gradient(90deg, #E8714A, #F0A94A);
    color: #fff;
    border-radius: 14px;
    padding: 16px 24px;
    font-weight: 700;
    font-size: 17px;
    box-shadow: 0 8px 22px rgba(232, 113, 74, .3);
}
.hyst-home .ob span { display: flex; align-items: center; gap: 12px; }
.hyst-home .ob .btn { background: #fff; color: var(--ink); padding: 9px 16px; font-size: 13px; border-radius: 8px; }

/* Partner & App */
.hyst-home .pa { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; padding-bottom: 56px; }
.hyst-home .pc, .hyst-home .ap {
    background: var(--white);
    border: 1px solid var(--line);
    border-radius: 18px;
    overflow: hidden;
    display: flex;
    align-items: stretch;
    box-shadow: 0 2px 10px rgba(26, 20, 17, .06);
}
.hyst-home .pc img { width: 42%; object-fit: cover; flex: none; }
.hyst-home .pc div, .hyst-home .ap .at {
    padding: 26px;
    display: flex;
    flex-direction: column;
    gap: 12px;
    justify-content: center;
    min-width: 0;
}
.hyst-home .pc h3, .hyst-home .ap h3 {
    font-size: 22px;
    font-weight: 800;
    letter-spacing: -.02em;
    line-height: 1.25;
    color: var(--ink);
}
.hyst-home .pc p { font-size: 13px; color: var(--ink2); font-weight: 500; }
.hyst-home .pc .cta { display: flex; gap: 10px; flex-wrap: wrap; padding: 0; }
.hyst-home .ap { background: var(--brand-t); gap: 20px; padding-left: 24px; }
.hyst-home .phones { position: relative; width: 170px; flex: none; min-height: 210px; }
.hyst-home .ph1 {
    position: absolute;
    left: 0;
    top: 20px;
    width: 100px;
    height: 190px;
    border-radius: 22px;
    background: var(--brand);
    display: grid;
    place-items: center;
}
.hyst-home .ph1 i {
    display: grid;
    place-items: center;
    width: 52px;
    height: 52px;
    border-radius: 14px;
    background: #fff;
    color: var(--brand);
    font-size: 28px;
}
.hyst-home .ph1 i svg { fill: var(--brand); }
.hyst-home .ph2 {
    position: absolute;
    left: 58px;
    top: 36px;
    width: 110px;
    height: 180px;
    border-radius: 22px;
    background: #fff;
    border: 3px solid var(--ink);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 6px;
    font-size: 9px;
    font-weight: 600;
    color: var(--ink2);
    text-align: center;
    padding: 6px;
}
.hyst-home .qr-box svg { width: 72px; height: 72px; display: block; }
.hyst-home .stores { display: flex; gap: 8px; flex-wrap: wrap; }
.hyst-home .store {
    background: var(--ink);
    color: #fff;
    border-radius: 8px;
    padding: 6px 12px;
    font-size: 8px;
    line-height: 1.1;
    text-decoration: none;
    display: inline-block;
}
.hyst-home .store b { display: block; font-size: 13px; }
.hyst-home .ap ul {
    list-style: none;
    margin: 0;
    padding: 0;
    display: grid;
    gap: 5px;
    font-size: 12px;
    font-weight: 500;
    color: var(--ink2);
}
.hyst-home .ap li { display: flex; gap: 6px; align-items: center; }
.hyst-home .ap li svg { color: var(--green); }

/* Empty state */
.hyst-home .empty-box {
    grid-column: 1 / -1;
    background: var(--white);
    border: 1px solid var(--line);
    border-radius: 16px;
    padding: 48px 20px;
    text-align: center;
    color: var(--ink2);
}

/* Reveal animation */
@media(prefers-reduced-motion: no-preference) {
    .hyst-home .rc, .hyst-home .fc, .hyst-home .cat, .hyst-home .nc { animation: hystUp .45s both; }
    @keyframes hystUp { from { opacity: .001; transform: translateY(12px); } to { opacity: 1; transform: none; } }
}

/* Tablet */
@media(max-width: 1100px) {
    .hyst-home .cats { grid-auto-columns: calc((100% - 48px) / 5); }
    .hyst-home .grid3 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .hyst-home .grid4 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .hyst-home .diff { grid-template-columns: 1fr 1fr 1fr; }
    .hyst-home .diff > div:first-child { grid-column: 1 / -1; }
    .hyst-home .pa { grid-template-columns: 1fr; }
    .hyst-home .hero .w { gap: 32px; }
    .hyst-home .hero h1 { font-size: 44px; }
    .hyst-home .offers { flex-direction: column; align-items: stretch; gap: 14px; }
    .hyst-home .offers h2 { white-space: normal; }
}

/* Mobile */
@media(max-width: 760px) {
    .hyst-home .hero .w { grid-template-columns: 1fr; padding-top: 28px; padding-bottom: 36px; }
    .hyst-home .hero h1 { font-size: 36px; }
    .hyst-home .hv { order: -1; }
    .hyst-home .badge.a { right: 8px; bottom: 60px; }
    .hyst-home .badge.b { right: 8px; }
    .hyst-home .cats {
        display: flex;
        overflow-x: auto;
        scroll-snap-type: x mandatory;
        gap: 10px;
        padding-bottom: 6px;
        margin-right: calc(-1 * max(16px, env(safe-area-inset-right, 0px)));
        -webkit-overflow-scrolling: touch;
    }
    .hyst-home .cat { flex: 0 0 96px; scroll-snap-align: start; }
    .hyst-home .arrows { display: none; }
    .hyst-home .grid3 { grid-template-columns: minmax(0, 1fr); }
    .hyst-home .grid4 { grid-template-columns: minmax(0, 1fr); }
    .hyst-home .diff { grid-template-columns: 1fr; }
    .hyst-home .circle .w { grid-template-columns: 1fr; gap: 28px; }
    .hyst-home .circle h2 { font-size: 30px; }
    .hyst-home .pc { flex-direction: column; }
    .hyst-home .pc img { width: 100%; height: 180px; }
    .hyst-home .ap { flex-direction: column; align-items: flex-start; }
    .hyst-home .ob { flex-direction: column; align-items: flex-start; }
    .hyst-home h2:not(.hyst-discovery-section h2) { font-size: 23px; }
    .hyst-home .btn { min-height: 44px; }
    .hyst-home .srch .btn { flex: 1; }
}
</style>

<main class="hyst-home">
    {{-- HERO --}}
    <!-- <div class="hero">
        <div class="w">
            <div>
                <h1>Your Favourite Food. Your Local Restaurants. Your HYST.</h1>
                <p class="lead">Discover amazing local restaurants, explore delicious food and enjoy convenient delivery straight to your door.</p>

                <div class="srch-wrap">
                    <form class="srch" id="homeSearchForm">
                        <label>
                            <svg class="i" viewBox="0 0 24 24" style="width:18px;height:18px">
                                <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                            <input id="homeSearchInput" type="text" autocomplete="off" placeholder="Enter postcode, restaurant or cuisine" aria-label="Postcode, restaurant or cuisine">
                        </label>
                        <button type="submit" class="btn btn-p">
                            <svg class="i" viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="7"/>
                                <path d="m21 21-4.3-4.3"/>
                            </svg>
                            Search
                        </button>
                        <a class="btn btn-o" href="#restaurants">Explore Restaurants</a>
                    </form>
                    <div id="homeSearchSuggestions" class="srch-suggest" role="listbox" aria-label="Search suggestions"></div>
                </div>

                <div class="pop">
                    <b>Popular:</b>
                    <a href="#restaurants" data-pop-search="Pizza">Pizza</a>
                    <a href="#restaurants" data-pop-search="Indian">Indian</a>
                    <a href="#restaurants" data-pop-search="Burgers">Burgers</a>
                    <a href="#restaurants" data-pop-search="Halal">Halal</a>
                </div>
            </div>

            <div class="hv">
                <img class="main" src="{{ asset('images/home/hero-food.jpg') }}" alt="Selection of biryani, burgers, pizza and tacos on a wooden table">
                <div class="badge a">
                    <svg class="i" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>
                    0% Commission · True Local Prices
                </div>
                <div class="badge b">
                    <svg class="i" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                    Fast Delivery via Uber Direct
                </div>
            </div>
        </div>
    </div> -->

    {{-- ════════════════════════════════════════════════════════════════
         SECTIONS 2 & 3: NEW DESKTOP + MOBILE DISCOVERY & LOCAL GEMS UI
         ════════════════════════════════════════════════════════════════ --}}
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
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Work+Sans:wght@400;500;600&family=Chivo+Mono:wght@600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    <style>
        .hyst-discovery-section .material-symbols-outlined {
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
        .hyst-discovery-section .no-scrollbar::-webkit-scrollbar { display: none; }
        .hyst-discovery-section .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .hyst-discovery-section .home-cat-btn.active {
            border-color: #950A1A !important;
            background: #950A1A !important;
        }
        .hyst-discovery-section .home-cat-btn.active span {
            color: #FFFFFF !important;
        }
        .hyst-discovery-section .filter-bar {
            display: none;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .hyst-discovery-section .filter-bar.active {
            display: flex;
        }
    </style>

    @php
        $totalRestCount       = $restaurants->count();
        $hystPct              = \App\Models\ProductCharge::getActivePercentage();
        $productsByRestaurant = ($products ?? collect())->groupBy('restaurant_id');
        $openRestaurantIds    = $restaurants->filter(fn($r) => (bool) ($r->is_open ?? true))->pluck('id')->all();

        $featuredProduct = ($products ?? collect())
            ->filter(fn($p) => in_array($p->restaurant_id, $openRestaurantIds) && !empty($p->image))
            ->sortByDesc(fn($p) => (!empty($p->is_todays_special) ? 2 : 0) + (!empty($p->is_restaurant_special) ? 1 : 0))
            ->first()
            ?? ($products ?? collect())->first();

        $featuredRest          = $featuredProduct ? $restaurants->firstWhere('id', $featuredProduct->restaurant_id) : $restaurants->first();
        $featuredDishName      = $featuredProduct->name ?? ($featuredRest->name ?? 'House Special');
        $featuredRawPrice      = (float) ($featuredProduct->price ?? 11.50);
        $featuredDishPrice     = $hystPct > 0 ? round($featuredRawPrice + ($featuredRawPrice * $hystPct / 100), 2) : $featuredRawPrice;
        $featuredDishAppPrice  = round($featuredDishPrice * 1.28, 2);
        $featuredDishSave      = max(0, round($featuredDishAppPrice - $featuredDishPrice, 2));
        $featuredDishImg       = !empty($featuredProduct?->image)
            ? config('services.google_drive.image_url') . $featuredProduct->image
            : ($featuredRest && $featuredRest->image ? asset('storage/' . $featuredRest->image) : asset('images/home/hero-food.jpg'));
        $featuredRestName      = $featuredRest->name ?? 'HYST Kitchen';
        $featuredRestTime      = $featuredRest->delivery_time ?? '20–30 min';
        $featuredRestUrl       = $featuredRest ? url('/restaurant/' . $featuredRest->slug) : '#restaurants';

        $under10KitchenCount = $restaurants->filter(function ($r) use ($productsByRestaurant, $hystPct) {
            return $productsByRestaurant->get($r->id, collect())->contains(function ($p) use ($hystPct) {
                $pr = $hystPct > 0 ? ($p->price + ($p->price * $hystPct / 100)) : $p->price;
                return $pr > 0 && $pr <= 10;
            });
        })->count();

        $under10Prod     = ($products ?? collect())->first(fn($p) => !empty($p->image) && $p->price > 0 && $p->price <= 10);
        $quickCraving1Img = $under10Prod
            ? config('services.google_drive.image_url') . $under10Prod->image
            : asset('images/home/hero-food.jpg');

        $quickCraving2Cat = $categories->first(fn($c) => preg_match('/chaat|indian|street|biryani|dosa/i', $c->name))
            ?? $categories->first();
        $quickCraving2Title = $quickCraving2Cat ? $quickCraving2Cat->name : 'Halal Kitchens';
        $quickCraving2Sub   = $quickCraving2Cat ? 'True menu prices' : 'Verified local spots';
        $quickCraving2Img   = asset('images/home/hero-food.jpg');
        if ($quickCraving2Cat && !empty($quickCraving2Cat->image)) {
            $qcPath = public_path($quickCraving2Cat->image);
            $quickCraving2Img = file_exists($qcPath) ? asset($quickCraving2Cat->image) : asset('restaurant/' . $quickCraving2Cat->image);
        }
    @endphp

    @include('front.partials.home-discovery-desktop')
    @include('front.partials.home-discovery-mobile')
    

    {{-- Interactive Price-Comparison Modal / Drawer --}}
    <div id="home-compare-drawer" class="hidden hyst-discovery-section fixed inset-0 z-[120] bg-light-inverse-surface/60 backdrop-blur-sm flex items-end lg:items-center justify-center lg:p-gutter-xl" onclick="if(event.target === this) closeHomeCompareDrawer()">
        <div role="dialog" aria-modal="true" aria-labelledby="home-compare-title"
             class="w-full max-w-md lg:max-w-lg rounded-t-xl lg:rounded-xl bg-light-surface-container-lowest p-gutter-xl flex flex-col gap-gutter-lg border-t lg:border border-light-outline-variant shadow-2xl">
            <div class="flex items-center justify-between">
                <div>
                    <span class="font-label text-label-md text-success uppercase">0% Commission Breakdown</span>
                    <h2 id="home-compare-title" class="font-headline text-headline-md text-light-on-surface">Why HYST costs less</h2>
                </div>
                <button type="button" onclick="closeHomeCompareDrawer()" aria-label="Close comparison"
                        class="w-9 h-9 rounded-full bg-light-surface-container-low flex items-center justify-center text-light-on-surface hover:bg-light-surface-container">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
                </button>
            </div>

            <div class="grid grid-cols-2 gap-gutter-md">
                <div class="rounded-lg bg-success-container p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-on-success-container">HYST Direct</span>
                    <span class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-success-container tabular-nums">£{{ number_format($featuredDishPrice + 1.99, 2) }}</span>
                    <span class="font-body text-body-sm text-on-success-container">True menu £{{ number_format($featuredDishPrice, 2) }} + £1.99 delivery • £0 fee</span>
                </div>
                <div class="rounded-lg bg-light-surface-container p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-light-on-surface-variant">Other Apps</span>
                    <span class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface-variant line-through tabular-nums">£{{ number_format($featuredDishAppPrice + 2.49 + 1.95, 2) }}</span>
                    <span class="font-body text-body-sm text-light-on-surface-variant">+28% menu markup + delivery &amp; service fees</span>
                </div>
            </div>

            <div class="flex items-center justify-between text-light-on-surface-variant border-t border-light-outline-variant pt-gutter-md">
                <span class="font-body text-body-sm">Delivered by Uber Direct • Secured by Worldpay</span>
                <span class="font-mono text-mono-md text-success tabular-nums">
                    Save £{{ number_format(max(0, ($featuredDishAppPrice + 2.49 + 1.95) - ($featuredDishPrice + 1.99)), 2) }}
                </span>
            </div>

            <a href="{{ $featuredRestUrl }}" onclick="closeHomeCompareDrawer()"
               class="w-full rounded-full bg-light-primary text-light-on-primary py-gutter-md font-label text-center no-underline hover:bg-light-primary-container transition-colors">
                <span class="text-label-lg">Order from {{ $featuredRestName }} at menu price</span>
            </a>
        </div>
    </div>

    {{-- POPULAR NEAR YOU --}}
    <section id="homePopularSection">
        <div class="w">
            <div class="sh">
                <h2>Popular Near You</h2>
            </div>
            <div class="grid4" id="homePopularGrid">
                @foreach($restaurants as $pIdx => $popRest)
                    @php
                        $popRating = $popRest->reviews ? ($popRest->reviews->avg('rating') ?? 0) : 0;
                        $popImg = $popRest->image
                            ? asset('storage/' . $popRest->image)
                            : asset('images/home/hero-food.jpg');
                        $popMeta = !empty($popRest->dietary_categories)
                            ? implode(' · ', array_map('ucfirst', array_slice($popRest->dietary_categories, 0, 3)))
                            : ($popRest->location ?? 'Local Kitchen');
                    @endphp
                    <a class="nc home-pop-card" style="{{ $pIdx >= 4 ? 'display:none;' : '' }}" href="{{ url('/restaurant/' . $popRest->slug) }}">
                        <img src="{{ $popImg }}" alt="{{ $popRest->name }}" loading="lazy">
                        <div>
                            <div class="r1">
                                <span>{{ $popRest->name }}</span>
                                <span class="rt">
                                    <svg class="i" viewBox="0 0 24 24">
                                        <path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/>
                                    </svg>
                                    {{ $popRating > 0 ? number_format($popRating, 1) : 'New' }}
                                </span>
                            </div>
                            <p>{{ $popRest->is_open ? 'Open now' : 'Closed' }}</p>
                            <p class="m">{{ $popMeta }}</p>
                        </div>
                    </a>
                @endforeach
            </div>

            <div id="popLoadMoreContainer" style="{{ $totalRestCount > 4 ? '' : 'display:none;' }} text-align:center; margin-top:32px;">
                <button id="popLoadMoreBtn" type="button" class="btn-load-more">
                    <span>View All Restaurants ({{ max(0, $totalRestCount - 4) }} more)</span>
                    <svg class="i" viewBox="0 0 24 24" style="width:18px;height:18px;transition:transform .2s ease"><path d="m6 9 6 6 6-6"/></svg>
                </button>
            </div>
        </div>
    </section>

    {{-- PARTNERS SECTION (Worldpay & Uber Direct) --}}
    <section style="background:var(--bg); padding:65px 0; border-top:1px solid var(--line); border-bottom:1px solid var(--line);">
        <div class="w">
            <div style="text-align:center; margin-bottom:46px;">
                <div style="display:inline-flex; align-items:center; gap:8px; background:#fff; border:1px solid var(--line); padding:6px 16px; border-radius:999px; margin-bottom:14px; box-shadow:0 2px 8px rgba(26,20,17,0.03);">
                    <i data-lucide="handshake" style="width:15px; height:15px; color:var(--brand);"></i>
                    <span style="color:var(--brand); font-family:var(--font); font-weight:700; font-size:12px; letter-spacing:.08em; text-transform:uppercase;">
                        Our Trusted Partners
                    </span>
                </div>
                <h2 style="font-family:var(--font); font-size:36px; font-weight:800; color:var(--ink); margin:0 0 12px; letter-spacing:-.5px;">
                    Powered By World-Class Partners
                </h2>
                <p style="color:var(--ink2); font-size:15px; max-width:640px; margin:0 auto; line-height:1.7;">
                    We collaborate with industry leaders to guarantee fast doorstep delivery and seamless, bank-grade payment security for every restaurant and customer.
                </p>
            </div>

            <div class="partners-grid">
                {{-- WORLD PAY (Payment Partner) --}}
                <div class="partner-card" style="background:#fff; border-radius:24px; border:1px solid var(--line); overflow:hidden; display:flex; flex-direction:column; transition:transform .3s ease, box-shadow .3s ease;">
                    <a href="https://platforms.worldpay.com/en" target="_blank" rel="noopener noreferrer" style="text-decoration:none; color:inherit; display:block;" title="Visit Worldpay Platform">
                        <div style="position:relative; width:100%; height:210px; background:#0F0B1E; overflow:hidden; display:flex; align-items:center; justify-content:center; padding:24px;">
                            <img src="{{ asset('worldpay.png') }}"
                                 alt="Worldpay Payment Partner"
                                 style="position:absolute; inset:0; width:100%; height:100%; object-fit:cover; opacity:0.35; filter:brightness(0.7); transition:transform .4s ease;"
                                 class="partner-banner-img">
                            <div style="position:relative; z-index:2; text-align:center;">
                                <div style="background:rgba(255,255,255,0.96); backdrop-filter:blur(8px); border-radius:16px; padding:14px 28px; display:inline-flex; align-items:center; gap:12px; box-shadow:0 12px 30px rgba(0,0,0,0.25);">
                                    <img src="{{ asset('world-pay.png') }}"
                                         onerror="this.onerror=null; this.src='https://upload.wikimedia.org/wikipedia/commons/thumb/3/30/Worldpay_Logo.svg/512px-Worldpay_Logo.svg.png';"
                                         alt="Worldpay Logo"
                                         style="height:32px; max-width:180px; object-fit:contain;">
                                </div>
                            </div>
                            <span style="position:absolute; top:16px; left:16px; background:#7C3AED; color:#fff; font-size:11px; font-weight:700; font-family:var(--font); padding:5px 12px; border-radius:20px; letter-spacing:.03em; z-index:3; display:flex; align-items:center; gap:5px; box-shadow:0 4px 12px rgba(124,58,237,0.3);">
                                <i data-lucide="shield-check" style="width:13px; height:13px;"></i> Payment Partner
                            </span>
                            <span style="position:absolute; top:16px; right:16px; background:rgba(0,0,0,0.65); backdrop-filter:blur(4px); color:#fff; font-size:11px; font-weight:600; font-family:var(--font); padding:5px 11px; border-radius:20px; z-index:3; display:flex; align-items:center; gap:4px;">
                                Click to Visit <i data-lucide="external-link" style="width:12px; height:12px;"></i>
                            </span>
                        </div>
                    </a>
                    <div style="padding:28px 26px 26px; flex:1; display:flex; flex-direction:column;">
                        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:12px;">
                            <h3 style="font-family:var(--font); font-size:22px; font-weight:800; color:var(--ink); margin:0;">Worldpay</h3>
                            <span style="font-size:12px; font-weight:700; color:#7C3AED; background:rgba(124,58,237,0.1); padding:4px 10px; border-radius:8px; font-family:var(--font);">Payment Gateway</span>
                        </div>
                        <p style="color:var(--ink2); font-size:14px; line-height:1.7; margin:0 0 20px;">
                            Worldpay provides fast, highly reliable online payment infrastructure for HYST, guaranteeing PCI-compliant card processing and end-to-end security for every transaction.
                        </p>
                        <div style="margin-top:auto; display:flex; flex-direction:column; gap:10px; margin-bottom:22px; padding-top:16px; border-top:1px dashed var(--line);">
                            <div style="display:flex; align-items:center; gap:9px; color:var(--ink); font-size:13px; font-weight:600; font-family:var(--font);">
                                <i data-lucide="check-circle-2" style="width:16px; height:16px; color:#7C3AED; flex-shrink:0;"></i>
                                <span>Bank-grade PCI DSS compliance &amp; fraud prevention</span>
                            </div>
                            <div style="display:flex; align-items:center; gap:9px; color:var(--ink); font-size:13px; font-weight:600; font-family:var(--font);">
                                <i data-lucide="check-circle-2" style="width:16px; height:16px; color:#7C3AED; flex-shrink:0;"></i>
                                <span>Instant card processing &amp; multi-currency support</span>
                            </div>
                            <div style="display:flex; align-items:center; gap:9px; color:var(--ink); font-size:13px; font-weight:600; font-family:var(--font);">
                                <i data-lucide="check-circle-2" style="width:16px; height:16px; color:#7C3AED; flex-shrink:0;"></i>
                                <span>Trusted payment platform used by millions worldwide</span>
                            </div>
                        </div>
                        <a href="https://platforms.worldpay.com/en" target="_blank" rel="noopener noreferrer"
                           style="display:inline-flex; align-items:center; justify-content:center; gap:8px; background:#0F0B1E; color:#fff; text-decoration:none; padding:13px 22px; border-radius:14px; font-family:var(--font); font-weight:700; font-size:14px; transition:background .2s ease;"
                           onmouseover="this.style.background='#2A1A4E'" onmouseout="this.style.background='#0F0B1E'">
                           Visit Worldpay Platform <i data-lucide="arrow-up-right" style="width:16px; height:16px;"></i>
                        </a>
                    </div>
                </div>

                {{-- UBER DIRECT (Delivery Partner) --}}
                <div class="partner-card" style="background:#fff; border-radius:24px; border:1px solid var(--line); overflow:hidden; display:flex; flex-direction:column; transition:transform .3s ease, box-shadow .3s ease;">
                    <a href="https://merchants.uber.com/uber-direct.html" target="_blank" rel="noopener noreferrer" style="text-decoration:none; color:inherit; display:block;" title="Visit Uber Direct">
                        <div style="position:relative; width:100%; height:210px; background:#000000; overflow:hidden; display:flex; align-items:center; justify-content:center; padding:24px;">
                            <img src="{{ asset('uber-direct.jpg') }}"
                                 alt="Uber Direct Delivery Partner"
                                 style="position:absolute; inset:0; width:100%; height:100%; object-fit:cover; opacity:0.35; filter:brightness(0.7); transition:transform .4s ease;"
                                 class="partner-banner-img">
                            <div style="position:relative; z-index:2; text-align:center;">
                                <div style="background:rgba(255,255,255,0.96); backdrop-filter:blur(8px); border-radius:16px; padding:14px 28px; display:inline-flex; align-items:center; gap:10px; box-shadow:0 12px 30px rgba(0,0,0,0.25);">
                                    <img src="{{ asset('uber.jpg') }}"
                                         onerror="this.onerror=null; this.src='https://upload.wikimedia.org/wikipedia/commons/thumb/5/58/Uber_logo_2018.svg/512px-Uber_logo_2018.svg.png';"
                                         alt="Uber Logo"
                                         style="height:28px; max-width:140px; object-fit:contain;">
                                    <span style="font-family:var(--font); font-weight:800; font-size:18px; color:#000; letter-spacing:-.3px; border-left:2px solid #000; padding-left:10px;">Direct</span>
                                </div>
                            </div>
                            <span style="position:absolute; top:16px; left:16px; background:#000000; color:#00FF66; border:1px solid rgba(0,255,102,0.4); font-size:11px; font-weight:700; font-family:var(--font); padding:5px 12px; border-radius:20px; letter-spacing:.03em; z-index:3; display:flex; align-items:center; gap:5px; box-shadow:0 4px 12px rgba(0,0,0,0.4);">
                                <i data-lucide="truck" style="width:13px; height:13px;"></i> Delivery Partner
                            </span>
                            <span style="position:absolute; top:16px; right:16px; background:rgba(0,0,0,0.65); backdrop-filter:blur(4px); color:#fff; font-size:11px; font-weight:600; font-family:var(--font); padding:5px 11px; border-radius:20px; z-index:3; display:flex; align-items:center; gap:4px;">
                                Click to Visit <i data-lucide="external-link" style="width:12px; height:12px;"></i>
                            </span>
                        </div>
                    </a>
                    <div style="padding:28px 26px 26px; flex:1; display:flex; flex-direction:column;">
                        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:12px;">
                            <h3 style="font-family:var(--font); font-size:22px; font-weight:800; color:var(--ink); margin:0;">Uber Direct</h3>
                            <span style="font-size:12px; font-weight:700; color:#008A00; background:rgba(0,180,75,0.1); padding:4px 10px; border-radius:8px; font-family:var(--font);">On-Demand Delivery</span>
                        </div>
                        <p style="color:var(--ink2); font-size:14px; line-height:1.7; margin:0 0 20px;">
                            Uber Direct powers HYST's fast home delivery network. By tapping directly into Uber's driver ecosystem, orders are picked up fast and delivered hot straight to your doorstep.
                        </p>
                        <div style="margin-top:auto; display:flex; flex-direction:column; gap:10px; margin-bottom:22px; padding-top:16px; border-top:1px dashed var(--line);">
                            <div style="display:flex; align-items:center; gap:9px; color:var(--ink); font-size:13px; font-weight:600; font-family:var(--font);">
                                <i data-lucide="check-circle-2" style="width:16px; height:16px; color:#008A00; flex-shrink:0;"></i>
                                <span>On-demand local courier dispatch &amp; doorstep drop-off</span>
                            </div>
                            <div style="display:flex; align-items:center; gap:9px; color:var(--ink); font-size:13px; font-weight:600; font-family:var(--font);">
                                <i data-lucide="check-circle-2" style="width:16px; height:16px; color:#008A00; flex-shrink:0;"></i>
                                <span>Live GPS delivery tracking from kitchen to doorstep</span>
                            </div>
                            <div style="display:flex; align-items:center; gap:9px; color:var(--ink); font-size:13px; font-weight:600; font-family:var(--font);">
                                <i data-lucide="check-circle-2" style="width:16px; height:16px; color:#008A00; flex-shrink:0;"></i>
                                <span>Powered by Uber's global fleet &amp; delivery technology</span>
                            </div>
                        </div>
                        <a href="https://merchants.uber.com/uber-direct.html" target="_blank" rel="noopener noreferrer"
                           style="display:inline-flex; align-items:center; justify-content:center; gap:8px; background:#000000; color:#fff; text-decoration:none; padding:13px 22px; border-radius:14px; font-family:var(--font); font-weight:700; font-size:14px; transition:background .2s ease;"
                           onmouseover="this.style.background='#222222'" onmouseout="this.style.background='#000000'">
                           Learn About Uber Direct <i data-lucide="arrow-up-right" style="width:16px; height:16px;"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- THE HYST DIFFERENCE --}}
    <section>
        <div class="w diff">
            <div>
                <span class="eyebrow">The HYST Difference</span>
                <h2>Food Ordering Should Be Better.</h2>
            </div>
            <div class="fc">
                <div class="ic">
                    <svg class="i" viewBox="0 0 24 24"><path d="M3 9l1-5h16l1 5M3 9a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0M5 12v8h14v-8"/></svg>
                </div>
                <h3>Supporting Local Restaurants</h3>
                <p>Discover independent restaurants and support local food businesses.</p>
            </div>
            <div class="fc">
                <div class="ic g">
                    <svg class="i" viewBox="0 0 24 24"><path d="M20.6 13.4 13.4 20.6a2 2 0 0 1-2.8 0L2 12V2h10l8.6 8.6a2 2 0 0 1 0 2.8Z"/><circle cx="7" cy="7" r="1"/></svg>
                </div>
                <h3>Transparent Pricing</h3>
                <p>Enjoy clear and transparent pricing throughout the ordering journey.</p>
            </div>
            <div class="fc">
                <div class="ic">
                    <svg class="i" viewBox="0 0 24 24"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8Z"/></svg>
                </div>
                <h3>Food You'll Love</h3>
                <p>Explore delicious meals and discover new local favourites.</p>
            </div>
        </div>
    </section>

    {{-- FOODIE CIRCLE --}}
    <div class="circle" id="circle">
        <div class="w">
            <div class="cv">
                <img src="{{ asset('images/home/foodie-circle.jpg') }}" alt="Friends enjoying a meal together" loading="lazy">
                <div class="badge c">
                    <svg class="i" viewBox="0 0 24 24"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8Z"/></svg>
                    Share your finds
                </div>
                <div class="badge d">
                    <svg class="i" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>
                    Private circles
                </div>
            </div>
            <div>
                <span class="eyebrow">Foodie Circle</span>
                <h2>More Than Food. It's a Community.</h2>
                <p>Share honest dining thoughts, discover secret menu items, and connect with fellow foodies. Real recommendations from real people.</p>
                <a class="btn btn-p" href="{{ route('front.community.index') }}">Explore Foodie Circle →</a>
            </div>
        </div>
    </div>

    {{-- PARTNER & APP PROMOTION --}}
    <section id="partner">
        <div class="w pa">
            <div class="pc">
                <img src="{{ asset('images/home/partner-chef.jpg') }}" alt="Chef plating a dish in a restaurant kitchen" loading="lazy">
                <div>
                    <h3>Your Restaurant Deserves More.</h3>
                    <p>Join HYST and connect with more customers while growing your restaurant business.</p>
                    <div class="cta">
                        <button type="button" class="btn btn-p btn-s" onclick="openPartnerModal()">Become a HYST Partner</button>
                        <a class="btn btn-o btn-s" href="{{ route('front.become.partner.page') }}">Learn More</a>
                    </div>
                </div>
            </div>

            <div class="ap">
                <div class="phones">
                    <div class="ph1">
                        <i>
                            <svg class="i" viewBox="0 0 24 24">
                                <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
                            </svg>
                        </i>
                    </div>
                    <div class="ph2">
                        <div class="qr-box">{!! $qrCode ?? '' !!}</div>
                        Scan to get the app
                    </div>
                </div>
                <div class="at">
                    <h3>Your Favourite Food, Just a Tap Away.</h3>
                    <div class="stores">
                        <a href="javascript:void(0)" onclick="if(typeof openIosInstallModal === 'function'){openIosInstallModal();}else{window.location.href='#restaurants';}" class="store">
                            Download on the<b>App Store</b>
                        </a>
                        <a href="{{ route('front.restaurants') }}" class="store">
                            GET IT ON<b>Google Play</b>
                        </a>
                    </div>
                    <ul>
                        <li>
                            <svg class="i" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>
                            Order faster on mobile
                        </li>
                        <li>
                            <svg class="i" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>
                            Live order tracking
                        </li>
                        <li>
                            <svg class="i" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>
                            Offers from local restaurants
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
window.openHomeCompareDrawer = function () {
    document.getElementById('home-compare-drawer')?.classList.remove('hidden');
};
window.closeHomeCompareDrawer = function () {
    document.getElementById('home-compare-drawer')?.classList.add('hidden');
};

(function () {
    const searchForm     = document.getElementById('homeSearchForm');
    const searchInput    = document.getElementById('homeSearchInput');
    const suggestBox     = document.getElementById('homeSearchSuggestions');
    const catBtns        = document.querySelectorAll('.home-cat-btn');
    const popLinks       = document.querySelectorAll('[data-pop-search]');
    const desktopCards   = Array.from(document.querySelectorAll('.home-rest-card-desktop'));
    const mobileCards    = Array.from(document.querySelectorAll('.home-rest-card-mobile'));
    const noMatchDesktop = document.getElementById('homeNoMatchDesktop');
    const noMatchMobile  = document.getElementById('homeNoMatchMobile');
    const filterBars     = [document.getElementById('activeFilterBar'), document.getElementById('activeFilterBarMobile')].filter(Boolean);
    const filterTexts    = [document.getElementById('activeFilterText'), document.getElementById('activeFilterTextMobile')].filter(Boolean);
    const loadMoreBoxes  = Array.from(document.querySelectorAll('.home-load-more-container'));
    const loadMoreBtns   = Array.from(document.querySelectorAll('.home-load-more-btn'));
    const popLoadMoreBtn = document.getElementById('popLoadMoreBtn');
    const popCards       = Array.from(document.querySelectorAll('.home-pop-card'));
    const filterChips    = Array.from(document.querySelectorAll('.filter-chip'));
    const verticalTabs   = Array.from(document.querySelectorAll('.vertical-tab'));

    let activeCatId   = 'all';
    let activeCatName = '';
    let searchTerm    = '';
    let showAll       = false;
    let activeChips   = new Set(['zero-markup']);

    const catList = [];
    const seenCats = new Set();
    catBtns.forEach(b => {
        const id = b.dataset.catId;
        if (!seenCats.has(id)) {
            seenCats.add(id);
            catList.push({
                id,
                name: b.querySelector('span')?.textContent.trim() || '',
                lower: b.dataset.catName || ''
            });
        }
    });

    const restList = (desktopCards.length ? desktopCards : mobileCards).map(c => ({
        id: c.dataset.id,
        slug: c.dataset.slug,
        name: c.querySelector('h3')?.textContent.trim() || '',
        lowerName: c.dataset.name || '',
        location: c.dataset.location || '',
        postcode: c.dataset.postcode || '',
        dietary: c.dataset.dietary || '',
        categories: (c.dataset.categories || '').split(',').map(s => s.trim()).filter(Boolean),
        img: c.querySelector('.cov img')?.getAttribute('src') || '',
        status: 'Open'
    }));

    function matchesCard(card) {
        const name      = card.dataset.name || '';
        const loc       = card.dataset.location || '';
        const pc        = card.dataset.postcode || '';
        const dietary   = card.dataset.dietary || '';
        const rating    = parseFloat(card.dataset.rating || '0') || 0;
        const isUnder10 = card.dataset.under10 === '1';
        const cats      = (card.dataset.categories || '').split(',').map(s => s.trim()).filter(Boolean);

        if (activeCatId !== 'all' && !cats.includes(activeCatId)) return false;

        if (activeChips.has('halal') && !dietary.includes('halal')) return false;
        if (activeChips.has('vegan') && !dietary.includes('vegan')) return false;
        if (activeChips.has('under-10') && !isUnder10) return false;
        if (activeChips.has('top-rated') && rating < 4.8) return false;

        if (searchTerm) {
            const matchingCatIds = catList.filter(c => c.lower.includes(searchTerm)).map(c => c.id);
            const matchesCat     = cats.some(cid => matchingCatIds.includes(cid));
            const matchesText    = name.includes(searchTerm) || loc.includes(searchTerm) || pc.includes(searchTerm) || dietary.includes(searchTerm);
            if (!matchesText && !matchesCat) return false;
        }
        return true;
    }

    function applyHomeFilters() {
        const hasDietaryFilter = activeChips.has('halal') || activeChips.has('vegan') || activeChips.has('under-10') || activeChips.has('top-rated');
        const hasFilter = (activeCatId !== 'all') || (searchTerm.length > 0) || hasDietaryFilter;

        let matchedDesktop = 0;
        desktopCards.forEach((card, idx) => {
            const ok = matchesCard(card);
            if (ok) {
                matchedDesktop++;
                card.style.display = (!hasFilter && !showAll && idx >= 9) ? 'none' : '';
            } else {
                card.style.display = 'none';
            }
        });

        let matchedMobile = 0;
        mobileCards.forEach((card, idx) => {
            const ok = matchesCard(card);
            if (ok) {
                matchedMobile++;
                card.style.display = (!hasFilter && !showAll && idx >= 9) ? 'none' : '';
            } else {
                card.style.display = 'none';
            }
        });

        const matched = desktopCards.length ? matchedDesktop : matchedMobile;

        if (noMatchDesktop) noMatchDesktop.classList.toggle('hidden', matchedDesktop !== 0);
        if (noMatchMobile)  noMatchMobile.classList.toggle('hidden', matchedMobile !== 0);

        loadMoreBoxes.forEach(box => {
            if (!hasFilter && matched > 9) {
                box.style.display = '';
                const btn  = box.querySelector('.home-load-more-btn');
                const span = btn?.querySelector('span');
                const icon = btn?.querySelector('.material-symbols-outlined');
                if (span) span.textContent = showAll ? 'Show Less' : `View All Restaurants (${matched - 9} more)`;
                if (icon) icon.style.transform = showAll ? 'rotate(180deg)' : '';
            } else {
                box.style.display = 'none';
            }
        });

        filterBars.forEach((bar, i) => {
            const txt = filterTexts[i];
            if (hasFilter) {
                const parts = [];
                if (activeCatName) parts.push('Category: ' + activeCatName);
                if (activeChips.has('halal')) parts.push('Halal');
                if (activeChips.has('vegan')) parts.push('Vegan');
                if (activeChips.has('under-10')) parts.push('Under £10');
                if (activeChips.has('top-rated')) parts.push('4.8+ Rated');
                if (searchTerm) parts.push('Search: "' + (searchInput?.value.trim() || '') + '"');
                if (txt) txt.textContent = parts.join(' · ') + ' (' + matched + ' found)';
                bar.classList.add('active');
            } else {
                bar.classList.remove('active');
            }
        });
    }

    function syncChipVisuals() {
        filterChips.forEach(chip => {
            const key = chip.dataset.chipFilter;
            const active = activeChips.has(key);
            chip.setAttribute('aria-pressed', String(active));
            if (active) {
                chip.classList.remove('bg-light-surface-container-lowest', 'border', 'border-light-outline-variant', 'text-light-on-surface');
                chip.classList.add('bg-light-primary', 'text-light-on-primary');
            } else {
                chip.classList.remove('bg-light-primary', 'text-light-on-primary');
                chip.classList.add('bg-light-surface-container-lowest', 'border', 'border-light-outline-variant', 'text-light-on-surface');
            }
        });
    }

    filterChips.forEach(chip => {
        chip.addEventListener('click', () => {
            const key = chip.dataset.chipFilter;
            if (!key) return;
            if (activeChips.has(key)) {
                activeChips.delete(key);
            } else {
                activeChips.add(key);
            }
            syncChipVisuals();
            applyHomeFilters();
        });
    });

    verticalTabs.forEach(tab => {
        tab.addEventListener('click', () => {
            const vert = tab.dataset.vertical || 'restaurants';
            verticalTabs.forEach(t => {
                const isSel = (t.dataset.vertical === vert);
                if (isSel) {
                    t.classList.remove('text-light-on-surface-variant');
                    t.classList.add('bg-light-surface-container-lowest', 'text-light-on-surface', 'border', 'border-light-outline-variant');
                } else {
                    t.classList.remove('bg-light-surface-container-lowest', 'text-light-on-surface', 'border', 'border-light-outline-variant');
                    t.classList.add('text-light-on-surface-variant');
                }
            });

            if (vert === 'restaurants') {
                activeCatId = 'all';
                activeCatName = '';
                catBtns.forEach(b => b.classList.remove('active'));
                applyHomeFilters();
            } else if (vert === 'groceries') {
                const match = catList.find(c => /grocer|mart|supermarket|veg|fresh/i.test(c.lower));
                if (match) {
                    selectCategory(match.id, match.name);
                } else {
                    activeCatId = 'all';
                    activeCatName = '';
                    catBtns.forEach(b => b.classList.remove('active'));
                    applyHomeFilters();
                }
            } else if (vert === 'cakes') {
                const match = catList.find(c => /cake|dessert|sweet|bakery|waffle|ice/i.test(c.lower));
                if (match) {
                    selectCategory(match.id, match.name);
                } else {
                    searchTerm = 'cake';
                    if (searchInput) searchInput.value = 'cake';
                    applyHomeFilters();
                }
            }
        });
    });

    window.activateQuickFilter = function (chipKey) {
        activeChips.add(chipKey);
        syncChipVisuals();
        applyHomeFilters();
        const target = window.innerWidth >= 1024 ? document.getElementById('restaurants') : document.getElementById('restaurants-mobile');
        target?.scrollIntoView({ behavior: 'smooth' });
    };

    window.triggerHomeCategory = function (catId, catName) {
        selectCategory(String(catId), catName);
        const target = window.innerWidth >= 1024 ? document.getElementById('restaurants') : document.getElementById('restaurants-mobile');
        target?.scrollIntoView({ behavior: 'smooth' });
    };

    function renderSuggestions(q) {
        if (!suggestBox) return;
        const term = q.trim().toLowerCase();
        if (!term) {
            suggestBox.classList.remove('open');
            suggestBox.innerHTML = '';
            return;
        }

        const matchedCats = catList.filter(c => c.lower.includes(term)).slice(0, 3);
        const matchedRests = restList.filter(r =>
            r.lowerName.includes(term) ||
            r.location.includes(term) ||
            r.postcode.includes(term) ||
            r.dietary.includes(term)
        ).slice(0, 6);

        if (matchedCats.length === 0 && matchedRests.length === 0) {
            suggestBox.innerHTML = '<div class="srch-item"><div class="srch-item-meta"><div class="srch-item-title">No instant matches</div><div class="srch-item-sub">Press Search to filter all restaurants</div></div></div>';
            suggestBox.classList.add('open');
            return;
        }

        let html = '';
        matchedCats.forEach(c => {
            html += `<div class="srch-item" data-suggest-cat="${c.id}" data-suggest-catname="${c.name}">
                <div style="width:40px;height:40px;border-radius:8px;background:var(--brand-t);color:var(--brand);display:grid;place-items:center;font-weight:800;font-size:14px;">#</div>
                <div class="srch-item-meta">
                    <div class="srch-item-title">${c.name}</div>
                    <div class="srch-item-sub">Cuisine / Category</div>
                </div>
            </div>`;
        });
        matchedRests.forEach(r => {
            html += `<a class="srch-item" href="/restaurant/${r.slug}">
                <img src="${r.img}" alt="${r.name}">
                <div class="srch-item-meta">
                    <div class="srch-item-title">${r.name}</div>
                    <div class="srch-item-sub">${r.location || 'Local Kitchen'} · ${r.status}</div>
                </div>
            </a>`;
        });
        suggestBox.innerHTML = html;
        suggestBox.classList.add('open');

        suggestBox.querySelectorAll('[data-suggest-cat]').forEach(el => {
            el.addEventListener('click', () => {
                selectCategory(el.dataset.suggestCat, el.dataset.suggestCatname);
                suggestBox.classList.remove('open');
                const target = window.innerWidth >= 1024 ? document.getElementById('restaurants') : document.getElementById('restaurants-mobile');
                target?.scrollIntoView({ behavior: 'smooth' });
            });
        });
    }

    function selectCategory(catId, catName) {
        if (activeCatId === catId) {
            activeCatId = 'all';
            activeCatName = '';
            catBtns.forEach(b => b.classList.remove('active'));
        } else {
            activeCatId = catId;
            activeCatName = catName;
            catBtns.forEach(b => b.classList.toggle('active', b.dataset.catId === catId));
        }
        applyHomeFilters();
    }

    catBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const name = btn.querySelector('span')?.textContent.trim() || '';
            selectCategory(btn.dataset.catId, name);
            const target = window.innerWidth >= 1024 ? document.getElementById('restaurants') : document.getElementById('restaurants-mobile');
            target?.scrollIntoView({ behavior: 'smooth' });
        });
    });

    popLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const q = link.dataset.popSearch || '';
            if (searchInput) searchInput.value = q;
            searchTerm = q.toLowerCase();
            activeCatId = 'all';
            activeCatName = '';
            catBtns.forEach(b => b.classList.remove('active'));
            applyHomeFilters();
            const target = window.innerWidth >= 1024 ? document.getElementById('restaurants') : document.getElementById('restaurants-mobile');
            target?.scrollIntoView({ behavior: 'smooth' });
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', () => {
            searchTerm = searchInput.value.trim().toLowerCase();
            renderSuggestions(searchInput.value);
            applyHomeFilters();
        });
        searchInput.addEventListener('focus', () => {
            if (searchInput.value.trim()) renderSuggestions(searchInput.value);
        });
    }

    if (searchForm) {
        searchForm.addEventListener('submit', (e) => {
            e.preventDefault();
            if (suggestBox) suggestBox.classList.remove('open');
            searchTerm = (searchInput?.value || '').trim().toLowerCase();
            applyHomeFilters();
            const target = window.innerWidth >= 1024 ? document.getElementById('restaurants') : document.getElementById('restaurants-mobile');
            target?.scrollIntoView({ behavior: 'smooth' });
        });
    }

    document.addEventListener('click', (e) => {
        if (suggestBox && !e.target.closest('.srch-wrap')) {
            suggestBox.classList.remove('open');
        }
    });

    function clearAllHomeFilters() {
        if (searchInput) searchInput.value = '';
        searchTerm = '';
        activeCatId = 'all';
        activeCatName = '';
        activeChips = new Set(['zero-markup']);
        catBtns.forEach(b => b.classList.remove('active'));
        syncChipVisuals();
        applyHomeFilters();
    }

    document.getElementById('clearFilterBtn')?.addEventListener('click', clearAllHomeFilters);
    document.querySelectorAll('.clear-filter-trigger').forEach(btn => btn.addEventListener('click', clearAllHomeFilters));

    loadMoreBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            showAll = !showAll;
            applyHomeFilters();
            if (!showAll) {
                const target = window.innerWidth >= 1024 ? document.getElementById('restaurants') : document.getElementById('restaurants-mobile');
                target?.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });

    let popShowAll = false;
    if (popLoadMoreBtn) {
        popLoadMoreBtn.addEventListener('click', () => {
            popShowAll = !popShowAll;
            popCards.forEach((c, idx) => {
                c.style.display = (!popShowAll && idx >= 4) ? 'none' : '';
            });
            const span = popLoadMoreBtn.querySelector('span');
            const icon = popLoadMoreBtn.querySelector('svg');
            if (span) {
                span.textContent = popShowAll ? 'Show Less' : `View All Restaurants (${Math.max(0, popCards.length - 4)} more)`;
            }
            if (icon) {
                icon.style.transform = popShowAll ? 'rotate(180deg)' : '';
            }
            if (!popShowAll) {
                document.getElementById('homePopularSection')?.scrollIntoView({ behavior: 'smooth' });
            }
        });
    }

    // Favourite heart toggle wired to /restaurant/{id}/favorite & /favorite-restaurant/{id}
    document.querySelectorAll('.home-fav-btn').forEach(btn => {
        btn.addEventListener('click', async (e) => {
            e.preventDefault();
            e.stopPropagation();
            const restId = btn.dataset.restaurantId;
            const token  = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const wasPressed = btn.getAttribute('aria-pressed') === 'true';
            try {
                const res = await fetch(
                    wasPressed ? `/favorite-restaurant/${restId}` : `/restaurant/${restId}/favorite`,
                    {
                        method: wasPressed ? 'DELETE' : 'POST',
                        headers: {
                            'X-CSRF-TOKEN': token,
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        }
                    }
                );
                if (res.status === 401) {
                    window.location.href = '/login';
                    return;
                }
                if (res.ok) {
                    const nextState = !wasPressed;
                    document.querySelectorAll(`.home-fav-btn[data-restaurant-id="${restId}"]`).forEach(targetBtn => {
                        targetBtn.setAttribute('aria-pressed', nextState ? 'true' : 'false');
                        targetBtn.classList.toggle('text-light-primary', nextState);
                        targetBtn.classList.toggle('text-light-on-surface', !nextState);
                        const icon = targetBtn.querySelector('.fav-heart-icon');
                        if (icon) {
                            icon.textContent = nextState ? 'favorite' : 'favorite_border';
                            icon.style.fontVariationSettings = nextState ? "'FILL' 1" : "'FILL' 0";
                        }
                    });
                }
            } catch (err) {
                console.error('Favorite toggle error:', err);
            }
        });
    });
})();
</script>

    {{-- Temporarily commented out: MINI RETRO TV AD POPUP (Bottom-Left England Matchday Showcase)
    @php
        try {
            $tvPlayers = \App\Models\PlayerCatalogue::where('is_active', 1)
                ->orderBy('overall_rating', 'desc')
                ->take(6)
                ->get();
        } catch (\Throwable $e) {
            $tvPlayers = collect();
        }

        if ($tvPlayers->isEmpty()) {
            $tvPlayers = collect([
                (object)[
                    'name' => 'Harry Kane',
                    'club_name' => 'England Captain',
                    'position' => 'ST',
                    'overall_rating' => 90,
                    'image_url' => asset('images/players/1.jpg'),
                ],
                (object)[
                    'name' => 'Bukayo Saka',
                    'club_name' => 'Arsenal',
                    'position' => 'RW',
                    'overall_rating' => 88,
                    'image_url' => asset('images/players/4.jpg'),
                ],
                (object)[
                    'name' => 'Cole Palmer',
                    'club_name' => 'Chelsea',
                    'position' => 'CAM',
                    'overall_rating' => 88,
                    'image_url' => asset('images/players/11.jpg'),
                ],
                (object)[
                    'name' => 'Phil Foden',
                    'club_name' => 'Man City',
                    'position' => 'LW',
                    'overall_rating' => 88,
                    'image_url' => asset('images/players/12.jpg'),
                ],
            ]);
        }
        $firstTvPlayer = $tvPlayers->first();
    @endphp
    <div id="hyst-tv-ad-widget" class="hyst-tv-container" style="display:none;" role="complementary" aria-label="England Matchday Fantasy XI Ad">
        
        <!-- TV Antennas -->
        <div class="hyst-tv-antenna-wrap">
            <div class="hyst-tv-antenna hyst-antenna-left"></div>
            <div class="hyst-tv-antenna hyst-antenna-right"></div>
        </div>

        <!-- TV Body / Frame -->
        <div class="hyst-tv-casing">
            
            <!-- TV Top Panel Controls & Close Button -->
            <div class="hyst-tv-top-bar">
                <div class="hyst-tv-power-led" title="Live Broadcast"></div>
                <div class="hyst-tv-brand-tag">HYST-TV &bull; CH-11</div>
                
                <!-- Close Button -->
                <button type="button" 
                        class="hyst-tv-close-btn" 
                        onclick="event.stopPropagation(); closeHystTvAd();" 
                        title="Close Ad" 
                        aria-label="Close Advertisement">
                    &times;
                </button>
            </div>

            <!-- TV Screen (Clickable Ad Link) -->
            <a href="{{ route('matchday.index') }}" class="hyst-tv-screen-link" title="Play Hyst Fantasy XI">
                <div class="hyst-tv-screen">
                    <!-- Glass Reflection Overlay -->
                    <div class="hyst-tv-glass-glare"></div>
                    <!-- CRT Scanlines -->
                    <div class="hyst-tv-scanlines"></div>

                    <!-- Screen Header: Live Badge & OVR -->
                    <div class="hyst-tv-screen-header">
                        <span class="hyst-tv-live-pill">
                            <span class="hyst-live-dot"></span> LIVE &bull; UK FEST
                        </span>
                        <span id="hyst-tv-ovr-pill" class="hyst-tv-ovr-pill">{{ $firstTvPlayer->overall_rating }} OVR</span>
                    </div>

                    <!-- Player Carousel Stage (Dynamic Admin CRUD Connected) -->
                    <div class="hyst-tv-player-stage">
                        @foreach($tvPlayers as $tIdx => $tp)
                            <div class="hyst-tv-slide {{ $tIdx === 0 ? 'active' : '' }}" 
                                 data-name="{{ $tp->name }}" 
                                 data-role="{{ $tp->club_name }} &bull; {{ $tp->position }}" 
                                 data-ovr="{{ $tp->overall_rating }} OVR">
                                <img src="{{ $tp->image_url }}" 
                                     alt="{{ $tp->name }}" 
                                     class="hyst-tv-player-img" 
                                     loading="lazy"
                                     onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($tp->name) }}&background=0F172A&color=FFF';">
                            </div>
                        @endforeach
                    </div>

                    <!-- Player Meta Caption -->
                    <div class="hyst-tv-player-meta">
                        <div id="hyst-tv-player-name" class="hyst-tv-name">{{ $firstTvPlayer->name }}</div>
                        <div id="hyst-tv-player-role" class="hyst-tv-role">{{ $firstTvPlayer->club_name }} &bull; {{ $firstTvPlayer->position }}</div>
                    </div>

                    <!-- Mini CTA Banner inside Screen -->
                    <div class="hyst-tv-cta-bar">
                        <div class="hyst-tv-cta-text">
                            <span>⚽ Unlock cards with food!</span>
                        </div>
                        <span class="hyst-tv-play-btn">Pick XI &rarr;</span>
                    </div>

                </div>
            </a>

            <!-- TV Bottom Speaker Bar & Dials -->
            <div class="hyst-tv-bottom-bar">
                <div class="hyst-tv-speakers">
                    <span></span><span></span><span></span><span></span>
                </div>
                <div class="hyst-tv-dials">
                    <div class="hyst-tv-dial"></div>
                    <div class="hyst-tv-dial"></div>
                </div>
            </div>

        </div>

        <!-- TV Stand Legs -->
        <div class="hyst-tv-feet">
            <div class="hyst-tv-foot hyst-foot-left"></div>
            <div class="hyst-tv-foot hyst-foot-right"></div>
        </div>

    </div>

    <style>
        /* ══════════════════════════════════════
           MINI TV AD WIDGET STYLES
        ══════════════════════════════════════ */
        .hyst-tv-container {
            position: fixed;
            bottom: 24px;
            left: 24px;
            z-index: 9999;
            width: 240px;
            font-family: 'Poppins', system-ui, -apple-system, sans-serif;
            user-select: none;
            animation: hystTvSpringIn 0.75s cubic-bezier(0.175, 0.885, 0.32, 1.275) both;
            filter: drop-shadow(0 18px 30px rgba(0, 0, 0, 0.45));
            transition: transform 0.25s ease, filter 0.25s ease;
        }

        .hyst-tv-container:hover {
            transform: translateY(-4px) scale(1.02);
            filter: drop-shadow(0 24px 38px rgba(194, 90, 42, 0.35));
        }

        /* Power-off dismissal animation */
        .hyst-tv-container.tv-powering-off {
            animation: hystTvPowerOff 0.45s cubic-bezier(0.4, 0, 1, 1) forwards !important;
            pointer-events: none;
        }

        @keyframes hystTvSpringIn {
            0% {
                opacity: 0;
                transform: translateY(120px) scale(0.6) rotate(-4deg);
            }
            70% {
                opacity: 1;
                transform: translateY(-8px) scale(1.04) rotate(1deg);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1) rotate(0deg);
            }
        }

        @keyframes hystTvPowerOff {
            0% {
                transform: scale(1);
                opacity: 1;
            }
            50% {
                transform: scaleX(1.1) scaleY(0.04);
                opacity: 0.9;
                filter: brightness(2.5);
            }
            100% {
                transform: scale(0);
                opacity: 0;
            }
        }

        /* Antennas */
        .hyst-tv-antenna-wrap {
            position: relative;
            height: 18px;
            width: 100%;
        }

        .hyst-tv-antenna {
            position: absolute;
            bottom: 0;
            width: 3px;
            height: 22px;
            background: linear-gradient(to top, #64748B, #CBD5E1);
            border-radius: 2px;
            transform-origin: bottom center;
        }

        .hyst-tv-antenna::after {
            content: '';
            position: absolute;
            top: -4px;
            left: -2.5px;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: radial-gradient(circle, #F1F5F9, #94A3B8);
            box-shadow: 0 0 4px rgba(255, 255, 255, 0.8);
        }

        .hyst-antenna-left {
            left: 36%;
            transform: rotate(-26deg);
        }

        .hyst-antenna-right {
            right: 36%;
            transform: rotate(26deg);
        }

        /* TV Outer Casing */
        .hyst-tv-casing {
            background: linear-gradient(155deg, #1E293B 0%, #0F172A 60%, #020617 100%);
            border: 3px solid #334155;
            border-radius: 18px;
            padding: 7px 8px 6px;
            box-shadow: inset 0 2px 3px rgba(255, 255, 255, 0.15),
                        inset 0 -3px 6px rgba(0, 0, 0, 0.8);
            position: relative;
        }

        /* Top Bar & Close */
        .hyst-tv-top-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 4px 5px;
        }

        .hyst-tv-power-led {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #EF4444;
            box-shadow: 0 0 6px #EF4444;
            animation: hystLedBlink 1.8s infinite;
        }

        @keyframes hystLedBlink {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.4; transform: scale(0.85); }
        }

        .hyst-tv-brand-tag {
            font-size: 8.5px;
            font-weight: 800;
            color: #94A3B8;
            letter-spacing: 0.8px;
            text-transform: uppercase;
        }

        .hyst-tv-close-btn {
            background: #334155;
            border: 1px solid #475569;
            color: #E2E8F0;
            width: 17px;
            height: 17px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            line-height: 1;
            cursor: pointer;
            padding: 0;
            transition: all 0.15s ease;
        }

        .hyst-tv-close-btn:hover {
            background: #DC2626;
            color: #fff;
            border-color: #EF4444;
            transform: scale(1.15) rotate(90deg);
        }

        /* TV Screen Link */
        .hyst-tv-screen-link {
            text-decoration: none;
            color: inherit;
            display: block;
        }

        /* Screen Surface */
        .hyst-tv-screen {
            position: relative;
            background: radial-gradient(circle at 50% 30%, #172554 0%, #0B132B 65%, #030712 100%);
            border-radius: 12px;
            border: 2px solid #1E293B;
            padding: 6px 8px;
            overflow: hidden;
            box-shadow: inset 0 0 16px rgba(0, 0, 0, 0.95);
        }

        /* Glass reflection */
        .hyst-tv-glass-glare {
            position: absolute;
            top: -40%;
            left: -20%;
            width: 140%;
            height: 100%;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.15) 0%, rgba(255, 255, 255, 0.02) 45%, transparent 60%);
            transform: rotate(-18deg);
            pointer-events: none;
            z-index: 5;
        }

        /* CRT Scanlines */
        .hyst-tv-scanlines {
            position: absolute;
            inset: 0;
            background: repeating-linear-gradient(
                0deg,
                rgba(0, 0, 0, 0.14) 0px,
                rgba(0, 0, 0, 0.14) 1px,
                transparent 1px,
                transparent 3px
            );
            pointer-events: none;
            z-index: 6;
        }

        /* Screen Header */
        .hyst-tv-screen-header {
            position: relative;
            z-index: 7;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2px;
        }

        .hyst-tv-live-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: rgba(0, 0, 0, 0.55);
            border: 1px solid rgba(239, 68, 68, 0.5);
            padding: 1px 5px;
            border-radius: 6px;
            font-size: 8px;
            font-weight: 800;
            color: #F87171;
            letter-spacing: 0.3px;
        }

        .hyst-live-dot {
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: #EF4444;
            animation: hystLedBlink 1s infinite;
        }

        .hyst-tv-ovr-pill {
            background: linear-gradient(135deg, #F59E0B, #D97706);
            color: #0F172A;
            font-size: 8.5px;
            font-weight: 900;
            padding: 1px 5px;
            border-radius: 6px;
            box-shadow: 0 1px 4px rgba(245, 158, 11, 0.4);
        }

        /* Player Carousel Stage */
        .hyst-tv-player-stage {
            position: relative;
            z-index: 4;
            height: 88px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 2px 0;
        }

        .hyst-tv-slide {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transform: scale(0.88) translateY(8px);
            transition: opacity 0.45s ease, transform 0.45s cubic-bezier(0.16, 1, 0.3, 1);
            pointer-events: none;
        }

        .hyst-tv-slide.active {
            opacity: 1;
            transform: scale(1) translateY(0);
            pointer-events: auto;
        }

        .hyst-tv-player-img {
            max-height: 86px;
            width: auto;
            object-fit: contain;
            filter: drop-shadow(0 6px 10px rgba(0, 0, 0, 0.75));
        }

        /* Player Meta */
        .hyst-tv-player-meta {
            position: relative;
            z-index: 7;
            text-align: center;
            background: rgba(15, 23, 42, 0.7);
            border-radius: 6px;
            padding: 2px 4px;
            margin-bottom: 5px;
        }

        .hyst-tv-name {
            font-size: 11px;
            font-weight: 800;
            color: #FFFFFF;
            line-height: 1.2;
            letter-spacing: -0.2px;
        }

        .hyst-tv-role {
            font-size: 9px;
            font-weight: 600;
            color: #FBBF24;
            line-height: 1.1;
        }

        /* Inside-screen CTA */
        .hyst-tv-cta-bar {
            position: relative;
            z-index: 7;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(0, 0, 0, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 7px;
            padding: 3px 6px;
            gap: 4px;
        }

        .hyst-tv-cta-text {
            font-size: 8px;
            color: #E2E8F0;
            font-weight: 700;
            line-height: 1.1;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .hyst-tv-play-btn {
            background: linear-gradient(135deg, #C25A2A 0%, #E06530 100%);
            color: #FFFFFF;
            font-size: 8.5px;
            font-weight: 800;
            padding: 2px 6px;
            border-radius: 5px;
            letter-spacing: 0.2px;
            box-shadow: 0 1px 4px rgba(194, 90, 42, 0.5);
            flex-shrink: 0;
            transition: all 0.2s ease;
        }

        .hyst-tv-screen-link:hover .hyst-tv-play-btn {
            background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);
            color: #0F172A;
            transform: scale(1.05);
        }

        /* TV Bottom Grille & Dials */
        .hyst-tv-bottom-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 5px 6px 1px;
        }

        .hyst-tv-speakers {
            display: flex;
            gap: 3px;
        }

        .hyst-tv-speakers span {
            width: 14px;
            height: 2.5px;
            background: #334155;
            border-radius: 1px;
        }

        .hyst-tv-dials {
            display: flex;
            gap: 4px;
        }

        .hyst-tv-dial {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: radial-gradient(circle, #94A3B8, #475569);
            box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.5);
        }

        /* TV Feet */
        .hyst-tv-feet {
            display: flex;
            justify-content: space-between;
            padding: 0 24px;
        }

        .hyst-tv-foot {
            width: 14px;
            height: 5px;
            background: #0F172A;
            border-bottom: 2px solid #020617;
            border-radius: 0 0 3px 3px;
        }

        .hyst-foot-left { transform: skewX(12deg); }
        .hyst-foot-right { transform: skewX(-12deg); }

        /* Responsive Mobile Rules */
        @media (max-width: 640px) {
            .hyst-tv-container {
                left: 14px;
                bottom: 74px; /* Sits cleanly above mobile navigation bars */
                width: 210px;
            }
            .hyst-tv-player-stage {
                height: 78px;
            }
            .hyst-tv-player-img {
                max-height: 76px;
            }
        }
    </style>

    <script>
        (function() {
            var tvWidget = document.getElementById('hyst-tv-ad-widget');
            if (!tvWidget) return;

            // Check if dismissed previously in this session
            if (sessionStorage.getItem('hyst_tv_ad_closed') === '1') {
                return;
            }

            // Display TV after gentle entrance delay (1.8s)
            setTimeout(function() {
                if (sessionStorage.getItem('hyst_tv_ad_closed') !== '1') {
                    tvWidget.style.display = 'block';
                }
            }, 1800);

            // Slides Carousel Rotation
            var slides = tvWidget.querySelectorAll('.hyst-tv-slide');
            var nameEl = document.getElementById('hyst-tv-player-name');
            var roleEl = document.getElementById('hyst-tv-player-role');
            var ovrEl = document.getElementById('hyst-tv-ovr-pill');
            var currentIdx = 0;

            if (slides.length > 1) {
                setInterval(function() {
                    if (tvWidget.style.display === 'none' || tvWidget.classList.contains('tv-powering-off')) return;
                    
                    slides[currentIdx].classList.remove('active');
                    currentIdx = (currentIdx + 1) % slides.length;
                    var nextSlide = slides[currentIdx];
                    nextSlide.classList.add('active');

                    if (nameEl) nameEl.textContent = nextSlide.getAttribute('data-name');
                    if (roleEl) roleEl.innerHTML = nextSlide.getAttribute('data-role');
                    if (ovrEl) ovrEl.textContent = nextSlide.getAttribute('data-ovr');
                }, 3200);
            }
        })();

        function closeHystTvAd() {
            var tvWidget = document.getElementById('hyst-tv-ad-widget');
            if (!tvWidget) return;

            // Play CRT power-off animation
            tvWidget.classList.add('tv-powering-off');
            sessionStorage.setItem('hyst_tv_ad_closed', '1');

            setTimeout(function() {
                tvWidget.style.display = 'none';
            }, 450);
        }
    </script>
    --}}

@endsection
