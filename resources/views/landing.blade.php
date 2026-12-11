@extends('layouts.app')

@section('title', 'MetaScout: Land of Dawn - Rekomendasi Draft Pick Mobile Legends')
@section('custom_motion', true)

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/lenis@1.3.30/dist/lenis.css">
<style>
    /* Ensure sticky positioning works cleanly across all ancestors without horizontal scrollbar */
    html,
    body,
    main,
    #landingFlowRoot,
    #annualMapScrollTrack {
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

    /* Sticky Scroll Track + Stage for Annual Map Changes -> Circle Reveal */
    .annual-map-track {
        position: relative;
        min-height: 185vh;
    }
    @media (min-width: 1024px) {
        .annual-map-track {
            min-height: 220vh;
        }
    }
    .annual-map-sticky-stage {
        position: sticky;
        top: 0;
        height: 100vh;
        min-height: 600px;
        overflow: hidden;
        background-color: #0B0D13;
    }

    /* Giant Half-Circle Orbital Wheel (Right Edge) */
    #mapOrbitStage {
        --orbit-radius: 120px;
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

    /* Circle Reveal Overlay & Matching FAQ Surface (#F5F6F8) */
    #mapCircleSweepLayer {
        position: absolute;
        inset: 0;
        pointer-events: none;
        z-index: 20;
        background-color: #F5F6F8;
        clip-path: circle(0% at 100% 50%);
        will-change: clip-path;
    }
    #faqSection.faq-light-surface {
        background-color: #F5F6F8 !important;
        color: #18181B !important;
    }
    .faq-heading-ink {
        color: #18181B !important;
    }
    .faq-rail-track-light {
        background-color: #E2E5EC;
    }
    .faq-rail-fill-crimson {
        background: linear-gradient(180deg, #9F1239 0%, #700B1A 100%);
    }
    .faq-rail-dot-light {
        width: 11px;
        height: 11px;
        border-radius: 9999px;
        background-color: #F5F6F8;
        border: 2px solid #CBD5E1;
        transition: background-color 280ms ease, border-color 280ms ease, box-shadow 320ms ease, transform 320ms cubic-bezier(0.22, 1, 0.36, 1);
    }
    .faq-rail-dot-light.is-dot-lit {
        background-color: #700B1A;
        border-color: #9F1239;
        box-shadow: 0 0 12px rgba(112, 11, 26, 0.40);
        transform: scale(1.24);
    }
    .faq-row-light {
        border-bottom: 1px solid #E2E5EC;
    }
    .faq-q-ink {
        color: #18181B !important;
        transition: color 200ms ease;
    }
    .faq-toggle-btn:hover .faq-q-ink {
        color: #700B1A !important;
    }
    .faq-a-ink {
        color: #52525B !important;
    }
    .faq-plus-light {
        color: #71717A !important;
        transition: transform 280ms cubic-bezier(0.22, 1, 0.36, 1), color 220ms ease;
    }
    .faq-item-row.is-open .faq-plus-light {
        transform: rotate(45deg);
        color: #700B1A !important;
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

    /* Dual-Row Opposing Marquee Cards */
    @keyframes reviewMarqueeLoop {
        0%   { transform: translate3d(0%, 0, 0); }
        100% { transform: translate3d(-50%, 0, 0); }
    }
    .review-marquee-mask {
        -webkit-mask-image: linear-gradient(to right, transparent 0%, #000 7%, #000 93%, transparent 100%);
        mask-image: linear-gradient(to right, transparent 0%, #000 7%, #000 93%, transparent 100%);
        overflow: hidden;
    }
    .review-track-rtl {
        display: flex;
        width: max-content;
        animation: reviewMarqueeLoop 38s linear infinite;
        will-change: transform;
    }
    .review-track-ltr {
        display: flex;
        width: max-content;
        animation: reviewMarqueeLoop 42s linear infinite reverse;
        will-change: transform;
    }
    .review-marquee-mask:hover .review-track-rtl,
    .review-marquee-mask:hover .review-track-ltr {
        animation-play-state: paused;
    }
    .review-card-slate {
        background-color: #131724 !important;
        border: 1px solid #242C42 !important;
    }
    .review-card-crimson {
        background-color: #1A1320 !important;
        border: 1px solid #381C2C !important;
    }
    .review-card-quote {
        color: #E5E7EB !important;
    }
    .review-card-author {
        color: #FFFFFF !important;
    }
    .review-card-role {
        color: #9CA3AF !important;
    }

    @media (prefers-reduced-motion: reduce) {
        #mapOrbitSpinner,
        .map-orbit-counter,
        .review-track-rtl,
        .review-track-ltr {
            animation: none !important;
        }
        #mapCircleSweepLayer {
            clip-path: circle(175% at 100% 50%) !important;
        }
    }

    @media (max-width: 639px) {
        #landingFlowRoot {
            margin-left: -0.75rem;
            margin-right: -0.75rem;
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
    <section id="landingHeroSection" class="card-custom landing-seamless-card landing-hero-surface min-h-[390px] sm:min-h-[calc(100vh-4rem)] p-5 sm:p-10 md:px-14 md:py-16 relative overflow-hidden bg-[#0B0D13] border border-[#F3E8E8] flex flex-col justify-center">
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
                    Simulator Draft DNA, Ringkasan Turnamen, dan Statistik Hero.
                </h2>
                <p data-gsap-text-line class="text-sm sm:text-base text-gray-400 font-medium leading-relaxed max-w-2xl">
                    Seluruh instrumen analisis draft dan turnamen MPL ID tersaji langsung tanpa kotak berlebih.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-10">
                <div data-gsap-text-line class="border-t border-white/10 pt-5 space-y-2.5">
                    <div class="text-[11px] font-black tracking-widest text-[#FB7185] uppercase">01</div>
                    <h3 class="text-base sm:text-lg font-extrabold text-white tracking-tight">Simulator Draft 5v5</h3>
                    <p class="text-xs sm:text-sm text-gray-400 leading-relaxed">
                        Rekomendasi hero real-time berbasis Draft DNA 9 tim pro, sinergi sekutu, counter lawan, dan map aktif.
                    </p>
                    <a href="{{ route('draft.recommendation') }}" class="inline-flex items-center gap-1.5 pt-1 text-xs font-extrabold uppercase tracking-wider text-[#FDA4AF] hover:text-white transition-colors">
                        <span>Buka Simulator</span>
                        <span>&rarr;</span>
                    </a>
                </div>

                <div data-gsap-text-line class="border-t border-white/10 pt-5 space-y-2.5">
                    <div class="text-[11px] font-black tracking-widest text-[#FB7185] uppercase">02</div>
                    <h3 class="text-base sm:text-lg font-extrabold text-white tracking-tight">Overview MPL ID</h3>
                    <p class="text-xs sm:text-sm text-gray-400 leading-relaxed">
                        Ringkasan dominasi Blue vs Red side, tempo durasi game, serta daftar hero paling diprioritaskan sepanjang musim.
                    </p>
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 pt-1 text-xs font-extrabold uppercase tracking-wider text-[#FDA4AF] hover:text-white transition-colors">
                        <span>Lihat Ringkasan</span>
                        <span>&rarr;</span>
                    </a>
                </div>

                <div data-gsap-text-line class="border-t border-white/10 pt-5 space-y-2.5">
                    <div class="text-[11px] font-black tracking-widest text-[#FB7185] uppercase">03</div>
                    <h3 class="text-base sm:text-lg font-extrabold text-white tracking-tight">Tier List &amp; Statistik</h3>
                    <p class="text-xs sm:text-sm text-gray-400 leading-relaxed">
                        Catatan Win Rate, Pick Rate, dan Ban Rate historis per hero lengkap dengan filter role serta histori match asli.
                    </p>
                    <a href="{{ route('hero.statistics') }}" class="inline-flex items-center gap-1.5 pt-1 text-xs font-extrabold uppercase tracking-wider text-[#FDA4AF] hover:text-white transition-colors">
                        <span>Buka Statistik</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. SECTION: ANNUAL MAP CHANGES (STICKY STAGE + GIANT RIGHT HALF-CIRCLE + 100% 50% CIRCLE REVEAL TO FAQ) -->
    @php
        $orbGlowMap = [
            'flying cloud'    => 'border-sky-400/80 shadow-[0_0_30px_rgba(56,189,248,0.45)]',
            'healing turtle'  => 'border-emerald-400/80 shadow-[0_0_30px_rgba(52,211,153,0.45)]',
            'revealing wisps' => 'border-purple-400/80 shadow-[0_0_30px_rgba(192,132,252,0.45)]',
            'golden turret'   => 'border-amber-400/85 shadow-[0_0_30px_rgba(251,191,36,0.50)]',
        ];
    @endphp
    <div id="annualMapScrollTrack" class="annual-map-track" style="overflow-x: clip;">
        <section id="annualMapSection" class="annual-map-sticky-stage px-5 sm:px-6 md:px-10 flex items-center rounded-t-2xl">
            <div class="w-full relative z-10 flex flex-col lg:block">

                <!-- Left Column: Bold 2-Line Display Heading + Exact Description -->
                <div class="max-w-[440px] space-y-5 relative z-10">
                    <h2 data-gsap-words="scroll" class="text-4xl sm:text-5xl lg:text-6xl font-black text-white tracking-tight uppercase leading-[0.95]">
                        ANNUAL MAP <br>CHANGES
                    </h2>
                    <p data-gsap-text-line class="text-sm sm:text-base text-gray-400 font-medium leading-relaxed">
                        Feature that brings diverse in-game battlefield effects to the default map
                    </p>
                </div>

                <!-- Mobile Half-Circle Height Spacer -->
                <div class="h-[310px] lg:hidden"></div>
            </div>

            <!-- Giant Right-Edge Half-Circle Orbit Wheel (Center fixed at right: 0, top: 50%) -->
            <div id="mapOrbitStage"
                 class="pointer-events-none absolute right-0 top-[70%] lg:top-1/2 translate-x-1/2 -translate-y-1/2 w-[340px] h-[340px] lg:w-[min(740px,88vh)] lg:h-[min(740px,88vh)] flex items-center justify-center z-10">
                <div class="absolute inset-0 rounded-full border border-white/[0.08]"></div>
                <div class="absolute inset-[11%] rounded-full border border-dashed border-white/15"></div>

                <!-- Minimal Center Ambient Glow (Visual Transition Origin) -->
                <div id="mapOrbitCore"
                     class="w-[110px] h-[110px] lg:w-[220px] lg:h-[220px] rounded-full bg-[#131828]/85 border border-[#FB7185]/35 shadow-[0_0_90px_rgba(159,18,57,0.48)]"></div>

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
                                    <div class="w-[74px] h-[74px] lg:w-[120px] lg:h-[120px] rounded-full overflow-hidden border-2 {{ $haloClass }} bg-[#131620] transition-transform duration-300 group-hover:scale-105">
                                        <img src="{{ $mapItem['image'] }}"
                                             alt="{{ $mapItem['name'] }}"
                                             class="w-full h-full object-cover">
                                    </div>
                                    <span class="mt-2 text-[10px] lg:text-xs font-extrabold tracking-wide text-white whitespace-nowrap bg-[#0B0D13]/90 px-2.5 py-0.5 rounded-full border border-white/15 shadow-sm">
                                        {{ $mapItem['name'] }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Contrasting Circle Reveal Overlay (#F5F6F8 matches FAQ Section 100%, expands 0% -> 175% from 100% 50%) -->
            <div id="mapCircleSweepLayer" aria-hidden="true"></div>
        </section>
    </div>

    <!-- 4. SECTION: FAQ (EXACT #F5F6F8 CONTINUATION FROM CIRCLE REVEAL + SCROLL PROGRESS RAIL DOTS) -->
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
    <section id="faqSection" class="faq-light-surface px-5 sm:px-8 md:px-12 py-16 sm:py-24 rounded-b-3xl">
        <div class="max-w-4xl">
            <h2 data-gsap-words="scroll" class="faq-heading-ink text-2xl sm:text-4xl font-black tracking-tight uppercase mb-10">
                FAQ
            </h2>

            <div id="faqTimelineList" class="relative pl-8 sm:pl-12">
                <!-- Vertical Progress Rail Track -->
                <div class="faq-rail-track-light absolute left-2 sm:left-3.5 top-3 bottom-4 w-[2px] rounded-full overflow-hidden">
                    <div id="faqProgressFill"
                         class="faq-rail-fill-crimson w-full h-full origin-top"
                         style="transform: scaleY(0);"></div>
                </div>

                @foreach($faqItems as $idx => $faq)
                    <div data-faq-item
                         data-faq-index="{{ $idx }}"
                         class="faq-item-row faq-row-light {{ $idx === 0 ? 'is-open' : '' }} relative py-5">
                        <!-- Timeline Dot -->
                        <span class="faq-rail-dot-light {{ $idx === 0 ? 'is-dot-lit' : '' }} absolute -left-[29px] sm:-left-[39px] top-6 z-10 block"></span>

                        <button type="button"
                                class="faq-toggle-btn w-full flex items-center justify-between gap-4 text-left cursor-pointer"
                                aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}">
                            <span class="faq-q-ink text-sm sm:text-base font-bold">
                                {{ $faq['q'] }}
                            </span>
                            <span class="faq-plus-light text-xl font-light leading-none flex-shrink-0">+</span>
                        </button>

                        <div class="faq-answer-panel">
                            <div class="faq-answer-inner">
                                <p class="faq-a-ink pt-3 pr-6 text-xs sm:text-sm font-medium leading-relaxed">
                                    {{ $faq['a'] }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 5. SECTION: DUAL-ROW OPPOSING MARQUEE REVIEW CARDS + INPUT REVIEW -->
    @php
        $dummyRowOne = [
            ['quote' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer nec odio praesent libero cursus ante.', 'author' => 'Coach Adrian', 'role' => 'Head Coach'],
            ['quote' => 'Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua ut enim ad minim veniam quis.', 'author' => 'Coach Raka', 'role' => 'Draft Analyst'],
            ['quote' => 'Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo.', 'author' => 'Coach Bima', 'role' => 'Tactical Coach'],
            ['quote' => 'Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.', 'author' => 'Coach Nando', 'role' => 'Team Captain'],
        ];
        $dummyRowTwo = [
            ['quote' => 'Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est.', 'author' => 'Analyst Tara', 'role' => 'Meta Researcher'],
            ['quote' => 'Curabitur sodales ligula in libero. Sed dignissim lacinia nunc curabitur tortor pellentesque nibh.', 'author' => 'Coach Vieri', 'role' => 'Assistant Coach'],
            ['quote' => 'Praesent mauris fusce nec tellus sed augue semper porta mauris massa vestibulum lacinia arcu eget.', 'author' => 'Coach Kevin', 'role' => 'Scrim Director'],
            ['quote' => 'Maecenas mattis sed convallis tristique sem proin ut ligula vel nunc egestas porttitor morbi lectus.', 'author' => 'Coach Dion', 'role' => 'Strategic Lead'],
        ];

        $realReviewsMapped = $coachReviews->map(fn ($r) => [
            'quote'  => $r->quote,
            'author' => $r->reviewer_name,
            'role'   => $r->reviewer_role ?: 'Coach / Analyst',
        ])->values()->all();

        if (!empty($realReviewsMapped)) {
            $rowOneCards = array_slice(array_merge($realReviewsMapped, $dummyRowOne), 0, max(4, count($realReviewsMapped)));
            $rowTwoCards = count($realReviewsMapped) > 1
                ? array_slice(array_merge(array_reverse($realReviewsMapped), $dummyRowTwo), 0, max(4, count($realReviewsMapped)))
                : $dummyRowTwo;
        } else {
            $rowOneCards = $dummyRowOne;
            $rowTwoCards = $dummyRowTwo;
        }

        $getInitials = function (string $name): string {
            $parts = preg_split('/\s+/', trim($name)) ?: [];
            $initials = '';
            foreach (array_slice($parts, 0, 2) as $p) {
                $initials .= mb_strtoupper(mb_substr($p, 0, 1));
            }
            return $initials !== '' ? $initials : 'MS';
        };
    @endphp
    <section id="coachReviewQuotesSection" class="py-16 sm:py-24 space-y-12" style="overflow-x: clip;">
        <div class="px-5 sm:px-6 md:px-10 max-w-5xl flex flex-wrap items-center justify-between gap-3">
            <h2 data-gsap-words="scroll" class="text-2xl sm:text-3xl font-black text-white tracking-tight uppercase">
                ULASAN
            </h2>
            @if(session('review_success'))
                <span class="text-xs font-bold text-emerald-400">
                    {{ session('review_success') }}
                </span>
            @endif
        </div>

        <!-- Dual-Row Opposing Marquee -->
        <div class="space-y-5">
            <!-- Row 1: Right -> Left -->
            <div class="review-marquee-mask w-full">
                <div class="review-track-rtl">
                    @for($copy = 0; $copy < 2; $copy++)
                        <div class="flex items-stretch gap-5 pr-5 flex-shrink-0" @if($copy === 1) aria-hidden="true" @endif>
                            @foreach($rowOneCards as $idx => $rev)
                                <article class="{{ $idx % 2 === 0 ? 'review-card-slate' : 'review-card-crimson' }} w-[290px] sm:w-[350px] flex-shrink-0 rounded-2xl p-6 flex flex-col justify-between gap-5">
                                    <div class="space-y-3.5">
                                        <div class="flex items-center gap-1 text-amber-400">
                                            @for($star = 0; $star < 5; $star++)
                                                <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                            @endfor
                                        </div>
                                        <p class="review-card-quote text-xs sm:text-sm font-medium leading-relaxed line-clamp-3">
                                            “{{ $rev['quote'] }}”
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-3 pt-2 border-t border-white/10">
                                        <div class="w-9 h-9 rounded-full bg-[#9F1239]/35 border border-[#FB7185]/40 text-[#FDA4AF] flex items-center justify-center text-xs font-black flex-shrink-0">
                                            {{ $getInitials($rev['author']) }}
                                        </div>
                                        <div class="min-w-0">
                                            <div class="review-card-author text-xs font-extrabold truncate">{{ $rev['author'] }}</div>
                                            <div class="review-card-role text-[11px] truncate">{{ $rev['role'] }}</div>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endfor
                </div>
            </div>

            <!-- Row 2: Left -> Right (Opposite Direction) -->
            <div class="review-marquee-mask w-full">
                <div class="review-track-ltr">
                    @for($copy = 0; $copy < 2; $copy++)
                        <div class="flex items-stretch gap-5 pr-5 flex-shrink-0" @if($copy === 1) aria-hidden="true" @endif>
                            @foreach($rowTwoCards as $idx => $rev)
                                <article class="{{ $idx % 2 === 0 ? 'review-card-crimson' : 'review-card-slate' }} w-[290px] sm:w-[350px] flex-shrink-0 rounded-2xl p-6 flex flex-col justify-between gap-5">
                                    <div class="space-y-3.5">
                                        <div class="flex items-center gap-1 text-amber-400">
                                            @for($star = 0; $star < 5; $star++)
                                                <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                            @endfor
                                        </div>
                                        <p class="review-card-quote text-xs sm:text-sm font-medium leading-relaxed line-clamp-3">
                                            “{{ $rev['quote'] }}”
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-3 pt-2 border-t border-white/10">
                                        <div class="w-9 h-9 rounded-full bg-[#1E2538] border border-white/20 text-gray-200 flex items-center justify-center text-xs font-black flex-shrink-0">
                                            {{ $getInitials($rev['author']) }}
                                        </div>
                                        <div class="min-w-0">
                                            <div class="review-card-author text-xs font-extrabold truncate">{{ $rev['author'] }}</div>
                                            <div class="review-card-role text-[11px] truncate">{{ $rev['role'] }}</div>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endfor
                </div>
            </div>
        </div>

        <!-- Coach Review Input Form -->
        <div id="coachReviewFormSection" class="px-5 sm:px-6 md:px-10 pt-8 border-t border-white/10">
            <div class="max-w-2xl space-y-6">
                <div class="space-y-1.5">
                    <h3 data-gsap-words="scroll" class="text-xl sm:text-2xl font-black text-white tracking-tight uppercase">
                        Tulis Ulasan
                    </h3>
                    <p class="text-xs sm:text-sm text-gray-400">
                        Masukan dari coach, analis, maupun pemain langsung ditampilkan pada halaman ini.
                    </p>
                </div>

                @if($errors->has('reviewer_name') || $errors->has('reviewer_role') || $errors->has('quote'))
                    <div class="text-xs font-semibold text-rose-400 space-y-1">
                        @foreach($errors->all() as $err)
                            <p>{{ $err }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('reviews.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="reviewer_name" class="block text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1.5">
                                Nama
                            </label>
                            <input id="reviewer_name"
                                   type="text"
                                   name="reviewer_name"
                                   value="{{ old('reviewer_name') }}"
                                   required
                                   maxlength="80"
                                   placeholder="Nama Anda"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-[#101420] border border-[#262D40] text-sm text-white placeholder-gray-500 focus:outline-none focus:border-[#FB7185] transition-colors">
                        </div>

                        <div>
                            <label for="reviewer_role" class="block text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1.5">
                                Peran / Tim
                            </label>
                            <input id="reviewer_role"
                                   type="text"
                                   name="reviewer_role"
                                   value="{{ old('reviewer_role') }}"
                                   maxlength="80"
                                   placeholder="Contoh: Coach / Analyst"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-[#101420] border border-[#262D40] text-sm text-white placeholder-gray-500 focus:outline-none focus:border-[#FB7185] transition-colors">
                        </div>
                    </div>

                    <div>
                        <label for="review_quote" class="block text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1.5">
                            Ulasan
                        </label>
                        <textarea id="review_quote"
                                  name="quote"
                                  rows="3"
                                  required
                                  minlength="8"
                                  maxlength="360"
                                  placeholder="Tulis pendapat atau masukan Anda..."
                                  class="w-full px-3.5 py-2.5 rounded-xl bg-[#101420] border border-[#262D40] text-sm text-white placeholder-gray-500 focus:outline-none focus:border-[#FB7185] transition-colors resize-none">{{ old('quote') }}</textarea>
                    </div>

                    <div>
                        <button type="submit"
                                class="bg-[#700B1A] hover:bg-[#550713] text-white px-6 py-3 rounded-xl text-xs font-extrabold uppercase tracking-wider transition-all hover:scale-[1.02] active:scale-[0.98] cursor-pointer">
                            Kirim Ulasan
                        </button>
                    </div>
                </form>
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

    // Robust Circle Reveal & FAQ Scroll-Progress Rail using rAF + Scroll Container Auto-Detection
    const mapTrack = document.getElementById('annualMapScrollTrack');
    const mapStage = document.getElementById('annualMapSection');
    const sweepLayer = document.getElementById('mapCircleSweepLayer');
    const faqList = document.getElementById('faqTimelineList');
    const faqProgressFill = document.getElementById('faqProgressFill');
    const faqDots = Array.from(document.querySelectorAll('#faqTimelineList .faq-rail-dot-light'));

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

    const updateScrollDrivenFX = () => {
        if (prefersReducedMotion) return;

        // A. Circle Reveal Transition (0.00-0.35 dwell -> 0.35-0.95 expand 0% to 175% at 100% 50%)
        if (mapTrack && mapStage && sweepLayer) {
            const trackRect = mapTrack.getBoundingClientRect();
            const span = Math.max(1, mapTrack.offsetHeight - mapStage.offsetHeight);
            const rawP = Math.max(0, Math.min(1, -trackRect.top / span));

            let radiusPct = 0;
            if (rawP > 0.35) {
                const t = Math.min(1, (rawP - 0.35) / 0.60);
                const eased = t < 0.5 ? 2 * t * t : 1 - Math.pow(-2 * t + 2, 2) / 2;
                radiusPct = eased * 175;
            }
            sweepLayer.style.clipPath = 'circle(' + radiusPct.toFixed(2) + '% at 100% 50%)';
        }

        // B. FAQ Vertical Scroll-Progress Line + Glowing Dots
        if (faqList && faqProgressFill && faqDots.length) {
            const faqRect = faqList.getBoundingClientRect();
            const vh = window.innerHeight || document.documentElement.clientHeight;
            const startY = vh * 0.72;
            const endY = vh * 0.32;
            const totalTravel = Math.max(1, (faqRect.height + startY) - endY);
            const p = Math.max(0, Math.min(1, (startY - faqRect.top) / totalTravel));

            faqProgressFill.style.transform = 'scaleY(' + p.toFixed(3) + ')';
            const maxIdx = Math.max(1, faqDots.length - 1);
            faqDots.forEach((dot, idx) => {
                const threshold = idx === 0 ? 0 : (idx / maxIdx) * 0.90;
                dot.classList.toggle('is-dot-lit', p >= threshold);
            });
        }
    };

    let rafPending = false;
    const scheduleScrollUpdate = () => {
        if (rafPending) return;
        rafPending = true;
        requestAnimationFrame(() => {
            rafPending = false;
            updateScrollDrivenFX();
        });
    };

    const detectedContainer = detectScrollContainer(mapTrack || faqList);
    window.addEventListener('scroll', scheduleScrollUpdate, { passive: true });
    window.addEventListener('resize', scheduleScrollUpdate, { passive: true });
    if (detectedContainer && detectedContainer !== window) {
        detectedContainer.addEventListener('scroll', scheduleScrollUpdate, { passive: true });
    }
    updateScrollDrivenFX();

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

    // 4. FAQ SEQUENTIAL TOP-TO-BOTTOM STAGGER REVEAL
    if (faqList && faqRows.length) {
        gsap.set(faqRows, { y: 24, opacity: 0 });
        gsap.to(faqRows, {
            y: 0,
            opacity: 1,
            duration: 0.56,
            stagger: 0.14,
            ease: 'power2.out',
            clearProps: 'transform',
            scrollTrigger: {
                trigger: faqList,
                start: 'top 84%',
                once: true,
            },
        });
    }

    if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(() => {
            ScrollTrigger.refresh();
            scheduleScrollUpdate();
        });
    }
});
</script>
@endpush
