{{-- resources/views/components/sidebar.blade.php --}}
<style>
    /* iOS Liquid Glass Sidebar Shell */
    #metaSidebar {
        width: 238px;
        overflow: visible;
        background: rgba(15, 20, 34, 0.58) !important;
        backdrop-filter: blur(28px) saturate(180%);
        -webkit-backdrop-filter: blur(28px) saturate(180%);
        border: 1px solid rgba(255, 255, 255, 0.14) !important;
        box-shadow:
            inset 0 1px 0 rgba(255, 255, 255, 0.22),
            inset 0 -1px 0 rgba(255, 255, 255, 0.05),
            0 16px 40px rgba(0, 0, 0, 0.42) !important;
        transition: width 280ms cubic-bezier(0.22, 1, 0.36, 1), border-color 220ms ease;
    }
    #metaSidebar[data-collapsed="true"] {
        width: 72px;
    }
    #mobileHeaderBar,
    #mobileDropdownMenu {
        background: rgba(15, 20, 34, 0.72) !important;
        backdrop-filter: blur(24px) saturate(180%);
        -webkit-backdrop-filter: blur(24px) saturate(180%);
        border: 1px solid rgba(255, 255, 255, 0.14) !important;
        box-shadow:
            inset 0 1px 0 rgba(255, 255, 255, 0.20),
            0 14px 36px rgba(0, 0, 0, 0.45) !important;
    }

    #metaSidebar .sidebar-text {
        opacity: 1;
        max-width: 170px;
        transition: opacity 200ms ease, max-width 240ms cubic-bezier(0.22, 1, 0.36, 1), margin 200ms ease, transform 280ms cubic-bezier(0.22, 1, 0.36, 1);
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
        transform-origin: left center;
        transition:
            transform 220ms cubic-bezier(0.22, 1, 0.36, 1),
            background-color 220ms ease,
            border-color 220ms ease,
            color 220ms ease,
            box-shadow 260ms ease;
        will-change: transform;
    }
    #metaSidebar .nav-icon {
        transform-origin: center center;
        transition: transform 220ms cubic-bezier(0.22, 1, 0.36, 1), color 220ms ease;
        will-change: transform;
    }
    #metaSidebar .liquid-glass-nav-item {
        color: rgba(203, 213, 225, 0.72) !important;
        background: transparent !important;
        border: 1px solid transparent !important;
    }
    #metaSidebar .liquid-glass-nav-item:hover {
        color: #FFFFFF !important;
        background: rgba(255, 255, 255, 0.11) !important;
        border-color: rgba(255, 255, 255, 0.16) !important;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.28), 0 4px 16px rgba(0, 0, 0, 0.22) !important;
    }
    #metaSidebar[data-collapsed="true"] .sidebar-item {
        transform-origin: center center;
    }
    #metaSidebar .liquid-glass-nav-active {
        background: linear-gradient(180deg, rgba(225, 29, 72, 0.88), rgba(180, 15, 55, 0.92)) !important;
        border: 1px solid rgba(255, 255, 255, 0.22) !important;
        color: #FFFFFF !important;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.35), 0 8px 22px rgba(225, 29, 72, 0.35) !important;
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
        display: inline-flex;
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transform: translateX(-6px) scale(0.96);
        background: rgba(18, 24, 41, 0.72);
        backdrop-filter: blur(20px) saturate(180%);
        -webkit-backdrop-filter: blur(20px) saturate(180%);
        border: 1px solid rgba(255, 255, 255, 0.16);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.22), 0 10px 28px rgba(0, 0, 0, 0.4);
        color: #FFFFFF;
        transition:
            opacity 200ms ease,
            transform 240ms cubic-bezier(0.22, 1, 0.36, 1),
            visibility 200ms ease;
    }
    #metaSidebar[data-collapsed="true"] .sidebar-item:hover .sidebar-tooltip {
        opacity: 1;
        visibility: visible;
        transform: translateX(0) scale(1);
    }

    /* Animated Mobile Top-Right Dropdown Navigation */
    #mobileDropdownBackdrop {
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: opacity 240ms ease, visibility 240ms ease;
    }
    #mobileDropdownBackdrop[data-open="true"] {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    }

    #mobileDropdownMenu {
        transform-origin: top right;
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transform: translateY(-10px) scale(0.95);
        transition:
            opacity 240ms cubic-bezier(0.22, 1, 0.36, 1),
            transform 300ms cubic-bezier(0.22, 1, 0.36, 1),
            visibility 240ms ease;
    }
    #mobileDropdownMenu[data-open="true"] {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
        transform: translateY(0) scale(1);
    }

    #mobileDropdownMenu .mobile-nav-item {
        opacity: 0;
        transform: translateY(-6px);
        transition:
            opacity 240ms cubic-bezier(0.22, 1, 0.36, 1),
            transform 280ms cubic-bezier(0.22, 1, 0.36, 1),
            background-color 180ms ease,
            color 180ms ease;
    }
    #mobileDropdownMenu[data-open="true"] .mobile-nav-item {
        opacity: 1;
        transform: translateY(0);
    }
    #mobileDropdownMenu[data-open="true"] .mobile-nav-item:nth-child(1) { transition-delay: 25ms; }
    #mobileDropdownMenu[data-open="true"] .mobile-nav-item:nth-child(2) { transition-delay: 50ms; }
    #mobileDropdownMenu[data-open="true"] .mobile-nav-item:nth-child(3) { transition-delay: 75ms; }
    #mobileDropdownMenu[data-open="true"] .mobile-nav-item:nth-child(4) { transition-delay: 100ms; }
    #mobileDropdownMenu[data-open="true"] .mobile-nav-item:nth-child(5) { transition-delay: 125ms; }
    #mobileDropdownMenu[data-open="true"] .mobile-nav-item:nth-child(6) { transition-delay: 150ms; }

    /* Hamburger -> Close X smooth morph */
    #mobileMenuBtn .hb-line {
        transform-origin: center;
        transition: transform 240ms cubic-bezier(0.22, 1, 0.36, 1), opacity 180ms ease;
    }
    #mobileMenuBtn[aria-expanded="true"] .hb-top {
        transform: translateY(5px) rotate(45deg);
    }
    #mobileMenuBtn[aria-expanded="true"] .hb-mid {
        opacity: 0;
        transform: scaleX(0.2);
    }
    #mobileMenuBtn[aria-expanded="true"] .hb-bot {
        transform: translateY(-5px) rotate(-45deg);
    }
