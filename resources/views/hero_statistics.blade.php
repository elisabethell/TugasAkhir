@extends('layouts.app')

@section('title', 'Statistik Hero & Tier List Pro Meta - MetaScout: Land of Dawn')

@push('styles')
<style>
    #heroStatsTabIndicator {
        position: absolute;
        top: 0;
        bottom: -1px;
        left: 0;
        z-index: 0;
        background-color: #111728;
        border-radius: 16px 16px 0 0;
        pointer-events: none;
        transition:
            transform 340ms cubic-bezier(0.32, 0.72, 0, 1),
            width 340ms cubic-bezier(0.32, 0.72, 0, 1);
        will-change: transform, width;
    }
    #heroStatsTabIndicator::before {
        content: "";
        position: absolute;
        bottom: 1px;
        left: -16px;
        width: 16px;
        height: 16px;
        pointer-events: none;
        background: radial-gradient(circle at 0 0, transparent 16px, #111728 16.5px);
    }
    #heroStatsTabIndicator::after {
        content: "";
        position: absolute;
        bottom: 1px;
        right: -16px;
        width: 16px;
        height: 16px;
        pointer-events: none;
        background: radial-gradient(circle at 100% 0, transparent 16px, #111728 16.5px);
    }
    #heroStatsStageIndicator,
    #mapStatsSelectorIndicator {
        position: absolute;
        top: 4px;
        bottom: 4px;
        left: 0;
        z-index: 0;
        border-radius: 9999px;
        background: linear-gradient(90deg, #E11D48 0%, #9F1239 100%);
        border: 1px solid rgba(255, 255, 255, 0.15);
        box-shadow: 0 4px 14px rgba(225, 29, 72, 0.32);
        pointer-events: none;
        transition:
            transform 320ms cubic-bezier(0.32, 0.72, 0, 1),
            width 320ms cubic-bezier(0.32, 0.72, 0, 1);
        will-change: transform, width;
    }
</style>
@endpush

