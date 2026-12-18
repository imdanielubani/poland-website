/**
 * Scroll-triggered reveals. Elements opt in with data-reveal="<type>":
 *   fade        – rise and fade in
 *   split       – heading lines slide up from a mask
 *   stagger     – direct children enter one after another
 *   row         – list rows enter in batches as they scroll into view
 *   scrub-words – words brighten progressively while the block is scrolled
 */
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { SplitText } from 'gsap/SplitText';
import { EASE } from './env';

const START = 'top 86%';

function fade(el) {
    gsap.fromTo(el, { autoAlpha: 0, y: 28 }, { autoAlpha: 1, y: 0, duration: 1.1, ease: EASE, scrollTrigger: { trigger: el, start: START, once: true } });
}

function split(el) {
    SplitText.create(el, {
        type: 'lines',
        mask: 'lines',
        linesClass: 'split-line',
        autoSplit: true,
        onSplit(self) {
            gsap.set(el, { autoAlpha: 1 });
            return gsap.from(self.lines, {
                yPercent: 105,
                duration: 1.15,
                stagger: 0.09,
                ease: EASE,
                scrollTrigger: { trigger: el, start: START, once: true },
            });
        },
    });
}

function stagger(el) {
    const items = el.children;
    gsap.set(el, { autoAlpha: 1 });
    gsap.fromTo(items, { autoAlpha: 0, y: 40 }, { autoAlpha: 1, y: 0, duration: 1, stagger: 0.08, ease: EASE, scrollTrigger: { trigger: el, start: START, once: true } });
}

function rows(els) {
    gsap.set(els, { autoAlpha: 0, y: 24 });
    ScrollTrigger.batch(els, {
        start: 'top 92%',
        once: true,
        onEnter: (batch) => gsap.to(batch, { autoAlpha: 1, y: 0, duration: 0.9, stagger: 0.06, ease: EASE }),
    });
}

function scrubWords(el) {
    SplitText.create(el, {
        type: 'words',
        autoSplit: true,
        onSplit(self) {
            return gsap.fromTo(self.words, { opacity: 0.16 }, {
                opacity: 1,
                stagger: 0.08,
                ease: 'none',
                scrollTrigger: { trigger: el, start: 'top 80%', end: 'bottom 45%', scrub: 0.6 },
            });
        },
    });
}

export function initReveals(root = document) {
    root.querySelectorAll('[data-reveal="fade"]').forEach(fade);
    root.querySelectorAll('[data-reveal="split"]').forEach(split);
    root.querySelectorAll('[data-reveal="stagger"]').forEach(stagger);
    const rowEls = root.querySelectorAll('[data-reveal="row"]');
    if (rowEls.length) rows(rowEls);
    root.querySelectorAll('[data-reveal="scrub-words"]').forEach(scrubWords);
}