</style>

@php
    $isAdminSidebar = request()->routeIs('admin.*') || (session('admin_logged_in') && request()->routeIs('matches'));

    $navItems = $isAdminSidebar ? [
        [
            'label' => 'DASHBOARD ADMIN',
            'tooltip' => 'Dashboard Admin',
            'href' => route('admin.dashboard'),
            'active' => request()->routeIs('admin.dashboard'),
            'icon' => 'M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z',
        ],
        [
            'label' => 'DATASET MATCH',
            'tooltip' => 'Dataset Pertandingan Match',
            'href' => route('matches'),
            'active' => request()->routeIs('matches'),
            'icon' => 'M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.504-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.003 0H9.497m5.003 0a3 3 0 002.993-2.658L18 7.5H6l.507 5.217A3 3 0 009.497 15.375m7.5-7.875v-1.5a2.25 2.25 0 00-2.25-2.25h-5.25a2.25 2.25 0 00-2.25 2.25v1.5m9.75 0H4.5',
        ],
        [
            'label' => 'MANAJEMEN HERO',
            'tooltip' => 'Manajemen Hero',
            'href' => route('admin.heroes'),
            'active' => request()->routeIs('admin.heroes*'),
            'icon' => 'M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75',
        ],
        [
            'label' => 'ROTASI MAP',
            'tooltip' => 'Rotasi Map (Active Pool)',
            'href' => route('admin.maps'),
            'active' => request()->routeIs('admin.maps*'),
            'icon' => 'M9 6.75V15m6-6v8.25m.503 3.498l4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 00-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0z',
        ],
    ] : [
        [
            'label' => 'BERANDA',
            'tooltip' => 'Beranda',
            'href' => route('landing'),
            'active' => request()->routeIs('landing'),
            'icon' => 'M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253',
        ],
        [
            'label' => 'DASHBOARD',
            'tooltip' => 'Dashboard',
            'href' => route('home'),
            'active' => request()->routeIs('home') || request()->routeIs('dashboard'),
            'icon' => 'M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75',
        ],
        [
            'label' => 'REKOMENDASI DRAFT',
            'tooltip' => 'Rekomendasi Draft',
            'href' => route('draft.recommendation'),
            'active' => request()->routeIs('draft.recommendation') || request()->routeIs('draft.recommendation.preview') || request()->routeIs('draft.analyzer'),
            'icon' => 'M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z',
        ],
        [
            'label' => 'LIST HERO',
            'tooltip' => 'List Hero',
            'href' => route('heroes'),
            'active' => request()->routeIs('heroes'),
            'icon' => 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z',
        ],
        [
            'label' => 'STATISTIK HERO',
            'tooltip' => 'Statistik Hero',
            'href' => route('hero.statistics'),
            'active' => request()->routeIs('hero.statistics'),
            'icon' => 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A2.25 2.25 0 013 18.75v-5.625zM16.5 7.5V18.75m0 0A2.25 2.25 0 0114.25 21h-2.25a2.25 2.25 0 01-2.25-2.25V9.75m6 9a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25h-2.25a2.25 2.25 0 00-2.25 2.25v1.5m6 0v7.5',
        ],
        [
            'label' => 'DATA TURNAMEN',
            'tooltip' => 'Data Turnamen',
            'href' => route('matches'),
            'active' => request()->routeIs('matches'),
            'icon' => 'M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.504-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.003 0H9.497m5.003 0a3 3 0 002.993-2.658L18 7.5H6l.507 5.217A3 3 0 009.497 15.375m7.5-7.875v-1.5a2.25 2.25 0 00-2.25-2.25h-5.25a2.25 2.25 0 00-2.25 2.25v1.5m9.75 0H4.5',
        ],
    ];
