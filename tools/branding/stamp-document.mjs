/**
 * Editable Word document presenting each proposed stamp design on its own page at true size:
 *   documents/stamp/ravhold-stamps-editable.docx
 * Each stamp is a movable, resizable picture; all text on the page is editable.
 * Run `npm run brand:stamp` first (it produces the PNG files used here).
 * Usage: node tools/branding/stamp-document.mjs
 */
import { readFileSync, writeFileSync } from 'node:fs';
import path from 'node:path';
import sharp from 'sharp';
import {
    AlignmentType, Document, Footer, ImageRun, Packer, PageBreak, Paragraph, TextRun, convertMillimetersToTwip,
} from 'docx';
import { ROOT } from './lib.mjs';

const DIR = path.join(ROOT, 'documents/stamp');
const FONT = 'Arial';
const PX_PER_MM = 96 / 25.4; // Word picture sizes are given in pixels at 96 dpi
const NOTE = 'Proposed corporate design — not an officially registered or legally issued seal.';

const STAMPS = [
    { file: 'circular', title: 'Circular stamp', size: [40, 40], text: 'Full company name, KRS, NIP and REGON around the RH monogram.' },
    { file: 'rectangular', title: 'Rectangular stamp', size: [60, 24], text: 'RAVHOLD, full legal form, NIP, REGON and KRS beside the RH monogram.' },
    { file: 'minimal', title: 'Minimal seal', size: [22, 22], text: 'RH monogram inside a ring reading RAVHOLD SP. Z O.O.' },
];

const run = (text, o = {}) => new TextRun({ text, font: FONT, size: 21, ...o });

async function stampPage({ file, title, size, text }, last) {
    const png = path.join(DIR, 'png', `ravhold-stamp-${file}-digital-proposed-highres-4800px.png`);
    const data = await sharp(readFileSync(png)).resize({ width: 1600 }).png().toBuffer();
    const [w, h] = size;

    return [
        new Paragraph({ spacing: { after: 120 }, children: [run('RAVHOLD SP. Z O.O.', { size: 16, color: '5B5A57', characterSpacing: 20 })] }),
        new Paragraph({ spacing: { after: 240 }, children: [run(title, { size: 40, bold: true })] }),
        new Paragraph({ spacing: { after: 600 }, children: [run(`${text} Size: ${w} × ${h} mm.`)] }),
        new Paragraph({
            alignment: AlignmentType.CENTER,
            spacing: { after: 600 },
            children: [new ImageRun({
                type: 'png',
                data,
                transformation: { width: Math.round(w * PX_PER_MM), height: Math.round(h * PX_PER_MM) },
                altText: { title, description: `${title} — proposed design`, name: file },
            })],
        }),
        new Paragraph({ alignment: AlignmentType.CENTER, children: [run(NOTE, { size: 16, italics: true, color: '5B5A57' })] }),
        ...(last ? [] : [new Paragraph({ children: [new PageBreak()] })]),
    ];
}

const pages = [];
for (const [i, stamp] of STAMPS.entries()) {
    pages.push(...await stampPage(stamp, i === STAMPS.length - 1));
}

const doc = new Document({
    creator: 'RAVHOLD Sp. z o.o.',
    title: 'RAVHOLD stamp designs (proposed)',
    description: NOTE,
    styles: { default: { document: { run: { font: FONT, size: 21 } } } },
    sections: [{
        properties: {
            page: {
                size: { width: convertMillimetersToTwip(210), height: convertMillimetersToTwip(297) },
                margin: { top: convertMillimetersToTwip(25), bottom: convertMillimetersToTwip(25), left: convertMillimetersToTwip(25), right: convertMillimetersToTwip(25) },
            },
        },
        footers: { default: new Footer({ children: [new Paragraph({ alignment: AlignmentType.CENTER, children: [run('RAVHOLD Sp. z o.o. · Proposed stamp designs', { size: 14, color: '5B5A57' })] })] }) },
        children: pages,
    }],
});

writeFileSync(path.join(DIR, 'ravhold-stamps-editable.docx'), await Packer.toBuffer(doc));
console.log('Wrote documents/stamp/ravhold-stamps-editable.docx');
