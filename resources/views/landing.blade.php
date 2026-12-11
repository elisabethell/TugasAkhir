@extends('layouts.app')

@section('title', 'MetaScout: Land of Dawn - Rekomendasi Draft Pick Mobile Legends')
@section('custom_motion', true)

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/lenis@1.3.30/dist/lenis.css">
<style>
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

    /* Slow Right-to-Left Marquee Ticker */
    @keyframes landingMarqueeRtl {
        0%   { transform: translate3d(0%, 0, 0); }
        100% { transform: translate3d(-50%, 0, 0); }
    }
    .landing-marquee-mask {
        -webkit-mask-image: linear-gradient(to right, transparent 0%, #000 8%, #000 92%, transparent 100%);
        mask-image: linear-gradient(to right, transparent 0%, #000 8%, #000 92%, transparent 100%);
    }
    .landing-marquee-track {
        display: flex;
        width: max-content;
        animation: landingMarqueeRtl 42s linear infinite;
        will-change: transform;
    }
    .landing-marquee-track:hover {
        animation-play-state: paused;
    }

    /* FAQ Scroll-Progress Rail Dots & Smooth Accordion */
    .faq-rail-dot {
        width: 11px;
        height: 11px;
        border-radius: 9999px;
        background-color: #161A26;
        border: 2px solid #353F5B;
        transition: background-color 280ms ease, border-color 280ms ease, box-shadow 320ms ease, transform 320ms cubic-bezier(0.22, 1, 0.36, 1);
    }
    .faq-rail-dot.is-dot-lit {
        background-color: #FB7185;
        border-color: #FFE4E6;
        box-shadow: 0 0 14px rgba(251, 113, 133, 0.85);
        transform: scale(1.22);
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
    .faq-plus-icon {
        transition: transform 280ms cubic-bezier(0.22, 1, 0.36, 1), color 220ms ease;
    }
    .faq-item-row.is-open .faq-plus-icon {
        transform: rotate(45deg);
        color: #FB7185;
    }

    /* Expanding Circle Portal Transition Surface */
    #mapCircleSweepLayer {
        background: radial-gradient(circle at 100% 50%, rgba(159, 18, 57, 0.24) 0%, #121727 40%, #0E121E 100%);
        will-change: clip-path;
    }
    #lowerLandingCanvas {
        background: linear-gradient(180deg, #0E121E 0%, #111626 24%, #0B0D13 85%);
        will-change: clip-path;
    }

    @media (prefers-reduced-motion: reduce) {
        #mapOrbitSpinner,
        .map-orbit-counter,
        .landing-marquee-track {
            animation: none !important;
        }
        #lowerLandingCanvas {
            clip-path: none !important;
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
                    Dirancang bersih tanpa kotak berlebih — seluruh instrumen analisis pertandingan MPL ID tersaji langsung per bagian.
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

    <!-- 3. SECTION: ANNUAL MAP CHANGES (GIANT HALF-CIRCLE WHEEL AT RIGHT EDGE + 100% 50% CIRCLE REVEAL) -->
    @php
        $orbGlowMap = [
            'flying cloud'    => 'border-sky-400/80 shadow-[0_0_30px_rgba(56,189,248,0.45)]',
            'healing turtle'  => 'border-emerald-400/80 shadow-[0_0_30px_rgba(52,211,153,0.45)]',
            'revealing wisps' => 'border-purple-400/80 shadow-[0_0_30px_rgba(192,132,252,0.45)]',
            'golden turret'   => 'border-amber-400/85 shadow-[0_0_30px_rgba(251,191,36,0.50)]',
        ];
    @endphp
    <div id="annualMapScrollTrack" class="relative lg:h-[185vh]" style="overflow-x: clip;">
        <section id="annualMapSection" class="px-5 sm:px-6 md:px-10 py-14 lg:py-0 lg:sticky lg:top-0 lg:h-screen lg:min-h-[680px] relative overflow-hidden flex items-center rounded-2xl">
            <div class="w-full relative z-10 flex flex-col lg:block">

                <!-- Left Column: Minimal Bold Typography (Zero Redundant Bullets / Zero Eyebrow) -->
                <div class="max-w-[440px] space-y-5 relative z-20">
                    <h2 data-gsap-words="scroll" class="text-4xl sm:text-5xl lg:text-6xl font-black text-white tracking-tight uppercase leading-[0.95]">
                        ANNUAL MAP <br>CHANGES
                    </h2>
                    <p data-gsap-text-line class="text-sm sm:text-base text-gray-400 font-medium leading-relaxed">
                        Empat map aktif patch ini. Beda mekanik, beda prioritas draft.
                    </p>
                </div>

                <!-- Mobile Right/Center Half-Circle Anchor Spacer -->
                <div class="h-[340px] lg:hidden"></div>
            </div>

            <!-- Giant Right-Edge Half-Circle Orbit Wheel (Center fixed at right: 0, top: 50%) -->
            <div id="mapOrbitStage"
                 class="pointer-events-none absolute right-0 top-[68%] lg:top-1/2 translate-x-1/2 -translate-y-1/2 w-[340px] h-[340px] lg:w-[min(740px,88vh)] lg:h-[min(740px,88vh)] flex items-center justify-center z-10">
                <!-- Outer Giant Subtle Ring -->
                <div class="absolute inset-0 rounded-full border border-white/[0.08]"></div>
                <div class="absolute inset-[11%] rounded-full border border-dashed border-white/15"></div>

                <!-- Minimal Center Anchor Glow (No "ANNUAL 4 MAPS" text) -->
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

            <!-- Expanding Circle Reveal Wipe Layer (Originates strictly from 100% 50% center of right wheel) -->
            <div id="mapCircleSweepLayer"
                 aria-hidden="true"
                 class="hidden lg:block absolute inset-0 z-30 pointer-events-none"
                 style="clip-path: circle(0% at 100% 50%);">
                <div class="absolute right-0 top-1/2 translate-x-1/2 -translate-y-1/2 w-56 h-56 rounded-full border border-[#FB7185]/35 shadow-[0_0_80px_rgba(225,29,72,0.35)]"></div>
            </div>
        </section>
    </div>

    <!-- 4-7. LOWER LANDING CANVAS -->
    <div id="lowerLandingPortalWrap" class="relative overflow-hidden">
        <div id="lowerLandingCanvas" class="relative z-10">

            <!-- 4. SECTION: SLOW RIGHT-TO-LEFT REVIEW MARQUEE -->
            @php
                $marqueeItems = $coachReviews->isNotEmpty()
                    ? $coachReviews->map(fn ($r) => ['quote' => $r->quote, 'author' => $r->reviewer_name, 'role' => $r->reviewer_role])->all()
                    : [
                        ['quote' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor.', 'author' => 'Coach A', 'role' => 'MPL Analyst'],
                        ['quote' => 'Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip.', 'author' => 'Coach B', 'role' => 'Head Coach'],
                        ['quote' => 'Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu.', 'author' => 'Coach C', 'role' => 'Draft Specialist'],
                        ['quote' => 'Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt.', 'author' => 'Coach D', 'role' => 'Strategic Analyst'],
                    ];
            @endphp
            <section id="reviewMarqueeSection" class="py-6 border-b border-white/10 overflow-hidden">
                <div id="reviewMarqueeTrackWrap" class="landing-marquee-mask w-full overflow-hidden">
                    <div class="landing-marquee-track flex items-center">
                        @for($copy = 0; $copy < 2; $copy++)
                            <div class="flex items-center gap-10 pr-10 flex-shrink-0" @if($copy === 1) aria-hidden="true" @endif>
                                @foreach($marqueeItems as $mItem)
                                    <div class="flex items-center gap-4 whitespace-nowrap">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#FB7185] flex-shrink-0"></span>
                                        <p class="text-xs sm:text-sm font-medium text-gray-300 italic">
                                            “{{ $mItem['quote'] }}”
                                        </p>
                                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-[#FDA4AF]/90">
                                            — {{ $mItem['author'] }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @endfor
                    </div>
                </div>
            </section>

            <!-- 5. SECTION: FAQ WITH VERTICAL DOTTED SCROLL-PROGRESS RAIL & TOP-TO-BOTTOM STAGGER -->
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
            <section id="faqSection" class="px-5 sm:px-6 md:px-10 py-14 sm:py-20">
                <div class="max-w-4xl">
                    <h2 data-gsap-words="scroll" class="text-2xl sm:text-3xl font-black text-white tracking-tight uppercase mb-10">
                        FAQ
                    </h2>

                    <div id="faqTimelineList" class="relative pl-8 sm:pl-12">
                        <!-- Vertical Progress Rail Track -->
                        <div class="absolute left-2 sm:left-3.5 top-3 bottom-4 w-[2px] bg-[#242A3B] rounded-full overflow-hidden">
                            <div id="faqProgressFill"
                                 class="w-full h-full bg-gradient-to-b from-[#FB7185] via-[#E11D48] to-[#9F1239] origin-top"
                                 style="transform: scaleY(0);"></div>
                        </div>

                        @foreach($faqItems as $idx => $faq)
                            <div data-faq-item
                                 data-faq-index="{{ $idx }}"
                                 class="faq-item-row {{ $idx === 0 ? 'is-open' : '' }} relative border-b border-white/10 py-5">
                                <!-- Timeline Dot -->
                                <span class="faq-rail-dot {{ $idx === 0 ? 'is-dot-lit' : '' }} absolute -left-[29px] sm:-left-[39px] top-6 z-10 block"></span>

                                <button type="button"
                                        class="faq-toggle-btn w-full flex items-center justify-between gap-4 text-left cursor-pointer group"
                                        aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}">
                                    <span class="text-sm sm:text-base font-bold text-gray-100 group-hover:text-[#FDA4AF] transition-colors">
                                        {{ $faq['q'] }}
                                    </span>
                                    <span class="faq-plus-icon text-xl font-light text-gray-400 leading-none flex-shrink-0">+</span>
                                </button>

                                <div class="faq-answer-panel">
                                    <div class="faq-answer-inner">
                                        <p class="pt-3 pr-6 text-xs sm:text-sm text-gray-400 font-medium leading-relaxed">
                                            {{ $faq['a'] }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <!-- 6. SECTION: POPPING REVIEW QUOTES (CLEAN, NO BOX CLUTTER, ZERO AI SLOP) -->
            @php
                $displayReviews = $coachReviews->isNotEmpty()
                    ? $coachReviews->map(fn ($r) => ['quote' => $r->quote, 'author' => $r->reviewer_name, 'role' => $r->reviewer_role ?: 'Coach'])->all()
                    : [
                        ['quote' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore.', 'author' => 'Nama Coach', 'role' => 'Head Coach'],
                        ['quote' => 'Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo.', 'author' => 'Nama Analyst', 'role' => 'Draft Analyst'],
                        ['quote' => 'Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.', 'author' => 'Nama Player', 'role' => 'Team Captain'],
                    ];
            @endphp
            <section id="coachReviewQuotesSection" class="px-5 sm:px-6 md:px-10 py-12 sm:py-16 border-t border-white/10">
                <div class="max-w-5xl space-y-8">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h2 data-gsap-words="scroll" class="text-2xl sm:text-3xl font-black text-white tracking-tight uppercase">
                            ULASAN
                        </h2>
                        @if(session('review_success'))
                            <span class="text-xs font-bold text-emerald-400">
                                {{ session('review_success') }}
                            </span>
                        @endif
                    </div>

                    <div id="reviewPopGrid" class="grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-10">
                        @foreach($displayReviews as $rev)
                            <blockquote data-review-pop class="border-t border-white/15 pt-5 space-y-4">
                                <p class="text-sm sm:text-base font-semibold text-gray-100 leading-relaxed">
                                    “{{ $rev['quote'] }}”
                                </p>
                                <footer class="text-xs text-gray-400">
                                    <span class="font-extrabold text-white">{{ $rev['author'] }}</span>
                                    <span class="mx-1.5 text-[#FB7185]">•</span>
                                    <span>{{ $rev['role'] }}</span>
                                </footer>
                            </blockquote>
                        @endforeach
                    </div>
                </div>
            </section>

            <!-- 7. SECTION: COACH REVIEW INPUT FORM -->
            <section id="coachReviewFormSection" class="px-5 sm:px-6 md:px-10 py-12 sm:py-16 border-t border-white/10">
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
            </section>

        </div>
    </div>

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

    // FAQ Accordion Interaction (works regardless of reduced motion)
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

    if (prefersReducedMotion) return;

    // 1. LENIS SMOOTH SCROLL + GSAP SCROLLTRIGGER SYNC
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

    // 4. EXPANDING CIRCLE PORTAL TRANSITION FROM RIGHT HALF-CIRCLE CENTER (0% -> 175% at 100% 50%)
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

    const mapScrollTrack = document.getElementById('annualMapScrollTrack');
    const circleSweepLayer = document.getElementById('mapCircleSweepLayer');
    const portalWrap = document.getElementById('lowerLandingPortalWrap');
    const lowerCanvas = document.getElementById('lowerLandingCanvas');

    if (mapScrollTrack && circleSweepLayer && window.innerWidth >= 1024) {
        const alreadyPastTrack = mapScrollTrack.getBoundingClientRect().bottom <= window.innerHeight || Boolean(window.location.hash);
        if (alreadyPastTrack) {
            circleSweepLayer.style.clipPath = 'circle(175% at 100% 50%)';
        } else {
            gsap.set(circleSweepLayer, { clipPath: 'circle(0% at 100% 50%)' });
        }

        gsap.to(circleSweepLayer, {
            clipPath: 'circle(175% at 100% 50%)',
            ease: 'power1.inOut',
            scrollTrigger: {
                trigger: mapScrollTrack,
                start: '30% top',
                end: 'bottom bottom',
                scrub: 0.35,
                invalidateOnRefresh: true,
            },
        });
    } else if (portalWrap && lowerCanvas) {
        const alreadyPastPortal = portalWrap.getBoundingClientRect().top <= window.innerHeight * 0.28 || Boolean(window.location.hash);
        if (alreadyPastPortal) {
            lowerCanvas.style.clipPath = 'none';
        } else {
            gsap.set(lowerCanvas, { clipPath: 'circle(10% at 100% 50%)' });
        }

        ScrollTrigger.create({
            trigger: portalWrap,
            start: 'top 92%',
            end: 'top 25%',
            scrub: 0.4,
            invalidateOnRefresh: true,
            onUpdate: (self) => {
                const p = self.progress;
                if (p >= 0.96) {
                    lowerCanvas.style.clipPath = 'none';
                } else {
                    const pct = 10 + (p * 165);
                    lowerCanvas.style.clipPath = `circle(${pct.toFixed(1)}% at 100% 50%)`;
                }
            },
            onLeave: () => {
                lowerCanvas.style.clipPath = 'none';
            },
        });
    }

    // 5. FAQ SEQUENTIAL TOP-TO-BOTTOM REVEAL + VERTICAL SCROLL-PROGRESS DOTS
    const faqList = document.getElementById('faqTimelineList');
    const faqProgressFill = document.getElementById('faqProgressFill');
    const faqDots = Array.from(document.querySelectorAll('#faqTimelineList .faq-rail-dot'));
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

        if (faqProgressFill && faqDots.length) {
            ScrollTrigger.create({
                trigger: faqList,
                start: 'top 72%',
                end: 'bottom 58%',
                scrub: 0.35,
                onUpdate: (self) => {
                    const p = Math.max(0, Math.min(1, self.progress));
                    faqProgressFill.style.transform = `scaleY(${p.toFixed(3)})`;
                    const total = Math.max(1, faqDots.length - 1);
                    faqDots.forEach((dot, idx) => {
                        const threshold = idx === 0 ? 0 : (idx / total) * 0.92;
                        dot.classList.toggle('is-dot-lit', p >= threshold);
                    });
                },
            });
        }
    }

    // 6. POPPING REVIEW QUOTES (SLOW SCALE-UP POP)
    const reviewGrid = document.getElementById('reviewPopGrid');
    const reviewPopCards = Array.from(document.querySelectorAll('#reviewPopGrid [data-review-pop]'));
    if (reviewGrid && reviewPopCards.length) {
        gsap.set(reviewPopCards, { scale: 0.84, opacity: 0, transformOrigin: 'center center' });
        gsap.to(reviewPopCards, {
            scale: 1,
            opacity: 1,
            duration: 0.88,
            stagger: 0.16,
            ease: 'back.out(1.2)',
            clearProps: 'transform',
            scrollTrigger: {
                trigger: reviewGrid,
                start: 'top 85%',
                once: true,
            },
        });
    }

    if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(() => ScrollTrigger.refresh());
    }
});
</script>
@endpush
