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
    @keyframes landingHeroDrift {
        0%   { transform: scale(1.06) translate3d(0px, 0px, 0px); }
        50%  { transform: scale(1.11) translate3d(-10px, -6px, 0px); }
        100% { transform: scale(1.06) translate3d(0px, 0px, 0px); }
    }
    .landing-hero-drift {
        animation: landingHeroDrift 15s ease-in-out infinite;
        will-change: transform;
    }
    @media (prefers-reduced-motion: reduce) {
        .landing-hero-drift {
            animation: none;
            transform: scale(1.04);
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
<!-- LANDING CINEMATIC INTRO OVERLAY ("D" -> "Draft Pick" -> Shrink to Hero Heading) -->
<div id="landingDraftIntroOverlay"
     aria-hidden="true"
     class="fixed inset-0 z-[9990] flex items-center justify-center overflow-hidden bg-[#0B0D13] select-none pointer-events-none"
     style="display: none;">
    <div id="landingIntroBgLayer" class="absolute inset-0">
        <img src="/images/backgrounds/landing-hero-bg.jpg"
             alt=""
             class="w-full h-full object-cover object-center"
             style="filter: brightness(0.42) contrast(1.08) saturate(1.05); transform: scale(1.06);">
        <div class="absolute inset-0 bg-[#0B0D13]/68"></div>
        <div class="absolute inset-0" style="background: radial-gradient(circle at 50% 50%, rgba(159, 18, 57, 0.28) 0%, rgba(11, 13, 19, 0.55) 60%, rgba(11, 13, 19, 0.92) 100%);"></div>
    </div>

    <div id="landingIntroWord"
         class="relative z-10 inline-flex items-baseline justify-center whitespace-nowrap font-black tracking-tight text-4xl sm:text-6xl md:text-7xl lg:text-8xl leading-[1.15] text-[#FFE4E6] drop-shadow-[0_10px_36px_rgba(159,18,57,0.55)]">
        <span id="landingIntroLetterD" class="inline-block text-[#FB7185]">D</span><span class="landing-intro-char-wrap" style="display:inline-flex; overflow:hidden; width:0px; opacity:0; vertical-align:bottom;"><span class="landing-intro-char" style="display:inline-block;">r</span></span><span class="landing-intro-char-wrap" style="display:inline-flex; overflow:hidden; width:0px; opacity:0; vertical-align:bottom;"><span class="landing-intro-char" style="display:inline-block;">a</span></span><span class="landing-intro-char-wrap" style="display:inline-flex; overflow:hidden; width:0px; opacity:0; vertical-align:bottom;"><span class="landing-intro-char" style="display:inline-block;">f</span></span><span class="landing-intro-char-wrap" style="display:inline-flex; overflow:hidden; width:0px; opacity:0; vertical-align:bottom;"><span class="landing-intro-char" style="display:inline-block;">t</span></span><span class="landing-intro-char-wrap" style="display:inline-flex; overflow:hidden; width:0px; opacity:0; vertical-align:bottom;"><span class="landing-intro-char" style="display:inline-block;">&nbsp;</span></span><span class="landing-intro-char-wrap" style="display:inline-flex; overflow:hidden; width:0px; opacity:0; vertical-align:bottom;"><span class="landing-intro-char text-white" style="display:inline-block;">P</span></span><span class="landing-intro-char-wrap" style="display:inline-flex; overflow:hidden; width:0px; opacity:0; vertical-align:bottom;"><span class="landing-intro-char text-white" style="display:inline-block;">i</span></span><span class="landing-intro-char-wrap" style="display:inline-flex; overflow:hidden; width:0px; opacity:0; vertical-align:bottom;"><span class="landing-intro-char text-white" style="display:inline-block;">c</span></span><span class="landing-intro-char-wrap" style="display:inline-flex; overflow:hidden; width:0px; opacity:0; vertical-align:bottom;"><span class="landing-intro-char text-white" style="display:inline-block;">k</span></span>
    </div>
</div>
<script>
    (function () {
        const reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const overlay = document.getElementById('landingDraftIntroOverlay');
        if (!reduce && overlay) {
            overlay.style.display = 'flex';
            window.__landingIntroActive = true;
            setTimeout(() => {
                if (overlay && overlay.style.display !== 'none' && !window.__landingIntroRunning) {
                    overlay.style.display = 'none';
                }
            }, 4200);
        }
    })();
</script>

<div id="landingFlowRoot" class="space-y-0 sm:space-y-20 py-0 sm:py-2 overflow-hidden sm:overflow-visible">

    <!-- 1. HERO SECTION BANNER -->
    <section id="landingHeroSection" class="card-custom landing-seamless-card landing-hero-surface min-h-[390px] sm:min-h-[calc(100vh-4rem)] p-5 sm:p-10 md:px-14 md:py-16 relative overflow-hidden bg-[#0B0D13] border border-[#F3E8E8] flex flex-col justify-center">
        <!-- Hero Stage Background Image + Parallax & Ken Burns Drift -->
        <div id="landingHeroParallaxLayer" class="absolute inset-0 z-0 pointer-events-none transition-transform duration-300 ease-out" style="transform: scale(1.06);">
            <img src="/images/backgrounds/landing-hero-bg.jpg"
                 alt=""
                 class="w-full h-full object-cover object-center landing-hero-drift"
                 style="filter: brightness(0.62) contrast(1.08) saturate(1.05);">
        </div>
        <!-- Readability Gradient Veil (Left dark for text contrast, right preserves city & crystal glow) -->
        <div class="landing-hero-veil absolute inset-0 z-[1] bg-gradient-to-r from-[#0B0D13]/92 via-[#0B0D13]/68 to-[#0B0D13]/25 pointer-events-none"></div>
        <div class="absolute inset-0 z-[1] pointer-events-none" style="background: radial-gradient(circle at 76% 68%, rgba(168, 85, 247, 0.16), transparent 55%);"></div>
        <!-- Floating Crystal Embers Canvas -->
        <canvas id="landingEmberCanvas" class="absolute inset-0 w-full h-full z-[2] pointer-events-none"></canvas>
        <!-- Subtle Ambient Glow -->
        <div data-gsap-parallax="1" class="absolute -top-24 -right-24 w-96 h-96 bg-[#700B1A]/5 rounded-full blur-3xl pointer-events-none z-[1]"></div>
        <div data-gsap-parallax="-1" class="absolute -bottom-24 -left-24 w-80 h-80 bg-[#700B1A]/5 rounded-full blur-3xl pointer-events-none z-[1]"></div>

        <div class="relative z-10 max-w-4xl space-y-6 py-4">
            <!-- Main Heading -->
            <div class="space-y-3">
                <h1 data-gsap-words="hero" class="text-3xl sm:text-4xl md:text-5xl font-black text-[#18181B] tracking-tight leading-[1.15]">
                    Rekomendasi <span id="rough-draft-pick" class="text-[#700B1A] inline-block px-1">Draft Pick</span> Mobile Legends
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

    <!-- 3. SECTION: CARA KERJA SISTEM (ASYMMETRIC BENTO WORKFLOW) -->
    <section class="card-custom landing-seamless-card p-5 sm:p-7 bg-white border border-[#F3E8E8]">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">

            <!-- Left Column (5 cols): Editorial Intro Card -->
            <div class="lg:col-span-5 bg-[#FAF8F8] border border-[#F3E8E8] rounded-2xl p-6 flex flex-col justify-center">
                <div class="space-y-3">
                    <span data-gsap-fade class="inline-block text-[10px] font-black text-[#700B1A] uppercase tracking-wider bg-[#FCECEE] px-3 py-1 rounded-full border border-[#F8B4BD]">
                        CARA KERJA SISTEM
                    </span>
                    <h2 data-gsap-words="scroll" class="text-xl sm:text-2xl font-black text-[#18181B] tracking-tight uppercase leading-snug">
                        Alur Kerja MetaScout
                    </h2>
                    <p data-gsap-fade class="text-xs text-gray-600 font-medium leading-relaxed">
                        Tahapan pemilihan Draft DNA tim hingga menghasilkan peringkat rekomendasi hero dan referensi pertandingan asli MPL ID.
                    </p>
                </div>
            </div>

            <!-- Right Column (7 cols): 4 Vertical Step Cards -->
            <div data-motion-group="steps" class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-3">

                <div data-motion-card="step" class="p-4 rounded-2xl bg-[#FAF8F8] border border-[#F3E8E8] hover:border-[#F8B4BD] transition-colors flex flex-col justify-between">
                    <div class="flex items-center gap-2.5 mb-2">
                        <div data-motion-badge class="w-7 h-7 rounded-lg bg-[#700B1A] text-white flex items-center justify-center font-black text-xs shadow-sm flex-shrink-0">
                            1
                        </div>
                        <h4 class="font-black text-xs uppercase text-[#18181B]">Pilih Tim (Draft DNA)</h4>
                    </div>
                    <p class="text-[11px] text-gray-600 font-medium leading-relaxed">
                        Tentukan 1 dari 9 tim MPL ID sebagai acuan hero pool, lalu masukkan kondisi ban dan pick saat ini.
                    </p>
                </div>

                <div data-motion-card="step" class="p-4 rounded-2xl bg-[#FAF8F8] border border-[#F3E8E8] hover:border-[#F8B4BD] transition-colors flex flex-col justify-between">
                    <div class="flex items-center gap-2.5 mb-2">
                        <div data-motion-badge class="w-7 h-7 rounded-lg bg-[#700B1A] text-white flex items-center justify-center font-black text-xs shadow-sm flex-shrink-0">
                            2
                        </div>
                        <h4 class="font-black text-xs uppercase text-[#18181B]">Bayesian &amp; Fallback Meta</h4>
                    </div>
                    <p class="text-[11px] text-gray-600 font-medium leading-relaxed">
                        Sistem menstabilkan win rate histori tim tersebut, dan otomatis memakai prior meta MPL ID jika sampel kosong.
                    </p>
                </div>

                <div data-motion-card="step" class="p-4 rounded-2xl bg-[#FAF8F8] border border-[#F3E8E8] hover:border-[#F8B4BD] transition-colors flex flex-col justify-between">
                    <div class="flex items-center gap-2.5 mb-2">
                        <div data-motion-badge class="w-7 h-7 rounded-lg bg-[#700B1A] text-white flex items-center justify-center font-black text-xs shadow-sm flex-shrink-0">
                            3
                        </div>
                        <h4 class="font-black text-xs uppercase text-[#18181B]">Pembobotan Skoring (SAW)</h4>
                    </div>
                    <p class="text-[11px] text-gray-600 font-medium leading-relaxed">
                        Menghitung skor akhir tiap hero dari kesesuaian Draft DNA tim, sinergi sekutu, counter lawan, dan kelengkapan role.
                    </p>
                </div>

                <div data-motion-card="step" class="p-4 rounded-2xl bg-[#FAF8F8] border border-[#F3E8E8] hover:border-[#F8B4BD] transition-colors flex flex-col justify-between">
                    <div class="flex items-center gap-2.5 mb-2">
                        <div data-motion-badge class="w-7 h-7 rounded-lg bg-[#700B1A] text-white flex items-center justify-center font-black text-xs shadow-sm flex-shrink-0">
                            4
                        </div>
                        <h4 class="font-black text-xs uppercase text-[#18181B]">Rekomendasi &amp; Match Mirip</h4>
                    </div>
                    <p class="text-[11px] text-gray-600 font-medium leading-relaxed">
                        Menampilkan urutan rekomendasi hero terbaik beserta 2–3 referensi pertandingan asli MPL ID yang mendekati.
                    </p>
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

    // 0. HERO PARALLAX & FLOATING CRYSTAL EMBERS
    const heroSection = document.getElementById('landingHeroSection');
    const heroParallaxLayer = document.getElementById('landingHeroParallaxLayer');
    const emberCanvas = document.getElementById('landingEmberCanvas');

    if (heroSection && heroParallaxLayer) {
        heroSection.addEventListener('mousemove', (e) => {
            const rect = heroSection.getBoundingClientRect();
            const nx = ((e.clientX - rect.left) / rect.width) - 0.5;
            const ny = ((e.clientY - rect.top) / rect.height) - 0.5;
            heroParallaxLayer.style.transform = `translate3d(${(-nx * 16).toFixed(1)}px, ${(-ny * 10).toFixed(1)}px, 0) scale(1.06)`;
        }, { passive: true });
        heroSection.addEventListener('mouseleave', () => {
            heroParallaxLayer.style.transform = 'translate3d(0px, 0px, 0) scale(1.06)';
        });
    }

    if (emberCanvas) {
        const ctx = emberCanvas.getContext('2d');
        if (ctx) {
            let sparks = [];
            const resizeCanvas = () => {
                const dpr = Math.min(window.devicePixelRatio || 1, 2);
                const w = emberCanvas.clientWidth;
                const h = emberCanvas.clientHeight;
                emberCanvas.width = w * dpr;
                emberCanvas.height = h * dpr;
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
                sparks = Array.from({ length: 30 }, () => ({
                    x: Math.random() * w,
                    y: Math.random() * h,
                    r: 1 + Math.random() * 2,
                    vy: -(0.22 + Math.random() * 0.52),
                    vx: (Math.random() - 0.5) * 0.35,
                    alpha: 0.28 + Math.random() * 0.52,
                    hue: Math.random() > 0.42 ? '192, 132, 252' : '251, 113, 133',
                }));
            };
            resizeCanvas();
            window.addEventListener('resize', resizeCanvas, { passive: true });

            const drawEmbers = () => {
                const w = emberCanvas.clientWidth;
                const h = emberCanvas.clientHeight;
                ctx.clearRect(0, 0, w, h);
                for (const s of sparks) {
                    s.x += s.vx;
                    s.y += s.vy;
                    if (s.y < -8) {
                        s.y = h + 6;
                        s.x = Math.random() * w;
                    }
                    if (s.x < -8) s.x = w + 6;
                    if (s.x > w + 8) s.x = -6;
                    ctx.beginPath();
                    ctx.arc(s.x, s.y, s.r, 0, Math.PI * 2);
                    ctx.fillStyle = `rgba(${s.hue}, ${s.alpha})`;
                    ctx.fill();
                }
                requestAnimationFrame(drawEmbers);
            };
            requestAnimationFrame(drawEmbers);
        }
    }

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

    // 2. GSAP + SCROLLTRIGGER: LANDING CINEMATIC INTRO ("D" -> "Draft Pick" -> FLIP) & WORD REVEAL
    const introOverlay = document.getElementById('landingDraftIntroOverlay');
    const dismissLandingIntroFallback = () => {
        if (introOverlay) introOverlay.style.display = 'none';
        window.__landingIntroActive = false;
    };

    if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') {
        dismissLandingIntroFallback();
        return;
    }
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
                Array.from(node.childNodes).forEach((child) => processNode(child, node));
            }
        }

        Array.from(root.childNodes).forEach((child) => processNode(child, root));
        return words;
    }

    const heroItems = document.querySelectorAll('[data-gsap-hero-item]');
    let heroWordNodes = [];
    let showDraftPickRoughNotationFn = null;

    document.querySelectorAll('[data-gsap-words]').forEach((heading) => {
        const mode = heading.dataset.gsapWords;
        const wordNodes = splitHeadingIntoWords(heading);
        if (!wordNodes.length) return;

        gsap.set(wordNodes, {
            yPercent: 115,
            opacity: 0,
            rotateX: 12,
            transformOrigin: '0% 100%',
        });

        const animConfig = {
            yPercent: 0,
            opacity: 1,
            rotateX: 0,
            duration: 0.72,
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
            const showDraftPickRoughNotation = () => {
                if (roughShown) return;
                roughShown = true;
                if (document.fonts && document.fonts.ready) {
                    document.fonts.ready.then(() => requestAnimationFrame(() => renderDraftPickRoughNotation(true)));
                } else {
                    requestAnimationFrame(() => renderDraftPickRoughNotation(true));
                }
            };
            showDraftPickRoughNotationFn = showDraftPickRoughNotation;

            window.addEventListener('metascout:theme-change', () => {
                if (roughShown) {
                    requestAnimationFrame(() => renderDraftPickRoughNotation(true));
                }
            });

            if (!window.__landingIntroActive) {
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
                    start: 'top 82%',
                    once: true,
                },
            });
        }
    });

    if (heroItems.length) {
        if (!window.__landingIntroActive) {
            gsap.from(heroItems, {
                y: 18,
                opacity: 0,
                duration: 0.6,
                stagger: 0.09,
                delay: 0.14,
                ease: 'power2.out',
                clearProps: 'transform',
            });
        } else {
            gsap.set(heroItems, { y: 18, opacity: 0 });
        }
    }

    // Play cinematic "D" -> per-letter slide to "Draft Pick" -> shrink/glide into #rough-draft-pick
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

            // Make surrounding words ready while keeping Draft Pick slot hidden until FLIP lands
            const draftPickWords = heroWordNodes.filter((n) => draftPickTarget.contains(n));
            const outerHeroWords = heroWordNodes.filter((n) => !draftPickTarget.contains(n));

            gsap.set(letterD, { opacity: 0, scale: 0.72, y: 10 });
            gsap.set(chars, { xPercent: -105 });
            gsap.set(draftPickTarget, { opacity: 0 });
            gsap.set(draftPickWords, { yPercent: 0, opacity: 1, rotateX: 0 });

            const tl = gsap.timeline();

            // Phase 1: "D" emerges centered
            tl.to(letterD, {
                opacity: 1,
                scale: 1,
                y: 0,
                duration: 0.30,
                ease: 'back.out(1.7)',
            });

            // Phase 2: "r a f t   P i c k" slides out letter-by-letter to the right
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

            // Phase 3: Pause briefly on centered "Draft Pick" then FLIP shrink + glide to hero heading slot
            const flyAt = 0.24 + (charWraps.length * 0.052) + 0.34;

            tl.call(() => {
                const fromRect = introWord.getBoundingClientRect();
                const toRect = draftPickTarget.getBoundingClientRect();

                const dx = (toRect.left + (toRect.width / 2)) - (fromRect.left + (fromRect.width / 2));
                const dy = (toRect.top + (toRect.height / 2)) - (fromRect.top + (fromRect.height / 2));
                const targetScale = Math.max(0.24, Math.min(0.95, toRect.width / Math.max(1, fromRect.width)));

                const flightTl = gsap.timeline();
                flightTl.to(introWord, {
                    x: dx,
                    y: dy,
                    scale: targetScale,
                    duration: 0.78,
                    ease: 'power3.inOut',
                }, 0);

                if (introBg) {
                    flightTl.to(introBg, {
                        opacity: 0,
                        duration: 0.62,
                        ease: 'power2.inOut',
                    }, 0.08);
                }

                // Reveal surrounding hero words ("Rekomendasi", "Mobile Legends") just as it lands
                if (outerHeroWords.length) {
                    flightTl.to(outerHeroWords, {
                        yPercent: 0,
                        opacity: 1,
                        rotateX: 0,
                        duration: 0.56,
                        stagger: 0.05,
                        ease: 'power3.out',
                        clearProps: 'transform,willChange',
                    }, 0.42);
                }

                if (heroItems.length) {
                    flightTl.to(heroItems, {
                        y: 0,
                        opacity: 1,
                        duration: 0.54,
                        stagger: 0.08,
                        ease: 'power2.out',
                        clearProps: 'transform',
                    }, 0.50);
                }

                // Crossfade intro "Draft Pick" right onto real #rough-draft-pick
                flightTl.to(draftPickTarget, {
                    opacity: 1,
                    duration: 0.16,
                    ease: 'none',
                    onStart: () => {
                        if (showDraftPickRoughNotationFn) showDraftPickRoughNotationFn();
                    },
                }, 0.66);

                flightTl.to(introWord, {
                    opacity: 0,
                    duration: 0.16,
                    ease: 'none',
                }, 0.68);

                flightTl.call(() => {
                    introOverlay.style.display = 'none';
                    window.__landingIntroActive = false;
                    window.__landingIntroRunning = false;
                }, null, 0.88);
            }, null, flyAt);
        };

        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(() => requestAnimationFrame(startIntroSequence));
        } else {
            requestAnimationFrame(startIntroSequence);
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
