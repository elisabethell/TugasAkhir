{{-- resources/views/components/sidebar.blade.php --}}
<style>
    #metaSidebar {
        width: 238px;
        transition: width 280ms cubic-bezier(0.22, 1, 0.36, 1), background-color 220ms ease, border-color 220ms ease;
    }
    #metaSidebar[data-collapsed="true"] {
        width: 72px;
    }
    #metaSidebar .sidebar-text {
        opacity: 1;
        max-width: 170px;
        transition: opacity 200ms ease, max-width 240ms cubic-bezier(0.22, 1, 0.36, 1), margin 200ms ease;
        white-space: nowrap;
        overflow: hidden;
    }
    #metaSidebar[data-collapsed="true"] .sidebar-text {
        opacity: 0;
        max-width: 0;
        margin: 0 !important;
        pointer-events: none;
    }
    #metaSidebar .sidebar-item {
        transform-origin: center center;
        transition:
            transform 260ms cubic-bezier(0.34, 1.56, 0.64, 1),
            background-color 180ms ease,
            color 180ms ease,
            box-shadow 220ms ease;
    }
    #metaSidebar[data-collapsed="true"] .sidebar-item,
    #metaSidebar[data-collapsed="true"] .sidebar-brand-link {
        justify-content: center;
        padding-left: 0;
        padding-right: 0;
        gap: 0;
    }
    #metaSidebar[data-collapsed="true"] .sidebar-header {
        flex-direction: column;
        gap: 10px;
        align-items: center;
    }
    #metaSidebar[data-collapsed="true"] .sidebar-toggle-icon {
        transform: rotate(180deg);
    }
    #metaSidebar .sidebar-tooltip {
        display: none;
    }
    #metaSidebar[data-collapsed="true"] .sidebar-item:hover .sidebar-tooltip {
        display: inline-flex;
    }

    /* macOS Dock Pop-Forward Magnification When Minimized */
    #metaSidebar[data-collapsed="true"] .sidebar-item:hover {
        transform: translateX(7px) scale(1.26);
        z-index: 45;
        box-shadow: 0 12px 24px -6px rgba(112, 11, 26, 0.30), 0 4px 10px rgba(0, 0, 0, 0.14);
    }
    #metaSidebar[data-collapsed="true"] .sidebar-item:has(+ .sidebar-item:hover),
    #metaSidebar[data-collapsed="true"] .sidebar-item:hover + .sidebar-item {
        transform: translateX(2.5px) scale(1.09);
        z-index: 35;
    }
    html.theme-dark #metaSidebar[data-collapsed="true"] .sidebar-item:hover {
        box-shadow: 0 14px 28px -6px rgba(0, 0, 0, 0.85), 0 0 16px -2px rgba(225, 29, 72, 0.38);
    }

    /* Toggle pill switch styling */
    #metaSidebar[data-collapsed="true"] .theme-switch-track {
        display: none;
    }
    .theme-switch-track {
        width: 34px;
        height: 19px;
        border-radius: 9999px;
        background-color: #E5E7EB;
        padding: 2px;
        display: inline-flex;
        align-items: center;
        transition: background-color 220ms ease;
        flex-shrink: 0;
    }
    html.theme-dark .theme-switch-track {
        background-color: #9F1239;
    }
    .theme-switch-thumb {
        width: 15px;
        height: 15px;
        border-radius: 9999px;
        background-color: #FFFFFF;
        box-shadow: 0 1px 3px rgba(0,0,0,0.22);
        transition: transform 240ms cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    html.theme-dark .theme-switch-thumb {
        transform: translateX(15px);
    }
</style>

@php
    $isAdminSidebar = request()->routeIs('admin.*') || (session('admin_logged_in') && request()->routeIs('matches'));
@endphp

<aside id="metaSidebar"
       data-collapsed="false"
       class="sticky top-5 z-30 flex-shrink-0 bg-white border border-[#F3E8E8] rounded-3xl p-3 shadow-sm flex flex-col justify-between min-h-[calc(100vh-2.5rem)]">

    <div class="space-y-4">
        <!-- Brand Header + Collapse Toggle -->
        <div class="sidebar-header flex items-center justify-between gap-2 px-1 pt-1">
            <a href="{{ $isAdminSidebar ? route('admin.dashboard') : route('landing') }}" class="sidebar-brand-link flex items-center gap-2.5 group min-w-0" title="{{ $isAdminSidebar ? 'Dashboard Admin' : 'Kembali ke Landing Page' }}">
                <span class="w-9 h-9 rounded-xl bg-[#700B1A] text-white flex items-center justify-center font-black text-xs tracking-tight shadow-sm shadow-[#700B1A]/25 flex-shrink-0">
                    M
                </span>
                <div class="sidebar-text flex flex-col min-w-0">
                    <span class="font-black text-xs tracking-wider text-[#18181B] group-hover:text-[#700B1A] transition-colors uppercase leading-none">
                        METASCOUT
                    </span>
                    <span class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mt-1 leading-none">
                        {{ $isAdminSidebar ? 'ADMIN' : 'MPL ID' }}
                    </span>
                </div>
            </a>

            <button type="button"
                    id="sidebarToggleBtn"
                    onclick="toggleMetaSidebar()"
                    title="Kecilkan / Besarkan Sidebar"
                    class="w-7 h-7 rounded-lg bg-[#FAF8F8] hover:bg-[#FCECEE] border border-[#F3E8E8] text-gray-500 hover:text-[#700B1A] flex items-center justify-center transition-colors flex-shrink-0 cursor-pointer">
                <svg class="sidebar-toggle-icon w-3.5 h-3.5 transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
                </svg>
            </button>
        </div>

        @if(!$isAdminSidebar)
            <!-- Liquipedia Link -->
            <a href="https://liquipedia.net/mobilelegends"
               target="_blank"
               rel="noopener noreferrer"
               class="sidebar-item relative flex items-center gap-2.5 px-3 py-2 rounded-xl bg-[#F5F8FC] hover:bg-[#EBF2FA] border border-[#D0E1F5] group"
               title="Data Bersumber dari Liquipedia">
                <img src="/images/liquipedia_logo.png" alt="Liquipedia" class="w-4 h-4 object-contain flex-shrink-0">
                <span class="sidebar-text font-black text-[10px] text-[#0A285F] group-hover:text-[#0072CE] tracking-wider uppercase">
                    LIQUIPEDIA
                </span>
                <span class="sidebar-tooltip absolute left-[calc(100%+14px)] z-50 px-2.5 py-1 rounded-lg bg-[#18181B] text-white text-[10px] font-bold uppercase tracking-wider whitespace-nowrap shadow-md pointer-events-none">
                    Liquipedia
                </span>
            </a>
        @endif

        <div class="border-t border-[#F3E8E8]"></div>

        <!-- Main Navigation -->
        <nav class="space-y-1.5">
            @if($isAdminSidebar)
                <!-- Dashboard Admin -->
                <a href="{{ route('admin.dashboard') }}"
                   class="sidebar-item relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-extrabold uppercase tracking-wider {{ request()->routeIs('admin.dashboard') ? 'bg-[#700B1A] text-white shadow-sm' : 'text-gray-600 hover:text-[#700B1A] hover:bg-[#FCECEE]' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                    </svg>
                    <span class="sidebar-text">DASHBOARD ADMIN</span>
                    <span class="sidebar-tooltip absolute left-[calc(100%+14px)] z-50 px-2.5 py-1 rounded-lg bg-[#18181B] text-white text-[10px] font-bold uppercase tracking-wider whitespace-nowrap shadow-md pointer-events-none">
                        Dashboard Admin
                    </span>
                </a>

                <!-- Dataset Pertandingan Match -->
                <a href="{{ route('matches') }}"
                   class="sidebar-item relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-extrabold uppercase tracking-wider {{ request()->routeIs('matches') ? 'bg-[#700B1A] text-white shadow-sm' : 'text-gray-600 hover:text-[#700B1A] hover:bg-[#FCECEE]' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.504-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.003 0H9.497m5.003 0a3 3 0 002.993-2.658L18 7.5H6l.507 5.217A3 3 0 009.497 15.375m7.5-7.875v-1.5a2.25 2.25 0 00-2.25-2.25h-5.25a2.25 2.25 0 00-2.25 2.25v1.5m9.75 0H4.5"/>
                    </svg>
                    <span class="sidebar-text">DATASET MATCH</span>
                    <span class="sidebar-tooltip absolute left-[calc(100%+14px)] z-50 px-2.5 py-1 rounded-lg bg-[#18181B] text-white text-[10px] font-bold uppercase tracking-wider whitespace-nowrap shadow-md pointer-events-none">
                        Dataset Pertandingan Match
                    </span>
                </a>

                <!-- Manajemen Hero -->
                <a href="{{ route('admin.heroes') }}"
                   class="sidebar-item relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-extrabold uppercase tracking-wider {{ request()->routeIs('admin.heroes*') ? 'bg-[#700B1A] text-white shadow-sm' : 'text-gray-600 hover:text-[#700B1A] hover:bg-[#FCECEE]' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75"/>
                    </svg>
                    <span class="sidebar-text">MANAJEMEN HERO</span>
                    <span class="sidebar-tooltip absolute left-[calc(100%+14px)] z-50 px-2.5 py-1 rounded-lg bg-[#18181B] text-white text-[10px] font-bold uppercase tracking-wider whitespace-nowrap shadow-md pointer-events-none">
                        Manajemen Hero
                    </span>
                </a>
            @else
                <!-- Landing Page -->
            <a href="{{ route('landing') }}"
               class="sidebar-item relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-extrabold uppercase tracking-wider {{ request()->routeIs('landing') ? 'bg-[#700B1A] text-white shadow-sm' : 'text-gray-600 hover:text-[#700B1A] hover:bg-[#FCECEE]' }}">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253"/>
                </svg>
                <span class="sidebar-text">BERANDA</span>
                <span class="sidebar-tooltip absolute left-[calc(100%+14px)] z-50 px-2.5 py-1 rounded-lg bg-[#18181B] text-white text-[10px] font-bold uppercase tracking-wider whitespace-nowrap shadow-md pointer-events-none">
                    Beranda
                </span>
            </a>

            <!-- Homepage / Dashboard -->
            <a href="{{ route('home') }}"
               class="sidebar-item relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-extrabold uppercase tracking-wider {{ request()->routeIs('home') || request()->routeIs('dashboard') ? 'bg-[#700B1A] text-white shadow-sm' : 'text-gray-600 hover:text-[#700B1A] hover:bg-[#FCECEE]' }}">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75"/>
                </svg>
                <span class="sidebar-text">DASHBOARD</span>
                <span class="sidebar-tooltip absolute left-[calc(100%+14px)] z-50 px-2.5 py-1 rounded-lg bg-[#18181B] text-white text-[10px] font-bold uppercase tracking-wider whitespace-nowrap shadow-md pointer-events-none">
                    Dashboard
                </span>
            </a>

            <!-- Rekomendasi Draft -->
            <a href="{{ route('draft.recommendation') }}"
               class="sidebar-item relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-extrabold uppercase tracking-wider {{ (request()->routeIs('draft.recommendation') || request()->routeIs('draft.recommendation.preview') || request()->routeIs('draft.analyzer')) ? 'bg-[#700B1A] text-white shadow-sm' : 'text-gray-600 hover:text-[#700B1A] hover:bg-[#FCECEE]' }}">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/>
                </svg>
                <span class="sidebar-text">REKOMENDASI DRAFT</span>
                <span class="sidebar-tooltip absolute left-[calc(100%+14px)] z-50 px-2.5 py-1 rounded-lg bg-[#18181B] text-white text-[10px] font-bold uppercase tracking-wider whitespace-nowrap shadow-md pointer-events-none">
                    Rekomendasi Draft
                </span>
            </a>

            <!-- List Hero -->
            <a href="{{ route('heroes') }}"
               class="sidebar-item relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-extrabold uppercase tracking-wider {{ request()->routeIs('heroes') ? 'bg-[#700B1A] text-white shadow-sm' : 'text-gray-600 hover:text-[#700B1A] hover:bg-[#FCECEE]' }}">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                </svg>
                <span class="sidebar-text">LIST HERO</span>
                <span class="sidebar-tooltip absolute left-[calc(100%+14px)] z-50 px-2.5 py-1 rounded-lg bg-[#18181B] text-white text-[10px] font-bold uppercase tracking-wider whitespace-nowrap shadow-md pointer-events-none">
                    List Hero
                </span>
            </a>

            <!-- Statistik Hero -->
            <a href="{{ route('hero.statistics') }}"
               class="sidebar-item relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-extrabold uppercase tracking-wider {{ request()->routeIs('hero.statistics') ? 'bg-[#700B1A] text-white shadow-sm' : 'text-gray-600 hover:text-[#700B1A] hover:bg-[#FCECEE]' }}">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A2.25 2.25 0 013 18.75v-5.625zM16.5 7.5V18.75m0 0A2.25 2.25 0 0114.25 21h-2.25a2.25 2.25 0 01-2.25-2.25V9.75m6 9a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25h-2.25a2.25 2.25 0 00-2.25 2.25v1.5m6 0v7.5"/>
                </svg>
                <span class="sidebar-text">STATISTIK HERO</span>
                <span class="sidebar-tooltip absolute left-[calc(100%+14px)] z-50 px-2.5 py-1 rounded-lg bg-[#18181B] text-white text-[10px] font-bold uppercase tracking-wider whitespace-nowrap shadow-md pointer-events-none">
                    Statistik Hero
                </span>
            </a>

            <!-- Data Turnamen -->
            <a href="{{ route('matches') }}"
               class="sidebar-item relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-extrabold uppercase tracking-wider {{ request()->routeIs('matches') ? 'bg-[#700B1A] text-white shadow-sm' : 'text-gray-600 hover:text-[#700B1A] hover:bg-[#FCECEE]' }}">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.504-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.003 0H9.497m5.003 0a3 3 0 002.993-2.658L18 7.5H6l.507 5.217A3 3 0 009.497 15.375m7.5-7.875v-1.5a2.25 2.25 0 00-2.25-2.25h-5.25a2.25 2.25 0 00-2.25 2.25v1.5m9.75 0H4.5"/>
                </svg>
                <span class="sidebar-text">DATA TURNAMEN</span>
                <span class="sidebar-tooltip absolute left-[calc(100%+14px)] z-50 px-2.5 py-1 rounded-lg bg-[#18181B] text-white text-[10px] font-bold uppercase tracking-wider whitespace-nowrap shadow-md pointer-events-none">
                    Data Turnamen
                </span>
            </a>
            @endif
        </nav>
    </div>

    <!-- Bottom Theme Toggle + Admin Action -->
    <div class="pt-3 border-t border-[#F3E8E8] space-y-2">

        <!-- Light / Dark Mode Toggle (Diatas Login Admin) -->
        <button type="button"
                id="sidebarThemeToggle"
                onclick="toggleMetaTheme()"
                role="switch"
                aria-checked="false"
                title="Ganti Dark / Light Mode"
                class="sidebar-item relative w-full flex items-center justify-between gap-2.5 px-3 py-2 rounded-xl bg-[#FAF8F8] hover:bg-[#FCECEE] text-gray-700 hover:text-[#700B1A] border border-[#F3E8E8] text-[11px] font-extrabold uppercase tracking-wider cursor-pointer">
            <span class="flex items-center gap-2.5 min-w-0">
                <!-- Sun icon (shown in dark mode) -->
                <svg id="sidebarIconSun" class="w-4 h-4 flex-shrink-0 hidden text-amber-400" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/>
                </svg>
                <!-- Moon icon (shown in light mode) -->
                <svg id="sidebarIconMoon" class="w-4 h-4 flex-shrink-0 text-[#700B1A]" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z"/>
                </svg>
                <span id="sidebarThemeLabel" class="sidebar-text">DARK MODE</span>
            </span>
            <span class="theme-switch-track">
                <span class="theme-switch-thumb"></span>
            </span>
            <span id="sidebarThemeTooltip" class="sidebar-tooltip absolute left-[calc(100%+14px)] z-50 px-2.5 py-1 rounded-lg bg-[#18181B] text-white text-[10px] font-bold uppercase tracking-wider whitespace-nowrap shadow-md pointer-events-none">
                Dark Mode
            </span>
        </button>

        @if(session('admin_logged_in'))
            @if(!$isAdminSidebar)
                <a href="{{ route('admin.dashboard') }}"
                   class="sidebar-item relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-[11px] font-extrabold uppercase tracking-wider bg-[#FAF8F8] hover:bg-[#FCECEE] text-[#700B1A] border border-[#F8B4BD]">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                    </svg>
                    <span class="sidebar-text">ADMIN CONSOLE</span>
                    <span class="sidebar-tooltip absolute left-[calc(100%+14px)] z-50 px-2.5 py-1 rounded-lg bg-[#18181B] text-white text-[10px] font-bold uppercase tracking-wider whitespace-nowrap shadow-md pointer-events-none">
                        Admin Console
                    </span>
                </a>
            @endif
            <a href="{{ route('admin.logout') }}"
               class="sidebar-item relative flex items-center gap-3 px-3 py-2 rounded-xl bg-[#FAF8F8] hover:bg-[#FCECEE] text-gray-700 hover:text-[#700B1A] border border-[#E5E7EB] text-[11px] font-extrabold uppercase tracking-wider">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/>
                </svg>
                <span class="sidebar-text">LOGOUT</span>
                <span class="sidebar-tooltip absolute left-[calc(100%+14px)] z-50 px-2.5 py-1 rounded-lg bg-[#18181B] text-white text-[10px] font-bold uppercase tracking-wider whitespace-nowrap shadow-md pointer-events-none">
                    Logout
                </span>
            </a>
        @else
            <a href="{{ route('login') }}"
               class="sidebar-item relative flex items-center gap-3 px-3 py-2.5 rounded-xl bg-[#FAF8F8] hover:bg-[#FCECEE] text-gray-800 hover:text-[#700B1A] border border-[#E5E7EB] text-[11px] font-extrabold uppercase tracking-wider">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                </svg>
                <span class="sidebar-text">LOGIN ADMIN</span>
                <span class="sidebar-tooltip absolute left-[calc(100%+14px)] z-50 px-2.5 py-1 rounded-lg bg-[#18181B] text-white text-[10px] font-bold uppercase tracking-wider whitespace-nowrap shadow-md pointer-events-none">
                    Login Admin
                </span>
            </a>
        @endif
    </div>
</aside>

<script>
(function () {
    const sidebar = document.getElementById('metaSidebar');
    if (!sidebar) return;

    const STORAGE_KEY = 'metascout_sidebar_manual';
    const THEME_KEY = 'metascout_theme';

    function applySidebarState() {
        const isSmallViewport = window.innerWidth < 1024;
        const manualChoice = localStorage.getItem(STORAGE_KEY);

        let shouldCollapse = isSmallViewport;
        if (!isSmallViewport && manualChoice !== null) {
            shouldCollapse = manualChoice === 'collapsed';
        }
        sidebar.dataset.collapsed = shouldCollapse ? 'true' : 'false';
    }

    function syncThemeUI() {
        const isDark = document.documentElement.classList.contains('theme-dark');
        const toggleBtn = document.getElementById('sidebarThemeToggle');
        const sun = document.getElementById('sidebarIconSun');
        const moon = document.getElementById('sidebarIconMoon');
        const label = document.getElementById('sidebarThemeLabel');
        const tooltip = document.getElementById('sidebarThemeTooltip');

        if (toggleBtn) toggleBtn.setAttribute('aria-checked', isDark ? 'true' : 'false');
        if (sun) sun.classList.toggle('hidden', !isDark);
        if (moon) moon.classList.toggle('hidden', isDark);
        if (label) label.textContent = isDark ? 'LIGHT MODE' : 'DARK MODE';
        if (tooltip) tooltip.textContent = isDark ? 'Light Mode' : 'Dark Mode';
    }

    window.toggleMetaSidebar = function () {
        const nextCollapsed = sidebar.dataset.collapsed !== 'true';
        sidebar.dataset.collapsed = nextCollapsed ? 'true' : 'false';
        if (window.innerWidth >= 1024) {
            localStorage.setItem(STORAGE_KEY, nextCollapsed ? 'collapsed' : 'expanded');
        }
        if (window.ScrollTrigger) {
            setTimeout(() => window.ScrollTrigger.refresh(), 300);
        }
    };

    window.setMetaTheme = function (theme) {
        const isDark = theme === 'dark';
        document.documentElement.classList.toggle('theme-dark', isDark);
        try {
            localStorage.setItem(THEME_KEY, isDark ? 'dark' : 'light');
        } catch (e) {}
        syncThemeUI();
        window.dispatchEvent(new CustomEvent('metascout:theme-change', { detail: { theme: isDark ? 'dark' : 'light' } }));
    };

    window.toggleMetaTheme = function () {
        const isDark = document.documentElement.classList.contains('theme-dark');
        window.setMetaTheme(isDark ? 'light' : 'dark');
    };

    applySidebarState();
    syncThemeUI();
    window.addEventListener('resize', applySidebarState);
})();
</script>
