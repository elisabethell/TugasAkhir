@extends('layouts.app')

@section('title', 'MetaScout: Land of Dawn - Overview Turnamen & Rekomendasi Draft MLBB')
@section('custom_motion', true)

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/lenis@1.3.30/dist/lenis.css">
<style>
    html,
    body {
        overflow-x: clip !important;
    }

    /* Full-bleed Unified Deep Crimson Header on Mobile (< lg / 1024px) */
    .mobile-crimson-header-bleed {
        background:
            radial-gradient(circle at 88% 18%, rgba(251, 113, 133, 0.22) 0%, transparent 52%),
            linear-gradient(155deg, #4A0D1E 0%, #6E1029 44%, #881337 78%, #9F1239 100%);
        border-bottom: 1px solid rgba(255, 255, 255, 0.14);
        box-shadow:
            inset 0 -1px 0 rgba(255, 255, 255, 0.08),
            0 22px 46px -20px rgba(136, 19, 55, 0.55);
    }
    @media (max-width: 639px) {
        .mobile-crimson-header-bleed {
            margin-left: -0.75rem;
            margin-right: -0.75rem;
            width: calc(100% + 1.5rem);
            margin-top: -1.05rem;
            padding-top: calc(1.5rem + env(safe-area-inset-top, 0px));
        }
    }
    @media (min-width: 640px) and (max-width: 1023px) {
        .mobile-crimson-header-bleed {
            margin-left: -1.5rem;
            margin-right: -1.5rem;
            width: calc(100% + 3rem);
            margin-top: -1.55rem;
            padding-top: calc(1.75rem + env(safe-area-inset-top, 0px));
        }
    }

    /* Explicit White Pill CTA (overrides dark-theme .bg-white rule cleanly) */
    .cta-white-pill {
        background-color: #FFFFFF !important;
        color: #0B0E17 !important;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.30);
    }
    .cta-white-pill:hover {
        background-color: #F1F5F9 !important;
        color: #0B0E17 !important;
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

    /* Bento Cockpit Surfaces (MetaScout Dark Navy + Slate Indigo + iOS Liquid Glass) */
    .bento-surface {
        background: linear-gradient(155deg, rgba(22, 29, 49, 0.88) 0%, rgba(14, 18, 30, 0.96) 100%);
        border: 1px solid rgba(255, 255, 255, 0.09);
        box-shadow:
            inset 0 1px 0 rgba(255, 255, 255, 0.08),
            0 18px 40px -24px rgba(0, 0, 0, 0.85);
        transition: border-color 220ms ease, transform 240ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 240ms ease;
    }
    .bento-surface:hover {
        border-color: rgba(255, 255, 255, 0.16);
    }

    .bento-overview-card {
        background:
            radial-gradient(circle at 88% 12%, rgba(244, 63, 94, 0.12) 0%, transparent 48%),
            radial-gradient(circle at 12% 88%, rgba(56, 189, 248, 0.08) 0%, transparent 45%),
            linear-gradient(160deg, rgba(22, 29, 49, 0.94) 0%, rgba(12, 16, 28, 0.98) 100%);
        border: 1px solid rgba(255, 255, 255, 0.10);
        box-shadow:
            inset 0 1px 0 rgba(255, 255, 255, 0.11),
            0 24px 54px -26px rgba(0, 0, 0, 0.9);
    }

    .bento-crimson-cta {
        background:
            radial-gradient(circle at 92% 14%, rgba(255, 255, 255, 0.18) 0%, transparent 45%),
            linear-gradient(145deg, rgba(159, 18, 57, 0.92) 0%, rgba(225, 29, 72, 0.78) 100%);
        backdrop-filter: blur(20px) saturate(180%);
        -webkit-backdrop-filter: blur(20px) saturate(180%);
        border: 1px solid rgba(251, 113, 133, 0.42);
        box-shadow:
            inset 0 1px 0 rgba(255, 255, 255, 0.25),
            0 18px 38px -18px rgba(225, 29, 72, 0.72);
        transition: transform 220ms cubic-bezier(0.22, 1, 0.36, 1), filter 200ms ease, box-shadow 220ms ease;
    }
    .bento-crimson-cta:hover {
        transform: translateY(-2px);
        filter: brightness(1.06);
        box-shadow:
            inset 0 1px 0 rgba(255, 255, 255, 0.32),
            0 22px 44px -16px rgba(244, 63, 94, 0.85);
    }

    .bento-slate-glass {
        background: rgba(22, 29, 49, 0.72);
        backdrop-filter: blur(18px) saturate(170%);
        -webkit-backdrop-filter: blur(18px) saturate(170%);
        border: 1px solid rgba(255, 255, 255, 0.10);
        box-shadow:
            inset 0 1px 0 rgba(255, 255, 255, 0.09),
            0 14px 30px -20px rgba(0, 0, 0, 0.8);
    }

    /* Segmented Map Wave & Proportion Pieces */
    .map-seg-piece {
        transition: opacity 200ms ease, filter 200ms ease, transform 220ms cubic-bezier(0.22, 1, 0.36, 1);
    }
    .map-seg-piece.is-dimmed {
        opacity: 0.32;
    }
    .map-seg-piece.is-focused {
        filter: brightness(1.18);
        transform: scaleY(1.14);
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

    /* Staggered Entrance Initial State */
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
</style>
@endpush

@php
    $blueWinLabel = number_format($bluePct, 1) . '%';
    $redWinLabel = number_format($redPct, 1) . '%';
    $defaultFocusSide = $bluePct >= $redPct ? 'blue' : 'red';
    $defaultFocusPct = $defaultFocusSide === 'blue' ? $blueWinLabel : $redWinLabel;
    $defaultFocusWins = $defaultFocusSide === 'blue' ? $blueCount : $redCount;
    $defaultFocusText = $defaultFocusSide === 'blue' ? 'BLUE' : 'RED';

    // Semi-circle Arc geometry (desktop mini arc r=44, mobile arc r=54)
    $deskArcR = 44;
    $deskHalfArc = M_PI * $deskArcR;
    $deskArcGap = 5;
    $deskUsableArc = max(1, $deskHalfArc - $deskArcGap);
    $deskBlueLen = round(($bluePct / 100) * $deskUsableArc, 2);
    $deskRedLen = round(($redPct / 100) * $deskUsableArc, 2);

    $mobArcR = 56;
    $mobHalfArc = M_PI * $mobArcR;
    $mobArcGap = 6;
    $mobUsableArc = max(1, $mobHalfArc - $mobArcGap);
    $mobBlueLen = round(($bluePct / 100) * $mobUsableArc, 2);
    $mobRedLen = round(($redPct / 100) * $mobUsableArc, 2);

    $hiraraRenderAsset = file_exists(public_path('images/hirara desktop.PNG'))
        ? asset('images/' . rawurlencode('hirara desktop.PNG'))
        : (file_exists(public_path('images/hirara.png'))
            ? asset('images/hirara.png')
            : asset('images/heroes/hirara.png'));
@endphp

@section('content')
<div class="w-full space-y-4 pb-4">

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
    <!-- DESKTOP LAYOUT (lg+): 4-LAYER POP-OUT HERO + ASYMMETRIC BENTO       -->
    <!-- =================================================================== -->
    <div id="desktopBentoDashboard" class="hidden lg:grid lg:grid-cols-12 gap-4 items-stretch">

        <!-- TOP COCKPIT HEADER BAR + 4-LAYER HIRARA 3D POP-OUT HERO BANNER -->
        <div class="lg:col-span-12 space-y-2">
            <header class="flex items-end justify-between gap-4 px-1">
                <div>
                    <h1 data-gsap-words="hero"
                        class="text-3xl xl:text-[36px] font-black text-white tracking-tight uppercase leading-none">
                        DASHBOARD
                    </h1>
                </div>

                <div class="text-right flex-shrink-0">
                    <div class="inline-flex items-center gap-1.5 text-[10px] font-bold text-slate-400 uppercase tracking-[0.14em]">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>Terakhir Diperbarui</span>
                    </div>
                    <div class="text-[11px] font-bold text-slate-200 tabular-nums mt-0.5">
                        UTC+7 &middot; {{ $lastUpdatedDate }} &middot; {{ $lastUpdatedTime }}
                    </div>
                </div>
            </header>

            <!-- Hero Banner Wrapper (z-20, mt-14 top breathing room so Hirara pop-out clears DASHBOARD) -->
            <section data-bento-card class="relative z-20 mt-14">
                <!-- LAYER 1 (z-10): Container Card WITHOUT overflow-hidden so Hirara can pop top & right -->
                <div class="relative z-10 rounded-[26px] border border-white/15 shadow-[0_24px_54px_-22px_rgba(136,19,55,0.62)]"
                     style="background: linear-gradient(135deg, #520B21 0%, #7C0E2E 52%, #9F1239 100%);">

                    <!-- LAYER 2 (z-20): Hirara 3D Pop-Out (Top -115px & Right +133px free, Bottom clipped at 26px radius) -->
                    <div class="pointer-events-none absolute inset-0 z-20"
                         style="-webkit-clip-path: inset(-180px -90px 0px 0px round 0 0 26px 26px); clip-path: inset(-180px -90px 0px 0px round 0 0 26px 26px);">
                        <img src="{{ $hiraraRenderAsset }}"
                             alt="Hirara"
                             class="absolute right-[-133px] top-[-115px] h-[132%] min-h-[calc(100%+115px)] w-auto max-w-none object-contain select-none"
                             style="-webkit-mask-image: linear-gradient(to right, transparent 0%, rgba(0,0,0,0.45) 10%, black 20%, black 100%); mask-image: linear-gradient(to right, transparent 0%, rgba(0,0,0,0.45) 10%, black 20%, black 100%); filter: drop-shadow(0 18px 34px rgba(0, 0, 0, 0.45));">
                    </div>

                    <!-- LAYER 3 (z-30): Smooth Feathered Radial Dark Scrim Behind Text Only -->
                    <div class="pointer-events-none absolute inset-0 z-30 rounded-[26px] overflow-hidden"
                         style="background: radial-gradient(ellipse 68% 125% at 18% 54%, rgba(14, 6, 14, 0.80) 0%, rgba(14, 6, 14, 0.54) 44%, rgba(14, 6, 14, 0.18) 72%, rgba(14, 6, 14, 0) 100%);"></div>

                    <!-- LAYER 4 (z-40): Foreground Text & CTAs -->
                    <div class="relative z-40 p-6 xl:p-7 max-w-[580px] space-y-4">
                        <div class="space-y-1.5">
                            <span class="inline-block text-[10px] font-black uppercase tracking-[0.18em] text-rose-200/90">
                                Draft Arena &middot; MPL ID S18
                            </span>
                            <h2 class="text-2xl xl:text-[28px] font-black text-white tracking-tight uppercase leading-tight">
                                REKOMENDASI DRAFT PICK
                            </h2>
                            <p class="text-xs sm:text-[13px] font-medium text-rose-100/95 leading-relaxed max-w-md">
                                Cek sinergi tim &amp; counter lawan dari data MPL ID.
                            </p>
                        </div>

                        <div class="flex items-center gap-2.5 flex-wrap pt-1">
                            <a href="{{ route('draft.recommendation') }}"
                               class="cta-white-pill !bg-white bg-[#FFFFFF] hover:bg-slate-100 !text-[#0B0E17] font-bold text-xs rounded-full px-6 py-3 inline-flex items-center gap-2 shadow-[0_8px_24px_rgba(0,0,0,0.30)] active:scale-95 transition-all group">
                                <span>Mulai Draft</span>
                                <span class="transition-transform duration-200 group-hover:translate-x-0.5">&rarr;</span>
                            </a>

                            <a href="{{ route('hero.statistics') }}"
                               class="inline-flex items-center gap-1.5 rounded-full px-4 py-2.5 text-[11px] font-extrabold text-white/95 bg-white/10 hover:bg-white/20 border border-white/20 backdrop-blur-md transition-colors">
                                <span>Statistik Hero</span>
                                <span>&rarr;</span>
                            </a>

                            <a href="{{ route('matches') }}"
                               class="inline-flex items-center gap-1.5 rounded-full px-4 py-2.5 text-[11px] font-extrabold text-white/95 bg-white/10 hover:bg-white/20 border border-white/20 backdrop-blur-md transition-colors">
                                <span>Data Turnamen</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- ZONA KIRI + TENGAH BENTO COCKPIT (9 KOLOM) -->
        <div class="lg:col-span-9 flex flex-col gap-4 min-w-0">

            <!-- KARTU OVERVIEW UTAMA (FOCAL POINT) -->
            <section data-bento-card
                     class="bento-overview-card rounded-[28px] p-6 flex flex-col justify-between gap-5 min-w-0">

                <!-- Header Overview + Quick Stats Meta -->
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-lg xl:text-xl font-black text-white tracking-tight uppercase leading-none">
                            OVERVIEW
                        </h2>
                        <p class="text-[11px] font-semibold text-slate-400 mt-1">
                            MetaScout Tournament Cockpit &middot; MPL ID S18
                        </p>
                    </div>
                    <span class="text-[10.5px] font-bold text-slate-400 uppercase tracking-wider tabular-nums">
                        {{ $totalHeroCount }} Hero &middot; {{ $totalGames }} Game
                    </span>
                </div>

                <!-- Visual Proporsi 4 Map Aktif (Interactive Soft Wave + Segmented Bar) -->
                <div class="rounded-2xl bg-white/[0.03] border border-white/[0.07] p-3.5 space-y-2.5">
                    <div class="flex items-center justify-between gap-2 text-[11px]">
                        <span class="font-bold uppercase tracking-wider text-slate-400">Proporsi 4 Map Aktif</span>
                        <span class="map-prop-readout font-bold text-slate-200 tabular-nums truncate">
                            Hover segmen map
                        </span>
                    </div>

                    <div class="relative pt-1">
                        <svg viewBox="0 0 400 34" preserveAspectRatio="none" class="w-full h-7 opacity-60 pointer-events-none" aria-hidden="true">
                            <defs>
                                <linearGradient id="overviewWaveGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                                    <stop offset="0%" stop-color="#38BDF8" stop-opacity="0.45"/>
                                    <stop offset="35%" stop-color="#34D399" stop-opacity="0.45"/>
                                    <stop offset="68%" stop-color="#A78BFA" stop-opacity="0.45"/>
                                    <stop offset="100%" stop-color="#FBBF24" stop-opacity="0.45"/>
                                </linearGradient>
                            </defs>
                            <path d="M 0 26 C 50 8, 95 28, 145 14 C 195 2, 240 28, 295 15 C 340 5, 375 22, 400 11 L 400 34 L 0 34 Z"
                                  fill="url(#overviewWaveGrad)" opacity="0.28"/>
                            <path d="M 0 26 C 50 8, 95 28, 145 14 C 195 2, 240 28, 295 15 C 340 5, 375 22, 400 11"
                                  fill="none" stroke="url(#overviewWaveGrad)" stroke-width="2" stroke-linecap="round"/>
                        </svg>

                        <div class="w-full h-2 rounded-full overflow-hidden flex gap-0.5 bg-white/[0.05] -mt-1.5 relative z-10">
                            @foreach($mapVariants as $idx => $map)
                                <div class="map-seg-piece h-full cursor-pointer"
                                     data-map-group="desktop"
                                     data-map-seg-idx="{{ $idx }}"
                                     data-map-name="{{ $map['name'] }}"
                                     data-map-games="{{ $map['games_count'] ?? 0 }}"
                                     data-map-pct="{{ number_format($map['pct_total'] ?? 0, 1) }}"
                                     style="width: {{ max(4, $map['pct_bar'] ?? 25) }}%; background-color: {{ $map['color'] ?? '#F43F5E' }};"></div>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-x-3.5 gap-y-1">
                        @foreach($mapVariants as $idx => $map)
                            <button type="button"
                                    class="map-seg-legend inline-flex items-center gap-1.5 text-[10.5px] font-semibold text-slate-300 hover:text-white transition-colors cursor-pointer"
                                    data-map-group="desktop"
                                    data-map-seg-idx="{{ $idx }}"
                                    data-map-name="{{ $map['name'] }}"
                                    data-map-games="{{ $map['games_count'] ?? 0 }}"
                                    data-map-pct="{{ number_format($map['pct_total'] ?? 0, 1) }}">
                                <span class="w-2 h-2 rounded-full flex-shrink-0 {{ $map['dot_class'] ?? 'bg-rose-400' }}"></span>
                                <span>{{ $map['name'] }}</span>
                                <span class="text-slate-500 tabular-nums">({{ $map['games_count'] ?? 0 }})</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Bagian Bawah Kartu Overview: 3 Metrik Sejajar -->
                <div class="grid grid-cols-3 gap-4 pt-4 border-t border-white/[0.08] items-end">

                    <!-- Metrik 1: Total Game -->
                    <div class="min-w-0">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.15em] block mb-1.5">
                            Total Game
                        </span>
                        <div class="flex items-baseline gap-1.5">
                            <span data-count-int="{{ $totalGames }}"
                                  class="text-3xl xl:text-[34px] font-black text-white tracking-tight tabular-nums leading-none">{{ $totalGames }}</span>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Game</span>
                        </div>
                        <p class="text-[10.5px] font-medium text-slate-500 mt-2 truncate">
                            Dataset MPL ID S18
                        </p>
                    </div>

                    <!-- Metrik 2: Rata-Rata Durasi + Mini Skala Fastest-Longest -->
                    <div class="min-w-0">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.15em] block mb-1.5">
                            Rata-Rata Durasi
                        </span>
                        <div class="flex items-baseline gap-1.5">
                            <span data-count-time="{{ $avgFormatted }}"
                                  class="text-3xl xl:text-[34px] font-black text-white tracking-tight tabular-nums leading-none">{{ $avgFormatted }}</span>
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">MENIT</span>
                        </div>
                        <div class="mt-2.5 space-y-1">
                            <div class="relative h-2 flex items-center">
                                <div class="w-full h-1 rounded-full bg-white/[0.09] overflow-hidden">
                                    <div class="h-full rounded-full bg-gradient-to-r from-sky-400/75 to-rose-500"
                                         style="width: {{ $avgScalePct }}%;"></div>
                                </div>
                                <span class="absolute top-1/2 -translate-y-1/2 -translate-x-1/2 w-2.5 h-2.5 rounded-full bg-[#F43F5E] border border-white shadow-[0_0_10px_rgba(244,63,94,0.9)]"
                                      style="left: {{ $avgScalePct }}%;"></span>
                            </div>
                            <div class="flex justify-between text-[9.5px] font-bold text-slate-400 tabular-nums">
                                <span data-count-time="{{ $fastestFormatted }}">{{ $fastestFormatted }}</span>
                                <span data-count-time="{{ $longestFormatted }}">{{ $longestFormatted }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Metrik 3: Map Faction Bias (Grafik Arc SVG Interaktif) -->
                    <div class="min-w-0 flex items-center justify-between gap-2.5">
                        <div class="relative w-[108px] h-[66px] flex-shrink-0 flex items-end justify-center">
                            <svg viewBox="0 0 112 66" class="w-full h-full overflow-visible">
                                <path d="M 12 56 A 44 44 0 0 1 100 56"
                                      fill="none" stroke="rgba(255,255,255,0.08)" stroke-width="9" stroke-linecap="round"/>
                                <path d="M 12 56 A 44 44 0 0 1 100 56"
                                      fill="none" stroke="#38BDF8" stroke-width="9" stroke-linecap="round"
                                      stroke-dasharray="{{ $deskBlueLen }} {{ round($deskHalfArc + 16, 2) }}"
                                      stroke-dashoffset="0"
                                      class="faction-arc-seg text-sky-400"
                                      data-gauge-group="desktop" data-side="blue"/>
                                <path d="M 12 56 A 44 44 0 0 1 100 56"
                                      fill="none" stroke="#F43F5E" stroke-width="9" stroke-linecap="round"
                                      stroke-dasharray="{{ $deskRedLen }} {{ round($deskHalfArc + 16, 2) }}"
                                      stroke-dashoffset="-{{ round($deskBlueLen + $deskArcGap, 2) }}"
                                      class="faction-arc-seg text-rose-500"
                                      data-gauge-group="desktop" data-side="red"/>
                            </svg>
                            <div class="pointer-events-none absolute inset-x-0 bottom-0.5 text-center leading-none">
                                <span class="faction-readout-pct text-xs font-black text-white tabular-nums"
                                      data-gauge-group="desktop"
                                      data-count-pct="{{ number_format($defaultFocusSide === 'blue' ? $bluePct : $redPct, 1, '.', '') }}">{{ $defaultFocusPct }}</span>
                                <span class="faction-readout-label block text-[8.5px] font-extrabold uppercase tracking-wider {{ $defaultFocusSide === 'blue' ? 'text-sky-400' : 'text-rose-400' }} mt-0.5"
                                      data-gauge-group="desktop">{{ $defaultFocusText }} {{ $defaultFocusWins }}W</span>
                            </div>
                        </div>

                        <div class="min-w-0 flex-1 space-y-1.5 text-[10px]">
                            <span class="text-[9.5px] font-bold uppercase tracking-wider text-slate-400 block">Faction Bias</span>
                            <button type="button"
                                    class="faction-side-btn w-full flex items-center justify-between gap-1 text-left hover:text-sky-300 transition-colors cursor-pointer"
                                    data-gauge-group="desktop" data-side="blue">
                                <span class="inline-flex items-center gap-1 font-bold text-slate-300">
                                    <span class="w-1.5 h-1.5 rounded-full bg-sky-400"></span>Blue
                                </span>
                                <span class="font-black text-white tabular-nums" data-count-pct="{{ number_format($bluePct, 1, '.', '') }}">{{ $blueWinLabel }}</span>
                            </button>
                            <button type="button"
                                    class="faction-side-btn w-full flex items-center justify-between gap-1 text-left hover:text-rose-300 transition-colors cursor-pointer"
                                    data-gauge-group="desktop" data-side="red">
                                <span class="inline-flex items-center gap-1 font-bold text-slate-300">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>Red
                                </span>
                                <span class="font-black text-white tabular-nums" data-count-pct="{{ number_format($redPct, 1, '.', '') }}">{{ $redWinLabel }}</span>
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ZONA BAWAH: 3 KARTU GRAFIK BATANG TOP 5 SEJAJAR + FOOTER DINAMIS -->
            <div class="flex-1 flex flex-col justify-between gap-3.5">
                <div class="grid grid-cols-3 gap-4 items-stretch flex-1">

                    <!-- Kartu 1: Top 5 Most Banned (Crimson) -->
                    <div data-bento-card class="bento-surface rounded-[24px] p-4 xl:p-5 flex flex-col justify-between min-w-0">
                        <div class="flex items-center justify-between gap-2 pb-3 border-b border-white/[0.07]">
                            <h3 class="text-[11px] font-black uppercase tracking-[0.12em] text-white truncate">
                                Top 5 Most Banned
                            </h3>
                            <span class="w-2 h-2 rounded-full bg-[#F43F5E] shadow-[0_0_8px_rgba(244,63,94,0.85)] flex-shrink-0"></span>
                        </div>
                        <div id="desktopBarBanned" class="pt-4 flex-1 flex flex-col justify-end"></div>
                    </div>

                    <!-- Kartu 2: Top 5 Most Picked (Sky/Blue) -->
                    <div data-bento-card class="bento-surface rounded-[24px] p-4 xl:p-5 flex flex-col justify-between min-w-0">
                        <div class="flex items-center justify-between gap-2 pb-3 border-b border-white/[0.07]">
                            <h3 class="text-[11px] font-black uppercase tracking-[0.12em] text-white truncate">
                                Top 5 Most Picked
                            </h3>
                            <span class="w-2 h-2 rounded-full bg-[#38BDF8] shadow-[0_0_8px_rgba(56,189,248,0.85)] flex-shrink-0"></span>
                        </div>
                        <div id="desktopBarPicked" class="pt-4 flex-1 flex flex-col justify-end"></div>
                    </div>

                    <!-- Kartu 3: Top 5 Win Rate (Emerald) -->
                    <div data-bento-card class="bento-surface rounded-[24px] p-4 xl:p-5 flex flex-col justify-between min-w-0">
                        <div class="flex items-center justify-between gap-2 pb-3 border-b border-white/[0.07]">
                            <h3 class="text-[11px] font-black uppercase tracking-[0.12em] text-white truncate">
                                Top 5 Win Rate
                            </h3>
                            <span class="w-2 h-2 rounded-full bg-[#10B981] shadow-[0_0_8px_rgba(16,185,129,0.85)] flex-shrink-0"></span>
                        </div>
                        <div id="desktopBarWinrate" class="pt-4 flex-1 flex flex-col justify-end"></div>
                    </div>

                </div>

                <!-- Dynamic Footer Bar Below 3 Top-5 Cards -->
                <div class="px-1 flex items-center justify-between text-[11px] font-bold uppercase tracking-wider text-slate-400">
                    <span class="tabular-nums">
                        Menampilkan <strong class="text-white" data-count-int="{{ $allThreeUniqueTopCount }}">{{ $allThreeUniqueTopCount }}</strong> dari <strong class="text-white" data-count-int="{{ $totalHeroCount }}">{{ $totalHeroCount }}</strong> hero
                    </span>
                    <a href="{{ route('hero.statistics') }}"
                       class="text-rose-400 hover:text-rose-300 font-extrabold inline-flex items-center gap-1.5 transition-colors">
                        <span>Lihat Statistik Seluruh Hero</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- ZONA KANAN PENUH (FULL-HEIGHT RIGHT RAIL - 3 KOLOM): PANEL MAP -->
        <aside data-bento-card
               class="lg:col-span-3 bento-surface rounded-[28px] p-5 flex flex-col min-w-0 h-full">
            <div class="pb-3.5 border-b border-white/[0.08] flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-[#F43F5E]"></span>
                <h2 data-gsap-words="scroll" class="text-xs font-black text-white uppercase tracking-[0.16em]">
                    MAP
                </h2>
            </div>

            <div class="flex-1 flex flex-col justify-between divide-y divide-white/[0.07] pt-1">
                @foreach($mapVariants as $map)
                    <div class="py-3.5 flex-1 flex items-center gap-3 min-w-0 hover:bg-white/[0.025] -mx-2 px-2 rounded-xl transition-colors">
                        <img src="{{ $map['image'] }}"
                             alt="{{ $map['name'] }}"
                             class="w-11 h-11 rounded-xl object-cover border border-white/10 flex-shrink-0"
                             onerror="this.onerror=null; this.src='/images/maps/healing_turtle.webp';">
                        <div class="min-w-0 flex-1">
                            <h3 class="text-xs font-extrabold text-white tracking-tight truncate">
                                {{ $map['name'] }}
                            </h3>
                            <p class="text-[11px] text-slate-400 font-medium leading-snug mt-0.5 line-clamp-3">
                                {{ $map['desc'] }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </aside>

    </div>

    <!-- =================================================================== -->
    <!-- MOBILE LAYOUT (< lg): FULL-BLEED 4-LAYER HIRARA HEADER + BENTO      -->
    <!-- =================================================================== -->
    <div id="mobileBentoDashboard" class="lg:hidden space-y-3.5">

        <!-- 1. Unified Full-Bleed Deep Crimson Header + 4-Layer Hirara -->
        <section class="mobile-crimson-header-bleed relative rounded-b-[28px] overflow-hidden px-5 pb-6">
            <!-- LAYER 1 (z-10): Deep Crimson Gradient Base (via .mobile-crimson-header-bleed) -->
            <div class="pointer-events-none absolute inset-0 z-10" aria-hidden="true"></div>

            <!-- LAYER 2 (z-20): Large Hirara PNG on Right + Fade Mask on Left Edge -->
            <div class="pointer-events-none absolute inset-0 z-20 overflow-hidden rounded-b-[28px]" aria-hidden="true">
                <img src="{{ $hiraraRenderAsset }}"
                     alt="Hirara"
                     class="absolute right-[-32px] bottom-[-14%] h-[150%] w-auto max-w-none object-contain select-none"
                     style="-webkit-mask-image: linear-gradient(to right, transparent 0%, black 28%, black 100%); mask-image: linear-gradient(to right, transparent 0%, black 28%, black 100%);">
            </div>

            <!-- LAYER 3 (z-30): Smooth Feathered Dark Scrim on Left (~92% fading smoothly to transparent) -->
            <div class="pointer-events-none absolute inset-0 z-30 rounded-b-[28px] overflow-hidden"
                 style="background: radial-gradient(ellipse 85% 115% at 12% 58%, rgba(11, 14, 23, 0.92) 0%, rgba(14, 6, 14, 0.72) 45%, rgba(14, 6, 14, 0.28) 74%, rgba(14, 6, 14, 0) 100%);"
                 aria-hidden="true"></div>

            <!-- LAYER 4 (z-40): Foreground Text, Update Badge (pr-14 clears top-right floating burger) & White CTA -->
            <div data-bento-card class="relative z-40 space-y-4">
                <div class="flex items-center justify-between gap-2 pt-0.5 pr-14 flex-wrap">
                    <h1 class="text-2xl font-black text-white tracking-tight uppercase leading-none">
                        DASHBOARD
                    </h1>
                    <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-black/30 border border-white/15 text-[10px] font-bold text-rose-100 tabular-nums">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>{{ $lastUpdatedDate }}</span>
                    </div>
                </div>

                <div class="pt-2 border-t border-white/15 space-y-3.5 max-w-[85%]">
                    <div>
                        <h2 class="text-lg font-black text-white tracking-tight uppercase leading-snug">
                            REKOMENDASI DRAFT PICK
                        </h2>
                        <p class="text-xs text-rose-100/95 font-medium leading-relaxed mt-1">
                            Cek sinergi tim &amp; counter lawan dari data MPL ID.
                        </p>
                    </div>

                    <div>
                        <a href="{{ route('draft.recommendation') }}"
                           class="cta-white-pill !bg-white bg-[#FFFFFF] hover:bg-slate-100 !text-[#0B0E17] font-bold text-xs rounded-full px-6 py-3 inline-flex items-center justify-center gap-2 shadow-[0_8px_24px_rgba(0,0,0,0.30)] active:scale-95 transition-all">
                            <span>Mulai Draft</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. Dua Kartu Akses Cepat Sejajar di Atas Kanvas Gelap (#0B0E17) -->
        <div class="grid grid-cols-2 gap-3">
            <a href="{{ route('hero.statistics') }}"
               data-bento-card
               class="bento-slate-glass rounded-2xl p-3.5 flex items-center justify-between gap-2.5 hover:border-rose-400/35 transition-colors group">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="w-8 h-8 rounded-xl bg-white/[0.06] border border-white/10 text-rose-400 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A2.25 2.25 0 013 18.75v-5.625zM16.5 7.5V18.75m0 0A2.25 2.25 0 0114.25 21h-2.25a2.25 2.25 0 01-2.25-2.25V9.75m6 9a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25h-2.25a2.25 2.25 0 00-2.25 2.25v1.5m6 0v7.5"/>
                        </svg>
                    </span>
                    <span class="text-xs font-extrabold text-white tracking-tight leading-tight">
                        Statistik Hero
                    </span>
                </div>
                <span class="text-slate-400 group-hover:text-white text-base font-bold leading-none flex-shrink-0 transition-transform duration-200 group-hover:translate-x-0.5">&rsaquo;</span>
            </a>

            <a href="{{ route('matches') }}"
               data-bento-card
               class="bento-slate-glass rounded-2xl p-3.5 flex items-center justify-between gap-2.5 hover:border-rose-400/35 transition-colors group">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="w-8 h-8 rounded-xl bg-white/[0.06] border border-white/10 text-sky-400 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.504-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.003 0H9.497m5.003 0a3 3 0 002.993-2.658L18 7.5H6l.507 5.217A3 3 0 009.497 15.375m7.5-7.875v-1.5a2.25 2.25 0 00-2.25-2.25h-5.25a2.25 2.25 0 00-2.25 2.25v1.5m9.75 0H4.5"/>
                        </svg>
                    </span>
                    <span class="text-xs font-extrabold text-white tracking-tight leading-tight">
                        Data Turnamen
                    </span>
                </div>
                <span class="text-slate-400 group-hover:text-white text-base font-bold leading-none flex-shrink-0 transition-transform duration-200 group-hover:translate-x-0.5">&rsaquo;</span>
            </a>
        </div>

        <!-- 3. Bento 2 Kolom Berdampingan (Total Game | Durasi Match) -->
        <div class="grid grid-cols-2 gap-3 items-stretch">
            <!-- Kiri: Total Game + Mini Bar Proporsi 4 Map -->
            <div data-bento-card class="bento-surface rounded-2xl p-3.5 flex flex-col justify-between gap-3 min-w-0">
                <div>
                    <span class="text-[9.5px] font-bold uppercase tracking-[0.14em] text-slate-400 block">Total Game</span>
                    <div class="flex items-baseline gap-1 mt-1">
                        <span data-count-int="{{ $totalGames }}"
                              class="text-2xl font-black text-white tabular-nums leading-none">{{ $totalGames }}</span>
                        <span class="text-[9.5px] font-bold text-slate-400 uppercase">S18</span>
                    </div>
                </div>
                <div class="space-y-1.5">
                    <div class="w-full h-1.5 rounded-full overflow-hidden flex gap-0.5 bg-white/[0.05]">
                        @foreach($mapVariants as $idx => $map)
                            <div class="h-full"
                                 style="width: {{ max(4, $map['pct_bar'] ?? 25) }}%; background-color: {{ $map['color'] ?? '#F43F5E' }};"></div>
                        @endforeach
                    </div>
                    <div class="flex items-center justify-between text-[9px] font-bold text-slate-400 tabular-nums">
                        <span>4 Map Aktif</span>
                        <span>100%</span>
                    </div>
                </div>
            </div>

            <!-- Kanan: Durasi Match + Mini Range Fastest - Longest -->
            <div data-bento-card class="bento-surface rounded-2xl p-3.5 flex flex-col justify-between gap-3 min-w-0">
                <div>
                    <span class="text-[9.5px] font-bold uppercase tracking-[0.14em] text-slate-400 block">Durasi Match</span>
                    <div class="flex items-baseline gap-1 mt-1">
                        <span data-count-time="{{ $avgFormatted }}"
                              class="text-2xl font-black text-white tabular-nums leading-none">{{ $avgFormatted }}</span>
                        <span class="text-[9px] font-bold text-slate-400 uppercase">MIN</span>
                    </div>
                </div>
                <div class="space-y-1.5">
                    <div class="relative h-2 flex items-center">
                        <div class="w-full h-1 rounded-full bg-white/[0.08] overflow-hidden">
                            <div class="h-full rounded-full bg-gradient-to-r from-sky-400/75 to-rose-500"
                                 style="width: {{ $avgScalePct }}%;"></div>
                        </div>
                        <span class="absolute top-1/2 -translate-y-1/2 -translate-x-1/2 w-2.5 h-2.5 rounded-full bg-[#F43F5E] border border-white shadow-[0_0_8px_rgba(244,63,94,0.9)]"
                              style="left: {{ $avgScalePct }}%;"></span>
                    </div>
                    <div class="flex items-center justify-between text-[9px] font-bold text-slate-400 tabular-nums">
                        <span data-count-time="{{ $fastestFormatted }}">{{ $fastestFormatted }}</span>
                        <span>&ndash;</span>
                        <span data-count-time="{{ $longestFormatted }}">{{ $longestFormatted }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. Kartu Map Faction Bias (Grafik Arc di Kiri + Blue vs Red di Kanan) -->
        <div data-bento-card class="bento-surface rounded-2xl p-4">
            <div class="flex items-center justify-between gap-4">
                <!-- Kiri: Arc Semi-Circle SVG -->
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
                              data-gauge-group="mobile">{{ $defaultFocusText }} &middot; {{ $defaultFocusWins }}W</span>
                    </div>
                </div>

                <!-- Kanan: Rincian Blue Side vs Red Side -->
                <div class="flex-1 min-w-0 space-y-2">
                    <span class="text-[9.5px] font-bold uppercase tracking-[0.14em] text-slate-400 block">
                        Map Faction Bias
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

        <!-- 5. Kartu Top 5 Meta (1 Baris Tab Filter + Batang Kapsul Ber-Track) -->
        <div data-bento-card class="bento-surface rounded-2xl p-4 pb-5">
            <div class="flex items-center justify-between gap-2 pb-3 border-b border-white/[0.07]">
                <h2 class="text-xs font-black text-white uppercase tracking-[0.12em]">Top 5 Meta</h2>
                <span class="text-[10px] font-bold text-slate-400">Tap batang</span>
            </div>

            <!-- 1 Row Tab Filter -->
            <div class="grid grid-cols-3 gap-1.5 mt-3 p-1 rounded-xl bg-white/[0.04] border border-white/[0.08]">
                <button type="button" data-mobile-tab="banned"
                        class="mob-meta-tab py-1.5 px-2 rounded-lg text-[10.5px] font-bold bg-[#9F1239] text-white transition-colors cursor-pointer">
                    Most Banned
                </button>
                <button type="button" data-mobile-tab="picked"
                        class="mob-meta-tab py-1.5 px-2 rounded-lg text-[10.5px] font-bold text-slate-400 transition-colors cursor-pointer">
                    Most Picked
                </button>
                <button type="button" data-mobile-tab="winrate"
                        class="mob-meta-tab py-1.5 px-2 rounded-lg text-[10.5px] font-bold text-slate-400 transition-colors cursor-pointer">
                    Win Rate
                </button>
            </div>

            <div id="mobileBarStage" class="pt-4 pb-2"></div>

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

        <!-- 6. Kartu MAP (4 Map Bersih tanpa AKTIF & tanpa baris meta) -->
        <div data-bento-card class="bento-surface rounded-2xl p-4">
            <div class="pb-3 border-b border-white/[0.08] flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-[#F43F5E]"></span>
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
    <!-- ADMIN CALLOUT STRIP (PRESERVES ACCESS REQUEST MODAL & LOGIN)        -->
    <!-- =================================================================== -->
    <section data-bento-card
             class="bento-surface rounded-2xl px-4 py-3.5 sm:px-5 flex items-center justify-between flex-wrap gap-3">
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

        // 1. Segmented Map Proportion Hover / Tap
        const segPieces = Array.from(document.querySelectorAll('.map-seg-piece'));
        const segLegends = Array.from(document.querySelectorAll('.map-seg-legend'));
        const readoutEl = document.querySelector('.map-prop-readout');

        const highlightMapSeg = (targetIdx) => {
            if (targetIdx === null) {
                segPieces.forEach((p) => p.classList.remove('is-dimmed', 'is-focused'));
                if (readoutEl) readoutEl.textContent = 'Hover segmen map';
                return;
            }
            segPieces.forEach((p) => {
                const match = p.dataset.mapSegIdx === targetIdx;
                p.classList.toggle('is-dimmed', !match);
                p.classList.toggle('is-focused', match);
                if (match && readoutEl) {
                    readoutEl.textContent = p.dataset.mapName + ': ' + p.dataset.mapGames + ' game (' + p.dataset.mapPct + '%)';
                }
            });
        };

        [...segPieces, ...segLegends].forEach((el) => {
            const idx = el.dataset.mapSegIdx;
            el.addEventListener('mouseenter', () => highlightMapSeg(idx));
            el.addEventListener('mouseleave', () => highlightMapSeg(null));
            el.addEventListener('click', () => highlightMapSeg(idx));
        });

        // 2. Interactive Arc SVG Gauge (Desktop & Mobile)
        const factionStats = {
            blue: { pct: @json($blueWinLabel), wins: @json($blueCount), shortLabel: 'BLUE', colorClass: 'text-sky-400' },
            red:  { pct: @json($redWinLabel),  wins: @json($redCount),  shortLabel: 'RED',  colorClass: 'text-rose-400' },
        };
        const defaultFactionSide = @json($defaultFocusSide);

        const setFactionGroupFocus = (group, side) => {
            const target = side || defaultFactionSide;
            const info = factionStats[target];
            const pctEl = document.querySelector('.faction-readout-pct[data-gauge-group="' + group + '"]');
            const lblEl = document.querySelector('.faction-readout-label[data-gauge-group="' + group + '"]');
            if (pctEl && lblEl && info) {
                pctEl.textContent = info.pct;
                lblEl.textContent = (group === 'mobile' ? info.shortLabel + ' · ' + info.wins + 'W' : info.shortLabel + ' ' + info.wins + 'W');
                lblEl.className = 'faction-readout-label block text-[8.5px] font-extrabold uppercase tracking-wider mt-0.5 ' + info.colorClass;
            }
            const baseStroke = group === 'mobile' ? '11' : '9';
            const activeStroke = group === 'mobile' ? '14' : '12';
            const dimStroke = group === 'mobile' ? '9' : '7.5';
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

        // 3. Slim Capsule Vertical Bar Charts + Liquid Glass Tooltip
        const chartDatasets = {
            banned:  @json($topBannedHeroes),
            picked:  @json($topPickedHeroes),
            winrate: @json($topWinRateHeroes),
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

        const renderCapsuleChart = (container, items, metricKey, fillGradient, pctColorClass, trackHeightClass) => {
            if (!container) return;
            container.replaceChildren();

            const grid = document.createElement('div');
            grid.className = 'grid grid-cols-5 gap-1.5 sm:gap-2 items-end';

            const maxVal = Math.max(20, ...items.map((h) => Number(h[metricKey] || 0)));

            items.forEach((hero, idx) => {
                const rawVal = Number(hero[metricKey] || 0);
                const pctH = Math.max(10, Math.min(100, (rawVal / maxVal) * 100));

                const col = document.createElement('div');
                col.className = 'capsule-bar-col flex flex-col items-center text-center min-w-0 cursor-pointer';
                attachBarTooltip(col, hero);

                const pctLabel = document.createElement('span');
                pctLabel.className = 'text-[9.5px] xl:text-[10px] font-black tabular-nums mb-1.5 ' + pctColorClass;
                pctLabel.textContent = rawVal.toFixed(1) + '%';

                const track = document.createElement('div');
                track.className = 'w-2.5 sm:w-3 ' + trackHeightClass + ' rounded-full bg-white/[0.06] p-px flex items-end overflow-hidden';

                const fill = document.createElement('div');
                fill.className = 'capsule-bar-fill w-full rounded-full';
                fill.style.background = fillGradient;
                fill.style.height = prefersReducedMotion ? (pctH.toFixed(1) + '%') : '0%';

                track.appendChild(fill);

                const avatar = document.createElement('img');
                avatar.src = hero.portrait || '';
                avatar.alt = hero.name || '';
                avatar.className = 'w-7 h-7 sm:w-8 sm:h-8 rounded-full object-cover border border-white/15 mt-2 flex-shrink-0';
                avatar.onerror = () => {
                    avatar.onerror = null;
                    avatar.src = 'https://ui-avatars.com/api/?name=' + encodeURIComponent(hero.name || 'H') + '&background=700B1A&color=fff';
                };

                const nm = document.createElement('span');
                nm.className = 'text-[9.5px] xl:text-[10px] font-bold text-slate-200 truncate w-full mt-1 leading-tight';
                nm.textContent = hero.name || '';

                col.appendChild(pctLabel);
                col.appendChild(track);
                col.appendChild(avatar);
                col.appendChild(nm);
                grid.appendChild(col);

                if (!prefersReducedMotion) {
                    requestAnimationFrame(() => {
                        window.setTimeout(() => {
                            fill.style.height = pctH.toFixed(1) + '%';
                        }, 90 + (idx * 55));
                    });
                }
            });

            container.appendChild(grid);
        };

        // Render all 3 Desktop Capsule Charts simultaneously
        renderCapsuleChart(
            document.getElementById('desktopBarBanned'),
            chartDatasets.banned,
            'ban_num',
            'linear-gradient(180deg, #FB7185 0%, #F43F5E 55%, #9F1239 100%)',
            'text-rose-400',
            'h-36 xl:h-40'
        );
        renderCapsuleChart(
            document.getElementById('desktopBarPicked'),
            chartDatasets.picked,
            'pick_num',
            'linear-gradient(180deg, #7DD3FC 0%, #38BDF8 55%, #0284C7 100%)',
            'text-sky-400',
            'h-36 xl:h-40'
        );
        renderCapsuleChart(
            document.getElementById('desktopBarWinrate'),
            chartDatasets.winrate,
            'win_num',
            'linear-gradient(180deg, #6EE7B7 0%, #10B981 55%, #047857 100%)',
            'text-emerald-400',
            'h-36 xl:h-40'
        );

        // Mobile Tabbed Capsule Chart (Most Banned | Most Picked | Win Rate)
        const mobileStage = document.getElementById('mobileBarStage');
        const mobileVisibleEl = document.getElementById('mobileMetaVisibleCount');
        const mobileTabs = Array.from(document.querySelectorAll('.mob-meta-tab'));
        const mobileConfig = {
            banned:  { key: 'ban_num',  grad: 'linear-gradient(180deg, #FB7185 0%, #F43F5E 100%)', cls: 'text-rose-400' },
            picked:  { key: 'pick_num', grad: 'linear-gradient(180deg, #7DD3FC 0%, #38BDF8 100%)', cls: 'text-sky-400' },
            winrate: { key: 'win_num',  grad: 'linear-gradient(180deg, #6EE7B7 0%, #10B981 100%)', cls: 'text-emerald-400' },
        };

        const renderMobileTab = (tabKey) => {
            const items = chartDatasets[tabKey] || [];
            const cfg = mobileConfig[tabKey] || mobileConfig.banned;
            renderCapsuleChart(mobileStage, items, cfg.key, cfg.grad, cfg.cls, 'h-32');
            if (mobileVisibleEl) mobileVisibleEl.textContent = String(items.length);
        };

        mobileTabs.forEach((btn) => {
            btn.addEventListener('click', () => {
                const mode = btn.dataset.mobileTab;
                mobileTabs.forEach((b) => {
                    const active = b.dataset.mobileTab === mode;
                    b.className = 'mob-meta-tab py-1.5 px-2 rounded-lg text-[10.5px] font-bold transition-colors cursor-pointer ' +
                        (active ? 'bg-[#9F1239] text-white' : 'text-slate-400');
                });
                hideHeroTooltip();
                renderMobileTab(mode);
            });
        });
        renderMobileTab('banned');

        if (prefersReducedMotion) return;

        // 4. Staggered Entrance Animation for Bento Cards (on visible layout)
        const isDesktopView = window.innerWidth >= 1024;
        const bentoCards = Array.from(document.querySelectorAll('[data-bento-card]')).filter((el) => {
            if (el.closest('#desktopBentoDashboard')) return isDesktopView;
            if (el.closest('#mobileBentoDashboard')) return !isDesktopView;
            return true;
        });

        if (typeof gsap !== 'undefined') {
            if (bentoCards.length) {
                gsap.fromTo(
                    bentoCards,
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
            }

            // Word Reveal on Headings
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

        // 5. Count-Up Animation (Integer, MM:SS Time, & Percentage)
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

        document.querySelectorAll('[data-count-int]').forEach((el, idx) => {
            if (el.offsetParent === null) return;
            const target = parseInt(el.dataset.countInt, 10) || 0;
            el.textContent = '0';
            animateValue(1100, 60 + (idx * 35), (p) => {
                el.textContent = String(Math.round(target * p));
            });
        });

        document.querySelectorAll('[data-count-pct]').forEach((el, idx) => {
            if (el.offsetParent === null) return;
            const target = parseFloat(el.dataset.countPct) || 0;
            el.textContent = '0.0%';
            animateValue(1150, 90 + (idx * 45), (p) => {
                el.textContent = (target * p).toFixed(1) + '%';
            });
        });

        document.querySelectorAll('[data-count-time]').forEach((el, idx) => {
            if (el.offsetParent === null) return;
            const parts = String(el.dataset.countTime || '00:00').split(':');
            const totalSec = ((parseInt(parts[0], 10) || 0) * 60) + (parseInt(parts[1], 10) || 0);
            el.textContent = '00:00';
            animateValue(1150, 80 + (idx * 40), (p) => {
                const cur = Math.round(totalSec * p);
                const mm = String(Math.floor(cur / 60)).padStart(2, '0');
                const ss = String(cur % 60).padStart(2, '0');
                el.textContent = mm + ':' + ss;
            });
        });

        // 6. Lenis Smooth Scroll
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
