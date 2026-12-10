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

    .ms-uiverse-loader {
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0.25em 0;
    }

    .ms-uiverse-dash {
        animation: msUiverseDashArray 2s ease-in-out infinite,
            msUiverseDashOffset 2s linear infinite;
    }

    .ms-uiverse-spin {
        animation: msUiverseSpinDashArray 2s ease-in-out infinite,
            msUiverseSpin 8s ease-in-out infinite,
            msUiverseDashOffset 2s linear infinite;
        transform-origin: center;
    }

    @keyframes msUiverseDashArray {
        0% {
            stroke-dasharray: 0 1 359 0;
        }

        50% {
            stroke-dasharray: 0 359 1 0;
        }

        100% {
            stroke-dasharray: 359 1 0 0;
        }
    }

    @keyframes msUiverseSpinDashArray {
        0% {
            stroke-dasharray: 270 90;
        }

        50% {
            stroke-dasharray: 0 360;
        }

        100% {
            stroke-dasharray: 270 90;
        }
    }

    @keyframes msUiverseDashOffset {
        0% {
            stroke-dashoffset: 365;
        }

        100% {
            stroke-dashoffset: 5;
        }
    }

    @keyframes msUiverseSpin {
        0% {
            rotate: 0deg;
        }

        12.5%,
        25% {
            rotate: 270deg;
        }

        37.5%,
        50% {
            rotate: 540deg;
        }

        62.5%,
        75% {
            rotate: 810deg;
        }

        87.5%,
        100% {
            rotate: 1080deg;
        }
    }

    #metaScoutPageLoader[data-visible="true"] {
        opacity: 1;
        pointer-events: auto;
    }
</style>

