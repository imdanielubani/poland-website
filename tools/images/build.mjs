/**
 * Prepares web images from the licensed source photographs.
 * Source: storage/app/image-sources/<slug>.jpg (not committed; see research/image-sources.json)
 * Output: public/images/<slug>-<width>.jpg
 */
import { readdirSync, mkdirSync, existsSync } from 'node:fs';
import path from 'node:path';
import sharp from 'sharp';
import { ROOT } from '../branding/lib.mjs';

const SRC = path.join(ROOT, 'storage/app/image-sources');
const OUT = path.join(ROOT, 'public/images');
const WIDTHS = [960, 1920];

mkdirSync(OUT, { recursive: true });
for (const file of readdirSync(SRC).filter((f) => f.endsWith('.jpg'))) {
    const slug = file.replace(/\.jpg$/, '');
    for (const width of WIDTHS) {
        const target = path.join(OUT, `${slug}-${width}.jpg`);
        if (existsSync(target)) continue;
        await sharp(path.join(SRC, file)).resize({ width, withoutEnlargement: true }).jpeg({ quality: 78, mozjpeg: true, progressive: true }).toFile(target);
    }
}
console.log('Images ready in public/images');
