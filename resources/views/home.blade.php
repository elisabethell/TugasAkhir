@extends('layouts.app')

@section('title', 'MetaScout: Land of Dawn - Overview Turnamen & Rekomendasi Draft MLBB')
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

    /* Editorial Crimson Liquid Glass Primary CTA */
    .dashboard-crimson-cta {
        background: linear-gradient(135deg, rgba(159, 18, 57, 0.86) 0%, rgba(225, 29, 72, 0.72) 100%);
        backdrop-filter: blur(18px) saturate(170%);
        -webkit-backdrop-filter: blur(18px) saturate(170%);
        border: 1px solid rgba(251, 113, 133, 0.36);
        box-shadow:
            inset 0 1px 0 rgba(255, 255, 255, 0.22),
            0 12px 28px -12px rgba(225, 29, 72, 0.6);
        transition: transform 220ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 220ms ease, filter 220ms ease;
    }
    .dashboard-crimson-cta:hover {
        transform: translateY(-1px);
        filter: brightness(1.08);
        box-shadow:
            inset 0 1px 0 rgba(255, 255, 255, 0.28),
            0 16px 34px -12px rgba(244, 63, 94, 0.72);
    }

    /* Segmented Map Proportion Bar */
    .map-seg-piece {
        transition: opacity 200ms ease, transform 220ms cubic-bezier(0.22, 1, 0.36, 1), filter 200ms ease;
    }
    .map-seg-piece.is-dimmed {
        opacity: 0.35;
    }
    .map-seg-piece.is-focused {
        filter: brightness(1.18);
    }

    /* Interactive Faction Gauge Paths */
    .faction-svg-seg {
        transition: stroke-width 240ms cubic-bezier(0.22, 1, 0.36, 1), opacity 220ms ease, filter 220ms ease, stroke-dashoffset 650ms cubic-bezier(0.22, 1, 0.36, 1);
        cursor: pointer;
    }
    .faction-svg-seg.is-dimmed {
        opacity: 0.36;
    }
    .faction-svg-seg.is-active {
        filter: drop-shadow(0 0 10px currentColor);
    }

    /* Animated Chart Bars */
    .meta-bar-fill-v {
        transition: height 560ms cubic-bezier(0.22, 1, 0.36, 1), filter 200ms ease;
        will-change: height;
    }
    .meta-bar-fill-h {
        transition: width 560ms cubic-bezier(0.22, 1, 0.36, 1), filter 200ms ease;
        will-change: width;
    }
    .meta-bar-col:hover .meta-bar-fill-v,
    .meta-bar-row:hover .meta-bar-fill-h,
    .meta-bar-col.is-active .meta-bar-fill-v,
    .meta-bar-row.is-active .meta-bar-fill-h {
        filter: brightness(1.15);
    }

    /* iOS Liquid Glass Floating Chart Tooltip */
    #metaChartTooltip {
        background: rgba(15, 20, 34, 0.82);
        backdrop-filter: blur(20px) saturate(180%);
        -webkit-backdrop-filter: blur(20px) saturate(180%);
        border: 1px solid rgba(255, 255, 255, 0.16);
        box-shadow:
            inset 0 1px 0 rgba(255, 255, 255, 0.18),
            0 20px 44px -14px rgba(0, 0, 0, 0.82);
        transition: opacity 150ms ease, transform 150ms cubic-bezier(0.22, 1, 0.36, 1);
        pointer-events: none;
    }
    #metaChartTooltip.is-visible {
        opacity: 1;
        transform: translate3d(0, 0, 0) scale(1);
    }
</style>
@endpush

