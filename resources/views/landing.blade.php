@extends('layouts.app')

@section('title', 'MetaScout: Land of Dawn - Rekomendasi Draft Pick Mobile Legends')
@section('custom_motion', true)

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/lenis@1.3.30/dist/lenis.css">
<style>
    /* Ensure sticky positioning works cleanly across ancestors; keep main unclipped so mobile full-bleed works */
    html,
    body,
    #landingFlowRoot,
    #annualMapFaqDeck {
        overflow-x: clip !important;
    }

    .gsap-word-wrap {
        display: inline-block;
        overflow: hidden;
        vertical-align: bottom;
        padding-bottom: 0.09em;
        margin-bottom: -0.09em;
    }
    .gsap-word {
        display: inline-block;
        will-change: transform, opacity;
    }
    svg.rough-annotation {
        mix-blend-mode: multiply;
    }
    #landingHeroSection.hero-intro-pending [data-gsap-words="hero"],
    #landingHeroSection.hero-intro-pending [data-gsap-hero-item],
    #landingHeroSection.hero-intro-pending #rough-draft-pick {
        opacity: 0;
    }

    /* Mobile (< lg): Sticky Bottom Sheet Overlap | Desktop (lg+): 175vh Sticky Scroll Track */
    .annual-map-track {
        display: contents;
    }
    .annual-map-sticky-stage {
        position: sticky;
        top: 0;
        z-index: 10;
        width: 100%;
        min-height: 82vh;
        min-height: 82svh;
        overflow: hidden;
        background-color: #0B0D13;
    }
    @media (min-width: 1024px) {
        .annual-map-track {
            display: block;
            position: relative;
            z-index: 10;
            width: 100%;
            height: 175vh;
        }
        .annual-map-sticky-stage {
            height: 100vh;
            min-height: 100vh;
        }
    }

    /* Giant Half-Circle Orbital Wheel (Right Edge) */
    #mapOrbitStage {
        --orbit-radius: 106px;
    }
    @media (min-width: 640px) {
        #mapOrbitStage {
            --orbit-radius: 145px;
        }
    }
    @media (min-width: 1024px) {
        #mapOrbitStage {
            --orbit-radius: min(285px, 34vh);
        }
    }
    @keyframes mapOrbitSpin {
        from { transform: rotate(0deg); }
        to   { transform: rotate(360deg); }
    }
    @keyframes mapOrbitCounterSpin {
        from { transform: rotate(0deg); }
        to   { transform: rotate(-360deg); }
    }
    #mapOrbitSpinner {
        animation: mapOrbitSpin 32s linear infinite;
        will-change: transform;
    }
    .map-orbit-node {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        transform: rotate(var(--orbit-angle)) translateY(calc(-1 * var(--orbit-radius))) rotate(calc(-1 * var(--orbit-angle)));
    }
    .map-orbit-upright {
        transform: translate(-50%, -50%);
    }
    .map-orbit-counter {
        animation: mapOrbitCounterSpin 32s linear infinite;
        will-change: transform;
    }

    /* Circle Reveal Overlay (Desktop lg+) & Opsi 3 FAQ Surface (#161D31 Elevated Slate Indigo) */
    #mapCircleSweepLayer {
        position: absolute;
        inset: 0;
        pointer-events: none;
        z-index: 20;
        background-color: #161D31;
        -webkit-clip-path: circle(0vmax at 100% 50%);
        clip-path: circle(0vmax at 100% 50%);
        will-change: clip-path;
    }
    #faq-section.faq-slate-surface {
        background-color: #161D31 !important;
        color: #F8FAFC !important;
        position: relative;
        z-index: 20;
        width: 100%;
        margin-top: 0;
        opacity: 1;
        transform: none;
        pointer-events: auto;
    }
    @media (min-width: 1024px) {
        #faq-section.faq-slate-surface {
            z-index: 30;
            margin-top: -88vh;
            will-change: opacity, transform;
        }
    }
    .faq-heading-ink {
        color: #F8FAFC !important;
    }
    .faq-rail-track-slate {
        background-color: rgba(255, 255, 255, 0.12);
    }
    .faq-rail-fill-crimson {
        background: linear-gradient(180deg, #F43F5E 0%, #9F1239 100%);
    }
    .faq-rail-dot-slate {
        width: 11px;
        height: 11px;
        border-radius: 9999px;
        background-color: #161D31;
        border: 2px solid rgba(255, 255, 255, 0.30);
        transition: background-color 280ms ease, border-color 280ms ease, box-shadow 320ms ease, transform 320ms cubic-bezier(0.22, 1, 0.36, 1);
    }
    .faq-rail-dot-slate.is-dot-lit {
        background-color: #F43F5E;
        border-color: rgba(253, 164, 175, 0.85);
        box-shadow: 0 0 14px rgba(244, 63, 94, 0.72);
        transform: scale(1.24);
    }
    .faq-row-slate {
        border-bottom: 1px solid rgba(255, 255, 255, 0.12);
    }
    .faq-q-ink {
        color: #F8FAFC !important;
        transition: color 200ms ease;
    }
    .faq-toggle-btn:hover .faq-q-ink {
        color: #FB7185 !important;
    }
    .faq-a-ink {
        color: #CBD5E1 !important;
    }
    .faq-plus-slate {
        color: rgba(203, 213, 225, 0.72) !important;
        transition: transform 280ms cubic-bezier(0.22, 1, 0.36, 1), color 220ms ease;
    }
    .faq-item-row.is-open .faq-plus-slate {
        transform: rotate(45deg);
        color: #F43F5E !important;
    }
    #absenDuluSection {
        background: linear-gradient(180deg, #161D31 0%, #101627 24%, #0B0D13 68%);
    }
    .faq-answer-panel {
        display: grid;
        grid-template-rows: 0fr;
        opacity: 0;
        transition: grid-template-rows 340ms cubic-bezier(0.22, 1, 0.36, 1), opacity 240ms ease;
    }
    .faq-item-row.is-open .faq-answer-panel {
        grid-template-rows: 1fr;
        opacity: 1;
    }
    .faq-answer-inner {
        overflow: hidden;
    }

    /* ABSEN DULU: 6/8 Flush iPhone Mockup + Manual Scroll + 3-Lane Background Stream */
    .iphone-tilt-chassis {
        transition: transform 340ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 340ms ease;
        will-change: transform;
    }
    .absen-chat-mask {
        -webkit-mask-image: linear-gradient(to bottom, transparent 0%, #000 15%, #000 100%);
        mask-image: linear-gradient(to bottom, transparent 0%, #000 15%, #000 100%);
    }
    .absen-chat-scroll {
        scrollbar-width: none;
        -ms-overflow-style: none;
    }
    .absen-chat-scroll::-webkit-scrollbar {
        display: none;
    }
    .absen-bg-mask {
        -webkit-mask-image: linear-gradient(to right, transparent 0%, #000 8%, #000 92%, transparent 100%);
        mask-image: linear-gradient(to right, transparent 0%, #000 8%, #000 92%, transparent 100%);
    }
    @keyframes absenMarqueeRight {
        0%   { transform: translate3d(-50%, 0, 0); }
        100% { transform: translate3d(0%, 0, 0); }
    }
    @keyframes absenMarqueeLeft {
        0%   { transform: translate3d(0%, 0, 0); }
        100% { transform: translate3d(-50%, 0, 0); }
    }
    .absen-marquee-track {
        display: flex;
        width: max-content;
        will-change: transform;
    }
    .absen-marquee-right {
        animation: absenMarqueeRight var(--marquee-duration, 44s) linear infinite;
    }
    .absen-marquee-left {
        animation: absenMarqueeLeft var(--marquee-duration, 44s) linear infinite;
    }
    .absen-marquee-row:hover .absen-marquee-track {
        animation-play-state: paused;
    }
    .absen-bg-bubble {
        position: absolute;
        width: 280px;
        opacity: 0.38;
        background: rgba(18, 25, 44, 0.72);
        border: 1px solid rgba(255, 255, 255, 0.14);
        will-change: transform;
    }
    @media (min-width: 1024px) {
        .absen-bg-bubble {
            width: 310px;
            opacity: 0.60;
        }
    }
    .absen-bg-bubble.is-user-bg {
        background: rgba(112, 11, 26, 0.48);
        border-color: rgba(251, 113, 133, 0.42);
    }
    @keyframes chatBubblePopIn {
        0%   { opacity: 0; transform: translate3d(0, 14px, 0) scale(0.95); }
        70%  { opacity: 1; transform: translate3d(0, -2px, 0) scale(1.01); }
        100% { opacity: 1; transform: translate3d(0, 0, 0) scale(1); }
    }
    .chat-bubble-enter {
        animation: chatBubblePopIn 420ms cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }
    @keyframes typingBounce {
        0%, 60%, 100% { transform: translateY(0); opacity: 0.45; }
        30%           { transform: translateY(-3.5px); opacity: 1; }
    }
    .absen-typing-dot {
        width: 5px;
        height: 5px;
        border-radius: 9999px;
        background-color: #FB7185;
        animation: typingBounce 1.15s ease-in-out infinite;
    }
    .absen-typing-dot:nth-child(2) { animation-delay: 0.16s; }
    .absen-typing-dot:nth-child(3) { animation-delay: 0.32s; }

    @media (prefers-reduced-motion: reduce) {
        #mapOrbitSpinner,
        .map-orbit-counter,
        .absen-typing-dot,
        .absen-marquee-track {
            animation: none !important;
        }
        #mapCircleSweepLayer {
            -webkit-clip-path: circle(125vmax at 100% 50%) !important;
            clip-path: circle(125vmax at 100% 50%) !important;
        }
        #faq-section.faq-slate-surface {
            margin-top: 0 !important;
            opacity: 1 !important;
            transform: none !important;
            pointer-events: auto !important;
        }
    }

    /* Full-bleed edge-to-edge on mobile (< lg) across px-3 and sm:px-6 body paddings */
    @media (max-width: 639px) {
        #landingFlowRoot {
            margin-left: -0.75rem;
            margin-right: -0.75rem;
            width: calc(100% + 1.5rem);
        }
        #landingFlowRoot .landing-seamless-card {
            border-radius: 0 !important;
            border-left-width: 0 !important;
            border-right-width: 0 !important;
            border-top-width: 0 !important;
            box-shadow: none !important;
        }
    }
    @media (min-width: 640px) and (max-width: 1023px) {
        #landingFlowRoot {
            margin-left: -1.5rem;
            margin-right: -1.5rem;
            width: calc(100% + 3rem);
        }
        #landingFlowRoot .landing-seamless-card {
            border-radius: 0 !important;
            border-left-width: 0 !important;
            border-right-width: 0 !important;
            border-top-width: 0 !important;
            box-shadow: none !important;
        }
    }
</style>
@endpush

