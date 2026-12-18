/**
 * Generates the RAVHOLD A4 letterhead in every delivery format:
 *   documents/letterhead/ravhold-letterhead.docx  (editable Word template: real header/footer)
 *   documents/letterhead/ravhold-letterhead.html  (editable in a browser, prints to A4)
 *   documents/letterhead/ravhold-letterhead.pdf   (print-ready blank)
 *   documents/letterhead/ravhold-letterhead.svg   (vector master, text outlined)
 *   documents/letterhead/ravhold-letterhead.png   (300 dpi preview)
 * Deliberately contains no address, telephone number or email address.
 * Usage: node tools/branding/letterhead.mjs
 */
import { mkdirSync, readFileSync, writeFileSync } from 'node:fs';
import path from 'node:path';
import sharp from 'sharp';
import {
    AlignmentType, BorderStyle, Document, Footer, Header, ImageRun, Packer, PageNumber, Paragraph,
    Table, TableCell, TableRow, TabStopType, TextRun, WidthType, convertMillimetersToTwip,
} from 'docx';
import { ROOT, COLORS, family, measure, textPath } from './lib.mjs';
import { horizontal } from './logos.mjs';
import { htmlToPdf, htmlToPng } from './pdf.mjs';

const OUT = path.join(ROOT, 'documents/letterhead');
const COMPANY = {
    legal: 'RAVHOLD SPÓŁKA Z OGRANICZONĄ ODPOWIEDZIALNOŚCIĄ',
    ids: 'KRS 0000327549  ·  NIP 7010177519  ·  REGON 141801015  ·  Share capital PLN 50,000.00',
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
    const field = (t, x, y, w) => label(t, x, y) + line(x, y + 6, x + w);

    let b = '';
    b += `<svg x="${M.left}" y="${M.top}" width="${LOGO_W}" height="${LOGO_H}" viewBox="0 0 ${vbW} ${vbH}">${logoInner}</svg>`;
    b += label('SP. Z O.O.', right, M.top + 5.6, 'end');
    b += line(M.left, 33, right) + line(M.left, 33, M.left + 28, COLORS.lime, 1.2);

    b += field('REFERENCE', M.left, 46, 52) + field('DATE', 132, 46, 58);
    b += label('RECIPIENT', M.left, 64) + line(M.left, 71, 100) + line(M.left, 78, 100) + line(M.left, 85, 100);
    b += field('SUBJECT', M.left, 98, right - M.left);

    b += label('SIGNATURE', M.left, 238) + line(M.left, 252, 90, COLORS.ink, 0.25);
    b += field('NAME', M.left, 260, 70) + field('POSITION', 108, 260, 82);

    b += line(M.left, 281, right);
    b += `<path fill="${COLORS.ink}" d="${textPath(mono, COMPANY.legal, M.left, 286, 2.1, 0.08)}"/>`;
    b += `<path fill="${COLORS.muted}" d="${textPath(grotesk, COMPANY.ids, M.left, 290.5, 2.3, 0)}"/>`;

    return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ${W} ${H}" width="${W}mm" height="${H}mm" role="img" aria-labelledby="t">` +
        `<title id="t">RAVHOLD Sp. z o.o. — A4 letterhead</title><rect width="${W}" height="${H}" fill="#fff"/>${b}</svg>\n`;
}

