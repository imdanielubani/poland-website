/**
 * Stationery usage guide (letterhead + proposed stamp) as DOCX, HTML and PDF:
 *   documents/corporate-identity/ravhold-stationery-guide.{docx,html,pdf}
 * Usage: node tools/branding/stationery-guide.mjs
 */
import { writeFileSync } from 'node:fs';
import path from 'node:path';
import {
    AlignmentType, BorderStyle, Document, Footer, HeadingLevel, Packer, PageNumber, Paragraph, ShadingType,
    Table, TableCell, TableRow, TextRun, WidthType, convertMillimetersToTwip,
} from 'docx';
import { ROOT } from './lib.mjs';
import { htmlToPdf } from './pdf.mjs';

const OUT = path.join(ROOT, 'documents/corporate-identity');
const VERSION = '1.0 — December 2026';

/* Single source of content: [type, ...] blocks rendered to both HTML and DOCX. */
const CONTENT = [
    ['h1', 'Stationery guide'],
    ['lead', 'How to use the RAVHOLD letterhead and the proposed corporate stamp consistently and safely.'],
    ['meta', `Version ${VERSION}`],

    ['h2', '1. Files'],
    ['table', [
        ['Item', 'Files', 'Use'],
        ['Letterhead (editable)', 'letterhead/ravhold-letterhead.docx', 'Write letters in Word. Header and footer are built in.'],
        ['Letterhead (browser)', 'letterhead/ravhold-letterhead.html', 'Type directly in the page, then print or save as PDF.'],
        ['Letterhead (print master)', 'letterhead/ravhold-letterhead.pdf, .svg, .png', 'Professional printing, pre-printed paper, previews.'],
        ['Stamp — production', 'stamp/svg, stamp/pdf (“-production-proposed”)', 'Supply to a stamp maker after approval.'],
        ['Stamp — digital', 'stamp/png (“-digital-proposed”)', 'Electronic documents, only where authorised.'],
        ['Stamp — editable', 'stamp/svg-editable', 'Adjustments in a vector editor (live text).'],
        ['Stamp specimen', 'stamp/ravhold-stamp-specimen-proposed.pdf', 'Presentation for approval.'],
    ]],

    ['h2', '2. Letterhead'],
    ['h3', 'Layout'],
    ['ul', [
        'A4 portrait. Margins: left and right 20 mm; text area starts 40 mm from the top; footer 9 mm from the bottom.',
        'Header: RAVHOLD logo (horizontal, ink) with the legal-form descriptor. Never redraw, recolour or stretch the logo.',
        'Footer: full company name and registry identifiers (KRS, NIP, REGON) and share capital, with page numbering in Word.',
        'Fields: Reference, Date, Recipient, Subject, body, signature, name and position.',
    ]],
    ['h3', 'Writing a letter'],
    ['ol', [
        'Open ravhold-letterhead.docx and save a copy under a new name; do not overwrite the template.',
        'Replace every text in square brackets. Keep the Normal style for body text (Arial 10.5 pt).',
        'Reference format: RH/<sequence>/<year>, for example RH/014/2026. Date format: DD.MM.YYYY.',
        'Sign by hand, or apply an authorised electronic signature. Export to PDF for sending.',
    ]],
    ['h3', 'Printing'],
    ['ul', [
        'Paper: white, uncoated, 100–120 g/m². Print at 100% scale (no “fit to page”).',
        'For pre-printed stock, use the PDF or SVG master; colours: ink #131313, accent lime #D6FD70, grey #5B5A57.',
    ]],
    ['h3', 'Contact details'],
    ['p', 'The letterhead intentionally contains no address, telephone number or email address. If contact details are needed in a specific letter, add them in the body text of that letter only.'],
    ['note', 'Legal review: Polish law (art. 206 of the Commercial Companies Code) lists information a limited liability company must include in its business letters and order forms, including the company’s seat and address and the registry court. The current letterhead follows the instruction to omit location details. Before formal use, the management board should confirm with its legal adviser whether the seat, address and registry court must be added to the footer.'],

    ['h2', '3. Corporate stamp — proposed designs'],
    ['note', 'All three stamp designs are proposals. They are not an officially registered or legally issued seal. A stamp may be produced only after written approval by the management board.'],
    ['h3', 'Designs'],
    ['table', [
        ['Design', 'Size', 'Content'],
        ['Circular', '40 × 40 mm', 'Full company name, KRS, NIP, REGON, monogram.'],
        ['Rectangular', '60 × 24 mm', 'RAVHOLD, legal form in full, NIP, REGON, KRS, monogram.'],
        ['Minimal seal', '22 × 22 mm', 'RAVHOLD SP. Z O.O. and monogram — for embossing or sealing envelopes.'],
    ]],
    ['h3', 'Production'],
    ['ul', [
        'Give the stamp maker the “-production-proposed” PDF or SVG at 100% scale. All type is outlined; the minimum line weight is 0.25 mm.',
        'Request a proof before the order is finalised and check every digit of the identifiers against the National Court Register.',
        'Ink: black, unless the management board decides otherwise.',
    ]],
    ['h3', 'Digital use and safekeeping'],
    ['ul', [
        'A stamp image on a document is not a signature. Use the digital version only together with an authorised signature or approval.',
        'Keep high-resolution stamp files in restricted storage, not on shared drives or public websites.',
        'Keep the physical stamp locked away; record who holds it. Report loss immediately to the management board.',
    ]],

    ['h2', '4. Typography and colour'],
    ['table', [
        ['Element', 'Specification'],
        ['Brand typefaces', 'Plus Jakarta Sans (text), Host Grotesk (display), Geist Mono (labels)'],
        ['Office documents', 'Arial (universally available) for body text in Word templates'],
        ['Ink', '#131313'],
        ['Accent (lime)', '#D6FD70 — accent only, never for text'],
        ['Secondary text', '#5B5A57'],
    ]],

    ['h2', '5. Maintenance'],
    ['p', 'The letterhead and stamp files are generated from source scripts in the website repository (tools/branding/letterhead.mjs and tools/branding/stamp.mjs). If company identifiers change, update the configuration and regenerate every format so that all files remain consistent.'],
];

