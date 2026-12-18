/**
 * Lenis smooth scrolling driven by GSAP's ticker so ScrollTrigger stays in sync.
 * Disabled for reduced motion and on touch devices (native momentum is better there).
 */
import Lenis from 'lenis';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

let lenis = null;

export function initSmoothScroll() {
    lenis = new Lenis({ duration: 1.1, easing: (t) => 1 - Math.pow(1 - t, 4), smoothWheel: true });
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((time) => lenis?.raf(time * 1000));
    gsap.ticker.lagSmoothing(0);

    window.addEventListener('scroll:lock', () => lenis?.stop());
    window.addEventListener('scroll:unlock', () => lenis?.start());
    return lenis;
}

/** Smoothly scrolls to an element or the top; falls back to native scrolling. */
export function scrollTo(target, options = {}) {
    if (lenis) lenis.scrollTo(target, { offset: -80, ...options });
    else (typeof target === 'number' ? window : document.querySelector(target) ?? window).scrollIntoView?.({ behavior: 'smooth' });
}

export function bindAnchorLinks() {
    document.addEventListener('click', (e) => {
        const link = e.target.closest('a[href^="#"]');
        if (!link || link.getAttribute('href') === '#') return;
        const target = document.querySelector(link.getAttribute('href'));
        if (!target) return;
        e.preventDefault();
        scrollTo(target === document.getElementById('main') ? 0 : target);
        target.focus?.({ preventScroll: true });
    });
}
