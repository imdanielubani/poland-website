/**
 * Generates the RAVHOLD A4 letterhead in every delivery format:
 *   documents/letterhead/ravhold-letterhead.docx  (editable Word template: real header/footer)
 *   documents/letterhead/ravhold-letterhead.html  (editable in a browser, prints to A4)
 *   documents/letterhead/ravhold-letterhead.pdf   (print-ready blank)
 *   documents/letterhead/ravhold-letterhead.svg   (vector master, text outlined)
 *   documents/letterhead/ravhold-letterhead.png   (300 dpi preview)
 * Header (logo, legal form, e-mail) and footer (legal name and registry identifiers) only.
 * Deliberately contains no address or telephone number.
 * Usage: node tools/branding/letterhead.mjs
 */
import { mkdirSync, readFileSync, writeFileSync } from 'node:fs';
import path from 'node:path';
import sharp from 'sharp';
import {
    AlignmentType, BorderStyle, Document, Footer, Header, ImageRun, Packer, PageNumber, Paragraph,
    TabStopType, TextRun, convertMillimetersToTwip,
} from 'docx';
import { ROOT, COLORS, family, measure, textPath } from './lib.mjs';
import { horizontal } from './logos.mjs';
import { htmlToPdf, htmlToPng } from './pdf.mjs';

const OUT = path.join(ROOT, 'documents/letterhead');
const COMPANY = {
    legal: 'RAVHOLD SPÓŁKA Z OGRANICZONĄ ODPOWIEDZIALNOŚCIĄ',
    ids: 'KRS 0000327549  ·  NIP 7010177519  ·  REGON 141801015  ·  Share capital PLN 50,000.00',
    email: 'info@ravholdspolka.com',
};
const M = { left: 20, right: 20, top: 16 }; // mm

mkdirSync(OUT, { recursive: true });

/* ---------- Logo (shared) ---------- */
const logoSvg = horizontal({ mark: COLORS.ink, word: COLORS.ink });
const [, , vbW, vbH] = logoSvg.match(/viewBox="([^"]+)"/)[1].split(' ').map(Number);
const logoInner = logoSvg.replace(/^.*?<\/title>/s, '').replace(/<\/svg>\s*$/, '');
const LOGO_H = 9; // mm
const LOGO_W = (vbW / vbH) * LOGO_H;

/* ---------- SVG master (mm units, outlined type) ---------- */
function buildSvg() {
    const mono = family('geist-mono', 500);
    const grotesk = family('host-grotesk', 400);
    const W = 210, H = 297;
    const right = W - M.right;
    const label = (t, x, y, anchor = 'start', size = 2.1) => {
        const w = measure(mono, t, size, 0.12);
        const x0 = anchor === 'end' ? x - w : x;
        return `<path fill="${COLORS.muted}" d="${textPath(mono, t, x0, y, size, 0.12)}"/>`;
    };
    const line = (x1, y, x2, color = COLORS.stoneMid, w = 0.2) => `<line x1="${x1}" y1="${y}" x2="${x2}" y2="${y}" stroke="${color}" stroke-width="${w}"/>`;

    let b = '';
    b += `<svg x="${M.left}" y="${M.top}" width="${LOGO_W}" height="${LOGO_H}" viewBox="0 0 ${vbW} ${vbH}">${logoInner}</svg>`;
    b += label('SP. Z O.O.', right, M.top + 2.6, 'end');
    const ew = measure(grotesk, COMPANY.email, 2.9, 0);
    b += `<path fill="${COLORS.ink}" d="${textPath(grotesk, COMPANY.email, right - ew, M.top + 7.6, 2.9, 0)}"/>`;
    b += line(M.left, 33, right) + line(M.left, 33, M.left + 28, COLORS.lime, 1.2);

    b += line(M.left, 281, right);
    b += `<path fill="${COLORS.ink}" d="${textPath(mono, COMPANY.legal, M.left, 286, 2.1, 0.08)}"/>`;
    b += `<path fill="${COLORS.muted}" d="${textPath(grotesk, COMPANY.ids, M.left, 290.5, 2.3, 0)}"/>`;

    return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ${W} ${H}" width="${W}mm" height="${H}mm" role="img" aria-labelledby="t">` +
        `<title id="t">RAVHOLD Sp. z o.o. — A4 letterhead</title><rect width="${W}" height="${H}" fill="#fff"/>${b}</svg>\n`;
}

