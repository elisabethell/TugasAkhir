@extends('layouts.app')

@section('title', 'MetaScout: Land of Dawn - Overview Turnamen & Rekomendasi Draft MLBB')
@section('custom_motion', true)

@push('styles')
<link rel="preload" as="image" href="{{ asset('images/hirara-desktop.webp') }}" fetchpriority="high">
<link rel="stylesheet" href="https://unpkg.com/lenis@1.3.30/dist/lenis.css">
<style>
    html,
    body {
        overflow-x: clip !important;
    }

    @keyframes heroInstantReveal {
        from {
            opacity: 0;
            transform: translate3d(0, 8px, 0);
        }
        to {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }
    }
    .hero-instant-enter {
        animation: heroInstantReveal 280ms cubic-bezier(0.22, 1, 0.36, 1) 0ms both;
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

    /* MetaScout Glass Cards */
    .cockpit-card {
        background: rgba(17, 23, 40, 0.90);
        border: 1px solid rgba(255, 255, 255, 0.10);
        box-shadow:
            inset 0 1px 0 rgba(255, 255, 255, 0.07),
            0 20px 44px -26px rgba(0, 0, 0, 0.90);
        transition:
            border-color 220ms ease,
            transform 240ms cubic-bezier(0.32, 0.72, 0, 1),
            box-shadow 240ms ease;
    }
    .cockpit-card:hover {
        border-color: rgba(255, 255, 255, 0.17);
    }

    .bento-slate-glass {
        background: rgba(22, 29, 49, 0.72);
        backdrop-filter: blur(18px) saturate(170%);
        -webkit-backdrop-filter: blur(18px) saturate(170%);
        border: 1px solid rgba(255, 255, 255, 0.10);
        box-shadow:
            inset 0 1px 0 rgba(255, 255, 255, 0.09),
            0 14px 30px -20px rgba(0, 0, 0, 0.8);
        transition:
            transform 240ms cubic-bezier(0.32, 0.72, 0, 1),
            border-color 220ms ease,
            box-shadow 240ms ease;
    }
    .bento-slate-glass:hover {
        transform: translate3d(0, -2px, 0);
        box-shadow:
            inset 0 1px 0 rgba(255, 255, 255, 0.14),
            0 16px 34px -18px rgba(0, 0, 0, 0.88);
    }

    /* Explicit White Pill CTA (prevents dark-theme .bg-white override) */
    .cta-white-pill {
        background-color: #FFFFFF !important;
        color: #0B0E17 !important;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.30);
    }
    .cta-white-pill:hover {
        background-color: #F1F5F9 !important;
        color: #0B0E17 !important;
    }

    /* Interactive Smart Stack Carousel (STATISTIK TURNAMEN Desktop) */
    .smart-stack-slide {
        position: absolute;
        inset: 0;
        opacity: 0;
        transform: translate3d(0, 10px, 0);
        pointer-events: none;
        transition:
            opacity 350ms cubic-bezier(0.32, 0.72, 0, 1),
            transform 350ms cubic-bezier(0.32, 0.72, 0, 1);
        will-change: opacity, transform;
    }
    .smart-stack-slide.is-active {
        opacity: 1;
        transform: translate3d(0, 0, 0);
        pointer-events: auto;
        z-index: 2;
    }
    .stack-pill-fill {
        transform: scaleX(0);
        transform-origin: left center;
        will-change: transform;
    }

    /* Interactive Arc SVG Gauge Segments */
    .faction-arc-seg {
        transition: stroke-width 220ms cubic-bezier(0.22, 1, 0.36, 1), opacity 200ms ease, filter 200ms ease;
        cursor: pointer;
    }
    .faction-arc-seg.is-dimmed {
        opacity: 0.34;
    }
    .faction-arc-seg.is-active {
        filter: drop-shadow(0 0 8px currentColor);
    }

    /* Slim Capsule Vertical Bar Transitions */
    .capsule-bar-fill {
        transition: height 620ms cubic-bezier(0.22, 1, 0.36, 1), filter 180ms ease;
        will-change: height;
    }
    .capsule-bar-col:hover .capsule-bar-fill,
    .capsule-bar-col.is-active .capsule-bar-fill {
        filter: brightness(1.18);
    }

    [data-bento-card] {
        will-change: transform, opacity;
    }

    /* iOS Liquid Glass Floating Tooltip */
    #metaChartTooltip {
        background: rgba(15, 20, 34, 0.84);
        backdrop-filter: blur(22px) saturate(180%);
        -webkit-backdrop-filter: blur(22px) saturate(180%);
        border: 1px solid rgba(255, 255, 255, 0.16);
        box-shadow:
            inset 0 1px 0 rgba(255, 255, 255, 0.2),
            0 22px 46px -14px rgba(0, 0, 0, 0.85);
        transition: opacity 150ms ease, transform 150ms cubic-bezier(0.22, 1, 0.36, 1);
        pointer-events: none;
    }
    #metaChartTooltip.is-visible {
        opacity: 1;
        transform: translate3d(0, 0, 0) scale(1);
    }
    /* Mobile Hirara Hero Responsive (390px+ exact match, <=385px shifted right) */
    .hirara-mobile-section {
        margin-top: 27px;
    }
    .hirara-mobile-clip {
        -webkit-clip-path: inset(-150px -60px 0px 0px round 0 0 24px 24px);
        clip-path: inset(-150px -60px 0px 0px round 0 0 24px 24px);
    }
    .hirara-mobile-img {
        right: -120px;
        bottom: -60px;
        height: 326px;
        -webkit-mask-image: linear-gradient(to right, transparent 0%, rgba(0,0,0,0.45) 7%, black 18%, black 100%);
        mask-image: linear-gradient(to right, transparent 0%, rgba(0,0,0,0.45) 7%, black 18%, black 100%);
        filter: drop-shadow(0 10px 22px rgba(0, 0, 0, 0.38));
    }

    @media (max-width: 385px) {
        .hirara-mobile-img {
            right: -138px;
            bottom: -54px;
            height: 308px;
        }
    }
</style>
@endpush

@php
    $blueWinLabel = number_format($bluePct, 1) . '%';
    $redWinLabel = number_format($redPct, 1) . '%';
    $defaultFocusSide = $bluePct >= $redPct ? 'blue' : 'red';
    $defaultFocusPct = $defaultFocusSide === 'blue' ? $blueWinLabel : $redWinLabel;
    $defaultFocusWins = $defaultFocusSide === 'blue' ? $blueCount : $redCount;
    $defaultFocusLead = $defaultFocusSide === 'blue' ? 'BLUE LEAD' : 'RED LEAD';

    // Desktop Arc geometry (r=64, semi-circle=201.06)
    $deskArcR = 64;
    $deskHalfArc = M_PI * $deskArcR;
    $deskArcGap = 6;
    $deskUsableArc = max(1, $deskHalfArc - $deskArcGap);
    $deskBlueLen = round(($bluePct / 100) * $deskUsableArc, 2);
    $deskRedLen = round(($redPct / 100) * $deskUsableArc, 2);

    // Mobile Arc geometry (r=56, semi-circle=175.93)
    $mobArcR = 56;
    $mobHalfArc = M_PI * $mobArcR;
    $mobArcGap = 6;
    $mobUsableArc = max(1, $mobHalfArc - $mobArcGap);
    $mobBlueLen = round(($bluePct / 100) * $mobUsableArc, 2);
    $mobRedLen = round(($redPct / 100) * $mobUsableArc, 2);

    $hiraraRenderAsset = file_exists(public_path('images/hirara-desktop.webp'))
        ? asset('images/hirara-desktop.webp')
        : (file_exists(public_path('images/hirara desktop.PNG'))
            ? asset('images/' . rawurlencode('hirara desktop.PNG'))
            : (file_exists(public_path('images/hirara.png'))
                ? asset('images/hirara.png')
                : asset('images/heroes/hirara.png')));
@endphp


