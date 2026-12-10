{{-- resources/views/components/page-loader.blade.php --}}
{{--
    From Uiverse.io by SelfMadeSystem - https://uiverse.io/SelfMadeSystem/pretty-treefrog-77
    MIT License, Copyright (c) SelfMadeSystem (SelfMadeSystem)
--}}
<style>
    .ms-uiverse-defs {
        position: absolute;
        width: 0;
        height: 0;
        overflow: hidden;
        pointer-events: none;
    }

    #metaScoutPageLoader {
        position: fixed;
        inset: 0;
        z-index: 9999;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 1rem;
        background: rgba(11, 13, 19, 0.72);
        -webkit-backdrop-filter: blur(6px);
        backdrop-filter: blur(6px);
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: opacity 280ms cubic-bezier(0.22, 1, 0.36, 1), visibility 280ms ease;
        user-select: none;
    }

    #metaScoutPageLoader[data-visible="true"] {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    }

    #metaScoutPageLoader[data-instant="true"] {
        transition: none !important;
    }

    .ms-uiverse-loader {
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0.25em 0;
    }

    .ms-uiverse-dash {
        stroke-dasharray: 240 120;
        stroke-dashoffset: 360;
        animation: msUiverseDashFlow 1.6s linear infinite;
        animation-delay: calc(var(--ms-idx, 0) * -0.14s);
        will-change: stroke-dashoffset;
    }

    .ms-uiverse-spin {
        stroke-dasharray: 230 130;
        stroke-dashoffset: 360;
        transform-box: view-box;
        transform-origin: 32px 32px;
        animation:
            msUiverseDashFlow 1.6s linear infinite,
            msUiverseSpinSmooth 2.4s linear infinite;
        will-change: stroke-dashoffset, transform;
    }

    @keyframes msUiverseDashFlow {
        0% {
            stroke-dashoffset: 360;
        }
        100% {
            stroke-dashoffset: 0;
        }
    }

    @keyframes msUiverseSpinSmooth {
        0% {
            transform: rotate(0deg);
        }
        100% {
            transform: rotate(360deg);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .ms-uiverse-dash,
        .ms-uiverse-spin {
            animation: none;
            stroke-dasharray: none;
            stroke-dashoffset: 0;
        }
    }
</style>

<div id="metaScoutPageLoader"
     data-visible="false"
     aria-live="polite"
     aria-hidden="true">

    <div class="ms-uiverse-loader gap-0.5 sm:gap-1" role="img" aria-label="MetaScout Loading">
        <svg height="0" width="0" viewBox="0 0 64 64" class="ms-uiverse-defs" aria-hidden="true">
            <defs xmlns="http://www.w3.org/2000/svg">
                <linearGradient gradientUnits="userSpaceOnUse" y2="6" x2="0" y1="58" x1="0" id="ms-grad-b">
                    <stop stop-color="#FB7185"></stop>
                    <stop stop-color="#700B1A" offset="1"></stop>
                </linearGradient>
                <linearGradient gradientUnits="userSpaceOnUse" y2="0" x2="0" y1="64" x1="0" id="ms-grad-c">
                    <stop stop-color="#FFE4E6"></stop>
                    <stop stop-color="#E11D48" offset="1"></stop>
                    <animateTransform
                        repeatCount="indefinite"
                        dur="3s"
                        values="0 32 32;360 32 32"
                        type="rotate"
                        attributeName="gradientTransform"></animateTransform>
                </linearGradient>
                <linearGradient gradientUnits="userSpaceOnUse" y2="6" x2="0" y1="58" x1="0" id="ms-grad-d">
                    <stop stop-color="#FAF8F8"></stop>
                    <stop stop-color="#F8B4BD" offset="1"></stop>
                </linearGradient>
            </defs>
        </svg>

        <!-- M -->
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 64 64" class="w-7 h-7 sm:w-11 sm:h-11 md:w-12 md:h-12 inline-block flex-shrink-0" style="--ms-idx: 0;">
            <path stroke-linejoin="round" stroke-linecap="round" stroke-width="8" stroke="rgba(255,255,255,0.12)" d="M 8 56 L 8 10 L 32 36 L 56 10 L 56 56"></path>
            <path stroke-linejoin="round" stroke-linecap="round" stroke-width="8" stroke="url(#ms-grad-b)" d="M 8 56 L 8 10 L 32 36 L 56 10 L 56 56" class="ms-uiverse-dash" pathLength="360"></path>
        </svg>

        <!-- E -->
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 64 64" class="w-7 h-7 sm:w-11 sm:h-11 md:w-12 md:h-12 inline-block flex-shrink-0" style="--ms-idx: 1;">
            <path stroke-linejoin="round" stroke-linecap="round" stroke-width="8" stroke="rgba(255,255,255,0.12)" d="M 52 10 H 14 V 54 H 52 M 14 32 H 44"></path>
            <path stroke-linejoin="round" stroke-linecap="round" stroke-width="8" stroke="url(#ms-grad-d)" d="M 52 10 H 14 V 54 H 52 M 14 32 H 44" class="ms-uiverse-dash" pathLength="360"></path>
        </svg>

        <!-- T -->
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 64 64" class="w-7 h-7 sm:w-11 sm:h-11 md:w-12 md:h-12 inline-block flex-shrink-0" style="--ms-idx: 2;">
            <path stroke-linejoin="round" stroke-linecap="round" stroke-width="8" stroke="rgba(255,255,255,0.12)" d="M 8 10 H 56 M 32 10 V 56"></path>
            <path stroke-linejoin="round" stroke-linecap="round" stroke-width="8" stroke="url(#ms-grad-b)" d="M 8 10 H 56 M 32 10 V 56" class="ms-uiverse-dash" pathLength="360"></path>
        </svg>

        <!-- A -->
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 64 64" class="w-7 h-7 sm:w-11 sm:h-11 md:w-12 md:h-12 inline-block flex-shrink-0" style="--ms-idx: 3;">
            <path stroke-linejoin="round" stroke-linecap="round" stroke-width="8" stroke="rgba(255,255,255,0.12)" d="M 10 56 L 32 8 L 54 56 M 18 39 H 46"></path>
            <path stroke-linejoin="round" stroke-linecap="round" stroke-width="8" stroke="url(#ms-grad-d)" d="M 10 56 L 32 8 L 54 56 M 18 39 H 46" class="ms-uiverse-dash" pathLength="360"></path>
        </svg>

        <!-- S -->
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 64 64" class="w-7 h-7 sm:w-11 sm:h-11 md:w-12 md:h-12 inline-block flex-shrink-0" style="--ms-idx: 4;">
            <path stroke-linejoin="round" stroke-linecap="round" stroke-width="8" stroke="rgba(255,255,255,0.12)" d="M 48 15 C 48 8, 16 8, 16 20 C 16 32, 48 30, 48 44 C 48 56, 16 56, 16 49"></path>
            <path stroke-linejoin="round" stroke-linecap="round" stroke-width="8" stroke="url(#ms-grad-b)" d="M 48 15 C 48 8, 16 8, 16 20 C 16 32, 48 30, 48 44 C 48 56, 16 56, 16 49" class="ms-uiverse-dash" pathLength="360"></path>
        </svg>

        <!-- C -->
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 64 64" class="w-7 h-7 sm:w-11 sm:h-11 md:w-12 md:h-12 inline-block flex-shrink-0" style="--ms-idx: 5;">
            <path stroke-linejoin="round" stroke-linecap="round" stroke-width="8" stroke="rgba(255,255,255,0.12)" d="M 50 16 C 42 7, 14 9, 14 32 C 14 55, 42 57, 50 48"></path>
            <path stroke-linejoin="round" stroke-linecap="round" stroke-width="8" stroke="url(#ms-grad-d)" d="M 50 16 C 42 7, 14 9, 14 32 C 14 55, 42 57, 50 48" class="ms-uiverse-dash" pathLength="360"></path>
        </svg>

        <!-- O (signature Uiverse spinning gradient ring) -->
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 64 64" class="w-7 h-7 sm:w-11 sm:h-11 md:w-12 md:h-12 inline-block flex-shrink-0">
            <path stroke-linejoin="round" stroke-linecap="round" stroke-width="9" stroke="rgba(255,255,255,0.12)" d="M 32 32 m 0 -24 a 24 24 0 1 1 0 48 a 24 24 0 1 1 0 -48"></path>
            <path stroke-linejoin="round" stroke-linecap="round" stroke-width="9" stroke="url(#ms-grad-c)" d="M 32 32 m 0 -24 a 24 24 0 1 1 0 48 a 24 24 0 1 1 0 -48" class="ms-uiverse-spin" pathLength="360"></path>
        </svg>

        <!-- U -->
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 64 64" class="w-7 h-7 sm:w-11 sm:h-11 md:w-12 md:h-12 inline-block flex-shrink-0" style="--ms-idx: 7;">
            <path stroke-linejoin="round" stroke-linecap="round" stroke-width="8" stroke="rgba(255,255,255,0.12)" d="M 12 10 V 36 C 12 50, 20 56, 32 56 C 44 56, 52 50, 52 36 V 10"></path>
            <path stroke-linejoin="round" stroke-linecap="round" stroke-width="8" stroke="url(#ms-grad-b)" d="M 12 10 V 36 C 12 50, 20 56, 32 56 C 44 56, 52 50, 52 36 V 10" class="ms-uiverse-dash" pathLength="360"></path>
        </svg>

        <!-- T -->
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 64 64" class="w-7 h-7 sm:w-11 sm:h-11 md:w-12 md:h-12 inline-block flex-shrink-0" style="--ms-idx: 8;">
            <path stroke-linejoin="round" stroke-linecap="round" stroke-width="8" stroke="rgba(255,255,255,0.12)" d="M 8 10 H 56 M 32 10 V 56"></path>
            <path stroke-linejoin="round" stroke-linecap="round" stroke-width="8" stroke="url(#ms-grad-d)" d="M 8 10 H 56 M 32 10 V 56" class="ms-uiverse-dash" pathLength="360"></path>
        </svg>
    </div>

    <span id="metaScoutLoaderSubtext" class="mt-2.5 text-[10px] font-extrabold tracking-[0.24em] uppercase text-white/75">
        LAND OF DAWN
    </span>
</div>

<script>
    (function () {
        if (window.__metaScoutLoaderBound) return;
        window.__metaScoutLoaderBound = true;

        let isNavigating = false;
        let safetyTimer = null;
        let entryTimer = null;

        function getLoader() {
            return document.getElementById('metaScoutPageLoader');
        }

        window.__showMetaScoutLoader = function (subtext, instant) {
            const loader = getLoader();
            if (!loader) return;
            const subEl = document.getElementById('metaScoutLoaderSubtext');
            if (subEl && subtext) {
                subEl.textContent = subtext;
            }
            if (instant) {
                loader.setAttribute('data-instant', 'true');
            } else {
                loader.removeAttribute('data-instant');
            }
            loader.setAttribute('data-visible', 'true');
            loader.setAttribute('aria-hidden', 'false');

            if (safetyTimer) clearTimeout(safetyTimer);
            safetyTimer = setTimeout(() => {
                window.__hideMetaScoutLoader();
            }, 12000);
        };

        window.__hideMetaScoutLoader = function () {
            isNavigating = false;
            const loader = getLoader();
            if (loader) {
                loader.removeAttribute('data-instant');
                loader.setAttribute('data-visible', 'false');
                loader.setAttribute('aria-hidden', 'true');
            }
            document.querySelectorAll('form[data-submitting="true"]').forEach((form) => {
                delete form.dataset.submitting;
                form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach((btn) => {
                    btn.disabled = false;
                    btn.classList.remove('opacity-70', 'cursor-wait');
                });
            });
        };

        // 0. Jalankan langsung saat awal masuk web / refresh / kelanjutan transisi antar halaman
        // (Halaman Landing '/' & Rekomendasi Draft punya animasi pembuka khusus sehingga tidak ditimpa ganda)
        try {
            const path = window.location.pathname || '/';
            const hasDedicatedIntro = (
                path === '/' ||
                path === '' ||
                path.includes('rekomendasi-draft') ||
                path.includes('draft-recommendation')
            );
            const navEntry = performance.getEntriesByType && performance.getEntriesByType('navigation')[0];
            const isReload = navEntry && navEntry.type === 'reload';
            const isFirstVisit = !sessionStorage.getItem('ms_welcome_done');
            const isNavPending = sessionStorage.getItem('ms_nav_pending') === '1';

            if (hasDedicatedIntro) {
                sessionStorage.setItem('ms_welcome_done', '1');
                if (isNavPending) {
                    sessionStorage.removeItem('ms_nav_pending');
                    window.__showMetaScoutLoader('MEMUAT HALAMAN...', true);
                    requestAnimationFrame(() => {
                        setTimeout(() => window.__hideMetaScoutLoader(), 90);
                    });
                }
            } else if (isFirstVisit || isReload || isNavPending) {
                const holdDuration = (isFirstVisit || isReload) ? 900 : 580;
                const subText = (isFirstVisit || isReload) ? 'LAND OF DAWN' : 'MEMUAT HALAMAN...';

                sessionStorage.setItem('ms_welcome_done', '1');
                sessionStorage.removeItem('ms_nav_pending');

                window.__showMetaScoutLoader(subText, true);

                const releaseSplash = () => {
                    if (entryTimer) clearTimeout(entryTimer);
                    entryTimer = setTimeout(() => {
                        window.__hideMetaScoutLoader();
                    }, holdDuration);
                };

                if (document.readyState === 'complete' || document.readyState === 'interactive') {
                    releaseSplash();
                } else {
                    window.addEventListener('DOMContentLoaded', releaseSplash, { once: true });
                }
            }
        } catch (err) {
            // Abaikan bila sessionStorage dibatasi
        }

        // 1. Navigasi Link Antar Halaman (jeda singkat agar animasi loader sempat bergerak mulus lalu berlanjut di halaman tujuan)
        document.addEventListener('click', function (e) {
            if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) {
                return;
            }
            const link = e.target && e.target.closest ? e.target.closest('a[href]') : null;
            if (!link) return;

            if (
                link.hasAttribute('data-no-loader') ||
                link.hasAttribute('download') ||
                (link.target && link.target.toLowerCase() === '_blank')
            ) {
                return;
            }

            const rawHref = (link.getAttribute('href') || '').trim();
            if (
                rawHref === '' ||
                rawHref.startsWith('#') ||
                rawHref.startsWith('javascript:') ||
                rawHref.startsWith('mailto:') ||
                rawHref.startsWith('tel:')
            ) {
                return;
            }

            let targetUrl;
            try {
                targetUrl = new URL(link.href, window.location.href);
            } catch (err) {
                return;
            }

            if (targetUrl.origin !== window.location.origin) {
                return;
            }

            if (
                targetUrl.pathname === window.location.pathname &&
                targetUrl.search === window.location.search
            ) {
                return;
            }

            if (isNavigating) {
                e.preventDefault();
                return;
            }

            e.preventDefault();
            isNavigating = true;
            try {
                sessionStorage.setItem('ms_nav_pending', '1');
            } catch (err) {}

            window.__showMetaScoutLoader('MEMUAT HALAMAN...', false);
            setTimeout(() => {
                window.location.href = targetUrl.href;
            }, 180);
        }, false);

        // 2. Submit Form (Login, Sync Liquipedia, Edit Hero, Rotasi Map)
        document.addEventListener('submit', function (e) {
            if (e.defaultPrevented) return;
            const form = e.target;
            if (!form || form.hasAttribute('data-no-loader') || (form.target && form.target.toLowerCase() === '_blank')) {
                return;
            }

            if (form.dataset.submitting === 'true') {
                e.preventDefault();
                return;
            }

            form.dataset.submitting = 'true';
            form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach((btn) => {
                btn.classList.add('opacity-70', 'cursor-wait');
            });

            try {
                sessionStorage.setItem('ms_nav_pending', '1');
            } catch (err) {}

            window.__showMetaScoutLoader('MEMPROSES DATA...', false);
        }, false);

        // 3. Reset bersih jika user kembali menggunakan Back button (bfcache)
        window.addEventListener('pageshow', function (e) {
            if (e.persisted) {
                try {
                    sessionStorage.removeItem('ms_nav_pending');
                } catch (err) {}
                window.__hideMetaScoutLoader();
            }
        });
    })();
</script>
