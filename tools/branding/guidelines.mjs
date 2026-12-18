/**
 * Builds the RAVHOLD brand guidelines (HTML + PDF).
 * Usage: node tools/branding/guidelines.mjs
 * Output: documents/corporate-identity/ravhold-brand-guidelines.{html,pdf}
 */
import { readFileSync, writeFileSync } from 'node:fs';
import path from 'node:path';
import { ROOT, COLORS } from './lib.mjs';
import { monogram } from './monogram.mjs';
import { htmlToPdf } from './pdf.mjs';

const OUT = path.join(ROOT, 'documents/corporate-identity');
const logo = (name) => readFileSync(path.join(ROOT, 'public/branding/logo/svg', `${name}.svg`), 'utf8').replace(/<title[^>]*>.*?<\/title>/, '');
const fit = (svg, style) => svg.replace('<svg ', `<svg style="${style}" `).replace(/ width="[^"]+" height="[^"]+"/, '');

const palette = [
    ['Ink', COLORS.ink, 'Primary. Text, dark panels, logo.', '19 19 19', 'C0 M0 Y0 K93', '#fff'],
    ['Stone', COLORS.stone, 'Main background.', '230 228 224', 'C0 M1 Y3 K10', COLORS.ink],
    ['Lime', COLORS.lime, 'Accent. Highlights and key actions.', '214 253 112', 'C15 M0 Y56 K1', COLORS.ink],
    ['Moss', COLORS.moss, 'Accent deep. Text on lime, focus.', '39 71 10', 'C45 M0 Y86 K72', '#fff'],
    ['Sand', COLORS.sand, 'Secondary. Call-to-action panels.', '233 220 198', 'C0 M6 Y15 K9', COLORS.ink],
    ['Stone Light', COLORS.stoneLight, 'Secondary background.', '247 245 241', 'C0 M1 Y2 K3', COLORS.ink],
    ['Stone Mid', COLORS.stoneMid, 'Borders and rules.', '203 201 198', 'C0 M1 Y2 K20', COLORS.ink],
    ['Muted', COLORS.muted, 'Secondary text.', '91 90 87', 'C0 M1 Y4 K64', '#fff'],
];

const page = (n, label, body, dark = false) => `
<section class="page" style="${dark ? `background:${COLORS.ink};color:${COLORS.stoneLight}` : ''}">
  <div class="label" style="${dark ? `color:${COLORS.stoneMid}` : ''}">${label}</div>
  ${body}
  <div class="folio label" style="${dark ? `color:${COLORS.stoneMid}` : ''}"><span>RAVHOLD — Brand guidelines</span><span>${String(n).padStart(2, '0')}</span></div>
</section>`;

const misuse = [
    ['Do not stretch or compress', 'transform:scale(1.5,0.7)'],
    ['Do not rotate', 'transform:rotate(-12deg)'],
    ['Do not recolour outside the palette', 'filter:hue-rotate(160deg) saturate(3)'],
    ['Do not add shadows or effects', 'filter:drop-shadow(3px 4px 2px rgba(0,0,0,.6))'],
    ['Do not outline the mark', 'stroke'],
    ['Do not place on busy imagery', 'busy'],
];

const misuseTile = ([caption, style]) => {
    let mark = fit(logo('ravhold-monogram'), 'width:22mm;height:22mm');
    let bg = COLORS.stoneLight;
    if (style === 'stroke') mark = mark.replace(/fill="#131313"/, 'fill="none" stroke="#131313" stroke-width="2"');
    else if (style === 'busy') bg = 'repeating-linear-gradient(45deg,#cbc9c6 0 6px,#e9dcc6 6px 12px,#d6fd70 12px 18px)';
    else mark = mark.replace('<svg style="', `<svg style="${style};`);
    return `<figure style="margin:0"><div class="tile" style="background:${bg};height:40mm;position:relative">${mark}
      <svg style="position:absolute;inset:0;width:100%;height:100%" viewBox="0 0 100 100" preserveAspectRatio="none"><line x1="8" y1="92" x2="92" y2="8" stroke="#b42318" stroke-width="1.2"/></svg></div>
      <figcaption class="label" style="margin-top:2mm">${caption}</figcaption></figure>`;
};