@section('content')
<div class="space-y-6">

    <!-- 1. BREADCRUMBS -->
    <div class="flex items-center justify-between flex-wrap gap-3 pt-2">
        <div class="flex items-center gap-2 text-xs font-bold text-gray-500 uppercase tracking-wider">
            <a href="{{ route('home') }}" class="hover:text-[#700B1A] transition">HOME</a>
            <span>/</span>
            <span class="text-[#700B1A] font-extrabold">STATISTIK HERO</span>
        </div>
    </div>

    <!-- 1.5. FLUID CONNECTED FOLDER TABS + SOLID MAIN PANEL (#111728) -->
    <div id="heroStatsFolderShell">
        <div id="heroStatsModeGroup"
             role="tablist"
             aria-label="Mode Statistik Hero"
             class="relative z-20 flex items-end gap-1 pl-8 sm:pl-9 select-none">
            <span id="heroStatsTabIndicator" aria-hidden="true">
                <span class="absolute top-0 inset-x-4 h-[2.5px] rounded-b-full bg-gradient-to-r from-[#E11D48] via-[#FB7185] to-[#E11D48]"></span>
            </span>

            <button type="button"
                    id="heroStatsTabOverall"
                    role="tab"
                    aria-selected="{{ ($activeTab ?? 'overall') === 'overall' ? 'true' : 'false' }}"
                    onclick="switchHeroStatsTab('overall')"
                    class="relative z-10 px-3.5 sm:px-5 py-2.5 text-xs uppercase tracking-wider bg-transparent transition-colors duration-200 cursor-pointer whitespace-nowrap {{ ($activeTab ?? 'overall') === 'overall' ? 'text-white font-semibold' : 'text-slate-400 hover:text-slate-200 font-medium' }}">
                KESELURUHAN
            </button>
            <button type="button"
                    id="heroStatsTabMaps"
                    role="tab"
                    aria-selected="{{ ($activeTab ?? 'overall') === 'maps' ? 'true' : 'false' }}"
                    onclick="switchHeroStatsTab('maps')"
                    class="relative z-10 px-3.5 sm:px-5 py-2.5 text-xs uppercase tracking-wider bg-transparent transition-colors duration-200 cursor-pointer whitespace-nowrap {{ ($activeTab ?? 'overall') === 'maps' ? 'text-white font-semibold' : 'text-slate-400 hover:text-slate-200 font-medium' }}">
                <span>STATISTIK HERO PER MAP</span>
            </button>
        </div>

        <div id="heroStatsFolderPanel" class="relative z-10 bg-[#111728] rounded-[16px] sm:rounded-[20px] p-5 sm:p-6">

    <!-- =================================================================== -->
    <!-- TAB 1: KESELURUHAN (STAGE TABS, FILTER, TABEL LIQUIPEDIA)           -->
    <!-- =================================================================== -->
    <div id="overallStatsSection" class="space-y-6 {{ ($activeTab ?? 'overall') === 'maps' ? 'hidden' : '' }}">

    <!-- STAGE TABS (FLUID SLIDING SEGMENTED CONTROL: OVERALL / REGULAR / PLAYOFFS) -->
    <div class="border-b border-white/[0.08] pb-3 overflow-x-auto no-scrollbar">
        <div id="heroStatsStageGroup"
             data-count-scope
             data-active-stage="{{ $activeStage ?? 'overall' }}"
             class="relative inline-flex items-center p-1 rounded-full bg-[#0B0E17]/80 border border-white/10 select-none">
            <span id="heroStatsStageIndicator" aria-hidden="true"></span>
            <a href="{{ route('hero.statistics', ['stage' => 'overall']) }}"
               data-stage-pill="overall"
               class="relative z-10 px-3 sm:px-4 py-1.5 rounded-full text-xs font-black transition-colors duration-200 flex items-center gap-1.5 whitespace-nowrap {{ ($activeStage ?? 'overall') === 'overall' ? 'text-white' : 'text-slate-400 hover:text-slate-200' }}">
                <span>Overall</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] tabular-nums transition-colors duration-200 {{ ($activeStage ?? 'overall') === 'overall' ? 'bg-white/20 text-white' : 'bg-white/[0.08] text-slate-400' }}">
                    <span data-count-int="{{ $totalOverallGames ?? 215 }}">{{ $totalOverallGames ?? 215 }}</span> Games
                </span>
            </a>
            <a href="{{ route('hero.statistics', ['stage' => 'regular']) }}"
               data-stage-pill="regular"
               class="relative z-10 px-3 sm:px-4 py-1.5 rounded-full text-xs font-black transition-colors duration-200 flex items-center gap-1.5 whitespace-nowrap {{ ($activeStage ?? 'overall') === 'regular' ? 'text-white' : 'text-slate-400 hover:text-slate-200' }}">
                <span>Regular Season</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] tabular-nums transition-colors duration-200 {{ ($activeStage ?? 'overall') === 'regular' ? 'bg-white/20 text-white' : 'bg-white/[0.08] text-slate-400' }}">
                    <span data-count-int="{{ $totalRegularGames ?? 174 }}">{{ $totalRegularGames ?? 174 }}</span> Games
                </span>
            </a>
            <a href="{{ route('hero.statistics', ['stage' => 'playoffs']) }}"
               data-stage-pill="playoffs"
               class="relative z-10 px-3 sm:px-4 py-1.5 rounded-full text-xs font-black transition-colors duration-200 flex items-center gap-1.5 whitespace-nowrap {{ ($activeStage ?? 'overall') === 'playoffs' ? 'text-white' : 'text-slate-400 hover:text-slate-200' }}">
                <span>Playoffs</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] tabular-nums transition-colors duration-200 {{ ($activeStage ?? 'overall') === 'playoffs' ? 'bg-white/20 text-white' : 'bg-white/[0.08] text-slate-400' }}">
                    <span data-count-int="{{ $totalPlayoffGames ?? 41 }}">{{ $totalPlayoffGames ?? 41 }}</span> Games
                </span>
            </a>
        </div>
    </div>

    <!-- 2. FILTER TOOLBAR -->
    <div class="card-custom p-3.5 sm:p-4">
        <div class="flex items-center gap-2 flex-nowrap w-full">
            <!-- Role Dropdown -->
            <select id="roleSelect" onchange="filterStatsTable()" aria-label="Filter Role" class="flex-1 sm:flex-initial min-w-0 bg-[#FAF8F8] border border-[#F3E8E8] text-gray-700 text-xs font-bold rounded-xl px-3 py-2 focus:outline-none focus:border-[#700B1A] cursor-pointer">
                <option value="">ROLE (ALL)</option>
                <option value="Mage">Mage</option>
                <option value="Marksman">Marksman</option>
                <option value="Tank">Tank</option>
                <option value="Fighter">Fighter</option>
                <option value="Assassin">Assassin</option>
                <option value="Support">Support</option>
            </select>

            <!-- Lane Dropdown -->
            <select id="laneSelect" onchange="filterStatsTable()" aria-label="Filter Lane" class="flex-1 sm:flex-initial min-w-0 bg-[#FAF8F8] border border-[#F3E8E8] text-gray-700 text-xs font-bold rounded-xl px-3 py-2 focus:outline-none focus:border-[#700B1A] cursor-pointer">
                <option value="">LANE (ALL)</option>
                <option value="Gold Lane">Gold Lane</option>
                <option value="Mid">Mid Lane</option>
                <option value="Exp Lane">Exp Lane</option>
                <option value="Jungle">Jungle</option>
                <option value="Roam">Roam</option>
            </select>

            <!-- Reset Icon Button -->
            <button type="button" onclick="resetStatsFilters()" title="Reset Filter" aria-label="Reset Filter" class="w-9 h-9 flex-shrink-0 bg-[#FAF8F8] hover:bg-[#FCECEE] text-gray-600 hover:text-[#700B1A] border border-[#F3E8E8] rounded-xl flex items-center justify-center transition cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
            </button>
        </div>
    </div>

    <!-- 3. LIQUIPEDIA STYLE HERO STATISTICS TABLE -->
    <div class="card-custom overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse" id="statsTable">
                <thead>
                    <!-- LEVEL 1 HEADER: KATEGORI METRIK -->
                    <tr class="bg-[#FAF8F8] border-b border-[#F3E8E8] text-[10px] font-black uppercase text-gray-500 tracking-wider select-none text-center">
                        <th rowspan="2" class="py-2.5 px-3 w-10 text-center border-r border-[#F3E8E8]">#</th>
                        <th rowspan="2" class="sticky-hero-col sticky left-0 z-20 bg-[#FAF8F8] py-2.5 px-3.5 text-left border-r border-[#F3E8E8] cursor-pointer hover:text-[#700B1A] transition select-none shadow-[4px_0_10px_-4px_rgba(0,0,0,0.12)]" onclick="sortTable('name')">
                            HERO <span id="sort-icon-name" class="text-gray-400">⇅</span>
                        </th>
                        <th colspan="5" class="py-2 px-3 border-r border-[#F3E8E8] bg-amber-50/50 text-amber-900">
                            PICKS
                        </th>
                        <th colspan="4" class="py-2 px-3 border-r border-[#F3E8E8] bg-blue-50/50 text-blue-900">
                            BLUE SIDE
                        </th>
                        <th colspan="4" class="py-2 px-3 border-r border-[#F3E8E8] bg-red-50/50 text-red-900">
                            RED SIDE
                        </th>
                        <th colspan="2" class="py-2 px-3 border-r border-[#F3E8E8] bg-rose-50/50 text-rose-900">
                            BANS
                        </th>
                        <th colspan="2" class="py-2 px-3 border-r border-[#F3E8E8] bg-purple-50/50 text-purple-900">
                            PICKS & BANS
                        </th>
                        <th rowspan="2" class="py-2.5 px-3.5 text-left cursor-pointer hover:text-[#700B1A] transition select-none" onclick="sortTable('role')">
                            ROLE & LANE <span id="sort-icon-role" class="text-gray-400">⇅</span>
                        </th>
                    </tr>

                    <!-- LEVEL 2 HEADER: SUB-METRIK PERSIS LIQUIPEDIA -->
                    <tr class="bg-[#FAF8F8] border-b border-[#F3E8E8] text-[9.5px] font-black uppercase text-gray-600 tracking-wider select-none text-center">
                        <!-- Picks Sub-columns -->
                        <th class="py-1.5 px-2.5 bg-amber-50/30 cursor-pointer hover:text-[#700B1A] transition" onclick="sortTable('picks', true)" title="Total Picks">
                            &Sigma; <span id="sort-icon-picks" class="text-[#700B1A] font-black">&darr;</span>
                        </th>
                        <th class="py-1.5 px-2 bg-amber-50/30 cursor-pointer hover:text-[#700B1A] transition text-emerald-700" onclick="sortTable('wins', true)" title="Wins">
                            W <span id="sort-icon-wins" class="text-gray-400 font-normal">⇅</span>
                        </th>
                        <th class="py-1.5 px-2 bg-amber-50/30 cursor-pointer hover:text-[#700B1A] transition text-red-600" onclick="sortTable('losses', true)" title="Losses">
                            L <span id="sort-icon-losses" class="text-gray-400 font-normal">⇅</span>
                        </th>
                        <th class="py-1.5 px-2.5 bg-amber-50/30 cursor-pointer hover:text-[#700B1A] transition" onclick="sortTable('wr', true)" title="Win Rate %">
                            WR <span id="sort-icon-wr" class="text-gray-400 font-normal">⇅</span>
                        </th>
                        <th class="py-1.5 px-2.5 bg-amber-50/30 border-r border-[#F3E8E8] cursor-pointer hover:text-[#700B1A] transition" onclick="sortTable('pr', true)" title="Pick Rate %T">
                            %T <span id="sort-icon-pr" class="text-gray-400 font-normal">⇅</span>
                        </th>

                        <!-- Blue Side Sub-columns -->
                        <th class="py-1.5 px-2 bg-blue-50/30 cursor-pointer hover:text-[#700B1A] transition font-bold text-blue-800" onclick="sortTable('blue_picks', true)" title="Blue Side Picks">
                            &Sigma; <span id="sort-icon-blue_picks" class="text-gray-400 font-normal">⇅</span>
                        </th>
                        <th class="py-1.5 px-2 bg-blue-50/30 text-emerald-700" title="Blue Side Wins">W</th>
                        <th class="py-1.5 px-2 bg-blue-50/30 text-red-600" title="Blue Side Losses">L</th>
                        <th class="py-1.5 px-2.5 bg-blue-50/30 border-r border-[#F3E8E8] cursor-pointer hover:text-[#700B1A] transition" onclick="sortTable('blue_wr', true)" title="Blue Side Win Rate %">
                            WR <span id="sort-icon-blue_wr" class="text-gray-400 font-normal">⇅</span>
                        </th>

                        <!-- Red Side Sub-columns -->
                        <th class="py-1.5 px-2 bg-red-50/30 cursor-pointer hover:text-[#700B1A] transition font-bold text-red-800" onclick="sortTable('red_picks', true)" title="Red Side Picks">
                            &Sigma; <span id="sort-icon-red_picks" class="text-gray-400 font-normal">⇅</span>
                        </th>
                        <th class="py-1.5 px-2 bg-red-50/30 text-emerald-700" title="Red Side Wins">W</th>
                        <th class="py-1.5 px-2 bg-red-50/30 text-red-600" title="Red Side Losses">L</th>
                        <th class="py-1.5 px-2.5 bg-red-50/30 border-r border-[#F3E8E8] cursor-pointer hover:text-[#700B1A] transition" onclick="sortTable('red_wr', true)" title="Red Side Win Rate %">
                            WR <span id="sort-icon-red_wr" class="text-gray-400 font-normal">⇅</span>
                        </th>

                        <!-- Bans Sub-columns -->
                        <th class="py-1.5 px-2.5 bg-rose-50/30 cursor-pointer hover:text-[#700B1A] transition font-bold text-rose-800" onclick="sortTable('bans', true)" title="Total Bans">
                            &Sigma; <span id="sort-icon-bans" class="text-gray-400 font-normal">⇅</span>
                        </th>
                        <th class="py-1.5 px-2.5 bg-rose-50/30 border-r border-[#F3E8E8] cursor-pointer hover:text-[#700B1A] transition" onclick="sortTable('br', true)" title="Ban Rate %T">
                            %T <span id="sort-icon-br" class="text-gray-400 font-normal">⇅</span>
                        </th>

                        <!-- Picks & Bans Sub-columns -->
                        <th class="py-1.5 px-2.5 bg-purple-50/30 cursor-pointer hover:text-[#700B1A] transition font-bold text-purple-800" onclick="sortTable('pb', true)" title="Total Picks + Bans">
                            &Sigma; <span id="sort-icon-pb" class="text-gray-400 font-normal">⇅</span>
                        </th>
                        <th class="py-1.5 px-2.5 bg-purple-50/30 border-r border-[#F3E8E8] cursor-pointer hover:text-[#700B1A] transition" onclick="sortTable('pbr', true)" title="Contest Rate %T">
                            %T <span id="sort-icon-pbr" class="text-gray-400 font-normal">⇅</span>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F3E8E8]" id="statsTbody">
                    @foreach($heroRows as $idx => $row)
                        <tr data-count-scope data-count-duration="0.75" class="hover:bg-[#FAF8F8]/90 transition stat-table-row {{ $idx % 2 === 1 ? 'bg-[#FCFAFA]/40' : 'bg-white' }}"
                            data-name="{{ strtolower($row['name']) }}"
                            data-role="{{ strtolower($row['role']) }}"
                            data-lane="{{ strtolower(implode(' ', (array)$row['lane'])) }}"
                            data-spec="{{ strtolower(implode(' ', (array)$row['speciality'])) }}"
                            data-picks="{{ $row['picks'] }}"
                            data-wins="{{ $row['wins'] }}"
                            data-losses="{{ $row['losses'] }}"
                            data-wr="{{ $row['wr'] }}"
                            data-pr="{{ $row['pick_rate'] }}"
                            data-blue_picks="{{ $row['blue_picks'] }}"
                            data-blue_wr="{{ $row['blue_wr'] }}"
                            data-red_picks="{{ $row['red_picks'] }}"
                            data-red_wr="{{ $row['red_wr'] }}"
                            data-bans="{{ $row['bans'] }}"
                            data-br="{{ $row['ban_rate'] }}"
                            data-pb="{{ $row['picks_bans'] }}"
                            data-pbr="{{ $row['picks_bans_rate'] }}">
                            
                            <!-- Index -->
                            <td class="py-1.5 px-2.5 text-center font-bold text-gray-400 text-xs align-middle border-r border-[#F3E8E8] stat-index-cell">
                                {{ $idx + 1 }}
                            </td>

                            <!-- Hero Name with Avatar Box (Sticky saat scroll horizontal) -->
                            <td class="sticky-hero-col sticky left-0 z-10 {{ $idx % 2 === 1 ? 'bg-[#FCFAFA]' : 'bg-white' }} py-1.5 px-3 align-middle border-r border-[#F3E8E8] whitespace-nowrap shadow-[4px_0_10px_-4px_rgba(0,0,0,0.10)]">
                                <div class="flex items-center gap-2">
                                    @if(!empty($row['portrait']))
                                        <img src="{{ $row['portrait'] }}" 
                                             alt="{{ $row['name'] }}" 
                                             class="w-6 h-6 rounded-full object-cover border border-[#F3E8E8] flex-shrink-0"
                                             onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($row['name']) }}&background=700B1A&color=fff';">
                                    @else
                                        <div class="w-6 h-6 rounded-full flex items-center justify-center font-black text-xs shadow-sm flex-shrink-0 {{ $row['initial_bg'] }}">
                                            {{ $row['initial'] }}
                                        </div>
                                    @endif
                                    <span class="font-extrabold text-[#18181B] text-xs">
                                        {{ $row['name'] }}
                                    </span>
                                </div>
                            </td>

                            <!-- Picks: Σ, W, L, WR, %T -->
                            <td data-count-int="{{ $row['picks'] }}" class="py-1.5 px-2.5 text-center font-extrabold text-[#18181B] bg-amber-50/20 font-mono text-xs tabular-nums">
                                {{ $row['picks'] }}
                            </td>
                            <td data-count-int="{{ $row['wins'] }}" class="py-1.5 px-2 text-center text-emerald-700 font-bold bg-amber-50/20 font-mono text-xs tabular-nums">
                                {{ $row['wins'] }}
                            </td>
                            <td data-count-int="{{ $row['losses'] }}" class="py-1.5 px-2 text-center text-red-600 font-bold bg-amber-50/20 font-mono text-xs tabular-nums">
                                {{ $row['losses'] }}
                            </td>
                            <td data-count-pct="{{ number_format($row['wr'], 2, '.', '') }}" data-count-decimals="2" class="py-1.5 px-2.5 text-center font-mono font-extrabold bg-amber-50/20 text-xs tabular-nums {{ $row['wr'] >= 58 ? 'text-emerald-700' : ($row['wr'] >= 50 ? 'text-gray-700' : 'text-red-600') }}">
                                {{ number_format($row['wr'], 2) }}%
                            </td>
                            <td data-count-pct="{{ number_format($row['pick_rate'], 2, '.', '') }}" data-count-decimals="2" class="py-1.5 px-2.5 text-center font-mono font-bold text-gray-700 bg-amber-50/20 border-r border-[#F3E8E8] text-xs tabular-nums">
                                {{ number_format($row['pick_rate'], 2) }}%
                            </td>

                            <!-- Blue Side: Σ, W, L, WR -->
                            <td data-count-int="{{ $row['blue_picks'] }}" class="py-1.5 px-2 text-center font-bold text-blue-800 bg-blue-50/20 font-mono text-xs tabular-nums">
                                {{ $row['blue_picks'] }}
                            </td>
                            <td data-count-int="{{ $row['blue_wins'] }}" class="py-1.5 px-2 text-center text-emerald-700 bg-blue-50/20 font-mono text-xs tabular-nums">
                                {{ $row['blue_wins'] }}
                            </td>
                            <td data-count-int="{{ $row['blue_losses'] }}" class="py-1.5 px-2 text-center text-red-600 bg-blue-50/20 font-mono text-xs tabular-nums">
                                {{ $row['blue_losses'] }}
                            </td>
                            <td data-count-pct="{{ number_format($row['blue_wr'], 2, '.', '') }}" data-count-decimals="2" class="py-1.5 px-2.5 text-center font-mono font-extrabold bg-blue-50/20 border-r border-[#F3E8E8] text-xs tabular-nums {{ $row['blue_wr'] >= 58 ? 'text-emerald-700' : ($row['blue_wr'] >= 50 ? 'text-gray-700' : 'text-red-600') }}">
                                {{ number_format($row['blue_wr'], 2) }}%
                            </td>

                            <!-- Red Side: Σ, W, L, WR -->
                            <td data-count-int="{{ $row['red_picks'] }}" class="py-1.5 px-2 text-center font-bold text-red-800 bg-red-50/20 font-mono text-xs tabular-nums">
                                {{ $row['red_picks'] }}
                            </td>
                            <td data-count-int="{{ $row['red_wins'] }}" class="py-1.5 px-2 text-center text-emerald-700 bg-red-50/20 font-mono text-xs tabular-nums">
                                {{ $row['red_wins'] }}
                            </td>
                            <td data-count-int="{{ $row['red_losses'] }}" class="py-1.5 px-2 text-center text-red-600 bg-red-50/20 font-mono text-xs tabular-nums">
                                {{ $row['red_losses'] }}
                            </td>
                            <td data-count-pct="{{ number_format($row['red_wr'], 2, '.', '') }}" data-count-decimals="2" class="py-1.5 px-2.5 text-center font-mono font-extrabold bg-red-50/20 border-r border-[#F3E8E8] text-xs tabular-nums {{ $row['red_wr'] >= 58 ? 'text-emerald-700' : ($row['red_wr'] >= 50 ? 'text-gray-700' : 'text-red-600') }}">
                                {{ number_format($row['red_wr'], 2) }}%
                            </td>

                            <!-- Bans: Σ, %T -->
                            <td data-count-int="{{ $row['bans'] }}" class="py-1.5 px-2.5 text-center font-extrabold text-rose-800 bg-rose-50/20 font-mono text-xs tabular-nums">
                                {{ $row['bans'] }}
                            </td>
                            <td data-count-pct="{{ number_format($row['ban_rate'], 2, '.', '') }}" data-count-decimals="2" class="py-1.5 px-2.5 text-center font-mono font-bold text-gray-700 bg-rose-50/20 border-r border-[#F3E8E8] text-xs tabular-nums">
                                {{ number_format($row['ban_rate'], 2) }}%
                            </td>

                            <!-- Picks & Bans: Σ, %T -->
                            <td data-count-int="{{ $row['picks_bans'] }}" class="py-1.5 px-2.5 text-center font-extrabold text-purple-900 bg-purple-50/20 font-mono text-xs tabular-nums">
                                {{ $row['picks_bans'] }}
                            </td>
                            <td data-count-pct="{{ number_format($row['picks_bans_rate'], 2, '.', '') }}" data-count-decimals="2" class="py-1.5 px-2.5 text-center font-mono font-bold text-gray-700 bg-purple-50/20 border-r border-[#F3E8E8] text-xs tabular-nums">
                                {{ number_format($row['picks_bans_rate'], 2) }}%
                            </td>

                            <!-- Role & Lane -->
                            <td class="py-1.5 px-3 align-middle whitespace-nowrap">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <span class="bg-[#FAF8F8] border border-[#F3E8E8] text-gray-700 text-[10px] font-bold px-2 py-0.5 rounded leading-tight">
                                        {{ $row['role'] }}
                                    </span>
                                    @foreach((array)$row['lane'] as $l)
                                        <span class="bg-gray-50 border border-gray-200 text-gray-500 text-[9.5px] font-semibold px-1.5 py-0.5 rounded leading-tight">
                                            {{ $l }}
                                        </span>
                                    @endforeach
                                </div>
                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- 3.5. PAGINATION FOOTER BAR -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-4 py-3 sm:px-6 sm:py-3.5 border-t border-[#F3E8E8] bg-white text-xs">
            <div class="flex items-center gap-2.5 flex-wrap">
                <div class="flex items-center gap-2 flex-shrink-0">
                    <span class="text-gray-500 font-bold text-xs whitespace-nowrap">Tampilkan:</span>
                    <select id="statsPerPageSelect" 
                            onchange="changeStatsPerPage(this.value)" 
                            class="bg-[#FAF8F8] border border-[#E5E7EB] rounded-lg px-2.5 py-1 text-xs font-extrabold text-[#18181B] focus:outline-none focus:border-[#700B1A] transition cursor-pointer shadow-2xs">
                        <option value="10" selected>10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="all">Semua</option>
                    </select>
                </div>
                <span class="text-gray-300 font-light select-none hidden sm:inline">|</span>
                <div class="h-4 w-px bg-[#E5E7EB] hidden sm:block"></div>
                <div class="text-gray-600 font-medium text-xs whitespace-nowrap" id="statsPaginationInfo">
                    Menampilkan <span class="font-extrabold text-[#700B1A]" id="statsPageStart">1</span> - <span class="font-extrabold text-[#700B1A]" id="statsPageEnd">25</span> dari <span class="font-extrabold text-[#18181B]" id="statsTotalRows">0</span> hero
                </div>
            </div>

            <!-- Page Buttons (Prev, 1, 2, 3..., Next) -->
            <div class="flex items-center gap-1.5 flex-wrap" id="statsPaginationButtons">
                <!-- Dynamically generated via JS -->
            </div>
        </div>
    </div>

    </div><!-- end #overallStatsSection -->

    <!-- =================================================================== -->
    <!-- TAB 2: STATISTIK HERO PER MAP (SORTABLE, DEFAULT PICK DESC)         -->
    <!-- =================================================================== -->
    <div id="mapStatsSection" class="space-y-4 {{ ($activeTab ?? 'overall') === 'maps' ? '' : 'hidden' }}">
        <div class="overflow-x-auto no-scrollbar">
            <div id="mapStatsSelectorWrap"
                 class="relative inline-flex items-center p-1 rounded-full bg-[#0B0E17]/80 border border-white/10 select-none">
                <span id="mapStatsSelectorIndicator" aria-hidden="true"></span>
                <div id="mapStatsSelectorButtons" class="flex items-center gap-0.5">
                    <!-- Populated via JS -->
                </div>
            </div>
        </div>

        <div id="mapStatsSummary" class="card-custom p-3.5 sm:p-4 flex items-center justify-between flex-wrap gap-2">
            <!-- Populated via JS -->
        </div>

        <!-- Mobile Sort Control & Cards (< 768px) -->
        <div class="md:hidden space-y-2.5">
            <div class="card-custom p-2.5 flex items-center justify-between gap-2">
                <span class="text-[10px] font-black uppercase tracking-wider text-gray-500">Urutkan:</span>
                <div class="flex items-center gap-1.5">
                    <select id="mapMobileSortSelect" onchange="changeMobileMapSort(this.value)" aria-label="Urutkan Statistik Map"
                            class="bg-[#FAF8F8] border border-[#F3E8E8] text-gray-700 text-xs font-bold rounded-lg px-2.5 py-1.5 focus:outline-none focus:border-[#700B1A] cursor-pointer">
                        <option value="picks:desc" selected>Pick Tertinggi</option>
                        <option value="bans:desc">Ban Tertinggi</option>
                        <option value="presence:desc">Presence Tertinggi</option>
                        <option value="win_rate:desc">Win Rate Tertinggi</option>
                        <option value="shrunk_win_rate:desc">Shrunk WR Tertinggi</option>
                        <option value="name:asc">Nama Hero (A–Z)</option>
                    </select>
                </div>
            </div>
            <div class="space-y-2" id="mapStatsMobileList">
                <!-- Populated via JS -->
            </div>
        </div>

        <!-- Desktop Sortable Table (>= 768px) -->
        <div class="hidden md:block card-custom overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs" id="mapStatsTable">
                    <thead>
                        <tr class="bg-[#151A26] border-b border-white/[0.08] text-[10px] font-black uppercase tracking-wider text-gray-400 select-none">
                            <th class="py-3 px-4 w-12 text-center border-r border-white/[0.06]">#</th>
                            <th class="sticky-hero-col sticky left-0 z-20 py-3 px-4 border-r border-white/[0.06] cursor-pointer select-none hover:text-[#700B1A] transition"
                                onclick="sortMapTable('name', false)">
                                HERO <span id="map-sort-icon-name" class="text-gray-400 font-normal">&#8645;</span>
                            </th>
                            <th class="py-3 px-3 text-center cursor-pointer select-none hover:text-[#700B1A] transition"
                                onclick="sortMapTable('picks', true)">
                                PICK <span id="map-sort-icon-picks" class="text-[#700B1A] font-black">&darr;</span>
                            </th>
                            <th class="py-3 px-3 text-center cursor-pointer select-none hover:text-[#700B1A] transition"
                                onclick="sortMapTable('bans', true)">
                                BAN <span id="map-sort-icon-bans" class="text-gray-400 font-normal">&#8645;</span>
                            </th>
                            <th class="py-3 px-3 text-center cursor-pointer select-none hover:text-[#700B1A] transition"
                                onclick="sortMapTable('presence', true)">
                                PRESENCE <span id="map-sort-icon-presence" class="text-gray-400 font-normal">&#8645;</span>
                            </th>
                            <th class="py-3 px-3 text-center cursor-pointer select-none hover:text-[#700B1A] transition"
                                onclick="sortMapTable('win_rate', true)">
                                WIN RATE <span id="map-sort-icon-win_rate" class="text-gray-400 font-normal">&#8645;</span>
                            </th>
                            <th class="py-3 px-4 text-center cursor-pointer select-none hover:text-[#700B1A] transition"
                                onclick="sortMapTable('shrunk_win_rate', true)">
                                SHRUNK WR (M=5) <span id="map-sort-icon-shrunk_win_rate" class="text-gray-400 font-normal">&#8645;</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/[0.06]" id="mapStatsTbody">
                        <!-- Populated via JS -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination Footer Bar (Tab Per Map, Default 10 Hero) -->
        <div class="card-custom flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-4 py-3 sm:px-6 sm:py-3.5 text-xs">
            <div class="flex items-center gap-2.5 flex-wrap">
                <div class="flex items-center gap-2 flex-shrink-0">
                    <span class="text-gray-500 font-bold text-xs whitespace-nowrap">Tampilkan:</span>
                    <select id="mapStatsPerPageSelect"
                            onchange="changeMapStatsPerPage(this.value)"
                            aria-label="Jumlah hero per halaman pada statistik map"
                            class="bg-[#FAF8F8] border border-[#E5E7EB] rounded-lg px-2.5 py-1 text-xs font-extrabold text-[#18181B] focus:outline-none focus:border-[#700B1A] transition cursor-pointer shadow-2xs">
                        <option value="10" selected>10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="all">Semua</option>
                    </select>
                </div>
                <span class="text-gray-300 font-light select-none hidden sm:inline">|</span>
                <div class="text-gray-600 font-medium text-xs whitespace-nowrap">
                    Menampilkan <span class="font-extrabold text-[#700B1A]" id="mapStatsPageStart">1</span> - <span class="font-extrabold text-[#700B1A]" id="mapStatsPageEnd">10</span> dari <span class="font-extrabold text-[#18181B]" id="mapStatsTotalRows">0</span> hero
                </div>
            </div>
            <div class="flex items-center gap-1.5 flex-wrap" id="mapStatsPaginationButtons"></div>
        </div>
    </div>

        </div><!-- end #heroStatsFolderPanel -->
    </div><!-- end #heroStatsFolderShell -->

</div>

@push('scripts')
<script>
    let currentStatsPage = 1;
    let statsPerPage = 10;
    let currentMapStatsPage = 1;
    let mapStatsPerPage = 10;

    function filterStatsTable() {
        const role = (document.getElementById('roleSelect').value || '').toLowerCase().trim();
        const lane = (document.getElementById('laneSelect').value || '').toLowerCase().trim();

        const rows = document.querySelectorAll('.stat-table-row');
        rows.forEach(row => {
            const roleText = row.dataset.role || '';
            const laneText = row.dataset.lane || '';

            const matchRole = !role || roleText.includes(role);
            const matchLane = !lane || laneText.includes(lane);

            row.dataset.matched = (matchRole && matchLane) ? 'true' : 'false';
        });

        currentStatsPage = 1;
        updateStatsPagination();
    }

    function changeStatsPerPage(val) {
        statsPerPage = val === 'all' ? 999999 : parseInt(val);
        currentStatsPage = 1;
        updateStatsPagination();
    }

    function goToStatsPage(page) {
        currentStatsPage = page;
        updateStatsPagination();
        const table = document.getElementById('statsTable');
        if (table) {
            table.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    }

    function updateStatsPagination() {
        const tbody = document.getElementById('statsTbody');
        const allRows = Array.from(tbody.querySelectorAll('.stat-table-row'));
        const matchedRows = allRows.filter(r => r.dataset.matched !== 'false');
        const totalMatched = matchedRows.length;
        const totalPages = Math.ceil(totalMatched / statsPerPage) || 1;

        if (currentStatsPage > totalPages) currentStatsPage = totalPages;
        if (currentStatsPage < 1) currentStatsPage = 1;

        const startIdx = (currentStatsPage - 1) * statsPerPage;
        const endIdx = startIdx + statsPerPage;

        allRows.forEach(r => r.style.display = 'none');
        matchedRows.slice(startIdx, endIdx).forEach(r => r.style.display = '');

        // Update Info Counter
        const startElem = document.getElementById('statsPageStart');
        const endElem = document.getElementById('statsPageEnd');
        const totalElem = document.getElementById('statsTotalRows');
        if (startElem) startElem.textContent = totalMatched > 0 ? (startIdx + 1) : 0;
        if (endElem) endElem.textContent = Math.min(endIdx, totalMatched);
        if (totalElem) totalElem.textContent = totalMatched;

        // Render Pagination Buttons
        renderStatsPaginationButtons('statsPaginationButtons', currentStatsPage, totalPages, goToStatsPage);
    }

    function renderStatsPaginationButtons(containerId, currentPage, totalPages, onGoToPage) {
        const container = document.getElementById(containerId);
        if (!container) return;
        container.innerHTML = '';

        if (totalPages <= 1) return;

        // Prev Button
        const prevBtn = document.createElement('button');
        prevBtn.type = 'button';
        prevBtn.disabled = currentPage === 1;
        prevBtn.className = `px-3 py-1 rounded-full text-xs font-bold border transition ${
            currentPage === 1
                ? 'bg-gray-100 text-gray-300 border-gray-200 cursor-not-allowed'
                : 'bg-white hover:bg-[#FAF8F8] text-gray-700 border-[#F3E8E8] hover:text-[#700B1A] cursor-pointer shadow-2xs'
        }`;
        prevBtn.innerHTML = '&larr; Prev';
        prevBtn.onclick = () => onGoToPage(currentPage - 1);
        container.appendChild(prevBtn);

        // Numbered Page Buttons
        for (let p = 1; p <= totalPages; p++) {
            if (p === 1 || p === totalPages || (p >= currentPage - 1 && p <= currentPage + 1)) {
                const pageBtn = document.createElement('button');
                pageBtn.type = 'button';
                pageBtn.className = `w-7 h-7 rounded-full text-xs font-extrabold flex items-center justify-center transition ${
                    p === currentPage
                        ? 'bg-[#700B1A] text-white shadow-sm'
                        : 'bg-white hover:bg-[#FAF8F8] text-gray-700 border border-[#F3E8E8] hover:text-[#700B1A] cursor-pointer'
                }`;
                pageBtn.textContent = p;
                pageBtn.onclick = () => onGoToPage(p);
                container.appendChild(pageBtn);
            } else if (p === currentPage - 2 || p === currentPage + 2) {
                const dots = document.createElement('span');
                dots.className = 'text-gray-400 px-1 font-bold text-xs';
                dots.textContent = '...';
                container.appendChild(dots);
            }
        }

        // Next Button
        const nextBtn = document.createElement('button');
        nextBtn.type = 'button';
        nextBtn.disabled = currentPage === totalPages;
        nextBtn.className = `px-3 py-1 rounded-full text-xs font-bold border transition ${
            currentPage === totalPages
                ? 'bg-gray-100 text-gray-300 border-gray-200 cursor-not-allowed'
                : 'bg-white hover:bg-[#FAF8F8] text-gray-700 border-[#F3E8E8] hover:text-[#700B1A] cursor-pointer shadow-2xs'
        }`;
        nextBtn.innerHTML = 'Next &rarr;';
        nextBtn.onclick = () => onGoToPage(currentPage + 1);
        container.appendChild(nextBtn);
    }

    function resetStatsFilters() {
        document.getElementById('roleSelect').value = '';
        document.getElementById('laneSelect').value = '';
        filterStatsTable();
    }

    let currentSortKey = 'picks'; // Default sort key sesuai Liquipedia
    let currentSortDir = 'desc';

    function sortTable(key, isNumeric = false) {
        const tbody = document.getElementById('statsTbody');
        const rows = Array.from(tbody.querySelectorAll('.stat-table-row'));

        if (currentSortKey === key) {
            currentSortDir = (currentSortDir === 'desc') ? 'asc' : 'desc';
        } else {
            currentSortKey = key;
            currentSortDir = isNumeric ? 'desc' : 'asc';
        }

        const isAsc = (currentSortDir === 'asc');

        rows.sort((a, b) => {
            if (isNumeric) {
                const valA = parseFloat(a.dataset[key]) || 0;
                const valB = parseFloat(b.dataset[key]) || 0;
                if (valA !== valB) {
                    return isAsc ? (valA - valB) : (valB - valA);
                }
                // Tie breaker: Picks, WR, Name
                const picksA = parseFloat(a.dataset.picks) || 0;
                const picksB = parseFloat(b.dataset.picks) || 0;
                if (picksA !== picksB) return picksB - picksA;
                return (a.dataset.name || '').localeCompare(b.dataset.name || '');
            } else {
                const valA = a.dataset[key] || '';
                const valB = b.dataset[key] || '';
                if (valA !== valB) {
                    return isAsc ? valA.localeCompare(valB) : valB.localeCompare(valA);
                }
                return (a.dataset.name || '').localeCompare(b.dataset.name || '');
            }
        });

        // Susun ulang baris di tbody dan sinkronkan nomor urut (#)
        rows.forEach((row, idx) => {
            tbody.appendChild(row);
            const indexCell = row.querySelector('.stat-index-cell');
            if (indexCell) {
                indexCell.textContent = idx + 1;
            }
        });

        updateSortIcons(currentSortKey, currentSortDir);
        currentStatsPage = 1;
        updateStatsPagination();
    }

    function updateSortIcons(activeKey, dir) {
        const sortKeys = ['name', 'role', 'picks', 'wins', 'losses', 'wr', 'pr', 'blue_picks', 'blue_wr', 'red_picks', 'red_wr', 'bans', 'br', 'pb', 'pbr'];
        sortKeys.forEach(k => {
            const iconEl = document.getElementById(`sort-icon-${k}`);
            if (!iconEl) return;
            if (k === activeKey) {
                iconEl.className = 'text-[#700B1A] font-black';
                iconEl.innerHTML = (dir === 'desc') ? '&darr;' : '&uarr;';
            } else {
                iconEl.className = 'text-gray-400 font-normal';
                iconEl.innerHTML = '&#8645;';
            }
        });
    }

    // Inisialisasi saat load
    const heroStatsMapData = @json($mapAnalytics ?? []);
    let activeHeroStatsTab = @json($activeTab ?? 'overall');
    let activeStatsMapName = heroStatsMapData.length > 0 ? heroStatsMapData[0].name : '';
    let mapSortKey = 'picks';
    let mapSortDir = 'desc';

    function getStatsMapImageUrl(mapName) {
        const clean = String(mapName || '').toLowerCase().trim();
        if (!clean || clean.includes('standard')) return '';
        if (clean.includes('golden') || clean.includes('turret')) return '/images/maps/golden_turret.webp';
        if (clean.includes('healing') || clean.includes('turtle')) return '/images/maps/healing_turtle.webp';
        if (clean.includes('revealing') || clean.includes('wisp')) return '/images/maps/revealing_wisps.webp';
        if (clean.includes('wall')) return '/images/maps/broken_wall.webp';
        if (clean.includes('grass')) return '/images/maps/dangerous_grass.webp';
        if (clean.includes('river')) return '/images/maps/expanding_river.webp';
        if (clean.includes('cloud')) return '/images/maps/flying_cloud.webp';
        return '';
    }

    function createMapThumbElement(mapName, cls) {
        const imgUrl = getStatsMapImageUrl(mapName);
        if (imgUrl) {
            const img = document.createElement('img');
            img.src = imgUrl;
            img.alt = mapName || '';
            img.className = cls + ' rounded-full border border-white/15 flex-shrink-0';
            return img;
        }
        const span = document.createElement('span');
        span.className = cls + ' rounded-full bg-[#18181B] text-white inline-flex items-center justify-center flex-shrink-0 border border-gray-700';
        span.title = 'Standard Map';
        span.textContent = 'M';
        return span;
    }

    function createHeroAvatarElement(name, portrait, sizeClass) {
        const img = document.createElement('img');
        img.src = portrait || ('https://ui-avatars.com/api/?name=' + encodeURIComponent(name || 'H') + '&background=700B1A&color=fff');
        img.alt = name || '';
        img.className = sizeClass + ' rounded-full object-cover border border-[#F3E8E8] flex-shrink-0';
        img.onerror = () => {
            img.onerror = null;
            img.src = 'https://ui-avatars.com/api/?name=' + encodeURIComponent(name || 'H') + '&background=700B1A&color=fff';
        };
        return img;
    }

    function positionHeroStatsTabIndicator(animate = true) {
        const indicator = document.getElementById('heroStatsTabIndicator');
        const activeBtn = document.getElementById(activeHeroStatsTab === 'maps' ? 'heroStatsTabMaps' : 'heroStatsTabOverall');
        if (!indicator || !activeBtn) return;

        if (!animate) {
            indicator.style.transition = 'none';
        }
        indicator.style.width = activeBtn.offsetWidth + 'px';
        indicator.style.transform = 'translate3d(' + activeBtn.offsetLeft + 'px, 0, 0)';
        if (!animate) {
            void indicator.offsetWidth;
            indicator.style.transition = '';
        }
    }

    function switchHeroStatsTab(tab, animateIndicator = true) {
        activeHeroStatsTab = tab === 'maps' ? 'maps' : 'overall';

        const overallBtn = document.getElementById('heroStatsTabOverall');
        const mapsBtn = document.getElementById('heroStatsTabMaps');
        const overallSection = document.getElementById('overallStatsSection');
        const mapSection = document.getElementById('mapStatsSection');

        if (overallBtn) {
            overallBtn.className = 'relative z-10 px-3.5 sm:px-5 py-2.5 text-xs uppercase tracking-wider bg-transparent transition-colors duration-200 cursor-pointer whitespace-nowrap ' +
                (activeHeroStatsTab === 'overall' ? 'text-white font-semibold' : 'text-slate-400 hover:text-slate-200 font-medium');
            overallBtn.setAttribute('aria-selected', activeHeroStatsTab === 'overall' ? 'true' : 'false');
        }
        if (mapsBtn) {
            mapsBtn.className = 'relative z-10 px-3.5 sm:px-5 py-2.5 text-xs uppercase tracking-wider bg-transparent transition-colors duration-200 cursor-pointer whitespace-nowrap ' +
                (activeHeroStatsTab === 'maps' ? 'text-white font-semibold' : 'text-slate-400 hover:text-slate-200 font-medium');
            mapsBtn.setAttribute('aria-selected', activeHeroStatsTab === 'maps' ? 'true' : 'false');
        }

        positionHeroStatsTabIndicator(animateIndicator);

        if (overallSection) overallSection.classList.toggle('hidden', activeHeroStatsTab === 'maps');
        if (mapSection) mapSection.classList.toggle('hidden', activeHeroStatsTab !== 'maps');

        if (activeHeroStatsTab === 'maps') {
            mapSortKey = 'picks';
            mapSortDir = 'desc';
            renderMapStatsPanel(false);
        } else {
            requestAnimationFrame(() => positionHeroStatsStageIndicator(false));
        }
    }

    function positionHeroStatsStageIndicator(animate = true, customRect = null) {
        const indicator = document.getElementById('heroStatsStageIndicator');
        const group = document.getElementById('heroStatsStageGroup');
        if (!indicator || !group) return;
        const activeStage = group.dataset.activeStage || 'overall';
        const activeLink = group.querySelector('[data-stage-pill="' + activeStage + '"]');
        if (!activeLink) return;

        const targetLeft = customRect ? customRect.left : activeLink.offsetLeft;
        const targetWidth = customRect ? customRect.width : activeLink.offsetWidth;
        if (!targetWidth) return;

        if (!animate) {
            indicator.style.transition = 'none';
        }
        indicator.style.width = targetWidth + 'px';
        indicator.style.transform = 'translate3d(' + targetLeft + 'px, 0, 0)';
        if (!animate) {
            void indicator.offsetWidth;
            indicator.style.transition = '';
        }
    }

    function positionMapStatsSelectorIndicator(animate = true) {
        const indicator = document.getElementById('mapStatsSelectorIndicator');
        const wrap = document.getElementById('mapStatsSelectorWrap');
        const selectorEl = document.getElementById('mapStatsSelectorButtons');
        if (!indicator || !wrap || !selectorEl) return;

        const activeBtn = Array.from(selectorEl.querySelectorAll('button[data-map-name]'))
            .find((btn) => btn.dataset.mapName === activeStatsMapName);
        if (!activeBtn || !activeBtn.offsetWidth) return;

        const leftOffset = (activeBtn.offsetParent === wrap)
            ? activeBtn.offsetLeft
            : (selectorEl.offsetLeft + activeBtn.offsetLeft);

        if (!animate) {
            indicator.style.transition = 'none';
        }
        indicator.style.width = activeBtn.offsetWidth + 'px';
        indicator.style.transform = 'translate3d(' + leftOffset + 'px, 0, 0)';
        if (!animate) {
            void indicator.offsetWidth;
            indicator.style.transition = '';
        }
    }

    function selectStatsMap(mapName) {
        activeStatsMapName = mapName;
        mapSortKey = 'picks';
        mapSortDir = 'desc';
        currentMapStatsPage = 1;
        const mobSelect = document.getElementById('mapMobileSortSelect');
        if (mobSelect) mobSelect.value = 'picks:desc';
        renderMapStatsPanel(true);
    }

    function changeMapStatsPerPage(val) {
        mapStatsPerPage = val === 'all' ? 999999 : parseInt(val, 10) || 10;
        currentMapStatsPage = 1;
        renderMapStatsRows();
    }

    function goToMapStatsPage(page) {
        currentMapStatsPage = page;
        renderMapStatsRows();
        const table = document.getElementById('mapStatsTable');
        if (table) {
            table.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    }

    function changeMobileMapSort(val) {
        const parts = String(val || 'picks:desc').split(':');
        mapSortKey = parts[0] || 'picks';
        mapSortDir = parts[1] === 'asc' ? 'asc' : 'desc';
        currentMapStatsPage = 1;
        renderMapStatsRows();
    }

    function sortMapTable(key, isNumeric = false) {
        if (mapSortKey === key) {
            mapSortDir = (mapSortDir === 'desc') ? 'asc' : 'desc';
        } else {
            mapSortKey = key;
            mapSortDir = isNumeric ? 'desc' : 'asc';
        }
        currentMapStatsPage = 1;
        const mobSelect = document.getElementById('mapMobileSortSelect');
        if (mobSelect) {
            const candidate = mapSortKey + ':' + mapSortDir;
            const optExists = Array.from(mobSelect.options).some((o) => o.value === candidate);
            if (optExists) mobSelect.value = candidate;
        }
        renderMapStatsRows();
    }

    function updateMapSortIcons(activeKey, dir) {
        const keys = ['name', 'picks', 'bans', 'presence', 'win_rate', 'shrunk_win_rate'];
        keys.forEach((k) => {
            const el = document.getElementById('map-sort-icon-' + k);
            if (!el) return;
            if (k === activeKey) {
                el.className = 'text-[#700B1A] font-black';
                el.innerHTML = (dir === 'desc') ? '&darr;' : '&uarr;';
            } else {
                el.className = 'text-gray-400 font-normal';
                el.innerHTML = '&#8645;';
            }
        });
    }

    function getSortedMapHeroes(heroes) {
        const list = Array.isArray(heroes) ? [...heroes] : [];
        const isAsc = mapSortDir === 'asc';
        list.sort((a, b) => {
            if (mapSortKey === 'name') {
                const nameA = String(a.name || '');
                const nameB = String(b.name || '');
                return isAsc ? nameA.localeCompare(nameB) : nameB.localeCompare(nameA);
            }
            const valA = Number(a[mapSortKey] || 0);
            const valB = Number(b[mapSortKey] || 0);
            if (valA !== valB) {
                return isAsc ? (valA - valB) : (valB - valA);
            }
            const pickDiff = Number(b.picks || 0) - Number(a.picks || 0);
            if (pickDiff !== 0) return pickDiff;
            return String(a.name || '').localeCompare(String(b.name || ''));
        });
        return list;
    }

    function renderMapStatsRows() {
        const tbodyEl = document.getElementById('mapStatsTbody');
        const mobileListEl = document.getElementById('mapStatsMobileList');
        if (!tbodyEl) return;

        const currentMap = heroStatsMapData.find((m) => m.name === activeStatsMapName) || heroStatsMapData[0];
        if (!currentMap) return;

        const sortedHeroes = getSortedMapHeroes(currentMap.heroes || []);
        const totalMatched = sortedHeroes.length;
        const totalPages = Math.ceil(totalMatched / mapStatsPerPage) || 1;
        if (currentMapStatsPage > totalPages) currentMapStatsPage = totalPages;
        if (currentMapStatsPage < 1) currentMapStatsPage = 1;

        const startIdx = (currentMapStatsPage - 1) * mapStatsPerPage;
        const endIdx = startIdx + mapStatsPerPage;
        const pageHeroes = sortedHeroes.slice(startIdx, endIdx);

        const mapStartEl = document.getElementById('mapStatsPageStart');
        const mapEndEl = document.getElementById('mapStatsPageEnd');
        const mapTotalEl = document.getElementById('mapStatsTotalRows');
        if (mapStartEl) mapStartEl.textContent = totalMatched > 0 ? (startIdx + 1) : 0;
        if (mapEndEl) mapEndEl.textContent = Math.min(endIdx, totalMatched);
        if (mapTotalEl) mapTotalEl.textContent = totalMatched;
        renderStatsPaginationButtons('mapStatsPaginationButtons', currentMapStatsPage, totalPages, goToMapStatsPage);

        updateMapSortIcons(mapSortKey, mapSortDir);

        tbodyEl.replaceChildren();
        pageHeroes.forEach((h, i) => {
            const rankNum = startIdx + i + 1;
            const picks = Number(h.picks || 0);
            const bans = Number(h.bans || 0);
            const pres = Number(h.presence || (picks + bans));
            const winRate = Number(h.win_rate || 0);
            const shrunkWr = Number(h.shrunk_win_rate || 0);

            const tr = document.createElement('tr');
            tr.className = 'hover:bg-[#FAF8F8]/90 transition stat-table-row ' + (i % 2 === 1 ? 'bg-[#FCFAFA]/40' : '');

            const tdIdx = document.createElement('td');
            tdIdx.className = 'py-2.5 px-4 text-center font-bold text-gray-400 tabular-nums border-r border-white/[0.06]';
            tdIdx.textContent = String(rankNum);
            tr.appendChild(tdIdx);

            const tdHero = document.createElement('td');
            tdHero.className = 'sticky-hero-col sticky left-0 z-10 py-2.5 px-4 align-middle border-r border-white/[0.06] whitespace-nowrap';
            const heroWrap = document.createElement('div');
            heroWrap.className = 'flex items-center gap-2.5';
            heroWrap.appendChild(createHeroAvatarElement(h.name, h.portrait, 'w-7 h-7'));
            const heroSpan = document.createElement('span');
            heroSpan.className = 'font-extrabold text-white text-xs';
            heroSpan.textContent = h.name || '';
            heroWrap.appendChild(heroSpan);
            tdHero.appendChild(heroWrap);
            tr.appendChild(tdHero);

            const makeRateCell = (countVal, rateVal, textClass) => {
                const td = document.createElement('td');
                td.className = 'py-2.5 px-3 text-center font-mono tabular-nums ' + textClass;
                const mainSpan = document.createElement('span');
                mainSpan.textContent = countVal + 'x ';
                const pctSpan = document.createElement('span');
                pctSpan.className = 'text-[10px] font-bold text-gray-400';
                pctSpan.textContent = '(' + Number(rateVal || 0).toFixed(1) + '%)';
                td.appendChild(mainSpan);
                td.appendChild(pctSpan);
                return td;
            };

            tr.appendChild(makeRateCell(picks, h.pick_rate, 'font-black text-[#18181B]'));
            tr.appendChild(makeRateCell(bans, h.ban_rate, 'font-bold text-rose-700'));
            tr.appendChild(makeRateCell(pres, h.presence_rate, 'font-black text-[#700B1A]'));

            const tdWr = document.createElement('td');
            const wrCls = picks === 0 ? 'text-gray-400' : (winRate >= 55 ? 'text-emerald-700' : (winRate >= 50 ? 'text-gray-700' : 'text-red-600'));
            tdWr.className = 'py-2.5 px-3 text-center font-mono font-black tabular-nums ' + wrCls;
            tdWr.textContent = picks > 0 ? (winRate.toFixed(1) + '%') : '—';
            tr.appendChild(tdWr);

            const tdShrunk = document.createElement('td');
            tdShrunk.className = 'py-2.5 px-4 text-center font-mono font-black text-[#18181B] tabular-nums';
            tdShrunk.textContent = shrunkWr.toFixed(1) + '%';
            tr.appendChild(tdShrunk);

            tbodyEl.appendChild(tr);
        });

        if (mobileListEl) {
            mobileListEl.replaceChildren();
            pageHeroes.forEach((h, i) => {
                const rankNum = startIdx + i + 1;
                const picks = Number(h.picks || 0);
                const bans = Number(h.bans || 0);
                const presRate = Number(h.presence_rate || 0).toFixed(1);
                const winRate = Number(h.win_rate || 0);
                const shrunkWr = Number(h.shrunk_win_rate || 0);

                const card = document.createElement('div');
                card.className = 'bg-[#FAF8F8] border border-[#F3E8E8] rounded-xl p-2.5 flex items-center justify-between gap-2.5';

                const left = document.createElement('div');
                left.className = 'flex items-center gap-2.5 min-w-0';

                const rank = document.createElement('span');
                rank.className = 'text-[10px] font-black text-gray-400 w-5 text-center tabular-nums';
                rank.textContent = String(rankNum);
                left.appendChild(rank);
                left.appendChild(createHeroAvatarElement(h.name, h.portrait, 'w-8 h-8'));

                const meta = document.createElement('div');
                meta.className = 'min-w-0';
                const nm = document.createElement('div');
                nm.className = 'font-black text-xs text-[#18181B] truncate';
                nm.textContent = h.name || '';
                const sub = document.createElement('div');
                sub.className = 'text-[10px] font-bold text-gray-500 tabular-nums';
                sub.textContent = 'Pick ' + picks + 'x • Ban ' + bans + 'x • Pres ' + presRate + '%';
                meta.appendChild(nm);
                meta.appendChild(sub);
                left.appendChild(meta);

                const right = document.createElement('div');
                right.className = 'text-right flex-shrink-0';
                const sr = document.createElement('div');
                sr.className = 'text-xs font-black text-[#700B1A] font-mono tabular-nums';
                sr.textContent = shrunkWr.toFixed(1) + '%';
                const wrSub = document.createElement('div');
                wrSub.className = 'text-[9px] font-bold text-gray-400 tabular-nums';
                wrSub.textContent = 'Shrunk WR (' + (picks > 0 ? winRate.toFixed(1) + '%' : '—') + ')';
                right.appendChild(sr);
                right.appendChild(wrSub);

                card.appendChild(left);
                card.appendChild(right);
                mobileListEl.appendChild(card);
            });
        }
    }

    function renderMapStatsPanel(animateIndicator = false) {
        const selectorEl = document.getElementById('mapStatsSelectorButtons');
        const summaryEl = document.getElementById('mapStatsSummary');
        const tbodyEl = document.getElementById('mapStatsTbody');
        const mobileListEl = document.getElementById('mapStatsMobileList');
        if (!selectorEl || !summaryEl || !tbodyEl) return;

        if (!Array.isArray(heroStatsMapData) || heroStatsMapData.length === 0) {
            selectorEl.replaceChildren();
            summaryEl.replaceChildren();
            const msg = document.createElement('div');
            msg.className = 'text-xs font-bold text-gray-400';
            msg.textContent = 'Belum ada data map aktif di database.';
            summaryEl.appendChild(msg);
            tbodyEl.replaceChildren();
            if (mobileListEl) mobileListEl.replaceChildren();
            return;
        }

        const currentMap = heroStatsMapData.find((m) => m.name === activeStatsMapName) || heroStatsMapData[0];
        activeStatsMapName = currentMap.name;

        const existingBtns = Array.from(selectorEl.querySelectorAll('button[data-map-name]'));
        const needsRebuild = existingBtns.length !== heroStatsMapData.length ||
            existingBtns.some((b, idx) => b.dataset.mapName !== heroStatsMapData[idx].name);

        if (needsRebuild) {
            selectorEl.replaceChildren();
            heroStatsMapData.forEach((m) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.dataset.mapName = m.name;
                btn.addEventListener('click', () => selectStatsMap(m.name));
                btn.appendChild(createMapThumbElement(m.name, 'w-5 h-5 sm:w-6 sm:h-6 rounded-full object-cover'));

                const lbl = document.createElement('span');
                lbl.textContent = m.name;
                btn.appendChild(lbl);

                selectorEl.appendChild(btn);
            });
        }

        Array.from(selectorEl.querySelectorAll('button[data-map-name]')).forEach((btn) => {
            const isSel = btn.dataset.mapName === currentMap.name;
            btn.className = 'relative z-10 pl-1.5 pr-3.5 py-1.5 rounded-full text-xs font-extrabold transition-colors duration-200 cursor-pointer flex items-center gap-1.5 whitespace-nowrap ' +
                (isSel ? 'text-white' : 'text-slate-400 hover:text-slate-200');
            btn.setAttribute('aria-pressed', isSel ? 'true' : 'false');
        });

        positionMapStatsSelectorIndicator(animateIndicator);

        const heroes = Array.isArray(currentMap.heroes) ? currentMap.heroes : [];
        summaryEl.replaceChildren();

        const sumLeft = document.createElement('div');
        sumLeft.className = 'flex items-center gap-3';
        sumLeft.appendChild(createMapThumbElement(currentMap.name, 'w-11 h-11 sm:w-12 sm:h-12 rounded-full object-cover shadow-md'));
        const sumTitle = document.createElement('div');
        sumTitle.className = 'text-base sm:text-lg font-black text-[#18181B]';
        sumTitle.textContent = currentMap.name;
        sumLeft.appendChild(sumTitle);

        const sumRight = document.createElement('div');
        sumRight.className = 'flex items-center gap-2 sm:gap-3 text-xs font-bold';
        const gamePill = document.createElement('span');
        gamePill.className = 'px-3 py-1 rounded-full bg-white border border-[#F3E8E8] text-[#700B1A] font-black tabular-nums';
        gamePill.textContent = Number(currentMap.total_games || 0) + ' Game';
        const heroPill = document.createElement('span');
        heroPill.className = 'px-3 py-1 rounded-full bg-white border border-[#F3E8E8] text-gray-700 font-extrabold tabular-nums';
        heroPill.textContent = heroes.length + ' Hero Tercatat';
        sumRight.appendChild(gamePill);
        sumRight.appendChild(heroPill);

        summaryEl.appendChild(sumLeft);
        summaryEl.appendChild(sumRight);

        renderMapStatsRows();
    }

    document.addEventListener('DOMContentLoaded', function() {
        filterStatsTable();
        positionHeroStatsTabIndicator(false);

        const stageGroup = document.getElementById('heroStatsStageGroup');
        if (stageGroup) {
            stageGroup.querySelectorAll('a[data-stage-pill]').forEach((link) => {
                link.addEventListener('click', function() {
                    const currStage = stageGroup.dataset.activeStage || 'overall';
                    const currPill = stageGroup.querySelector('[data-stage-pill="' + currStage + '"]');
                    if (currPill) {
                        try {
                            sessionStorage.setItem('metascout_stats_prev_stage_rect', JSON.stringify({
                                left: currPill.offsetLeft,
                                width: currPill.offsetWidth
                            }));
                        } catch (e) {}
                    }
                });
            });
        }

        let prevStageRect = null;
        try {
            const rawPrev = sessionStorage.getItem('metascout_stats_prev_stage_rect');
            if (rawPrev) {
                prevStageRect = JSON.parse(rawPrev);
                sessionStorage.removeItem('metascout_stats_prev_stage_rect');
            }
        } catch (e) {}

        if (prevStageRect && typeof prevStageRect.left === 'number' && typeof prevStageRect.width === 'number') {
            positionHeroStatsStageIndicator(false, prevStageRect);
            requestAnimationFrame(() => positionHeroStatsStageIndicator(true));
        } else {
            positionHeroStatsStageIndicator(false);
        }

        if (activeHeroStatsTab === 'maps') {
            switchHeroStatsTab('maps', false);
        }
        window.addEventListener('resize', () => {
            positionHeroStatsTabIndicator(false);
            positionHeroStatsStageIndicator(false);
            positionMapStatsSelectorIndicator(false);
        });
        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(() => {
                positionHeroStatsTabIndicator(false);
                positionHeroStatsStageIndicator(false);
                positionMapStatsSelectorIndicator(false);
            });
        }
    });
</script>
@endpush
@endsection
