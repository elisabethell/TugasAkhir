@extends('layouts.app')

@section('title', 'List Hero - MetaScout: Land of Dawn')

@section('content')
<div class="space-y-5">

    <!-- 1. PAGE TITLE & TOTAL BADGE -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 pt-2">
        <div>
            <h1 data-gsap-words="hero" class="text-3xl sm:text-4xl font-black text-[#18181B] tracking-tight">
                List Hero
            </h1>
        </div>

        <div data-count-scope class="flex items-center gap-2 text-xs font-bold text-gray-700 bg-white border border-[#F3E8E8] rounded-full px-4 py-1.5 shadow-sm self-start sm:self-auto">
            <svg class="w-4 h-4 text-[#700B1A]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
            </svg>
            <span class="tracking-wider uppercase text-[10px] text-gray-500 font-semibold">TOTAL:</span>
            <span data-count-int="{{ count($heroes) ?: 133 }}" class="font-extrabold text-[#18181B] tabular-nums" id="header-total-count">{{ count($heroes) ?: 133 }}</span>
        </div>
    </div>

    <!-- 2. COMPACT SEARCH & DROPDOWN FILTER TOOLBAR -->
    <div class="card-custom p-3.5 sm:p-4 flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
        <div class="relative flex-1 min-w-0">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </span>
            <input type="text"
                   id="heroSearchInput"
                   oninput="applyHeroFilters()"
                   placeholder="Cari nama hero, role, atau lane..."
                   class="w-full bg-[#FAF8F8] border border-[#F3E8E8] rounded-xl py-2 pl-10 pr-3 text-xs font-medium text-[#18181B] placeholder-gray-400 focus:outline-none focus:border-[#700B1A] transition">
        </div>

        <div class="flex items-center gap-2 flex-nowrap">
            <select id="roleFilterSelect"
                    onchange="applyHeroFilters()"
                    aria-label="Filter Role Hero"
                    class="flex-1 sm:flex-initial bg-[#FAF8F8] border border-[#F3E8E8] text-gray-700 text-xs font-bold rounded-xl px-3 py-2 focus:outline-none focus:border-[#700B1A] cursor-pointer min-w-0">
                <option value="all">Role: All</option>
                <option value="tank">Tank</option>
                <option value="fighter">Fighter</option>
                <option value="assassin">Assassin</option>
                <option value="mage">Mage</option>
                <option value="marksman">Marksman</option>
                <option value="support">Support</option>
            </select>

            <select id="laneFilterSelect"
                    onchange="applyHeroFilters()"
                    aria-label="Filter Lane Hero"
                    class="flex-1 sm:flex-initial bg-[#FAF8F8] border border-[#F3E8E8] text-gray-700 text-xs font-bold rounded-xl px-3 py-2 focus:outline-none focus:border-[#700B1A] cursor-pointer min-w-0">
                <option value="all">Lane: All</option>
                <option value="exp">Exp Lane</option>
                <option value="jungle">Jungle</option>
                <option value="mid">Mid Lane</option>
                <option value="gold">Gold Lane</option>
                <option value="roam">Roam</option>
            </select>

            <button type="button"
                    onclick="resetHeroFilters()"
                    title="Reset Filter"
                    aria-label="Reset Filter"
                    class="w-9 h-9 flex-shrink-0 bg-[#FAF8F8] hover:bg-[#FCECEE] text-gray-600 hover:text-[#700B1A] border border-[#F3E8E8] rounded-xl flex items-center justify-center transition cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
            </button>
        </div>
    </div>

    <!-- 3. FILTER SUMMARY STATUS -->
    <div class="flex items-center justify-between text-xs font-bold px-1 text-gray-500 flex-wrap gap-2">
        <div class="uppercase tracking-wider text-[11px]">
            <span class="text-[#18181B]" id="filterStatusLabel">ALL ROLES • ALL LANES</span>
            <span class="text-[10px] font-medium text-gray-400 normal-case ml-1.5">• Klik hero untuk lihat detail &amp; atribut</span>
        </div>
        <div class="text-gray-400 font-semibold text-[11px]">
            Showing <span class="text-[#18181B] font-bold" id="visibleCounter">30</span> of <span class="text-[#18181B] font-bold" id="totalCounter">{{ count($heroes) ?: 133 }}</span> heroes
        </div>
    </div>

    <!-- 4. COMPACT HERO PORTRAIT GRID (TAP TO EXPAND ROLE, LANE, SPECIALTY & ATTRIBUTES) -->
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3 items-start" id="heroesGrid">
        @forelse($heroes as $hero)
            @php
                $coachAttrs = [
                    ['label' => 'Sustainability', 'short' => 'SUS', 'val' => (int) ($hero->sustainability ?? 5), 'bar' => 'bg-emerald-500'],
                    ['label' => 'Attack Power',   'short' => 'ATK', 'val' => (int) ($hero->attack_power ?? 5),   'bar' => 'bg-rose-500'],
                    ['label' => 'Crowd Control',  'short' => 'CC',  'val' => (int) ($hero->crowd_control ?? 5),  'bar' => 'bg-amber-500'],
                    ['label' => 'Mobility',       'short' => 'MOB', 'val' => (int) ($hero->mobility ?? 5),       'bar' => 'bg-sky-500'],
                    ['label' => 'Lane Control',   'short' => 'LAN', 'val' => (int) ($hero->lane_control ?? 5),   'bar' => 'bg-purple-500'],
                ];
            @endphp
            <div data-motion-item="card"
                 role="button"
                 tabindex="0"
                 aria-expanded="false"
                 onclick="toggleHeroExpand(this)"
                 onkeydown="if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); toggleHeroExpand(this); }"
                 class="hero-card bg-white border border-[#F3E8E8] rounded-2xl p-3 shadow-sm hover:border-[#F8B4BD] transition-all flex flex-col cursor-pointer select-none"
                 data-name="{{ strtolower($hero->hero_name) }}"
                 data-role="{{ strtolower($hero->class) }}"
                 data-lane="{{ strtolower($hero->laning) }}"
                 data-spec="{{ strtolower(implode(' ', (array)$hero->specialties)) }}">

                <!-- Compact Collapsed Face Header -->
                <div class="flex items-center justify-between gap-2.5">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <img src="{{ $hero->portrait }}"
                             alt="{{ $hero->hero_name }}"
                             loading="lazy"
                             class="w-11 h-11 rounded-full object-cover bg-gray-100 border border-[#F3E8E8] shadow-xs flex-shrink-0"
                             onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($hero->hero_name) }}&background=700B1A&color=fff';">

                        <h3 class="font-extrabold text-xs sm:text-sm text-[#18181B] truncate leading-snug">
                            {{ $hero->hero_name }}
                        </h3>
                    </div>

                    <svg class="hero-chevron w-4 h-4 text-gray-400 flex-shrink-0 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </div>

                <!-- Expanded Detail Drawer (Role, Lane, Specialty & 5 Attributes) -->
                <div class="hero-card-detail hidden mt-3 pt-3 border-t border-[#FAF0F1] space-y-2.5 cursor-default" onclick="event.stopPropagation()">
                    <!-- Role & Lane -->
                    <div class="grid grid-cols-2 gap-2 text-[10.5px]">
                        <div class="bg-[#FAF8F8] border border-[#F3E8E8] rounded-xl px-2.5 py-1.5">
                            <div class="text-[9px] font-black uppercase tracking-wider text-gray-400">Role</div>
                            <div class="font-extrabold text-[#18181B] truncate mt-0.5">{{ $hero->class ?: $hero->primary_class }}</div>
                        </div>
                        <div class="bg-[#FAF8F8] border border-[#F3E8E8] rounded-xl px-2.5 py-1.5">
                            <div class="text-[9px] font-black uppercase tracking-wider text-gray-400">Lane</div>
                            <div class="font-extrabold text-[#18181B] truncate mt-0.5">{{ $hero->laning ?: 'Flex' }}</div>
                        </div>
                    </div>

                    <!-- Specialty Pills -->
                    <div class="flex items-center gap-1.5 flex-wrap">
                        @forelse((array) ($hero->specialties ?? []) as $sIdx => $spec)
                            <span class="{{ $sIdx === 0 ? 'bg-[#FDE8EB] text-[#700B1A]' : 'bg-[#F4F4F5] text-gray-700' }} text-[10px] font-bold px-2 py-0.5 rounded-md">
                                {{ $spec }}
                            </span>
                        @empty
                            <span class="bg-[#FDE8EB] text-[#700B1A] text-[10px] font-bold px-2 py-0.5 rounded-md">
                                Versatile
                            </span>
                        @endforelse
                    </div>

                    <!-- 5 Coach Attributes -->
                    <div class="bg-[#FAF8F8] border border-[#F3E8E8] rounded-xl p-2.5 space-y-1.5">
                        <div class="text-[9px] font-black uppercase tracking-wider text-gray-400">Atribut Hero (1–10)</div>
                        @foreach($coachAttrs as $attr)
                            <div class="space-y-0.5">
                                <div class="flex items-center justify-between text-[10px]">
                                    <span class="font-bold text-gray-600">{{ $attr['label'] }}</span>
                                    <span class="font-mono font-black text-[#18181B] tabular-nums">{{ $attr['val'] }}/10</span>
                                </div>
                                <div class="w-full h-1.5 rounded-full bg-gray-200/80 overflow-hidden">
                                    <div class="{{ $attr['bar'] }} h-full rounded-full" style="width: {{ min(100, max(0, $attr['val'] * 10)) }}%;"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center text-gray-400 font-semibold">
                Tidak ada data hero yang ditemukan.
            </div>
        @endforelse
    </div>

    <!-- 5. LOAD MORE & DRAFT AI BUTTON -->
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-4 border-t border-[#F3E8E8]">
        <div></div>

        <div class="flex items-center gap-3 flex-wrap justify-center">
            <button type="button"
                    id="loadMoreBtn"
                    onclick="loadMoreHeroes()"
                    class="bg-white hover:bg-[#FAF8F8] text-gray-700 border border-[#F3E8E8] text-xs font-bold uppercase tracking-wider px-5 py-2.5 rounded-full shadow-sm flex items-center gap-2 transition cursor-pointer">
                <span>LOAD MORE HEROES</span>
                <span class="text-[11px] text-gray-400 font-semibold" id="loadMoreInfo">(SHOWING 30 OF {{ count($heroes) ?: 133 }})</span>
                <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>

            <a href="{{ route('draft.recommendation') }}"
               class="bg-[#700B1A] hover:bg-[#550713] text-white text-xs font-extrabold uppercase tracking-wider px-5 py-2.5 rounded-full shadow-sm flex items-center gap-2 transition">
                <span>Buka Draft AI</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                </svg>
            </a>
        </div>
    </div>

</div>

@push('scripts')
<script>
    let visibleLimit = 30;
    const cards = Array.from(document.querySelectorAll('.hero-card'));

    function toggleHeroExpand(card) {
        if (!card) return;
        const detail = card.querySelector('.hero-card-detail');
        const chevron = card.querySelector('.hero-chevron');
        if (!detail) return;

        const isExpanded = card.getAttribute('aria-expanded') === 'true';
        const nextExpanded = !isExpanded;

        card.setAttribute('aria-expanded', nextExpanded ? 'true' : 'false');
        detail.classList.toggle('hidden', !nextExpanded);
        card.classList.toggle('col-span-2', nextExpanded);
        card.classList.toggle('sm:col-span-1', nextExpanded);
        card.classList.toggle('border-[#700B1A]', nextExpanded);

        if (chevron) {
            chevron.style.transform = nextExpanded ? 'rotate(180deg)' : '';
        }
    }

    function resetHeroFilters() {
        document.getElementById('heroSearchInput').value = '';
        document.getElementById('roleFilterSelect').value = 'all';
        document.getElementById('laneFilterSelect').value = 'all';
        visibleLimit = 30;
        applyHeroFilters();
    }

    function applyHeroFilters() {
        const query = (document.getElementById('heroSearchInput').value || '').toLowerCase().trim();
        const currentRole = (document.getElementById('roleFilterSelect').value || 'all').toLowerCase();
        const currentLane = (document.getElementById('laneFilterSelect').value || 'all').toLowerCase();
        const matched = [];

        cards.forEach(card => {
            const name = card.dataset.name || '';
            const role = card.dataset.role || '';
            const lane = card.dataset.lane || '';
            const spec = card.dataset.spec || '';

            const matchQuery = !query || name.includes(query) || role.includes(query) || lane.includes(query) || spec.includes(query);
            const matchRole = currentRole === 'all' || role.includes(currentRole);
            const matchLane = currentLane === 'all' || lane.includes(currentLane);

            if (matchQuery && matchRole && matchLane) {
                matched.push(card);
            } else {
                card.style.display = 'none';
            }
        });

        matched.forEach((card, idx) => {
            card.style.display = idx < visibleLimit ? 'flex' : 'none';
        });

        const visibleCount = Math.min(matched.length, visibleLimit);
        document.getElementById('visibleCounter').textContent = visibleCount;
        document.getElementById('totalCounter').textContent = matched.length;
        document.getElementById('loadMoreInfo').textContent = `(SHOWING ${visibleCount} OF ${matched.length})`;

        const roleText = currentRole === 'all' ? 'ALL ROLES' : currentRole.toUpperCase();
        const laneText = currentLane === 'all' ? 'ALL LANES' : currentLane.toUpperCase() + ' LANE';
        document.getElementById('filterStatusLabel').textContent = `${roleText} • ${laneText}`;

        const loadMoreBtn = document.getElementById('loadMoreBtn');
        loadMoreBtn.style.display = (visibleLimit >= matched.length) ? 'none' : 'inline-flex';
    }

    function loadMoreHeroes() {
        visibleLimit += 30;
        applyHeroFilters();
    }

    document.addEventListener('DOMContentLoaded', () => {
        applyHeroFilters();
    });
</script>
@endpush
@endsection