@section('content')
<!-- LANDING CINEMATIC INTRO OVERLAY ("D" -> per-letter slide "Draft Pick" -> FLIP shrink to Hero Heading) -->
<div id="landingDraftIntroOverlay"
     aria-hidden="true"
     class="fixed inset-0 z-[9990] flex items-center justify-center overflow-hidden select-none pointer-events-none"
     style="display: none;">
    <div id="landingIntroBgLayer" class="absolute inset-0 bg-[#0B0D13]" style="will-change: opacity;">
        <img src="/images/backgrounds/landing-hero-bg.jpg"
             alt=""
             class="w-full h-full object-cover object-center"
             style="filter: brightness(0.42) contrast(1.08) saturate(1.05);">
        <div class="absolute inset-0 bg-[#0B0D13]/62"></div>
        <div class="absolute inset-0" style="background: radial-gradient(circle at 50% 50%, rgba(159, 18, 57, 0.28) 0%, rgba(11, 13, 19, 0.52) 60%, rgba(11, 13, 19, 0.90) 100%);"></div>
    </div>

    <div id="landingIntroWord"
         class="relative z-10 inline-flex items-baseline justify-center whitespace-nowrap font-black tracking-tight text-4xl sm:text-6xl md:text-7xl lg:text-8xl leading-[1.15] text-[#FFE4E6] drop-shadow-[0_10px_36px_rgba(159,18,57,0.55)]"
         style="will-change: transform, opacity;">
        <span id="landingIntroLetterD" class="inline-block text-[#FB7185]" style="will-change: transform, opacity;">D</span><span class="landing-intro-char-wrap" style="display:inline-flex; overflow:hidden; width:0px; opacity:0; vertical-align:bottom;"><span class="landing-intro-char" style="display:inline-block;">r</span></span><span class="landing-intro-char-wrap" style="display:inline-flex; overflow:hidden; width:0px; opacity:0; vertical-align:bottom;"><span class="landing-intro-char" style="display:inline-block;">a</span></span><span class="landing-intro-char-wrap" style="display:inline-flex; overflow:hidden; width:0px; opacity:0; vertical-align:bottom;"><span class="landing-intro-char" style="display:inline-block;">f</span></span><span class="landing-intro-char-wrap" style="display:inline-flex; overflow:hidden; width:0px; opacity:0; vertical-align:bottom;"><span class="landing-intro-char" style="display:inline-block;">t</span></span><span class="landing-intro-char-wrap" style="display:inline-flex; overflow:hidden; width:0px; opacity:0; vertical-align:bottom;"><span class="landing-intro-char" style="display:inline-block;">&nbsp;</span></span><span class="landing-intro-char-wrap" style="display:inline-flex; overflow:hidden; width:0px; opacity:0; vertical-align:bottom;"><span class="landing-intro-char text-white" style="display:inline-block;">P</span></span><span class="landing-intro-char-wrap" style="display:inline-flex; overflow:hidden; width:0px; opacity:0; vertical-align:bottom;"><span class="landing-intro-char text-white" style="display:inline-block;">i</span></span><span class="landing-intro-char-wrap" style="display:inline-flex; overflow:hidden; width:0px; opacity:0; vertical-align:bottom;"><span class="landing-intro-char text-white" style="display:inline-block;">c</span></span><span class="landing-intro-char-wrap" style="display:inline-flex; overflow:hidden; width:0px; opacity:0; vertical-align:bottom;"><span class="landing-intro-char text-white" style="display:inline-block;">k</span></span>
    </div>
</div>