@endphp

<!-- Mobile Soft Backdrop -->
<div id="mobileDropdownBackdrop"
     data-open="false"
     onclick="toggleMobileDropdown(false)"
     class="md:hidden fixed inset-0 z-30 bg-black/45 backdrop-blur-[2px]"></div>

<!-- Mobile Top Navbar + Top-Right Animated Dropdown (< 768px) -->
<div class="md:hidden relative z-40 w-full">
    <header id="mobileHeaderBar" class="w-full rounded-2xl px-3.5 py-2.5 flex items-center justify-between gap-2 relative z-40">
        <a href="{{ $isAdminSidebar ? route('admin.dashboard') : route('landing') }}" class="flex items-center gap-2.5 min-w-0">
            <span class="w-8 h-8 rounded-xl bg-gradient-to-b from-[#E11D48] to-[#9F1239] text-white border border-white/20 flex items-center justify-center font-black text-xs tracking-tight shadow-[inset_0_1px_0_rgba(255,255,255,0.35),0_6px_16px_rgba(225,29,72,0.35)] flex-shrink-0">
                M
            </span>
            <div class="flex flex-col min-w-0">
                <span class="font-black text-xs tracking-wider text-white uppercase leading-none">
                    METASCOUT
                </span>
                <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mt-1 leading-none">
                    {{ $isAdminSidebar ? 'ADMIN' : 'MPL ID' }}
                </span>
            </div>
        </a>

        <div class="flex items-center gap-2 flex-shrink-0">
            @if(!$isAdminSidebar)
                <a href="https://liquipedia.net/mobilelegends"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-white/[0.08] hover:bg-white/[0.14] border border-white/[0.14] transition-colors"
                   title="Data Bersumber dari Liquipedia">
                    <img src="/images/liquipedia_logo.png" alt="Liquipedia" class="w-3.5 h-3.5 object-contain">
                    <span class="font-black text-[9.5px] text-white tracking-wider uppercase">LIQUIPEDIA</span>
                </a>
            @endif

            <button type="button"
                    id="mobileMenuBtn"
                    aria-expanded="false"
                    aria-controls="mobileDropdownMenu"
                    aria-label="Toggle Menu Navigasi"
                    onclick="toggleMobileDropdown()"
                    class="w-9 h-9 rounded-xl bg-white/[0.08] hover:bg-white/[0.15] border border-white/[0.14] text-slate-200 hover:text-white flex items-center justify-center transition-colors cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path class="hb-line hb-top" stroke-linecap="round" stroke-linejoin="round" d="M4 7h16"/>
                    <path class="hb-line hb-mid" stroke-linecap="round" stroke-linejoin="round" d="M4 12h16"/>
                    <path class="hb-line hb-bot" stroke-linecap="round" stroke-linejoin="round" d="M4 17h16"/>
                </svg>
            </button>
        </div>
    </header>

    <!-- Animated Dropdown Descending From Top-Right Button -->
    <div id="mobileDropdownMenu"
         data-open="false"
         role="menu"
         class="absolute right-0 top-[calc(100%+8px)] w-64 max-w-[calc(100vw-1.5rem)] bg-white border border-[#F3E8E8] rounded-2xl p-2.5 shadow-2xl z-40 space-y-2">
        <nav class="space-y-1">
            @foreach($navItems as $item)
                <a href="{{ $item['href'] }}"
                   onclick="toggleMobileDropdown(false)"
                   class="mobile-nav-item flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-[11px] font-extrabold uppercase tracking-wider {{ $item['active'] ? 'bg-gradient-to-b from-[#E11D48] to-[#9F1239] text-white border border-white/20 shadow-[inset_0_1px_0_rgba(255,255,255,0.3)]' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                    </svg>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <div class="pt-2 border-t border-white/10 space-y-1.5">
            @if(session('admin_logged_in'))
                @if(!$isAdminSidebar)
                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-[11px] font-extrabold uppercase tracking-wider bg-white/[0.06] hover:bg-white/12 text-slate-200 hover:text-white border border-white/10">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                        </svg>
                        <span>ADMIN CONSOLE</span>
                    </a>
                @endif
                <a href="{{ route('admin.logout') }}"
                   class="flex items-center gap-2.5 px-3 py-2 rounded-xl bg-white/[0.06] hover:bg-white/12 text-slate-200 hover:text-white border border-white/10 text-[11px] font-extrabold uppercase tracking-wider">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/>
                    </svg>
                    <span>LOGOUT</span>
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="flex items-center gap-2.5 px-3 py-2 rounded-xl bg-white/[0.06] hover:bg-white/12 text-slate-200 hover:text-white border border-white/10 text-[11px] font-extrabold uppercase tracking-wider">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                    </svg>
                    <span>LOGIN ADMIN</span>
                </a>
            @endif
        </div>
    </div>