/* ---------- HTML (editable) ---------- */
function buildHtml() {
    const logo = `<svg viewBox="0 0 ${vbW} ${vbH}" style="height:${LOGO_H}mm;width:${LOGO_W.toFixed(2)}mm" role="img" aria-label="RAVHOLD">${logoInner}</svg>`;
    return `<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>RAVHOLD Sp. z o.o. — Letterhead</title>
<link rel="stylesheet" href="../assets/documents.css">
<style>
  .lh { padding: ${M.top}mm ${M.right}mm 0 ${M.left}mm; display: flex; flex-direction: column; }
  .lh-head { display: flex; justify-content: space-between; align-items: flex-end; padding-bottom: 5mm; border-bottom: .2mm solid var(--stone-mid); position: relative; }
  .lh-head::after { content: ''; position: absolute; left: 0; bottom: -.6mm; width: 28mm; height: 1.2mm; background: var(--lime); }
  .lh-contact { text-align: right; line-height: 1.5; }
  .lh-contact .email { display: block; font-size: 8.5pt; color: var(--ink); }
  .lh-body { flex: 1; margin: 12mm 0 30mm; font-size: 10.5pt; line-height: 1.6; outline: none; }
  .lh-foot { position: absolute; left: ${M.left}mm; right: ${M.right}mm; bottom: 8mm; border-top: .2mm solid var(--stone-mid); padding-top: 2.5mm; font-size: 6.6pt; color: var(--muted); }
  .lh-foot strong { font-family: 'Mono', monospace; font-weight: 500; color: var(--ink); letter-spacing: .08em; display: block; margin-bottom: .8mm; }
  @media screen { body { background: #e6e4e0; padding: 10mm 0; } .page { margin: 0 auto; box-shadow: 0 2mm 8mm rgba(0,0,0,.12); } }
</style>
</head>
<body>
<div class="page lh" style="padding-bottom:0">
  <header class="lh-head">${logo}<div class="lh-contact"><span class="label">Sp. z o.o.</span><span class="email">${COMPANY.email}</span></div></header>
  <div class="lh-body" contenteditable="true" aria-label="Letter text"></div>
  <footer class="lh-foot"><strong>${COMPANY.legal}</strong>${COMPANY.ids}</footer>
</div>
</body>
</html>
`;
}

/* ---------- DOCX (editable Word document with header and footer) ---------- */
async function buildDocx() {
    const png = await sharp(Buffer.from(logoSvg)).resize({ height: 240 }).png().toBuffer();
    const { width, height } = await sharp(png).metadata();
    const logoHeightPx = 34; // ≈ 9 mm at 96 dpi
    const font = 'Arial';
    const grey = '5B5A57';
    const rule = { style: BorderStyle.SINGLE, size: 4, color: 'CBC9C6', space: 6 };

    const doc = new Document({
        creator: 'RAVHOLD Sp. z o.o.',
        title: 'RAVHOLD letterhead',
        description: 'Corporate letterhead template (A4)',
        styles: { default: { document: { run: { font, size: 21 } } } },
        sections: [{
            properties: {
                page: {
                    size: { width: convertMillimetersToTwip(210), height: convertMillimetersToTwip(297) },
                    margin: { top: convertMillimetersToTwip(40), bottom: convertMillimetersToTwip(30), left: convertMillimetersToTwip(M.left), right: convertMillimetersToTwip(M.right), header: convertMillimetersToTwip(14), footer: convertMillimetersToTwip(9) },
                },
            },
            headers: {
                default: new Header({
                    children: [new Paragraph({
                        border: { bottom: rule },
                        tabStops: [{ type: TabStopType.RIGHT, position: convertMillimetersToTwip(170) }],
                        children: [
                            new ImageRun({ type: 'png', data: png, transformation: { width: Math.round((width / height) * logoHeightPx), height: logoHeightPx }, altText: { title: 'RAVHOLD', description: 'RAVHOLD logo', name: 'logo' } }),
                            new TextRun({ text: '\t' + COMPANY.email, font, size: 17, color: '131313' }),
                        ],
                    })],
                }),
            },
            footers: {
                default: new Footer({
                    children: [
                        new Paragraph({ border: { top: rule }, spacing: { before: 0, after: 20 }, tabStops: [{ type: TabStopType.RIGHT, position: convertMillimetersToTwip(170) }],
                            children: [new TextRun({ text: COMPANY.legal, font, size: 13, bold: true, characterSpacing: 10 }), new TextRun({ children: ['\tPage ', PageNumber.CURRENT, ' of ', PageNumber.TOTAL_PAGES], font, size: 13, color: grey })] }),
                        new Paragraph({ children: [new TextRun({ text: COMPANY.ids, font, size: 13, color: grey })] }),
                    ],
                }),
            },
            children: [new Paragraph({ children: [new TextRun({ text: '', font, size: 21 })] })],
        }],
    });
    writeFileSync(path.join(OUT, 'ravhold-letterhead.docx'), await Packer.toBuffer(doc));
}

/* ---------- Run ---------- */
writeFileSync(path.join(OUT, 'ravhold-letterhead.svg'), buildSvg());
const htmlFile = path.join(OUT, 'ravhold-letterhead.html');
writeFileSync(htmlFile, buildHtml());
await htmlToPdf(htmlFile, path.join(OUT, 'ravhold-letterhead.pdf'));
await htmlToPng(htmlFile, path.join(OUT, 'ravhold-letterhead.png'), { width: 794, height: 1123, scale: 3.125 });
await buildDocx();
console.log('Letterhead written to documents/letterhead (docx, html, pdf, svg, png)');
