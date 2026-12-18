/**
 * Hero entrance: title lines rise from a mask, supporting items follow.
 */
import { gsap } from 'gsap';
import { SplitText } from 'gsap/SplitText';
import { EASE } from './env';

export function initHero() {
    const title = document.querySelector('[data-hero-title]');
    const items = document.querySelectorAll('[data-hero-item]');
    if (!title && !items.length) return;

    const tl = gsap.timeline({ delay: 0.15 });
    if (title) {
        SplitText.create(title, {
            type: 'lines',
            mask: 'lines',
            autoSplit: true,
            onSplit(self) {
                gsap.set(title, { autoAlpha: 1 });
                return tl.from(self.lines, { yPercent: 110, duration: 1.3, stagger: 0.1, ease: EASE }, 0);
            },
        });
    }
    if (items.length) tl.fromTo(items, { autoAlpha: 0, y: 24 }, { autoAlpha: 1, y: 0, duration: 1, stagger: 0.07, ease: EASE }, 0.35);
}
