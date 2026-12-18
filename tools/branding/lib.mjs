/**
 * Shared helpers for generating RAVHOLD brand assets.
 * Text is converted to outlined vector paths so files render identically
 * everywhere without depending on installed fonts.
 */
import opentype from 'opentype.js';
import { readFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import path from 'node:path';

export const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');

export const COLORS = {
    ink: '#131313',
    inkSoft: '#2f2f2f',
    stone: '#e6e4e0',
    stoneLight: '#f7f5f1',
    stoneMid: '#cbc9c6',
    lime: '#d6fd70',
    limeSoft: '#e3fbb0',
    moss: '#27470a',
    sand: '#e9dcc6',
    muted: '#5b5a57',
    white: '#ffffff',
    black: '#000000',
};

const fontCache = new Map();

function loadFont(file) {
    if (!fontCache.has(file)) {
        const buf = readFileSync(path.join(ROOT, 'node_modules', file));
        fontCache.set(file, opentype.parse(buf.buffer.slice(buf.byteOffset, buf.byteOffset + buf.byteLength)));
    }
    return fontCache.get(file);
}

/** A font family made of several unicode subsets (latin + latin-ext). */
export function family(pkg, weight) {
    return ['latin', 'latin-ext'].map((subset) =>
        loadFont(`@fontsource/${pkg}/files/${pkg}-${subset}-${weight}-normal.woff`),
    );
}

function glyphFor(fonts, ch) {
    for (const f of fonts) {
        const g = f.charToGlyph(ch);
        if (g && g.index !== 0) return { font: f, glyph: g };
    }
    throw new Error(`No glyph for "${ch}"`);
}

/** Total advance width of a string at a font size with extra tracking (em). */
export function measure(fonts, text, size, tracking = 0) {
    let w = 0;
    [...text].forEach((ch, i) => {
        const { font, glyph } = glyphFor(fonts, ch);
        w += (glyph.advanceWidth / font.unitsPerEm) * size;
        if (i < text.length - 1) w += tracking * size;
    });
    return w;
}

/** Outline a string to SVG path data starting at (x, baseline y). */
export function textPath(fonts, text, x, y, size, tracking = 0) {
    let cursor = x;
    const parts = [];
    for (const ch of text) {
        const { font, glyph } = glyphFor(fonts, ch);
        parts.push(glyph.getPath(cursor, y, size).toPathData(2));
        cursor += (glyph.advanceWidth / font.unitsPerEm) * size + tracking * size;
    }
    return parts.join(' ');
}

/** Cap height of a font family in px at a given size. */
export function capHeight(fonts, size) {
    const f = fonts[0];
    const cap = f.tables.os2?.sCapHeight || f.charToGlyph('H').getBoundingBox().y2;
    return (cap / f.unitsPerEm) * size;
}

/** Outline text placed along a circle (for the seal). Angle in degrees, 0 = top. */
export function textOnCircle(fonts, text, cx, cy, r, size, { tracking = 0, centerAngle = 0, inside = false } = {}) {
    const total = measure(fonts, text, size, tracking);
    const sweep = total / r; // radians
    let angle = (centerAngle * Math.PI) / 180 + (inside ? sweep / 2 : -sweep / 2);
    const parts = [];
    for (const ch of text) {
        const { font, glyph } = glyphFor(fonts, ch);
        const adv = (glyph.advanceWidth / font.unitsPerEm) * size;
        const step = (adv + tracking * size) / r;
        const mid = inside ? angle - adv / 2 / r : angle + adv / 2 / r;
        const px = cx + r * Math.sin(mid);
        const py = cy - r * Math.cos(mid);
        const rot = inside ? (mid * 180) / Math.PI + 180 : (mid * 180) / Math.PI;
        const d = glyph.getPath(-adv / 2, 0, size).toPathData(2);
        if (d) parts.push(`<path transform="translate(${px.toFixed(2)} ${py.toFixed(2)}) rotate(${rot.toFixed(3)})" d="${d}"/>`);
        angle += inside ? -step : step;
    }
    return parts.join('');
}