</div>

<!-- Desktop & Tablet Collapsible Sidebar (>= 768px) -->
<aside id="metaSidebar"
       data-collapsed="false"
       class="hidden md:flex sticky top-5 z-30 flex-shrink-0 rounded-3xl p-3 flex-col justify-between min-h-[calc(100vh-2.5rem)]">

    <div class="space-y-4">
        <div class="sidebar-header flex items-center justify-between gap-2 px-1 pt-1">
            <a href="{{ $isAdminSidebar ? route('admin.dashboard') : route('landing') }}" class="sidebar-brand-link flex items-center gap-2.5 group min-w-0" title="{{ $isAdminSidebar ? 'Dashboard Admin' : 'Kembali ke Landing Page' }}">
                <span class="w-9 h-9 rounded-xl bg-gradient-to-b from-[#E11D48] to-[#9F1239] text-white border border-white/20 flex items-center justify-center font-black text-xs tracking-tight shadow-[inset_0_1px_0_rgba(255,255,255,0.35),0_6px_16px_rgba(225,29,72,0.35)] flex-shrink-0">
                    M
                </span>
                <div class="sidebar-text flex flex-col min-w-0">
                    <span class="font-black text-xs tracking-wider text-white group-hover:text-[#FDA4AF] transition-colors uppercase leading-none">
                        METASCOUT
                    </span>
                    <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mt-1 leading-none">
                        {{ $isAdminSidebar ? 'ADMIN' : 'MPL ID' }}
                    </span>
                </div>
            </a>

            <button type="button"
                    id="sidebarToggleBtn"
                    onclick="toggleMetaSidebar()"
                    title="Kecilkan / Besarkan Sidebar"
                    class="liquid-glass-nav-item w-7 h-7 rounded-lg flex items-center justify-center flex-shrink-0 cursor-pointer">
                <svg class="sidebar-toggle-icon nav-icon w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
                </svg>
            </button>
        </div>

        @if(!$isAdminSidebar)
            <a href="https://liquipedia.net/mobilelegends"
               target="_blank"
               rel="noopener noreferrer"
               class="sidebar-item sidebar-dock-item liquid-glass-nav-item relative flex items-center gap-2.5 px-3 py-2 rounded-xl group"
               title="Data Bersumber dari Liquipedia">
                <img src="/images/liquipedia_logo.png" alt="Liquipedia" class="nav-icon w-4 h-4 object-contain flex-shrink-0">
                <span class="sidebar-text font-black text-[10px] tracking-wider uppercase">
                    LIQUIPEDIA
                </span>
                <span class="sidebar-tooltip absolute left-[calc(100%+20px)] z-50 px-3 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-wider whitespace-nowrap">
                    Liquipedia
                </span>
            </a>
        @endif

        <div class="border-t border-white/10"></div>

        <nav id="metaSidebarNavList" class="space-y-1.5 overflow-visible">
            @foreach($navItems as $item)
                <a href="{{ $item['href'] }}"
                   class="sidebar-item sidebar-dock-item relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-extrabold uppercase tracking-wider {{ $item['active'] ? 'liquid-glass-nav-active' : 'liquid-glass-nav-item' }}">
                    <svg class="nav-icon w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                    </svg>
                    <span class="sidebar-text">{{ $item['label'] }}</span>
                    <span class="sidebar-tooltip absolute left-[calc(100%+20px)] z-50 px-3 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-wider whitespace-nowrap">
                        {{ $item['tooltip'] }}
                    </span>
                </a>
            @endforeach
        </nav>
    </div>

    <div class="pt-3 border-t border-white/10 space-y-2">
        @if(session('admin_logged_in'))
            @if(!$isAdminSidebar)
                <a href="{{ route('admin.dashboard') }}"
                   class="sidebar-item liquid-glass-nav-item relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-[11px] font-extrabold uppercase tracking-wider">
                    <svg class="nav-icon w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                    </svg>
                    <span class="sidebar-text">ADMIN CONSOLE</span>
                    <span class="sidebar-tooltip absolute left-[calc(100%+14px)] z-50 px-3 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-wider whitespace-nowrap">
                        Admin Console
                    </span>
                </a>
            @endif
            <a href="{{ route('admin.logout') }}"
               class="sidebar-item liquid-glass-nav-item relative flex items-center gap-3 px-3 py-2 rounded-xl text-[11px] font-extrabold uppercase tracking-wider">
                <svg class="nav-icon w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/>
                </svg>
                <span class="sidebar-text">LOGOUT</span>
                <span class="sidebar-tooltip absolute left-[calc(100%+14px)] z-50 px-3 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-wider whitespace-nowrap">
                    Logout
                </span>
            </a>
        @else
            <a href="{{ route('login') }}"
               class="sidebar-item liquid-glass-nav-item relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-[11px] font-extrabold uppercase tracking-wider">
                <svg class="nav-icon w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                </svg>
                <span class="sidebar-text">LOGIN ADMIN</span>
                <span class="sidebar-tooltip absolute left-[calc(100%+14px)] z-50 px-3 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-wider whitespace-nowrap">
                    Login Admin
                </span>
            </a>
        @endif
    </div>