<div id="metaScoutPageLoader"
     data-visible="false"
     aria-live="polite"
     aria-hidden="true"
     class="fixed inset-0 z-[9999] flex flex-col items-center justify-center p-4 bg-[#0B0D13]/50 backdrop-blur-[4px] opacity-0 pointer-events-none transition-opacity duration-150 select-none">

    <div class="ms-uiverse-loader gap-0.5 sm:gap-1 drop-shadow-[0_6px_22px_rgba(0,0,0,0.45)]" role="img" aria-label="MetaScout Loading">
        <svg height="0" width="0" viewBox="0 0 64 64" class="ms-uiverse-defs" aria-hidden="true">
            <defs xmlns="http://www.w3.org/2000/svg">
                <linearGradient gradientUnits="userSpaceOnUse" y2="6" x2="0" y1="58" x1="0" id="ms-grad-b">
                    <stop stop-color="#973BED"></stop>
                    <stop stop-color="#007CFF" offset="1"></stop>
                </linearGradient>
                <linearGradient gradientUnits="userSpaceOnUse" y2="0" x2="0" y1="64" x1="0" id="ms-grad-c">
                    <stop stop-color="#FFC800"></stop>
                    <stop stop-color="#F0F" offset="1"></stop>
                    <animateTransform
                        repeatCount="indefinite"
                        keySplines=".42,0,.58,1;.42,0,.58,1;.42,0,.58,1;.42,0,.58,1;.42,0,.58,1;.42,0,.58,1;.42,0,.58,1;.42,0,.58,1"
                        keyTimes="0; 0.125; 0.25; 0.375; 0.5; 0.625; 0.75; 0.875; 1"
                        dur="8s"
                        values="0 32 32;-270 32 32;-270 32 32;-540 32 32;-540 32 32;-810 32 32;-810 32 32;-1080 32 32;-1080 32 32"
                        type="rotate"
                        attributeName="gradientTransform"></animateTransform>
                </linearGradient>
                <linearGradient gradientUnits="userSpaceOnUse" y2="6" x2="0" y1="58" x1="0" id="ms-grad-d">
                    <stop stop-color="#00E0ED"></stop>
                    <stop stop-color="#00DA72" offset="1"></stop>
                </linearGradient>
            </defs>
        </svg>

        <!-- M -->
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 64 64" class="w-7 h-7 sm:w-11 sm:h-11 md:w-12 md:h-12 inline-block flex-shrink-0">
            <path stroke-linejoin="round" stroke-linecap="round" stroke-width="8" stroke="url(#ms-grad-b)"
                  d="M 8 56 L 8 10 L 32 36 L 56 10 L 56 56"
                  class="ms-uiverse-dash" pathLength="360"></path>
        </svg>

        <!-- E -->
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 64 64" class="w-7 h-7 sm:w-11 sm:h-11 md:w-12 md:h-12 inline-block flex-shrink-0">
            <path stroke-linejoin="round" stroke-linecap="round" stroke-width="8" stroke="url(#ms-grad-d)"
                  d="M 52 10 H 14 V 54 H 52 M 14 32 H 44"
                  class="ms-uiverse-dash" pathLength="360"></path>
        </svg>

        <!-- T -->
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 64 64" class="w-7 h-7 sm:w-11 sm:h-11 md:w-12 md:h-12 inline-block flex-shrink-0">
            <path stroke-linejoin="round" stroke-linecap="round" stroke-width="8" stroke="url(#ms-grad-b)"
                  d="M 8 10 H 56 M 32 10 V 56"
                  class="ms-uiverse-dash" pathLength="360"></path>
        </svg>

        <!-- A -->
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 64 64" class="w-7 h-7 sm:w-11 sm:h-11 md:w-12 md:h-12 inline-block flex-shrink-0">
            <path stroke-linejoin="round" stroke-linecap="round" stroke-width="8" stroke="url(#ms-grad-c)"
                  d="M 10 56 L 32 8 L 54 56 M 18 39 H 46"
                  class="ms-uiverse-dash" pathLength="360"></path>
        </svg>

        <!-- S -->
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 64 64" class="w-7 h-7 sm:w-11 sm:h-11 md:w-12 md:h-12 inline-block flex-shrink-0">
            <path stroke-linejoin="round" stroke-linecap="round" stroke-width="8" stroke="url(#ms-grad-d)"
                  d="M 48 15 C 48 8, 16 8, 16 20 C 16 32, 48 30, 48 44 C 48 56, 16 56, 16 49"
                  class="ms-uiverse-dash" pathLength="360"></path>
        </svg>

        <!-- C -->
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 64 64" class="w-7 h-7 sm:w-11 sm:h-11 md:w-12 md:h-12 inline-block flex-shrink-0">
            <path stroke-linejoin="round" stroke-linecap="round" stroke-width="8" stroke="url(#ms-grad-b)"
                  d="M 50 16 C 42 7, 14 9, 14 32 C 14 55, 42 57, 50 48"
                  class="ms-uiverse-dash" pathLength="360"></path>
        </svg>

        <!-- O (signature Uiverse spinning gradient ring) -->
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" style="--rotation-duration:0ms; --rotation-direction:normal;" viewBox="0 0 64 64" class="w-7 h-7 sm:w-11 sm:h-11 md:w-12 md:h-12 inline-block flex-shrink-0">
            <path stroke-linejoin="round" stroke-linecap="round" stroke-width="9.5" stroke="url(#ms-grad-c)"
                  d="M 32 32 m 0 -24 a 24 24 0 1 1 0 48 a 24 24 0 1 1 0 -48"
                  class="ms-uiverse-spin" pathLength="360"></path>
        </svg>

        <!-- U -->
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 64 64" class="w-7 h-7 sm:w-11 sm:h-11 md:w-12 md:h-12 inline-block flex-shrink-0">
            <path stroke-linejoin="round" stroke-linecap="round" stroke-width="8" stroke="url(#ms-grad-d)"
                  d="M 12 10 V 36 C 12 50, 20 56, 32 56 C 44 56, 52 50, 52 36 V 10"
                  class="ms-uiverse-dash" pathLength="360"></path>
        </svg>

        <!-- T -->
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 64 64" class="w-7 h-7 sm:w-11 sm:h-11 md:w-12 md:h-12 inline-block flex-shrink-0">
            <path stroke-linejoin="round" stroke-linecap="round" stroke-width="8" stroke="url(#ms-grad-b)"
                  d="M 8 10 H 56 M 32 10 V 56"
                  class="ms-uiverse-dash" pathLength="360"></path>
        </svg>
    </div>

    <span id="metaScoutLoaderSubtext" class="mt-2 text-[10px] font-extrabold tracking-[0.22em] uppercase text-white/75">
        MEMUAT HALAMAN...
    </span>
</div>

<script>
    (function () {
        if (window.__metaScoutLoaderBound) return;
        window.__metaScoutLoaderBound = true;

        let isNavigating = false;
        let safetyTimer = null;

        function getLoader() {
            return document.getElementById('metaScoutPageLoader');
        }

        window.__showMetaScoutLoader = function (subtext) {
            const loader = getLoader();
            if (!loader) return;
            const subEl = document.getElementById('metaScoutLoaderSubtext');
            if (subEl) {
                subEl.textContent = subtext || 'MEMUAT HALAMAN...';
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

        // 1. Navigasi Link Antar Halaman (Cegah klik ganda + tampilkan loader METASCOUT)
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

            isNavigating = true;
            window.__showMetaScoutLoader('MEMUAT HALAMAN...');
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

            window.__showMetaScoutLoader('MEMPROSES DATA...');
        }, false);

        // 3. Reset bersih jika user kembali menggunakan Back button (bfcache)
        window.addEventListener('pageshow', function () {
            window.__hideMetaScoutLoader();
        });
    })();
</script>
