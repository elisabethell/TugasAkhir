{{-- resources/views/components/motion-effects.blade.php --}}
@if(!View::hasSection('disable_lenis'))
<link rel="stylesheet" href="https://unpkg.com/lenis@1.3.30/dist/lenis.css">
@endif

<style>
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
    [data-motion-card],
    [data-motion-item] {
        will-change: transform, opacity;
    }
</style>

@if(!View::hasSection('disable_lenis'))
<script src="https://unpkg.com/lenis@1.3.30/dist/lenis.min.js"></script>
@endif
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReducedMotion) return;

    // 1. LENIS SMOOTH SCROLL
    let lenis = null;
    if (window.Lenis) {
        lenis = new window.Lenis({
            duration: 1.1,
            easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
            smoothWheel: true,
            wheelMultiplier: 0.95,
            touchMultiplier: 1.4,
        });
        window.__metaScoutLenis = lenis;

        if (window.gsap && window.ScrollTrigger) {
            lenis.on('scroll', window.ScrollTrigger.update);
            window.gsap.ticker.add((time) => lenis.raf(time * 1000));
            window.gsap.ticker.lagSmoothing(0);
        } else {
            const rafLoop = (time) => {
                lenis.raf(time);
                requestAnimationFrame(rafLoop);
            };
            requestAnimationFrame(rafLoop);
        }
    }

    // 2. GSAP + SCROLLTRIGGER WORD-BY-WORD TITLE REVEALS
    if (!window.gsap || !window.ScrollTrigger) return;
    window.gsap.registerPlugin(window.ScrollTrigger);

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
        const mode = heading.dataset.gsapWords || 'scroll';
        const wordNodes = splitHeadingIntoWords(heading);
        if (!wordNodes.length) return;

        window.gsap.set(wordNodes, {
            yPercent: 115,
            opacity: 0,
            rotateX: 10,
            transformOrigin: '0% 100%',
        });

        const animConfig = {
            yPercent: 0,
            opacity: 1,
            rotateX: 0,
            duration: 0.68,
            stagger: 0.045,
            ease: 'power3.out',
            clearProps: 'transform,willChange',
        };

        if (mode === 'hero') {
            window.gsap.to(wordNodes, { ...animConfig, delay: 0.05 });
        } else {
            window.gsap.to(wordNodes, {
                ...animConfig,
                scrollTrigger: {
                    trigger: heading,
                    start: 'top 86%',
                    once: true,
                },
            });
        }
    });

    document.querySelectorAll('[data-gsap-fade]').forEach((el) => {
        window.gsap.from(el, {
            y: 14,
            opacity: 0,
            duration: 0.58,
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
        document.fonts.ready.then(() => window.ScrollTrigger.refresh());
    }
});
</script>

<script type="module">
import { animate, inView, hover, press, stagger } from "https://cdn.jsdelivr.net/npm/motion@12/+esm";

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// Global shared count-up helper (reused by pages and dynamic carousels)
window.__metaCountUp = function (container, options = {}) {
    if (!container) return;
    const duration = options.duration || 0.95;

    const intEls = Array.from(container.querySelectorAll('[data-count-int]')).map((el) => ({
        el,
        target: parseInt(el.dataset.countInt, 10) || 0,
    }));
    const pctEls = Array.from(container.querySelectorAll('[data-count-pct]')).map((el) => ({
        el,
        target: parseFloat(el.dataset.countPct) || 0,
        decimals: parseInt(el.dataset.countDecimals || '1', 10),
    }));
    const timeEls = Array.from(container.querySelectorAll('[data-count-time]')).map((el) => {
        const parts = (el.dataset.countTime || '00:00').split(':');
        return {
            el,
            target: (parseInt(parts[0], 10) || 0) * 60 + (parseInt(parts[1], 10) || 0),
        };
    });

    if (!intEls.length && !pctEls.length && !timeEls.length) return;

    if (prefersReducedMotion) {
        intEls.forEach(({ el, target }) => { el.textContent = String(target); });
        pctEls.forEach(({ el, target, decimals }) => { el.textContent = target.toFixed(decimals) + '%'; });
        timeEls.forEach(({ el, target }) => {
            const mm = String(Math.floor(target / 60)).padStart(2, '0');
            const ss = String(target % 60).padStart(2, '0');
            el.textContent = `${mm}:${ss}`;
        });
        return;
    }

    animate(0, 1, {
        duration,
        ease: [0.16, 1, 0.3, 1],
        onUpdate: (progress) => {
            for (const item of intEls) {
                item.el.textContent = String(Math.round(item.target * progress));
            }
            for (const item of pctEls) {
                item.el.textContent = (item.target * progress).toFixed(item.decimals) + '%';
            }
            for (const item of timeEls) {
                const sec = Math.round(item.target * progress);
                const mm = String(Math.floor(sec / 60)).padStart(2, '0');
                const ss = String(sec % 60).padStart(2, '0');
                item.el.textContent = `${mm}:${ss}`;
            }
        },
    });
};

if (!prefersReducedMotion) {
    // A. Card groups entrance (staggered)
    document.querySelectorAll('[data-motion-card]').forEach((card) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(22px) scale(0.975)';
    });

    const enteredGroups = new WeakSet();
    document.querySelectorAll('[data-motion-group]').forEach((group) => {
        const cards = Array.from(group.querySelectorAll('[data-motion-card]'));
        if (!cards.length) return;

        inView(group, () => {
            if (enteredGroups.has(group)) return;
            enteredGroups.add(group);
            animate(
                cards,
                { opacity: [0, 1], y: [22, 0], scale: [0.975, 1] },
                { duration: 0.52, delay: stagger(0.065), ease: [0.22, 1, 0.36, 1] }
            );
        }, { amount: 0.06 });
    });

    // B. Individual item cards (safe for filtered / Load More grids like List Hero & Rules)
    const enteredItems = new WeakSet();
    document.querySelectorAll('[data-motion-item="card"]').forEach((item, index) => {
        item.style.opacity = '0';
        item.style.transform = 'translateY(18px) scale(0.97)';

        inView(item, () => {
            if (enteredItems.has(item)) return;
            enteredItems.add(item);
            animate(
                item,
                { opacity: [0, 1], y: [18, 0], scale: [0.97, 1] },
                {
                    duration: 0.45,
                    delay: (index % 8) * 0.035,
                    ease: [0.22, 1, 0.36, 1],
                }
            );
        }, { amount: 0.05 });
    });

    // C. Count-up triggers on stat scopes & table rows
    const countedScopes = new WeakSet();
    document.querySelectorAll('[data-count-scope]').forEach((scope) => {
        const durationAttr = parseFloat(scope.dataset.countDuration || '1.0');
        inView(scope, () => {
            if (countedScopes.has(scope)) return;
            countedScopes.add(scope);
            window.__metaCountUp(scope, { duration: durationAttr });
        }, { amount: 0.08 });
    });

    // D. Spring Hover on Motion Cards & Items
    hover('[data-motion-card], [data-motion-item="card"]', (card) => {
        const icon = card.querySelector('[data-motion-icon]');
        const isDark = document.documentElement.classList.contains('theme-dark');

        animate(
            card,
            {
                y: -4,
                scale: 1.012,
                boxShadow: isDark
                    ? '0 14px 28px -10px rgba(0, 0, 0, 0.72), 0 0 14px -4px rgba(225, 29, 72, 0.22)'
                    : '0 14px 28px -10px rgba(112, 11, 26, 0.12)',
            },
            { type: 'spring', stiffness: 380, damping: 25 }
        );
        if (icon) animate(icon, { scale: 1.08, rotate: -3 }, { type: 'spring', stiffness: 420, damping: 20 });

        return () => {
            animate(
                card,
                { y: 0, scale: 1, boxShadow: 'none' },
                { type: 'spring', stiffness: 360, damping: 26 }
            );
            if (icon) animate(icon, { scale: 1, rotate: 0 }, { type: 'spring', stiffness: 380, damping: 24 });
        };
    });

    // E. Tactile button hover & press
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
