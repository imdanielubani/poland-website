/**
 * Image motion: masked reveals, subtle 2D parallax, hero image entrance,
 * counters for verified figures and the footer wordmark rise.
 */
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { SplitText } from 'gsap/SplitText';
import { EASE, EASE_IN_OUT, isSmall } from './env';

/** Clip-path wipe from the bottom with a counter-scale on the image. */
function maskReveal(el) {
    const img = el.querySelector('img');
    gsap.set(el, { autoAlpha: 1 });
    const tl = gsap.timeline({ scrollTrigger: { trigger: el, start: 'top 85%', once: true } });
    tl.fromTo(el, { clipPath: 'inset(100% 0% 0% 0% round 1rem)' }, { clipPath: 'inset(0% 0% 0% 0% round 1rem)', duration: 1.4, ease: EASE_IN_OUT });
    if (img) tl.fromTo(img, { scale: 1.25 }, { scale: 1, duration: 1.8, ease: EASE }, 0);
}

/** Vertical drift proportional to data-parallax (0–0.2). Reduced on small screens. */
function parallax(el) {
    const amount = parseFloat(el.dataset.parallax || '0.1') * (isSmall() ? 0.5 : 1);
    const target = el.querySelector('img') ?? el;
    gsap.set(target, { scale: 1 + amount * 1.6, transformOrigin: 'center' });
    gsap.fromTo(target, { yPercent: -amount * 50 }, {
        yPercent: amount * 50,
        ease: 'none',
        scrollTrigger: { trigger: el.closest('section, figure, article') ?? el, start: 'top bottom', end: 'bottom top', scrub: true },
    });
}

/** Hero background settles from a slight zoom while the shade lifts. */
function heroMedia() {
    const media = document.querySelector('[data-hero-media]');
    if (!media) return;
    gsap.fromTo(media, { clipPath: 'inset(6% 6% 6% 6% round 1.5rem)', scale: 1.04 }, { clipPath: 'inset(0% 0% 0% 0% round 0rem)', scale: 1, duration: 1.8, ease: EASE_IN_OUT });
    // Background fades slightly as the hero scrolls away.
    gsap.to(media, { opacity: 0.55, ease: 'none', scrollTrigger: { trigger: media.parentElement, start: 'top top', end: 'bottom top', scrub: true } });
}

/** Counts verified figures up from a sensible start when visible. */
function counter(el) {
    const end = parseInt(el.dataset.count, 10);
    if (Number.isNaN(end)) return;
    const start = end > 1000 ? end - 40 : 0;
    const obj = { v: start };
    el.textContent = String(start);
    gsap.to(obj, {
        v: end,
        duration: 1.8,
        ease: 'power2.out',
        scrollTrigger: { trigger: el, start: 'top 95%', once: true },
        onUpdate: () => (el.textContent = String(Math.round(obj.v))),
    });
}

/** Footer wordmark letters rise into view. */
function wordmark(el) {
    const span = el.querySelector('span');
    if (!span) return;
    SplitText.create(span, {
        type: 'chars',
        mask: 'chars',
        onSplit(self) {
            return gsap.from(self.chars, { yPercent: 100, duration: 1.2, stagger: 0.05, ease: EASE, scrollTrigger: { trigger: el, start: 'top 95%', once: true } });
        },
    });
}

export function initMedia(root = document) {
    heroMedia();
    root.querySelectorAll('[data-reveal="mask"]').forEach(maskReveal);
    root.querySelectorAll('[data-parallax]').forEach(parallax);
    root.querySelectorAll('[data-count]').forEach(counter);
    root.querySelectorAll('[data-reveal="wordmark"]').forEach(wordmark);
    // Images finishing late can change layout; recompute trigger positions.
    root.querySelectorAll('img[loading="lazy"]').forEach((img) => img.complete || img.addEventListener('load', () => ScrollTrigger.refresh(), { once: true }));
}
