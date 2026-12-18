/**
 * Exports every SVG logo variant to transparent PNG (several sizes) and PDF,
 * and builds the favicon / browser-icon set.
 * Usage: node tools/branding/logos.mjs && node tools/branding/export.mjs
 */
import { readdirSync, readFileSync, writeFileSync, mkdirSync, createWriteStream, copyFileSync } from 'node:fs';
import path from 'node:path';
import sharp from 'sharp';
import PDFDocument from 'pdfkit';
import SVGtoPDF from 'svg-to-pdfkit';
import { ROOT } from './lib.mjs';

const LOGO = path.join(ROOT, 'public/branding/logo');
const PNG_WIDTHS = [512, 1024, 2048];

function svgSize(svg) {
    const [, , w, h] = svg.match(/viewBox="([^"]+)"/)[1].split(/\s+/).map(Number);
    return { w, h };
}

export function svgToPdf(svgString, file, { margin = 0 } = {}) {
    const { w, h } = svgSize(svgString);
    return new Promise((resolve, reject) => {
        const doc = new PDFDocument({ size: [w + margin * 2, h + margin * 2], margin: 0, info: { Title: 'RAVHOLD', Author: 'RAVHOLD Sp. z o.o.' } });
        const out = createWriteStream(file);
        out.on('finish', resolve).on('error', reject);
        doc.pipe(out);
        SVGtoPDF(doc, svgString, margin, margin, { assumePt: true });
        doc.end();
    });
}

/** Minimal ICO writer embedding PNG images (supported by all current browsers). */
function buildIco(pngs) {
    const header = Buffer.alloc(6);
    header.writeUInt16LE(0, 0);
    header.writeUInt16LE(1, 2);
    header.writeUInt16LE(pngs.length, 4);
    let offset = 6 + 16 * pngs.length;
    const entries = pngs.map(({ size, buf }) => {
        const e = Buffer.alloc(16);
        e.writeUInt8(size >= 256 ? 0 : size, 0);
        e.writeUInt8(size >= 256 ? 0 : size, 1);
        e.writeUInt16LE(1, 4);
        e.writeUInt16LE(32, 6);
        e.writeUInt32LE(buf.length, 8);
        e.writeUInt32LE(offset, 12);
        offset += buf.length;
        return e;
    });
    return Buffer.concat([header, ...entries, ...pngs.map((p) => p.buf)]);
}

async function exportLogos() {
    mkdirSync(path.join(LOGO, 'png'), { recursive: true });
    mkdirSync(path.join(LOGO, 'pdf'), { recursive: true });
    const files = readdirSync(path.join(LOGO, 'svg')).filter((f) => f.endsWith('.svg'));
    for (const f of files) {
        const name = f.replace(/\.svg$/, '');
        const svg = readFileSync(path.join(LOGO, 'svg', f), 'utf8');
        const { w } = svgSize(svg);
        for (const width of PNG_WIDTHS) {
            await sharp(Buffer.from(svg), { density: Math.ceil((72 * width) / w) + 1 })
                .resize({ width })
                .png({ compressionLevel: 9 })
                .toFile(path.join(LOGO, 'png', `${name}-${width}w.png`));
        }
        await svgToPdf(svg, path.join(LOGO, 'pdf', `${name}.pdf`));
    }
    console.log(`Exported ${files.length} variants → PNG (${PNG_WIDTHS.join('/')}px) and PDF`);
}

async function exportIcons() {
    const favSvg = readFileSync(path.join(LOGO, 'svg', 'ravhold-favicon.svg'));
    const avatarSvg = readFileSync(path.join(LOGO, 'svg', 'ravhold-social-avatar.svg'));
    const dir = path.join(LOGO, 'favicon');
    mkdirSync(dir, { recursive: true });
    const render = (src, size) => sharp(src, { density: 600 }).resize(size, size).png().toBuffer();

    const icoPngs = [];
    for (const size of [16, 32, 48]) icoPngs.push({ size, buf: await render(favSvg, size) });
    writeFileSync(path.join(dir, 'favicon.ico'), buildIco(icoPngs));
    copyFileSync(path.join(LOGO, 'svg', 'ravhold-favicon.svg'), path.join(dir, 'favicon.svg'));
    writeFileSync(path.join(dir, 'favicon-32.png'), icoPngs[1].buf);
    // Apple touch icon and PWA icons use the full-bleed tile (platforms round the corners).
    writeFileSync(path.join(dir, 'apple-touch-icon.png'), await render(avatarSvg, 180));
    writeFileSync(path.join(dir, 'icon-192.png'), await render(avatarSvg, 192));
    writeFileSync(path.join(dir, 'icon-512.png'), await render(avatarSvg, 512));
    writeFileSync(path.join(LOGO, 'png', 'ravhold-social-avatar-1080.png'), await render(avatarSvg, 1080));

    // Root-level copies expected by browsers.
    copyFileSync(path.join(dir, 'favicon.ico'), path.join(ROOT, 'public/favicon.ico'));
    copyFileSync(path.join(dir, 'favicon.svg'), path.join(ROOT, 'public/favicon.svg'));
    copyFileSync(path.join(dir, 'apple-touch-icon.png'), path.join(ROOT, 'public/apple-touch-icon.png'));
    writeFileSync(
        path.join(ROOT, 'public/site.webmanifest'),
        JSON.stringify(
            {
                name: 'RAVHOLD',
                short_name: 'RAVHOLD',
                icons: [
                    { src: '/branding/logo/favicon/icon-192.png', sizes: '192x192', type: 'image/png' },
                    { src: '/branding/logo/favicon/icon-512.png', sizes: '512x512', type: 'image/png' },
                ],
                theme_color: '#131313',
                background_color: '#e6e4e0',
                display: 'browser',
            },
            null,
            2,
        ) + '\n',
    );
    console.log('Exported favicon.ico, favicon.svg, touch and manifest icons');
}

/** Default Open Graph / social sharing image (1200 × 630). */
async function exportSocial() {
    const dir = path.join(ROOT, 'public/branding/social');
    mkdirSync(dir, { recursive: true });
    const logo = await sharp(path.join(LOGO, 'svg', 'ravhold-logo-horizontal-light.svg'), { density: 300 }).resize({ width: 560 }).png().toBuffer();
    await sharp({ create: { width: 1200, height: 630, channels: 3, background: '#131313' } })
        .composite([{ input: logo, gravity: 'center' }])
        .jpeg({ quality: 88, mozjpeg: true })
        .toFile(path.join(dir, 'ravhold-og-default.jpg'));
    console.log('Exported default social sharing image');
}

await exportLogos();
await exportIcons();
await exportSocial();