const html = `<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><title>RAVHOLD — Brand guidelines</title>
<link rel="stylesheet" href="../assets/documents.css"></head><body>

${page(1, 'Corporate identity · Edition 1.0 · December 2026', `
  <div style="position:absolute;left:18mm;top:70mm">${fit(logo('ravhold-monogram-lime'), 'width:44mm;height:44mm')}</div>
  <h1 style="position:absolute;left:18mm;bottom:48mm;font-size:54pt;color:${COLORS.stoneLight}">Brand<br>guidelines</h1>
  <p style="position:absolute;left:18mm;bottom:30mm;color:${COLORS.stoneMid}">RAVHOLD Spółka z ograniczoną odpowiedzialnością<br>KRS 0000327549 · NIP 7010177519 · REGON 141801015</p>`, true)}

${page(2, '01 — The identity', `
  <h2 style="margin-top:14mm">One mark for a diversified company.</h2>
  <p>The RAVHOLD identity is built on a single architectural idea: two pillars joined by a load-bearing beam. The monogram fuses an
  R and an H on a shared stem — the bowl of the R closes into the crossbar of the H, and the leg of the R steps out between the
  pillars. Stability, structure and connection are expressed in one solid form.</p>
  <p>The identity is deliberately restrained: a warm stone canvas, near-black ink and a single lime accent. It must work equally on a
  website, an official letter and a physical stamp, so every element is flat, geometric and reproducible in one colour.</p>
  <div class="grid g2" style="margin-top:12mm">
    <div class="tile" style="background:${COLORS.stone};height:80mm">${fit(logo('ravhold-monogram'), 'width:50mm;height:50mm')}</div>
    <div class="tile" style="background:${COLORS.stoneLight};height:80mm;align-items:stretch;justify-content:stretch;padding:0">
      <svg viewBox="0 0 100 100" style="width:100%;height:100%"><g opacity=".18" stroke="${COLORS.ink}" stroke-width=".2" fill="none">
      ${Array.from({ length: 11 }, (_, i) => `<line x1="${i * 10}" y1="0" x2="${i * 10}" y2="100"/><line x1="0" y1="${i * 10}" x2="100" y2="${i * 10}"/>`).join('')}</g>
      ${monogram(15, 15, 70, COLORS.ink)}
      <g fill="none" stroke="${COLORS.moss}" stroke-width=".35"><line x1="15" y1="24.8" x2="85" y2="24.8"/><line x1="15" y1="75.2" x2="85" y2="75.2"/></g>
      </svg></div>
  </div>
  <p class="muted" style="margin-top:4mm">Construction: 100-unit grid, uniform 14-unit stroke, stems 72 units high. The mark is outlined vector geometry and
  must never be redrawn or retyped.</p>`)}

${page(3, '02 — Logo versions', `
  <h2 style="margin-top:14mm">Logo versions</h2>
  <div class="grid g2">
    <div><div class="tile" style="background:${COLORS.stoneLight};height:48mm">${fit(logo('ravhold-logo-horizontal'), 'width:70mm')}</div><p class="label" style="margin-top:2mm">Primary horizontal — default</p></div>
    <div><div class="tile" style="background:${COLORS.ink};height:48mm">${fit(logo('ravhold-logo-horizontal-light'), 'width:70mm')}</div><p class="label" style="margin-top:2mm">Light — on ink or photography</p></div>
    <div><div class="tile" style="background:${COLORS.stoneLight};height:62mm">${fit(logo('ravhold-logo-stacked'), 'height:44mm')}</div><p class="label" style="margin-top:2mm">Stacked — square formats</p></div>
    <div><div class="tile" style="background:${COLORS.ink};height:62mm">${fit(logo('ravhold-logo-stacked-light'), 'height:44mm')}</div><p class="label" style="margin-top:2mm">Stacked light</p></div>
    <div class="grid g3" style="gap:3mm">
      <div class="tile" style="background:${COLORS.stoneLight};height:30mm">${fit(logo('ravhold-monogram'), 'height:16mm')}</div>
      <div class="tile" style="background:${COLORS.ink};height:30mm">${fit(logo('ravhold-monogram-lime'), 'height:16mm')}</div>
      <div class="tile" style="background:${COLORS.lime};height:30mm">${fit(logo('ravhold-monogram'), 'height:16mm')}</div>
    </div>
    <div class="grid g2" style="gap:3mm">
      <div class="tile" style="background:#fff;border:1px solid ${COLORS.stoneMid};height:30mm">${fit(logo('ravhold-logo-horizontal-black'), 'width:32mm')}</div>
      <div class="tile" style="background:#000;height:30mm">${fit(logo('ravhold-logo-horizontal-white'), 'width:32mm')}</div>
    </div>
  </div>
  <p class="muted" style="margin-top:4mm">Monogram (favicons, social avatars, seals, embossing) · Black and white versions for single-colour print, fax and stamping.
  All versions are supplied as SVG, PDF and transparent PNG in <span class="label">public/branding/logo/</span>.</p>`)}

${page(4, '03 — Clear space and minimum size', `
  <h2 style="margin-top:14mm">Clear space and minimum size</h2>
  <p>Clear space is defined by <b>x</b>, the width of one stem of the monogram (14 % of the mark's height). Keep at least <b>2x</b>
  free of text, edges and other graphics on every side of the logo.</p>
  <div class="tile" style="background:${COLORS.stoneLight};height:80mm;margin:8mm 0">
    <div style="position:relative;padding:9mm;outline:1px dashed ${COLORS.moss}">
      ${fit(logo('ravhold-logo-horizontal'), 'width:90mm;display:block;outline:1px solid rgba(19,19,19,.25)')}
      <span class="label" style="position:absolute;left:2mm;top:1mm;color:${COLORS.moss}">2x</span>
    </div>
  </div>
  <div class="grid g3">
    <div><h3>Horizontal</h3><p class="muted">Digital: 96 px wide minimum<br>Print: 25 mm wide minimum</p></div>
    <div><h3>Stacked</h3><p class="muted">Digital: 72 px high minimum<br>Print: 18 mm high minimum</p></div>
    <div><h3>Monogram</h3><p class="muted">Digital: 16 px minimum<br>Print: 5 mm minimum</p></div>
  </div>`)}

${page(5, '04 — Incorrect use', `
  <h2 style="margin-top:14mm">Incorrect use</h2>
  <p>The logo is a fixed piece of artwork. Use only the supplied files.</p>
  <div class="grid g3" style="margin-top:8mm">${misuse.map(misuseTile).join('')}</div>
  <p class="muted" style="margin-top:8mm">Also avoid: retyping the wordmark in another font, changing the proportion between monogram and wordmark,
  placing the dark logo on dark backgrounds, using the logo inside running text, and animating the mark in three dimensions.</p>`)}

${page(6, '05 — Colour', `
  <h2 style="margin-top:14mm">Colour palette</h2>
  <p>Stone and ink carry the identity; lime is used sparingly as a signal. Sand is reserved for calls to action and highlights in documents.
  Approximate ratio: 60 % stone / white, 30 % ink, 7 % sand, 3 % lime.</p>
  <div class="grid g4" style="margin-top:6mm;gap:4mm">
    ${palette.map(([n, hex, use, rgb, cmyk, fg]) => `<div><div style="background:${hex};color:${fg};height:34mm;border-radius:3mm;padding:3mm;border:1px solid ${COLORS.stoneMid}" class="label"><span style="color:${fg}">${n}</span></div>
      <p style="margin:2mm 0 0;font-size:8.5pt"><b>${hex.toUpperCase()}</b><br><span class="muted">RGB ${rgb}<br>${cmyk}<br>${use}</span></p></div>`).join('')}
  </div>
  <p class="muted" style="margin-top:6mm">CMYK values are conversion guides; request a printed proof before any production run.
  Text colour pairs must meet WCAG 2.2 AA contrast (ink on stone 14.6:1, muted on stone 5.4:1, ink on lime 16.1:1, moss on lime 9.1:1).</p>`)}

${page(7, '06 — Typography', `
  <h2 style="margin-top:14mm">Typography</h2>
  <div style="margin-top:8mm">
    <p class="label">Plus Jakarta Sans — display, headings and body</p>
    <p style="font-size:44pt;letter-spacing:-0.05em;line-height:1;margin:2mm 0 6mm;font-weight:500">Structure creates<br>long-term value.</p>
    <p style="font-size:11pt;max-width:140mm">Body copy is set at 10–11 pt in print and 16–18 px on screen with generous leading (1.5). Headings use weight 500 with tight
    tracking (−0.04 em) for a confident, editorial tone.</p>
  </div>
  <div class="rule"></div>
  <div class="grid g2">
    <div><p class="label">Host Grotesk — wordmark, buttons</p><p style="font-family:Grotesk;font-size:26pt;font-weight:600;letter-spacing:.04em;margin:2mm 0">RAVHOLD</p></div>
    <div><p class="label">Geist Mono — labels, references, data</p><p style="font-family:Mono;font-size:12pt;text-transform:uppercase;letter-spacing:.12em;margin:3mm 0">KRS 0000327549</p></div>
  </div>
  <div class="rule"></div>
  <p class="muted">All three families are released under the SIL Open Font License and may be embedded in documents and websites. When
  unavailable (for example in third-party office software), substitute Arial for text and Consolas for labels.</p>`)}

${page(8, '07 — Visual style', `
  <h2 style="margin-top:14mm">Visual style</h2>
  <div class="grid g2">
    <div><h3>Photography</h3><p class="muted">Architectural, calm and natural in tone: structures, infrastructure, materials and workplaces seen with restraint.
    Prefer daylight, muted colour and strong geometry. Avoid staged handshakes, people posing for the camera, visible third-party brands and any
    image that could be mistaken for a RAVHOLD facility or project when it is not.</p></div>
    <div><h3>Layout</h3><p class="muted">Editorial composition on a 12-column grid with generous margins. Content is organised in large rounded panels on the stone
    canvas. Labels in Geist Mono introduce each section; one dominant headline per view.</p></div>
    <div><h3>Motion</h3><p class="muted">Two-dimensional only: fades, masked reveals and short upward movement with the house easing curve
    cubic-bezier(.165,.84,.44,1). Motion is never decorative for its own sake and is switched off for users who prefer reduced motion.</p></div>
    <div><h3>Tone of voice</h3><p class="muted">Measured, factual and confident. State what is verifiable; describe registered activities as areas of activity,
    never as guaranteed services. No superlatives, no invented figures.</p></div>
  </div>
  <div class="tile" style="background:${COLORS.sand};height:40mm;margin-top:10mm;justify-content:space-between;padding:0 10mm">
    <span style="font-size:20pt;letter-spacing:-.04em">Questions about the identity?</span>
    <span class="label" style="color:${COLORS.ink}">Contact the RAVHOLD management office via the website enquiry form</span>
  </div>`)}

</body></html>`;

const htmlFile = path.join(OUT, 'ravhold-brand-guidelines.html');
writeFileSync(htmlFile, html);
await htmlToPdf(htmlFile, path.join(OUT, 'ravhold-brand-guidelines.pdf'));
console.log('Wrote brand guidelines HTML + PDF');
