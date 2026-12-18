/**
 * Pointer micro-interactions (desktop with a fine pointer only).
 */
import { gsap } from 'gsap';
import { EASE } from './env';

const finePointer = () => window.matchMedia('(hover: hover) and (pointer: fine)').matches;

/** Buttons drift a few pixels towards the pointer and spring back on leave. */
function magnetic(btn) {
    const strength = 0.22;
    const xTo = gsap.quickTo(btn, 'x', { duration: 0.6, ease: EASE });
    const yTo = gsap.quickTo(btn, 'y', { duration: 0.6, ease: EASE });
    btn.addEventListener('pointermove', (e) => {
        const r = btn.getBoundingClientRect();
        xTo((e.clientX - (r.left + r.width / 2)) * strength);
        yTo((e.clientY - (r.top + r.height / 2)) * strength);
    });
    btn.addEventListener('pointerleave', () => {
        xTo(0);
        yTo(0);
    });
}

/** Activity index preview follows the pointer vertically within its row list. */
function followPreview(list) {
    const previews = list.querySelectorAll('.activity-index__preview');
    list.addEventListener('pointermove', (e) => {
        const r = list.getBoundingClientRect();
        previews.forEach((p) => {
            const row = p.parentElement.getBoundingClientRect();
            gsap.to(p, { x: (e.clientX - r.left - r.width * 0.72) * 0.25, y: e.clientY - row.top - row.height / 2, duration: 0.8, ease: EASE, overwrite: 'auto' });
        });
    });
}

/** Slow drifting light in dark panels — subtle background movement. */
function ambient(el) {
    gsap.to(el, { xPercent: 18, yPercent: -12, duration: 14, ease: 'sine.inOut', repeat: -1, yoyo: true });
}

export function initInteractions() {
    document.querySelectorAll('[data-ambient]').forEach(ambient);
    if (!finePointer()) return;
    document.querySelectorAll('.btn').forEach(magnetic);
    document.querySelectorAll('.activity-index').forEach(followPreview);
}