<div id="landingFlowRoot" class="py-0 sm:py-2" style="overflow-x: clip;">

    <!-- 1. HERO SECTION BANNER -->
    <section id="landingHeroSection" class="card-custom landing-seamless-card landing-hero-surface min-h-[390px] sm:min-h-[calc(100vh-4rem)] pt-20 pb-8 px-5 sm:p-10 md:px-14 md:py-16 relative overflow-hidden bg-[#0B0D13] border border-[#F3E8E8] flex flex-col justify-center">
        <!-- Mobile Top-Left Brand Header (< lg, sejajar dengan floating burger kanan atas) -->
        <a href="{{ route('landing') }}"
           class="lg:hidden absolute top-4 left-4 z-20 inline-flex items-center gap-2 h-11 group"
           aria-label="MetaScout Beranda">
            <span class="w-7 h-7 rounded-lg bg-gradient-to-b from-[#E11D48] to-[#9F1239] text-white border border-white/20 flex items-center justify-center font-black text-[11px] shadow-[0_4px_12px_rgba(225,29,72,0.35)] flex-shrink-0">M</span>
            <span class="font-bold text-sm tracking-wider text-white group-hover:text-rose-200 transition-colors uppercase leading-none">METASCOUT</span>
        </a>
        <div class="absolute inset-0 z-0 pointer-events-none">
            <img src="/images/backgrounds/landing-hero-bg.jpg"
                 alt=""
                 class="w-full h-full object-cover object-center"
                 style="filter: brightness(0.46) contrast(1.08) saturate(1.04);">
        </div>
        <div class="landing-hero-veil absolute inset-0 z-[1] bg-gradient-to-r from-[#0B0D13]/90 via-[#0B0D13]/65 to-[#0B0D13]/30 pointer-events-none"></div>
        <div class="absolute inset-0 z-[1] pointer-events-none" style="background: radial-gradient(circle at 50% 48%, rgba(159, 18, 57, 0.22) 0%, transparent 62%), linear-gradient(180deg, rgba(11, 13, 19, 0.20) 0%, rgba(11, 13, 19, 0.10) 60%, #0B0D13 100%);"></div>

        <div class="relative z-10 max-w-4xl space-y-6 py-4">
            <div class="space-y-3">
                <h1 data-gsap-words="hero" class="text-3xl sm:text-4xl md:text-5xl font-black text-[#18181B] tracking-tight leading-[1.15]">
                    Rekomendasi <span id="rough-draft-pick" class="text-[#700B1A] inline-block px-1 whitespace-nowrap">Draft Pick</span> Mobile Legends
                </h1>
                <p data-gsap-hero-item class="text-xs sm:text-sm md:text-base text-gray-600 font-medium leading-relaxed max-w-3xl">
                    Susun komposisi tim berbasis Draft DNA dari 9 tim yang terdaftar di MPL ID
                </p>
            </div>

            <div data-gsap-hero-item class="flex items-center gap-3 flex-wrap pt-2">
                <a href="{{ route('draft.recommendation') }}"
                   class="bg-[#700B1A] hover:bg-[#550713] text-white px-6 py-3.5 rounded-2xl text-xs sm:text-sm font-extrabold uppercase tracking-wider flex items-center gap-2.5 transition-all hover:scale-[1.02] active:scale-[0.98] shadow-md shadow-[#700B1A]/20">
                    <span>Mulai Draft</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"></path>
                    </svg>
                </a>

                <a href="{{ route('login') }}"
                   class="bg-[#FAF8F8] hover:bg-[#FCECEE] text-gray-700 hover:text-[#700B1A] border border-[#F3E8E8] px-4 py-3.5 rounded-2xl text-xs sm:text-sm font-extrabold uppercase tracking-wider flex items-center gap-1.5 transition-all hover:scale-[1.02] active:scale-[0.98]">
                    <span class="w-1.5 h-1.5 bg-[#700B1A] rounded-full"></span>
                    <span>Admin</span>
                </a>
            </div>
        </div>
        </div>
    </section>
    <script>
        (function () {
            var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            var overlay = document.getElementById('landingDraftIntroOverlay');
            var hero = document.getElementById('landingHeroSection');
            if (!reduce && overlay) {
                if (hero) hero.classList.add('hero-intro-pending');
                overlay.style.display = 'flex';
                window.__landingIntroActive = true;
                window.setTimeout(function () {
                    if (overlay && overlay.style.display !== 'none' && !window.__landingIntroRunning) {
                        overlay.style.display = 'none';
                        if (hero) hero.classList.remove('hero-intro-pending');
                        window.__landingIntroActive = false;
                    }
                }, 4200);
            }
        })();
    </script>

    <!-- 2. SECTION: FITUR UTAMA (CLEAN EDITORIAL TYPOGRAPHY, ZERO BOX CONTAINERS) -->
    <section id="editorialFeaturesSection" class="px-5 sm:px-6 md:px-10 py-14 sm:py-24">
        <div class="max-w-5xl space-y-12">
            <div class="space-y-4">
                <h2 data-gsap-words="scroll" class="text-2xl sm:text-4xl md:text-[2.65rem] font-black text-white tracking-tight leading-[1.15]">
                    Susun draft lebih tepat dari data asli MPL ID.
                </h2>
                <p data-gsap-text-line class="text-sm sm:text-base text-gray-400 font-medium leading-relaxed max-w-2xl">
                    Mulai dari simulasi Draft DNA tim pro sampai statistik hero di tiap map&mdash;semuanya diolah langsung dari data pertandingan MPL ID S18.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-10">
                <div data-gsap-text-line class="border-t border-white/10 pt-5 space-y-2.5">
                    <div class="text-[11px] font-black tracking-widest text-[#FB7185] uppercase">01</div>
                    <h3 class="text-base sm:text-lg font-extrabold text-white tracking-tight">Rekomendasi Draft Pick</h3>
                    <p class="text-xs sm:text-sm text-gray-400 leading-relaxed">
                        Rekomendasi hero secara real-time berdasarkan Draft DNA tim pro, sinergi tim, counter lawan, dan kondisi map aktif.
                    </p>
                    <a href="{{ route('draft.recommendation') }}" class="inline-flex items-center gap-1.5 pt-1 text-xs font-extrabold uppercase tracking-wider text-[#FDA4AF] hover:text-white transition-colors">
                        <span>MULAI DRAFT</span>
                        <span>&rarr;</span>
                    </a>
                </div>

                <div data-gsap-text-line class="border-t border-white/10 pt-5 space-y-2.5">
                    <div class="text-[11px] font-black tracking-widest text-[#FB7185] uppercase">02</div>
                    <h3 class="text-base sm:text-lg font-extrabold text-white tracking-tight">Statistik Hero &amp; Map</h3>
                    <p class="text-xs sm:text-sm text-gray-400 leading-relaxed">
                        Cek Win Rate, Pick Rate, Ban Rate, serta performa spesifik tiap hero di 4 map aktif sepanjang musim.
                    </p>
                    <a href="{{ route('hero.statistics') }}" class="inline-flex items-center gap-1.5 pt-1 text-xs font-extrabold uppercase tracking-wider text-[#FDA4AF] hover:text-white transition-colors">
                        <span>LIHAT STATISTIK</span>
                        <span>&rarr;</span>
                    </a>
                </div>

                <div data-gsap-text-line class="border-t border-white/10 pt-5 space-y-2.5">
                    <div class="text-[11px] font-black tracking-widest text-[#FB7185] uppercase">03</div>
                    <h3 class="text-base sm:text-lg font-extrabold text-white tracking-tight">Dataset Match MPL ID</h3>
                    <p class="text-xs sm:text-sm text-gray-400 leading-relaxed">
                        Telusuri riwayat pertandingan asli Regular Season dan Playoffs MPL ID S18 yang bersumber dari Liquipedia.
                    </p>
                    <a href="{{ route('matches') }}" class="inline-flex items-center gap-1.5 pt-1 text-xs font-extrabold uppercase tracking-wider text-[#FDA4AF] hover:text-white transition-colors">
                        <span>BUKA DATA MATCH</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>
        </div>
        </div>
    </section>

    <!-- 3. SECTION: ANNUAL MAP CHANGES -> MOBILE STICKY BOTTOM SHEET OVERLAP / DESKTOP CIRCLE REVEAL TO FAQ -->
    @php
        $orbGlowMap = [
            'flying cloud'    => 'border-sky-400/80 shadow-[0_0_30px_rgba(56,189,248,0.45)]',
            'healing turtle'  => 'border-emerald-400/80 shadow-[0_0_30px_rgba(52,211,153,0.45)]',
            'revealing wisps' => 'border-purple-400/80 shadow-[0_0_30px_rgba(192,132,252,0.45)]',
            'golden turret'   => 'border-amber-400/85 shadow-[0_0_30px_rgba(251,191,36,0.50)]',
        ];
    @endphp
    <div id="annualMapFaqDeck" class="relative w-full" style="overflow-x: clip;">
        <div id="annual-map-track" class="annual-map-track w-full h-auto min-h-[82svh] lg:h-[175vh]">
            <section id="annualMapSection" class="annual-map-sticky-stage sticky top-0 z-10 w-full bg-[#0B0D13] flex items-start pt-14 sm:pt-16 lg:pt-0 lg:items-center">
                <div class="w-full px-5 sm:px-6 md:px-10 relative z-10 flex flex-col lg:block">

                    <!-- Left Column: Bold 2-Line Display Heading + Exact Description -->
                    <div class="max-w-[230px] sm:max-w-[360px] lg:max-w-[440px] space-y-4 sm:space-y-5 relative z-10">
                        <h2 data-gsap-words="scroll" class="text-3xl sm:text-5xl lg:text-6xl font-black text-white tracking-tight uppercase leading-[0.95]">
                            ANNUAL MAP <br>CHANGES
                        </h2>
                        <p data-gsap-text-line class="text-xs sm:text-base text-gray-400 font-medium leading-relaxed">
                            Feature that brings diverse in-game battlefield effects to the default map
                        </p>
                    </div>
                </div>

                <!-- Giant Right-Edge Half-Circle Orbit Wheel (Center fixed at right: 0, top: 50% on mobile & desktop) -->
                <div id="mapOrbitStage"
                     class="pointer-events-none absolute right-0 top-1/2 translate-x-1/2 -translate-y-1/2 w-[310px] h-[310px] sm:w-[400px] sm:h-[400px] lg:w-[min(740px,88vh)] lg:h-[min(740px,88vh)] flex items-center justify-center z-10">
                    <div class="absolute inset-0 rounded-full border border-white/[0.08]"></div>
                    <div class="absolute inset-[11%] rounded-full border border-dashed border-white/15"></div>

                    <!-- Minimal Center Ambient Glow (Visual Transition Origin) -->
                    <div id="mapOrbitCore"
                         class="w-[100px] h-[100px] sm:w-[130px] sm:h-[130px] lg:w-[220px] lg:h-[220px] rounded-full bg-[#131828]/85 border border-[#FB7185]/35 shadow-[0_0_90px_rgba(159,18,57,0.48)]"></div>

                    <!-- Continuous Rotating Ring of 4 Upright Map Orbs (0, 90, 180, 270 deg) -->
                    <div id="mapOrbitSpinner" class="absolute inset-0">
                        @foreach($activeMaps as $idx => $mapItem)
                            @php
                                $mKey = strtolower(trim($mapItem['name'] ?? ''));
                                $haloClass = $orbGlowMap[$mKey] ?? 'border-[#FB7185]/75 shadow-[0_0_28px_rgba(251,113,133,0.45)]';
                            @endphp
                            <div class="map-orbit-node" style="--orbit-angle: {{ $idx * 90 }}deg;">
                                <div class="map-orbit-upright">
                                    <div class="map-orbit-counter map-orb-hit pointer-events-auto flex flex-col items-center group cursor-pointer">
                                        <div class="w-[68px] h-[68px] sm:w-[86px] sm:h-[86px] lg:w-[120px] lg:h-[120px] rounded-full overflow-hidden border-2 {{ $haloClass }} bg-[#131620] transition-transform duration-300 group-hover:scale-105">
                                            <img src="{{ $mapItem['image'] }}"
                                                 alt="{{ $mapItem['name'] }}"
                                                 class="w-full h-full object-cover">
                                        </div>
                                        <span class="mt-2 text-[9px] sm:text-[10px] lg:text-xs font-extrabold tracking-wide text-white whitespace-nowrap bg-[#0B0D13]/90 px-2 sm:px-2.5 py-0.5 rounded-full border border-white/15 shadow-sm">
                                            {{ $mapItem['name'] }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Contrasting Circle Reveal Overlay (#161D31 matches FAQ Section 100%, Desktop lg+ ONLY) -->
                <div id="mapCircleSweepLayer" class="hidden lg:block" aria-hidden="true"></div>
            </section>
        </div>

        <!-- 4. SECTION: FAQ (OPSI 3 #161D31 FULL-BLEED + MOBILE IOS BOTTOM SHEET + DESKTOP CIRCLE OVERLAP) -->
        @php
            $faqItems = [
                [
                    'q' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit?',
                    'a' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer nec odio. Praesent libero. Sed cursus ante dapibus diam. Sed nisi. Nulla quis sem at nibh elementum imperdiet.',
                ],
                [
                    'q' => 'Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua?',
                    'a' => 'Duis sagittis ipsum. Praesent mauris. Fusce nec tellus sed augue semper porta. Mauris massa. Vestibulum lacinia arcu eget nulla.',
                ],
                [
                    'q' => 'Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris?',
                    'a' => 'Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Curabitur sodales ligula in libero. Sed dignissim lacinia nunc.',
                ],
                [
                    'q' => 'Duis aute irure dolor in reprehenderit in voluptate velit esse?',
                    'a' => 'Curabitur tortor. Pellentesque nibh. Aenean quam. In scelerisque sem at dolor. Maecenas mattis. Sed convallis tristique sem.',
                ],
                [
                    'q' => 'Excepteur sint occaecat cupidatat non proident, sunt in culpa?',
                    'a' => 'Proin ut ligula vel nunc egestas porttitor. Morbi lectus risus, iaculis vel, suscipit quis, luctus non, massa. Fusce ac turpis quis ligula lacinia aliquet.',
                ],
            ];
        @endphp
        <section id="faq-section" class="faq-slate-surface relative z-20 lg:z-30 w-full mt-0 lg:-mt-[88vh] rounded-t-[30px] lg:rounded-none border-t border-white/15 lg:border-t-0 shadow-[0_-24px_60px_rgba(0,0,0,0.75)] lg:shadow-none pt-5 pb-16 sm:pt-7 sm:pb-24 lg:py-24">
            <div class="w-full px-5 sm:px-8 md:px-12">
                <!-- Mobile iOS Sheet Grabber Pill -->
                <div class="w-11 h-1 rounded-full bg-white/20 mx-auto mb-6 lg:hidden" aria-hidden="true"></div>

                <div class="max-w-4xl">
                <h2 data-gsap-words="scroll" class="faq-heading-ink text-2xl sm:text-4xl font-black tracking-tight uppercase mb-10">
                    FAQ
                </h2>

                <div id="faqTimelineList" class="relative pl-8 sm:pl-12">
                    <!-- Vertical Progress Rail Track -->
                    <div class="faq-rail-track-slate absolute left-2 sm:left-3.5 top-3 bottom-4 w-[2px] rounded-full overflow-hidden">
                        <div id="faqProgressFill"
                             class="faq-rail-fill-crimson w-full h-full origin-top"
                             style="transform: scaleY(0);"></div>
                    </div>

                    @foreach($faqItems as $idx => $faq)
                        <div data-faq-item
                             data-faq-index="{{ $idx }}"
                             class="faq-item-row faq-row-slate {{ $idx === 0 ? 'is-open' : '' }} relative py-5">
                            <!-- Timeline Dot -->
                            <span class="faq-rail-dot-slate {{ $idx === 0 ? 'is-dot-lit' : '' }} absolute -left-[29px] sm:-left-[39px] top-6 z-10 block"></span>

                            <button type="button"
                                    class="faq-toggle-btn w-full flex items-center justify-between gap-4 text-left cursor-pointer"
                                    aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}">
                                <span class="faq-q-ink text-sm sm:text-base font-bold">
                                    {{ $faq['q'] }}
                                </span>
                                <span class="faq-plus-slate text-xl font-light leading-none flex-shrink-0">+</span>
                            </button>

                            <div class="faq-answer-panel">
                                <div class="faq-answer-inner">
                                    <p class="faq-a-ink text-slate-300 pt-3 pr-6 text-xs sm:text-sm font-medium leading-relaxed">
                                        {{ $faq['a'] }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            </div>
        </section>
    </div>

    <!-- 5. SECTION: ABSEN DULU (2-COLUMN: LIQUID GLASS INPUT + IPHONE LIVE CHAT MOCKUP) -->
    @php
        $seedChats = [
            ['author' => 'Ilham', 'role' => 'Proplayer', 'quote' => 'aku telat gk bang', 'time' => 'Baru saja', 'isUser' => false],
        ];

        $dbChats = $coachReviews->map(fn ($r) => [
            'id'     => (int) $r->id,
            'author' => $r->reviewer_name,
            'role'   => $r->reviewer_role ?: 'Player',
            'quote'  => $r->quote,
            'time'   => $r->created_at ? $r->created_at->diffForHumans(null, true) . ' lalu' : 'Baru saja',
            'isUser' => false,
        ])->values()->all();

        $initialChatFeed = !empty($dbChats)
            ? $dbChats
            : $seedChats;

        $initialAttendanceCount = count($initialChatFeed);
    @endphp
    <section id="absenDuluSection" class="w-full relative z-20 overflow-hidden pt-16 sm:pt-20 pb-16 lg:pb-0">
        <div class="relative z-10 px-5 sm:px-6 md:px-10 max-w-6xl mx-auto mb-6 lg:mb-7">
            <h2 data-gsap-words="scroll" class="text-3xl sm:text-4xl font-black text-white tracking-tight uppercase">
                ABSEN DULU
            </h2>
        </div>

        <!-- Desktop 2-Row Opposite Slow Marquee (Above Form & iPhone) -->
        <div id="absenDesktopMarqueeWrap" class="hidden lg:block relative z-10 w-full mb-10 absen-bg-mask select-none">
            <div class="absen-marquee-row overflow-hidden py-1.5">
                <div id="absenMarqueeTop" class="absen-marquee-track absen-marquee-right gap-4"></div>
            </div>
            <div class="absen-marquee-row overflow-hidden py-1.5 mt-2">
                <div id="absenMarqueeBottom" class="absen-marquee-track absen-marquee-left gap-4"></div>
            </div>
        </div>

        <div class="relative">
            <!-- Floating 3-Lane Background Chat Layer (Behind Form & iPhone) -->
            <div id="absenBgStreamLayer" aria-hidden="true" class="absen-bg-mask absolute inset-0 z-0 pointer-events-none overflow-hidden"></div>

            <div class="relative z-10 px-5 sm:px-6 md:px-10 max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-y-8 lg:gap-x-20 lg:gap-y-0">

            <!-- Form Input Card: Order 2 on mobile (below iPhone), Left col on desktop -->
            <div class="order-2 lg:order-none lg:col-span-5 lg:col-start-1 lg:row-start-1 lg:self-start lg:pb-20">
                <div class="rounded-3xl bg-[#131724]/82 backdrop-blur-xl border border-white/[0.12] p-6 sm:p-7 shadow-[0_24px_60px_-20px_rgba(0,0,0,0.75)]">
                    @if(session('review_success'))
                        <div class="mb-4 px-3.5 py-2.5 rounded-xl bg-emerald-500/15 border border-emerald-400/30 text-xs font-semibold text-emerald-300">
                            {{ session('review_success') }}
                        </div>
                    @endif

                    @if($errors->has('reviewer_name') || $errors->has('reviewer_role') || $errors->has('quote'))
                        <div class="mb-4 px-3.5 py-2.5 rounded-xl bg-rose-500/15 border border-rose-400/30 text-xs font-semibold text-rose-300 space-y-1">
                            @foreach($errors->all() as $err)
                                <p>{{ $err }}</p>
                            @endforeach
                        </div>
                    @endif

                    <div id="absenAjaxAlert" class="hidden mb-4 px-3.5 py-2.5 rounded-xl text-xs font-semibold"></div>

                    <form id="absenDuluForm" action="{{ route('reviews.store', [], false) }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label for="reviewer_name" class="block text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1.5">
                                Nama <span class="text-[#FB7185]">*</span>
                            </label>
                            <input id="reviewer_name"
                                   type="text"
                                   name="reviewer_name"
                                   value="{{ old('reviewer_name') }}"
                                   required
                                   maxlength="80"
                                   placeholder="Contoh: Ilham"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-[#0B0D13]/90 border border-[#262D40] text-sm text-white placeholder-gray-500 focus:outline-none focus:border-[#FB7185] transition-colors">
                        </div>

                        <div>
                            <label for="reviewer_role" class="block text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1.5">
                                Peran
                            </label>
                            <input id="reviewer_role"
                                   type="text"
                                   name="reviewer_role"
                                   value="{{ old('reviewer_role') }}"
                                   maxlength="60"
                                   placeholder="Contoh: Proplayer, Coach, Player"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-[#0B0D13]/90 border border-[#262D40] text-sm text-white placeholder-gray-500 focus:outline-none focus:border-[#FB7185] transition-colors">
                        </div>

                        <div>
                            <label for="review_quote" class="block text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1.5">
                                Pesan / Masukan <span class="text-[#FB7185]">*</span>
                            </label>
                            <textarea id="review_quote"
                                      name="quote"
                                      rows="4"
                                      required
                                      minlength="2"
                                      maxlength="360"
                                      placeholder="Tulis kesan, saran, atau absen di sini..."
                                      class="w-full px-3.5 py-2.5 rounded-xl bg-[#0B0D13]/90 border border-[#262D40] text-sm text-white placeholder-gray-500 focus:outline-none focus:border-[#FB7185] transition-colors resize-none">{{ old('quote') }}</textarea>
                        </div>

                        <div class="pt-1">
                            <button id="absenSubmitBtn"
                                    type="submit"
                                    class="w-full bg-[#700B1A] hover:bg-[#550713] text-white px-6 py-3.5 rounded-xl text-xs font-extrabold uppercase tracking-wider transition-all hover:scale-[1.01] active:scale-[0.99] shadow-lg shadow-[#700B1A]/25 cursor-pointer flex items-center justify-center gap-2">
                                <span>Kirim &amp; Absen</span>
                            </button>
                            <div id="absenSubmitFeedback" role="status" aria-live="polite" class="hidden mt-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold"></div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Mockup Frame iPhone ("List yang Udah Absen"): Order 1 on mobile (above Form), Right col on desktop -->
            <div class="order-1 lg:order-none lg:col-span-7 lg:col-start-6 lg:row-start-1 lg:self-end flex justify-center lg:justify-end">
                <div class="w-full max-w-[360px] sm:max-w-[395px] lg:max-w-[405px] relative">
                    <!-- Decorative Hardware Side Buttons -->
                    <span aria-hidden="true" class="hidden sm:block absolute -left-[3px] top-24 w-[3px] h-6 rounded-l bg-[#2B334B]"></span>
                    <span aria-hidden="true" class="hidden sm:block absolute -left-[3px] top-36 w-[3px] h-11 rounded-l bg-[#2B334B]"></span>
                    <span aria-hidden="true" class="hidden sm:block absolute -left-[3px] top-52 w-[3px] h-11 rounded-l bg-[#2B334B]"></span>
                    <span aria-hidden="true" class="hidden sm:block absolute -right-[3px] top-40 w-[3px] h-14 rounded-r bg-[#2B334B]"></span>

                    <!-- Dark Titanium & Glass iPhone 6/8 Flush Outer Frame (extended bottom bezel avoids lift gap on hover) -->
                    <div id="iphoneDeviceFrame"
                         class="iphone-tilt-chassis rounded-[44px] lg:rounded-t-[48px] lg:rounded-b-none lg:border-b-0 bg-[#161B29] p-2.5 sm:p-3 lg:pb-7 lg:-mb-4 border border-white/15 shadow-[0_32px_80px_-22px_rgba(0,0,0,0.88),0_0_55px_-18px_rgba(159,18,57,0.38)] lg:hover:-translate-y-1.5">

                        <!-- Inner OLED Screen (~550px desktop height) -->
                        <div class="rounded-[35px] lg:rounded-t-[38px] lg:rounded-b-none bg-[#0B0D13] border border-white/10 lg:border-b-0 overflow-hidden flex flex-col">

                            <!-- iOS Status Bar + Dynamic Island -->
                            <div class="px-5 pt-3 pb-2 flex items-center justify-between text-[11px] font-bold text-gray-200 select-none flex-shrink-0">
                                <span id="iphoneStatusClock" class="tracking-tight w-10">09:41</span>
                                <!-- Dynamic Island -->
                                <div class="w-24 sm:w-28 h-6 rounded-full bg-black border border-white/10 flex items-center justify-end px-2.5 shadow-inner">
                                    <span class="w-2 h-2 rounded-full bg-[#1C2235] border border-white/10"></span>
                                </div>
                                <!-- Minimal Signal / Battery -->
                                <div class="flex items-center gap-1.5 w-10 justify-end text-gray-300">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor">
                                        <rect x="2" y="15" width="3" height="5" rx="1"></rect>
                                        <rect x="7" y="11" width="3" height="9" rx="1"></rect>
                                        <rect x="12" y="7" width="3" height="13" rx="1"></rect>
                                        <rect x="17" y="4" width="3" height="16" rx="1" opacity="0.45"></rect>
                                    </svg>
                                    <svg class="w-4 h-3.5" viewBox="0 0 26 14" fill="none" stroke="currentColor" stroke-width="1.6">
                                        <rect x="1" y="2" width="20" height="10" rx="2.5"></rect>
                                        <rect x="3" y="4" width="14" height="6" rx="1" fill="currentColor" stroke="none"></rect>
                                        <path d="M23 5v4" stroke-linecap="round"></path>
                                    </svg>
                                </div>
                            </div>

                            <!-- Chat Header Inside Phone -->
                            <div class="px-4 py-2.5 bg-[#121623]/95 border-y border-white/10 flex items-center justify-between gap-2 flex-shrink-0">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse flex-shrink-0"></span>
                                        <span class="text-xs font-extrabold text-white truncate">List yang Udah Absen</span>
                                    </div>
                                    <div class="text-[10px] font-semibold text-gray-400 pl-4">
                                        <span id="absenCountNumber">{{ $initialAttendanceCount }}</span> hadir
                                    </div>
                                </div>

                                <button id="absenToggleStreamBtn"
                                        type="button"
                                        class="px-2.5 py-1 rounded-full bg-[#1C2132] hover:bg-[#252C42] border border-white/[0.12] text-[10px] font-bold text-gray-200 flex items-center gap-1 transition-colors cursor-pointer flex-shrink-0">
                                    <svg id="absenPauseIcon" class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M6 4.75A.75.75 0 016.75 4h1.5a.75.75 0 01.75.75v10.5a.75.75 0 01-.75.75h-1.5a.75.75 0 01-.75-.75V4.75zm5.25 0A.75.75 0 0112 4h1.5a.75.75 0 01.75.75v10.5a.75.75 0 01-.75.75H12a.75.75 0 01-.75-.75V4.75z"/>
                                    </svg>
                                    <svg id="absenPlayIcon" class="w-3 h-3 hidden" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M6.3 3.64A1 1 0 005 4.5v11a1 1 0 001.52.85l9-5.5a1 1 0 000-1.7l-9-5.5a1 1 0 00-.22-.01z"/>
                                    </svg>
                                    <span id="absenToggleLabel">Pause</span>
                                </button>
                            </div>

                            <!-- Live Chat Stream Area (Scrollable when Hover/Paused + Auto-scroll Bottom) -->
                            <div id="absenChatViewport"
                                 class="absen-chat-scroll absen-chat-mask h-[360px] sm:h-[400px] lg:h-[425px] overflow-y-auto px-3.5 pt-8 pb-3">
                                <div id="absenChatStack" class="flex flex-col justify-end min-h-full gap-2.5"></div>
                            </div>

                            <!-- Real-Time Typing Indicator Strip (Always Full Visible) -->
                            <div id="absenTypingBar" class="h-10 px-4 bg-[#0E121D] border-t border-white/[0.08] flex items-center gap-2 text-[11px] font-medium text-gray-400 flex-shrink-0">
                                <span id="absenTypingDots" class="inline-flex items-center gap-1 opacity-0 transition-opacity duration-200">
                                    <span class="absen-typing-dot"></span>
                                    <span class="absen-typing-dot"></span>
                                    <span class="absen-typing-dot"></span>
                                </span>
                                <span id="absenTypingText" class="truncate text-gray-400">Menunggu peserta baru...</span>
                            </div>

                            <!-- Mobile Home Pill (Hidden on flush desktop bottom) -->
                            <div class="py-2 bg-[#0B0D13] flex justify-center lg:hidden">
                                <span class="w-24 h-1 rounded-full bg-white/25"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        </div>
    </section>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/rough-notation@0.5.1/lib/rough-notation.iife.js"></script>
<script src="https://unpkg.com/lenis@1.3.30/dist/lenis.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Hover slowdown for orbiting map orbs (smooth Web Animations API playbackRate)
    const orbitSpinner = document.getElementById('mapOrbitSpinner');
    const orbitCounterItems = Array.from(document.querySelectorAll('.map-orbit-counter'));
    const orbHits = Array.from(document.querySelectorAll('.map-orb-hit'));
    if (orbitSpinner && orbHits.length) {
        const setOrbitRate = (rate) => {
            if (typeof orbitSpinner.getAnimations === 'function') {
                orbitSpinner.getAnimations().forEach((anim) => { anim.playbackRate = rate; });
            }
            orbitCounterItems.forEach((el) => {
                if (typeof el.getAnimations === 'function') {
                    el.getAnimations().forEach((anim) => { anim.playbackRate = rate; });
                }
            });
        };
        orbHits.forEach((orb) => {
            orb.addEventListener('mouseenter', () => setOrbitRate(0.22));
            orb.addEventListener('mouseleave', () => setOrbitRate(1));
        });
    }

    // FAQ Accordion Interaction
    const faqRows = Array.from(document.querySelectorAll('#faqTimelineList .faq-item-row'));
    faqRows.forEach((row) => {
        const btn = row.querySelector('.faq-toggle-btn');
        if (!btn) return;
        btn.addEventListener('click', () => {
            const opening = !row.classList.contains('is-open');
            faqRows.forEach((r) => {
                r.classList.remove('is-open');
                r.querySelector('.faq-toggle-btn')?.setAttribute('aria-expanded', 'false');
            });
            if (opening) {
                row.classList.add('is-open');
                btn.setAttribute('aria-expanded', 'true');
            }
            if (typeof ScrollTrigger !== 'undefined') {
                window.setTimeout(() => ScrollTrigger.refresh(), 360);
            }
        });
    });

    // Smooth Circle Reveal (#161D31), FAQ Overlap Reveal (-88vh), & FAQ Scroll-Progress Rail with Safari rAF Lerp
    const mapTrack = document.getElementById('annual-map-track');
    const mapStage = document.getElementById('annualMapSection');
    const sweepLayer = document.getElementById('mapCircleSweepLayer');
    const faqSection = document.getElementById('faq-section');
    const faqList = document.getElementById('faqTimelineList');
    const faqProgressFill = document.getElementById('faqProgressFill');
    const faqDots = Array.from(document.querySelectorAll('#faqTimelineList .faq-rail-dot-slate'));

    const easeInOutCubic = (t) => (t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2);

    let faqRowsRevealed = false;
    const revealFaqRows = () => {
        if (faqRowsRevealed || !faqRows.length) return;
        faqRowsRevealed = true;
        if (typeof gsap !== 'undefined') {
            gsap.to(faqRows, {
                y: 0,
                opacity: 1,
                duration: 0.56,
                stagger: 0.12,
                ease: 'power2.out',
                clearProps: 'transform',
            });
        } else {
            faqRows.forEach((row) => {
                row.style.opacity = '1';
                row.style.transform = 'none';
            });
        }
    };

    const detectScrollContainer = (el) => {
        let node = el ? el.parentElement : null;
        while (node && node !== document.documentElement && node !== document.body) {
            const style = window.getComputedStyle(node);
            const oy = style.overflowY;
            if ((oy === 'auto' || oy === 'scroll') && node.scrollHeight > node.clientHeight + 2) {
                return node;
            }
            node = node.parentElement;
        }
        return window;
    };

    const isDesktopLg = () => window.innerWidth >= 1024;

    const computeMapTargetProgress = () => {
        if (!isDesktopLg() || !mapTrack || !mapStage) return 1;
        const trackRect = mapTrack.getBoundingClientRect();
        const span = Math.max(1, mapTrack.offsetHeight - mapStage.offsetHeight);
        return Math.max(0, Math.min(1, -trackRect.top / span));
    };

    const applyCircleAndFaqState = (p) => {
        if (prefersReducedMotion) return;

        if (isDesktopLg()) {
            // A. Circle Reveal Overlay (Desktop lg+ ONLY: p = 0.08 .. 0.72 -> 0vmax .. 125vmax at 100% 50%)
            if (sweepLayer) {
                let radiusVmax = 0;
                if (p > 0.08) {
                    const t = Math.min(1, (p - 0.08) / 0.64);
                    radiusVmax = easeInOutCubic(t) * 125;
                }
                const clipVal = 'circle(' + radiusVmax.toFixed(3) + 'vmax at 100% 50%)';
                sweepLayer.style.clipPath = clipVal;
                sweepLayer.style.webkitClipPath = clipVal;
            }

            // B. FAQ Section Smooth Arrival Overlapping Track (Desktop lg+ ONLY: -88vh)
            if (faqSection) {
                if (p < 0.65) {
                    faqSection.style.opacity = '0';
                    faqSection.style.transform = 'translate3d(0, 28px, 0)';
                    faqSection.style.pointerEvents = 'none';
                } else if (p < 0.92) {
                    const ft = (p - 0.65) / 0.27;
                    const yPx = (1 - ft) * 28;
                    faqSection.style.opacity = ft.toFixed(3);
                    faqSection.style.transform = 'translate3d(0, ' + yPx.toFixed(2) + 'px, 0)';
                    faqSection.style.pointerEvents = p >= 0.70 ? 'auto' : 'none';
                } else {
                    faqSection.style.opacity = '1';
                    faqSection.style.transform = 'translate3d(0, 0, 0)';
                    faqSection.style.pointerEvents = 'auto';
                }
                if (p >= 0.68) {
                    revealFaqRows();
                }
            }
        } else {
            // Mobile (< 1024px): Disable circle reveal & keep #faq-section opacity:1, transform:none, pointer-events:auto
            if (sweepLayer && (sweepLayer.style.clipPath || sweepLayer.style.webkitClipPath)) {
                sweepLayer.style.clipPath = '';
                sweepLayer.style.webkitClipPath = '';
            }
            if (faqSection && (faqSection.style.opacity || faqSection.style.transform || faqSection.style.pointerEvents)) {
                faqSection.style.opacity = '';
                faqSection.style.transform = '';
                faqSection.style.pointerEvents = '';
            }
            if (!faqRowsRevealed && faqList) {
                const listRect = faqList.getBoundingClientRect();
                const vh = window.innerHeight || document.documentElement.clientHeight;
                if (listRect.top <= vh * 0.92) {
                    revealFaqRows();
                }
            }
        }

        // C. FAQ Vertical Scroll-Progress Line + Glowing Dots
        if (faqList && faqProgressFill && faqDots.length) {
            const faqRect = faqList.getBoundingClientRect();
            const vh = window.innerHeight || document.documentElement.clientHeight;
            const startY = vh * 0.74;
            const endY = vh * 0.30;
            const totalTravel = Math.max(1, (faqRect.height + startY) - endY);
            const fp = Math.max(0, Math.min(1, (startY - faqRect.top) / totalTravel));

            faqProgressFill.style.transform = 'scaleY(' + fp.toFixed(3) + ')';
            const maxIdx = Math.max(1, faqDots.length - 1);
            faqDots.forEach((dot, idx) => {
                const threshold = idx === 0 ? 0 : (idx / maxIdx) * 0.90;
                dot.classList.toggle('is-dot-lit', fp >= threshold);
            });
        }
    };

    let currentP = computeMapTargetProgress();
    let targetP = currentP;
    let circleRafId = null;

    const tickCircleLerp = () => {
        targetP = computeMapTargetProgress();
        const diff = targetP - currentP;
        if (Math.abs(diff) < 0.0005) {
            currentP = targetP;
            applyCircleAndFaqState(currentP);
            circleRafId = null;
            return;
        }
        currentP += diff * 0.14;
        applyCircleAndFaqState(currentP);
        circleRafId = requestAnimationFrame(tickCircleLerp);
    };

    const scheduleScrollUpdate = () => {
        if (!circleRafId) {
            circleRafId = requestAnimationFrame(tickCircleLerp);
        }
    };

    if (!prefersReducedMotion && faqRows.length) {
        if (isDesktopLg()) {
            if (currentP < 0.68) {
                faqRows.forEach((r) => {
                    r.style.opacity = '0';
                    r.style.transform = 'translate3d(0, 22px, 0)';
                });
            } else {
                faqRowsRevealed = true;
            }
        } else {
            faqRows.forEach((r) => {
                r.style.opacity = '0';
                r.style.transform = 'translate3d(0, 22px, 0)';
            });
            if ('IntersectionObserver' in window && faqList) {
                const faqObserver = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            revealFaqRows();
                            faqObserver.disconnect();
                        }
                    });
                }, { threshold: 0.08 });
                faqObserver.observe(faqList);
            } else {
                revealFaqRows();
            }
        }
    }

    const detectedContainer = detectScrollContainer(mapTrack || faqList);
    window.addEventListener('scroll', scheduleScrollUpdate, { passive: true });
    window.addEventListener('resize', () => {
        currentP = computeMapTargetProgress();
        applyCircleAndFaqState(currentP);
        scheduleScrollUpdate();
    }, { passive: true });
    if (detectedContainer && detectedContainer !== window) {
        detectedContainer.addEventListener('scroll', scheduleScrollUpdate, { passive: true });
    }
    applyCircleAndFaqState(currentP);

    if (prefersReducedMotion) return;

    // 1. LENIS SMOOTH SCROLL + SYNC
    let lenis = null;
    if (typeof Lenis !== 'undefined') {
        lenis = new Lenis({
            duration: 1.15,
            easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
            smoothWheel: true,
            wheelMultiplier: 0.95,
            touchMultiplier: 1.4,
        });

        window.__metaScoutLenis = lenis;
        lenis.on('scroll', scheduleScrollUpdate);

        if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
            lenis.on('scroll', ScrollTrigger.update);
            gsap.ticker.add((time) => {
                lenis.raf(time * 1000);
            });
            gsap.ticker.lagSmoothing(0);
        } else {
            const rafLoop = (time) => {
                lenis.raf(time);
                requestAnimationFrame(rafLoop);
            };
            requestAnimationFrame(rafLoop);
        }
    }

    if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') return;
    gsap.registerPlugin(ScrollTrigger);

    // 2. HERO WORD SPLIT + STAGE 1->3 KINETIC INTRO
    function splitHeadingIntoWords(root) {
        const words = [];

        function processNode(node, parentEl) {
            if (node.nodeType === Node.TEXT_NODE) {
                const tokens = node.textContent.split(/(\s+)/);
                const frag = document.createDocumentFragment();

                tokens.forEach((token) => {
                    if (!token) return;
                    if (/^\s+$/.test(token)) {
                        frag.appendChild(document.createTextNode(' '));
                    } else {
                        const mask = document.createElement('span');
                        mask.className = 'gsap-word-wrap';
                        const inner = document.createElement('span');
                        inner.className = 'gsap-word';
                        inner.textContent = token;
                        mask.appendChild(inner);
                        frag.appendChild(mask);
                        words.push(inner);
                    }
                });

                parentEl.replaceChild(frag, node);
            } else if (node.nodeType === Node.ELEMENT_NODE) {
                if (node.id === 'rough-draft-pick') return;
                Array.from(node.childNodes).forEach((child) => processNode(child, node));
            }
        }

        Array.from(root.childNodes).forEach((child) => processNode(child, root));
        return words;
    }

    let heroWordNodes = [];
    let showDraftPickRoughNotation = () => {};
    const heroSection = document.getElementById('landingHeroSection');
    const heroItems = document.querySelectorAll('[data-gsap-hero-item]');
    const introOverlay = document.getElementById('landingDraftIntroOverlay');

    const dismissLandingIntroFallback = () => {
        if (heroSection) heroSection.classList.remove('hero-intro-pending');
        if (introOverlay) introOverlay.style.display = 'none';
        const target = document.getElementById('rough-draft-pick');
        if (target) gsap.set(target, { opacity: 1 });
        if (heroWordNodes.length) {
            gsap.set(heroWordNodes, { yPercent: 0, opacity: 1 });
        }
        if (heroItems.length) {
            gsap.set(heroItems, { y: 0, opacity: 1 });
        }
        window.__landingIntroActive = false;
        window.__landingIntroRunning = false;
        showDraftPickRoughNotation();
    };

    document.querySelectorAll('[data-gsap-words]').forEach((heading) => {
        const mode = heading.dataset.gsapWords;
        const wordNodes = splitHeadingIntoWords(heading);
        if (!wordNodes.length) return;

        gsap.set(wordNodes, {
            yPercent: 100,
            opacity: 0,
        });

        const animConfig = {
            yPercent: 0,
            opacity: 1,
            duration: 0.65,
            stagger: 0.048,
            ease: 'power3.out',
            clearProps: 'transform,willChange',
        };

        if (mode === 'hero') {
            heroWordNodes = wordNodes;

            let roughAnnotation = null;
            const renderDraftPickRoughNotation = (animateDraw) => {
                const target = document.getElementById('rough-draft-pick');
                if (!target || typeof RoughNotation === 'undefined') return;
                if (roughAnnotation) {
                    roughAnnotation.remove();
                    roughAnnotation = null;
                }
                const isDark = document.documentElement.classList.contains('theme-dark');
                roughAnnotation = RoughNotation.annotate(target, {
                    type: 'highlight',
                    color: isDark ? '#9F1239' : 'rgba(248, 180, 189, 0.58)',
                    animate: animateDraw,
                    animationDuration: 680,
                    padding: [2, 8],
                    iterations: 2,
                });
                roughAnnotation.show();
            };

            let roughShown = false;
            showDraftPickRoughNotation = () => {
                if (roughShown) return;
                roughShown = true;
                requestAnimationFrame(() => renderDraftPickRoughNotation(true));
            };

            window.addEventListener('metascout:theme-change', () => {
                if (roughShown) {
                    requestAnimationFrame(() => renderDraftPickRoughNotation(true));
                }
            });

            if (!window.__landingIntroActive) {
                if (heroSection) heroSection.classList.remove('hero-intro-pending');
                gsap.to(wordNodes, {
                    ...animConfig,
                    delay: 0.06,
                    onComplete: showDraftPickRoughNotation,
                });
            }
        } else {
            gsap.to(wordNodes, {
                ...animConfig,
                scrollTrigger: {
                    trigger: heading,
                    start: 'top 86%',
                    once: true,
                },
            });
        }
    });

    if (heroItems.length) {
        if (!window.__landingIntroActive) {
            gsap.from(heroItems, {
                y: 16,
                opacity: 0,
                duration: 0.55,
                stagger: 0.08,
                delay: 0.12,
                ease: 'power2.out',
                clearProps: 'transform',
            });
        } else {
            gsap.set(heroItems, { y: 16, opacity: 0 });
        }
    }

    if (window.__landingIntroActive && introOverlay) {
        window.__landingIntroRunning = true;
        const introBg = document.getElementById('landingIntroBgLayer');
        const introWord = document.getElementById('landingIntroWord');
        const letterD = document.getElementById('landingIntroLetterD');
        const charWraps = Array.from(introWord ? introWord.querySelectorAll('.landing-intro-char-wrap') : []);
        const chars = Array.from(introWord ? introWord.querySelectorAll('.landing-intro-char') : []);
        const draftPickTarget = document.getElementById('rough-draft-pick');

        const startIntroSequence = () => {
            if (!introWord || !letterD || !draftPickTarget) {
                dismissLandingIntroFallback();
                return;
            }

            const charWidths = chars.map((ch) => {
                const prevW = ch.parentElement.style.width;
                ch.parentElement.style.width = 'auto';
                const w = ch.getBoundingClientRect().width;
                ch.parentElement.style.width = prevW;
                return Math.ceil(w);
            });

            gsap.set(letterD, { opacity: 0, scale: 0.72, y: 10, force3D: true });
            gsap.set(chars, { xPercent: -105, force3D: true });
            gsap.set(draftPickTarget, { opacity: 0 });

            const tl = gsap.timeline();

            tl.to(letterD, {
                opacity: 1,
                scale: 1,
                y: 0,
                duration: 0.30,
                ease: 'back.out(1.7)',
            });

            charWraps.forEach((wrap, idx) => {
                const ch = chars[idx];
                const tPos = 0.24 + (idx * 0.052);
                tl.to(wrap, {
                    width: charWidths[idx],
                    opacity: 1,
                    duration: 0.26,
                    ease: 'power3.out',
                }, tPos);
                tl.to(ch, {
                    xPercent: 0,
                    duration: 0.28,
                    ease: 'power3.out',
                }, tPos);
            });

            const flyAt = 0.24 + (charWraps.length * 0.052) + 0.32;

            tl.call(() => {
                const fromRect = introWord.getBoundingClientRect();
                const toRect = draftPickTarget.getBoundingClientRect();
                const cs = window.getComputedStyle(draftPickTarget);
                const padLeft = parseFloat(cs.paddingLeft) || 0;
                const padRight = parseFloat(cs.paddingRight) || 0;
                const toInnerWidth = Math.max(1, toRect.width - padLeft - padRight);

                const dx = (toRect.left + padLeft + (toInnerWidth / 2)) - (fromRect.left + (fromRect.width / 2));
                const dy = (toRect.top + (toRect.height / 2)) - (fromRect.top + (fromRect.height / 2));
                const targetScale = Math.max(0.24, Math.min(0.98, toInnerWidth / Math.max(1, fromRect.width)));

                if (heroSection) heroSection.classList.remove('hero-intro-pending');

                const flightTl = gsap.timeline();
                flightTl.to(introWord, {
                    x: dx,
                    y: dy,
                    scale: targetScale,
                    duration: 0.78,
                    ease: 'power3.inOut',
                    force3D: true,
                }, 0);

                if (introBg) {
                    flightTl.to(introBg, {
                        opacity: 0,
                        duration: 0.80,
                        ease: 'power2.inOut',
                    }, 0.06);
                }

                if (heroWordNodes.length) {
                    flightTl.to(heroWordNodes, {
                        yPercent: 0,
                        opacity: 1,
                        duration: 0.56,
                        stagger: 0.05,
                        ease: 'power3.out',
                        clearProps: 'transform,willChange',
                    }, 0.40);
                }

                if (heroItems.length) {
                    flightTl.to(heroItems, {
                        y: 0,
                        opacity: 1,
                        duration: 0.54,
                        stagger: 0.08,
                        ease: 'power2.out',
                        clearProps: 'transform',
                    }, 0.48);
                }

                flightTl.to(draftPickTarget, {
                    opacity: 1,
                    duration: 0.16,
                    ease: 'none',
                }, 0.66);

                flightTl.to(introWord, {
                    opacity: 0,
                    duration: 0.16,
                    ease: 'none',
                }, 0.68);

                flightTl.call(() => {
                    showDraftPickRoughNotation();
                }, null, 0.80);

                flightTl.call(() => {
                    introOverlay.style.display = 'none';
                    window.__landingIntroActive = false;
                    window.__landingIntroRunning = false;
                }, null, 0.92);
            }, null, flyAt);
        };

        if (document.fonts && document.fonts.ready) {
            let started = false;
            const kick = () => {
                if (started) return;
                started = true;
                requestAnimationFrame(startIntroSequence);
            };
            document.fonts.ready.then(kick);
            window.setTimeout(kick, 400);
        } else {
            requestAnimationFrame(startIntroSequence);
        }
    }

    // 3. PER-TEXT CLEAN STAGGER REVEAL (NO BOXES)
    const textLines = Array.from(document.querySelectorAll('[data-gsap-text-line]'));
    if (textLines.length) {
        gsap.set(textLines, { y: 20, opacity: 0 });
        ScrollTrigger.batch(textLines, {
            start: 'top 88%',
            once: true,
            onEnter: (batch) => {
                gsap.to(batch, {
                    y: 0,
                    opacity: 1,
                    duration: 0.68,
                    stagger: 0.10,
                    ease: 'power3.out',
                    clearProps: 'transform',
                });
            },
        });
    }

    if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(() => {
            ScrollTrigger.refresh();
            scheduleScrollUpdate();
        });
    }

    // 5. ABSEN DULU: LIVE CHAT IPHONE FEED + SYNCED 3-LANE BACKGROUND STREAM + TYPING INDICATOR + AJAX SUBMIT
    const initialFeed = @json($initialChatFeed);
    const chatViewport = document.getElementById('absenChatViewport');
    const chatStack = document.getElementById('absenChatStack');
    const bgStreamLayer = document.getElementById('absenBgStreamLayer');
    const iphoneFrame = document.getElementById('iphoneDeviceFrame');
    const toggleBtn = document.getElementById('absenToggleStreamBtn');
    const pauseIcon = document.getElementById('absenPauseIcon');
    const playIcon = document.getElementById('absenPlayIcon');
    const toggleLabel = document.getElementById('absenToggleLabel');
    const countEl = document.getElementById('absenCountNumber');
    const typingDots = document.getElementById('absenTypingDots');
    const typingText = document.getElementById('absenTypingText');
    const statusClock = document.getElementById('iphoneStatusClock');

    const absenForm = document.getElementById('absenDuluForm');
    const nameInput = document.getElementById('reviewer_name');
    const roleInput = document.getElementById('reviewer_role');
    const quoteInput = document.getElementById('review_quote');
    const submitBtn = document.getElementById('absenSubmitBtn');
    const ajaxAlert = document.getElementById('absenAjaxAlert');
    const submitFeedback = document.getElementById('absenSubmitFeedback');

    if (statusClock) {
        const updateClock = () => {
            const now = new Date();
            const hh = String(now.getHours()).padStart(2, '0');
            const mm = String(now.getMinutes()).padStart(2, '0');
            statusClock.textContent = hh + ':' + mm;
        };
        updateClock();
        window.setInterval(updateClock, 30000);
    }

    if (chatViewport && chatStack && Array.isArray(initialFeed) && initialFeed.length) {
        const feedPool = initialFeed.slice();
        const knownReviewIds = new Set(
            feedPool.map((item) => Number(item.id || 0)).filter((id) => id > 0)
        );
        let latestReviewId = knownReviewIds.size ? Math.max(...knownReviewIds) : 0;
        let isPollingInFlight = false;
        const itemBuffer = [];
        let nextIndex = 0;
        let attendanceCount = feedPool.length;
        let isHovered = false;
        let isPaused = false;
        let isUserTyping = false;
        let userTypingTimer = null;
        let bgLaneCursor = 0;

        const getInitials = (name) => {
            const parts = String(name || '').trim().split(/\s+/).filter(Boolean);
            if (!parts.length) return 'MS';
            return parts.slice(0, 2).map((p) => p.charAt(0).toUpperCase()).join('');
        };

        const createBubbleNode = (item, isBgMode = false) => {
            const isUser = Boolean(item.isUser);
            const wrap = document.createElement('div');
            if (isBgMode) {
                wrap.className = 'absen-bg-bubble rounded-2xl px-3.5 py-2.5 shadow-lg ' + (isUser ? 'is-user-bg' : '');
            } else {
                wrap.className = 'chat-bubble-enter rounded-2xl px-3.5 py-2.5 border transition-colors ' + (
                    isUser
                        ? 'bg-[#700B1A]/35 border-[#FB7185]/45 shadow-[0_6px_18px_-6px_rgba(159,18,57,0.45)]'
                        : 'bg-[#141826]/90 border-white/10'
                );
            }

            const topRow = document.createElement('div');
            topRow.className = 'flex items-center justify-between gap-2 mb-1';

            const leftMeta = document.createElement('div');
            leftMeta.className = 'flex items-center gap-2 min-w-0';

            const avatar = document.createElement('span');
            avatar.className = 'w-6 h-6 rounded-full flex items-center justify-center text-[10px] font-black flex-shrink-0 ' + (
                isUser
                    ? 'bg-[#9F1239] text-white border border-[#FB7185]/60'
                    : 'bg-[#1E2538] text-[#FDA4AF] border border-white/15'
            );
            avatar.textContent = getInitials(item.author);

            const authorSpan = document.createElement('span');
            authorSpan.className = 'text-[11px] font-extrabold text-white truncate';
            authorSpan.textContent = item.author || 'Anonim';

            const roleBadge = document.createElement('span');
            roleBadge.className = 'px-1.5 py-0.5 rounded-md text-[9px] font-bold uppercase tracking-wider flex-shrink-0 ' + (
                isUser
                    ? 'bg-[#9F1239]/50 text-[#FFE4E6] border border-[#FB7185]/35'
                    : 'bg-white/[0.08] text-gray-300 border border-white/10'
            );
            roleBadge.textContent = item.role || 'Player';

            leftMeta.appendChild(avatar);
            leftMeta.appendChild(authorSpan);
            leftMeta.appendChild(roleBadge);

            if (isUser) {
                const kamuBadge = document.createElement('span');
                kamuBadge.className = 'px-1.5 py-0.5 rounded-md bg-[#9F1239] text-white text-[9px] font-black tracking-wider uppercase flex-shrink-0';
                kamuBadge.textContent = 'KAMU';
                leftMeta.appendChild(kamuBadge);
            }

            topRow.appendChild(leftMeta);

            if (!isBgMode) {
                const timeSpan = document.createElement('span');
                timeSpan.className = 'text-[9px] font-medium text-gray-500 flex-shrink-0';
                timeSpan.textContent = item.time || 'Baru saja';
                topRow.appendChild(timeSpan);
            }

            const bodyP = document.createElement('p');
            bodyP.className = 'text-[11px] sm:text-xs text-gray-200 leading-relaxed break-words pl-8 ' + (isBgMode ? 'line-clamp-2' : '');
            bodyP.textContent = item.quote || '';

            wrap.appendChild(topRow);
            wrap.appendChild(bodyP);
            return wrap;
        };

        // Spawn bubble gliding horizontally across one of 3 distinct vertical background lanes
        const lanesTop = ['12%', '45%', '76%'];
        const spawnBgBubble = (item, initialFraction = 0) => {
            if (!bgStreamLayer || !item || prefersReducedMotion) return;
            const isMobile = window.innerWidth < 1024;
            const maxBgNodes = isMobile ? 2 : 7;
            if (bgStreamLayer.children.length >= maxBgNodes && initialFraction === 0) return;

            const laneIdx = bgLaneCursor % 3;
            bgLaneCursor += 1;

            const node = createBubbleNode(item, true);
            node.style.top = lanesTop[laneIdx];
            node.style.left = '0px';
            bgStreamLayer.appendChild(node);

            const layerWidth = bgStreamLayer.clientWidth || window.innerWidth;
            const cardWidth = isMobile ? 280 : 310;
            const goesRightToLeft = laneIdx !== 1;
            const startX = goesRightToLeft ? (layerWidth + 40) : (-cardWidth - 40);
            const endX = goesRightToLeft ? (-cardWidth - 40) : (layerWidth + 40);
            const durationMs = 15500 + (laneIdx * 2200);

            if (typeof node.animate === 'function') {
                const anim = node.animate(
                    [
                        { transform: 'translate3d(' + startX + 'px, 0, 0)' },
                        { transform: 'translate3d(' + endX + 'px, 0, 0)' },
                    ],
                    { duration: durationMs, easing: 'linear', fill: 'forwards' }
                );
                if (initialFraction > 0) {
                    anim.currentTime = durationMs * initialFraction;
                }
                if (isPaused) {
                    anim.pause();
                }
                anim.onfinish = () => node.remove();
            } else {
                node.remove();
            }
        };

        const marqueeTopTrack = document.getElementById('absenMarqueeTop');
        const marqueeBottomTrack = document.getElementById('absenMarqueeBottom');

        const createMarqueeCard = (item) => {
            const isUser = Boolean(item.isUser);
            const card = document.createElement('div');
            card.className = 'w-[310px] flex-shrink-0 rounded-2xl px-4 py-3 border backdrop-blur-md shadow-[0_12px_30px_-14px_rgba(0,0,0,0.65)] ' + (
                isUser
                    ? 'bg-[#700B1A]/35 border-[#FB7185]/45'
                    : 'bg-[#161D31]/80 border-white/[0.11]'
            );

            const head = document.createElement('div');
            head.className = 'flex items-center justify-between gap-2 mb-1.5';

            const left = document.createElement('div');
            left.className = 'flex items-center gap-2 min-w-0';

            const avatar = document.createElement('span');
            avatar.className = 'w-6 h-6 rounded-full flex items-center justify-center text-[10px] font-black flex-shrink-0 ' + (
                isUser
                    ? 'bg-[#9F1239] text-white border border-[#FB7185]/60'
                    : 'bg-[#1E2538] text-[#FDA4AF] border border-white/15'
            );
            avatar.textContent = getInitials(item.author);

            const nameEl = document.createElement('span');
            nameEl.className = 'text-xs font-extrabold text-white truncate';
            nameEl.textContent = item.author || 'Anonim';

            left.appendChild(avatar);
            left.appendChild(nameEl);

            const roleEl = document.createElement('span');
            roleEl.className = 'px-2 py-0.5 rounded-md text-[9.5px] font-bold uppercase tracking-wider flex-shrink-0 ' + (
                isUser
                    ? 'bg-[#9F1239]/55 text-[#FFE4E6] border border-[#FB7185]/40'
                    : 'bg-[#9F1239]/25 text-[#FDA4AF] border border-[#FB7185]/25'
            );
            roleEl.textContent = item.role || 'Player';

            head.appendChild(left);
            head.appendChild(roleEl);

            const quoteEl = document.createElement('p');
            quoteEl.className = 'text-xs text-slate-200 leading-relaxed line-clamp-2 break-words';
            quoteEl.textContent = item.quote || '';

            card.appendChild(head);
            card.appendChild(quoteEl);
            return card;
        };

        const fillMarqueeRow = (trackEl, items) => {
            if (!trackEl || !items.length) return;
            trackEl.replaceChildren();
            let baseList = items.slice();
            while (baseList.length < 5) {
                baseList = baseList.concat(items);
            }
            const doubled = baseList.concat(baseList);
            doubled.forEach((item) => trackEl.appendChild(createMarqueeCard(item)));
            const sec = Math.max(30, baseList.length * 6.5);
            trackEl.style.setProperty('--marquee-duration', sec.toFixed(1) + 's');
            trackEl.style.animationPlayState = isPaused ? 'paused' : '';
        };

        const renderDesktopMarquee = () => {
            if (!marqueeTopTrack || !marqueeBottomTrack || !feedPool.length) return;
            const orderedNewestFirst = feedPool.slice().reverse();
            const topItems = [];
            const bottomItems = [];
            orderedNewestFirst.forEach((item, idx) => {
                if (idx % 2 === 0) topItems.push(item);
                else bottomItems.push(item);
            });
            fillMarqueeRow(marqueeTopTrack, topItems.length ? topItems : orderedNewestFirst);
            fillMarqueeRow(marqueeBottomTrack, bottomItems.length ? bottomItems : orderedNewestFirst);
        };

        const syncBgAnimationsPauseState = () => {
            if (marqueeTopTrack) marqueeTopTrack.style.animationPlayState = isPaused ? 'paused' : '';
            if (marqueeBottomTrack) marqueeBottomTrack.style.animationPlayState = isPaused ? 'paused' : '';
            if (!bgStreamLayer) return;
            Array.from(bgStreamLayer.children).forEach((el) => {
                if (typeof el.getAnimations === 'function') {
                    el.getAnimations().forEach((anim) => {
                        if (isPaused) anim.pause();
                        else anim.play();
                    });
                }
            });
        };

        const appendBubble = (item, releaseOverflowToBg = true) => {
            const node = createBubbleNode(item, false);
            chatStack.appendChild(node);
            itemBuffer.push(item);

            // Release the bubble pushed above the 4th visible slot directly into the background stream
            if (releaseOverflowToBg && itemBuffer.length > 4) {
                const passedItem = itemBuffer[itemBuffer.length - 5];
                if (passedItem) {
                    spawnBgBubble(passedItem, 0);
                }
            }

            // Keep 12 latest messages for manual scrolling when hovering or paused
            while (chatStack.children.length > 12) {
                chatStack.removeChild(chatStack.firstElementChild);
                itemBuffer.shift();
            }

            if (!isHovered && !isPaused) {
                chatViewport.scrollTop = chatViewport.scrollHeight;
            }
        };

        const setTypingIndicator = (active, label) => {
            if (!typingDots || !typingText) return;
            typingDots.style.opacity = active ? '1' : '0';
            typingText.textContent = label;
        };

        // Initial load: populate up to 12 most recent bubbles in iPhone (newest at bottom) + 2-row desktop marquee
        const initialSlice = feedPool.slice(-12);
        initialSlice.forEach((item) => appendBubble(item, false));
        nextIndex = 0;
        renderDesktopMarquee();
        if (countEl) countEl.textContent = String(attendanceCount);
        chatViewport.scrollTop = chatViewport.scrollHeight;

        if (!prefersReducedMotion) {
            const starterFractions = feedPool.length <= 1
                ? [0.35]
                : (window.innerWidth < 1024 ? [0.28] : [0.18, 0.52, 0.78]);
            starterFractions.forEach((frac, i) => {
                spawnBgBubble(feedPool[i % feedPool.length], frac);
            });
        }

        const updatePauseButtonUI = () => {
            if (!pauseIcon || !playIcon || !toggleLabel) return;
            pauseIcon.classList.toggle('hidden', isPaused);
            playIcon.classList.toggle('hidden', !isPaused);
            toggleLabel.textContent = isPaused ? 'Play' : 'Pause';
        };

        if (toggleBtn) {
            toggleBtn.addEventListener('click', () => {
                isPaused = !isPaused;
                updatePauseButtonUI();
                syncBgAnimationsPauseState();
                if (!isPaused) {
                    chatViewport.scrollTop = chatViewport.scrollHeight;
                }
                if (!isUserTyping) {
                    setTypingIndicator(false, isPaused ? 'Aliran chat dijeda' : 'Siap menerima masukan...');
                }
            });
        }

        if (iphoneFrame) {
            iphoneFrame.addEventListener('mouseenter', () => { isHovered = true; });
            iphoneFrame.addEventListener('mouseleave', () => {
                isHovered = false;
                if (!isPaused) {
                    chatViewport.scrollTop = chatViewport.scrollHeight;
                }
            });
        }

        // Real-time form typing indicator sync inside iPhone
        const handleFormTyping = () => {
            isUserTyping = true;
            const typedName = nameInput && nameInput.value.trim() ? nameInput.value.trim() : 'Seseorang';
            setTypingIndicator(true, typedName + ' sedang mengetik...');
            if (userTypingTimer) window.clearTimeout(userTypingTimer);
            userTypingTimer = window.setTimeout(() => {
                isUserTyping = false;
                setTypingIndicator(false, isPaused ? 'Aliran chat dijeda' : 'Siap menerima masukan...');
            }, 1600);
        };

        [nameInput, roleInput, quoteInput].forEach((inputEl) => {
            if (inputEl) {
                inputEl.addEventListener('input', handleFormTyping);
            }
        });

        // Periodic live chat stream (~2.8s per bubble when >= 2 messages exist; skips looping single message)
        if (!prefersReducedMotion) {
            window.setInterval(() => {
                if (isPaused || isHovered || feedPool.length <= 1) return;
                const incoming = feedPool[nextIndex];
                nextIndex = (nextIndex + 1) % feedPool.length;

                if (!isUserTyping) {
                    setTypingIndicator(true, (incoming.author || 'Peserta') + ' sedang mengetik...');
                }

                window.setTimeout(() => {
                    if (isPaused || isHovered) return;
                    appendBubble(incoming, true);
                    if (!isUserTyping) {
                        setTypingIndicator(false, 'Siap menerima masukan...');
                    }
                }, 900);
            }, 2800);
        }

        // AJAX submit via relative JSON endpoint + CSRF header/meta without page reload
        if (absenForm) {
            const showFeedback = (kind, msg) => {
                const targetBox = submitFeedback || ajaxAlert;
                if (!targetBox) return;
                targetBox.className = kind === 'success'
                    ? 'mt-3 px-3.5 py-2.5 rounded-xl bg-emerald-500/15 border border-emerald-400/30 text-xs font-semibold text-emerald-300'
                    : 'mt-3 px-3.5 py-2.5 rounded-xl bg-rose-500/15 border border-rose-400/30 text-xs font-semibold text-rose-300';
                targetBox.textContent = String(msg);
                targetBox.classList.remove('hidden');
            };

            absenForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                if (!submitBtn) return;

                const metaCsrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const inputCsrf = absenForm.querySelector('input[name="_token"]')?.value || '';
                const csrfToken = metaCsrf || inputCsrf;

                let submitPath = '/reviews';
                const rawAction = absenForm.getAttribute('action') || '/reviews';
                try {
                    const parsedUrl = new URL(rawAction, window.location.origin);
                    submitPath = parsedUrl.pathname + parsedUrl.search;
                } catch (_) {
                    submitPath = rawAction.startsWith('/') ? rawAction : '/reviews';
                }

                const payloadBody = {
                    _token: csrfToken,
                    reviewer_name: nameInput ? nameInput.value.trim() : '',
                    reviewer_role: roleInput ? roleInput.value.trim() : '',
                    quote: quoteInput ? quoteInput.value.trim() : '',
                };

                const origBtnHtml = submitBtn.innerHTML;
                submitBtn.disabled = true;
                submitBtn.textContent = 'Mengirim...';
                if (ajaxAlert) ajaxAlert.classList.add('hidden');
                if (submitFeedback) submitFeedback.classList.add('hidden');

                try {
                    const response = await fetch(submitPath, {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {}),
                        },
                        body: JSON.stringify(payloadBody),
                    });

                    const rawText = await response.text();
                    let payload = null;
                    try {
                        payload = rawText ? JSON.parse(rawText) : null;
                    } catch (_) {
                        payload = null;
                    }

                    if (!response.ok) {
                        let detail = payload?.errors
                            ? Object.values(payload.errors).flat()[0]
                            : (payload?.message || '');

                        if (response.status === 419) {
                            detail = 'Sesi halaman atau token CSRF kedaluwarsa. Muat ulang halaman lalu coba lagi.';
                        } else if (response.status === 429) {
                            detail = 'Terlalu banyak percobaan pengiriman. Silakan tunggu 1 menit.';
                        } else if (!detail) {
                            detail = response.status >= 500
                                ? 'Terjadi kesalahan pada server database.'
                                : 'Gagal mengirim pesan. Periksa input Anda.';
                        }

                        showFeedback('error', 'Gagal mengirim pesan (HTTP ' + response.status + '): ' + detail);
                        return;
                    }

                    const newItem = payload?.review || {
                        author: payloadBody.reviewer_name || 'Kamu',
                        role: payloadBody.reviewer_role || 'Player',
                        quote: payloadBody.quote || '',
                        time: 'Baru saja',
                        isUser: true,
                    };
                    newItem.isUser = true;
                    newItem.time = 'Baru saja';
                    if (newItem.id) {
                        const nid = Number(newItem.id);
                        knownReviewIds.add(nid);
                        latestReviewId = Math.max(latestReviewId, nid);
                    }

                    feedPool.push(newItem);
                    appendBubble(newItem, true);
                    renderDesktopMarquee();
                    chatViewport.scrollTop = chatViewport.scrollHeight;
                    attendanceCount += 1;
                    if (countEl) countEl.textContent = String(attendanceCount);

                    isUserTyping = false;
                    if (userTypingTimer) window.clearTimeout(userTypingTimer);
                    setTypingIndicator(false, 'Absen kamu sudah masuk!');

                    showFeedback('success', payload?.message || 'Absen dan masukan berhasil ditambahkan.');
                    absenForm.reset();
                } catch (err) {
                    showFeedback('error', 'Gagal mengirim pesan (Jaringan): Koneksi terputus atau diblokir browser. Silakan coba lagi.');
                } finally {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = origBtnHtml;
                }
            });
        }

        // Smart Polling (5s, pauses automatically when tab is hidden or user clicked Pause)
        const latestReviewsPath = @json(route('reviews.latest', [], false));
        const pollLatestReviews = async () => {
            if (document.hidden || isPaused || isPollingInFlight) return;
            isPollingInFlight = true;
            try {
                const res = await fetch(latestReviewsPath + '?after_id=' + encodeURIComponent(latestReviewId), {
                    method: 'GET',
                    credentials: 'same-origin',
                    cache: 'no-store',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });
                if (!res.ok) return;
                const data = await res.json();
                const incomingList = Array.isArray(data?.reviews) ? data.reviews : [];
                let lastAuthor = null;

                incomingList.forEach((item) => {
                    const itemId = Number(item?.id || 0);
                    if (itemId > 0 && knownReviewIds.has(itemId)) return;
                    if (itemId > 0) {
                        knownReviewIds.add(itemId);
                        latestReviewId = Math.max(latestReviewId, itemId);
                    }
                    const bubbleItem = {
                        id: itemId || undefined,
                        author: item?.author || 'Anonim',
                        role: item?.role || 'Player',
                        quote: item?.quote || '',
                        time: item?.time || 'Baru saja',
                        isUser: false,
                    };
                    feedPool.push(bubbleItem);
                    appendBubble(bubbleItem, true);
                    attendanceCount += 1;
                    lastAuthor = bubbleItem.author;
                });

                if (data?.latest_id) {
                    latestReviewId = Math.max(latestReviewId, Number(data.latest_id));
                }
                if (lastAuthor) {
                    renderDesktopMarquee();
                    if (countEl) countEl.textContent = String(attendanceCount);
                    if (!isHovered) {
                        chatViewport.scrollTop = chatViewport.scrollHeight;
                    }
                    if (!isUserTyping) {
                        setTypingIndicator(false, lastAuthor + ' baru saja absen!');
                    }
                }
            } catch (_) {
                // Abaikan gangguan jaringan sementara; dicoba lagi siklus polling berikutnya
            } finally {
                isPollingInFlight = false;
            }
        };

        window.setInterval(pollLatestReviews, 5000);
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden && !isPaused) {
                pollLatestReviews();
            }
        });
    }
});
</script>
@endpush
