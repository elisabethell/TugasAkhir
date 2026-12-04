@extends('layouts.app')

@section('title', 'Admin Console Dashboard - MetaScout')
@section('hide_footer', true)

@section('content')
<div class="space-y-6">

    <!-- 1. BREADCRUMBS -->
    <div class="flex items-center justify-between flex-wrap gap-2 pt-1">
        <div class="flex items-center gap-2 text-xs font-bold text-gray-500 uppercase tracking-wider">
            <span>ADMIN</span>
            <span>/</span>
            <span class="text-[#700B1A] font-extrabold">DASHBOARD UTAMA</span>
        </div>
    </div>

    <!-- 3. PAGE HEADING -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl md:text-4xl font-black text-[#18181B] tracking-tight uppercase">
                METASCOUT: ADMIN CONSOLE
            </h1>
        </div>
    </div>

    <!-- 4. TWO SUMMARY METRIC CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <!-- Card 1: TOTAL MATCH DATASET -->
        <div class="card-custom p-6 space-y-3">
            <div class="text-[11px] font-extrabold text-gray-400 uppercase tracking-wider">
                TOTAL MATCH DATASET
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-4xl font-black text-[#18181B]">{{ $totalGames }}</span>
                <span class="text-lg font-bold text-gray-600 uppercase">GAME</span>
            </div>
            <div class="pt-2">
                <div class="flex items-center justify-between text-[11px] font-bold text-gray-500 mb-1.5">
                    <span>Fastest: <strong class="text-[#18181B]">{{ $fastestDuration }}</strong></span>
                    <span>Longest: <strong class="text-[#18181B]">{{ $longestDuration }}</strong></span>
                </div>
                <div class="w-full bg-[#FAF0F1] h-2 rounded-full overflow-hidden">
                    <div class="bg-[#700B1A] h-full rounded-full" style="width: 78%;"></div>
                </div>
            </div>
        </div>

        <!-- Card 2: HERO TERDAFTAR -->
        <div class="card-custom p-6 space-y-3">
            <div class="text-[11px] font-extrabold text-gray-400 uppercase tracking-wider">
                HERO DATABASE (API LIQUIPEDIA)
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-4xl font-black text-[#18181B]">{{ $totalHeroes }}</span>
                <span class="text-lg font-bold text-gray-600 uppercase">HERO</span>
            </div>
            <div class="pt-2">
                <div class="flex items-center justify-between text-[11px] font-bold text-gray-500 mb-1.5">
                    <span>Sinkronisasi Otomatis</span>
                    <span class="text-emerald-600 font-extrabold">Active 100%</span>
                </div>
                <div class="w-full bg-emerald-100 h-2 rounded-full overflow-hidden">
                    <div class="bg-emerald-600 h-full rounded-full" style="width: 100%;"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- 5. RIWAYAT ENTRI DATASET TERAKHIR (IDENTIK DENGAN TABEL LIST DATASET MATCH) -->
    <div class="card-custom p-4 sm:p-6 space-y-4">
        <!-- Table Header & Action Controls -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-[#F3E8E8]">
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-[#700B1A]"></span>
                <h3 class="text-sm font-black uppercase tracking-wider text-[#18181B]">
                    RIWAYAT ENTRI DATASET TERAKHIR
                </h3>
            </div>

            <!-- Controls: Filter Babak & Tombol Lihat Lebih Lengkap -->
            <div class="flex items-center gap-2.5 flex-wrap">
                <!-- Filter Babak (Playoffs, Regular Season Week 1, dst) -->
                <div class="flex items-center gap-2">
                    <span class="text-xs font-black text-gray-500 uppercase tracking-wider">BABAK:</span>
                    <select id="adminStageFilter" 
                            onchange="filterAdminByStage(this.value)" 
                            class="bg-[#FAF8F8] border border-[#F3E8E8] rounded-xl px-3 py-1.5 text-xs font-extrabold text-[#18181B] focus:outline-none focus:border-[#700B1A] transition cursor-pointer shadow-2xs">
                        <option value="all" selected>Semua Babak (All)</option>
                        <optgroup label="Playoffs">
                            <option value="playoffs">Playoffs (Semua)</option>
                            <option value="grand-final">Grand Final Playoffs</option>
                            <option value="lower-bracket-final">Lower Bracket Final</option>
                            <option value="upper-bracket-final">Upper Bracket Final</option>
                        </optgroup>
                        <optgroup label="Regular Season">
                            <option value="regular-season">Regular Season (Semua)</option>
                            <option value="week-1">Week 1 Regular Season</option>
                            <option value="week-2">Week 2 Regular Season</option>
                            <option value="week-3">Week 3 Regular Season</option>
                            <option value="week-4">Week 4 Regular Season</option>
                            <option value="week-5">Week 5 Regular Season</option>
                            <option value="week-6">Week 6 Regular Season</option>
                            <option value="week-7">Week 7 Regular Season</option>
                            <option value="week-8">Week 8 Regular Season</option>
                            <option value="week-9">Week 9 Regular Season</option>
                        </optgroup>
                    </select>
                </div>

                <!-- Tombol Lihat Lebih Lengkap di Page Dataset Pertandingan -->
                <a href="{{ route('matches') }}" 
                   class="bg-[#700B1A] hover:bg-[#550713] text-white text-xs font-bold px-3.5 py-1.5 rounded-full flex items-center gap-1.5 transition shadow-2xs">
                    <span>Lihat Lebih Lengkap di Page Dataset Pertandingan</span>
                    <span>&rarr;</span>
                </a>
            </div>
        </div>

        <!-- Table Container with Internal Scroll (Limit 6-7 rows visible + scroll) -->
        <div class="overflow-x-auto overflow-y-auto max-h-[460px] rounded-xl border border-[#F3E8E8] shadow-2xs">
            <table class="w-full text-left border-collapse min-w-[760px]" id="adminDatasetTable">
                <thead class="sticky top-0 bg-[#FAF8F8] z-10 shadow-2xs">
                    <tr class="border-b border-[#F3E8E8] text-[10px] font-black uppercase tracking-wider text-gray-400 select-none">
                        <th class="py-3 px-3 w-40">MATCH ID</th>
                        <th class="py-3 px-3 w-32">DATE & TIME</th>
                        <th class="py-3 px-4 min-w-[320px] text-center">MATCHUP & SKOR</th>
                        <th class="py-3 px-4 w-40">FORMAT / BABAK</th>
                        <th class="py-3 px-3 w-16 text-center">DETAILS</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-xs" id="adminMatchesBody">
                    @forelse($seriesMatches as $match)
                        <tr class="admin-match-row hover:bg-[#FAF8F8]/80 transition group"
                            data-stage="{{ strtolower($match->formatted_stage_name) }}"
                            data-search="{{ strtolower($match->match_id . ' ' . $match->team_1_name . ' ' . $match->team_2_name . ' ' . $match->formatted_stage_name) }}">
                            
                            <!-- 1. Match ID -->
                            <td class="py-3.5 px-3 font-mono font-bold text-gray-500 text-[11px] whitespace-nowrap">
                                {{ $match->match_id }}
                            </td>

                            <!-- 2. Date & Time (Simple: 2 lines) -->
                            <td class="py-3.5 px-3 whitespace-nowrap">
                                <div class="font-extrabold text-gray-800 text-xs tracking-tight">
                                    {{ $match->simple_date }}
                                </div>
                                <div class="text-[11px] font-mono font-medium text-gray-400">
                                    {{ $match->simple_time }}
                                </div>
                            </td>

                            <!-- 3. Matchup & Skor (Balanced Layout) -->
                            <td class="py-3.5 px-4">
                                <div class="flex items-center justify-center gap-2 sm:gap-2.5">
                                    <!-- Team 1 (Right aligned) -->
                                    <div class="flex items-center gap-1.5 flex-1 justify-end min-w-0">
                                        <span class="font-black text-xs sm:text-sm text-right whitespace-nowrap {{ $match->team_1_score > $match->team_2_score ? 'text-[#18181B]' : 'text-gray-500' }}"
                                              title="{{ $match->team_1_name }}">
                                            {{ $match->team_1_name }}
                                        </span>
                                        @if(getTeamLogo($match->team_1_name))
                                            <img src="{{ getTeamLogo($match->team_1_name) }}" 
                                                 alt="{{ $match->team_1_name }}" 
                                                 class="w-5 h-5 sm:w-6 sm:h-6 object-contain flex-shrink-0"
                                                 onerror="this.style.display='none';">
                                        @endif
                                    </div>

                                    <!-- Score Badge (Pill, never wraps) -->
                                    <div class="flex-shrink-0">
                                        <span class="inline-flex items-center justify-center bg-[#FAF8F8] border border-[#F3E8E8] text-[#18181B] font-mono font-black px-2.5 py-0.5 rounded-md text-xs shadow-2xs whitespace-nowrap tracking-wider">
                                            {{ $match->team_1_score }} - {{ $match->team_2_score }}
                                        </span>
                                    </div>

                                    <!-- Team 2 (Left aligned) -->
                                    <div class="flex items-center gap-1.5 flex-1 justify-start min-w-0">
                                        @if(getTeamLogo($match->team_2_name))
                                            <img src="{{ getTeamLogo($match->team_2_name) }}" 
                                                 alt="{{ $match->team_2_name }}" 
                                                 class="w-5 h-5 sm:w-6 sm:h-6 object-contain flex-shrink-0"
                                                 onerror="this.style.display='none';">
                                        @endif
                                        <span class="font-black text-xs sm:text-sm text-left whitespace-nowrap {{ $match->team_2_score > $match->team_1_score ? 'text-[#18181B]' : 'text-gray-500' }}"
                                              title="{{ $match->team_2_name }}">
                                            {{ $match->team_2_name }}
                                        </span>
                                    </div>
                                </div>
                            </td>

                            <!-- 4. FORMAT / BABAK (Top: BO7, Bottom: Stage Name - Grand Final vs Lower Bracket Final) -->
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="leading-tight">
                                    <span class="font-black text-[#18181B] text-xs uppercase tracking-wider block">
                                        {{ strtoupper($match->best_of ?: 'BO7') }}
                                    </span>
                                    <span class="text-[11px] font-semibold text-gray-500 block mt-0.5">
                                        {{ $match->formatted_stage_name }}
                                    </span>
                                </div>
                            </td>

                            <!-- 5. DETAILS Button (Titik Tiga Horizontal) -->
                            <td class="py-3.5 px-3 text-center whitespace-nowrap">
                                <button type="button" 
                                        onclick="showMatchModal({{ $match->id }})" 
                                        class="w-8 h-8 rounded-full bg-[#FAF8F8] hover:bg-[#700B1A] text-gray-500 hover:text-white border border-[#E5E7EB] hover:border-[#700B1A] inline-flex items-center justify-center transition shadow-2xs cursor-pointer"
                                        title="Lihat Detail Pertandingan">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <circle cx="5" cy="12" r="2" />
                                        <circle cx="12" cy="12" r="2" />
                                        <circle cx="19" cy="12" r="2" />
                                    </svg>
                                </button>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-gray-400">
                                <p class="text-sm font-bold">Belum ada seri pertandingan di database lokal.</p>
                                <p class="text-xs mt-1">Buka <a href="{{ route('matches') }}" class="text-[#700B1A] font-extrabold hover:underline">Kelola Dataset Pertandingan</a> untuk melakukan sinkronisasi data.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination (Default Limit 7 per page, Next / Prev) -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between pt-4 border-t border-[#F3E8E8] gap-3 text-xs">
            <div class="flex items-center gap-2.5 flex-wrap">
                <div class="flex items-center gap-2 flex-shrink-0">
                    <span class="text-gray-500 font-bold text-xs whitespace-nowrap">Tampilkan:</span>
                    <select id="adminMatchPerPageSelect" onchange="changeAdminMatchPerPage(this.value)" class="bg-[#FAF8F8] border border-[#E5E7EB] rounded-lg px-2.5 py-1 text-xs font-extrabold text-[#18181B] focus:outline-none focus:border-[#700B1A] transition cursor-pointer shadow-2xs">
                        <option value="7" selected>7</option>
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="all">Semua</option>
                    </select>
                </div>
                <span class="text-gray-300 font-light select-none hidden sm:inline">|</span>
                <div class="text-gray-600 font-medium text-xs whitespace-nowrap" id="adminMatchPaginationInfo">
                    Menampilkan <span class="font-extrabold text-[#700B1A]" id="adminMatchPageStart">1</span> - <span class="font-extrabold text-[#700B1A]" id="adminMatchPageEnd">7</span> dari <span class="font-extrabold text-[#18181B]" id="adminMatchTotalRows">{{ $seriesMatches->count() }}</span> data seri match
                </div>
            </div>

            <!-- Page Buttons (Prev, 1, 2, 3..., Next) -->
            <div class="flex items-center gap-1.5 flex-wrap" id="adminMatchPaginationButtons">
                <!-- Dynamically generated via JS -->
            </div>
        </div>

        <!-- Link Footer Menuju Halaman Dataset Pertandingan Lengkap -->
        <div class="pt-3 border-t border-[#F3E8E8] flex items-center justify-end flex-wrap gap-2 text-xs">
            <a href="{{ route('matches') }}" class="font-extrabold text-[#700B1A] hover:underline flex items-center gap-1">
                <span>Buka Halaman Dataset Pertandingan Lengkap</span>
                <span>&rarr;</span>
            </a>
        </div>
    </div>

    <!-- 6. FOOTER -->
    <div class="border-t border-[#F3E8E8] pt-4 flex items-center justify-between text-[11px] font-bold text-gray-400 flex-wrap gap-2">
        <div>METASCOUT : LAND OF DAWN • ADMIN PANEL</div>
        <div>ALL TIMESTAMPS IN UTC+7</div>
    </div>

</div>

<!-- ========================================================================= -->
<!-- 7. MODAL POPUP LIQUIPEDIA MATCH DETAIL (IDENTIK DENGAN DATASET LIST)       -->
<!-- ========================================================================= -->
<div id="liquipediaMatchModal" 
     data-lenis-prevent
     class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-black/60 backdrop-blur-xs hidden transition-opacity"
     onclick="closeMatchModalOnBackdrop(event)">
    
    <div id="liquipediaMatchModalCard"
         data-lenis-prevent
         class="bg-white rounded-2xl shadow-2xl max-w-xl w-full max-h-[90vh] overflow-y-auto overscroll-contain border border-[#E5E7EB] relative animate-in fade-in zoom-in-95 duration-150">
        
        <!-- Close Button Top Right -->
        <button type="button" 
                onclick="closeMatchModal()" 
                class="absolute top-3 right-3 w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-600 hover:text-gray-900 flex items-center justify-center font-black text-sm z-20 transition cursor-pointer">
            ✕
        </button>

        <!-- Modal Dynamic Container -->
        <div id="modalContentInner" class="p-5 sm:p-6 space-y-4">
            <!-- Diisi secara dinamis via JS persis seperti Gambar 2 & 3 -->
        </div>

    </div>
</div>

<script>
    const seriesMatchesData = @json($seriesMatches);
    const heroPortraitsMap = @json($heroPortraitsMap ?? []);

    let currentAdminMatchPage = 1;
    let adminMatchPerPage = 7;

    function filterAdminByStage(stageVal) {
        const tbody = document.getElementById('adminMatchesBody');
        if (!tbody) return;
        const rows = tbody.querySelectorAll('.admin-match-row');
        const filter = (stageVal || 'all').toLowerCase().trim();

        rows.forEach(row => {
            const stage = (row.getAttribute('data-stage') || row.innerText).toLowerCase();
            let matched = false;

            if (filter === 'all') {
                matched = true;
            } else if (filter === 'playoffs') {
                matched = stage.includes('playoff') || stage.includes('final') || stage.includes('bracket');
            } else if (filter === 'grand-final') {
                matched = stage.includes('grand final');
            } else if (filter === 'lower-bracket-final') {
                matched = stage.includes('lower bracket');
            } else if (filter === 'upper-bracket-final') {
                matched = stage.includes('upper bracket');
            } else if (filter === 'regular-season') {
                matched = stage.includes('regular') || stage.includes('week');
            } else if (filter.startsWith('week-')) {
                const wNum = filter.replace('week-', '');
                matched = stage.includes(`week ${wNum}`) || stage.includes(`w${wNum}`);
            } else {
                matched = stage.includes(filter);
            }

            row.dataset.matched = matched ? 'true' : 'false';
        });

        currentAdminMatchPage = 1;
        updateAdminMatchPagination();
    }

    function changeAdminMatchPerPage(val) {
        adminMatchPerPage = val === 'all' ? 999999 : parseInt(val);
        currentAdminMatchPage = 1;
        updateAdminMatchPagination();
    }

    function goToAdminMatchPage(page) {
        currentAdminMatchPage = page;
        updateAdminMatchPagination();
        const table = document.getElementById('adminDatasetTable');
        if (table) {
            table.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    }

    function updateAdminMatchPagination() {
        const tbody = document.getElementById('adminMatchesBody');
        if (!tbody) return;
        const allRows = Array.from(tbody.querySelectorAll('.admin-match-row'));
        const matchedRows = allRows.filter(r => r.dataset.matched !== 'false');
        const totalMatched = matchedRows.length;
        const totalPages = Math.ceil(totalMatched / adminMatchPerPage) || 1;

        if (currentAdminMatchPage > totalPages) currentAdminMatchPage = totalPages;
        if (currentAdminMatchPage < 1) currentAdminMatchPage = 1;

        const startIdx = (currentAdminMatchPage - 1) * adminMatchPerPage;
        const endIdx = startIdx + adminMatchPerPage;

        allRows.forEach(r => r.style.display = 'none');
        matchedRows.slice(startIdx, endIdx).forEach(r => r.style.display = '');

        // Update info text
        const startElem = document.getElementById('adminMatchPageStart');
        const endElem = document.getElementById('adminMatchPageEnd');
        const totalElem = document.getElementById('adminMatchTotalRows');
        if (startElem) startElem.textContent = totalMatched > 0 ? (startIdx + 1) : 0;
        if (endElem) endElem.textContent = Math.min(endIdx, totalMatched);
        if (totalElem) totalElem.textContent = totalMatched;

        // Render buttons
        const container = document.getElementById('adminMatchPaginationButtons');
        if (!container) return;
        container.innerHTML = '';

        if (totalPages <= 1) return;

        // Prev
        const prevBtn = document.createElement('button');
        prevBtn.type = 'button';
        prevBtn.disabled = currentAdminMatchPage === 1;
        prevBtn.className = `px-3 py-1 rounded-full text-xs font-bold border transition ${
            currentAdminMatchPage === 1 
                ? 'bg-gray-100 text-gray-300 border-gray-200 cursor-not-allowed' 
                : 'bg-white hover:bg-[#FAF8F8] text-gray-700 border-[#F3E8E8] hover:text-[#700B1A] cursor-pointer shadow-2xs'
        }`;
        prevBtn.innerHTML = '&larr; Prev';
        prevBtn.onclick = () => goToAdminMatchPage(currentAdminMatchPage - 1);
        container.appendChild(prevBtn);

        // Page pills
        for (let p = 1; p <= totalPages; p++) {
            if (p === 1 || p === totalPages || (p >= currentAdminMatchPage - 1 && p <= currentAdminMatchPage + 1)) {
                const pageBtn = document.createElement('button');
                pageBtn.type = 'button';
                pageBtn.className = `w-7 h-7 rounded-full text-xs font-extrabold flex items-center justify-center transition ${
                    p === currentAdminMatchPage 
                        ? 'bg-[#700B1A] text-white shadow-sm' 
                        : 'bg-white hover:bg-[#FAF8F8] text-gray-700 border border-[#F3E8E8] hover:text-[#700B1A] cursor-pointer'
                }`;
                pageBtn.textContent = p;
                pageBtn.onclick = () => goToAdminMatchPage(p);
                container.appendChild(pageBtn);
            } else if (p === currentAdminMatchPage - 2 || p === currentAdminMatchPage + 2) {
                const dots = document.createElement('span');
                dots.className = 'text-gray-400 px-1 font-bold text-xs';
                dots.textContent = '...';
                container.appendChild(dots);
            }
        }

        // Next
        const nextBtn = document.createElement('button');
        nextBtn.type = 'button';
        nextBtn.disabled = currentAdminMatchPage === totalPages;
        nextBtn.className = `px-3 py-1 rounded-full text-xs font-bold border transition ${
            currentAdminMatchPage === totalPages 
                ? 'bg-gray-100 text-gray-300 border-gray-200 cursor-not-allowed' 
                : 'bg-white hover:bg-[#FAF8F8] text-gray-700 border-[#F3E8E8] hover:text-[#700B1A] cursor-pointer shadow-2xs'
        }`;
        nextBtn.innerHTML = 'Next &rarr;';
        nextBtn.onclick = () => goToAdminMatchPage(currentAdminMatchPage + 1);
        container.appendChild(nextBtn);
    }

    // Modal Helpers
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

    let isBansVisible = true;
    function toggleBansVisibility() {
        isBansVisible = !isBansVisible;
        const container = document.getElementById('modalBansContainer');
        const btnText = document.getElementById('btnToggleBansText');
        const btnIcon = document.getElementById('btnToggleBansIcon');
        
        if (container) {
            container.style.display = isBansVisible ? 'block' : 'none';
        }
        if (btnText) {
            btnText.textContent = isBansVisible ? 'Hide' : 'Show';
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

    function resolveHeroImg(heroName, existingUrl) {
        if (existingUrl && existingUrl.startsWith('http') && !existingUrl.includes('ui-avatars.com') && !existingUrl.includes('deviantart') && !existingUrl.includes('placeholder')) {
            return existingUrl;
        }
        const clean = (heroName || '').toLowerCase().replace(/[^a-z0-9]/g, '');
        if (heroPortraitsMap[clean]) {
            return heroPortraitsMap[clean];
        }
        return `https://ui-avatars.com/api/?name=${encodeURIComponent(heroName || 'Hero')}&background=700B1A&color=fff`;
    }

    function resolveMapImg(mapName, mapIcon = null) {
        if (mapIcon && typeof mapIcon === 'string' && mapIcon.startsWith('http')) {
            return mapIcon;
        }
        const lower = (mapName || '').toLowerCase();
        if (lower.includes('turret') || lower.includes('golden')) {
            return '/images/maps/golden_turret.webp';
        } else if (lower.includes('turtle') || lower.includes('healing')) {
            return '/images/maps/healing_turtle.webp';
        } else if (lower.includes('wisp') || lower.includes('revealing')) {
            return '/images/maps/revealing_wisps.webp';
        } else if (lower.includes('cloud')) {
            return '/images/maps/flying_cloud.webp';
        } else if (lower.includes('wall')) {
            return '/images/maps/broken_wall.webp';
        } else if (lower.includes('grass')) {
            return '/images/maps/dangerous_grass.webp';
        } else if (lower.includes('river')) {
            return '/images/maps/expanding_river.webp';
        }
        return '/images/maps/flying_cloud.webp';
    }

    function renderMapBadge(mapName, mapIcon = null) {
        const raw = (mapName || 'Flying Cloud').trim();
        const imgUrl = resolveMapImg(raw, mapIcon);

        return `
            <div class="flex items-center justify-center gap-1.5 text-[11px] sm:text-xs font-bold text-[#0260a8] hover:underline cursor-pointer mt-0.5">
                <img src="${imgUrl}" 
                     alt="${raw}" 
                     class="w-4 h-4 object-contain inline-block flex-shrink-0 rounded-xs" 
                     onerror="this.style.display='none';">
                <span>${raw}</span>
            </div>
        `;
    }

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
        const match = seriesMatchesData.find(m => m.id === matchId);
        if (!match) return;

        const container = document.getElementById('modalContentInner');
        const team1IsWinner = match.team_1_score > match.team_2_score;

        const dateHeader = (match.simple_date && match.simple_time) 
            ? `${match.simple_date} • ${match.simple_time}` 
            : (match.formatted_date_time || '08 Nov 2026 • 17:30 WIB');

        const team1Safe = escHtml(match.team_1_name);
        const team2Safe = escHtml(match.team_2_name);
        const team1LogoSafe = safeModalImgSrc(match.team_1_logo || getTeamLogoJS(match.team_1_name), '');
        const team2LogoSafe = safeModalImgSrc(match.team_2_logo || getTeamLogoJS(match.team_2_name), '');

        let html = `
            <div class="flex flex-col items-center justify-center space-y-3">
                <div class="bg-[#f1f3f5] text-gray-800 text-[11px] font-extrabold px-3 py-1 rounded shadow-2xs inline-block tracking-wide">
                    ${escHtml(dateHeader)}
                </div>

                <div class="w-full flex items-center justify-between px-2 sm:px-4">
                    <div class="flex items-center gap-2.5 flex-1 justify-start">
                        <span class="font-black text-base sm:text-lg text-[#0260a8] tracking-tight truncate max-w-[130px] sm:max-w-[180px]">
                            ${team1Safe}
                        </span>
                        ${team1LogoSafe ? `
                            <img src="${team1LogoSafe}" 
                                 alt="${team1Safe}" 
                                 class="w-8 h-8 sm:w-9 sm:h-9 object-contain flex-shrink-0" 
                                 onerror="this.style.display='none';">
                        ` : ''}
                    </div>

                    <div class="text-center px-3 flex-shrink-0">
                        <div class="flex items-center justify-center gap-1.5 text-xl sm:text-2xl font-black text-[#18181B] tracking-tight">
                            ${team1IsWinner ? '<span class="text-xs text-gray-700">◀</span>' : ''}
                            <span>${Number(match.team_1_score ?? 0)}</span>
                            <span class="text-gray-400 font-light">:</span>
                            <span>${Number(match.team_2_score ?? 0)}</span>
                            ${!team1IsWinner ? '<span class="text-xs text-gray-700">▶</span>' : ''}
                        </div>
                        <div class="text-[11px] font-bold text-gray-500 mt-0.5">
                            (${escHtml(match.best_of || 'Bo7')})
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5 flex-1 justify-end">
                        ${team2LogoSafe ? `
                            <img src="${team2LogoSafe}" 
                                 alt="${team2Safe}" 
                                 class="w-8 h-8 sm:w-9 sm:h-9 object-contain flex-shrink-0" 
                                 onerror="this.style.display='none';">
                        ` : ''}
                        <span class="font-black text-base sm:text-lg text-[#0260a8] tracking-tight truncate max-w-[130px] sm:max-w-[180px]">
                            ${team2Safe}
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-100 my-1"></div>
        `;

        html += `<div class="space-y-3.5">`;

        const rawGames = match.games || [];
        const games = rawGames.filter(g => {
            const t1 = Array.isArray(g.team_1_picks) ? g.team_1_picks : [];
            const t2 = Array.isArray(g.team_2_picks) ? g.team_2_picks : [];
            const details = Array.isArray(g.details) ? g.details : [];
            const hasPickDetails = details.some(d => d.type === 'pick');
            return t1.length > 0 || t2.length > 0 || hasPickDetails;
        }).sort((a, b) => (parseInt(a.game_number) || 0) - (parseInt(b.game_number) || 0));

        if (games.length === 0) {
            html += `
                <div class="py-8 px-4 text-center bg-[#FAF8F8] border border-[#F3E8E8] rounded-xl text-xs font-semibold text-gray-500">
                    Belum ada data game individual yang tersimpan untuk pertandingan ini.
                </div>
            `;
        } else {
            html += `<div class="space-y-3.5">`;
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

                if (team1Details.length === 0 && team2Details.length === 0) return;

                const gNum = game.game_number || (gIdx + 1);
                if (seenPickGameNums.has(gNum)) return;
                seenPickGameNums.add(gNum);

                const team1Won = (game.team_1_status === 'W');
                const team2Won = (game.team_2_status === 'W');

                const t1Badge = team1Won
                    ? `<span class="w-6 h-6 rounded bg-emerald-500/20 text-emerald-400 border border-emerald-500/40 font-black text-xs flex items-center justify-center flex-shrink-0 shadow-2xs">W</span>`
                    : `<span class="w-6 h-6 rounded bg-rose-500/20 text-rose-400 border border-rose-500/40 font-black text-xs flex items-center justify-center flex-shrink-0 shadow-2xs">L</span>`;

                const t2Badge = team2Won
                    ? `<span class="w-6 h-6 rounded bg-emerald-500/20 text-emerald-400 border border-emerald-500/40 font-black text-xs flex items-center justify-center flex-shrink-0 shadow-2xs">W</span>`
                    : `<span class="w-6 h-6 rounded bg-rose-500/20 text-rose-400 border border-rose-500/40 font-black text-xs flex items-center justify-center flex-shrink-0 shadow-2xs">L</span>`;

                const renderHeroPicks = (details, sideColor) => {
                    let hHtml = `<div class="flex items-center gap-1">`;
                    details.forEach(d => {
                        const portrait = safeModalImgSrc(resolveHeroImg(d.hero_name, d.hero_portrait), '');
                        const heroSafe = escHtml(d.hero_name);
                        const borderColor = sideColor === 'Red' ? 'border-[#ef4444]' : 'border-[#3b82f6]';

                        hHtml += `
                            <div class="relative group/h flex-shrink-0" title="${heroSafe}">
                                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-md border-2 ${borderColor} overflow-hidden bg-gray-100 shadow-2xs">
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

                const t1PicksHtml = renderHeroPicks(team1Details, game.team_1_side || 'Blue');
                const t2PicksHtml = renderHeroPicks(team2Details, game.team_2_side || 'Red');
                const gameVodUrl = (typeof game.vod_url === 'string' && /^https?:\/\//i.test(game.vod_url))
                    ? game.vod_url.replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
                    : '';

                html += `
                    <div class="p-2 sm:p-2.5 bg-[#FAF8F8] border border-[#F3E8E8] rounded-xl flex items-center justify-between gap-1 sm:gap-2 shadow-2xs">
                        <div class="flex items-center gap-1.5 sm:gap-2 flex-1 justify-start">
                            ${t1Badge}
                            ${t1PicksHtml}
                        </div>

                        <div class="text-center px-1 flex-shrink-0 min-w-[78px]">
                            <div class="text-[10px] font-extrabold text-gray-400 uppercase">Game ${gNum}</div>
                            <div class="font-mono font-black text-xs text-[#18181B]">
                                ${escHtml(game.duration ? game.duration : '-')}
                            </div>
                            ${gameVodUrl ? `
                                <a href="${gameVodUrl}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   title="Tonton Replay YouTube Game ${gNum}"
                                   class="mt-0.5 inline-flex items-center gap-1 text-[9px] font-black text-red-600 hover:underline">
                                    <svg class="w-3 h-3 text-red-500 flex-shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                                    </svg>
                                    <span>VOD</span>
                                </a>
                            ` : ''}
                        </div>

                        <div class="flex items-center gap-1.5 sm:gap-2 flex-1 justify-end">
                            ${t2PicksHtml}
                            ${t2Badge}
                        </div>
                    </div>
                `;
            });

            html += `</div>`;
        }

        html += `
            <div class="bg-[#FAF8F8] border border-[#E5E7EB] rounded-xl p-3 sm:p-4 mt-3">
                <div class="flex items-center justify-between pb-2 border-b border-gray-200">
                    <div class="flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-[#700B1A]"></span>
                        <span class="font-black text-xs uppercase tracking-wider text-gray-800">BANS HERO</span>
                    </div>
                    <button type="button"
                            onclick="toggleBansVisibility()"
                            class="bg-white hover:bg-gray-100 border border-gray-200 text-gray-700 text-[10px] font-extrabold px-3 py-1 rounded-full flex items-center gap-1.5 transition shadow-2xs cursor-pointer">
                        <span id="btnToggleBansIcon">🙈</span>
                        <span id="btnToggleBansText">Hide</span>
                    </button>
                </div>

                <div id="modalBansContainer" class="space-y-2.5 pt-3">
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
                let bHtml = `<div class="flex items-center gap-1 ${alignEnd ? 'justify-end' : 'justify-start'} min-w-[125px] sm:min-w-[155px]">`;
                details.forEach(d => {
                    const portrait = safeModalImgSrc(resolveHeroImg(d.hero_name, d.hero_portrait), '');
                    const heroSafe = escHtml(d.hero_name);
                    bHtml += `
                        <div class="relative group/b flex-shrink-0" title="${heroSafe}">
                            <div class="w-6 h-6 sm:w-7 sm:h-7 rounded-md border border-gray-300 overflow-hidden bg-gray-100 shadow-2xs grayscale hover:grayscale-0 transition">
                                <img src="${portrait}"
                                     alt="${heroSafe}"
                                     data-hero-name="${heroSafe}"
                                     class="w-full h-full object-cover"
                                     onerror="onModalHeroImgError(this)">
                            </div>
                            <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-1.5 hidden group-hover/b:block bg-gray-900/90 text-white text-[10px] font-extrabold px-2 py-0.5 rounded shadow-lg whitespace-nowrap z-50 pointer-events-none">
                                ${heroSafe}
                            </div>
                        </div>
                    `;
                });
                bHtml += `</div>`;
                return bHtml;
            };

            html += `
                <div class="flex items-center justify-between gap-2 p-2 bg-white rounded-lg border border-gray-100">
                    ${renderHeroBans(team1Bans, false)}
                    <span class="text-[10px] font-bold text-gray-500 px-2 flex-shrink-0 text-center min-w-[50px]">
                        Game ${gNum}
                    </span>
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
        isBansVisible = true;
        const modal = document.getElementById('liquipediaMatchModal');
        const modalCard = document.getElementById('liquipediaMatchModalCard');
        modal.classList.remove('hidden');
        if (modalCard) modalCard.scrollTop = 0;
        document.body.style.overflow = 'hidden';
        if (window.__metaScoutLenis) window.__metaScoutLenis.stop();
    }

    document.addEventListener('DOMContentLoaded', function() {
        const filterElem = document.getElementById('adminStageFilter');
        filterAdminByStage(filterElem ? filterElem.value : 'all');
    });
</script>
@endsection
