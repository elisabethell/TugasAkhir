@extends('layouts.app')

@section('title', 'Dataset Pertandingan - MetaScout: Land of Dawn')

@section('content')
<div class="space-y-6">

    <!-- 1. FLASH NOTIFICATIONS (ADMIN ONLY / SYSTEM) -->
    @if(session('info'))
        <div class="bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 rounded-2xl flex items-center justify-between text-xs font-bold shadow-sm">
            <div class="flex items-center gap-2">
                <span class="text-blue-600 text-base">ℹ</span>
                <span>{{ session('info') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-blue-600 hover:text-blue-900 font-bold">&times;</button>
        </div>
    @endif

    @if(!$dbConnected && !empty($dbErrorMessage))
        <div class="bg-amber-50 border border-amber-200 text-amber-900 px-4 py-3 rounded-2xl flex items-center justify-between text-xs font-medium shadow-sm">
            <div class="flex items-center gap-2">
                <span class="text-amber-600 text-base font-bold">⚠</span>
                <span>
                    <strong>Koneksi Database Belum Terbuka:</strong> Pastikan MySQL di server lokal Anda aktif agar data tersimpan di tabel lokal.
                </span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-amber-600 hover:text-amber-900 font-bold">&times;</button>
        </div>
    @endif

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl flex items-center justify-between text-xs font-bold shadow-sm">
            <div class="flex items-center gap-2">
                <span class="text-emerald-600 text-base">✓</span>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 font-bold">&times;</button>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl flex items-center justify-between text-xs font-bold shadow-sm">
            <div class="flex items-center gap-2">
                <span class="text-rose-600 text-base">⚠</span>
                <span>{{ session('error') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-900 font-bold">&times;</button>
        </div>
    @endif

    <!-- 2. PAGE HEADING & ACTIONS -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">
                <span>DATABASE TURNAMEN</span>
                <span>/</span>
                <span class="text-[#700B1A] font-extrabold">MPL INDONESIA SEASON 18</span>
            </div>
            <h1 data-gsap-words="hero" class="text-2xl sm:text-3xl font-black text-[#18181B] tracking-tight uppercase">
                DATASET PERTANDINGAN MATCH
            </h1>
        </div>

        @if(session('admin_logged_in'))
            <!-- Tombol Khusus Admin: Sinkronisasi Data Liquipedia -->
            <div class="flex items-center gap-2.5 flex-wrap">
                <button type="button" 
                        onclick="openSyncModal()" 
                        data-motion-cta
                        class="bg-[#700B1A] hover:bg-[#550713] text-white text-xs font-bold uppercase tracking-wider px-4 py-2.5 rounded-full shadow-sm flex items-center gap-2 transition-colors cursor-pointer">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    <span>Sinkronisasi Data Liquipedia</span>
                </button>
            </div>
        @endif
    </div>

    <!-- 3. TAB FILTER & DAFTAR MATCH -->
    <div class="card-custom p-4 sm:p-6 space-y-4">
        
        <!-- TOP FILTER: 3 TAB (REGULAR SEASON, PLAYOFFS, ANALITIK HERO PER MAP) -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-[#F3E8E8]">
            <div data-count-scope class="flex items-center gap-2 flex-wrap">
                <button type="button" 
                        id="tabRegular" 
                        onclick="switchStageTab('regular')" 
                        data-motion-cta
                        class="stage-tab-btn px-3.5 sm:px-5 py-2 rounded-full text-xs font-black uppercase tracking-wider transition-colors flex items-center gap-2 cursor-pointer bg-[#700B1A] text-white shadow-sm">
                    <span>REGULAR SEASON</span>
                    <span id="badgeRegular" data-count-int="{{ $regularCount ?? 72 }}" class="bg-white/20 text-white text-[10px] px-2 py-0.5 rounded-full font-bold tabular-nums">
                        {{ $regularCount ?? 72 }}
                    </span>
                </button>
                <button type="button" 
                        id="tabPlayoffs" 
                        onclick="switchStageTab('playoffs')" 
                        data-motion-cta
                        class="stage-tab-btn px-3.5 sm:px-5 py-2 rounded-full text-xs font-black uppercase tracking-wider transition-colors flex items-center gap-2 cursor-pointer bg-[#FAF8F8] text-gray-700 hover:text-[#700B1A] border border-[#F3E8E8]">
                    <span>PLAYOFFS</span>
                    <span id="badgePlayoffs" data-count-int="{{ $playoffsCount ?? 8 }}" class="bg-gray-200 text-gray-700 text-[10px] px-2 py-0.5 rounded-full font-bold tabular-nums">
                        {{ $playoffsCount ?? 8 }}
                    </span>
                </button>
                <button type="button"
                        id="tabMapAnalytics"
                        onclick="switchStageTab('maps')"
                        data-motion-cta
                        class="stage-tab-btn px-3.5 sm:px-5 py-2 rounded-full text-xs font-black uppercase tracking-wider transition-colors flex items-center gap-2 cursor-pointer bg-[#FAF8F8] text-gray-700 hover:text-[#700B1A] border border-[#F3E8E8]">
                    <span>ANALITIK HERO PER MAP</span>
                    <span id="badgeMapAnalytics" class="bg-gray-200 text-gray-700 text-[10px] px-2 py-0.5 rounded-full font-bold tabular-nums">
                        {{ count($mapAnalytics ?? []) }}
                    </span>
                </button>
            </div>
        </div>

        <div id="matchesListSection" class="space-y-4">

        <!-- MOBILE MATCH CARDS (< 768px) -->
        <div class="md:hidden space-y-2.5" id="mobileMatchList">
            @forelse($matches as $match)
                @php
                    $isPlayoff = stripos($match->stage_name, 'playoff') !== false || stripos($match->stage_name, 'final') !== false;
                    $stageType = $isPlayoff ? 'playoffs' : 'regular';
                    $team1Logo = getTeamLogo($match->team_1_name);
                    $team2Logo = getTeamLogo($match->team_2_name);
                    $t1Win = $match->team_1_score > $match->team_2_score;
                    $t2Win = $match->team_2_score > $match->team_1_score;
                @endphp
                <div onclick="showMatchModal({{ $match->id }})"
                     class="mobile-match-card bg-white hover:bg-[#FAF8F8] border border-[#F3E8E8] hover:border-[#700B1A]/35 rounded-2xl p-3 space-y-2.5 shadow-2xs transition cursor-pointer overflow-hidden"
                     data-stage="{{ $stageType }}"
                     data-raw-stage="{{ strtolower($match->stage_name) }}"
                     data-search="{{ strtolower($match->team_1_name . ' ' . $match->team_2_name . ' ' . $match->formatted_stage_name) }}">
                    <div class="flex items-center justify-between gap-2 pb-2 border-b border-[#F3E8E8]">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[9.5px] font-black uppercase truncate max-w-[60%] {{ $isPlayoff ? 'bg-[#FCECEE] text-[#700B1A] border border-[#F8B4BD]' : 'bg-[#FAF8F8] text-gray-700 border border-[#E5E7EB]' }}">
                            {{ $match->formatted_stage_name }}
                        </span>
                        <div class="flex items-center gap-1.5 flex-shrink-0">
                            <span class="text-[10.5px] font-bold text-gray-500">
                                {{ $match->simple_date ?: 'Date TBA' }}
                            </span>
                            <span class="w-5 h-5 rounded-full bg-[#FAF8F8] text-gray-500 border border-[#E5E7EB] inline-flex items-center justify-center" title="Detail Pertandingan">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-[minmax(0,1fr)_auto_minmax(0,1fr)] items-center gap-2">
                        <div class="flex items-center gap-2 min-w-0">
                            @if($team1Logo)
                                <img src="{{ $team1Logo }}" alt="{{ $match->team_1_name }}" class="w-7 h-7 object-contain flex-shrink-0" onerror="this.style.display='none';">
                            @endif
                            <div class="min-w-0">
                                <span class="text-xs leading-tight block line-clamp-2 {{ $t1Win ? 'font-black text-[#18181B]' : 'font-semibold text-gray-500' }}">
                                    {{ $match->team_1_name }}
                                </span>
                            </div>
                        </div>

                        <div class="text-center flex-shrink-0 px-1">
                            <span class="inline-flex items-center justify-center bg-[#FAF8F8] border border-[#E5E7EB] text-[#18181B] font-mono font-black px-2.5 py-1 rounded-xl text-xs shadow-2xs tracking-wider">
                                {{ $match->team_1_score }} : {{ $match->team_2_score }}
                            </span>
                            <div class="text-[8.5px] font-extrabold text-gray-400 mt-0.5 uppercase tracking-wider">
                                {{ strtoupper($match->best_of ?: 'Bo3') }}
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-2 min-w-0 text-right">
                            <div class="min-w-0">
                                <span class="text-xs leading-tight block line-clamp-2 {{ $t2Win ? 'font-black text-[#18181B]' : 'font-semibold text-gray-500' }}">
                                    {{ $match->team_2_name }}
                                </span>
                            </div>
                            @if($team2Logo)
                                <img src="{{ $team2Logo }}" alt="{{ $match->team_2_name }}" class="w-7 h-7 object-contain flex-shrink-0" onerror="this.style.display='none';">
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="py-8 text-center text-gray-400 text-sm font-bold">
                    Belum ada seri pertandingan di database.
                </div>
            @endforelse
        </div>

        <!-- TABEL LIST BERSIH MATCH (DESKTOP / TABLET) -->
        <div class="hidden md:block overflow-x-auto rounded-xl border border-[#F3E8E8] shadow-2xs">
            <table class="w-full text-left border-collapse min-w-[680px]" id="datasetTable">
                <thead class="bg-[#FAF8F8] border-b border-[#F3E8E8] select-none">
                    <tr class="text-[10px] font-black uppercase tracking-wider text-gray-400">
                        <th class="py-3 px-4 w-44">STAGE / TANGGAL</th>
                        <th class="py-3 px-3 text-right">TIM 1</th>
                        <th class="py-3 px-3 text-center w-28">SKOR</th>
                        <th class="py-3 px-3 text-left">TIM 2</th>
                        <th class="py-3 px-4 w-20 text-center">DETAIL</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-xs">
                    @forelse($matches as $match)
                        @php
                            $isPlayoff = stripos($match->stage_name, 'playoff') !== false || stripos($match->stage_name, 'final') !== false;
                            $stageType = $isPlayoff ? 'playoffs' : 'regular';
                            $team1Logo = getTeamLogo($match->team_1_name);
                            $team2Logo = getTeamLogo($match->team_2_name);
                        @endphp
                        <tr class="match-row hover:bg-[#FAF8F8]/80 transition group"
                            data-stage="{{ $stageType }}"
                            data-raw-stage="{{ strtolower($match->stage_name) }}"
                            data-search="{{ strtolower($match->team_1_name . ' ' . $match->team_2_name . ' ' . $match->formatted_stage_name) }}">
                            
                            <!-- 1. Stage / Tanggal -->
                            <td class="py-3 px-4 whitespace-nowrap">
                                <div>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-extrabold uppercase {{ $isPlayoff ? 'bg-[#FCECEE] text-[#700B1A] border border-[#F8B4BD]' : 'bg-[#F4F4F5] text-gray-700 border border-gray-200' }}">
                                        {{ $match->formatted_stage_name }}
                                    </span>
                                </div>
                                <div class="text-xs font-bold text-gray-800 mt-1">
                                    {{ $match->simple_date ?: 'Date TBA' }}
                                </div>
                                <div class="text-[10px] font-mono text-gray-400">
                                    {{ $match->simple_time ?: '-' }}
                                </div>
                            </td>

                            <!-- 2. Logo & Nama Tim 1 (Right Aligned) -->
                            <td class="py-3 px-3">
                                <div class="flex items-center justify-end gap-2.5">
                                    <span class="font-black text-xs sm:text-sm text-right whitespace-nowrap {{ $match->team_1_score > $match->team_2_score ? 'text-[#18181B]' : 'text-gray-500 font-bold' }}">
                                        {{ $match->team_1_name }}
                                    </span>
                                    @if($team1Logo)
                                        <img src="{{ $team1Logo }}" 
                                             alt="{{ $match->team_1_name }}" 
                                             class="w-7 h-7 object-contain flex-shrink-0"
                                             onerror="this.style.display='none';">
                                    @endif
                                </div>
                            </td>

                            <!-- 3. Skor (Contoh: 3 : 1) -->
                            <td class="py-3 px-3 text-center whitespace-nowrap">
                                <span class="inline-flex items-center justify-center bg-[#FAF8F8] border border-[#E5E7EB] text-[#18181B] font-mono font-black px-3 py-1 rounded-md text-xs sm:text-sm shadow-2xs tracking-wider">
                                    {{ $match->team_1_score }} : {{ $match->team_2_score }}
                                </span>
                                <div class="text-[10px] font-bold text-gray-400 mt-0.5 uppercase tracking-wider">
                                    {{ strtoupper($match->best_of ?: 'Bo3') }}
                                </div>
                            </td>

                            <!-- 4. Logo & Nama Tim 2 (Left Aligned) -->
                            <td class="py-3 px-3">
                                <div class="flex items-center justify-start gap-2.5">
                                    @if($team2Logo)
                                        <img src="{{ $team2Logo }}" 
                                             alt="{{ $match->team_2_name }}" 
                                             class="w-7 h-7 object-contain flex-shrink-0"
                                             onerror="this.style.display='none';">
                                    @endif
                                    <span class="font-black text-xs sm:text-sm text-left whitespace-nowrap {{ $match->team_2_score > $match->team_1_score ? 'text-[#18181B]' : 'text-gray-500 font-bold' }}">
                                        {{ $match->team_2_name }}
                                    </span>
                                </div>
                            </td>

                            <!-- 5. Tombol Detail (Ikon i) -->
                            <td class="py-3 px-4 text-center whitespace-nowrap">
                                <button type="button" 
                                        onclick="showMatchModal({{ $match->id }})" 
                                        class="w-8 h-8 rounded-full bg-[#FAF8F8] hover:bg-[#700B1A] text-gray-600 hover:text-white border border-[#E5E7EB] hover:border-[#700B1A] inline-flex items-center justify-center transition shadow-2xs cursor-pointer group"
                                        title="Detail Pertandingan">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" y1="16" x2="12" y2="12"></line>
                                        <line x1="12" y1="8" x2="12.01" y2="8"></line>
                                    </svg>
                                </button>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-gray-400">
                                <p class="text-sm font-bold">Belum ada seri pertandingan di database.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- PAGINATION FOOTER BAR -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-4 border-t border-[#F3E8E8] text-xs">
            <div class="flex items-center gap-2.5 flex-wrap">
                <div class="flex items-center gap-2 flex-shrink-0">
                    <span class="text-gray-500 font-bold text-xs whitespace-nowrap">Tampilkan:</span>
                    <select id="datasetPerPageSelect" onchange="changeDatasetPerPage(this.value)" class="bg-[#FAF8F8] border border-[#E5E7EB] rounded-lg px-2.5 py-1 text-xs font-extrabold text-[#18181B] focus:outline-none focus:border-[#700B1A] transition cursor-pointer shadow-2xs">
                        <option value="10" selected>10</option>
                        <option value="20">20</option>
                        <option value="50">50</option>
                        <option value="all">Semua</option>
                    </select>
                </div>
                <span class="text-gray-300 font-light select-none hidden sm:inline">|</span>
                <div class="text-gray-600 font-medium text-xs whitespace-nowrap" id="datasetPaginationInfo">
                    Menampilkan <span class="font-extrabold text-[#700B1A]" id="dsPageStart">1</span> - <span class="font-extrabold text-[#700B1A]" id="dsPageEnd">10</span> dari <span class="font-extrabold text-[#18181B]" id="dsTotalRows">0</span> data match
                </div>
            </div>

            <!-- Page Buttons (Prev, 1, 2, 3..., Next) -->
            <div class="flex items-center gap-1.5 flex-wrap" id="datasetPaginationButtons">
                <!-- Dynamically generated via JS -->
            </div>
        </div>
        </div><!-- end #matchesListSection -->

        <!-- PANEL ANALITIK HERO PER MAP (DINAMIS DARI MATCH_GAMES) -->
        <div id="mapAnalyticsPanel" class="hidden space-y-4">
            <div class="flex items-center gap-2 flex-wrap" id="mapSelectorButtons">
                <!-- Populated via JS -->
            </div>

            <div id="mapAnalyticsSummary" class="bg-[#FAF8F8] border border-[#F3E8E8] rounded-2xl p-3.5 sm:p-4 flex items-center justify-between flex-wrap gap-2">
                <!-- Populated via JS -->
            </div>

            <!-- Distribusi Role Gold Lane & EXP Lane Dinamis -->
            <div id="mapRoleDistributions" class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <!-- Populated via JS -->
            </div>

            <!-- Mobile Cards View (< 768px) -->
            <div class="md:hidden space-y-2" id="mapAnalyticsMobileList">
                <!-- Populated via JS -->
            </div>

            <!-- Desktop Table View (>= 768px) -->
            <div class="hidden md:block overflow-x-auto rounded-xl border border-[#F3E8E8] shadow-2xs">
                <table class="w-full text-left border-collapse text-xs" id="mapAnalyticsTable">
                    <thead class="bg-[#FAF8F8] border-b border-[#F3E8E8] text-[10px] font-black uppercase tracking-wider text-gray-500">
                        <tr>
                            <th class="py-3 px-4 w-12 text-center">#</th>
                            <th class="py-3 px-4">HERO</th>
                            <th class="py-3 px-3 text-center">PICK</th>
                            <th class="py-3 px-3 text-center">BAN</th>
                            <th class="py-3 px-3 text-center">PRESENCE</th>
                            <th class="py-3 px-3 text-center">WIN RATE</th>
                            <th class="py-3 px-4 text-center">SHRUNK WR (m=5)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F3E8E8]" id="mapAnalyticsTbody">
                        <!-- Populated via JS -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- ========================================================================= -->
<!-- 5. MODAL CARD DETAIL PERTANDINGAN (SESUAI REQUEST USER)                    -->
<!-- ========================================================================= -->
<div id="liquipediaMatchModal" 
     data-lenis-prevent
     class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-black/60 backdrop-blur-xs hidden transition-opacity"
     onclick="closeMatchModalOnBackdrop(event)">
    
    <div id="liquipediaMatchModalCard"
         data-lenis-prevent
         class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto overscroll-contain border border-[#E5E7EB] relative animate-in fade-in zoom-in-95 duration-150">
        
        <!-- Close Button Top Right -->
        <button type="button" 
                onclick="closeMatchModal()" 
                class="absolute top-3 right-3 w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-600 hover:text-gray-900 flex items-center justify-center font-black text-sm z-20 transition cursor-pointer">
            ✕
        </button>

        <!-- Modal Dynamic Container -->
        <div id="modalContentInner" class="p-4 sm:p-6 space-y-4">
            <!-- Diisi secara dinamis via JS -->
        </div>

    </div>
</div>

<!-- ========================================================================= -->
<!-- 6. MODAL SINKRONISASI API LIQUIPEDIA (ADMIN ONLY)                          -->
<!-- ========================================================================= -->
@if(session('admin_logged_in'))
<div id="syncConfigModal" 
     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs hidden">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 border border-[#E5E7EB] space-y-4">
        <div class="flex items-center justify-between pb-2 border-b border-gray-100">
            <h3 class="text-sm font-black uppercase text-[#18181B] tracking-wider flex items-center gap-2">
                <span>🔄</span>
                <span>Sinkronisasi Liquipedia DB API v3</span>
            </h3>
            <button type="button" onclick="closeSyncModal()" class="text-gray-400 hover:text-gray-600 font-bold">&times;</button>
        </div>

        <p class="text-xs text-gray-500">
            Sistem akan melakukan request terukur ke endpoint <code>GET /match</code> pada wiki <code>mobilelegends</code>, lalu menyimpan seluruh detail seri & game individual ke database MySQL lokal.
        </p>

        <form action="{{ route('admin.datasets.sync') }}" method="POST" class="space-y-3" onsubmit="submitSyncForm(this)">
            @csrf
            <div>
                <label class="block text-[11px] font-bold text-gray-700 uppercase mb-1">
                    Nama Halaman Turnamen (Pagename):
                </label>
                <input type="text" 
                       name="pagename" 
                       value="MPL/Indonesia/Season_18" 
                       required
                       class="w-full bg-[#FAF8F8] border border-[#F3E8E8] rounded-xl px-3 py-2 text-xs font-semibold text-[#18181B] focus:outline-none focus:border-[#700B1A]">
            </div>

            <div>
                <label class="block text-[11px] font-bold text-gray-700 uppercase mb-1">
                    Batas Maksimal Record (Limit):
                </label>
                <input type="number" 
                       name="limit" 
                       value="200" 
                       min="1" 
                       max="1000" 
                       required
                       class="w-full bg-[#FAF8F8] border border-[#F3E8E8] rounded-xl px-3 py-2 text-xs font-semibold text-[#18181B] focus:outline-none focus:border-[#700B1A]">
            </div>

            <div class="pt-2 flex items-center justify-end gap-2">
                <button type="button" 
                        onclick="closeSyncModal()" 
                        class="px-4 py-2 rounded-full text-xs font-bold text-gray-600 bg-gray-100 hover:bg-gray-200 transition cursor-pointer">
                    Batal
                </button>
                <button type="submit" 
                        id="btnSubmitSync"
                        class="px-5 py-2 rounded-full text-xs font-bold text-white bg-[#700B1A] hover:bg-[#550713] transition shadow-sm flex items-center gap-1.5 cursor-pointer">
                    <span>Mulai Sinkronkan</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endif

@push('scripts')
<script>
    // Master data matches, dictionary foto hero resmi, dan analitik per map
    const matchesData = @json($matches);
    const heroPortraitsMap = @json($heroPortraitsMap ?? []);
    const mapAnalyticsData = @json($mapAnalytics ?? []);

    // State Pagination & Filter
    let currentStage = '{{ $activeStage ?? "regular" }}';
    let currentDatasetPage = 1;
    let datasetPerPage = 10;
    let isBansVisible = false;
    let activeMapName = mapAnalyticsData.length > 0 ? mapAnalyticsData[0].name : '';

    /**
     * Switch Stage Tab (Regular Season vs Playoffs vs Analitik Map)
     */
    function switchStageTab(stage) {
        currentStage = stage;

        const btnRegular = document.getElementById('tabRegular');
        const btnPlayoffs = document.getElementById('tabPlayoffs');
        const btnMaps = document.getElementById('tabMapAnalytics');
        const badgeRegular = document.getElementById('badgeRegular');
        const badgePlayoffs = document.getElementById('badgePlayoffs');
        const badgeMaps = document.getElementById('badgeMapAnalytics');
        const matchesSection = document.getElementById('matchesListSection');
        const mapPanel = document.getElementById('mapAnalyticsPanel');

        const inactiveBtn = 'stage-tab-btn px-3.5 sm:px-5 py-2 rounded-full text-xs font-black uppercase tracking-wider transition flex items-center gap-2 cursor-pointer bg-[#FAF8F8] text-gray-700 hover:text-[#700B1A] border border-[#F3E8E8]';
        const activeBtn = 'stage-tab-btn px-3.5 sm:px-5 py-2 rounded-full text-xs font-black uppercase tracking-wider transition flex items-center gap-2 cursor-pointer bg-[#700B1A] text-white shadow-sm';
        const inactiveBadge = 'bg-gray-200 text-gray-700 text-[10px] px-2 py-0.5 rounded-full font-bold tabular-nums';
        const activeBadge = 'bg-white/20 text-white text-[10px] px-2 py-0.5 rounded-full font-bold tabular-nums';

        if (btnRegular) btnRegular.className = stage === 'regular' ? activeBtn : inactiveBtn;
        if (btnPlayoffs) btnPlayoffs.className = stage === 'playoffs' ? activeBtn : inactiveBtn;
        if (btnMaps) btnMaps.className = stage === 'maps' ? activeBtn : inactiveBtn;

        if (badgeRegular) badgeRegular.className = stage === 'regular' ? activeBadge : inactiveBadge;
        if (badgePlayoffs) badgePlayoffs.className = stage === 'playoffs' ? activeBadge : inactiveBadge;
        if (badgeMaps) badgeMaps.className = stage === 'maps' ? activeBadge : inactiveBadge;

        if (stage === 'maps') {
            if (matchesSection) matchesSection.classList.add('hidden');
            if (mapPanel) mapPanel.classList.remove('hidden');
            renderMapAnalyticsPanel();
        } else {
            if (mapPanel) mapPanel.classList.add('hidden');
            if (matchesSection) matchesSection.classList.remove('hidden');
            filterTable();
        }
    }

    function selectAnalyticsMap(mapName) {
        activeMapName = mapName;
        renderMapAnalyticsPanel();
    }

    function getDatasetMapImageUrl(mapName) {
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

    function renderDatasetMapThumb(mapName, cls = 'w-5 h-5 rounded object-cover') {
        const imgUrl = getDatasetMapImageUrl(mapName);
        if (imgUrl) {
            return `<img src="${escHtml(imgUrl)}" alt="${escHtml(mapName)}" class="${cls} border border-[#E5E7EB] flex-shrink-0">`;
        }
        return `<span class="${cls} bg-[#18181B] text-white inline-flex items-center justify-center flex-shrink-0 border border-gray-700" title="Standard Map">
            <svg class="w-3 h-3 text-rose-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
        </span>`;
    }

    function renderMapAnalyticsPanel() {
        const selectorEl = document.getElementById('mapSelectorButtons');
        const summaryEl = document.getElementById('mapAnalyticsSummary');
        const rolesEl = document.getElementById('mapRoleDistributions');
        const tbodyEl = document.getElementById('mapAnalyticsTbody');
        const mobileListEl = document.getElementById('mapAnalyticsMobileList');
        if (!selectorEl || !summaryEl || !tbodyEl) return;

        if (!Array.isArray(mapAnalyticsData) || mapAnalyticsData.length === 0) {
            selectorEl.innerHTML = '';
            summaryEl.innerHTML = '<div class="text-xs font-bold text-gray-400">Belum ada data map aktif di database.</div>';
            if (rolesEl) rolesEl.innerHTML = '';
            tbodyEl.innerHTML = '';
            if (mobileListEl) mobileListEl.innerHTML = '';
            return;
        }

        const currentMap = mapAnalyticsData.find(m => m.name === activeMapName) || mapAnalyticsData[0];
        activeMapName = currentMap.name;

        selectorEl.innerHTML = mapAnalyticsData.map(m => {
            const isSel = m.name === currentMap.name;
            const mapThumb = renderDatasetMapThumb(m.name, 'w-5 h-5 rounded-md object-cover');
            return `
                <button type="button"
                        onclick="selectAnalyticsMap('${escHtml(m.name).replace(/'/g, "\\'")}')"
                        class="pl-1.5 pr-3 py-1 rounded-full text-xs font-extrabold transition cursor-pointer flex items-center gap-1.5 ${isSel ? 'bg-[#700B1A] text-white shadow-sm' : 'bg-[#FAF8F8] text-gray-700 border border-[#F3E8E8] hover:text-[#700B1A]'}">
                    ${mapThumb}
                    <span>${escHtml(m.name)}</span>
                    <span class="text-[10px] px-1.5 py-0.2 rounded-full ${isSel ? 'bg-white/20 text-white' : 'bg-gray-200 text-gray-700'} tabular-nums">${Number(m.total_games)}</span>
                </button>
            `;
        }).join('');

        const heroes = Array.isArray(currentMap.heroes) ? currentMap.heroes : [];
        const featuredThumb = renderDatasetMapThumb(currentMap.name, 'w-16 h-11 rounded-xl object-cover shadow-2xs');
        summaryEl.innerHTML = `
            <div class="flex items-center gap-3">
                ${featuredThumb}
                <div>
                    <div class="text-[10px] font-black uppercase tracking-wider text-gray-400">STATISTIK META MAP AKTIF (MPL ID S18)</div>
                    <div class="text-base font-black text-[#18181B]">${escHtml(currentMap.name)}</div>
                </div>
            </div>
            <div class="flex items-center gap-2 sm:gap-3 text-xs font-bold">
                <span class="px-3 py-1 rounded-full bg-white border border-[#F3E8E8] text-[#700B1A] font-black tabular-nums">${Number(currentMap.total_games)} Game</span>
                <span class="px-3 py-1 rounded-full bg-white border border-[#F3E8E8] text-gray-700 font-extrabold tabular-nums">${heroes.length} Hero Tercatat</span>
            </div>
        `;

        if (rolesEl) {
            const buildRoleCard = (title, accentCls, items) => {
                const rows = Array.isArray(items) ? items : [];
                if (rows.length === 0) {
                    return `<div class="bg-[#FAF8F8] border border-[#F3E8E8] rounded-2xl p-3.5 text-xs text-gray-400">Belum ada data role ${escHtml(title)}.</div>`;
                }
                const barColors = {
                    'Marksman': 'bg-amber-500',
                    'Fighter': 'bg-[#700B1A]',
                    'Tank': 'bg-sky-600',
                    'Mage': 'bg-purple-600',
                    'Assassin': 'bg-rose-500',
                    'Support': 'bg-emerald-600',
                };
                const itemsHtml = rows.slice(0, 4).map(r => {
                    const barClr = barColors[r.role] || 'bg-gray-500';
                    return `
                        <div class="space-y-1">
                            <div class="flex items-center justify-between text-[11px] font-bold">
                                <span class="text-[#18181B] font-black">${escHtml(r.role)}</span>
                                <span class="font-mono text-gray-600 tabular-nums">${Number(r.pct).toFixed(1)}% <span class="text-gray-400">(${Number(r.picks)}x • WR ${Number(r.win_rate).toFixed(1)}%)</span></span>
                            </div>
                            <div class="w-full h-1.5 rounded-full bg-gray-200 overflow-hidden">
                                <div class="${barClr} h-full rounded-full" style="width: ${Math.min(100, Number(r.pct))}%"></div>
                            </div>
                        </div>
                    `;
                }).join('');
                return `
                    <div class="bg-[#FAF8F8] border border-[#F3E8E8] rounded-2xl p-3.5 space-y-2.5">
                        <div class="flex items-center justify-between">
                            <span class="text-[10.5px] font-black uppercase tracking-wider ${accentCls}">${escHtml(title)}</span>
                            <span class="text-[9.5px] font-bold text-gray-400 uppercase">Pergeseran Meta Map</span>
                        </div>
                        <div class="space-y-2">
                            ${itemsHtml}
                        </div>
                    </div>
                `;
            };
            rolesEl.innerHTML =
                buildRoleCard('Distribusi Role Gold Lane', 'text-amber-700', currentMap.gold_lane_roles) +
                buildRoleCard('Distribusi Role EXP Lane', 'text-[#700B1A]', currentMap.exp_lane_roles);
        }

        const topHeroes = heroes.slice(0, 25);
        tbodyEl.innerHTML = topHeroes.map((h, i) => {
            const portraitSafe = safeModalImgSrc(resolveHeroImg(h.name, h.portrait), '');
            const hNameSafe = escHtml(h.name);
            const picks = Number(h.picks || 0);
            const bans = Number(h.bans || 0);
            const pres = Number(h.presence || (picks + bans));
            const presRate = Number(h.presence_rate || 0).toFixed(1);
            const wrText = picks > 0 ? `${Number(h.win_rate).toFixed(1)}%` : '—';
            const wrCls = picks === 0 ? 'text-gray-400' : (Number(h.win_rate) >= 55 ? 'text-emerald-700' : (Number(h.win_rate) >= 50 ? 'text-gray-700' : 'text-red-600'));
            return `
                <tr class="hover:bg-[#FAF8F8]/80 transition">
                    <td class="py-2.5 px-4 text-center font-bold text-gray-400 tabular-nums">${i + 1}</td>
                    <td class="py-2.5 px-4">
                        <div class="flex items-center gap-2.5">
                            <img src="${portraitSafe}" alt="${hNameSafe}" data-hero-name="${hNameSafe}" class="w-7 h-7 rounded-full object-cover border border-[#F3E8E8]" onerror="onModalHeroImgError(this)">
                            <span class="font-extrabold text-[#18181B]">${hNameSafe}</span>
                        </div>
                    </td>
                    <td class="py-2.5 px-3 text-center font-mono font-black text-[#18181B] tabular-nums">${picks}x <span class="text-[10px] font-bold text-gray-400">(${Number(h.pick_rate || 0).toFixed(1)}%)</span></td>
                    <td class="py-2.5 px-3 text-center font-mono font-bold text-rose-700 tabular-nums">${bans}x <span class="text-[10px] font-bold text-gray-400">(${Number(h.ban_rate || 0).toFixed(1)}%)</span></td>
                    <td class="py-2.5 px-3 text-center font-mono font-black text-[#700B1A] tabular-nums">${pres}x <span class="text-[10px] font-bold text-gray-500">(${presRate}%)</span></td>
                    <td class="py-2.5 px-3 text-center font-mono font-black ${wrCls} tabular-nums">${wrText}</td>
                    <td class="py-2.5 px-4 text-center font-mono font-black text-[#18181B] tabular-nums">${Number(h.shrunk_win_rate).toFixed(1)}%</td>
                </tr>
            `;
        }).join('');

        if (mobileListEl) {
            mobileListEl.innerHTML = topHeroes.map((h, i) => {
                const portraitSafe = safeModalImgSrc(resolveHeroImg(h.name, h.portrait), '');
                const hNameSafe = escHtml(h.name);
                const picks = Number(h.picks || 0);
                const bans = Number(h.bans || 0);
                const presRate = Number(h.presence_rate || 0).toFixed(1);
                return `
                    <div class="bg-[#FAF8F8] border border-[#F3E8E8] rounded-xl p-2.5 flex items-center justify-between gap-2.5">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <span class="text-[10px] font-black text-gray-400 w-4 text-center tabular-nums">${i + 1}</span>
                            <img src="${portraitSafe}" alt="${hNameSafe}" data-hero-name="${hNameSafe}" class="w-8 h-8 rounded-full object-cover border border-[#F3E8E8] flex-shrink-0" onerror="onModalHeroImgError(this)">
                            <div class="min-w-0">
                                <div class="font-black text-xs text-[#18181B] truncate">${hNameSafe}</div>
                                <div class="text-[10px] font-bold text-gray-500">Pick ${picks}x • Ban ${bans}x • Pres ${presRate}%</div>
                            </div>
                        </div>
                        <div class="text-right flex-shrink-0">
                            <div class="text-xs font-black text-[#700B1A] font-mono tabular-nums">${Number(h.shrunk_win_rate).toFixed(1)}%</div>
                            <div class="text-[9px] font-bold text-gray-400">Shrunk WR (${picks > 0 ? Number(h.win_rate).toFixed(1) + '%' : '—'})</div>
                        </div>
                    </div>
                `;
            }).join('');
        }
    }

    function filterTable() {
        document.querySelectorAll('.match-row, .mobile-match-card').forEach(row => {
            const rowStage = row.getAttribute('data-stage') || 'regular';
            const matchStage = (currentStage === 'all') || (rowStage === currentStage);

            row.dataset.matched = matchStage ? 'true' : 'false';
        });

        currentDatasetPage = 1;
        updatePagination();
    }

    function changeDatasetPerPage(val) {
        datasetPerPage = val === 'all' ? 999999 : parseInt(val);
        currentDatasetPage = 1;
        updatePagination();
    }

    function goToDatasetPage(page) {
        currentDatasetPage = page;
        updatePagination();
        const targetEl = window.innerWidth < 768
            ? document.getElementById('mobileMatchList')
            : document.getElementById('datasetTable');
        if (targetEl) {
            targetEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    }

    function updatePagination() {
        const allRows = Array.from(document.querySelectorAll('.match-row'));
        const allMobileCards = Array.from(document.querySelectorAll('.mobile-match-card'));
        const matchedRows = allRows.filter(r => r.dataset.matched !== 'false');
        const matchedMobile = allMobileCards.filter(r => r.dataset.matched !== 'false');
        const totalMatched = matchedRows.length;
        const totalPages = Math.ceil(totalMatched / datasetPerPage) || 1;

        if (currentDatasetPage > totalPages) currentDatasetPage = totalPages;
        if (currentDatasetPage < 1) currentDatasetPage = 1;

        const startIdx = (currentDatasetPage - 1) * datasetPerPage;
        const endIdx = startIdx + datasetPerPage;

        allRows.forEach(r => r.style.display = 'none');
        matchedRows.slice(startIdx, endIdx).forEach(r => r.style.display = '');

        allMobileCards.forEach(c => c.style.display = 'none');
        matchedMobile.slice(startIdx, endIdx).forEach(c => c.style.display = '');

        // Update Info Text
        const startElem = document.getElementById('dsPageStart');
        const endElem = document.getElementById('dsPageEnd');
        const totalElem = document.getElementById('dsTotalRows');
        if (startElem) startElem.textContent = totalMatched > 0 ? (startIdx + 1) : 0;
        if (endElem) endElem.textContent = Math.min(endIdx, totalMatched);
        if (totalElem) totalElem.textContent = totalMatched;

        // Render Pagination Buttons
        const container = document.getElementById('datasetPaginationButtons');
        if (!container) return;
        container.innerHTML = '';

        if (totalPages <= 1) return;

        // Prev Button
        const prevBtn = document.createElement('button');
        prevBtn.type = 'button';
        prevBtn.disabled = currentDatasetPage === 1;
        prevBtn.className = `px-3 py-1 rounded-full text-xs font-bold border transition ${
            currentDatasetPage === 1 
                ? 'bg-gray-100 text-gray-300 border-gray-200 cursor-not-allowed' 
                : 'bg-white hover:bg-[#FAF8F8] text-gray-700 border-[#F3E8E8] hover:text-[#700B1A] cursor-pointer shadow-2xs'
        }`;
        prevBtn.innerHTML = '&larr; Prev';
        prevBtn.onclick = () => goToDatasetPage(currentDatasetPage - 1);
        container.appendChild(prevBtn);

        // Numbered Pages
        for (let p = 1; p <= totalPages; p++) {
            if (p === 1 || p === totalPages || (p >= currentDatasetPage - 1 && p <= currentDatasetPage + 1)) {
                const pageBtn = document.createElement('button');
                pageBtn.type = 'button';
                pageBtn.className = `w-7 h-7 rounded-full text-xs font-extrabold flex items-center justify-center transition ${
                    p === currentDatasetPage 
                        ? 'bg-[#700B1A] text-white shadow-sm' 
                        : 'bg-white hover:bg-[#FAF8F8] text-gray-700 border border-[#F3E8E8] hover:text-[#700B1A] cursor-pointer'
                }`;
                pageBtn.textContent = p;
                pageBtn.onclick = () => goToDatasetPage(p);
                container.appendChild(pageBtn);
            } else if (p === currentDatasetPage - 2 || p === currentDatasetPage + 2) {
                const dots = document.createElement('span');
                dots.className = 'text-gray-400 px-1 font-bold text-xs';
                dots.textContent = '...';
                container.appendChild(dots);
            }
        }

        // Next Button
        const nextBtn = document.createElement('button');
        nextBtn.type = 'button';
        nextBtn.disabled = currentDatasetPage === totalPages;
        nextBtn.className = `px-3 py-1 rounded-full text-xs font-bold border transition ${
            currentDatasetPage === totalPages 
                ? 'bg-gray-100 text-gray-300 border-gray-200 cursor-not-allowed' 
                : 'bg-white hover:bg-[#FAF8F8] text-gray-700 border-[#F3E8E8] hover:text-[#700B1A] cursor-pointer shadow-2xs'
        }`;
        nextBtn.innerHTML = 'Next &rarr;';
        nextBtn.onclick = () => goToDatasetPage(currentDatasetPage + 1);
        container.appendChild(nextBtn);
    }

    // Modal Helpers
    function openSyncModal() {
        const modal = document.getElementById('syncConfigModal');
        if (modal) modal.classList.remove('hidden');
    }

    function closeSyncModal() {
        const modal = document.getElementById('syncConfigModal');
        if (modal) modal.classList.add('hidden');
    }

    function submitSyncForm(form) {
        const btn = document.getElementById('btnSubmitSync');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = `<span class="animate-spin inline-block mr-1">↻</span> Menyinkronkan...`;
        }
    }

    function closeMatchModalOnBackdrop(e) {
        if (e.target.id === 'liquipediaMatchModal') {
            closeMatchModal();
        }
    }

    function closeMatchModal() {
        document.getElementById('liquipediaMatchModal').classList.add('hidden');
        document.body.style.overflow = '';
        if (window.__metaScoutLenis) window.__metaScoutLenis.start();
    }

    // Toggle Bans Visibility di dalam modal
    function toggleBansVisibility() {
        isBansVisible = !isBansVisible;
        const container = document.getElementById('modalBansContainer');
        const btnText = document.getElementById('btnToggleBansText');
        const btnIcon = document.getElementById('btnToggleBansIcon');
        
        if (container) {
            container.style.display = isBansVisible ? 'block' : 'none';
            if (isBansVisible) {
                requestAnimationFrame(() => {
                    container.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                });
            }
        }
        if (btnText) {
            btnText.textContent = isBansVisible ? 'Hide Bans' : 'Show Bans';
        }
        if (btnIcon) {
            btnIcon.textContent = isBansVisible ? '🙈' : '👁️';
        }
    }

    /**
     * Resolusi logo tim resmi dari public/images/teams/*.png
     */
    function getTeamLogoJS(teamName) {
        if (!teamName) return '';
        const clean = teamName.toLowerCase().replace(/[[\]_]/g, ' ').trim();
        if (clean.includes('evos')) return '/images/teams/evos.png';
        if (clean.includes('rrq')) return '/images/teams/rrq.png';
        if (clean.includes('navi') || clean.includes('natus')) return '/images/teams/navi.png';
        if (clean.includes('alter ego') || clean === 'ae' || clean.startsWith('ae ')) return '/images/teams/ae.png';
        if (clean.includes('tlid') || clean.includes('liquid')) return '/images/teams/tlid.png';
        if (clean.includes('geek')) return '/images/teams/geek.png';
        if (clean.includes('dewa')) return '/images/teams/dewa.png';
        if (clean.includes('btr') || clean.includes('bigetron') || clean.includes('vitality')) return '/images/teams/btr.png';
        if (clean.includes('onic')) return '/images/teams/onic.png';
        if (clean.includes('rebellion') || clean.includes('rbl')) return '/images/teams/rbl.png';
        return '';
    }

    /**
     * Resolusi URL foto hero resmi
     */
    function resolveHeroImg(heroName, existingUrl) {
        if (existingUrl && (existingUrl.startsWith('http') || existingUrl.startsWith('/')) && !existingUrl.includes('ui-avatars.com') && !existingUrl.includes('deviantart') && !existingUrl.includes('placeholder')) {
            return existingUrl;
        }
        const clean = (heroName || '').toLowerCase().replace(/[^a-z0-9]/g, '');
        if (heroPortraitsMap[clean]) {
            return heroPortraitsMap[clean];
        }
        return `https://ui-avatars.com/api/?name=${encodeURIComponent(heroName || 'Hero')}&background=700B1A&color=fff`;
    }

    /**
     * Menampilkan Modal Card Detail Pertandingan
     * Sesuai Request User:
     * 1. Header: Tanggal/Jam, Logo & Nama Tim 1 vs Tim 2, Skor Akhir (Bo3 / Bo5)
     * 2. Daftar Game: Badge W (hijau) / L (merah), 5 hero pick Tim 1, durasi di tengah, 5 hero pick Tim 2
     * 3. Bagian Bans collapsible dengan tombol Show / Hide Bans
     */
    function escHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function safeModalImgSrc(url, fallback = '') {
        const s = String(url ?? '').trim();
        return /^(https?:\/\/|\/images\/)/i.test(s) ? escHtml(s) : escHtml(fallback);
    }

    function onModalHeroImgError(imgEl) {
        imgEl.onerror = null;
        const heroName = imgEl.getAttribute('data-hero-name') || imgEl.alt || 'Hero';
        const cl = heroName.toLowerCase().replace(/[^a-z0-9]/g, '');
        if (heroPortraitsMap[cl]) {
            imgEl.src = heroPortraitsMap[cl];
        } else {
            imgEl.src = `https://ui-avatars.com/api/?name=${encodeURIComponent(heroName)}&background=700B1A&color=fff`;
        }
    }

    function showMatchModal(matchId) {
        const match = matchesData.find(m => m.id === matchId);
        if (!match) return;

        const container = document.getElementById('modalContentInner');
        const team1IsWinner = match.team_1_score > match.team_2_score;

        const dateHeader = (match.simple_date && match.simple_time) 
            ? `${match.simple_date} • ${match.simple_time}` 
            : (match.formatted_date_time || 'MPL Indonesia Season 18');

        const team1Logo = safeModalImgSrc(match.team_1_logo || getTeamLogoJS(match.team_1_name), '');
        const team2Logo = safeModalImgSrc(match.team_2_logo || getTeamLogoJS(match.team_2_name), '');
        const team1Safe = escHtml(match.team_1_name);
        const team2Safe = escHtml(match.team_2_name);
        const stageSafe = escHtml(match.formatted_stage_name || 'Match Series');

        let html = `
            <!-- 1. HEADER MODAL: Tanggal/Jam, Logo & Nama Tim 1 vs Tim 2, Skor Akhir -->
            <div class="space-y-3">
                <div class="flex items-center justify-between gap-2 flex-wrap">
                    <div class="bg-[#F4F4F5] text-gray-800 text-[10.5px] sm:text-[11px] font-extrabold px-2.5 py-1 rounded-full shadow-2xs">
                        ${escHtml(dateHeader)}
                    </div>
                    <div class="text-[10px] sm:text-[11px] font-extrabold uppercase text-[#700B1A] bg-[#FCECEE] border border-[#F8B4BD] px-2.5 py-0.5 rounded-full mr-10 sm:mr-12">
                        ${stageSafe}
                    </div>
                </div>

                <!-- Matchup Card -->
                <div class="bg-[#FAF8F8] border border-[#F3E8E8] rounded-xl p-3 sm:p-4 grid grid-cols-[minmax(0,1fr)_auto_minmax(0,1fr)] items-center gap-2 sm:gap-3">
                    <!-- Tim 1 -->
                    <div class="flex items-center gap-2 justify-start min-w-0">
                        ${team1Logo ? `
                            <img src="${team1Logo}" 
                                 alt="${team1Safe}" 
                                 class="w-8 h-8 sm:w-10 sm:h-10 object-contain flex-shrink-0" 
                                 onerror="this.style.display='none';">
                        ` : ''}
                        <div class="min-w-0">
                            <span class="font-black text-xs sm:text-base text-gray-900 block leading-tight line-clamp-2">
                                ${team1Safe}
                            </span>
                            ${team1IsWinner ? '<span class="inline-block mt-0.5 text-[8.5px] font-black uppercase text-emerald-700 bg-emerald-100 px-1.5 py-0.2 rounded">WINNER</span>' : ''}
                        </div>
                    </div>

                    <!-- Skor & Format (Bo3 / Bo5 / Bo7) -->
                    <div class="text-center px-1.5 sm:px-2 flex-shrink-0">
                        <div class="flex items-center justify-center gap-1.5 text-lg sm:text-2xl font-mono font-black text-[#18181B]">
                            <span>${Number(match.team_1_score ?? 0)}</span>
                            <span class="text-gray-400 font-light">:</span>
                            <span>${Number(match.team_2_score ?? 0)}</span>
                        </div>
                        <div class="text-[9.5px] font-extrabold text-gray-500 uppercase tracking-wider mt-0.5">
                            ${escHtml(strtoupper(match.best_of || 'Bo3'))}
                        </div>
                    </div>

                    <!-- Tim 2 -->
                    <div class="flex items-center gap-2 justify-end min-w-0 text-right">
                        <div class="min-w-0">
                            <span class="font-black text-xs sm:text-base text-gray-900 block leading-tight line-clamp-2">
                                ${team2Safe}
                            </span>
                            ${!team1IsWinner && match.team_2_score > match.team_1_score ? '<span class="inline-block mt-0.5 text-[8.5px] font-black uppercase text-emerald-700 bg-emerald-100 px-1.5 py-0.2 rounded">WINNER</span>' : ''}
                        </div>
                        ${team2Logo ? `
                            <img src="${team2Logo}" 
                                 alt="${team2Safe}" 
                                 class="w-8 h-8 sm:w-10 sm:h-10 object-contain flex-shrink-0" 
                                 onerror="this.style.display='none';">
                        ` : ''}
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-100 my-1"></div>
        `;

        // 2. DAFTAR GAME (Game 1, Game 2, dst)
        const rawGames = match.games || [];
        // Filter agar HANYA merender game yang valid dan memiliki minimal 1 hero pick
        const games = rawGames.filter(g => {
            const t1 = Array.isArray(g.team_1_picks) ? g.team_1_picks : [];
            const t2 = Array.isArray(g.team_2_picks) ? g.team_2_picks : [];
            const details = Array.isArray(g.details) ? g.details : [];
            const hasPickDetails = details.some(d => d.type === 'pick');
            return t1.length > 0 || t2.length > 0 || hasPickDetails;
        }).sort((a, b) => (parseInt(a.game_number) || 0) - (parseInt(b.game_number) || 0));

        if (games.length === 0) {
            html += `
                <div class="py-6 px-4 text-center bg-[#FAF8F8] border border-[#F3E8E8] rounded-xl text-xs font-semibold text-gray-500">
                    Belum ada data game individual yang tersimpan untuk pertandingan ini.
                </div>
            `;
        } else {
            html += `
                <div>
                    <div class="text-[11px] font-black text-gray-500 uppercase tracking-wider mb-2 flex items-center justify-between">
                        <span>DAFTAR GAME (PICKS & DURASI)</span>
                        <span class="text-[10px] font-bold text-gray-400">${games.length} Game Dimainkan</span>
                    </div>
                    <div class="space-y-2.5">
            `;

            const seenPickGameNums = new Set();

            games.forEach((game, gIdx) => {
                let team1Details = (game.details || []).filter(d => d.team_position === 1 && d.type === 'pick');
                let team2Details = (game.details || []).filter(d => d.team_position === 2 && d.type === 'pick');

                if (team1Details.length === 0 && Array.isArray(game.team_1_picks) && game.team_1_picks.length > 0) {
                    team1Details = game.team_1_picks.map(h => ({ hero_name: h, hero_portrait: resolveHeroImg(h, '') }));
                }
                if (team2Details.length === 0 && Array.isArray(game.team_2_picks) && game.team_2_picks.length > 0) {
                    team2Details = game.team_2_picks.map(h => ({ hero_name: h, hero_portrait: resolveHeroImg(h, '') }));
                }

                // Cegah duplikasi nomor game
                const gNum = game.game_number || (gIdx + 1);
                if (seenPickGameNums.has(gNum)) return;
                seenPickGameNums.add(gNum);

                const team1Won = (game.team_1_status === 'W');
                const team2Won = (game.team_2_status === 'W');

                // Badge W (hijau) / L (merah) — tetap terkunci di dalam box
                const t1Badge = team1Won 
                    ? `<span class="w-6 h-6 rounded-md bg-emerald-100 text-emerald-700 border border-emerald-300 font-black text-[11px] flex items-center justify-center flex-shrink-0 shadow-2xs">W</span>`
                    : `<span class="w-6 h-6 rounded-md bg-rose-100 text-rose-700 border border-rose-300 font-black text-[11px] flex items-center justify-center flex-shrink-0 shadow-2xs">L</span>`;

                const t2Badge = team2Won 
                    ? `<span class="w-6 h-6 rounded-md bg-emerald-100 text-emerald-700 border border-emerald-300 font-black text-[11px] flex items-center justify-center flex-shrink-0 shadow-2xs">W</span>`
                    : `<span class="w-6 h-6 rounded-md bg-rose-100 text-rose-700 border border-rose-300 font-black text-[11px] flex items-center justify-center flex-shrink-0 shadow-2xs">L</span>`;

                // Render 5 Hero Pick Icons (responsive size without overflow)
                const renderHeroPicks = (details, sideColor, iconCls = 'w-8 h-8', gapCls = 'gap-1') => {
                    let hHtml = `<div class="flex items-center ${gapCls} min-w-0">`;
                    details.slice(0, 5).forEach(d => {
                        const portrait = safeModalImgSrc(resolveHeroImg(d.hero_name, d.hero_portrait), '');
                        const heroSafe = escHtml(d.hero_name);
                        const borderColor = sideColor === 'Red' ? 'border-red-400' : 'border-sky-400';

                        hHtml += `
                            <div class="relative group/h flex-shrink-0" title="${heroSafe}">
                                <div class="${iconCls} rounded-md border-2 ${borderColor} overflow-hidden bg-gray-100 shadow-2xs">
                                    <img src="${portrait}" 
                                         alt="${heroSafe}" 
                                         data-hero-name="${heroSafe}"
                                         class="w-full h-full object-cover"
                                         onerror="onModalHeroImgError(this)">
                                </div>
                                <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-1.5 hidden group-hover/h:block bg-gray-900 text-white text-[10px] font-extrabold px-2 py-0.5 rounded shadow-lg whitespace-nowrap z-40 pointer-events-none">
                                    ${heroSafe}
                                </div>
                            </div>
                        `;
                    });
                    hHtml += `</div>`;
                    return hHtml;
                };

                const t1PicksDesktopHtml = renderHeroPicks(team1Details, game.team_1_side || 'Blue', 'w-8 h-8', 'gap-1');
                const t2PicksDesktopHtml = renderHeroPicks(team2Details, game.team_2_side || 'Red', 'w-8 h-8', 'gap-1');
                const t1PicksMobileHtml = renderHeroPicks(team1Details, game.team_1_side || 'Blue', 'w-6 h-6 min-[390px]:w-7 min-[390px]:h-7', 'gap-0.5 min-[390px]:gap-1');
                const t2PicksMobileHtml = renderHeroPicks(team2Details, game.team_2_side || 'Red', 'w-6 h-6 min-[390px]:w-7 min-[390px]:h-7', 'gap-0.5 min-[390px]:gap-1');

                const rawMapType = (typeof game.map_type === 'string' && game.map_type.trim() !== '') ? game.map_type.trim() : 'Standard Map';
                const gameMapLabel = rawMapType.startsWith('{') ? 'Standard Map' : rawMapType;
                const gameMapThumb = renderDatasetMapThumb(gameMapLabel, 'w-5 h-3.5 rounded object-cover');
                const gameVodUrl = (typeof game.vod_url === 'string' && /^https?:\/\//i.test(game.vod_url))
                    ? game.vod_url.replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
                    : '';
                const durationLabel = escHtml(game.duration ? game.duration : '-');

                html += `
                    <div class="bg-white border border-[#E5E7EB] rounded-2xl overflow-hidden shadow-2xs hover:border-gray-300 transition">
                        <!-- DESKTOP (>= 640px): Liquipedia Horizontal Row + Map di Tengah Agak Ke Bawah -->
                        <div class="hidden sm:block">
                            <div class="px-3.5 pt-2.5 pb-1.5 grid grid-cols-[minmax(0,1fr)_auto_minmax(0,1fr)] items-center gap-2.5">
                                <!-- Kiri: W/L + 5 Hero Picks Tim 1 -->
                                <div class="flex items-center gap-2 min-w-0 justify-start">
                                    ${t1Badge}
                                    ${t1PicksDesktopHtml}
                                </div>

                                <!-- Tengah: Game & Durasi -->
                                <div class="text-center px-1.5 flex-shrink-0 min-w-[68px]">
                                    <div class="text-[9.5px] font-black text-gray-400 uppercase tracking-wider leading-none">Game ${gNum}</div>
                                    <div class="font-mono font-black text-xs text-[#18181B] mt-1 leading-none">
                                        ${durationLabel}
                                    </div>
                                </div>

                                <!-- Kanan: 5 Hero Picks Tim 2 + W/L -->
                                <div class="flex items-center gap-2 min-w-0 justify-end">
                                    ${t2PicksDesktopHtml}
                                    ${t2Badge}
                                </div>
                            </div>

                            <!-- Sub-row Tengah Agak Ke Bawah: Gambar & Nama Map + VOD -->
                            <div class="px-3.5 pb-2 pt-1.5 flex items-center justify-center gap-2 bg-[#FAF8F8]/70 border-t border-dashed border-gray-100">
                                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-white border border-[#F3E8E8] text-[9.5px] font-black text-gray-700 shadow-2xs">
                                    ${gameMapThumb}
                                    <span>${escHtml(gameMapLabel)}</span>
                                </span>
                                ${gameVodUrl ? `
                                    <a href="${gameVodUrl}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       title="Tonton Replay YouTube Game ${gNum}"
                                       class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-red-50 border border-red-200 text-[9px] font-black text-red-600 hover:bg-red-100 transition">
                                        <svg class="w-3 h-3 text-red-500 flex-shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                                        </svg>
                                        <span>VOD</span>
                                    </a>
                                ` : ''}
                            </div>
                        </div>

                        <!-- MOBILE (< 640px): Liquipedia Compact Stack (Zero Overflow, W/L Aman Dalam Box) -->
                        <div class="sm:hidden">
                            <div class="bg-[#FAF8F8] border-b border-[#F3E8E8] px-3 py-1.5 flex items-center justify-between gap-2">
                                <span class="text-[10px] font-black uppercase tracking-wider text-gray-500">
                                    Game ${gNum} • <span class="font-mono text-[#18181B]">${durationLabel}</span>
                                </span>
                                ${gameVodUrl ? `
                                    <a href="${gameVodUrl}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-red-50 border border-red-200 text-[9px] font-black text-red-600">
                                        <svg class="w-2.5 h-2.5 text-red-500 flex-shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                                        </svg>
                                        <span>VOD</span>
                                    </a>
                                ` : ''}
                            </div>

                            <div class="px-2.5 py-2 space-y-2">
                                <!-- Row Tim 1 -->
                                <div class="flex items-center justify-between gap-2 pb-1.5 border-b border-dashed border-gray-100">
                                    <div class="flex items-center gap-1.5 min-w-0 flex-1">
                                        ${t1Badge}
                                        ${team1Logo ? `<img src="${team1Logo}" alt="" class="w-4 h-4 object-contain flex-shrink-0">` : ''}
                                        <span class="text-[11px] font-extrabold text-[#18181B] truncate">${team1Safe}</span>
                                    </div>
                                    <div class="flex-shrink-0">
                                        ${t1PicksMobileHtml}
                                    </div>
                                </div>

                                <!-- Row Tim 2 -->
                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-1.5 min-w-0 flex-1">
                                        ${t2Badge}
                                        ${team2Logo ? `<img src="${team2Logo}" alt="" class="w-4 h-4 object-contain flex-shrink-0">` : ''}
                                        <span class="text-[11px] font-extrabold text-[#18181B] truncate">${team2Safe}</span>
                                    </div>
                                    <div class="flex-shrink-0">
                                        ${t2PicksMobileHtml}
                                    </div>
                                </div>
                            </div>

                            <!-- Map Centered Bottom -->
                            <div class="px-2.5 py-1.5 bg-[#FAF8F8]/70 border-t border-[#F3E8E8] flex items-center justify-center">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-white border border-[#F3E8E8] text-[9.5px] font-black text-gray-700 shadow-2xs">
                                    ${gameMapThumb}
                                    <span>${escHtml(gameMapLabel)}</span>
                                </span>
                            </div>
                        </div>
                    </div>
                `;
            });

            html += `
                    </div>
                </div>
            `;
        }

        // 3. BAGIAN BANS COLLAPSIBLE (Show / Hide Bans)
        html += `
            <div class="bg-[#FAF8F8] border border-[#E5E7EB] rounded-xl p-3 sm:p-4 mt-3">
                <!-- Header Bans dengan Tombol Toggle Collapsible -->
                <div class="flex items-center justify-between pb-2 border-b border-gray-200">
                    <div class="flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-[#700B1A]"></span>
                        <span class="font-black text-xs uppercase tracking-wider text-gray-800">BANS HERO</span>
                    </div>
                    <button type="button" 
                            onclick="toggleBansVisibility()" 
                            class="bg-white hover:bg-gray-100 border border-gray-300 text-gray-700 text-[10px] font-extrabold px-3 py-1 rounded-full flex items-center gap-1.5 transition shadow-2xs cursor-pointer">
                        <span id="btnToggleBansIcon">👁️</span>
                        <span id="btnToggleBansText">Show Bans</span>
                    </button>
                </div>

                <!-- Bans Rows Container (Collapsible - default hidden) -->
                <div id="modalBansContainer" class="space-y-2.5 pt-3" style="display: none;">
        `;

        const seenBanGameNumbers = new Set();
        let banRowCount = 0;

        games.forEach((game, gIdx) => {
            let team1Bans = (game.details || []).filter(d => d.team_position === 1 && d.type === 'ban');
            let team2Bans = (game.details || []).filter(d => d.team_position === 2 && d.type === 'ban');

            if (team1Bans.length === 0 && Array.isArray(game.team_1_bans) && game.team_1_bans.length > 0) {
                team1Bans = game.team_1_bans.map(h => ({ hero_name: h, hero_portrait: resolveHeroImg(h, '') }));
            }
            if (team2Bans.length === 0 && Array.isArray(game.team_2_bans) && game.team_2_bans.length > 0) {
                team2Bans = game.team_2_bans.map(h => ({ hero_name: h, hero_portrait: resolveHeroImg(h, '') }));
            }

            if (team1Bans.length === 0 && team2Bans.length === 0) return;

            const gNum = game.game_number || (gIdx + 1);
            if (seenBanGameNumbers.has(gNum)) return;
            seenBanGameNumbers.add(gNum);
            banRowCount++;

            const renderHeroBans = (details, alignEnd = false) => {
                let bHtml = `<div class="flex items-center gap-0.5 sm:gap-1 ${alignEnd ? 'justify-end' : 'justify-start'} flex-1 min-w-0 flex-wrap">`;
                details.forEach(d => {
                    const portrait = safeModalImgSrc(resolveHeroImg(d.hero_name, d.hero_portrait), '');
                    const heroSafe = escHtml(d.hero_name);
                    bHtml += `
                        <div class="relative group/b flex-shrink-0" title="${heroSafe}">
                            <div class="w-5 h-5 sm:w-7 sm:h-7 rounded-md border border-gray-300 overflow-hidden bg-gray-100 shadow-2xs grayscale hover:grayscale-0 transition">
                                <img src="${portrait}" 
                                     alt="${heroSafe}" 
                                     data-hero-name="${heroSafe}"
                                     class="w-full h-full object-cover"
                                     onerror="onModalHeroImgError(this)">
                            </div>
                            <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-1.5 hidden group-hover/b:block bg-gray-900 text-white text-[10px] font-extrabold px-2 py-0.5 rounded shadow-lg whitespace-nowrap z-50 pointer-events-none">
                                ${heroSafe}
                            </div>
                        </div>
                    `;
                });
                bHtml += `</div>`;
                return bHtml;
            };

            html += `
                <div class="flex items-center justify-between gap-1.5 sm:gap-2 p-2 bg-white rounded-xl border border-gray-100 overflow-hidden">
                    <!-- Left: 5 Bans Tim 1 -->
                    ${renderHeroBans(team1Bans, false)}

                    <!-- Center: Game X text -->
                    <span class="text-[9.5px] sm:text-[10px] font-bold text-gray-500 px-1.5 flex-shrink-0 text-center min-w-[44px]">
                        Game ${gNum}
                    </span>

                    <!-- Right: 5 Bans Tim 2 -->
                    ${renderHeroBans(team2Bans, true)}
                </div>
            `;
        });

        if (banRowCount === 0) {
            html += `
                <div class="py-3 text-center text-xs text-gray-400 font-semibold">
                    Tidak ada data hero bans untuk seri ini.
                </div>
            `;
        }

        html += `
                </div>
            </div>
        `;

        container.innerHTML = html;
        isBansVisible = false; // default collapsible collapsed
        const modal = document.getElementById('liquipediaMatchModal');
        const modalCard = document.getElementById('liquipediaMatchModalCard');
        modal.classList.remove('hidden');
        if (modalCard) modalCard.scrollTop = 0;
        document.body.style.overflow = 'hidden';
        if (window.__metaScoutLenis) window.__metaScoutLenis.stop();
    }

    function strtoupper(str) {
        return (str || '').toUpperCase();
    }

    // Inisialisasi Tab & Pagination saat pertama dibuka
    document.addEventListener('DOMContentLoaded', function() {
        switchStageTab(currentStage);
    });
</script>
@endpush
@endsection
