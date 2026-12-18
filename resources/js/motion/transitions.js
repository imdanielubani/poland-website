/**
 * Page transitions, scroll progress, timeline and stacked-card motion.
 */
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { EASE, EASE_IN_OUT, isSmall } from './env';

const FLAG = 'rh:transition';

/** Ink curtain that wipes over the page on internal navigation and lifts on arrival. */
export function initPageTransitions() {
    const curtain = document.querySelector('[data-page-transition]');
    if (!curtain) return;

    if (sessionStorage.getItem(FLAG)) {
        sessionStorage.removeItem(FLAG);
        gsap.fromTo(curtain, { clipPath: 'inset(0% 0% 0% 0%)' }, { clipPath: 'inset(0% 0% 100% 0%)', duration: 0.9, ease: EASE_IN_OUT, delay: 0.05 });
    }

    document.addEventListener('click', (e) => {
        const a = e.target.closest('a[href]');
        if (!a || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        if (a.target && a.target !== '_self') return;
        if (a.hasAttribute('download') || a.dataset.noTransition !== undefined) return;
        const url = new URL(a.href, location.href);
        if (url.origin !== location.origin || url.pathname.startsWith('/admin')) return;
        if (url.pathname === location.pathname && url.hash) return;

        e.preventDefault();
        window.dispatchEvent(new CustomEvent('page:leave'));
        sessionStorage.setItem(FLAG, '1');
        gsap.fromTo(curtain, { clipPath: 'inset(100% 0% 0% 0%)' }, {
            clipPath: 'inset(0% 0% 0% 0%)',
            duration: 0.6,
            ease: EASE_IN_OUT,
            onComplete: () => (location.href = url.href),
        });
    });

    // Restore state when returning through the back/forward cache.
    window.addEventListener('pageshow', (e) => e.persisted && gsap.set(curtain, { clipPath: 'inset(0% 0% 100% 0%)' }));
}

/** Thin progress bar showing how far through the page the reader is. */
export function initProgress() {
    const bar = document.querySelector('[data-scroll-progress]');
    if (!bar) return;
    gsap.to(bar, { scaleX: 1, ease: 'none', scrollTrigger: { start: 0, end: 'max', scrub: 0.2 } });
}

/** Vertical timelines: progress line draws with scroll, steps activate in turn. */
export function initTimelines() {
    document.querySelectorAll('[data-timeline]').forEach((tl) => {
        const progress = tl.querySelector('[data-timeline-progress]');
        if (progress) {
            gsap.fromTo(progress, { scaleY: 0 }, { scaleY: 1, ease: 'none', scrollTrigger: { trigger: tl, start: 'top 65%', end: 'bottom 65%', scrub: 0.4 } });
        }
        tl.querySelectorAll('[data-timeline-step]').forEach((step) => {
            gsap.fromTo(step, { autoAlpha: 0.25, x: 16 }, { autoAlpha: 1, x: 0, duration: 0.8, ease: EASE, scrollTrigger: { trigger: step, start: 'top 68%', toggleClass: { targets: step, className: 'is-active' }, once: false, toggleActions: 'play none none reverse' } });
        });
    });
}

/** Sticky feature cards recede slightly as the next card slides over them. */
export function initStack() {
    if (isSmall()) return;
    const cards = gsap.utils.toArray('[data-stack-card]');
    cards.forEach((card, i) => {
        const next = cards[i + 1];
        if (!next) return;
        gsap.to(card, {
            scale: 0.94,
            filter: 'brightness(0.82)',
            ease: 'none',
            scrollTrigger: { trigger: next, start: 'top bottom', end: 'top top', scrub: true },
        });
    });
}

/** Large panels ease in from a slightly reduced width as they enter (section transitions). */
export function initPanels() {
    gsap.utils.toArray('main > .panel:not(.hero):not(.page-hero):not([data-stack-card])').forEach((panel) => {
        gsap.fromTo(panel, { clipPath: 'inset(0% 2.5% 0% 2.5% round 1.5rem)' }, {
            clipPath: 'inset(0% 0% 0% 0% round 1.5rem)',
            ease: 'none',
            scrollTrigger: { trigger: panel, start: 'top bottom', end: 'top 55%', scrub: 0.5 },
        });
    });
}

export function refreshOnResize() {
    let t;
    window.addEventListener('resize', () => {
        clearTimeout(t);
        t = setTimeout(() => ScrollTrigger.refresh(), 200);
    });
}
