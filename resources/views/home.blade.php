<!DOCTYPE html>
<html lang="id" class="theme-dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MetaScout: Land of Dawn - Overview Turnamen &amp; Rekomendasi Draft MLBB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/lenis@1.3.30/dist/lenis.css">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #FAF8F8;
            color: #18181B;
            -webkit-font-smoothing: antialiased;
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
        [data-motion-card] {
            will-change: transform, opacity;
        }
        .text-maroon { color: #6B0F1A; }
        .bg-maroon { background-color: #700B1A; }
        .bg-maroon-hover:hover { background-color: #550713; }
        .border-maroon { border-color: #700B1A; }
        .bg-maroon-subtle { background-color: #FCECEE; }
        .border-subtle { border-color: #F3E8E8; }
        .card-home {
            background-color: #FFFFFF;
            border: 1px solid #F3E8E8;
            border-radius: 1.25rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02), 0 4px 12px rgba(112, 11, 26, 0.02);
        }
        /* Custom scrollbar untuk varian map */
        .map-scroll-container::-webkit-scrollbar {
            width: 4px;
        }
        .map-scroll-container::-webkit-scrollbar-track {
            background: transparent;
        }
        .map-scroll-container::-webkit-scrollbar-thumb {
            background: #E5E7EB;
            border-radius: 4px;
        }
        .map-scroll-container::-webkit-scrollbar-thumb:hover {
            background: #700B1A;
        }
    </style>
    <x-theme-styles />
</head>
<body class="min-h-screen py-4 sm:py-6 px-3 sm:px-6">

    <div class="max-w-[1360px] mx-auto flex flex-col md:flex-row items-stretch md:items-start gap-3 md:gap-5">

        <!-- 1. LEFT COLLAPSIBLE SIDEBAR NAVIGATION -->
        <x-sidebar />

        <main class="flex-1 min-w-0 w-full space-y-5">

        <!-- FLASH NOTIFICATIONS -->
        @if(session('success_request'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl flex items-center justify-between text-xs font-bold shadow-sm">
                <div class="flex items-center gap-2">
                    <span class="text-emerald-600 text-base">✓</span>
                    <span>{{ session('success_request') }}</span>
                </div>
            </div>
        @endif
        @if(session('info'))
            <div class="bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 rounded-2xl flex items-center justify-between text-xs font-bold shadow-sm">
                <div class="flex items-center gap-2">
                    <span class="text-blue-600 text-base">ℹ</span>
                    <span>{{ session('info') }}</span>
                </div>
            </div>
        @endif

        <!-- 2. HERO TITLE BANNER -->
        <section class="card-home p-5 sm:p-6 relative overflow-hidden">
            <div class="flex justify-between items-start flex-wrap gap-4 mb-4">
                <!-- Big Heading -->
                <div>
                    <h1 data-gsap-words="hero" class="text-2xl sm:text-4xl md:text-[42px] font-black text-maroon tracking-tight uppercase leading-none">
                        DASHBOARD
                    </h1>
                </div>

                <!-- Last Updated Badge (Dinamis Berdasarkan Data Dataset Liquipedia) -->
                <div data-gsap-fade class="bg-[#FAF8F8] border border-subtle rounded-xl px-3.5 py-2 text-right">
                    <div class="flex items-center justify-end gap-1.5 text-[10px] font-bold text-gray-500 uppercase tracking-wider">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>TERAKHIR DIPERBARUI</span>
                    </div>
                    <div class="text-xs font-black text-[#18181B] mt-0.5">
                        UTC+7: {{ $lastUpdatedDate }}
                    </div>
                    <div class="text-[10px] font-semibold text-gray-400">
                        {{ $lastUpdatedTime }}
                    </div>
                </div>
            </div>

            <!-- Three KPI Metric Cards (Compact, Equal Width, Count-Up Animation) -->
            <div data-motion-group="hero-metrics" class="grid grid-cols-1 md:grid-cols-3 gap-3.5">

                <!-- Total Game -->
                <div data-motion-card="kpi" class="min-w-0 bg-[#FAF8F8] border border-subtle hover:border-[#F8B4BD] transition-colors rounded-xl p-3.5 flex flex-col justify-between">
                    <div>
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block mb-1.5">TOTAL GAME</span>
                        <div class="flex items-baseline">
                            <span data-count-int="{{ $totalGames }}" class="text-2xl sm:text-[26px] font-black text-[#18181B] tracking-tight tabular-nums leading-none">{{ $totalGames }}</span>
                        </div>
                    </div>
                    <!-- Bottom Solid Bar -->
                    <div class="mt-3">
                        <div class="w-full h-1 bg-maroon rounded-full"></div>
                    </div>
                </div>

                <!-- Rata-Rata Durasi Match (Dinamis dari Isi Database Game) -->
                <div data-motion-card="kpi" class="min-w-0 bg-[#FAF8F8] border border-subtle hover:border-[#F8B4BD] transition-colors rounded-xl p-3.5 flex flex-col justify-between">
                    <div>
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block mb-1.5">RATA-RATA DURASI MATCH</span>
                        <div class="flex items-baseline">
                            <span data-count-time="{{ $avgFormatted }}" class="text-2xl sm:text-[26px] font-black text-[#18181B] tracking-tight tabular-nums leading-none">{{ $avgFormatted }}</span>
                            <span class="text-[11px] font-bold text-gray-500 ml-1.5 tracking-wider uppercase">MENIT</span>
                        </div>
                    </div>
                    <div class="mt-3">
                        <!-- Gradient Progress Bar -->
                        <div class="w-full h-1 bg-gradient-to-r from-maroon via-rose-300 to-gray-200 rounded-full"></div>
                        <div class="flex justify-between items-center text-[10px] font-bold text-gray-400 mt-1 tabular-nums">
                            <span>Fastest: <span data-count-time="{{ $fastestFormatted }}">{{ $fastestFormatted }}</span></span>
                            <span>Longest: <span data-count-time="{{ $longestFormatted }}">{{ $longestFormatted }}</span></span>
                        </div>
                    </div>
                </div>

                <!-- Map Faction Bias (Dinamis dari Kemenangan Sisi Blue vs Red) -->
                <div data-motion-card="kpi" class="min-w-0 bg-[#FAF8F8] border border-subtle hover:border-[#F8B4BD] transition-colors rounded-xl p-3.5 flex flex-col justify-between">
                    <div>
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block mb-1.5">MAP FACTION BIAS</span>
                        <div class="flex justify-between items-baseline gap-2">
                            <div>
                                <span data-count-pct="{{ number_format($bluePct, 1, '.', '') }}" class="text-xl sm:text-2xl font-black text-[#18181B] tracking-tight tabular-nums leading-none">{{ number_format($bluePct, 1) }}%</span>
                                <span class="text-[9px] font-bold text-gray-400 block tracking-wider uppercase mt-0.5 tabular-nums">BLUE SIDE (<span data-count-int="{{ $blueCount }}">{{ $blueCount }}</span> W)</span>
                            </div>
                            <div class="text-right">
                                <span data-count-pct="{{ number_format($redPct, 1, '.', '') }}" class="text-xl sm:text-2xl font-black text-[#18181B] tracking-tight tabular-nums leading-none">{{ number_format($redPct, 1) }}%</span>
                                <span class="text-[9px] font-bold text-gray-400 block tracking-wider uppercase mt-0.5 tabular-nums">RED SIDE (<span data-count-int="{{ $redCount }}">{{ $redCount }}</span> W)</span>
                            </div>
                        </div>
                    </div>
                    <!-- Dual Segment Bar -->
                    <div class="flex w-full h-1.5 rounded-full overflow-hidden mt-3 gap-1">
                        <div class="bg-maroon rounded-full h-full" style="width: {{ $bluePct }}%;"></div>
                        <div class="bg-rose-400 rounded-full h-full" style="width: {{ $redPct }}%;"></div>
                    </div>
                </div>

            </div>
        </section>

        <!-- 3. CORE FEATURES (BENTO CARD LAYOUT) -->
        <section data-motion-group="core-features" class="card-home p-4 sm:p-5">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-stretch">

                <!-- Left Big Maroon Featured Card (7 cols) -->
                <div data-motion-card="bento-hero" class="lg:col-span-7 bg-[#700B1A] text-white rounded-2xl p-6 sm:p-7 flex flex-col justify-between relative overflow-hidden group">
                    <div class="absolute -bottom-20 -right-16 w-60 h-60 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
                    <div class="relative z-10 space-y-4">
                        <div class="flex items-center justify-end gap-2">
                            <div data-motion-icon class="w-10 h-10 rounded-xl bg-white/15 flex items-center justify-center text-white">
                                <!-- Sliders / Draft Strategy Icon -->
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                                </svg>
                            </div>
                        </div>

                        <div class="pt-2 sm:pt-4 space-y-2">
                            <div class="text-3xl sm:text-4xl font-black tracking-tight leading-none">
                                5v5 Draft Pick
                            </div>
                            <h3 class="text-sm sm:text-base font-extrabold text-rose-100 uppercase tracking-wide">
                                REKOMENDASI DRAFT PICK
                            </h3>
                            <p class="text-xs text-rose-100/85 leading-relaxed max-w-xl">
                                Simulasi pemilihan hero draft 5v5 berbasis Draft DNA tim, sinergi sekutu, counter lawan, dan meta MPL ID.
                            </p>
                        </div>
                    </div>

                    <div class="relative z-10 pt-5 mt-5 border-t border-white/15 flex items-center justify-between">
                        <a href="{{ route('draft.recommendation') }}" data-motion-cta class="bg-white hover:bg-rose-50 text-[#700B1A] text-xs font-black py-2.5 px-5 rounded-xl inline-flex items-center gap-2 transition-colors shadow-sm uppercase tracking-wider">
                            <span>BUKA REKOMENDASI DRAFT</span>
                            <span data-motion-arrow>&rarr;</span>
                        </a>
                    </div>
                </div>

                <!-- Right Column: 2 Stacked Soft Cards (5 cols) -->
                <div class="lg:col-span-5 flex flex-col gap-4 justify-between">

                    <!-- Card 2: Statistik Hero & Tier List -->
                    <a href="{{ route('hero.statistics') }}" data-motion-card="feature" class="flex-1 bg-[#FAF8F8] hover:bg-[#FCECEE]/45 border border-subtle hover:border-[#F8B4BD] rounded-2xl p-5 flex flex-col justify-between transition-colors group">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <span class="text-[10px] font-black uppercase tracking-wider text-emerald-700 block mb-1">STATISTIK</span>
                                <h3 class="text-sm font-black text-[#18181B] group-hover:text-[#700B1A] uppercase tracking-wide transition-colors">
                                    STATISTIK HERO & TIER LIST PRO META
                                </h3>
                            </div>
                            <div data-motion-icon class="w-9 h-9 rounded-xl bg-white border border-subtle flex items-center justify-center text-maroon flex-shrink-0">
                                <!-- Bar Chart Icon -->
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="pt-3 mt-4 border-t border-subtle flex items-center justify-between text-xs font-extrabold text-maroon uppercase tracking-wider">
                            <span>BUKA STATISTIK HERO</span>
                            <span data-motion-arrow>&rarr;</span>
                        </div>
                    </a>

                    <!-- Card 3: Data Pertandingan MPL ID -->
                    <a href="{{ route('matches') }}" data-motion-card="feature" class="flex-1 bg-[#FAF8F8] hover:bg-[#FCECEE]/45 border border-subtle hover:border-[#F8B4BD] rounded-2xl p-5 flex flex-col justify-between transition-colors group">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <span class="text-[10px] font-black uppercase tracking-wider text-gray-400 block mb-1">ARSIP MATCH</span>
                                <h3 class="text-sm font-black text-[#18181B] group-hover:text-[#700B1A] uppercase tracking-wide transition-colors">
                                    DATA PERTANDINGAN MPL ID
                                </h3>
                            </div>
                            <div data-motion-icon class="w-9 h-9 rounded-xl bg-white border border-subtle flex items-center justify-center text-maroon flex-shrink-0">
                                <!-- Trophy / Tournament Icon -->
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.504-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.003 0H9.497m5.003 0a3 3 0 002.993-2.658L18 7.5H6l.507 5.217A3 3 0 009.497 15.375m7.5-7.875v-1.5a2.25 2.25 0 00-2.25-2.25h-5.25a2.25 2.25 0 00-2.25 2.25v1.5m9.75 0H4.5"/>
                                </svg>
                            </div>
                        </div>
                        <div class="pt-3 mt-4 border-t border-subtle flex items-center justify-between text-xs font-extrabold text-maroon uppercase tracking-wider">
                            <span>BUKA DATA TURNAMEN</span>
                            <span data-motion-arrow>&rarr;</span>
                        </div>
                    </a>

                </div>
            </div>
        </section>

        <!-- 5. BOTTOM CARDS (TOP PICK/BAN & VARIAN MAP AKTIF) -->
        <section data-motion-group="bottom-panels" class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">

            <!-- Left: Top Pick / Ban Turnamen (lg:col-span-8) -->
            <div data-motion-card="panel" class="lg:col-span-8 card-home p-6 flex flex-col justify-between h-full">
                <div>
                    <!-- Title -->
                    <div class="flex items-center gap-2 mb-4">
                        <span class="w-2.5 h-2.5 rounded-full bg-maroon"></span>
                        <h2 data-gsap-words="scroll" class="text-xs font-black text-[#18181B] uppercase tracking-wider">
                            TOP PICK / BAN TURNAMEN
                        </h2>
                    </div>

                    <!-- Mini Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-xs text-left border-collapse whitespace-nowrap">
                            <thead>
                                <tr class="border-b border-gray-100 text-[10px] font-bold text-gray-400 uppercase tracking-wider">
                                    <th class="pb-2.5 font-bold">HERO</th>
                                    <th class="pb-2.5 font-bold">PRIMARY ROLE</th>
                                    <th class="pb-2.5 font-bold text-center">BAN RATE</th>
                                    <th class="pb-2.5 font-bold text-center">PICK RATE</th>
                                    <th class="pb-2.5 font-bold text-center">WIN RATE</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @foreach($topHeroes as $hero)
                                    <tr class="hover:bg-gray-50/50 transition">
                                        <td class="py-3">
                                            <div class="flex items-center gap-3">
                                                <img src="{{ $hero['portrait'] }}" 
                                                     alt="{{ $hero['name'] }}" 
                                                     class="w-7 h-7 rounded-full object-cover border border-rose-100 flex-shrink-0"
                                                     onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($hero['name']) }}&background=700B1A&color=fff';">
                                                <strong class="font-extrabold text-[#18181B] text-xs">{{ $hero['name'] }}</strong>
                                            </div>
                                        </td>
                                        <td class="py-3 text-gray-400 font-bold text-[10px] uppercase">
                                            {{ $hero['role'] }}
                                        </td>
                                        <td class="py-3 text-center {{ $hero['highlight'] === 'ban' ? 'font-black text-red-600' : 'text-gray-500 font-semibold' }}">
                                            {{ $hero['ban_rate'] }}
                                        </td>
                                        <td class="py-3 text-center {{ $hero['highlight'] === 'pick' ? 'font-black text-[#18181B]' : 'text-gray-500 font-semibold' }}">
                                            {{ $hero['pick_rate'] }}
                                        </td>
                                        <td class="py-3 text-center {{ $hero['highlight'] === 'win' ? 'font-black text-emerald-600' : 'text-gray-500 font-semibold' }}">
                                            {{ $hero['win_rate'] }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Footer Link -->
                <div class="border-t border-gray-100 pt-3.5 mt-4 flex justify-between items-center text-[10px] font-bold uppercase tracking-wider text-gray-400 flex-wrap gap-2">
                    <span>MENAMPILKAN {{ count($topHeroes) }} DARI HERO TERKONTES TURNAMEN</span>
                    <a href="{{ route('hero.statistics') }}" class="text-maroon hover:underline font-extrabold">
                        LIHAT STATISTIK SELURUH HERO &gt;
                    </a>
                </div>
            </div>

            <!-- Right: Varian Map Aktif (lg:col-span-4 - Sejajar & seimbang penuh dengan kartu kiri) -->
            <div data-motion-card="panel" class="lg:col-span-4 card-home p-6 flex flex-col justify-between h-full">
                <div class="flex-1 flex flex-col min-h-0">
                    <!-- Title -->
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-maroon"></span>
                            <h2 data-gsap-words="scroll" class="text-xs font-black text-[#18181B] uppercase tracking-wider">
                                VARIAN MAP AKTIF
                            </h2>
                        </div>
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">
                            {{ count($mapVariants) }} Varian
                        </span>
                    </div>

                    <!-- Balanced Map Variant List (Fills full vertical space neatly) -->
                    <div class="flex-1 flex flex-col justify-between gap-3">
                        @foreach($mapVariants as $map)
                            <div class="flex-1 flex flex-col justify-center bg-[#FAF8F8] border border-subtle rounded-xl p-3.5 hover:border-maroon/30 transition">
                                <div class="flex items-start gap-3.5">
                                    <img src="{{ $map['image'] }}" 
                                         alt="{{ $map['name'] }}" 
                                         class="w-12 h-12 rounded-xl object-cover border border-subtle flex-shrink-0 shadow-sm mt-0.5"
                                         onerror="this.onerror=null; this.src='/images/maps/healing_turtle.webp';">
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center justify-between gap-2">
                                            <h4 class="text-xs font-black text-[#18181B] tracking-wide truncate">{{ $map['name'] }}</h4>
                                            <span class="text-[9px] font-extrabold uppercase px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-700 tracking-wider flex-shrink-0">AKTIF</span>
                                        </div>
                                        <p class="text-[10.5px] text-gray-500 font-medium leading-snug mt-0.5">{{ $map['desc'] }}</p>
                                        <div class="flex items-center gap-2 flex-wrap mt-1.5 text-[9.5px] font-bold">
                                            <span class="text-[#700B1A] font-extrabold tabular-nums">{{ $map['games_count'] ?? 0 }} Game S18</span>
                                            @if(!empty($map['top_hero']))
                                                <span class="text-gray-300">&bull;</span>
                                                <span class="text-gray-600">Top Meta: <strong class="text-[#18181B]">{{ $map['top_hero'] }}</strong> ({{ $map['top_hero_pres_pct'] }}%)</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Matching Footer Link -->
                <div class="border-t border-gray-100 pt-3.5 mt-4 flex justify-between items-center text-[10px] font-bold uppercase tracking-wider text-gray-400 flex-wrap gap-2">
                    <span>{{ count($mapVariants) }} MAP AKTIF PATCH TERKINI</span>
                    <a href="{{ route('matches', ['stage' => 'maps']) }}" class="text-maroon hover:underline font-extrabold">
                        ANALITIK MAP &amp; META &gt;
                    </a>
                </div>
            </div>

        </section>

        <!-- 6. ADMIN CALL-TO-ACTION CARD (BY REQUEST ACCESS / PORTAL ADMIN) -->
        <section data-motion-group="admin-callout">
            <div data-motion-card="callout" class="card-home p-5 flex items-center justify-between flex-wrap gap-4 border-l-4 border-l-maroon">
                <div class="flex items-center gap-3.5">
                    <div data-motion-icon class="w-10 h-10 rounded-xl bg-maroon-subtle text-maroon flex items-center justify-center flex-shrink-0">
                        <!-- Shield / Verified Check Icon -->
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-black text-[#18181B] tracking-wide">
                            Ingin bergabung menjadi admin?
                        </h3>
                    </div>
                </div>

                <div class="flex items-center gap-2.5 flex-wrap">
                    <!-- Request Access Trigger Button -->
                    <button type="button" onclick="openRequestAccessModal()" data-motion-cta
                            class="bg-maroon bg-maroon-hover text-white text-xs font-bold py-2.5 px-5 rounded-xl flex items-center gap-2 transition-colors shadow-sm uppercase tracking-wider cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                        </svg>
                        <span>REQUEST AKSES ADMIN</span>
                    </button>

                    <!-- Direct Login Link for Existing Admins -->
                    <a href="{{ route('login') }}" data-motion-cta class="bg-[#FAF8F8] hover:bg-[#FCECEE] text-gray-700 hover:text-maroon border border-subtle text-xs font-bold py-2.5 px-4 rounded-xl flex items-center gap-1.5 transition-colors uppercase tracking-wider">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <span>LOGIN LANGSUNG</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- 7. FOOTER DENGAN KREDIT ATRIBUSI RESMI LIQUIPEDIA -->
        <footer class="border-t border-subtle pt-6 pb-2 flex flex-col sm:flex-row items-center justify-between gap-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">
            <div class="flex items-center gap-2 flex-wrap">
                <span class="w-2 h-2 rounded-full bg-maroon"></span>
                <span>METASCOUT : LAND OF DAWN</span>
                <span>•</span>
                <span>ALL TIMESTAMPS IN UTC+7</span>
            </div>
            <div class="flex items-center">
                <a href="https://liquipedia.net/mobilelegends" target="_blank" rel="noopener noreferrer" 
                   class="inline-flex items-center gap-1.5 text-[#0A285F] hover:text-[#0072CE] transition font-extrabold">
                    <img src="/images/liquipedia_logo.png" alt="Liquipedia Logo" class="w-3.5 h-3.5 object-contain">
                    <span>DATA BERSUMBER DARI LIQUIPEDIA MLBB</span>
                </a>
            </div>
        </footer>

        </main>
    </div>

    <!-- MODAL FORM PENGAJUAN AKSES ADMIN -->
    <div id="requestAccessModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs transition-opacity">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-7 shadow-2xl border border-subtle relative max-h-[92vh] overflow-y-auto">
            
            <!-- Modal Header -->
            <div class="flex items-start justify-between pb-4 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-maroon-subtle flex items-center justify-center text-maroon flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-black text-[#18181B] tracking-tight uppercase">
                            Request Akses Admin
                        </h3>
                        <p class="text-xs text-gray-500 mt-0.5">
                            Lengkapi data verifikasi untuk mendapatkan akun pengelola MetaScout.
                        </p>
                    </div>
                </div>
                <button type="button" onclick="closeRequestAccessModal()" class="text-gray-400 hover:text-gray-700 p-1.5 rounded-full hover:bg-gray-100 transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Form -->
            <form action="{{ route('admin.request.access') }}" method="POST" class="space-y-4 mt-5">
                @csrf

                <!-- Nama Lengkap -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" required placeholder="Masukkan nama lengkap Anda"
                           class="w-full px-4 py-2.5 bg-[#FAF8F8] border border-subtle rounded-xl text-xs font-semibold focus:outline-none focus:border-maroon focus:bg-white transition">
                </div>

                <!-- Email Resmi -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                        Alamat Email Resmi <span class="text-red-500">*</span>
                    </label>
                    <input type="email" name="email" required placeholder="nama@email.com"
                           class="w-full px-4 py-2.5 bg-[#FAF8F8] border border-subtle rounded-xl text-xs font-semibold focus:outline-none focus:border-maroon focus:bg-white transition">
                </div>

                <!-- Peran / Afiliasi -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                        Peran / Instansi Afiliasi <span class="text-red-500">*</span>
                    </label>
                    <select name="role" required class="w-full px-4 py-2.5 bg-[#FAF8F8] border border-subtle rounded-xl text-xs font-semibold focus:outline-none focus:border-maroon focus:bg-white transition">
                        <option value="Data Entry Turnamen">Data Entry Turnamen</option>
                        <option value="Coach / Manajemen Tim Esports">Coach / Manajemen Tim Esports</option>
                        <option value="Kontributor Independen MLBB">Kontributor Independen MLBB</option>
                        <option value="Peneliti / Akademik">Peneliti / Akademik</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                <!-- Alasan & Kebutuhan Akses -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                        Alasan & Kebutuhan Akses <span class="text-red-500">*</span>
                    </label>
                    <textarea name="reason" rows="3" required placeholder="Jelaskan tujuan penggunaan akses panel admin MetaScout..."
                              class="w-full px-4 py-2.5 bg-[#FAF8F8] border border-subtle rounded-xl text-xs font-semibold focus:outline-none focus:border-maroon focus:bg-white transition resize-none"></textarea>
                </div>

                <!-- Notice -->
                <div class="bg-[#FAF8F8] border border-subtle rounded-xl p-3 text-[11px] text-gray-500 leading-relaxed flex items-start gap-2">
                    <span class="text-maroon font-bold text-sm">ℹ</span>
                    <span>Permohonan Anda akan diverifikasi oleh superadmin MetaScout. Kredensial login dan panduan akses akan dikirimkan langsung ke email Anda.</span>
                </div>

                <!-- Action Buttons -->
                <div class="pt-2 flex items-center justify-between gap-3">
                    <a href="{{ route('login') }}" class="text-xs font-bold text-gray-500 hover:text-maroon underline transition">
                        Sudah punya akun? Login langsung
                    </a>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="closeRequestAccessModal()" 
                                class="px-4 py-2.5 text-xs font-bold text-gray-600 hover:bg-gray-100 rounded-xl transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" 
                                class="bg-maroon bg-maroon-hover text-white text-xs font-bold py-2.5 px-5 rounded-xl transition shadow-sm uppercase tracking-wider cursor-pointer">
                            Kirim Pengajuan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- JavaScript Modal Control -->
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

        // Close on backdrop click
        document.getElementById('requestAccessModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closeRequestAccessModal();
            }
        });

        // Close on ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeRequestAccessModal();
            }
        });
    </script>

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

        // 2. GSAP + SCROLLTRIGGER: JUDUL MUNCUL PER-KATA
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
                    Array.from(node.childNodes).forEach((child) => processNode(child, node));
                }
            }

            Array.from(root.childNodes).forEach((child) => processNode(child, root));
            return words;
        }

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
                gsap.to(wordNodes, { ...animConfig, delay: 0.06 });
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

        document.querySelectorAll('[data-gsap-fade]').forEach((el) => {
            gsap.from(el, {
                y: 14,
                opacity: 0,
                duration: 0.6,
                ease: 'power2.out',
                clearProps: 'transform',
                scrollTrigger: {
                    trigger: el,
                    start: 'top 88%',
                    once: true,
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
        // 1. Siapkan state awal card sebelum masuk viewport
        document.querySelectorAll('[data-motion-card]').forEach((card) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(26px) scale(0.97)';
        });

        // Helper count-up angka KPI saat muncul
        function runKpiCountUps(container) {
            container.querySelectorAll('[data-count-int]').forEach((el, idx) => {
                const target = parseInt(el.dataset.countInt, 10) || 0;
                el.textContent = '0';
                animate(0, target, {
                    duration: 1.25,
                    delay: idx * 0.06,
                    ease: [0.16, 1, 0.3, 1],
                    onUpdate: (latest) => {
                        el.textContent = Math.round(latest).toString();
                    },
                });
            });

            container.querySelectorAll('[data-count-pct]').forEach((el, idx) => {
                const target = parseFloat(el.dataset.countPct) || 0;
                el.textContent = '0.0%';
                animate(0, target, {
                    duration: 1.35,
                    delay: 0.1 + idx * 0.08,
                    ease: [0.16, 1, 0.3, 1],
                    onUpdate: (latest) => {
                        el.textContent = latest.toFixed(1) + '%';
                    },
                });
            });

            container.querySelectorAll('[data-count-time]').forEach((el, idx) => {
                const parts = (el.dataset.countTime || '00:00').split(':');
                const totalSeconds = (parseInt(parts[0], 10) || 0) * 60 + (parseInt(parts[1], 10) || 0);
                el.textContent = '00:00';
                animate(0, totalSeconds, {
                    duration: 1.35,
                    delay: 0.08 + idx * 0.06,
                    ease: [0.16, 1, 0.3, 1],
                    onUpdate: (latest) => {
                        const sec = Math.round(latest);
                        const mm = String(Math.floor(sec / 60)).padStart(2, '0');
                        const ss = String(sec % 60).padStart(2, '0');
                        el.textContent = `${mm}:${ss}`;
                    },
                });
            });
        }

        // 2. Animasi masuk stagger per grup card saat discroll
        const enteredGroups = new WeakSet();
        document.querySelectorAll('[data-motion-group]').forEach((group) => {
            const cards = Array.from(group.querySelectorAll('[data-motion-card]'));
            if (!cards.length) return;

            const isHeroMetrics = group.dataset.motionGroup === 'hero-metrics';
            inView(group, () => {
                if (enteredGroups.has(group)) return;
                enteredGroups.add(group);

                animate(
                    cards,
                    {
                        opacity: [0, 1],
                        y: [26, 0],
                        scale: [0.97, 1],
                    },
                    {
                        duration: 0.58,
                        delay: stagger(0.08),
                        ease: [0.22, 1, 0.36, 1],
                    }
                );

                if (isHeroMetrics) {
                    runKpiCountUps(group);
                }
            }, { amount: isHeroMetrics ? 0.05 : 0.12 });
        });

        // 3. Hover spring untuk Bento Hero Maroon Card & Feature Cards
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
            if (icon) animate(icon, { scale: 1.1, rotate: -4 }, { type: 'spring', stiffness: 420, damping: 20 });
            if (arrow) animate(arrow, { x: 4 }, { type: 'spring', stiffness: 420, damping: 22 });

            return () => {
                animate(
                    card,
                    { y: 0, scale: 1, boxShadow: 'none' },
                    { type: 'spring', stiffness: 340, damping: 26 }
                );
                if (icon) animate(icon, { scale: 1, rotate: 0 }, { type: 'spring', stiffness: 380, damping: 24 });
                if (arrow) animate(arrow, { x: 0 }, { type: 'spring', stiffness: 380, damping: 24 });
            };
        });

        hover('[data-motion-card="kpi"]', (card) => {
            animate(
                card,
                { y: -4, scale: 1.015, boxShadow: '0 12px 24px -10px rgba(112, 11, 26, 0.12)' },
                { type: 'spring', stiffness: 380, damping: 25 }
            );

            return () => {
                animate(
                    card,
                    { y: 0, scale: 1, boxShadow: 'none' },
                    { type: 'spring', stiffness: 360, damping: 26 }
                );
            };
        });

        hover('[data-motion-card="panel"], [data-motion-card="callout"]', (card) => {
            const icon = card.querySelector('[data-motion-icon]');
            animate(
                card,
                { y: -3, scale: 1.005, boxShadow: '0 14px 28px -12px rgba(112, 11, 26, 0.1)' },
                { type: 'spring', stiffness: 320, damping: 26 }
            );
            if (icon) animate(icon, { scale: 1.08 }, { type: 'spring', stiffness: 420, damping: 20 });

            return () => {
                animate(
                    card,
                    { y: 0, scale: 1, boxShadow: '0 1px 3px rgba(0, 0, 0, 0.02), 0 4px 12px rgba(112, 11, 26, 0.02)' },
                    { type: 'spring', stiffness: 320, damping: 26 }
                );
                if (icon) animate(icon, { scale: 1 }, { type: 'spring', stiffness: 380, damping: 24 });
            };
        });

        // 4. Button hover & press
        hover('[data-motion-cta]', (btn) => {
            animate(btn, { scale: 1.025, y: -1 }, { type: 'spring', stiffness: 450, damping: 24 });
            return () => animate(btn, { scale: 1, y: 0 }, { type: 'spring', stiffness: 450, damping: 24 });
        });
        press('[data-motion-cta]', (btn) => {
            animate(btn, { scale: 0.975 }, { duration: 0.1 });
            return () => animate(btn, { scale: 1 }, { type: 'spring', stiffness: 500, damping: 25 });
        });
    }
    </script>

    <x-page-loader />
</body>
</html>