</aside>

<script>
(function () {
    const sidebar = document.getElementById('metaSidebar');
    const menu = document.getElementById('mobileDropdownMenu');
    const backdrop = document.getElementById('mobileDropdownBackdrop');
    const menuBtn = document.getElementById('mobileMenuBtn');
    const STORAGE_KEY = 'metascout_sidebar_manual';
    const dockItems = sidebar ? Array.from(sidebar.querySelectorAll('.sidebar-dock-item')) : [];

    function resetDockTransforms() {
        dockItems.forEach((item) => {
            item.style.transform = '';
            item.style.zIndex = '';
            const icon = item.querySelector('.nav-icon');
            if (icon) icon.style.transform = '';
        });
    }

    function applySidebarState() {
        if (!sidebar) return;
        const isSmallViewport = window.innerWidth < 1024;
        const manualChoice = localStorage.getItem(STORAGE_KEY);

        let shouldCollapse = isSmallViewport;
        if (!isSmallViewport && manualChoice !== null) {
            shouldCollapse = manualChoice === 'collapsed';
        }
        sidebar.dataset.collapsed = shouldCollapse ? 'true' : 'false';
        resetDockTransforms();
    }

    window.toggleMetaSidebar = function () {
        if (!sidebar) return;
        const nextCollapsed = sidebar.dataset.collapsed !== 'true';
        sidebar.dataset.collapsed = nextCollapsed ? 'true' : 'false';
        resetDockTransforms();
        if (window.innerWidth >= 1024) {
            localStorage.setItem(STORAGE_KEY, nextCollapsed ? 'collapsed' : 'expanded');
        }
        if (window.ScrollTrigger) {
            setTimeout(() => window.ScrollTrigger.refresh(), 300);
        }
    };

    // macOS Dock Pointer-Proximity Magnification (Collapsed & Expanded)
    if (sidebar && dockItems.length) {
        let dockRaf = null;
        let lastClientY = null;

        const updateDockWave = () => {
            dockRaf = null;
            if (lastClientY === null) return;
            const isCollapsed = sidebar.dataset.collapsed === 'true';

            let activeIdx = -1;
            let bestDist = Infinity;
            dockItems.forEach((item, idx) => {
                const r = item.getBoundingClientRect();
                const cy = r.top + (r.height * 0.5);
                const d = Math.abs(lastClientY - cy);
                if (d < bestDist) {
                    bestDist = d;
                    activeIdx = idx;
                }
            });

            if (activeIdx === -1 || bestDist > 64) {
                resetDockTransforms();
                return;
            }

            dockItems.forEach((item, idx) => {
                const diff = Math.abs(idx - activeIdx);
                const icon = item.querySelector('.nav-icon');

                if (isCollapsed) {
                    if (icon) icon.style.transform = '';
                    if (diff === 0) {
                        item.style.transform = 'translateX(4px) scale(1.26)';
                        item.style.zIndex = '45';
                    } else if (diff === 1) {
                        item.style.transform = 'translateX(2px) scale(1.13)';
                        item.style.zIndex = '38';
                    } else if (diff === 2) {
                        item.style.transform = 'scale(1.04)';
                        item.style.zIndex = '32';
                    } else {
                        item.style.transform = '';
                        item.style.zIndex = '';
                    }
                } else {
                    if (diff === 0) {
                        item.style.transform = 'translateX(4px)';
                        item.style.zIndex = '40';
                        if (icon) icon.style.transform = 'scale(1.18)';
                    } else if (diff === 1) {
                        item.style.transform = 'translateX(2px)';
                        item.style.zIndex = '34';
                        if (icon) icon.style.transform = 'scale(1.07)';
                    } else {
                        item.style.transform = '';
                        item.style.zIndex = '';
                        if (icon) icon.style.transform = '';
                    }
                }
            });
        };

        const navZone = document.getElementById('metaSidebarNavList') || sidebar;
        sidebar.addEventListener('mousemove', (e) => {
            if (!e.target.closest('.sidebar-dock-item') && !e.target.closest('#metaSidebarNavList')) {
                if (lastClientY !== null) {
                    lastClientY = null;
                    resetDockTransforms();
                }
                return;
            }
            lastClientY = e.clientY;
            if (!dockRaf) dockRaf = requestAnimationFrame(updateDockWave);
        }, { passive: true });

        sidebar.addEventListener('mouseleave', () => {
            lastClientY = null;
            resetDockTransforms();
        });
    }

    window.toggleMobileDropdown = function (forceState) {
        if (!menu || !menuBtn || !backdrop) return;
        const isOpen = menu.dataset.open === 'true';
        const nextOpen = typeof forceState === 'boolean' ? forceState : !isOpen;
        const stateStr = nextOpen ? 'true' : 'false';

        menu.dataset.open = stateStr;
        backdrop.dataset.open = stateStr;
        menuBtn.setAttribute('aria-expanded', stateStr);
    };

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && menu && menu.dataset.open === 'true') {
            window.toggleMobileDropdown(false);
        }
    });

    applySidebarState();
    window.addEventListener('resize', function () {
        applySidebarState();
        if (window.innerWidth >= 768) {
            window.toggleMobileDropdown(false);
        }
    });
})();
</script>
