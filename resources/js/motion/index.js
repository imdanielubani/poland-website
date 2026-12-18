/**
 * Motion bootstrap. Loaded only when the visitor has not requested reduced
 * motion; everything here is strictly two-dimensional (transform, opacity, clip-path).
 */
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { SplitText } from 'gsap/SplitText';
import { initSmoothScroll, bindAnchorLinks } from './smooth-scroll';
import { initReveals } from './reveals';
import { initHero } from './hero';
import { isTouch } from './env';

gsap.registerPlugin(ScrollTrigger, SplitText);

export async function initMotion() {
    await document.fonts?.ready;
    if (!isTouch()) initSmoothScroll();
    bindAnchorLinks();
    initHero();
    initReveals();
    window.__motionReady = true;
    document.documentElement.classList.add('motion-ready');
    ScrollTrigger.refresh();
}