/* ---------- HTML / PDF ---------- */
const esc = (s) => s.replace(/&/g, '&amp;').replace(/</g, '&lt;');
function toHtml() {
    const body = CONTENT.map(([type, v]) => {
        switch (type) {
            case 'h1': return `<p class="label">RAVHOLD Sp. z o.o. · Corporate identity</p><h1>${esc(v)}</h1>`;
            case 'lead': return `<p class="lead">${esc(v)}</p>`;
            case 'meta': return `<p class="label" style="margin-bottom:8mm">${esc(v)}</p>`;
            case 'h2': return `<h2>${esc(v)}</h2>`;
            case 'h3': return `<h3>${esc(v)}</h3>`;
            case 'p': return `<p>${esc(v)}</p>`;
            case 'note': return `<p class="note">${esc(v)}</p>`;
            case 'ul': return `<ul>${v.map((i) => `<li>${esc(i)}</li>`).join('')}</ul>`;
            case 'ol': return `<ol>${v.map((i) => `<li>${esc(i)}</li>`).join('')}</ol>`;
            case 'table': return `<table><thead><tr>${v[0].map((c) => `<th>${esc(c)}</th>`).join('')}</tr></thead><tbody>${v.slice(1).map((r) => `<tr>${r.map((c) => `<td>${esc(c)}</td>`).join('')}</tr>`).join('')}</tbody></table>`;
            default: return '';
        }
    }).join('\n');
    return `<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><title>RAVHOLD — Stationery guide</title>
<link rel="stylesheet" href="../assets/documents.css">
<style>
  @page { size: A4; margin: 18mm 18mm 20mm; }
  body { font-size: 9.5pt; }
  h1 { font-size: 30pt; margin: 4mm 0 4mm; } h2 { font-size: 15pt; margin: 9mm 0 3mm; break-after: avoid; } h3 { font-size: 10.5pt; margin: 5mm 0 2mm; break-after: avoid; }
  .lead { font-size: 12pt; color: var(--muted); max-width: 140mm; }
  p, li { max-width: none; } ul, ol { padding-left: 5mm; margin: 0 0 3mm; } li { margin-bottom: 1.2mm; }
  .note { background: var(--stone-light); border-left: 1.2mm solid var(--lime); padding: 3mm 4mm; border-radius: 1.5mm; }
  table { width: 100%; border-collapse: collapse; margin: 2mm 0 4mm; font-size: 8.5pt; break-inside: avoid; }
  th { text-align: left; font-family: 'Mono', monospace; font-weight: 500; font-size: 7pt; letter-spacing: .08em; text-transform: uppercase; color: var(--muted); border-bottom: .3mm solid var(--ink); padding: 1.5mm 2mm 1.5mm 0; }
  td { border-bottom: .2mm solid var(--stone-mid); padding: 2mm 2mm 2mm 0; vertical-align: top; }
</style></head><body>${body}</body></html>`;
}