@section('content')
<div class="w-full space-y-0">

    <!-- FLASH NOTIFICATIONS -->
    @if(session('success_request'))
        <div class="mb-5 px-4 py-3 rounded-xl bg-emerald-500/15 border border-emerald-400/30 text-emerald-300 flex items-center gap-2.5 text-xs font-bold">
            <span class="text-emerald-400 text-base">✓</span>
            <span>{{ session('success_request') }}</span>
        </div>
    @endif
    @if(session('info'))
        <div class="mb-5 px-4 py-3 rounded-xl bg-sky-500/15 border border-sky-400/30 text-sky-200 flex items-center gap-2.5 text-xs font-bold">
            <span class="text-sky-400 text-base">ℹ</span>
            <span>{{ session('info') }}</span>
        </div>
    @endif

    <!-- 1. OPEN-CANVAS HEADER & MINIMALIST ACTION STRIP -->
    <header class="pt-1 pb-5 border-b border-white/[0.08]">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 pb-5">
            <div>
                <h1 data-gsap-words="hero" class="text-3xl sm:text-4xl lg:text-[42px] font-black text-white tracking-tight uppercase leading-none">
                    DASHBOARD
                </h1>
            </div>

            <div data-gsap-fade class="flex items-center sm:flex-col sm:items-end justify-between gap-1 text-left sm:text-right">
                <div class="inline-flex items-center gap-1.5 text-[10px] font-bold text-slate-400 uppercase tracking-[0.16em]">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Terakhir Diperbarui</span>
                </div>
                <div class="text-xs font-semibold text-slate-300 tabular-nums">
                    UTC+7 &middot; {{ $lastUpdatedDate }} &middot; {{ $lastUpdatedTime }}
                </div>
            </div>
        </div>

        <!-- Compact Editorial Action Strip -->
        <div class="pt-4 border-t border-white/[0.08] flex flex-col lg:flex-row lg:items-center justify-between gap-3.5">
            <a href="{{ route('draft.recommendation') }}"
               class="dashboard-crimson-cta rounded-xl px-4 py-3 flex items-center justify-between gap-4 group">
                <div class="min-w-0">
                    <div class="text-xs sm:text-sm font-black text-white uppercase tracking-wider flex items-center gap-2">
                        <span>Buka Rekomendasi Draft 5v5</span>
                        <span class="transition-transform duration-200 group-hover:translate-x-1">&rarr;</span>
                    </div>
                    <p class="text-[11px] text-rose-100/80 font-medium truncate mt-0.5">
                        Simulasi pick 5v5 berbasis Draft DNA tim, sinergi, counter &amp; rotasi map aktif.
                    </p>
                </div>
            </a>

            <div class="flex items-center gap-5 sm:gap-7 flex-wrap">
                <a href="{{ route('hero.statistics') }}"
                   class="inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider text-slate-200 hover:text-rose-400 transition-colors group py-1">
                    <span>Statistik Hero</span>
                    <span class="text-slate-400 group-hover:text-rose-400 transition-transform duration-200 group-hover:translate-x-0.5">&rarr;</span>
                </a>
                <span class="h-3.5 w-px bg-white/10" aria-hidden="true"></span>
                <a href="{{ route('matches') }}"
                   class="inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider text-slate-200 hover:text-rose-400 transition-colors group py-1">
                    <span>Data Turnamen</span>
                    <span class="text-slate-400 group-hover:text-rose-400 transition-transform duration-200 group-hover:translate-x-0.5">&rarr;</span>
                </a>
            </div>
        </div>
    </header>

    <!-- 2. STRIP METRIK VISUAL (3 KOLOM DIPISAH HAIRLINE VERTIKAL, TANPA KOTAK) -->
    <section data-motion-group="hero-metrics"
             class="grid grid-cols-1 lg:grid-cols-3 divide-y lg:divide-y-0 lg:divide-x divide-white/[0.08] border-b border-white/[0.08]">

        <!-- KOLOM 1: TOTAL GAME + SEGMENTED PROPORTION BAR 4 MAP -->
        <div class="py-6 lg:pr-7 flex flex-col justify-between gap-5 min-w-0">
            <div>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.16em] block mb-2">
                    TOTAL GAME
                </span>
                <div class="flex items-baseline gap-2.5">
                    <span data-count-int="{{ $totalGames }}"
                          class="text-4xl sm:text-[42px] font-black text-white tracking-tight tabular-nums leading-none">{{ $totalGames }}</span>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Game MPL ID S18</span>
                </div>
            </div>

            <div class="space-y-2.5">
                <div class="flex items-center justify-between gap-2 text-[11px]">
                    <span class="text-slate-400 font-semibold">Proporsi 4 Map Aktif</span>
                    <span id="mapProportionReadout" class="font-bold text-slate-200 tabular-nums truncate">Hover segmen map</span>
                </div>

                <!-- Segmented Proportion Bar -->
                <div id="mapSegmentedBar" class="w-full h-2.5 rounded-full overflow-hidden flex gap-0.5 bg-white/[0.05]">
                    @foreach($mapVariants as $idx => $map)
                        <div class="map-seg-piece h-full cursor-pointer"
                             data-map-seg-idx="{{ $idx }}"
                             data-map-name="{{ $map['name'] }}"
                             data-map-games="{{ $map['games_count'] ?? 0 }}"
                             data-map-pct="{{ number_format($map['pct_total'] ?? 0, 1) }}"
                             style="width: {{ max(4, $map['pct_bar'] ?? 25) }}%; background-color: {{ $map['color'] ?? '#F43F5E' }};"
                             title="{{ $map['name'] }}: {{ $map['games_count'] ?? 0 }} game ({{ number_format($map['pct_total'] ?? 0, 1) }}%)"></div>
                    @endforeach
                </div>

                <!-- Compact Color Dot Legend -->
                <div class="flex flex-wrap items-center gap-x-3.5 gap-y-1.5 pt-0.5">
                    @foreach($mapVariants as $idx => $map)
                        <button type="button"
                                class="map-seg-legend inline-flex items-center gap-1.5 text-[10.5px] font-semibold text-slate-300 hover:text-white transition-colors cursor-pointer"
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
        </div>

        <!-- KOLOM 2: RATA-RATA DURASI MATCH + RANGE TIMELINE SCALE -->
        <div class="py-6 lg:px-7 flex flex-col justify-between gap-5 min-w-0">
            <div>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.16em] block mb-2">
                    RATA-RATA DURASI MATCH
                </span>
                <div class="flex items-baseline gap-2">
                    <span data-count-time="{{ $avgFormatted }}"
                          class="text-4xl sm:text-[42px] font-black text-white tracking-tight tabular-nums leading-none">{{ $avgFormatted }}</span>
                    <span class="text-xs font-extrabold uppercase tracking-wider text-slate-400">MENIT</span>
                </div>
            </div>

            <div class="space-y-2">
                <div class="flex items-center justify-between text-[11px] text-slate-400 font-semibold">
                    <span>Range Timeline Scale</span>
                    <span class="text-rose-400 font-bold tabular-nums">Avg {{ $avgFormatted }}</span>
                </div>

                <!-- Horizontal Range Scale with Proportional Glowing Marker -->
                <div class="relative h-6 flex items-center">
                    <div class="w-full h-1.5 rounded-full bg-white/[0.08] relative overflow-hidden">
                        <div class="h-full rounded-full bg-gradient-to-r from-sky-400/70 via-rose-500 to-rose-400"
                             style="width: {{ $avgScalePct }}%;"></div>
                    </div>
                    <!-- Proportional Glowing Marker -->
                    <div class="absolute top-1/2 -translate-y-1/2 -translate-x-1/2 pointer-events-none"
                         style="left: {{ $avgScalePct }}%;">
                        <span class="block w-3.5 h-3.5 rounded-full bg-[#F43F5E] border-2 border-white shadow-[0_0_16px_rgba(244,63,94,0.95)]"></span>
                    </div>
                </div>

                <div class="flex items-center justify-between text-[11px] font-bold text-slate-400 tabular-nums">
                    <span>Fastest: <strong class="text-slate-200" data-count-time="{{ $fastestFormatted }}">{{ $fastestFormatted }}</strong></span>
                    <span>Longest: <strong class="text-slate-200" data-count-time="{{ $longestFormatted }}">{{ $longestFormatted }}</strong></span>
                </div>
            </div>
        </div>

        <!-- KOLOM 3: MAP FACTION BIAS (SVG INTERACTIVE ARC / DONUT) -->
        @php
            $blueWinLabel = number_format($bluePct, 1) . '%';
            $redWinLabel = number_format($redPct, 1) . '%';
            $defaultFocusSide = $bluePct >= $redPct ? 'blue' : 'red';
            $defaultFocusPct = $defaultFocusSide === 'blue' ? $blueWinLabel : $redWinLabel;
            $defaultFocusWins = $defaultFocusSide === 'blue' ? $blueCount : $redCount;
            $defaultFocusText = $defaultFocusSide === 'blue' ? 'BLUE SIDE' : 'RED SIDE';

            // Semi-circle Arc geometry (r=74, circumference=464.96, half=232.48)
            $arcRadius = 74;
            $halfArc = M_PI * $arcRadius;
            $arcGap = 6;
            $usableHalfArc = max(1, $halfArc - $arcGap);
            $arcBlueLen = round(($bluePct / 100) * $usableHalfArc, 2);
            $arcRedLen = round(($redPct / 100) * $usableHalfArc, 2);

            // Full Donut geometry (r=54, circumference=339.29)
            $donutRadius = 54;
            $fullCirc = 2 * M_PI * $donutRadius;
            $donutGap = 8;
            $usableDonut = max(1, $fullCirc - ($donutGap * 2));
            $donutBlueLen = round(($bluePct / 100) * $usableDonut, 2);
            $donutRedLen = round(($redPct / 100) * $usableDonut, 2);
        @endphp
        <div class="py-6 lg:pl-7 flex flex-col justify-between gap-3 min-w-0">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.16em]">
                    MAP FACTION BIAS
                </span>

                <!-- Arc / Donut Mode Toggle -->
                <div class="inline-flex items-center rounded-full bg-white/[0.05] border border-white/10 p-0.5 text-[10px] font-bold">
                    <button type="button"
                            data-gauge-mode="arc"
                            class="gauge-mode-btn px-2.5 py-0.5 rounded-full bg-white/15 text-white transition-colors cursor-pointer">
                        Arc
                    </button>
                    <button type="button"
                            data-gauge-mode="donut"
                            class="gauge-mode-btn px-2.5 py-0.5 rounded-full text-slate-400 hover:text-white transition-colors cursor-pointer">
                        Donut
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between gap-4">
                <!-- Interactive SVG Gauge -->
                <div id="factionGaugeStage" class="relative w-[176px] h-[112px] flex items-center justify-center flex-shrink-0">
                    <!-- Arc Mode SVG -->
                    <svg id="factionArcSvg" viewBox="0 0 180 105" class="w-full h-full overflow-visible">
                        <path d="M 16 90 A 74 74 0 0 1 164 90"
                              fill="none"
                              stroke="rgba(255,255,255,0.08)"
                              stroke-width="12"
                              stroke-linecap="round" />
                        <!-- Blue Segment -->
                        <path d="M 16 90 A 74 74 0 0 1 164 90"
                              fill="none"
                              stroke="#38BDF8"
                              stroke-width="12"
                              stroke-linecap="round"
                              stroke-dasharray="{{ $arcBlueLen }} {{ round($halfArc + 20, 2) }}"
                              stroke-dashoffset="0"
                              class="faction-svg-seg text-sky-400"
                              data-side="blue" />
                        <!-- Red Segment -->
                        <path d="M 16 90 A 74 74 0 0 1 164 90"
                              fill="none"
                              stroke="#F43F5E"
                              stroke-width="12"
                              stroke-linecap="round"
                              stroke-dasharray="{{ $arcRedLen }} {{ round($halfArc + 20, 2) }}"
                              stroke-dashoffset="-{{ round($arcBlueLen + $arcGap, 2) }}"
                              class="faction-svg-seg text-rose-500"
                              data-side="red" />
                    </svg>

                    <!-- Donut Mode SVG -->
                    <svg id="factionDonutSvg" viewBox="0 0 140 140" class="hidden w-[112px] h-[112px] -rotate-90 overflow-visible">
                        <circle cx="70" cy="70" r="{{ $donutRadius }}"
                                fill="none"
                                stroke="rgba(255,255,255,0.08)"
                                stroke-width="12" />
                        <circle cx="70" cy="70" r="{{ $donutRadius }}"
                                fill="none"
                                stroke="#38BDF8"
                                stroke-width="12"
                                stroke-linecap="round"
                                stroke-dasharray="{{ $donutBlueLen }} {{ round($fullCirc, 2) }}"
                                stroke-dashoffset="0"
                                class="faction-svg-seg text-sky-400"
                                data-side="blue" />
                        <circle cx="70" cy="70" r="{{ $donutRadius }}"
                                fill="none"
                                stroke="#F43F5E"
                                stroke-width="12"
                                stroke-linecap="round"
                                stroke-dasharray="{{ $donutRedLen }} {{ round($fullCirc, 2) }}"
                                stroke-dashoffset="-{{ round($donutBlueLen + $donutGap, 2) }}"
                                class="faction-svg-seg text-rose-500"
                                data-side="red" />
                    </svg>

                    <!-- Dynamic Center Readout -->
                    <div id="factionCenterReadout"
                         class="pointer-events-none absolute inset-x-0 bottom-2 flex flex-col items-center justify-center text-center transition-all duration-150">
                        <span id="factionCenterPct" class="text-xl font-black text-white tabular-nums leading-none">{{ $defaultFocusPct }}</span>
                        <span id="factionCenterMeta" class="text-[9.5px] font-extrabold uppercase tracking-wider text-sky-400 mt-1 tabular-nums">
                            {{ $defaultFocusText }} &middot; {{ $defaultFocusWins }} W
                        </span>
                    </div>
                </div>

                <!-- Interactive Side Breakdown Labels -->
                <div class="flex-1 min-w-0 space-y-2.5">
                    <button type="button"
                            class="faction-side-trigger w-full text-left flex items-center justify-between gap-2 py-1 border-b border-white/[0.06] cursor-pointer group"
                            data-side="blue">
                        <span class="inline-flex items-center gap-1.5 text-[11px] font-bold text-slate-300 group-hover:text-sky-300">
                            <span class="w-2 h-2 rounded-full bg-sky-400"></span>
                            <span>Blue Side</span>
                        </span>
                        <span class="text-xs font-black text-white tabular-nums">
                            {{ $blueWinLabel }} <span class="text-[10px] font-semibold text-slate-400">({{ $blueCount }}W)</span>
                        </span>
                    </button>

                    <button type="button"
                            class="faction-side-trigger w-full text-left flex items-center justify-between gap-2 py-1 cursor-pointer group"
                            data-side="red">
                        <span class="inline-flex items-center gap-1.5 text-[11px] font-bold text-slate-300 group-hover:text-rose-300">
                            <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                            <span>Red Side</span>
                        </span>
                        <span class="text-xs font-black text-white tabular-nums">
                            {{ $redWinLabel }} <span class="text-[10px] font-semibold text-slate-400">({{ $redCount }}W)</span>
                        </span>
                    </button>
                </div>
            </div>
        </div>

    </section>

    <!-- 3. SECTION UTAMA BAWAH (12 KOLOM: KIRI 8 TOP 5 META TURNAMEN, KANAN 4 MAP) -->
    <section class="grid grid-cols-1 lg:grid-cols-12 border-b border-white/[0.08]">

        <!-- KIRI (lg:col-span-8): GRAFIK BATANG "TOP 5 META TURNAMEN" -->
        <div class="lg:col-span-8 lg:pr-8 py-7 flex flex-col justify-between min-w-0">
            <div>
                <!-- Header & Interactive Toolbar -->
                <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-3.5 pb-5 border-b border-white/[0.08]">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                        <h2 data-gsap-words="scroll" class="text-xs sm:text-sm font-black text-white uppercase tracking-[0.14em]">
                            TOP 5 META TURNAMEN
                        </h2>
                    </div>

                    <div class="flex items-center justify-between sm:justify-end gap-2.5 flex-wrap">
                        <!-- Mode Tabs -->
                        <div id="metaModeTabs"
                             class="inline-flex items-center rounded-xl bg-white/[0.04] border border-white/[0.09] p-1 gap-0.5 flex-wrap">
                            <button type="button" data-chart-mode="side-by-side"
                                    class="meta-mode-tab px-2.5 py-1 rounded-lg text-[11px] font-bold bg-[#9F1239] text-white transition-colors cursor-pointer">
                                Side-by-Side
                            </button>
                            <button type="button" data-chart-mode="banned"
                                    class="meta-mode-tab px-2.5 py-1 rounded-lg text-[11px] font-bold text-slate-400 hover:text-white transition-colors cursor-pointer">
                                Most Banned
                            </button>
                            <button type="button" data-chart-mode="picked"
                                    class="meta-mode-tab px-2.5 py-1 rounded-lg text-[11px] font-bold text-slate-400 hover:text-white transition-colors cursor-pointer">
                                Most Picked
                            </button>
                            <button type="button" data-chart-mode="winrate"
                                    class="meta-mode-tab px-2.5 py-1 rounded-lg text-[11px] font-bold text-slate-400 hover:text-white transition-colors cursor-pointer">
                                Win Rate
                            </button>
                        </div>

                        <!-- Orientation Toggle -->
                        <div id="metaOrientToggle"
                             class="inline-flex items-center rounded-xl bg-white/[0.04] border border-white/[0.09] p-1 gap-0.5">
                            <button type="button" data-chart-orient="vertical"
                                    class="meta-orient-btn px-2.5 py-1 rounded-lg text-[11px] font-bold bg-white/15 text-white transition-colors cursor-pointer">
                                Vertikal
                            </button>
                            <button type="button" data-chart-orient="horizontal"
                                    class="meta-orient-btn px-2.5 py-1 rounded-lg text-[11px] font-bold text-slate-400 hover:text-white transition-colors cursor-pointer">
                                Horizontal
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Dynamic Chart Stage -->
                <div id="metaChartStage" class="pt-6 min-h-[300px]"></div>
            </div>

            <!-- 100% Dynamic Footer -->
            <div class="border-t border-white/[0.08] pt-4 mt-6 flex justify-between items-center text-[11px] font-bold uppercase tracking-wider text-slate-400 flex-wrap gap-2">
                <span class="tabular-nums">
                    Menampilkan <strong id="metaVisibleHeroCount" class="text-white">{{ $initialUniqueTopCount }}</strong> dari <strong class="text-white">{{ $totalHeroCount }}</strong> hero
                </span>
                <a href="{{ route('hero.statistics') }}"
                   class="text-rose-400 hover:text-rose-300 font-extrabold inline-flex items-center gap-1.5 transition-colors">
                    <span>Lihat Statistik Seluruh Hero</span>
                    <span>&rarr;</span>
                </a>
            </div>
        </div>

        <!-- KANAN (lg:col-span-4): PANEL "MAP" BERSIH TANPA ELEMEN REDUNDAN -->
        <div class="lg:col-span-4 lg:pl-8 border-t lg:border-t-0 lg:border-l border-white/[0.08] py-7 min-w-0">
            <div class="pb-4 border-b border-white/[0.08] flex items-center gap-2.5">
                <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                <h2 data-gsap-words="scroll" class="text-xs sm:text-sm font-black text-white uppercase tracking-[0.14em]">
                    MAP
                </h2>
            </div>

            <div class="divide-y divide-white/[0.07]">
                @foreach($mapVariants as $map)
                    <div class="py-4 flex items-start gap-3.5 hover:bg-white/[0.025] -mx-2 px-2 rounded-lg transition-colors">
                        <img src="{{ $map['image'] }}"
                             alt="{{ $map['name'] }}"
                             class="w-12 h-12 rounded-xl object-cover border border-white/10 flex-shrink-0 mt-0.5"
                             onerror="this.onerror=null; this.src='/images/maps/healing_turtle.webp';">
                        <div class="min-w-0 flex-1">
                            <h3 class="text-sm font-extrabold text-white tracking-tight">
                                {{ $map['name'] }}
                            </h3>
                            <p class="text-xs text-slate-400 font-medium leading-relaxed mt-1 line-clamp-2">
                                {{ $map['desc'] }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </section>

    <!-- 4. ADMIN ACCESS STRIP (OPEN HAIRLINE, PRESERVES LOGIN & REQUEST MODAL) -->
    <section class="py-6 border-b border-white/[0.08] flex items-center justify-between flex-wrap gap-4">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-rose-500/15 border border-rose-400/25 text-rose-400 flex items-center justify-center flex-shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
            <h3 class="text-xs sm:text-sm font-bold text-slate-200">
                Ingin bergabung menjadi admin?
            </h3>
        </div>

        <div class="flex items-center gap-2.5 flex-wrap">
            <button type="button" onclick="openRequestAccessModal()"
                    class="bg-[#9F1239] hover:bg-[#BE123C] text-white text-xs font-bold py-2.5 px-4 rounded-xl inline-flex items-center gap-2 transition-colors uppercase tracking-wider cursor-pointer">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                </svg>
                <span>REQUEST AKSES ADMIN</span>
            </button>

            <a href="{{ route('login') }}"
               class="bg-white/[0.05] hover:bg-white/[0.10] text-slate-200 border border-white/10 text-xs font-bold py-2.5 px-4 rounded-xl inline-flex items-center gap-1.5 transition-colors uppercase tracking-wider">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
                <span>LOGIN LANGSUNG</span>
            </a>
        </div>
    </section>

</div>

<!-- FLOATING iOS LIQUID GLASS TOOLTIP FOR BAR CHART -->
<div id="metaChartTooltip"
     role="tooltip"
     class="fixed z-[90] opacity-0 scale-95 w-60 rounded-2xl p-3.5 hidden">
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

        // 1. Segmented Map Proportion Bar Hover / Tap
        const segPieces = Array.from(document.querySelectorAll('.map-seg-piece'));
        const segLegends = Array.from(document.querySelectorAll('.map-seg-legend'));
        const readoutEl = document.getElementById('mapProportionReadout');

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

        // 2. Interactive SVG Map Faction Bias (Arc / Donut + Hover Readout)
        const gaugeModeBtns = Array.from(document.querySelectorAll('.gauge-mode-btn'));
        const arcSvg = document.getElementById('factionArcSvg');
        const donutSvg = document.getElementById('factionDonutSvg');
        const centerReadout = document.getElementById('factionCenterReadout');
        const centerPct = document.getElementById('factionCenterPct');
        const centerMeta = document.getElementById('factionCenterMeta');
        const svgSegments = Array.from(document.querySelectorAll('.faction-svg-seg'));
        const sideTriggers = Array.from(document.querySelectorAll('.faction-side-trigger'));

        const factionStats = {
            blue: {
                pct: @json($blueWinLabel),
                wins: @json($blueCount),
                label: 'BLUE SIDE',
                colorClass: 'text-sky-400',
            },
            red: {
                pct: @json($redWinLabel),
                wins: @json($redCount),
                label: 'RED SIDE',
                colorClass: 'text-rose-400',
            },
        };
        const defaultFactionSide = @json($defaultFocusSide);

        const setFactionFocus = (side) => {
            const target = side || defaultFactionSide;
            const info = factionStats[target];
            if (centerPct && centerMeta && info) {
                centerPct.textContent = info.pct;
                centerMeta.textContent = info.label + ' · ' + info.wins + ' W';
                centerMeta.className = 'text-[9.5px] font-extrabold uppercase tracking-wider mt-1 tabular-nums ' + info.colorClass;
            }
            svgSegments.forEach((seg) => {
                if (!side) {
                    seg.classList.remove('is-dimmed', 'is-active');
                    seg.setAttribute('stroke-width', '12');
                } else {
                    const active = seg.dataset.side === side;
                    seg.classList.toggle('is-dimmed', !active);
                    seg.classList.toggle('is-active', active);
                    seg.setAttribute('stroke-width', active ? '15' : '10');
                }
            });
        };

        gaugeModeBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const mode = btn.dataset.gaugeMode;
                gaugeModeBtns.forEach((b) => {
                    const isSel = b.dataset.gaugeMode === mode;
                    b.className = 'gauge-mode-btn px-2.5 py-0.5 rounded-full transition-colors cursor-pointer ' +
                        (isSel ? 'bg-white/15 text-white' : 'text-slate-400 hover:text-white');
                });
                if (arcSvg && donutSvg && centerReadout) {
                    const isDonut = mode === 'donut';
                    arcSvg.classList.toggle('hidden', isDonut);
                    donutSvg.classList.toggle('hidden', !isDonut);
                    centerReadout.classList.toggle('bottom-2', !isDonut);
                    centerReadout.classList.toggle('inset-y-0', isDonut);
                }
            });
        });

        [...svgSegments, ...sideTriggers].forEach((el) => {
            const side = el.dataset.side;
            el.addEventListener('mouseenter', () => setFactionFocus(side));
            el.addEventListener('mouseleave', () => setFactionFocus(null));
            el.addEventListener('click', () => setFactionFocus(side));
        });

        // 3. TOP 5 META TURNAMEN Interactive Bar Charts + Liquid Glass Tooltip
        const chartDatasets = {
            banned: @json($topBannedHeroes),
            picked: @json($topPickedHeroes),
            winrate: @json($topWinRateHeroes),
        };
        const chartStage = document.getElementById('metaChartStage');
        const visibleCountEl = document.getElementById('metaVisibleHeroCount');
        const modeButtons = Array.from(document.querySelectorAll('.meta-mode-tab'));
        const orientButtons = Array.from(document.querySelectorAll('.meta-orient-btn'));

        const tooltip = document.getElementById('metaChartTooltip');
        const ttImg = document.getElementById('tooltipHeroImg');
        const ttName = document.getElementById('tooltipHeroName');
        const ttRole = document.getElementById('tooltipHeroRole');
        const ttBan = document.getElementById('tooltipBanRate');
        const ttPick = document.getElementById('tooltipPickRate');
        const ttWin = document.getElementById('tooltipWinRate');

        let activeMode = 'side-by-side';
        let activeOrient = 'vertical';
        let activePinnedEl = null;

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
            const ttWidth = 240;
            const ttHeight = 132;
            const vw = window.innerWidth;
            const vh = window.innerHeight;
            const left = Math.min(vw - ttWidth - 12, Math.max(12, anchorX + 14));
            const top = Math.min(vh - ttHeight - 12, Math.max(12, anchorY - ttHeight - 10));

            tooltip.style.left = left + 'px';
            tooltip.style.top = top + 'px';
            requestAnimationFrame(() => tooltip.classList.add('is-visible'));
        };

        const hideHeroTooltip = () => {
            if (!tooltip) return;
            tooltip.classList.remove('is-visible');
            tooltip.classList.add('hidden');
            if (activePinnedEl) {
                activePinnedEl.classList.remove('is-active');
                activePinnedEl = null;
            }
        };

        document.addEventListener('click', (e) => {
            if (!e.target.closest('.meta-bar-col') && !e.target.closest('.meta-bar-row')) {
                hideHeroTooltip();
            }
        });

        const attachBarTooltipEvents = (el, hero) => {
            el.addEventListener('mousemove', (e) => showHeroTooltip(hero, e.clientX, e.clientY));
            el.addEventListener('mouseleave', hideHeroTooltip);
            el.addEventListener('click', (e) => {
                e.stopPropagation();
                if (activePinnedEl === el) {
                    hideHeroTooltip();
                    return;
                }
                if (activePinnedEl) activePinnedEl.classList.remove('is-active');
                activePinnedEl = el;
                el.classList.add('is-active');
                const rect = el.getBoundingClientRect();
                showHeroTooltip(hero, rect.left + (rect.width / 2), rect.top);
            });
        };

        const buildChartPanel = (title, items, metricKey, barGradient, accentTextClass, compact = false) => {
            const panel = document.createElement('div');
            panel.className = 'min-w-0 flex flex-col justify-between';

            const heading = document.createElement('div');
            heading.className = 'flex items-center justify-between mb-4 pb-2 border-b border-white/[0.06]';

            const hLeft = document.createElement('span');
            hLeft.className = 'text-[11px] font-black uppercase tracking-[0.14em] text-slate-200';
            hLeft.textContent = title;

            const hRight = document.createElement('span');
            hRight.className = 'text-[10px] font-bold uppercase tracking-wider ' + accentTextClass;
            hRight.textContent = metricKey === 'ban_num' ? 'Ban Rate' : (metricKey === 'pick_num' ? 'Pick Rate' : 'Win Rate');

            heading.appendChild(hLeft);
            heading.appendChild(hRight);
            panel.appendChild(heading);

            const maxVal = Math.max(20, ...items.map((item) => Number(item[metricKey] || 0)));

            if (activeOrient === 'vertical') {
                const plot = document.createElement('div');
                plot.className = 'relative pt-6';

                // Subtle horizontal baseline gridlines
                const gridWrap = document.createElement('div');
                gridWrap.className = 'relative h-44 sm:h-48 grid grid-cols-5 gap-2 sm:gap-3 items-end border-b border-white/10 pb-0';

                items.forEach((hero, idx) => {
                    const rawVal = Number(hero[metricKey] || 0);
                    const pctHeight = Math.max(6, Math.min(100, (rawVal / maxVal) * 100));

                    const col = document.createElement('div');
                    col.className = 'meta-bar-col h-full flex flex-col items-center justify-end group cursor-pointer';
                    attachBarTooltipEvents(col, hero);

                    const pctLabel = document.createElement('span');
                    pctLabel.className = 'text-[10px] sm:text-[11px] font-black tabular-nums mb-1.5 ' + accentTextClass;
                    pctLabel.textContent = rawVal.toFixed(1) + '%';

                    const barTrack = document.createElement('div');
                    barTrack.className = 'w-full max-w-[34px] sm:max-w-[40px] flex-1 flex items-end justify-center';

                    const bar = document.createElement('div');
                    bar.className = 'meta-bar-fill-v w-full rounded-t-lg shadow-sm';
                    bar.style.background = barGradient;
                    bar.style.height = '0%';

                    barTrack.appendChild(bar);
                    col.appendChild(pctLabel);
                    col.appendChild(barTrack);
                    gridWrap.appendChild(col);

                    requestAnimationFrame(() => {
                        setTimeout(() => {
                            bar.style.height = pctHeight.toFixed(1) + '%';
                        }, idx * 45);
                    });
                });

                plot.appendChild(gridWrap);

                // X-axis Hero Avatars & Names below baseline
                const labelsRow = document.createElement('div');
                labelsRow.className = 'grid grid-cols-5 gap-2 sm:gap-3 pt-3';
                items.forEach((hero) => {
                    const metaCol = document.createElement('div');
                    metaCol.className = 'flex flex-col items-center text-center min-w-0 cursor-pointer';
                    attachBarTooltipEvents(metaCol, hero);

                    const avatar = document.createElement('img');
                    avatar.src = hero.portrait || '';
                    avatar.alt = hero.name || '';
                    avatar.className = (compact ? 'w-7 h-7' : 'w-8 h-8 sm:w-9 sm:h-9') + ' rounded-full object-cover border border-white/15 mb-1.5 flex-shrink-0';
                    avatar.onerror = () => {
                        avatar.onerror = null;
                        avatar.src = 'https://ui-avatars.com/api/?name=' + encodeURIComponent(hero.name || 'H') + '&background=700B1A&color=fff';
                    };

                    const nm = document.createElement('span');
                    nm.className = 'text-[10.5px] sm:text-[11px] font-extrabold text-white truncate w-full leading-tight';
                    nm.textContent = hero.name || '';

                    const rl = document.createElement('span');
                    rl.className = 'text-[9px] font-bold uppercase tracking-wider text-slate-500 truncate w-full mt-0.5';
                    rl.textContent = hero.role || '';

                    metaCol.appendChild(avatar);
                    metaCol.appendChild(nm);
                    metaCol.appendChild(rl);
                    labelsRow.appendChild(metaCol);
                });

                plot.appendChild(labelsRow);
                panel.appendChild(plot);
            } else {
                const list = document.createElement('div');
                list.className = 'space-y-3.5 pt-1';

                items.forEach((hero, idx) => {
                    const rawVal = Number(hero[metricKey] || 0);
                    const pctWidth = Math.max(6, Math.min(100, (rawVal / maxVal) * 100));

                    const row = document.createElement('div');
                    row.className = 'meta-bar-row space-y-1.5 cursor-pointer group';
                    attachBarTooltipEvents(row, hero);

                    const top = document.createElement('div');
                    top.className = 'flex items-center justify-between gap-2';

                    const heroMeta = document.createElement('div');
                    heroMeta.className = 'flex items-center gap-2.5 min-w-0';

                    const avatar = document.createElement('img');
                    avatar.src = hero.portrait || '';
                    avatar.alt = hero.name || '';
                    avatar.className = 'w-7 h-7 rounded-full object-cover border border-white/15 flex-shrink-0';
                    avatar.onerror = () => {
                        avatar.onerror = null;
                        avatar.src = 'https://ui-avatars.com/api/?name=' + encodeURIComponent(hero.name || 'H') + '&background=700B1A&color=fff';
                    };

                    const textWrap = document.createElement('div');
                    textWrap.className = 'flex items-baseline gap-2 min-w-0';

                    const nm = document.createElement('span');
                    nm.className = 'text-xs font-extrabold text-white truncate';
                    nm.textContent = hero.name || '';

                    const rl = document.createElement('span');
                    rl.className = 'text-[9.5px] font-bold uppercase tracking-wider text-slate-500 truncate';
                    rl.textContent = hero.role || '';

                    textWrap.appendChild(nm);
                    textWrap.appendChild(rl);
                    heroMeta.appendChild(avatar);
                    heroMeta.appendChild(textWrap);

                    const valSpan = document.createElement('span');
                    valSpan.className = 'text-xs font-black tabular-nums flex-shrink-0 ' + accentTextClass;
                    valSpan.textContent = rawVal.toFixed(1) + '%';

                    top.appendChild(heroMeta);
                    top.appendChild(valSpan);

                    const track = document.createElement('div');
                    track.className = 'w-full h-2.5 rounded-full bg-white/[0.06] overflow-hidden';

                    const bar = document.createElement('div');
                    bar.className = 'meta-bar-fill-h h-full rounded-full';
                    bar.style.background = barGradient;
                    bar.style.width = '0%';

                    track.appendChild(bar);
                    row.appendChild(top);
                    row.appendChild(track);
                    list.appendChild(row);

                    requestAnimationFrame(() => {
                        setTimeout(() => {
                            bar.style.width = pctWidth.toFixed(1) + '%';
                        }, idx * 45);
                    });
                });

                panel.appendChild(list);
            }

            return panel;
        };

        const renderMetaCharts = () => {
            if (!chartStage) return;
            hideHeroTooltip();
            chartStage.replaceChildren();

            let uniqueNames = new Set();

            if (activeMode === 'side-by-side') {
                const grid = document.createElement('div');
                grid.className = 'grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-7';

                grid.appendChild(buildChartPanel(
                    'Top 5 Most Banned',
                    chartDatasets.banned,
                    'ban_num',
                    'linear-gradient(180deg, #FB7185 0%, #E11D48 100%)',
                    'text-rose-400',
                    true
                ));
                grid.appendChild(buildChartPanel(
                    'Top 5 Most Picked',
                    chartDatasets.picked,
                    'pick_num',
                    'linear-gradient(180deg, #38BDF8 0%, #6366F1 100%)',
                    'text-sky-400',
                    true
                ));
                chartStage.appendChild(grid);

                [...chartDatasets.banned, ...chartDatasets.picked].forEach((h) => uniqueNames.add(h.name));
            } else if (activeMode === 'banned') {
                chartStage.appendChild(buildChartPanel(
                    'Top 5 Most Banned',
                    chartDatasets.banned,
                    'ban_num',
                    'linear-gradient(180deg, #FB7185 0%, #E11D48 100%)',
                    'text-rose-400',
                    false
                ));
                chartDatasets.banned.forEach((h) => uniqueNames.add(h.name));
            } else if (activeMode === 'picked') {
                chartStage.appendChild(buildChartPanel(
                    'Top 5 Most Picked',
                    chartDatasets.picked,
                    'pick_num',
                    'linear-gradient(180deg, #38BDF8 0%, #6366F1 100%)',
                    'text-sky-400',
                    false
                ));
                chartDatasets.picked.forEach((h) => uniqueNames.add(h.name));
            } else {
                chartStage.appendChild(buildChartPanel(
                    'Top 5 Win Rate',
                    chartDatasets.winrate,
                    'win_num',
                    'linear-gradient(180deg, #34D399 0%, #059669 100%)',
                    'text-emerald-400',
                    false
                ));
                chartDatasets.winrate.forEach((h) => uniqueNames.add(h.name));
            }

            if (visibleCountEl) {
                visibleCountEl.textContent = String(uniqueNames.size);
            }
        };

        modeButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                activeMode = btn.dataset.chartMode;
                modeButtons.forEach((b) => {
                    const active = b.dataset.chartMode === activeMode;
                    b.className = 'meta-mode-tab px-2.5 py-1 rounded-lg text-[11px] font-bold transition-colors cursor-pointer ' +
                        (active ? 'bg-[#9F1239] text-white' : 'text-slate-400 hover:text-white');
                });
                renderMetaCharts();
            });
        });

        orientButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                activeOrient = btn.dataset.chartOrient;
                orientButtons.forEach((b) => {
                    const active = b.dataset.chartOrient === activeOrient;
                    b.className = 'meta-orient-btn px-2.5 py-1 rounded-lg text-[11px] font-bold transition-colors cursor-pointer ' +
                        (active ? 'bg-white/15 text-white' : 'text-slate-400 hover:text-white');
                });
                renderMetaCharts();
            });
        });

        renderMetaCharts();

        if (prefersReducedMotion) return;

        // 4. Smooth Lenis + GSAP Word & Metric Entrance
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
                lenis.on('scroll', ScrollTrigger.update);
                gsap.ticker.add((time) => lenis.raf(time * 1000));
                gsap.ticker.lagSmoothing(0);
            }
        }

        if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
            gsap.registerPlugin(ScrollTrigger);
            document.querySelectorAll('[data-gsap-words]').forEach((heading) => {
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
                gsap.set(words, { yPercent: 110, opacity: 0 });
                const isHero = heading.dataset.gsapWords === 'hero';
                gsap.to(words, {
                    yPercent: 0,
                    opacity: 1,
                    duration: 0.65,
                    stagger: 0.045,
                    delay: isHero ? 0.05 : 0,
                    ease: 'power3.out',
                    clearProps: 'transform,willChange',
                    ...(isHero ? {} : { scrollTrigger: { trigger: heading, start: 'top 88%', once: true } }),
                });
            });
        }

        // Count-up KPI integers & durations cleanly
        document.querySelectorAll('[data-count-int]').forEach((el) => {
            const target = parseInt(el.dataset.countInt, 10) || 0;
            const start = performance.now();
            const dur = 950;
            const step = (now) => {
                const t = Math.min(1, (now - start) / dur);
                const ease = 1 - Math.pow(1 - t, 3);
                el.textContent = String(Math.round(target * ease));
                if (t < 1) requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
        });
    });
</script>
@endpush