@section('content')
<div class="w-full space-y-5 pb-4">

    <!-- FLASH NOTIFICATIONS -->
    @if(session('success_request'))
        <div class="px-4 py-3 rounded-2xl bg-emerald-500/15 border border-emerald-400/30 text-emerald-300 flex items-center gap-2.5 text-xs font-bold">
            <span class="text-emerald-400 text-base">✓</span>
            <span>{{ session('success_request') }}</span>
        </div>
    @endif
    @if(session('info'))
        <div class="px-4 py-3 rounded-2xl bg-sky-500/15 border border-sky-400/30 text-sky-200 flex items-center gap-2.5 text-xs font-bold">
            <span class="text-sky-400 text-base">ℹ</span>
            <span>{{ session('info') }}</span>
        </div>
    @endif

    <!-- =================================================================== -->
    <!-- DESKTOP LAYOUT (lg+): GRID 2x2 SIMETRIS (8+4 & 8+4)                 -->
    <!-- =================================================================== -->
    <div id="desktopBentoDashboard" class="hidden lg:block">

        <!-- Header Atas (Terpisah Rapi dengan mb-10 agar Hirara pop-out aman dari atas) -->
        <header class="flex items-center justify-between gap-4 mb-10 px-1">
            <div>
                <div class="text-[10px] font-extrabold uppercase tracking-[0.22em] text-rose-400/90 mb-1">
                    METASCOUT : LAND OF DAWN
                </div>
                <h1 data-gsap-words="hero"
                    class="text-3xl xl:text-[36px] font-black text-white tracking-tight uppercase leading-none">
                    DASHBOARD
                </h1>
            </div>
        </header>

        <!-- BARIS 1: KIRI 8 KOLOM (HERO BANNER 3D POP-OUT) | KANAN 4 KOLOM (STATISTIK TURNAMEN) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch mb-5">

            <!-- KIRI (lg:col-span-8): HERO BANNER REKOMENDASI DRAFT PICK + HIRARA 3D POP-OUT -->
            <div class="hero-instant-enter lg:col-span-8 relative h-full min-h-[260px]">
                <!-- LAYER 0 (z-0): Container Latar & Border Deep Crimson -->
                <div class="absolute inset-0 z-0 rounded-[26px] border border-white/15 shadow-[0_24px_54px_-22px_rgba(136,19,55,0.62)]"
                     style="background: linear-gradient(135deg, #520B21 0%, #7C0E2E 52%, #9F1239 100%);"></div>

                <!-- LAYER 1 (z-10): Hirara 3D Pop-Out (di atas garis border atas, bawah sejajar 26px radius) -->
                <div class="pointer-events-none absolute inset-0 z-10"
                     style="-webkit-clip-path: inset(-150px -30px 0px 0px round 0 0 26px 26px); clip-path: inset(-150px -30px 0px 0px round 0 0 26px 26px);">
                    <img src="{{ $hiraraRenderAsset }}"
                         alt="Hirara"
                         loading="eager"
                         fetchpriority="high"
                         decoding="sync"
                         class="absolute right-[-36px] top-[-96px] h-[calc(100%+96px)] w-auto max-w-none object-contain select-none"
                         style="-webkit-mask-image: linear-gradient(to right, transparent 0%, rgba(0,0,0,0.45) 10%, black 22%, black 100%); mask-image: linear-gradient(to right, transparent 0%, rgba(0,0,0,0.45) 10%, black 22%, black 100%); filter: drop-shadow(0 18px 34px rgba(0, 0, 0, 0.45));">
                </div>

                <!-- LAYER 2 (z-[15]): Smooth Feathered Radial Dark Scrim -->
                <div class="pointer-events-none absolute inset-0 z-[15] rounded-[26px] overflow-hidden"
                     style="background: radial-gradient(ellipse 68% 125% at 18% 54%, rgba(14, 6, 14, 0.82) 0%, rgba(14, 6, 14, 0.52) 45%, rgba(14, 6, 14, 0.14) 74%, transparent 100%);"></div>

                <!-- LAYER 3 (z-20): Foreground Text & CTAs -->
                <div class="relative z-20 h-full flex items-center">
                    <div class="p-6 xl:p-7 max-w-[490px] space-y-4">
                        <div class="space-y-1.5">
                            <span class="inline-block text-[10px] font-black uppercase tracking-[0.18em] text-rose-200/90">
                                MPL ID S18 &middot; LIQUIPEDIA
                            </span>
                            <h2 class="text-2xl xl:text-[26px] font-black text-white tracking-tight uppercase leading-tight">
                                REKOMENDASI DRAFT PICK
                            </h2>
                            <p class="text-xs sm:text-[13px] font-medium text-rose-100/95 leading-relaxed max-w-md">
                                Cek sinergi tim &amp; counter lawan dari data MPL ID.
                            </p>
                        </div>

                        <div class="flex items-center gap-2.5 flex-wrap pt-1">
                            <a href="{{ route('draft.recommendation') }}"
                               class="cta-white-pill !bg-white bg-[#FFFFFF] hover:bg-slate-100 !text-[#0B0E17] font-bold text-xs rounded-full px-6 py-3 inline-flex items-center gap-2 active:scale-95 transition-all group">
                                <span>Mulai Draft</span>
                                <span class="transition-transform duration-200 group-hover:translate-x-0.5">&rarr;</span>
                            </a>

                            <a href="{{ route('hero.statistics') }}"
                               class="inline-flex items-center gap-1.5 rounded-full px-3.5 py-2.5 text-[11px] font-extrabold text-white/95 bg-white/10 hover:bg-white/20 border border-white/20 backdrop-blur-md transition-colors">
                                <span>Statistik Hero</span>
                                <span>&rarr;</span>
                            </a>

                            <a href="{{ route('matches') }}"
                               class="inline-flex items-center gap-1.5 rounded-full px-3.5 py-2.5 text-[11px] font-extrabold text-white/95 bg-white/10 hover:bg-white/20 border border-white/20 backdrop-blur-md transition-colors">
                                <span>Data Turnamen</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- KANAN (lg:col-span-4): SMART STACK AUTO-CAROUSEL STATISTIK TURNAMEN (TINGGI 100% SEJAJAR HERO BANNER) -->
            <section id="desktopStatsStackCard"
                     data-bento-card
                     class="lg:col-span-4 h-full rounded-[26px] bg-[#111728]/90 border border-white/10 p-6 flex flex-col justify-between min-w-0">
                <!-- Header: Judul Kiri + 3 Indikator Pil Progres Interaktif Kanan -->
                <div class="flex items-center justify-between gap-2 pb-3 border-b border-white/[0.07]">
                    <div class="min-w-0">
                        <h2 class="text-[11px] font-black text-white uppercase tracking-[0.15em] truncate">
                            STATISTIK TURNAMEN
                        </h2>
                    </div>

                    <div class="flex items-center gap-1.5 flex-shrink-0" role="tablist" aria-label="Slide Statistik Turnamen">
                        @foreach(['Total Game & Map', 'Durasi Match', 'Map Faction Bias'] as $pIdx => $pLabel)
                            <button type="button"
                                    data-stack-pill="{{ $pIdx }}"
                                    aria-label="{{ $pLabel }}"
                                    title="{{ $pLabel }}"
                                    class="py-1 cursor-pointer group focus:outline-none">
                                <span class="block w-6 h-1.5 rounded-full bg-white/15 overflow-hidden relative group-hover:bg-white/25 transition-colors">
                                    <span class="stack-pill-fill absolute inset-0 rounded-full {{ $pIdx === 0 ? 'bg-sky-400' : 'bg-white/40' }}"
                                          data-pill-fill="{{ $pIdx }}"></span>
                                </span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Container Konten Terkunci (relative flex-1: tinggi konstan agar sejajar Hero Banner) -->
                <div class="relative flex-1 min-h-[188px] mt-4">

                    <!-- SLIDE 1: Total Game & Distribusi 4 Map (Legend Foto Asli Map) -->
                    <div data-stack-slide="0"
                         class="smart-stack-slide is-active flex flex-col justify-between">
                        <div>
                            <div class="text-4xl font-black text-white tabular-nums leading-none"
                                 data-count-int="{{ $totalGames }}">{{ $totalGames }}</div>
                            <div class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400 mt-1.5">
                                TOTAL GAME &middot; MPL ID S18
                            </div>
                        </div>

                        <div class="space-y-3 pt-2">
                            <!-- Segmented Proportion Bar 4 Map -->
                            <div class="w-full h-2 rounded-full overflow-hidden flex gap-0.5 bg-white/[0.06] p-px">
                                @foreach($mapVariants as $map)
                                    <div class="h-full first:rounded-l-full last:rounded-r-full transition-all duration-300"
                                         style="width: {{ max(4, $map['pct_bar'] ?? 25) }}%; background-color: {{ $map['color'] ?? '#F43F5E' }};"
                                         title="{{ $map['name'] }}: {{ $map['games_count'] ?? 0 }} Game ({{ number_format($map['pct_bar'] ?? 25, 1) }}%)"></div>
                                @endforeach
                            </div>

                            <!-- 4 Legend Foto/Ikon Asli Map dengan Ring Warna Segmen -->
                            <div class="grid grid-cols-4 gap-2 pt-0.5">
                                @foreach($mapVariants as $map)
                                    @php
                                        $mType = strtolower(trim((string) ($map['type'] ?? $map['name'] ?? '')));
                                        $ringClass = match ($mType) {
                                            'flying cloud'    => 'ring-sky-400',
                                            'healing turtle'  => 'ring-emerald-400',
                                            'revealing wisps' => 'ring-violet-400',
                                            'golden turret'   => 'ring-amber-400',
                                            default           => 'ring-rose-400',
                                        };
                                    @endphp
                                    <div class="group relative flex flex-col items-center text-center cursor-default"
                                         title="{{ $map['name'] }} ({{ $map['games_count'] ?? 0 }} Game)">
                                        <span class="pointer-events-none absolute -top-7 left-1/2 -translate-x-1/2 px-2 py-0.5 rounded-md bg-[#0B0E17]/95 border border-white/15 text-[9px] font-bold text-white whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity duration-150 z-20 shadow-lg">
                                            {{ $map['name'] }}
                                        </span>
                                        <img src="{{ $map['image'] }}"
                                             alt="{{ $map['name'] }}"
                                             class="w-8 h-8 rounded-lg object-cover ring-2 {{ $ringClass }} bg-slate-900 transition-transform duration-200 group-hover:scale-105"
                                             style="--tw-ring-color: {{ $map['color'] ?? '#F43F5E' }};"
                                             onerror="this.onerror=null; this.src='/images/maps/healing_turtle.webp';">
                                        <span class="text-[11px] font-black text-white tabular-nums mt-1.5 leading-none">
                                            {{ $map['games_count'] ?? 0 }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- SLIDE 2: Rata-Rata Durasi Match + Range Timeline Scale -->
                    <div data-stack-slide="1"
                         class="smart-stack-slide flex flex-col justify-between">
                        <div>
                            <div class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">
                                RATA-RATA DURASI MATCH
                            </div>
                            <div class="flex items-baseline gap-2 mt-2">
                                <span class="text-4xl font-black text-white tabular-nums leading-none"
                                      data-count-time="{{ $avgFormatted }}">{{ $avgFormatted }}</span>
                                <span class="text-[11px] font-extrabold uppercase tracking-widest text-rose-400">MENIT</span>
                            </div>
                            <p class="text-[11px] text-slate-400 font-medium mt-2">
                                Sebaran tempo dari match tercepat hingga terlama di turnamen.
                            </p>
                        </div>

                        <!-- Range Timeline Scale -->
                        <div class="pt-3 space-y-2.5">
                            <div class="relative py-2">
                                <div class="h-2 w-full rounded-full bg-gradient-to-r from-sky-400/75 via-violet-400/80 to-rose-500/85"></div>
                                <span class="absolute top-1/2 -translate-x-1/2 -translate-y-1/2 w-3.5 h-3.5 rounded-full bg-white ring-4 ring-rose-500/35 shadow-[0_0_14px_rgba(255,255,255,0.95)]"
                                      style="left: {{ $avgScalePct }}%;"
                                      title="Rata-rata: {{ $avgFormatted }}"></span>
                            </div>
                            <div class="flex items-center justify-between text-[10px] tabular-nums">
                                <div>
                                    <span class="block text-[9px] font-bold uppercase tracking-wider text-sky-400/90">Fastest</span>
                                    <span class="font-black text-white" data-count-time="{{ $fastestFormatted }}">{{ $fastestFormatted }}</span>
                                </div>
                                <div class="text-right">
                                    <span class="block text-[9px] font-bold uppercase tracking-wider text-rose-400/90">Longest</span>
                                    <span class="font-black text-white" data-count-time="{{ $longestFormatted }}">{{ $longestFormatted }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SLIDE 3: Map Faction Bias (Arc Semi-Circle Blue Side vs Red Side) -->
                    <div data-stack-slide="2"
                         class="smart-stack-slide flex flex-col justify-between">
                        <div class="flex-1 flex flex-col items-center justify-center">
                            <div class="relative w-[186px] h-[102px] flex items-end justify-center">
                                <svg viewBox="0 0 160 92" class="w-full h-full overflow-visible">
                                    <path d="M 16 80 A 64 64 0 0 1 144 80"
                                          fill="none" stroke="rgba(255,255,255,0.08)" stroke-width="11" stroke-linecap="round"/>
                                    <path d="M 16 80 A 64 64 0 0 1 144 80"
                                          fill="none" stroke="#38BDF8" stroke-width="11" stroke-linecap="round"
                                          stroke-dasharray="{{ $deskBlueLen }} {{ round($deskHalfArc + 18, 2) }}"
                                          stroke-dashoffset="0"
                                          class="faction-arc-seg text-sky-400"
                                          data-gauge-group="desktop" data-side="blue"/>
                                    <path d="M 16 80 A 64 64 0 0 1 144 80"
                                          fill="none" stroke="#F43F5E" stroke-width="11" stroke-linecap="round"
                                          stroke-dasharray="{{ $deskRedLen }} {{ round($deskHalfArc + 18, 2) }}"
                                          stroke-dashoffset="-{{ round($deskBlueLen + $deskArcGap, 2) }}"
                                          class="faction-arc-seg text-rose-500"
                                          data-gauge-group="desktop" data-side="red"/>
                                </svg>
                                <div class="pointer-events-none absolute inset-x-0 bottom-1 text-center leading-none">
                                    <span class="faction-readout-pct text-[26px] font-black text-white tabular-nums"
                                          data-gauge-group="desktop"
                                          data-count-pct="{{ number_format($defaultFocusSide === 'blue' ? $bluePct : $redPct, 1, '.', '') }}">{{ $defaultFocusPct }}</span>
                                    <span class="faction-readout-label block text-[9.5px] font-extrabold uppercase tracking-wider {{ $defaultFocusSide === 'blue' ? 'text-sky-400' : 'text-rose-400' }} mt-1"
                                          data-gauge-group="desktop">{{ $defaultFocusLead }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="w-full flex items-center justify-between gap-2 pt-2.5 border-t border-white/[0.07] text-[11px] font-bold">
                            <button type="button"
                                    class="faction-side-btn inline-flex items-center gap-1.5 text-slate-300 hover:text-sky-300 transition-colors cursor-pointer"
                                    data-gauge-group="desktop" data-side="blue">
                                <span class="w-2 h-2 rounded-full bg-sky-400"></span>
                                <span>Blue</span>
                                <span class="text-white font-black tabular-nums" data-count-pct="{{ number_format($bluePct, 1, '.', '') }}">{{ $blueWinLabel }}</span>
                                <span class="text-[10px] font-bold text-slate-500 tabular-nums">({{ $blueCount }}W)</span>
                            </button>
                            <button type="button"
                                    class="faction-side-btn inline-flex items-center gap-1.5 text-slate-300 hover:text-rose-300 transition-colors cursor-pointer"
                                    data-gauge-group="desktop" data-side="red">
                                <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                                <span>Red</span>
                                <span class="text-white font-black tabular-nums" data-count-pct="{{ number_format($redPct, 1, '.', '') }}">{{ $redWinLabel }}</span>
                                <span class="text-[10px] font-bold text-slate-500 tabular-nums">({{ $redCount }}W)</span>
                            </button>
                        </div>
                    </div>

                </div>
            </section>
        </div>

        <!-- BARIS 2: KIRI 8 KOLOM (1 KARTU TOP 5 META DENGAN TOGGLE) | KANAN 4 KOLOM (KARTU MAP) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">

            <!-- KIRI (lg:col-span-8): 1 KARTU STATISTIK HERO (10 BATANG) DENGAN TOGGLE -->
            <section data-bento-card
                     class="lg:col-span-8 h-full rounded-[26px] bg-[#111728]/90 border border-white/10 p-6 flex flex-col justify-between min-w-0">
                <div>
                    <!-- Header Kartu: Judul Kiri Dinamis + 1 Baris Toggle Kanan -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-white/[0.08]">
                        <div>
                            <h2 id="desktopMetaCardTitle"
                                class="text-xs font-black text-white uppercase tracking-[0.15em]"
                                style="transition: opacity 180ms cubic-bezier(0.32, 0.72, 0, 1), transform 180ms cubic-bezier(0.32, 0.72, 0, 1);">
                                MOST BANNED
                            </h2>
                        </div>

                        <div class="inline-flex items-center rounded-xl bg-white/[0.04] border border-white/[0.08] p-1 gap-1 self-start sm:self-auto">
                            <button type="button" data-desk-tab="banned"
                                    class="desk-meta-tab px-3 py-1 rounded-lg text-[11px] font-bold bg-[#9F1239] text-white transition-colors cursor-pointer">
                                Most Banned
                            </button>
                            <button type="button" data-desk-tab="picked"
                                    class="desk-meta-tab px-3 py-1 rounded-lg text-[11px] font-bold text-slate-400 hover:text-slate-200 transition-colors cursor-pointer">
                                Most Picked
                            </button>
                            <button type="button" data-desk-tab="winrate"
                                    class="desk-meta-tab px-3 py-1 rounded-lg text-[11px] font-bold text-slate-400 hover:text-slate-200 transition-colors cursor-pointer">
                                Win Rate
                            </button>
                        </div>
                    </div>

                    <!-- Area Grafik 10 Batang Kapsul Vertikal Ramping -->
                    <div id="desktopBarStage" class="pt-7 pb-2"></div>
                </div>

                <!-- Footer Dinamis -->
                <div class="border-t border-white/[0.08] pt-4 mt-4 flex items-center justify-between text-[11px] font-bold uppercase tracking-wider text-slate-400">
                    <span class="tabular-nums">
                        Menampilkan <strong id="desktopMetaVisibleCount" class="text-white">10</strong> dari <strong class="text-white" data-count-int="{{ $totalHeroCount }}">{{ $totalHeroCount }}</strong> hero
                    </span>
                    <a href="{{ route('hero.statistics') }}"
                       class="text-rose-400 hover:text-rose-300 font-extrabold inline-flex items-center gap-1.5 transition-colors">
                        <span>Lihat Statistik Seluruh Hero</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </section>

            <!-- KANAN (lg:col-span-4): KARTU MAP (TINGGI 100% SEJAJAR STATISTIK HERO) -->
            <aside data-bento-card
                   class="lg:col-span-4 h-full rounded-[26px] bg-[#111728]/90 border border-white/10 p-6 flex flex-col justify-between min-w-0">
                <div class="pb-3.5 border-b border-white/[0.08]">
                    <h2 class="text-xs font-black text-white uppercase tracking-[0.16em]">
                        MAP
                    </h2>
                </div>

                <div class="flex-1 flex flex-col justify-between divide-y divide-white/[0.07] pt-1">
                    @foreach($mapVariants as $map)
                        <div class="py-3.5 flex-1 flex items-center gap-3.5 min-w-0 hover:bg-white/[0.025] -mx-2 px-2 rounded-xl transition-colors">
                            <img src="{{ $map['image'] }}"
                                 alt="{{ $map['name'] }}"
                                 class="w-12 h-12 rounded-xl object-cover border border-white/10 flex-shrink-0"
                                 onerror="this.onerror=null; this.src='/images/maps/healing_turtle.webp';">
                            <div class="min-w-0 flex-1">
                                <h3 class="text-xs font-extrabold text-white tracking-tight truncate">
                                    {{ $map['name'] }}
                                </h3>
                                <p class="text-[11px] text-slate-400 font-medium leading-snug mt-0.5 line-clamp-2">
                                    {{ $map['desc'] }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </aside>
        </div>

    </div>

    <!-- =================================================================== -->
    <!-- MOBILE LAYOUT (< lg): KARTU TERPISAH DI ATAS KANVAS GELAP #0B0E17   -->
    <!-- =================================================================== -->
    <div id="mobileBentoDashboard" class="lg:hidden px-1 space-y-4">

        <!-- Header Atas Mobile Ringkas (pr-14 clears top-right floating burger) -->
        <header data-bento-card class="pr-14 pt-0.5">
            <div class="text-[9.5px] font-extrabold uppercase tracking-[0.2em] text-rose-400">
                METASCOUT
            </div>
            <div class="flex items-baseline justify-between gap-2 flex-wrap mt-0.5">
                <h1 class="text-2xl font-black text-white tracking-tight uppercase leading-none">
                    DASHBOARD
                </h1>
            </div>
        </header>

        <!-- 1. Kartu Hero Crimson Terpisah (rounded-[24px]) + Hirara 3D Pop-Out -->
        <section class="hero-instant-enter hirara-mobile-section relative">
            <!-- LAYER 0 (z-0): Latar Gelap-ke-Crimson & Border -->
            <div class="absolute inset-0 z-0 rounded-[24px] border border-white/10 shadow-[0_20px_44px_-18px_rgba(136,19,55,0.60)]"
                 style="background: linear-gradient(108deg, #1B0711 0%, #3E091E 44%, #820F33 76%, #B81443 100%);"></div>

            <!-- LAYER 1 (z-10): Hirara Pop-Out (keluar atas & kanan box, bawah tetap rata kartu) -->
            <div class="hirara-mobile-clip pointer-events-none absolute inset-0 z-10">
                <img src="{{ $hiraraRenderAsset }}"
                     alt="Hirara"
                     loading="eager"
                     fetchpriority="high"
                     decoding="sync"
                     class="hirara-mobile-img absolute w-auto max-w-none object-contain select-none">
            </div>

            <!-- LAYER 2 (z-[15]): Radial Scrim Kiri-Bawah (0% di tepi atas-kanan = 0 garis potong) -->
            <div class="pointer-events-none absolute inset-0 z-[15] rounded-[24px] overflow-hidden"
                 style="background: radial-gradient(ellipse 62% 96% at 14% 72%, rgba(16, 6, 14, 0.90) 0%, rgba(16, 6, 14, 0.56) 46%, transparent 78%);"></div>

            <!-- LAYER 3 (z-20): Teks & CTA Putih Solid -->
            <div class="relative z-20 p-5 max-w-[66%] space-y-3.5">
                <div>
                    <span class="text-[9.5px] font-black uppercase tracking-[0.16em] text-rose-200/90 block mb-1">
                        MPL ID S18 &middot; LIQUIPEDIA
                    </span>
                    <h2 class="text-lg font-black text-white tracking-tight uppercase leading-snug">
                        REKOMENDASI DRAFT PICK
                    </h2>
                    <p class="text-xs text-rose-100/95 font-medium leading-relaxed mt-1">
                        Cek sinergi tim &amp; counter lawan dari data MPL ID.
                    </p>
                </div>
                <div>
                    <a href="{{ route('draft.recommendation') }}"
                       class="cta-white-pill !bg-white bg-[#FFFFFF] hover:bg-slate-100 !text-[#0B0E17] font-bold text-xs rounded-full px-6 py-3 inline-flex items-center justify-center gap-2 active:scale-95 transition-all">
                        <span>Mulai Draft</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- 2. Dua Tile Akses Cepat Sejajar -->
        <div class="grid grid-cols-2 gap-3">
            <a href="{{ route('hero.statistics') }}"
               data-bento-card
               class="bento-slate-glass rounded-2xl p-3.5 flex items-center justify-between gap-2 hover:border-rose-400/35 transition-colors group">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="w-8 h-8 rounded-xl bg-white/[0.06] border border-white/10 text-rose-400 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A2.25 2.25 0 013 18.75v-5.625zM16.5 7.5V18.75m0 0A2.25 2.25 0 0114.25 21h-2.25a2.25 2.25 0 01-2.25-2.25V9.75m6 9a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25h-2.25a2.25 2.25 0 00-2.25 2.25v1.5m6 0v7.5"/>
                        </svg>
                    </span>
                    <span class="text-xs font-extrabold text-white tracking-tight leading-tight">Statistik Hero</span>
                </div>
                <span class="text-slate-400 text-base font-bold leading-none flex-shrink-0">&rsaquo;</span>
            </a>

            <a href="{{ route('matches') }}"
               data-bento-card
               class="bento-slate-glass rounded-2xl p-3.5 flex items-center justify-between gap-2 hover:border-rose-400/35 transition-colors group">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="w-8 h-8 rounded-xl bg-white/[0.06] border border-white/10 text-sky-400 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.504-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.003 0H9.497m5.003 0a3 3 0 002.993-2.658L18 7.5H6l.507 5.217A3 3 0 009.497 15.375m7.5-7.875v-1.5a2.25 2.25 0 00-2.25-2.25h-5.25a2.25 2.25 0 00-2.25 2.25v1.5m9.75 0H4.5"/>
                        </svg>
                    </span>
                    <span class="text-xs font-extrabold text-white tracking-tight leading-tight">Data Turnamen</span>
                </div>
                <span class="text-slate-400 text-base font-bold leading-none flex-shrink-0">&rsaquo;</span>
            </a>
        </div>

        <!-- 3. Bento 2 Kolom (Total Game | Durasi Match) -->
        <div class="grid grid-cols-2 gap-3 items-stretch">
            <div data-bento-card class="cockpit-card rounded-2xl p-4 flex flex-col justify-between gap-2.5 min-w-0">
                <span class="text-[9.5px] font-bold uppercase tracking-[0.14em] text-slate-400 block">Total Game</span>
                <div class="flex items-baseline gap-1.5">
                    <span data-count-int="{{ $totalGames }}"
                          class="text-2xl font-black text-white tabular-nums leading-none">{{ $totalGames }}</span>
                    <span class="text-[10px] font-bold text-slate-400 uppercase">S18</span>
                </div>
                <div class="w-full h-1.5 rounded-full overflow-hidden flex gap-0.5 bg-white/[0.05]">
                    @foreach($mapVariants as $map)
                        <div class="h-full" style="width: {{ max(4, $map['pct_bar'] ?? 25) }}%; background-color: {{ $map['color'] ?? '#F43F5E' }};"></div>
                    @endforeach
                </div>
            </div>

            <div data-bento-card class="cockpit-card rounded-2xl p-4 flex flex-col justify-between gap-2.5 min-w-0">
                <span class="text-[9.5px] font-bold uppercase tracking-[0.14em] text-slate-400 block">Durasi Match</span>
                <div class="flex items-baseline gap-1">
                    <span data-count-time="{{ $avgFormatted }}"
                          class="text-2xl font-black text-white tabular-nums leading-none">{{ $avgFormatted }}</span>
                    <span class="text-[9.5px] font-bold text-slate-400 uppercase">MIN</span>
                </div>
                <div class="flex items-center justify-between text-[9.5px] font-bold text-slate-400 tabular-nums">
                    <span data-count-time="{{ $fastestFormatted }}">{{ $fastestFormatted }}</span>
                    <span>&ndash;</span>
                    <span data-count-time="{{ $longestFormatted }}">{{ $longestFormatted }}</span>
                </div>
            </div>
        </div>

        <!-- 4. Kartu MAP FACTION BIAS (Arc Kiri + Blue vs Red Kanan) -->
        <div data-bento-card class="cockpit-card rounded-2xl p-4">
            <div class="flex items-center justify-between gap-4">
                <div class="relative w-[132px] h-[78px] flex-shrink-0 flex items-end justify-center">
                    <svg viewBox="0 0 140 80" class="w-full h-full overflow-visible">
                        <path d="M 14 70 A 56 56 0 0 1 126 70"
                              fill="none" stroke="rgba(255,255,255,0.08)" stroke-width="11" stroke-linecap="round"/>
                        <path d="M 14 70 A 56 56 0 0 1 126 70"
                              fill="none" stroke="#38BDF8" stroke-width="11" stroke-linecap="round"
                              stroke-dasharray="{{ $mobBlueLen }} {{ round($mobHalfArc + 18, 2) }}"
                              stroke-dashoffset="0"
                              class="faction-arc-seg text-sky-400"
                              data-gauge-group="mobile" data-side="blue"/>
                        <path d="M 14 70 A 56 56 0 0 1 126 70"
                              fill="none" stroke="#F43F5E" stroke-width="11" stroke-linecap="round"
                              stroke-dasharray="{{ $mobRedLen }} {{ round($mobHalfArc + 18, 2) }}"
                              stroke-dashoffset="-{{ round($mobBlueLen + $mobArcGap, 2) }}"
                              class="faction-arc-seg text-rose-500"
                              data-gauge-group="mobile" data-side="red"/>
                    </svg>
                    <div class="pointer-events-none absolute inset-x-0 bottom-1 text-center leading-none">
                        <span class="faction-readout-pct text-base font-black text-white tabular-nums"
                              data-gauge-group="mobile"
                              data-count-pct="{{ number_format($defaultFocusSide === 'blue' ? $bluePct : $redPct, 1, '.', '') }}">{{ $defaultFocusPct }}</span>
                        <span class="faction-readout-label block text-[8.5px] font-extrabold uppercase tracking-wider {{ $defaultFocusSide === 'blue' ? 'text-sky-400' : 'text-rose-400' }} mt-0.5"
                              data-gauge-group="mobile">{{ $defaultFocusLead }}</span>
                    </div>
                </div>

                <div class="flex-1 min-w-0 space-y-2">
                    <span class="text-[9.5px] font-bold uppercase tracking-[0.14em] text-slate-400 block">
                        MAP FACTION BIAS
                    </span>
                    <button type="button"
                            class="faction-side-btn w-full flex items-center justify-between gap-2 pb-1.5 border-b border-white/[0.07] text-left cursor-pointer"
                            data-gauge-group="mobile" data-side="blue">
                        <span class="inline-flex items-center gap-1.5 text-[11px] font-bold text-slate-300">
                            <span class="w-2 h-2 rounded-full bg-sky-400"></span>Blue Side
                        </span>
                        <span class="text-xs font-black text-white tabular-nums">
                            <span data-count-pct="{{ number_format($bluePct, 1, '.', '') }}">{{ $blueWinLabel }}</span>
                            <span class="text-[10px] font-semibold text-slate-400">(<span data-count-int="{{ $blueCount }}">{{ $blueCount }}</span>W)</span>
                        </span>
                    </button>
                    <button type="button"
                            class="faction-side-btn w-full flex items-center justify-between gap-2 text-left cursor-pointer"
                            data-gauge-group="mobile" data-side="red">
                        <span class="inline-flex items-center gap-1.5 text-[11px] font-bold text-slate-300">
                            <span class="w-2 h-2 rounded-full bg-rose-500"></span>Red Side
                        </span>
                        <span class="text-xs font-black text-white tabular-nums">
                            <span data-count-pct="{{ number_format($redPct, 1, '.', '') }}">{{ $redWinLabel }}</span>
                            <span class="text-[10px] font-semibold text-slate-400">(<span data-count-int="{{ $redCount }}">{{ $redCount }}</span>W)</span>
                        </span>
                    </button>
                </div>
            </div>
        </div>

        <!-- 5. Kartu STATISTIK HERO Dinamis (Toggle 1 Baris + 5 Batang Kapsul Mobile + Footer) -->
        <div data-bento-card class="cockpit-card rounded-2xl p-4 pb-5">
            <div class="flex items-center justify-between gap-2 pb-3 border-b border-white/[0.07]">
                <h2 id="mobileMetaCardTitle"
                    class="text-xs font-black text-white uppercase tracking-[0.12em]"
                    style="transition: opacity 180ms cubic-bezier(0.32, 0.72, 0, 1), transform 180ms cubic-bezier(0.32, 0.72, 0, 1);">
                    MOST BANNED
                </h2>
            </div>

            <div class="grid grid-cols-3 gap-1.5 mt-3 p-1 rounded-xl bg-white/[0.04] border border-white/[0.08]">
                <button type="button" data-mobile-tab="banned"
                        class="mob-meta-tab py-1.5 px-2 rounded-lg text-[10.5px] font-bold bg-[#9F1239] text-white transition-colors cursor-pointer">
                    Most Banned
                </button>
                <button type="button" data-mobile-tab="picked"
                        class="mob-meta-tab py-1.5 px-2 rounded-lg text-[10.5px] font-bold text-slate-400 hover:text-slate-200 transition-colors cursor-pointer">
                    Most Picked
                </button>
                <button type="button" data-mobile-tab="winrate"
                        class="mob-meta-tab py-1.5 px-2 rounded-lg text-[10.5px] font-bold text-slate-400 hover:text-slate-200 transition-colors cursor-pointer">
                    Win Rate
                </button>
            </div>

            <div id="mobileBarStage" class="pt-5 pb-2"></div>

            <div class="pt-3 mt-3 border-t border-white/[0.07] flex items-center justify-between gap-2 text-[10.5px] font-bold uppercase tracking-wider text-slate-400">
                <span class="tabular-nums">
                    Menampilkan <strong id="mobileMetaVisibleCount" class="text-white">5</strong> dari <strong class="text-white" data-count-int="{{ $totalHeroCount }}">{{ $totalHeroCount }}</strong> hero
                </span>
                <a href="{{ route('hero.statistics') }}" class="text-rose-400 font-extrabold inline-flex items-center gap-1">
                    <span>Seluruh Hero</span>
                    <span>&rarr;</span>
                </a>
            </div>
        </div>

        <!-- 6. Kartu MAP (4 Map Bersih) -->
        <div data-bento-card class="cockpit-card rounded-2xl p-4">
            <div class="pb-3 border-b border-white/[0.08]">
                <h2 class="text-xs font-black text-white uppercase tracking-[0.14em]">MAP</h2>
            </div>

            <div class="divide-y divide-white/[0.07] pt-1">
                @foreach($mapVariants as $map)
                    <div class="py-3 flex items-start gap-3">
                        <img src="{{ $map['image'] }}"
                             alt="{{ $map['name'] }}"
                             class="w-11 h-11 rounded-xl object-cover border border-white/10 flex-shrink-0"
                             onerror="this.onerror=null; this.src='/images/maps/healing_turtle.webp';">
                        <div class="min-w-0 flex-1">
                            <h3 class="text-xs font-extrabold text-white tracking-tight">
                                {{ $map['name'] }}
                            </h3>
                            <p class="text-[11px] text-slate-400 font-medium leading-snug mt-0.5">
                                {{ $map['desc'] }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>

    <!-- =================================================================== -->
    <!-- ADMIN CALLOUT STRIP                                                 -->
    <!-- =================================================================== -->
    <section data-bento-card
             class="cockpit-card rounded-2xl px-4 py-3.5 sm:px-5 flex items-center justify-between flex-wrap gap-3">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-xl bg-rose-500/15 border border-rose-400/25 text-rose-400 flex items-center justify-center flex-shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
            <span class="text-xs font-bold text-slate-200">
                Ingin bergabung menjadi admin?
            </span>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
            <button type="button" onclick="openRequestAccessModal()"
                    class="bg-[#9F1239] hover:bg-[#BE123C] text-white text-[11px] font-bold py-2 px-3.5 rounded-xl inline-flex items-center gap-1.5 transition-colors uppercase tracking-wider cursor-pointer">
                <span>REQUEST AKSES ADMIN</span>
            </button>
            <a href="{{ route('login') }}"
               class="bg-white/[0.06] hover:bg-white/[0.12] text-slate-200 border border-white/10 text-[11px] font-bold py-2 px-3.5 rounded-xl inline-flex items-center gap-1.5 transition-colors uppercase tracking-wider">
                <span>LOGIN LANGSUNG</span>
            </a>
        </div>
    </section>

</div>

<!-- FLOATING iOS LIQUID GLASS TOOLTIP -->
<div id="metaChartTooltip"
     role="tooltip"
     class="fixed z-[90] opacity-0 scale-95 w-56 rounded-2xl p-3.5 hidden">
    <div class="flex items-center gap-2.5 pb-2.5 border-b border-white/10">
        <img id="tooltipHeroImg" src="" alt="" class="w-9 h-9 rounded-full object-cover border border-white/20 flex-shrink-0">
        <div class="min-w-0">
            <div id="tooltipHeroName" class="text-xs font-black text-white truncate">Hero</div>
            <div id="tooltipHeroRole" class="text-[10px] font-bold uppercase tracking-wider text-slate-400 truncate">ROLE</div>
        </div>
    </div>
    <div class="grid grid-cols-3 gap-2 pt-2.5 text-center tabular-nums">
        <div>
            <div class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Ban Rate</div>
            <div id="tooltipBanRate" class="text-xs font-black text-rose-400 mt-0.5">0.0%</div>
        </div>
        <div>
            <div class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Pick Rate</div>
            <div id="tooltipPickRate" class="text-xs font-black text-sky-400 mt-0.5">0.0%</div>
        </div>
        <div>
            <div class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Win Rate</div>
            <div id="tooltipWinRate" class="text-xs font-black text-emerald-400 mt-0.5">0.0%</div>
        </div>
    </div>
</div>

<!-- MODAL FORM PENGAJUAN AKSES ADMIN -->
<div id="requestAccessModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-black/65 backdrop-blur-sm transition-opacity">
    <div class="bg-[#131620] rounded-3xl max-w-lg w-full p-6 sm:p-7 shadow-2xl border border-[#242A3B] relative max-h-[92vh] overflow-y-auto">
        <div class="flex items-start justify-between pb-4 border-b border-white/10">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-rose-500/15 border border-rose-400/25 flex items-center justify-center text-rose-400 flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-black text-white tracking-tight uppercase">
                        Request Akses Admin
                    </h3>
                    <p class="text-xs text-slate-400 mt-0.5">
                        Lengkapi data verifikasi untuk mendapatkan akun pengelola MetaScout.
                    </p>
                </div>
            </div>
            <button type="button" onclick="closeRequestAccessModal()" class="text-slate-400 hover:text-white p-1.5 rounded-full hover:bg-white/10 transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form action="{{ route('admin.request.access') }}" method="POST" class="space-y-4 mt-5">
            @csrf

            <div>
                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">
                    Nama Lengkap <span class="text-rose-400">*</span>
                </label>
                <input type="text" name="name" required placeholder="Masukkan nama lengkap Anda"
                       class="w-full px-4 py-2.5 bg-[#0B0D13] border border-[#2A3248] rounded-xl text-xs font-semibold text-white focus:outline-none focus:border-rose-400 transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">
                    Alamat Email Resmi <span class="text-rose-400">*</span>
                </label>
                <input type="email" name="email" required placeholder="nama@email.com"
                       class="w-full px-4 py-2.5 bg-[#0B0D13] border border-[#2A3248] rounded-xl text-xs font-semibold text-white focus:outline-none focus:border-rose-400 transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">
                    Peran / Instansi Afiliasi <span class="text-rose-400">*</span>
                </label>
                <select name="role" required class="w-full px-4 py-2.5 bg-[#0B0D13] border border-[#2A3248] rounded-xl text-xs font-semibold text-white focus:outline-none focus:border-rose-400 transition">
                    <option value="Data Entry Turnamen">Data Entry Turnamen</option>
                    <option value="Coach / Manajemen Tim Esports">Coach / Manajemen Tim Esports</option>
                    <option value="Kontributor Independen MLBB">Kontributor Independen MLBB</option>
                    <option value="Peneliti / Akademik">Peneliti / Akademik</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">
                    Alasan &amp; Kebutuhan Akses <span class="text-rose-400">*</span>
                </label>
                <textarea name="reason" rows="3" required placeholder="Jelaskan tujuan penggunaan akses panel admin MetaScout..."
                          class="w-full px-4 py-2.5 bg-[#0B0D13] border border-[#2A3248] rounded-xl text-xs font-semibold text-white focus:outline-none focus:border-rose-400 transition resize-none"></textarea>
            </div>

            <div class="bg-white/[0.03] border border-white/10 rounded-xl p-3 text-[11px] text-slate-400 leading-relaxed flex items-start gap-2">
                <span class="text-rose-400 font-bold text-sm">ℹ</span>
                <span>Permohonan Anda akan diverifikasi oleh superadmin MetaScout. Kredensial login dan panduan akses akan dikirimkan langsung ke email Anda.</span>
            </div>

            <div class="pt-2 flex items-center justify-between gap-3">
                <a href="{{ route('login') }}" class="text-xs font-bold text-slate-400 hover:text-rose-400 underline transition">
                    Sudah punya akun? Login langsung
                </a>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="closeRequestAccessModal()"
                            class="px-4 py-2.5 text-xs font-bold text-slate-300 hover:bg-white/10 rounded-xl transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            class="bg-[#9F1239] hover:bg-[#BE123C] text-white text-xs font-bold py-2.5 px-5 rounded-xl transition uppercase tracking-wider cursor-pointer">
                        Kirim Pengajuan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/lenis@1.3.30/dist/lenis.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<script>
    function openRequestAccessModal() {
        const modal = document.getElementById('requestAccessModal');
        if (modal) {
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            if (window.__metaScoutLenis) window.__metaScoutLenis.stop();
        }
    }

    function closeRequestAccessModal() {
        const modal = document.getElementById('requestAccessModal');
        if (modal) {
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
            if (window.__metaScoutLenis) window.__metaScoutLenis.start();
        }
    }

    document.getElementById('requestAccessModal')?.addEventListener('click', function (e) {
        if (e.target === this) closeRequestAccessModal();
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeRequestAccessModal();
    });

    document.addEventListener('DOMContentLoaded', () => {
        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        // 0. Smart Stack Auto-Carousel Widget (Desktop STATISTIK TURNAMEN)
        const stackCard = document.getElementById('desktopStatsStackCard');
        if (stackCard) {
            const stackSlides = Array.from(stackCard.querySelectorAll('[data-stack-slide]'));
            const stackPills = Array.from(stackCard.querySelectorAll('[data-stack-pill]'));
            const pillFills = Array.from(stackCard.querySelectorAll('[data-pill-fill]'));
            const STACK_DURATION_MS = 4500;
            let activeIdx = 0;
            let elapsedMs = 0;
            let lastFrameTs = null;
            let isHovered = false;

            const syncSlidesUI = () => {
                stackSlides.forEach((slide, idx) => {
                    slide.classList.toggle('is-active', idx === activeIdx);
                });
                pillFills.forEach((fill, idx) => {
                    if (idx < activeIdx) {
                        fill.className = 'stack-pill-fill absolute inset-0 rounded-full bg-white/45';
                        fill.style.transform = 'scaleX(1)';
                    } else if (idx === activeIdx) {
                        fill.className = 'stack-pill-fill absolute inset-0 rounded-full bg-sky-400';
                        fill.style.transform = 'scaleX(' + Math.min(1, Math.max(0, elapsedMs / STACK_DURATION_MS)).toFixed(4) + ')';
                    } else {
                        fill.className = 'stack-pill-fill absolute inset-0 rounded-full bg-white/30';
                        fill.style.transform = 'scaleX(0)';
                    }
                });
            };

            const goToStackSlide = (nextIdx) => {
                const count = stackSlides.length;
                if (!count) return;
                activeIdx = ((nextIdx % count) + count) % count;
                elapsedMs = 0;
                lastFrameTs = performance.now();
                syncSlidesUI();
            };

            stackPills.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const idx = parseInt(btn.dataset.stackPill, 10);
                    if (!Number.isNaN(idx)) goToStackSlide(idx);
                });
            });

            stackCard.addEventListener('mouseenter', () => {
                isHovered = true;
            });
            stackCard.addEventListener('mouseleave', () => {
                isHovered = false;
                lastFrameTs = performance.now();
            });

            const tickStackCarousel = (now) => {
                if (lastFrameTs === null) lastFrameTs = now;
                const dt = Math.min(100, Math.max(0, now - lastFrameTs));
                lastFrameTs = now;

                if (!isHovered && !document.hidden && window.innerWidth >= 1024 && stackSlides.length > 1) {
                    elapsedMs += dt;
                    if (elapsedMs >= STACK_DURATION_MS) {
                        activeIdx = (activeIdx + 1) % stackSlides.length;
                        elapsedMs = 0;
                        syncSlidesUI();
                    } else {
                        const activeFill = pillFills[activeIdx];
                        if (activeFill) {
                            activeFill.style.transform = 'scaleX(' + (elapsedMs / STACK_DURATION_MS).toFixed(4) + ')';
                        }
                    }
                }
                requestAnimationFrame(tickStackCarousel);
            };

            syncSlidesUI();
            requestAnimationFrame(tickStackCarousel);
        }

        // 1. Interactive Arc SVG Gauge (Desktop & Mobile)
        const factionStats = {
            blue: { pct: @json($blueWinLabel), wins: @json($blueCount), lead: 'BLUE LEAD', colorClass: 'text-sky-400' },
            red:  { pct: @json($redWinLabel),  wins: @json($redCount),  lead: 'RED LEAD',  colorClass: 'text-rose-400' },
        };
        const defaultFactionSide = @json($defaultFocusSide);

        const setFactionGroupFocus = (group, side) => {
            const target = side || defaultFactionSide;
            const info = factionStats[target];
            const pctEl = document.querySelector('.faction-readout-pct[data-gauge-group="' + group + '"]');
            const lblEl = document.querySelector('.faction-readout-label[data-gauge-group="' + group + '"]');
            if (pctEl && lblEl && info) {
                pctEl.textContent = info.pct;
                lblEl.textContent = side ? (info.lead + ' (' + info.wins + 'W)') : info.lead;
                lblEl.className = 'faction-readout-label block text-[8.5px] sm:text-[9.5px] font-extrabold uppercase tracking-wider mt-1 ' + info.colorClass;
            }
            const baseStroke = '11';
            const activeStroke = '14';
            const dimStroke = '9';
            document.querySelectorAll('.faction-arc-seg[data-gauge-group="' + group + '"]').forEach((seg) => {
                if (!side) {
                    seg.classList.remove('is-dimmed', 'is-active');
                    seg.setAttribute('stroke-width', baseStroke);
                } else {
                    const active = seg.dataset.side === side;
                    seg.classList.toggle('is-dimmed', !active);
                    seg.classList.toggle('is-active', active);
                    seg.setAttribute('stroke-width', active ? activeStroke : dimStroke);
                }
            });
        };

        document.querySelectorAll('.faction-arc-seg, .faction-side-btn').forEach((el) => {
            const group = el.dataset.gaugeGroup;
            const side = el.dataset.side;
            el.addEventListener('mouseenter', () => setFactionGroupFocus(group, side));
            el.addEventListener('mouseleave', () => setFactionGroupFocus(group, null));
            el.addEventListener('click', () => setFactionGroupFocus(group, side));
        });

        // 2. Slim Capsule Vertical Bar Charts (Desktop Single Card Toggle + Mobile Toggle)
        const chartDatasets = {
            banned:  @json($topBannedHeroes),
            picked:  @json($topPickedHeroes),
            winrate: @json($topWinRateHeroes),
        };
        const chartConfig = {
            banned:  { key: 'ban_num',  title: 'MOST BANNED', grad: 'linear-gradient(180deg, #FB7185 0%, #F43F5E 55%, #9F1239 100%)', cls: 'text-rose-400',    tabCls: 'bg-[#9F1239] text-white' },
            picked:  { key: 'pick_num', title: 'MOST PICKED', grad: 'linear-gradient(180deg, #7DD3FC 0%, #38BDF8 55%, #0284C7 100%)', cls: 'text-sky-400',     tabCls: 'bg-sky-600 text-white' },
            winrate: { key: 'win_num',  title: 'WIN RATE',    grad: 'linear-gradient(180deg, #6EE7B7 0%, #10B981 55%, #047857 100%)', cls: 'text-emerald-400', tabCls: 'bg-emerald-600 text-white' },
        };
        const animateMetaTitle = (el, nextText) => {
            if (!el) return;
            if (el.textContent.trim() === nextText) return;
            if (prefersReducedMotion) {
                el.textContent = nextText;
                return;
            }
            el.style.opacity = '0';
            el.style.transform = 'translate3d(0, 4px, 0)';
            window.setTimeout(() => {
                el.textContent = nextText;
                el.style.opacity = '1';
                el.style.transform = 'translate3d(0, 0, 0)';
            }, 90);
        };

        const tooltip = document.getElementById('metaChartTooltip');
        const ttImg = document.getElementById('tooltipHeroImg');
        const ttName = document.getElementById('tooltipHeroName');
        const ttRole = document.getElementById('tooltipHeroRole');
        const ttBan = document.getElementById('tooltipBanRate');
        const ttPick = document.getElementById('tooltipPickRate');
        const ttWin = document.getElementById('tooltipWinRate');
        let activePinnedBar = null;

        const showHeroTooltip = (hero, anchorX, anchorY) => {
            if (!tooltip) return;
            ttImg.src = hero.portrait || '';
            ttImg.alt = hero.name || '';
            ttImg.onerror = () => {
                ttImg.onerror = null;
                ttImg.src = 'https://ui-avatars.com/api/?name=' + encodeURIComponent(hero.name || 'H') + '&background=700B1A&color=fff';
            };
            ttName.textContent = hero.name || '';
            ttRole.textContent = hero.role || 'HERO';
            ttBan.textContent = hero.ban_rate || '0.0%';
            ttPick.textContent = hero.pick_rate || '0.0%';
            ttWin.textContent = hero.win_rate || '0.0%';

            tooltip.classList.remove('hidden');
            const ttW = 224;
            const ttH = 128;
            const left = Math.min(window.innerWidth - ttW - 12, Math.max(12, anchorX + 12));
            const top = Math.min(window.innerHeight - ttH - 12, Math.max(12, anchorY - ttH - 10));
            tooltip.style.left = left + 'px';
            tooltip.style.top = top + 'px';
            requestAnimationFrame(() => tooltip.classList.add('is-visible'));
        };

        const hideHeroTooltip = () => {
            if (!tooltip) return;
            tooltip.classList.remove('is-visible');
            tooltip.classList.add('hidden');
            if (activePinnedBar) {
                activePinnedBar.classList.remove('is-active');
                activePinnedBar = null;
            }
        };

        document.addEventListener('click', (e) => {
            if (!e.target.closest('.capsule-bar-col')) hideHeroTooltip();
        });

        const attachBarTooltip = (el, hero) => {
            el.addEventListener('mousemove', (e) => showHeroTooltip(hero, e.clientX, e.clientY));
            el.addEventListener('mouseleave', hideHeroTooltip);
            el.addEventListener('click', (e) => {
                e.stopPropagation();
                if (activePinnedBar === el) {
                    hideHeroTooltip();
                    return;
                }
                if (activePinnedBar) activePinnedBar.classList.remove('is-active');
                activePinnedBar = el;
                el.classList.add('is-active');
                const rect = el.getBoundingClientRect();
                showHeroTooltip(hero, rect.left + (rect.width / 2), rect.top);
            });
        };

        const renderCapsuleChart = (container, items, metricKey, fillGradient, pctColorClass, barWidthClass, trackHeightClass, showRole, gridClass, hideAfterFive) => {
            if (!container) return;
            container.replaceChildren();

            const grid = document.createElement('div');
            grid.className = gridClass || 'grid grid-cols-10 gap-2 items-end';

            const maxVal = Math.max(20, ...items.map((h) => Number(h[metricKey] || 0)));

            items.forEach((hero, idx) => {
                const rawVal = Number(hero[metricKey] || 0);
                const pctH = Math.max(10, Math.min(100, (rawVal / maxVal) * 100));

                const col = document.createElement('div');
                col.className = 'capsule-bar-col ' + (hideAfterFive && idx >= 5 ? 'hidden lg:flex ' : 'flex ') + 'flex-col items-center text-center min-w-0 cursor-pointer';
                attachBarTooltip(col, hero);

                const pctLabel = document.createElement('span');
                pctLabel.className = 'text-[10.5px] sm:text-xs font-black tabular-nums mb-2 ' + pctColorClass;
                pctLabel.textContent = rawVal.toFixed(1) + '%';

                const track = document.createElement('div');
                track.className = barWidthClass + ' ' + trackHeightClass + ' rounded-full bg-white/[0.06] p-px flex items-end overflow-hidden';

                const fill = document.createElement('div');
                fill.className = 'capsule-bar-fill w-full rounded-full';
                fill.style.background = fillGradient;
                fill.style.height = prefersReducedMotion ? (pctH.toFixed(1) + '%') : '0%';

                track.appendChild(fill);

                const avatar = document.createElement('img');
                avatar.src = hero.portrait || '';
                avatar.alt = hero.name || '';
                avatar.className = 'w-8 h-8 rounded-full object-cover border border-white/15 mt-2.5 flex-shrink-0';
                avatar.onerror = () => {
                    avatar.onerror = null;
                    avatar.src = 'https://ui-avatars.com/api/?name=' + encodeURIComponent(hero.name || 'H') + '&background=700B1A&color=fff';
                };

                const nm = document.createElement('span');
                nm.className = 'text-[10px] sm:text-[10.5px] font-extrabold text-white truncate w-full mt-1.5 leading-tight';
                nm.textContent = hero.name || '';

                col.appendChild(pctLabel);
                col.appendChild(track);
                col.appendChild(avatar);
                col.appendChild(nm);

                if (showRole) {
                    const rl = document.createElement('span');
                    rl.className = 'text-[8.5px] font-bold uppercase tracking-wider text-slate-500 truncate w-full mt-0.5';
                    rl.textContent = hero.role || '';
                    col.appendChild(rl);
                }

                grid.appendChild(col);

                if (!prefersReducedMotion) {
                    requestAnimationFrame(() => {
                        window.setTimeout(() => {
                            fill.style.height = pctH.toFixed(1) + '%';
                        }, 80 + (idx * 40));
                    });
                }
            });

            container.appendChild(grid);
        };

        // Desktop Top 10 Single Card Toggle
        const desktopStage = document.getElementById('desktopBarStage');
        const desktopVisibleEl = document.getElementById('desktopMetaVisibleCount');
        const desktopTitleEl = document.getElementById('desktopMetaCardTitle');
        const desktopTabs = Array.from(document.querySelectorAll('.desk-meta-tab'));

        const renderDesktopTab = (tabKey) => {
            const items = (chartDatasets[tabKey] || []).slice(0, 10);
            const cfg = chartConfig[tabKey] || chartConfig.banned;
            renderCapsuleChart(desktopStage, items, cfg.key, cfg.grad, cfg.cls, 'w-3 sm:w-3.5', 'h-44', true, 'grid grid-cols-10 gap-2 items-end', false);
            if (desktopVisibleEl) desktopVisibleEl.textContent = String(items.length);
            animateMetaTitle(desktopTitleEl, cfg.title);
        };

        desktopTabs.forEach((btn) => {
            btn.addEventListener('click', () => {
                const mode = btn.dataset.deskTab;
                const activeCls = (chartConfig[mode] || chartConfig.banned).tabCls;
                desktopTabs.forEach((b) => {
                    const active = b.dataset.deskTab === mode;
                    b.className = 'desk-meta-tab px-3 py-1 rounded-lg text-[11px] font-bold transition-colors cursor-pointer ' +
                        (active ? activeCls : 'text-slate-400 hover:text-slate-200');
                });
                hideHeroTooltip();
                renderDesktopTab(mode);
            });
        });
        renderDesktopTab('banned');

        // Mobile Top 5 Toggle (sembunyikan index 5-9 via hidden lg:flex)
        const mobileStage = document.getElementById('mobileBarStage');
        const mobileVisibleEl = document.getElementById('mobileMetaVisibleCount');
        const mobileTitleEl = document.getElementById('mobileMetaCardTitle');
        const mobileTabs = Array.from(document.querySelectorAll('.mob-meta-tab'));

        const renderMobileTab = (tabKey) => {
            const items = (chartDatasets[tabKey] || []).slice(0, 10);
            const cfg = chartConfig[tabKey] || chartConfig.banned;
            renderCapsuleChart(mobileStage, items, cfg.key, cfg.grad, cfg.cls, 'w-3', 'h-32', false, 'grid grid-cols-5 gap-2 items-end', true);
            if (mobileVisibleEl) mobileVisibleEl.textContent = String(Math.min(5, items.length));
            animateMetaTitle(mobileTitleEl, cfg.title);
        };

        mobileTabs.forEach((btn) => {
            btn.addEventListener('click', () => {
                const mode = btn.dataset.mobileTab;
                const activeCls = (chartConfig[mode] || chartConfig.banned).tabCls;
                mobileTabs.forEach((b) => {
                    const active = b.dataset.mobileTab === mode;
                    b.className = 'mob-meta-tab py-1.5 px-2 rounded-lg text-[10.5px] font-bold transition-colors cursor-pointer ' +
                        (active ? activeCls : 'text-slate-400 hover:text-slate-200');
                });
                hideHeroTooltip();
                renderMobileTab(mode);
            });
        });
        renderMobileTab('banned');

        if (prefersReducedMotion) return;

        // 3. Staggered Entrance + Scroll Reveal (IntersectionObserver + GSAP + Fallback)
        const isDesktopView = window.innerWidth >= 1024;
        const bentoCards = Array.from(document.querySelectorAll('[data-bento-card]')).filter((el) => {
            if (el.closest('#desktopBentoDashboard')) return isDesktopView;
            if (el.closest('#mobileBentoDashboard')) return !isDesktopView;
            return true;
        });

        const animateCardBatch = (cards) => {
            if (!cards.length) return;
            if (typeof gsap !== 'undefined') {
                gsap.fromTo(
                    cards,
                    { opacity: 0, y: 20, scale: 0.985 },
                    {
                        opacity: 1,
                        y: 0,
                        scale: 1,
                        duration: 0.56,
                        stagger: 0.068,
                        ease: 'power3.out',
                        clearProps: 'transform,opacity,willChange',
                    }
                );
            } else {
                cards.forEach((card, idx) => {
                    card.style.opacity = '0';
                    card.style.transform = 'translate3d(0, 18px, 0)';
                    window.setTimeout(() => {
                        card.style.transition = 'opacity 480ms cubic-bezier(0.22, 1, 0.36, 1), transform 480ms cubic-bezier(0.22, 1, 0.36, 1)';
                        card.style.opacity = '1';
                        card.style.transform = 'translate3d(0, 0, 0)';
                    }, 30 + (idx * 65));
                });
            }
        };

        const vhNow = window.innerHeight || document.documentElement.clientHeight;
        const aboveFoldCards = [];
        const belowFoldCards = [];
        bentoCards.forEach((card) => {
            const rect = card.getBoundingClientRect();
            if (rect.top < vhNow * 0.96) {
                aboveFoldCards.push(card);
            } else {
                belowFoldCards.push(card);
            }
        });

        animateCardBatch(aboveFoldCards);

        if (belowFoldCards.length && 'IntersectionObserver' in window) {
            belowFoldCards.forEach((card) => {
                card.style.opacity = '0';
                card.style.transform = 'translate3d(0, 20px, 0) scale(0.985)';
            });
            const cardObserver = new IntersectionObserver((entries) => {
                const entering = [];
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entering.push(entry.target);
                        cardObserver.unobserve(entry.target);
                    }
                });
                if (entering.length) animateCardBatch(entering);
            }, { threshold: 0.08 });
            belowFoldCards.forEach((card) => cardObserver.observe(card));
        } else if (belowFoldCards.length) {
            animateCardBatch(belowFoldCards);
        }

        if (typeof gsap !== 'undefined') {
            document.querySelectorAll('[data-gsap-words]').forEach((heading) => {
                if (heading.offsetParent === null) return;
                const words = [];
                const walk = (node, parent) => {
                    if (node.nodeType === Node.TEXT_NODE) {
                        const tokens = node.textContent.split(/(\s+)/);
                        const frag = document.createDocumentFragment();
                        tokens.forEach((tok) => {
                            if (!tok) return;
                            if (/^\s+$/.test(tok)) {
                                frag.appendChild(document.createTextNode(' '));
                            } else {
                                const mask = document.createElement('span');
                                mask.className = 'gsap-word-wrap';
                                const inner = document.createElement('span');
                                inner.className = 'gsap-word';
                                inner.textContent = tok;
                                mask.appendChild(inner);
                                frag.appendChild(mask);
                                words.push(inner);
                            }
                        });
                        parent.replaceChild(frag, node);
                    } else if (node.nodeType === Node.ELEMENT_NODE) {
                        Array.from(node.childNodes).forEach((c) => walk(c, node));
                    }
                };
                Array.from(heading.childNodes).forEach((c) => walk(c, heading));
                if (!words.length) return;
                gsap.fromTo(
                    words,
                    { yPercent: 110, opacity: 0 },
                    { yPercent: 0, opacity: 1, duration: 0.6, stagger: 0.045, ease: 'power3.out', clearProps: 'transform,willChange' }
                );
            });
        }

        // 4. Count-Up Animation (Immediate + Scroll-Triggered IntersectionObserver)
        const animateValue = (durationMs, delayMs, onStep) => {
            window.setTimeout(() => {
                const start = performance.now();
                const tick = (now) => {
                    const t = Math.min(1, (now - start) / durationMs);
                    const eased = 1 - Math.pow(1 - t, 3);
                    onStep(eased);
                    if (t < 1) requestAnimationFrame(tick);
                };
                requestAnimationFrame(tick);
            }, delayMs);
        };

        const countedEls = new WeakSet();
        const triggerCountEl = (el, idx = 0) => {
            if (!el || countedEls.has(el) || el.offsetParent === null) return;
            countedEls.add(el);
            if (el.hasAttribute('data-count-int')) {
                const target = parseInt(el.dataset.countInt, 10) || 0;
                el.textContent = '0';
                animateValue(1100, 60 + (idx * 35), (p) => {
                    el.textContent = String(Math.round(target * p));
                });
            } else if (el.hasAttribute('data-count-pct')) {
                const target = parseFloat(el.dataset.countPct) || 0;
                el.textContent = '0.0%';
                animateValue(1150, 90 + (idx * 45), (p) => {
                    el.textContent = (target * p).toFixed(1) + '%';
                });
            } else if (el.hasAttribute('data-count-time')) {
                const parts = String(el.dataset.countTime || '00:00').split(':');
                const totalSec = ((parseInt(parts[0], 10) || 0) * 60) + (parseInt(parts[1], 10) || 0);
                el.textContent = '00:00';
                animateValue(1150, 80 + (idx * 40), (p) => {
                    const cur = Math.round(totalSec * p);
                    const mm = String(Math.floor(cur / 60)).padStart(2, '0');
                    const ss = String(cur % 60).padStart(2, '0');
                    el.textContent = mm + ':' + ss;
                });
            }
        };

        const allCounters = Array.from(document.querySelectorAll('[data-count-int], [data-count-pct], [data-count-time]'))
            .filter((el) => el.offsetParent !== null);

        const belowFoldCounters = [];
        allCounters.forEach((el, idx) => {
            const r = el.getBoundingClientRect();
            if (r.top < vhNow * 0.96) {
                triggerCountEl(el, idx);
            } else {
                belowFoldCounters.push(el);
            }
        });

        if (belowFoldCounters.length && 'IntersectionObserver' in window) {
            const countObserver = new IntersectionObserver((entries) => {
                let batchIdx = 0;
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        triggerCountEl(entry.target, batchIdx++);
                        countObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1 });
            belowFoldCounters.forEach((el) => countObserver.observe(el));
        } else {
            belowFoldCounters.forEach((el, idx) => triggerCountEl(el, idx));
        }

        // 5. Lenis Smooth Scroll
        if (typeof Lenis !== 'undefined') {
            const lenis = new Lenis({
                duration: 1.1,
                easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
                smoothWheel: true,
                wheelMultiplier: 0.95,
                touchMultiplier: 1.4,
            });
            window.__metaScoutLenis = lenis;
            if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
                gsap.registerPlugin(ScrollTrigger);
                lenis.on('scroll', ScrollTrigger.update);
                gsap.ticker.add((time) => lenis.raf(time * 1000));
                gsap.ticker.lagSmoothing(0);
            }
        }
    });
</script>
@endpush