/* ---------- DOCX ---------- */
function toDocx() {
    const font = 'Arial';
    const run = (text, o = {}) => new TextRun({ text, font, size: 20, ...o });
    const children = [];
    for (const [type, v] of CONTENT) {
        if (type === 'h1') {
            children.push(new Paragraph({ children: [run('RAVHOLD SP. Z O.O. · CORPORATE IDENTITY', { size: 14, color: '5B5A57', characterSpacing: 20 })] }));
            children.push(new Paragraph({ heading: HeadingLevel.TITLE, spacing: { before: 120, after: 120 }, children: [run(v, { size: 56, color: '131313' })] }));
        } else if (type === 'lead') children.push(new Paragraph({ spacing: { after: 120 }, children: [run(v, { size: 24, color: '5B5A57' })] }));
        else if (type === 'meta') children.push(new Paragraph({ spacing: { after: 360 }, children: [run(v, { size: 16, color: '5B5A57' })] }));
        else if (type === 'h2') children.push(new Paragraph({ heading: HeadingLevel.HEADING_1, spacing: { before: 360, after: 120 }, children: [run(v, { size: 30, bold: true, color: '131313' })] }));
        else if (type === 'h3') children.push(new Paragraph({ heading: HeadingLevel.HEADING_2, spacing: { before: 200, after: 80 }, children: [run(v, { size: 22, bold: true, color: '131313' })] }));
        else if (type === 'p') children.push(new Paragraph({ spacing: { after: 120, line: 290 }, children: [run(v)] }));
        else if (type === 'note') children.push(new Paragraph({ spacing: { before: 80, after: 160, line: 290 }, shading: { type: ShadingType.CLEAR, fill: 'F1F9DC', color: 'auto' }, border: { left: { style: BorderStyle.SINGLE, size: 24, color: 'D6FD70', space: 8 } }, children: [run(v)] }));
        else if (type === 'ul' || type === 'ol') v.forEach((item, i) => children.push(new Paragraph({ spacing: { after: 60, line: 280 }, indent: { left: 360, hanging: 240 }, children: [run(type === 'ul' ? `•\t${item}` : `${i + 1}.\t${item}`)] })));
        else if (type === 'table') children.push(new Table({
            width: { size: 100, type: WidthType.PERCENTAGE },
            rows: v.map((row, r) => new TableRow({ tableHeader: r === 0, children: row.map((cell) => new TableCell({
                margins: { top: 60, bottom: 60, left: 80, right: 80 },
                shading: r === 0 ? { type: ShadingType.CLEAR, fill: 'F7F5F1', color: 'auto' } : undefined,
                children: [new Paragraph({ children: [run(cell, r === 0 ? { bold: true, size: 17 } : { size: 18 })] })],
            })) })),
        }), new Paragraph({ spacing: { after: 120 }, children: [] }));
    }
    return new Document({
        creator: 'RAVHOLD Sp. z o.o.', title: 'RAVHOLD stationery guide', description: 'Letterhead and proposed stamp usage guide',
        styles: { default: { document: { run: { font, size: 20 } } } },
        sections: [{
            properties: { page: { size: { width: convertMillimetersToTwip(210), height: convertMillimetersToTwip(297) }, margin: { top: convertMillimetersToTwip(20), bottom: convertMillimetersToTwip(20), left: convertMillimetersToTwip(20), right: convertMillimetersToTwip(20) } } },
            footers: { default: new Footer({ children: [new Paragraph({ alignment: AlignmentType.RIGHT, children: [new TextRun({ children: ['RAVHOLD Sp. z o.o. · Stationery guide · ', PageNumber.CURRENT], font, size: 14, color: '5B5A57' })] })] }) },
            children,
        }],
    });
}

const htmlFile = path.join(OUT, 'ravhold-stationery-guide.html');
writeFileSync(htmlFile, toHtml());
await htmlToPdf(htmlFile, path.join(OUT, 'ravhold-stationery-guide.pdf'));
writeFileSync(path.join(OUT, 'ravhold-stationery-guide.docx'), await Packer.toBuffer(toDocx()));
console.log('Stationery guide written to documents/corporate-identity (docx, html, pdf)');
