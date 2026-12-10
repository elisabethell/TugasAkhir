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
    [data-motion-card] {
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

    /* Horizontal Expanding Draft Deck (Alur Kerja MetaScout) */
    #draftDeckSection,
    #draftDeckViewport {
        overflow-x: hidden;
    }
    .draft-deck-card {
        position: relative;
        background: #171B28;
        border: 1px solid #262D40;
        border-radius: 1rem;
        opacity: 0;
        transform: translateX(64px);
        will-change: transform, opacity, flex;
        transition-property: transform, opacity, flex, border-color, box-shadow, background-color;
        transition-duration: 650ms, 650ms, 500ms, 320ms, 400ms, 320ms;
        transition-timing-function:
            cubic-bezier(0.22, 1, 0.36, 1),
            cubic-bezier(0.22, 1, 0.36, 1),
            cubic-bezier(0.22, 1, 0.36, 1),
            ease,
            ease,
            ease;
        transition-delay: var(--deck-delay, 0ms), var(--deck-delay, 0ms), 0ms, 0ms, 0ms, 0ms;
        cursor: pointer;
        outline: none;
    }
    .draft-deck-card:focus-visible {
        border-color: rgba(251, 113, 133, 0.75);
        box-shadow: 0 0 0 2px rgba(159, 18, 57, 0.45);
    }
    .draft-deck-card.is-revealed {
        opacity: 1;
        transform: translateX(0);
    }
    .draft-deck-card.is-active {
        background: linear-gradient(155deg, #211524 0%, #161A28 58%, #131620 100%);
        border-color: rgba(251, 113, 133, 0.48);
        box-shadow: 0 18px 40px -16px rgba(159, 18, 57, 0.52), inset 0 1px 0 rgba(251, 113, 133, 0.18);
    }
    .draft-deck-card:not(.is-active):hover {
        border-color: rgba(251, 113, 133, 0.28);
        background: #1B2030;
    }
    .draft-deck-badge {
        background: #1F2537;
        border: 1px solid #2F3750;
        color: #9CA3AF;
        transition: background-color 300ms ease, border-color 300ms ease, color 300ms ease, box-shadow 350ms ease;
    }
    .draft-deck-card.is-active .draft-deck-badge {
        background: #9F1239;
        border-color: rgba(251, 113, 133, 0.65);
        color: #FFFFFF;
        box-shadow: 0 0 18px rgba(225, 29, 72, 0.55);
    }

    @media (min-width: 1024px) {
        .draft-deck-card {
            flex: 1 1 0%;
            min-width: 0;
            height: 340px;
        }
        .draft-deck-card.is-active {
            flex: 3.4 1 0%;
        }
        .draft-deck-collapsed-label {
            opacity: 1;
            transform: translateY(0);
            transition: opacity 220ms ease 120ms, transform 280ms cubic-bezier(0.22, 1, 0.36, 1);
        }
        .draft-deck-card.is-active .draft-deck-collapsed-label {
            opacity: 0;
            transform: translateY(8px);
            pointer-events: none;
            transition-delay: 0ms;
        }
        .draft-deck-vertical-title {
            writing-mode: vertical-rl;
            transform: rotate(180deg);
        }
        .draft-deck-expanded-body {
            opacity: 0;
            transform: translateY(10px);
            pointer-events: none;
            transition: opacity 180ms ease, transform 220ms ease;
        }
        .draft-deck-card.is-active .draft-deck-expanded-body {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
            transition: opacity 320ms ease 170ms, transform 380ms cubic-bezier(0.22, 1, 0.36, 1) 140ms;
        }
    }

    @media (max-width: 1023px) {
        .draft-deck-accordion-panel {
            display: grid;
            grid-template-rows: 0fr;
            opacity: 0;
            transition: grid-template-rows 340ms cubic-bezier(0.22, 1, 0.36, 1), opacity 260ms ease;
        }
        .draft-deck-card.is-active .draft-deck-accordion-panel {
            grid-template-rows: 1fr;
            opacity: 1;
        }
        .draft-deck-accordion-inner {
            overflow: hidden;
        }
        .draft-deck-chevron {
            transition: transform 300ms cubic-bezier(0.22, 1, 0.36, 1), color 250ms ease;
        }
        .draft-deck-card.is-active .draft-deck-chevron {
            transform: rotate(180deg);
            color: #FB7185;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .draft-deck-card {
            opacity: 1 !important;
            transform: none !important;
            transition: none !important;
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

<div id="landingFlowRoot" class="space-y-0 sm:space-y-20 py-0 sm:py-2 overflow-hidden sm:overflow-visible">

    <!-- 1. HERO SECTION BANNER (Static Dark Atmospheric Photo Background, Seamlessly Fading Into Dark Body Below) -->
    <section id="landingHeroSection" class="card-custom landing-seamless-card landing-hero-surface min-h-[390px] sm:min-h-[calc(100vh-4rem)] p-5 sm:p-10 md:px-14 md:py-16 relative overflow-hidden bg-[#0B0D13] border border-[#F3E8E8] flex flex-col justify-center">
        <!-- Hero Stage Background Image (Clean, static, zero stutter) -->
        <div class="absolute inset-0 z-0 pointer-events-none">
            <img src="/images/backgrounds/landing-hero-bg.jpg"
                 alt=""
                 class="w-full h-full object-cover object-center"
                 style="filter: brightness(0.46) contrast(1.08) saturate(1.04);">
        </div>
        <!-- Smooth Readability & Crimson Ambient Vignette + Seamless Bottom Blend -->
        <div class="landing-hero-veil absolute inset-0 z-[1] bg-gradient-to-r from-[#0B0D13]/90 via-[#0B0D13]/65 to-[#0B0D13]/30 pointer-events-none"></div>
        <div class="absolute inset-0 z-[1] pointer-events-none" style="background: radial-gradient(circle at 50% 48%, rgba(159, 18, 57, 0.22) 0%, transparent 62%), linear-gradient(180deg, rgba(11, 13, 19, 0.20) 0%, rgba(11, 13, 19, 0.10) 60%, #0B0D13 100%);"></div>

        <div class="relative z-10 max-w-4xl space-y-6 py-4">
            <!-- Main Heading -->
            <div class="space-y-3">
                <h1 data-gsap-words="hero" class="text-3xl sm:text-4xl md:text-5xl font-black text-[#18181B] tracking-tight leading-[1.15]">
                    Rekomendasi <span id="rough-draft-pick" class="text-[#700B1A] inline-block px-1 whitespace-nowrap">Draft Pick</span> Mobile Legends
                </h1>
                <p data-gsap-hero-item class="text-xs sm:text-sm md:text-base text-gray-600 font-medium leading-relaxed max-w-3xl">
                    Susun komposisi tim berbasis Draft DNA dari 9 tim yang terdaftar di MPL ID
                </p>
            </div>

            <!-- Primary Call to Action Buttons -->
            <div data-gsap-hero-item class="flex items-center gap-3 flex-wrap pt-2">
                <!-- Rekomendasi Draft (Main Feature) -->
                <a href="{{ route('draft.recommendation') }}" data-motion-cta
                   class="bg-[#700B1A] hover:bg-[#550713] text-white px-6 py-3.5 rounded-2xl text-xs sm:text-sm font-extrabold uppercase tracking-wider flex items-center gap-2.5 transition-colors shadow-md shadow-[#700B1A]/20">
                    <span>Mulai Draft</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"></path>
                    </svg>
                </a>

                <!-- Login Admin Button -->
                <a href="{{ route('login') }}" data-motion-cta
                   class="bg-[#FAF8F8] hover:bg-[#FCECEE] text-gray-700 hover:text-[#700B1A] border border-[#F3E8E8] px-4 py-3.5 rounded-2xl text-xs sm:text-sm font-extrabold uppercase tracking-wider flex items-center gap-1.5 transition-colors">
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

    <!-- 2. SECTION: JELAJAHI FITUR UTAMA (ASYMMETRIC BENTO) -->
    <section>
        <!-- Bento Showcase Utama (Sesuai Pola Gambar 2: 1 Big Maroon Card Kiri + 2 Stacked Card Kanan) -->
        <div data-motion-group="features" class="card-custom landing-seamless-card p-4 sm:p-5 bg-white border border-[#F3E8E8]">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-stretch">

                <!-- Left Big Featured Maroon Card (Spans 2 stacked cards on right) -->
                <div data-motion-card="bento-hero" class="lg:col-span-7 bg-[#700B1A] text-white rounded-2xl p-6 sm:p-8 flex flex-col justify-between relative overflow-hidden group">
                    <div class="absolute -bottom-20 -right-16 w-64 h-64 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
                    <div class="relative z-10 space-y-4">
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex items-center gap-1.5 text-[10px] font-black uppercase tracking-wider bg-white/15 text-white px-3 py-1 rounded-full backdrop-blur-xs">
                                FITUR UTAMA
                            </span>
                            <div data-motion-icon class="w-10 h-10 rounded-xl bg-white/15 text-white flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"></path>
                                </svg>
                            </div>
                        </div>

                        <div class="pt-4 sm:pt-8 space-y-2">
                            <div class="text-4xl sm:text-5xl font-black tracking-tight leading-none">
                                9 Tim Pro
                            </div>
                            <h3 class="text-lg sm:text-xl font-extrabold text-rose-100 tracking-tight">
                                Simulator Rekomendasi Draft Pick 5v5
                            </h3>
                            <p class="text-xs sm:text-sm text-rose-100/85 leading-relaxed max-w-xl font-medium">
                                Simulasi pick &amp; ban berbasis Draft DNA dari 9 tim MPL ID. Dilengkapi skoring rekomendasi hero, saran ban prioritas, dan referensi match mirip.
                            </p>
                        </div>
                    </div>

                    <div class="relative z-10 pt-6 mt-4 flex items-center justify-between border-t border-white/15">
                        <a href="{{ route('draft.recommendation') }}" data-motion-cta
                           class="inline-flex items-center gap-2 bg-white text-[#700B1A] hover:bg-rose-50 px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-wider transition-colors shadow-sm">
                            <span>Buka Simulator</span>
                            <span data-motion-arrow>&rarr;</span>
                        </a>
                        <span class="text-[11px] font-bold text-rose-100/75 hidden sm:inline">
                            MPL Indonesia
                        </span>
                    </div>
                </div>

                <!-- Right Column: 2 Stacked Compact Cards -->
                <div class="lg:col-span-5 flex flex-col gap-4 justify-between">

                    <!-- Stacked Card Top: Overview MPL ID -->
                    <a href="{{ route('home') }}" data-motion-card="feature" class="flex-1 bg-[#FAF8F8] hover:bg-[#FCECEE]/45 border border-[#F3E8E8] hover:border-[#F8B4BD] rounded-2xl p-5 flex flex-col justify-between transition-colors group">
                        <div class="flex items-start justify-between gap-3">
                            <div class="space-y-1.5">
                                <span class="text-[10px] font-black uppercase tracking-wider text-gray-400">RINGKASAN</span>
                                <h3 class="font-black text-base text-[#18181B] group-hover:text-[#700B1A] transition-colors">
                                    Overview MPL ID
                                </h3>
                                <p class="text-xs text-gray-600 leading-relaxed font-medium">
                                    Statistik utama turnamen: hero paling sering di-pick &amp; ban serta rasio menang Blue vs Red side.
                                </p>
                            </div>
                            <div data-motion-icon class="w-9 h-9 rounded-xl bg-white border border-[#F3E8E8] text-[#18181B] flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="pt-3 mt-3 border-t border-[#F3E8E8]/80 flex items-center justify-between text-xs font-extrabold text-[#700B1A] uppercase tracking-wider">
                            <span>Lihat Ringkasan</span>
                            <span data-motion-arrow>&rarr;</span>
                        </div>
                    </a>

                    <!-- Stacked Card Bottom: Tier List & Performa Hero -->
                    <a href="{{ route('hero.statistics') }}" data-motion-card="feature" class="flex-1 bg-[#FAF8F8] hover:bg-[#FCECEE]/45 border border-[#F3E8E8] hover:border-[#F8B4BD] rounded-2xl p-5 flex flex-col justify-between transition-colors group">
                        <div class="flex items-start justify-between gap-3">
                            <div class="space-y-1.5">
                                <span class="text-[10px] font-black uppercase tracking-wider text-emerald-700">STATISTIK</span>
                                <h3 class="font-black text-base text-[#18181B] group-hover:text-[#700B1A] transition-colors">
                                    Tier List &amp; Performa Hero
                                </h3>
                                <p class="text-xs text-gray-600 leading-relaxed font-medium">
                                    Data Win Rate, Pick Rate, dan Ban Rate dari pertandingan asli lengkap dengan filter role.
                                </p>
                            </div>
                            <div data-motion-icon class="w-9 h-9 rounded-xl bg-white border border-[#F3E8E8] text-[#18181B] flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A2.25 2.25 0 013 18.75v-5.625zM16.5 7.5V18.75m0 0A2.25 2.25 0 0114.25 21h-2.25a2.25 2.25 0 01-2.25-2.25V9.75m6 9a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25h-2.25a2.25 2.25 0 00-2.25 2.25v1.5m6 0v7.5"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="pt-3 mt-3 border-t border-[#F3E8E8]/80 flex items-center justify-between text-xs font-extrabold text-[#700B1A] uppercase tracking-wider">
                            <span>Buka Statistik</span>
                            <span data-motion-arrow>&rarr;</span>
                        </div>
                    </a>

                </div>
            </div>
        </div>
    </section>

    <!-- 3. SECTION: CARA KERJA SISTEM (HORIZONTAL EXPANDING DRAFT DECK - 6 STEPS) -->
    @php
        $workflowSteps = [
            [
                'num' => '01',
                'tag' => 'ACUAN TIM',
                'title' => 'PILIH TIM (DRAFT DNA)',
                'desc' => 'Pilih 1 dari 9 tim MPL ID S18 sebagai acuan gaya permainan dan preferensi hero andalan tim.',
            ],
            [
                'num' => '02',
                'tag' => 'ARENA PATCH',
                'title' => 'PILIH MAP AKTIF',
                'desc' => 'Pilih salah satu dari 4 varian map aktif patch terkini, atau gunakan rekomendasi Best-Fit Map otomatis.',
            ],
            [
                'num' => '03',
                'tag' => 'SIMULATOR 5V5',
                'title' => 'INPUT PICK HERO',
                'desc' => 'Masukkan hero yang sudah dipilih tim sekutu dan tim lawan agar sistem membaca kebutuhan komposisi secara real-time.',
            ],
            [
                'num' => '04',
                'tag' => 'STABILISASI DATA',
                'title' => 'BAYESIAN SHRINKAGE',
                'desc' => 'Menstabilkan statistik hero dan riwayat pertandingan agar data dengan sampel kecil tidak bias atau menipu.',
            ],
            [
                'num' => '05',
                'tag' => 'MESIN KEPUTUSAN',
                'title' => 'SKORING 4 KRITERIA SAW',
                'desc' => 'Menggabungkan skor DNA tim, keseimbangan komposisi, rekam jejak counter, dan kecocokan map secara proporsional.',
            ],
            [
                'num' => '06',
                'tag' => 'HASIL & ANALITIK',
                'title' => 'REKOMENDASI & STATISTIK',
                'desc' => 'Menampilkan peringkat Top-10 hero terbaik, referensi match asli MPL ID, serta statistik meta dan turnamen lengkap.',
            ],
        ];
    @endphp
    <section id="draftDeckSection" class="card-custom landing-seamless-card p-5 sm:p-7 bg-[#131620] border border-[#242A3B]">
        <div class="space-y-6">
            <!-- Top Section Header -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-[#242A3B] pb-5">
                <div class="space-y-2.5 max-w-2xl">
                    <span data-gsap-fade class="inline-block text-[10px] font-black text-[#FDA4AF] uppercase tracking-wider bg-[#9F1239]/25 px-3 py-1 rounded-full border border-[#FB7185]/30">
                        CARA KERJA SISTEM
                    </span>
                    <h2 data-gsap-words="scroll" class="text-xl sm:text-2xl font-black text-white tracking-tight uppercase leading-snug">
                        ALUR KERJA METASCOUT
                    </h2>
                    <p data-gsap-fade class="text-xs sm:text-sm text-gray-400 font-medium leading-relaxed">
                        Enam tahapan terstruktur mulai dari pemilihan Draft DNA tim dan map aktif hingga perhitungan rekomendasi hero, referensi pertandingan asli, serta statistik turnamen.
                    </p>
                </div>
                <div data-gsap-fade class="hidden lg:flex items-center gap-2 text-[11px] font-bold text-gray-400">
                    <span class="w-2 h-2 rounded-full bg-[#FB7185] animate-pulse"></span>
                    <span>Arahkan kursor atau klik kartu untuk memperluas detail</span>
                </div>
            </div>

            <!-- Horizontal Expanding Draft Deck (Desktop) / Tap Accordion (Mobile) -->
            <div id="draftDeckViewport" class="w-full py-1">
                <div id="draftDeckTrack" class="flex flex-col lg:flex-row items-stretch gap-2.5 lg:gap-3">
                    @foreach($workflowSteps as $idx => $step)
                        <div class="draft-deck-card {{ $idx === 0 ? 'is-active' : '' }} p-4 lg:p-5 overflow-hidden text-left"
                             role="button"
                             tabindex="0"
                             aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}"
                             data-deck-index="{{ $idx }}"
                             style="--deck-delay: {{ $idx * 75 }}ms;">

                            <!-- DESKTOP LAYOUT (>= lg): Expanding Horizontal Deck -->
                            <div class="hidden lg:flex flex-col justify-between h-full relative">
                                <!-- Top Row: Step Number Badge + Step Tag -->
                                <div class="flex items-center justify-between gap-2 relative z-10">
                                    <div class="draft-deck-badge w-10 h-10 rounded-xl flex items-center justify-center font-black text-xs tracking-wider flex-shrink-0">
                                        {{ $step['num'] }}
                                    </div>
                                    <span class="draft-deck-expanded-body text-[10px] font-black uppercase tracking-widest text-[#FDA4AF] bg-[#9F1239]/25 border border-[#FB7185]/25 px-2.5 py-1 rounded-full whitespace-nowrap">
                                        {{ $step['tag'] }}
                                    </span>
                                </div>

                                <!-- Collapsed State Label (Vertical clean title when narrow) -->
                                <div class="draft-deck-collapsed-label absolute inset-x-0 bottom-0 top-14 flex items-center justify-center pointer-events-none">
                                    <span class="draft-deck-vertical-title text-[11px] font-extrabold uppercase tracking-[0.14em] text-gray-300 whitespace-nowrap select-none">
                                        {{ $step['title'] }}
                                    </span>
                                </div>

                                <!-- Expanded State Body (Fixed inner width to avoid text reflow during 500ms flex transition) -->
                                <div class="draft-deck-expanded-body mt-auto pt-5 relative z-10 overflow-hidden">
                                    <div class="lg:w-[290px] xl:w-[355px] space-y-2.5">
                                        <h3 class="text-base xl:text-lg font-black uppercase tracking-tight text-white leading-snug">
                                            {{ $step['title'] }}
                                        </h3>
                                        <p class="text-xs xl:text-[13px] text-gray-300 font-medium leading-relaxed">
                                            {{ $step['desc'] }}
                                        </p>
                                        <div class="pt-3 border-t border-white/10 flex items-center justify-between text-[10px] font-bold uppercase tracking-wider text-gray-400">
                                            <span>Tahap {{ $step['num'] }} / 06</span>
                                            <span class="inline-flex items-center gap-1.5 text-[#FDA4AF]">
                                                <span class="w-1.5 h-1.5 rounded-full bg-[#FB7185]"></span>
                                                Aktif
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- MOBILE / TABLET LAYOUT (< lg): Compact Tap-to-Expand Accordion -->
                            <div class="lg:hidden">
                                <div class="flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="draft-deck-badge w-8 h-8 rounded-lg flex items-center justify-center font-black text-xs flex-shrink-0">
                                            {{ $step['num'] }}
                                        </div>
                                        <div class="min-w-0">
                                            <span class="block text-[9px] font-extrabold uppercase tracking-wider text-[#FDA4AF]/90">{{ $step['tag'] }}</span>
                                            <h3 class="text-xs sm:text-sm font-black uppercase tracking-tight text-white truncate">
                                                {{ $step['title'] }}
                                            </h3>
                                        </div>
                                    </div>
                                    <svg class="draft-deck-chevron w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"></path>
                                    </svg>
                                </div>
                                <div class="draft-deck-accordion-panel">
                                    <div class="draft-deck-accordion-inner">
                                        <p class="pt-3 mt-3 border-t border-white/10 text-xs text-gray-300 font-medium leading-relaxed">
                                            {{ $step['desc'] }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- 4. SECTION: REQUEST AKSES ADMIN -->
    <section data-motion-group="callout">
        <div data-motion-card="callout" class="card-custom landing-seamless-card p-6 sm:p-8 bg-gradient-to-r from-[#18181B] to-[#27272A] text-white border-0 flex flex-col md:flex-row items-start md:items-center justify-between gap-6 shadow-md">
            <div class="space-y-2 max-w-2xl">
                <div data-gsap-fade class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-gray-300">PENGAJUAN AKSES ADMIN</span>
                </div>
                <h3 data-gsap-words="scroll" class="text-xl sm:text-2xl font-black tracking-tight uppercase">
                    Ingin Bergabung &amp; Kelola Data Turnamen?
                </h3>
                <p data-gsap-fade class="text-xs text-gray-400 font-medium leading-relaxed">
                    Ajukan akses sebagai admin atau kontributor data untuk memperbarui dataset pertandingan MPL ID, sinkronisasi Liquipedia, serta pemeliharaan katalog hero.
                </p>
            </div>

            <div class="flex items-center gap-2.5 flex-wrap flex-shrink-0">
                @if(session('admin_logged_in'))
                    <a href="{{ route('admin.dashboard') }}" data-motion-cta
                       class="bg-[#700B1A] hover:bg-[#550713] text-white px-5 py-3 rounded-xl text-xs font-black uppercase tracking-wider flex items-center gap-2 transition-colors shadow-sm">
                        <span>Masuk Admin Console</span>
                        <span>&rarr;</span>
                    </a>
                @else
                    <button type="button" onclick="openLandingRequestModal()" data-motion-cta
                            class="bg-white hover:bg-gray-100 text-[#18181B] px-5 py-3 rounded-xl text-xs font-black uppercase tracking-wider flex items-center gap-2 transition-colors shadow-sm cursor-pointer">
                        <span>Request Akses Admin</span>
                        <span>&rarr;</span>
                    </button>
                    <a href="{{ route('login') }}" data-motion-cta
                       class="bg-white/10 hover:bg-white/15 text-white border border-white/15 px-4 py-3 rounded-xl text-xs font-black uppercase tracking-wider flex items-center gap-1.5 transition-colors">
                        <span>Login</span>
                    </a>
                @endif
            </div>
        </div>
    </section>

</div>

<!-- MODAL REQUEST AKSES ADMIN -->
<div id="landingRequestModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-black/55 backdrop-blur-xs">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-7 shadow-2xl border border-[#F3E8E8] relative max-h-[92vh] overflow-y-auto">
        <div class="flex items-start justify-between pb-4 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-[#FCECEE] flex items-center justify-center text-[#700B1A] flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-black text-[#18181B] tracking-tight uppercase">
                        Request Akses Admin
                    </h3>
                    <p class="text-xs text-gray-500 mt-0.5">
                        Lengkapi data berikut untuk mengajukan akses pengelola MetaScout.
                    </p>
                </div>
            </div>
            <button type="button" onclick="closeLandingRequestModal()" class="text-gray-400 hover:text-gray-700 p-1.5 rounded-full hover:bg-gray-100 transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form action="{{ route('admin.request.access') }}" method="POST" class="space-y-4 mt-5">
            @csrf

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                    Nama Lengkap <span class="text-red-500">*</span>
                </label>
                <input type="text" name="name" required placeholder="Masukkan nama lengkap Anda"
                       class="w-full px-4 py-2.5 bg-[#FAF8F8] border border-[#F3E8E8] rounded-xl text-xs font-semibold focus:outline-none focus:border-[#700B1A] focus:bg-white transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                    Alamat Email <span class="text-red-500">*</span>
                </label>
                <input type="email" name="email" required placeholder="nama@email.com"
                       class="w-full px-4 py-2.5 bg-[#FAF8F8] border border-[#F3E8E8] rounded-xl text-xs font-semibold focus:outline-none focus:border-[#700B1A] focus:bg-white transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                    Peran / Afiliasi <span class="text-red-500">*</span>
                </label>
                <select name="role" required class="w-full px-4 py-2.5 bg-[#FAF8F8] border border-[#F3E8E8] rounded-xl text-xs font-semibold focus:outline-none focus:border-[#700B1A] focus:bg-white transition">
                    <option value="Data Entry Turnamen">Data Entry Turnamen</option>
                    <option value="Data Analyst / Coach Tim Esports">Data Analyst / Coach Tim Esports</option>
                    <option value="Kontributor Independen MLBB">Kontributor Independen MLBB</option>
                    <option value="Peneliti / Akademik">Peneliti / Akademik</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                    Alasan Pengajuan <span class="text-red-500">*</span>
                </label>
                <textarea name="reason" rows="3" required placeholder="Jelaskan alasan Anda ingin mendapatkan akses admin MetaScout..."
                          class="w-full px-4 py-2.5 bg-[#FAF8F8] border border-[#F3E8E8] rounded-xl text-xs font-semibold focus:outline-none focus:border-[#700B1A] focus:bg-white transition resize-none"></textarea>
            </div>

            <div class="bg-[#FAF8F8] border border-[#F3E8E8] rounded-xl p-3 text-[11px] text-gray-500 leading-relaxed flex items-start gap-2">
                <span class="text-[#700B1A] font-bold text-sm">ℹ</span>
                <span>Pengajuan Anda akan ditinjau terlebih dahulu. Kredensial akses akan dikirimkan ke alamat email yang terdaftar.</span>
            </div>

            <div class="pt-2 flex items-center justify-end gap-2">
                <button type="button" onclick="closeLandingRequestModal()"
                        class="px-4 py-2.5 text-xs font-bold text-gray-600 hover:bg-gray-100 rounded-xl transition cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="bg-[#700B1A] hover:bg-[#550713] text-white text-xs font-bold py-2.5 px-5 rounded-xl transition shadow-sm uppercase tracking-wider cursor-pointer">
                    Kirim Pengajuan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<!-- Rough Notation -->
<script src="https://cdn.jsdelivr.net/npm/rough-notation@0.5.1/lib/rough-notation.iife.js"></script>
<!-- Lenis Smooth Scroll + GSAP & ScrollTrigger -->
<script src="https://unpkg.com/lenis@1.3.30/dist/lenis.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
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

    // 2. GSAP + SCROLLTRIGGER: CLEAN SMOOTH WORD-BY-WORD REVEAL
    if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') return;
    gsap.registerPlugin(ScrollTrigger);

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
                    start: 'top 84%',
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

    // Play cinematic "D" -> per-letter slide to "Draft Pick" -> FLIP shrink/glide into #rough-draft-pick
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

            // Prepare exact target widths for smooth right-slide per character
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

            // Stage 1: "D" emerges centered
            tl.to(letterD, {
                opacity: 1,
                scale: 1,
                y: 0,
                duration: 0.30,
                ease: 'back.out(1.7)',
            });

            // Stage 2: "r a f t   P i c k" slides out letter-by-letter to the right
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

            // Stage 3: Pause briefly on centered "Draft Pick" then FLIP shrink + glide to hero heading slot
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

                // Smooth transparent reveal of the real hero background (overlay wrapper itself has no solid bg)
                if (introBg) {
                    flightTl.to(introBg, {
                        opacity: 0,
                        duration: 0.80,
                        ease: 'power2.inOut',
                    }, 0.06);
                }

                // Reveal surrounding hero words ("Rekomendasi", "Mobile Legends") just as it lands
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

                // Crossfade intro "Draft Pick" right onto real #rough-draft-pick, then trigger RoughNotation highlight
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

    // 2b. HORIZONTAL EXPANDING DRAFT DECK (IntersectionObserver Scroll Reveal + Hover/Click Expand)
    const deckSection = document.getElementById('draftDeckSection');
    const deckCards = Array.from(document.querySelectorAll('#draftDeckTrack .draft-deck-card'));
    if (deckCards.length) {
        const setActiveDeckCard = (targetCard) => {
            deckCards.forEach((card) => {
                const isTarget = card === targetCard;
                card.classList.toggle('is-active', isTarget);
                card.setAttribute('aria-expanded', isTarget ? 'true' : 'false');
            });
        };

        const supportsHover = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;
        deckCards.forEach((card) => {
            card.addEventListener('mouseenter', () => {
                if (supportsHover && window.innerWidth >= 1024) {
                    setActiveDeckCard(card);
                }
            });
            card.addEventListener('click', () => {
                setActiveDeckCard(card);
            });
            card.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    setActiveDeckCard(card);
                }
            });
        });

        const revealDeckCards = () => {
            requestAnimationFrame(() => {
                deckCards.forEach((card) => {
                    card.classList.add('is-revealed');
                });
            });
        };

        if (prefersReducedMotion || !('IntersectionObserver' in window)) {
            deckCards.forEach((card) => card.classList.add('is-revealed'));
        } else if (deckSection) {
            let hasRevealed = false;
            const deckObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting && !hasRevealed) {
                        hasRevealed = true;
                        revealDeckCards();
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.14 });
            deckObserver.observe(deckSection);
        }
    }

    document.querySelectorAll('[data-gsap-fade]').forEach((el) => {
        gsap.from(el, {
            y: 16,
            opacity: 0,
            duration: 0.65,
            ease: 'power2.out',
            clearProps: 'transform',
            scrollTrigger: {
                trigger: el,
                start: 'top 88%',
                once: true,
            },
        });
    });

    // Ambient glow scroll parallax via ScrollTrigger
    document.querySelectorAll('[data-gsap-parallax]').forEach((glow) => {
        const dir = Number(glow.dataset.gsapParallax) || 1;
        gsap.to(glow, {
            y: dir * 48,
            ease: 'none',
            scrollTrigger: {
                trigger: glow.closest('section'),
                start: 'top top',
                end: 'bottom top',
                scrub: 0.8,
            },
        });
    });

    if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(() => ScrollTrigger.refresh());
    }
});
</script>