/* ---------- HTML (editable) ---------- */
function buildHtml() {
    const logo = `<svg viewBox="0 0 ${vbW} ${vbH}" style="height:${LOGO_H}mm;width:${LOGO_W.toFixed(2)}mm" role="img" aria-label="RAVHOLD">${logoInner}</svg>`;
    const f = (label, ph, cls = '') => `<div class="lh-field ${cls}"><span class="label">${label}</span><div class="lh-value" contenteditable="true" data-placeholder="${ph}"></div></div>`;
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
  .lh-meta { display: grid; grid-template-columns: 1fr 1fr; gap: 6mm 20mm; margin-top: 9mm; }
  .lh-field .label { display: block; margin-bottom: 1.5mm; }
  .lh-value { min-height: 6mm; border-bottom: .2mm solid var(--stone-mid); font-size: 10pt; outline: none; }
  .lh-value:empty::before { content: attr(data-placeholder); color: #b4b2ae; }
  .lh-recipient .lh-value { min-height: 20mm; white-space: pre-line; }
  .lh-subject { margin-top: 6mm; }
  .lh-body { flex: 1; margin-top: 10mm; font-size: 10.5pt; line-height: 1.6; outline: none; min-height: 100mm; }
  .lh-body:empty::before { content: attr(data-placeholder); color: #b4b2ae; }
  .lh-sign { display: grid; grid-template-columns: 1fr 1fr; gap: 6mm 20mm; margin-bottom: 26mm; }
  .lh-sign .sig { grid-column: 1 / -1; width: 70mm; }
  .lh-sign .sig .lh-value { min-height: 14mm; border-bottom-color: var(--ink); }
  .lh-foot { position: absolute; left: ${M.left}mm; right: ${M.right}mm; bottom: 8mm; border-top: .2mm solid var(--stone-mid); padding-top: 2.5mm; font-size: 6.6pt; color: var(--muted); }
  .lh-foot strong { font-family: 'Mono', monospace; font-weight: 500; color: var(--ink); letter-spacing: .08em; display: block; margin-bottom: .8mm; }
  @media screen { body { background: #e6e4e0; padding: 10mm 0; } .page { margin: 0 auto; box-shadow: 0 2mm 8mm rgba(0,0,0,.12); } }
  @media print { [contenteditable]:empty::before { content: none; } }
</style>
</head>
<body>
<div class="page lh" style="padding-bottom:0">
  <header class="lh-head">${logo}<span class="label">Sp. z o.o.</span></header>
  <section class="lh-meta">
    ${f('Reference', 'RH/000/2026')}
    ${f('Date', 'DD.MM.YYYY')}
    ${f('Recipient', 'Name\nOrganisation', 'lh-recipient')}
  </section>
  ${f('Subject', 'Subject of the letter', 'lh-subject')}
  <div class="lh-body" contenteditable="true" data-placeholder="Type the letter here."></div>
  <section class="lh-sign">
    ${f('Signature', '', 'sig')}
    ${f('Name', 'Full name')}
    ${f('Position', 'Position')}
  </section>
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
    const label = (t) => new TextRun({ text: t.toUpperCase(), font, size: 14, color: grey, characterSpacing: 20 });
    const value = (t) => new TextRun({ text: t, font, size: 20 });
    const fieldCell = (l, v) => new TableCell({
        width: { size: 50, type: WidthType.PERCENTAGE },
        borders: { top: { style: BorderStyle.NONE }, left: { style: BorderStyle.NONE }, right: { style: BorderStyle.NONE }, bottom: { style: BorderStyle.SINGLE, size: 4, color: 'CBC9C6' } },
        margins: { bottom: 80, right: 400 },
        children: [new Paragraph({ children: [label(l)] }), new Paragraph({ spacing: { before: 40 }, children: [value(v)] })],
    });
    const fields = (pairs) => new Table({
        width: { size: 100, type: WidthType.PERCENTAGE },
        borders: { insideHorizontal: { style: BorderStyle.NONE }, insideVertical: { style: BorderStyle.NONE }, top: { style: BorderStyle.NONE }, bottom: { style: BorderStyle.NONE }, left: { style: BorderStyle.NONE }, right: { style: BorderStyle.NONE } },
        rows: [new TableRow({ children: pairs.map(([l, v]) => fieldCell(l, v)) })],
    });
    const p = (text, opts = {}) => new Paragraph({ spacing: { after: 160, line: 300 }, ...opts, children: [new TextRun({ text, font, size: 21, ...(opts.run ?? {}) })] });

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
                            new TextRun({ text: '\tSP. Z O.O.', font: 'Courier New', size: 14, color: grey, characterSpacing: 20 }),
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
            children: [
                fields([['Reference', '[RH/000/2026]'], ['Date', '[DD.MM.YYYY]']]),
                new Paragraph({ spacing: { before: 360 }, children: [label('Recipient')] }),
                p('[Recipient name]', { spacing: { before: 60, after: 0 } }),
                p('[Organisation]', { spacing: { after: 360 } }),
                new Paragraph({ spacing: { after: 360 }, children: [new TextRun({ text: 'Subject: ', font, size: 21, bold: true }), new TextRun({ text: '[Subject of the letter]', font, size: 21, bold: true })] }),
                p('[Dear …],'),
                p('[Type the letter here. Replace every text in square brackets, including this paragraph. Use the Normal style for body text so that the layout stays consistent.]'),
                p('[Second paragraph.]'),
                p('Yours sincerely,', { spacing: { before: 360, after: 900 } }),
                new Paragraph({ border: { top: { style: BorderStyle.SINGLE, size: 4, color: '131313', space: 4 } }, indent: { right: convertMillimetersToTwip(100) }, children: [label('Signature')] }),
                p('[Full name]', { spacing: { before: 120, after: 0 }, run: { bold: true } }),
                p('[Position]', { spacing: { after: 0 } }),
                p('RAVHOLD Sp. z o.o.'),
            ],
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
