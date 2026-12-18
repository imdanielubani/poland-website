/**
 * PROPOSED corporate stamp designs for RAVHOLD Sp. z o.o.
 *
 * These are design proposals only. They are not an officially registered or
 * legally issued seal, and must be approved by the management board before a
 * physical stamp is ordered.
 *
 * Three designs (circular, rectangular, minimal seal), each in:
 *   - production version: pure black, outlined type, minimum line 0.25 mm (for stamp makers)
 *   - digital version: brand ink colour, for use on electronic documents
 * Formats: SVG (outlined), editable SVG (live text), PDF (vector), PNG (transparent, standard + high resolution).
 * A specimen sheet (PDF + PNG) presents the designs, clearly marked as proposals.
 *
 * Usage: node tools/branding/stamp.mjs
 */
import { createWriteStream, mkdirSync, writeFileSync } from 'node:fs';
import path from 'node:path';
import sharp from 'sharp';
import PDFDocument from 'pdfkit';
import SVGtoPDF from 'svg-to-pdfkit';
import { ROOT, COLORS, family, measure, textPath, textOnCircle, capHeight } from './lib.mjs';
import { monogram } from './monogram.mjs';
import { htmlToPdf, htmlToPng } from './pdf.mjs';

const OUT = path.join(ROOT, 'documents/stamp');
const NAME = 'RAVHOLD SPÓŁKA Z OGRANICZONĄ ODPOWIEDZIALNOŚCIĄ';
const IDS = { krs: 'KRS 0000327549', nip: 'NIP 7010177519', regon: 'REGON 141801015' };
const PT_PER_MM = 72 / 25.4;
const NOTE = 'Proposed corporate stamp design for RAVHOLD Sp. z o.o. Not an officially registered or legally issued seal.';

const mono = family('geist-mono', 600);
const grotesk = family('host-grotesk', 600);
const groteskBold = family('host-grotesk', 700);

const VERSIONS = {
    production: { color: COLORS.black, label: 'Production (stamp maker)' },
    digital: { color: COLORS.ink, label: 'Digital (electronic documents)' },
};

const wrap = (w, h, body, title) =>
    `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ${w} ${h}" width="${w}mm" height="${h}mm" role="img" aria-labelledby="t d">` +
    `<title id="t">${title} — proposed design</title><desc id="d">${NOTE}</desc>${body}</svg>\n`;

/* ---------- Designs (outlined), all units in mm ---------- */

/** Circular stamp, 40 mm: full name around the top, identifiers around the bottom, monogram centre. */
function circular(color, editable = false) {
    const D = 40, c = D / 2;
    const ring = (r, w) => `<circle cx="${c}" cy="${c}" r="${r}" fill="none" stroke="${color}" stroke-width="${w}"/>`;
    let b = ring(19.3, 0.7) + ring(13.1, 0.3);
    const bottom = `${IDS.krs} · ${IDS.nip}`;
    const TOP_SWEEP = 214; // degrees used by the company name, centred at the top
    const BOTTOM_SIZE = 1.8;
    if (editable) {
        b += `<defs><path id="arcTop" d="M ${c - 15.7} ${c} A 15.7 15.7 0 1 1 ${c + 15.7} ${c}"/><path id="arcBottom" d="M ${c - 16.9} ${c} A 16.9 16.9 0 0 0 ${c + 16.9} ${c}"/></defs>`;
        b += `<text font-family="Geist Mono, monospace" font-weight="600" font-size="2.15" fill="${color}"><textPath href="#arcTop" startOffset="50%" text-anchor="middle">${NAME}</textPath></text>`;
        b += `<text font-family="Geist Mono, monospace" font-weight="600" font-size="${BOTTOM_SIZE}" fill="${color}"><textPath href="#arcBottom" startOffset="50%" text-anchor="middle">${bottom}</textPath></text>`;
    } else {
        b += `<g fill="${color}">${fitOnCircle(NAME, c, c, 15.8, 2.15, TOP_SWEEP)}</g>`;
        b += `<g fill="${color}">${textOnCircle(mono, bottom, c, c, 16.95, BOTTOM_SIZE, { tracking: 0.03, centerAngle: 180, inside: true })}</g>`;
    }
    // Separating dots in the gaps between the two text arcs.
    const bottomSweep = (measure(mono, bottom, BOTTOM_SIZE, 0.03) / 16.95) * (180 / Math.PI);
    const dotAngle = (TOP_SWEEP / 2 + (360 - TOP_SWEEP - bottomSweep) / 4) * (Math.PI / 180);
    for (const sign of [-1, 1]) {
        b += `<circle cx="${(c + 16.4 * Math.sin(sign * dotAngle)).toFixed(3)}" cy="${(c - 16.4 * Math.cos(sign * dotAngle)).toFixed(3)}" r="0.45" fill="${color}"/>`;
    }
    b += monogram(c - 6.2, c - 8.2, 12.4, color);
    b += centred(editable, 'REGON 141801015', c, c + 8.4, 1.75, color, 0.06);
    return wrap(D, D, b, 'RAVHOLD circular stamp');
}

