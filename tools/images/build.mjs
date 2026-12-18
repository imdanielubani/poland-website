/**
 * Responsive image pipeline for licensed photographs.
 *
 * Source:  storage/app/image-sources/<slug>.jpg  (not committed; see research/image-sources.json)
 * Output:  public/images/<slug>-<w>.avif|webp     (640, 1280, 1920)
 *          public/images/<slug>-<w>.jpg            (1280, 1920 — fallback and social sharing)
 *          public/images/manifest.json             (dimensions, aspect ratio, blur placeholder)
 *          docs/IMAGE_REGISTER.md                  (licence and attribution register)
 *
 * Usage: npm run images  (add --force to rebuild existing files)
 */
import { readdirSync, mkdirSync, existsSync, readFileSync, writeFileSync } from 'node:fs';
import path from 'node:path';
import sharp from 'sharp';
import { ROOT } from '../branding/lib.mjs';

const SRC = path.join(ROOT, 'storage/app/image-sources');
const OUT = path.join(ROOT, 'public/images');
const FORCE = process.argv.includes('--force');
const MODERN = [640, 1280, 1920];
const FALLBACK = [1280, 1920];

const register = JSON.parse(readFileSync(path.join(ROOT, 'research/image-sources.json'), 'utf8'));
const manifest = {};
mkdirSync(OUT, { recursive: true });

async function variant(input, target, width, format) {
    if (!FORCE && existsSync(target)) return;
    const img = sharp(input).resize({ width, withoutEnlargement: true });
    if (format === 'avif') await img.avif({ quality: 52, effort: 6 }).toFile(target);
    else if (format === 'webp') await img.webp({ quality: 74, effort: 5 }).toFile(target);
    else await img.jpeg({ quality: 78, mozjpeg: true, progressive: true }).toFile(target);
}

for (const file of readdirSync(SRC).filter((f) => f.endsWith('.jpg')).sort()) {
    const slug = file.replace(/\.jpg$/, '');
    const input = path.join(SRC, file);
    const meta = await sharp(input).metadata();
    for (const w of MODERN) {
        await variant(input, path.join(OUT, `${slug}-${w}.avif`), w, 'avif');
        await variant(input, path.join(OUT, `${slug}-${w}.webp`), w, 'webp');
    }
    for (const w of FALLBACK) await variant(input, path.join(OUT, `${slug}-${w}.jpg`), w, 'jpg');

    // 24px blurred placeholder, inlined as a data URI behind the real image.
    const lqip = await sharp(input).resize(24).blur(1.2).webp({ quality: 40 }).toBuffer();
    manifest[slug] = {
        width: meta.width,
        height: meta.height,
        ratio: +(meta.width / meta.height).toFixed(4),
        lqip: `data:image/webp;base64,${lqip.toString('base64')}`,
        modern: MODERN,
        fallback: FALLBACK,
    };
}

writeFileSync(path.join(OUT, 'manifest.json'), JSON.stringify(manifest, null, 2) + '\n');

const rows = register
    .sort((a, b) => a.slug.localeCompare(b.slug))
    .map((r) => `| \`${r.slug}\` | ${r.section} | ${r.photographer} | [${r.provider}](${r.source_page_url}) | [${r.license}](${r.license_url}) | ${r.downloaded} |`);
writeFileSync(
    path.join(ROOT, 'docs/IMAGE_REGISTER.md'),
    `# Image source and licence register

All photographs are stock images used under their provider's licence. They are **illustrative** and are not
presented as RAVHOLD facilities, projects or staff. Captions on activity pages say "Illustrative".

- Source files: \`storage/app/image-sources/\` (local only, not committed)
- Web variants: \`public/images/<slug>-<width>.{avif,webp,jpg}\` built by \`npm run images\`
- Machine-readable register with alt text: \`research/image-sources.json\`

| Image | Used in | Photographer | Source | Licence | Downloaded |
|---|---|---|---|---|---|
${rows.join('\n')}

Formats: AVIF and WebP at ${MODERN.join(' / ')} px, JPEG fallback at ${FALLBACK.join(' / ')} px. Each image has a
24 px blurred placeholder in \`public/images/manifest.json\` to avoid layout shift and blank frames.

Notes from review: \`investments\` contains a very small illuminated hotel sign on one tower and
\`consulting-meeting\` a tiny manufacturer mark on an air-conditioning unit; neither is legible at display sizes.
Replace these files if the client requires images to be entirely free of third-party marks.
`,
);
console.log(`Built ${Object.keys(manifest).length} images → public/images, manifest and docs/IMAGE_REGISTER.md`);
