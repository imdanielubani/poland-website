/**
 * Generates the RAVHOLD logo family as outlined SVG files.
 * Usage: node tools/branding/logos.mjs   → public/branding/logo/*.svg
 */
import { mkdirSync, writeFileSync } from 'node:fs';
import path from 'node:path';
import { ROOT, COLORS, family, measure, textPath, capHeight } from './lib.mjs';
import { monogram } from './monogram.mjs';

export const OUT = path.join(ROOT, 'public/branding/logo');

const WORD = 'RAVHOLD';
const DESCRIPTOR = 'SP. Z O.O.';
const grotesk = family('host-grotesk', 600);
const mono = family('geist-mono', 500);

const svg = (w, h, body, title, bg) =>
    `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ${w} ${h}" width="${w}" height="${h}" role="img" aria-labelledby="t">` +
    `<title id="t">${title}</title>` +
    (bg ? `<rect width="${w}" height="${h}" fill="${bg}"/>` : '') +
    body +
    '</svg>\n';

/** Horizontal lockup: monogram + wordmark, on a 100-unit-high grid. */
export function horizontal({ mark, word, bg = null, pad = 0 }) {
    const cap = 34;
    const size = cap / (capHeight(grotesk, 1));
    const tracking = 0.06;
    const wordW = measure(grotesk, WORD, size, tracking);
    const gap = 26;
    const w = Math.ceil(100 + gap + wordW + pad * 2 - 6);
    const h = 100 + pad * 2;
    const body =
        monogram(pad, pad, 100, mark) +
        `<path fill="${word}" d="${textPath(grotesk, WORD, pad + 100 + gap - 8, pad + 50 + cap / 2, size, tracking)}"/>`;
    return svg(w, h, body, 'RAVHOLD', bg);
}

/** Stacked lockup: monogram above wordmark and legal-form descriptor. */
export function stacked({ mark, word, sub, bg = null, pad = 0 }) {
    const cap = 30;
    const size = cap / capHeight(grotesk, 1);
    const tracking = 0.08;
    const wordW = measure(grotesk, WORD, size, tracking);
    const subSize = 11;
    const subTracking = 0.32;
    const subW = measure(mono, DESCRIPTOR, subSize, subTracking);
    const w = Math.ceil(Math.max(wordW, 120) + pad * 2);
    const h = 120 + 18 + cap + 22 + capHeight(mono, subSize) + pad * 2;
    const cx = w / 2;
    const body =
        monogram(cx - 60, pad, 120, mark) +
        `<path fill="${word}" d="${textPath(grotesk, WORD, cx - wordW / 2, pad + 120 + 18 + cap, size, tracking)}"/>` +
        `<path fill="${sub}" d="${textPath(mono, DESCRIPTOR, cx - subW / 2, pad + 120 + 18 + cap + 22 + capHeight(mono, subSize), subSize, subTracking)}"/>`;
    return svg(w, Math.ceil(h), body, 'RAVHOLD Sp. z o.o.', bg);
}

export function monogramOnly({ mark, bg = null, pad = 0, radius = 0 }) {
    const s = 100 + pad * 2;
    const back = bg ? `<rect width="${s}" height="${s}" rx="${radius}" fill="${bg}"/>` : '';
    return svg(s, s, back + monogram(pad, pad, 100, mark), 'RAVHOLD monogram', null);
}

export const VARIANTS = {
    // Primary horizontal logo
    'ravhold-logo-horizontal': () => horizontal({ mark: COLORS.ink, word: COLORS.ink }),
    // For dark backgrounds (light logo)
    'ravhold-logo-horizontal-light': () => horizontal({ mark: COLORS.lime, word: COLORS.stoneLight }),
    // Dark logo panel (logo + background, e.g. presentations, social banners)
    'ravhold-logo-horizontal-dark': () => horizontal({ mark: COLORS.lime, word: COLORS.stoneLight, bg: COLORS.ink, pad: 40 }),
    // Single-colour black and white
    'ravhold-logo-horizontal-black': () => horizontal({ mark: COLORS.black, word: COLORS.black }),
    'ravhold-logo-horizontal-white': () => horizontal({ mark: COLORS.white, word: COLORS.white }),
    // Stacked
    'ravhold-logo-stacked': () => stacked({ mark: COLORS.ink, word: COLORS.ink, sub: COLORS.muted }),
    'ravhold-logo-stacked-light': () => stacked({ mark: COLORS.lime, word: COLORS.stoneLight, sub: COLORS.stoneMid }),
    'ravhold-logo-stacked-dark': () => stacked({ mark: COLORS.lime, word: COLORS.stoneLight, sub: COLORS.stoneMid, bg: COLORS.ink, pad: 48 }),
    'ravhold-logo-stacked-black': () => stacked({ mark: COLORS.black, word: COLORS.black, sub: COLORS.black }),
    // Monogram
    'ravhold-monogram': () => monogramOnly({ mark: COLORS.ink }),
    'ravhold-monogram-light': () => monogramOnly({ mark: COLORS.stoneLight }),
    'ravhold-monogram-lime': () => monogramOnly({ mark: COLORS.lime }),
    'ravhold-monogram-black': () => monogramOnly({ mark: COLORS.black }),
    'ravhold-monogram-white': () => monogramOnly({ mark: COLORS.white }),
    // Favicon / browser icon (ink tile, lime mark, rounded)
    'ravhold-favicon': () => monogramOnly({ mark: COLORS.lime, bg: COLORS.ink, pad: 14, radius: 24 }),
    // Social avatar (square, full bleed — platforms apply their own crop)
    'ravhold-social-avatar': () => monogramOnly({ mark: COLORS.lime, bg: COLORS.ink, pad: 46 }),
};

if (import.meta.url === `file:///${process.argv[1].replace(/\\/g, '/')}` || process.argv[1].endsWith('logos.mjs')) {
    mkdirSync(path.join(OUT, 'svg'), { recursive: true });
    for (const [name, make] of Object.entries(VARIANTS)) {
        writeFileSync(path.join(OUT, 'svg', `${name}.svg`), make());
    }
    console.log(`Wrote ${Object.keys(VARIANTS).length} SVG logo variants to ${path.relative(ROOT, OUT)}/svg`);
}