/** Fits text along the top of a circle within a sweep angle (degrees) by adjusting tracking. */
function fitOnCircle(text, cx, cy, r, size, sweepDeg) {
    const arc = (sweepDeg / 360) * 2 * Math.PI * r;
    const natural = measure(mono, text, size, 0);
    const tracking = Math.max(0, (arc - natural) / (size * (text.length - 1)));
    return textOnCircle(mono, text, cx, cy, r, size, { tracking, centerAngle: 0 });
}

/** Rectangular stamp, 60 × 24 mm: monogram, full name on two lines, identifiers. */
function rectangular(color, editable = false) {
    const W = 60, H = 24;
    let b = `<rect x="0.5" y="0.5" width="${W - 1}" height="${H - 1}" rx="1.6" fill="none" stroke="${color}" stroke-width="0.6"/>`;
    b += monogram(3.6, 5.2, 13.6, color);
    b += `<line x1="20.4" y1="4" x2="20.4" y2="${H - 4}" stroke="${color}" stroke-width="0.3"/>`;
    const x = 23;
    b += left(editable, 'RAVHOLD', x, 8.6, 4.6, color, 0.04, groteskBold, 'Host Grotesk', 700);
    b += left(editable, 'SPÓŁKA Z OGRANICZONĄ', x, 12.2, 2.05, color, 0.05, mono, 'Geist Mono', 600);
    b += left(editable, 'ODPOWIEDZIALNOŚCIĄ', x, 14.9, 2.05, color, 0.05, mono, 'Geist Mono', 600);
    b += `<line x1="${x}" y1="16.6" x2="${W - 3.5}" y2="16.6" stroke="${color}" stroke-width="0.25"/>`;
    b += left(editable, `${IDS.nip}  ${IDS.regon}`, x, 19.3, 1.75, color, 0.02, mono, 'Geist Mono', 600);
    b += left(editable, IDS.krs, x, 21.6, 1.75, color, 0.02, mono, 'Geist Mono', 600);
    return wrap(W, H, b, 'RAVHOLD rectangular stamp');
}

/** Minimal seal, 22 mm: monogram inside a ring with the short company name. */
function minimal(color, editable = false) {
    const D = 22, c = D / 2;
    let b = `<circle cx="${c}" cy="${c}" r="${10.6}" fill="none" stroke="${color}" stroke-width="0.55"/>`;
    const text = 'RAVHOLD SP. Z O.O. • RAVHOLD SP. Z O.O. •';
    if (editable) {
        b += `<defs><path id="ring" d="M ${c} ${c - 8.4} A 8.4 8.4 0 1 1 ${c - 0.01} ${c - 8.4}"/></defs>`;
        b += `<text font-family="Geist Mono, monospace" font-weight="600" font-size="1.75" fill="${color}"><textPath href="#ring" textLength="${(2 * Math.PI * 8.4 - 0.6).toFixed(2)}">${text}</textPath></text>`;
    } else {
        b += `<g fill="${color}">${fitOnCircle(text, c, c, 8.4, 1.75, 356)}</g>`;
    }
    b += monogram(c - 4.6, c - 4.6, 9.2, color);
    return wrap(D, D, b, 'RAVHOLD minimal seal');
}

function centred(editable, text, x, y, size, color, tracking) {
    if (editable) return `<text x="${x}" y="${y}" text-anchor="middle" font-family="Geist Mono, monospace" font-weight="600" font-size="${size}" letter-spacing="${tracking * size}" fill="${color}">${text}</text>`;
    const w = measure(mono, text, size, tracking);
    return `<path fill="${color}" d="${textPath(mono, text, x - w / 2, y, size, tracking)}"/>`;
}

function left(editable, text, x, y, size, color, tracking, fonts, fontName, weight) {
    if (editable) return `<text x="${x}" y="${y}" font-family="${fontName}, sans-serif" font-weight="${weight}" font-size="${size}" letter-spacing="${(tracking * size).toFixed(3)}" fill="${color}">${text}</text>`;
    return `<path fill="${color}" d="${textPath(fonts, text, x, y, size, tracking)}"/>`;
}

/* ---------- Output helpers ---------- */

function svgToPdf(svg, file) {
    const [, , w, h] = svg.match(/viewBox="([^"]+)"/)[1].split(/\s+/).map(Number);
    return new Promise((resolve, reject) => {
        const doc = new PDFDocument({ size: [w * PT_PER_MM, h * PT_PER_MM], margin: 0, info: { Title: 'RAVHOLD stamp — proposed design', Author: 'RAVHOLD Sp. z o.o.', Subject: NOTE } });
        const out = createWriteStream(file);
        out.on('finish', resolve).on('error', reject);
        doc.pipe(out);
        SVGtoPDF(doc, svg, 0, 0, { width: w * PT_PER_MM, height: h * PT_PER_MM, preserveAspectRatio: 'xMidYMid meet' });
        doc.end();
    });
}