<!-- Motion (motion.dev): Card Entrance & Spring Hover -->
<script type="module">
import { animate, inView, hover, press, stagger } from "https://cdn.jsdelivr.net/npm/motion@12/+esm";

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
if (!prefersReducedMotion) {
    // 1. Persiapan state awal kartu sebelum masuk viewport
    const allCards = document.querySelectorAll('[data-motion-card]');
    allCards.forEach((card) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(26px) scale(0.97)';
    });

    // 2. Animasi masuk berurutan (stagger) per grup kartu saat discroll ke viewport
    const enteredGroups = new WeakSet();
    document.querySelectorAll('[data-motion-group]').forEach((group) => {
        const cards = Array.from(group.querySelectorAll('[data-motion-card]'));
        if (!cards.length) return;

        const isMetrics = group.dataset.motionGroup === 'metrics';
        inView(group, () => {
            if (enteredGroups.has(group)) return;
            enteredGroups.add(group);

            animate(
                cards,
                {
                    opacity: [0, 1],
                    y: [28, 0],
                    scale: [0.97, 1],
                },
                {
                    duration: 0.6,
                    delay: stagger(0.08),
                    ease: [0.22, 1, 0.36, 1],
                }
            );
        }, { amount: isMetrics ? 0.05 : 0.14 });
    });

    // 3. Animasi hover spring untuk Bento Hero Maroon Card & Feature Cards
    hover('[data-motion-card="bento-hero"]', (card) => {
        const icon = card.querySelector('[data-motion-icon]');
        const arrow = card.querySelector('[data-motion-arrow]');

        animate(
            card,
            {
                y: -6,
                scale: 1.012,
                boxShadow: '0 24px 48px -16px rgba(112, 11, 26, 0.42)',
            },
            { type: 'spring', stiffness: 340, damping: 24 }
        );
        if (icon) animate(icon, { scale: 1.1, rotate: -6 }, { type: 'spring', stiffness: 420, damping: 20 });
        if (arrow) animate(arrow, { x: 4 }, { type: 'spring', stiffness: 420, damping: 22 });

        return () => {
            animate(
                card,
                { y: 0, scale: 1, boxShadow: 'none' },
                { type: 'spring', stiffness: 320, damping: 26 }
            );
            if (icon) animate(icon, { scale: 1, rotate: 0 }, { type: 'spring', stiffness: 380, damping: 24 });
            if (arrow) animate(arrow, { x: 0 }, { type: 'spring', stiffness: 380, damping: 24 });
        };
    });

    hover('[data-motion-card="feature"]', (card) => {
        const icon = card.querySelector('[data-motion-icon]');
        const arrow = card.querySelector('[data-motion-arrow]');

        animate(
            card,
            {
                y: -5,
                scale: 1.014,
                boxShadow: '0 16px 32px -12px rgba(112, 11, 26, 0.14), 0 4px 10px rgba(0, 0, 0, 0.03)',
            },
            { type: 'spring', stiffness: 360, damping: 24 }
        );
        if (icon) {
            animate(icon, { scale: 1.1, rotate: -4 }, { type: 'spring', stiffness: 420, damping: 20 });
        }
        if (arrow) {
            animate(arrow, { x: 4 }, { type: 'spring', stiffness: 420, damping: 22 });
        }

        return () => {
            animate(
                card,
                {
                    y: 0,
                    scale: 1,
                    boxShadow: 'none',
                },
                { type: 'spring', stiffness: 340, damping: 26 }
            );
            if (icon) {
                animate(icon, { scale: 1, rotate: 0 }, { type: 'spring', stiffness: 380, damping: 24 });
            }
            if (arrow) {
                animate(arrow, { x: 0 }, { type: 'spring', stiffness: 380, damping: 24 });
            }
        };
    });

    // 4. Animasi hover spring untuk Metric Cards & Step Cards
    hover('[data-motion-card="metric"], [data-motion-card="step"]', (card) => {
        const badge = card.querySelector('[data-motion-badge]');

        animate(
            card,
            {
                y: -4,
                scale: 1.018,
                boxShadow: '0 12px 24px -10px rgba(112, 11, 26, 0.12)',
            },
            { type: 'spring', stiffness: 380, damping: 25 }
        );
        if (badge) {
            animate(badge, { scale: 1.12, rotate: 4 }, { type: 'spring', stiffness: 420, damping: 20 });
        }

        return () => {
            animate(
                card,
                { y: 0, scale: 1, boxShadow: 'none' },
                { type: 'spring', stiffness: 360, damping: 26 }
            );
            if (badge) {
                animate(badge, { scale: 1, rotate: 0 }, { type: 'spring', stiffness: 380, damping: 24 });
            }
        };
    });

    // 5. Animasi hover subtle untuk Admin Callout Card
    hover('[data-motion-card="callout"]', (card) => {
        animate(
            card,
            { y: -3, scale: 1.006, boxShadow: '0 22px 40px -16px rgba(24, 24, 27, 0.35)' },
            { type: 'spring', stiffness: 320, damping: 26 }
        );
        return () => {
            animate(
                card,
                { y: 0, scale: 1, boxShadow: '0 4px 6px -1px rgba(0, 0, 0, 0.1)' },
                { type: 'spring', stiffness: 320, damping: 26 }
            );
        };
    });

    // 6. Micro-interaction hover & press pada CTA Buttons
    hover('[data-motion-cta]', (btn) => {
        animate(btn, { scale: 1.03, y: -1 }, { type: 'spring', stiffness: 450, damping: 24 });
        return () => animate(btn, { scale: 1, y: 0 }, { type: 'spring', stiffness: 450, damping: 24 });
    });
    press('[data-motion-cta]', (btn) => {
        animate(btn, { scale: 0.97 }, { duration: 0.1 });
        return () => animate(btn, { scale: 1 }, { type: 'spring', stiffness: 500, damping: 25 });
    });
}
</script>

<script>
function openLandingRequestModal() {
    const modal = document.getElementById('landingRequestModal');
    if (modal) {
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        if (window.__metaScoutLenis) window.__metaScoutLenis.stop();
    }
}

function closeLandingRequestModal() {
    const modal = document.getElementById('landingRequestModal');
    if (modal) {
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
        if (window.__metaScoutLenis) window.__metaScoutLenis.start();
    }
}

document.getElementById('landingRequestModal')?.addEventListener('click', function (e) {
    if (e.target === this) closeLandingRequestModal();
});

document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeLandingRequestModal();
});
</script>
@endpush
