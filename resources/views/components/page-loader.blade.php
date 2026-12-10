{{-- resources/views/components/page-loader.blade.php --}}
<style>
    @keyframes msLoaderSlide {
        0%   { transform: translateX(-110%); }
        100% { transform: translateX(260%); }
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
     class="fixed inset-0 z-[9999] flex items-center justify-center p-4 bg-[#0B0D13]/45 backdrop-blur-[4px] opacity-0 pointer-events-none transition-opacity duration-150 select-none">
    <div class="bg-[#131620]/95 border border-rose-500/45 rounded-2xl px-7 py-5 shadow-[0_20px_50px_rgba(0,0,0,0.58),0_0_28px_rgba(225,29,72,0.25)] flex flex-col items-center gap-2.5 min-w-[220px]">
        <div class="flex items-center gap-2.5">
            <span class="w-2.5 h-2.5 rounded-full bg-rose-500 shadow-[0_0_12px_#F43F5E] animate-pulse"></span>
            <span class="text-white font-black text-base sm:text-lg tracking-[0.22em] uppercase">
                METASCOUT
            </span>
        </div>
        <span id="metaScoutLoaderSubtext" class="text-[9.5px] font-extrabold tracking-[0.2em] uppercase text-gray-400">
            MEMUAT HALAMAN...
        </span>
        <div class="w-36 h-1 rounded-full bg-white/10 overflow-hidden mt-0.5">
            <div class="w-16 h-full rounded-full bg-gradient-to-r from-[#700B1A] via-[#FB7185] to-[#700B1A] animate-[msLoaderSlide_1.05s_ease-in-out_infinite]"></div>
        </div>
    </div>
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

        // 1. Navigasi Link Antar Halaman (Cegah klik ganda + tampilkan brand overlay)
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