async function png(svg, file, widthPx) {
    const widthMm = Number(svg.match(/viewBox="[^"]+"/)[0].split(/\s+/)[2]);
    const density = Math.ceil((widthPx / (widthMm / 25.4)) * 1.05); // render slightly above target, then downsample
    await sharp(Buffer.from(svg), { density, limitInputPixels: false }).resize({ width: widthPx }).png({ compressionLevel: 9 }).toFile(file);
}

/* ---------- Run ---------- */
const DESIGNS = { circular, rectangular, minimal };
for (const dir of ['svg', 'svg-editable', 'pdf', 'png']) mkdirSync(path.join(OUT, dir), { recursive: true });

const files = [];
for (const [name, make] of Object.entries(DESIGNS)) {
    for (const [version, { color }] of Object.entries(VERSIONS)) {
        const base = `ravhold-stamp-${name}-${version}-proposed`;
        const svg = make(color);
        writeFileSync(path.join(OUT, 'svg', `${base}.svg`), svg);
        writeFileSync(path.join(OUT, 'svg-editable', `${base}-editable.svg`), make(color, true));
        await svgToPdf(svg, path.join(OUT, 'pdf', `${base}.pdf`));
        await png(svg, path.join(OUT, 'png', `${base}-1200px.png`), 1200);
        await png(svg, path.join(OUT, 'png', `${base}-highres-4800px.png`), 4800);
        files.push(base);
    }
}

/* Specimen sheet */
const inline = (svg) => svg.replace(/<title[^>]*>.*?<\/title><desc[^>]*>.*?<\/desc>/s, '');
const card = (name, title, size) => `
  <div class="card">
    <div class="art">${inline(DESIGNS[name](COLORS.ink)).replace(/width="[^"]+mm" height="[^"]+mm"/, `style="width:${size[0]}mm;height:${size[1]}mm"`)}</div>
    <h3>${title}</h3><p class="muted">${size[0]} × ${size[1]} mm</p>
  </div>`;
const sheet = `<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><title>RAVHOLD stamp — proposed designs</title>
<link rel="stylesheet" href="../assets/documents.css">
<style>
  .banner { background: var(--lime); border-radius: 3mm; padding: 4mm 5mm; margin: 8mm 0 10mm; font-weight: 500; }
  .cards { display: grid; grid-template-columns: 1fr 1.45fr 0.85fr; gap: 5mm; }
  .card { background: var(--stone-light); border-radius: 4mm; padding: 8mm 6mm; text-align: center; }
  .art { height: 48mm; display: flex; align-items: center; justify-content: center; margin-bottom: 5mm; }
  .wm { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; pointer-events: none; }
  .wm span { transform: rotate(-30deg); font-family: 'Mono', monospace; font-size: 34pt; letter-spacing: .2em; color: rgba(19,19,19,.06); white-space: nowrap; }
  table { width: 100%; border-collapse: collapse; font-size: 8.5pt; margin-top: 8mm; }
  td, th { text-align: left; padding: 2mm 0; border-bottom: .2mm solid var(--stone-mid); vertical-align: top; }
</style></head><body>
<div class="page">
  <div class="wm"><span>PROPOSED DESIGN</span></div>
  <p class="label">Corporate identity · Stamp</p>
  <h1 style="margin-top:6mm">Proposed stamp designs</h1>
  <div class="banner">Proposed corporate design — not an officially registered or legally issued seal. For approval by the management board before any stamp is produced.</div>
  <div class="cards">
    ${card('circular', 'Circular stamp', [40, 40])}
    ${card('rectangular', 'Rectangular stamp', [60, 24])}
    ${card('minimal', 'Minimal seal', [22, 22])}
  </div>
  <table>
    <tr><th>Content</th><td>Full company name “${NAME}”, ${IDS.krs}, ${IDS.nip}, ${IDS.regon}. No address or contact details.</td></tr>
    <tr><th>Production version</th><td>Pure black, all type outlined, minimum line weight 0.25 mm, minimum type height 1.2 mm. Supply the PDF or SVG to the stamp maker at 100% scale.</td></tr>
    <tr><th>Digital version</th><td>Brand ink colour (#131313) on a transparent background, for use on electronic documents. Apply only where the company has authorised it.</td></tr>
    <tr><th>Editable files</th><td>“-editable.svg” files keep live text (Host Grotesk, Geist Mono) for adjustment in a vector editor.</td></tr>
  </table>
  <div class="folio"><span class="label">RAVHOLD Sp. z o.o.</span><span class="label">Proposed design</span></div>
</div></body></html>`;
const sheetFile = path.join(OUT, 'ravhold-stamp-specimen-proposed.html');
writeFileSync(sheetFile, sheet);
await htmlToPdf(sheetFile, path.join(OUT, 'ravhold-stamp-specimen-proposed.pdf'));
await htmlToPng(sheetFile, path.join(OUT, 'ravhold-stamp-specimen-proposed.png'), { width: 794, height: 1123, scale: 2 });

console.log(`Wrote ${files.length} stamp variants (svg, editable svg, pdf, png) and the specimen sheet to documents/stamp`);
