// One-off / repeatable image optimizer.
// Converts the legacy PNGs in public/assets/images to resized WebP so mobile
// visitors download a fraction of the original bytes.
//
//   npm run optimize:images
//
// Safe to re-run: it always regenerates the .webp next to each source image.
import { readdir, stat } from 'node:fs/promises';
import { join, extname, basename, dirname } from 'node:path';
import { fileURLToPath } from 'node:url';
import sharp from 'sharp';

const root = join(dirname(fileURLToPath(import.meta.url)), '..');
const dir = join(root, 'public', 'assets', 'images');

// Longest-side cap and WebP quality. Heroes/backgrounds get the larger cap;
// everything else is card/product art that renders small, especially on mobile.
const HERO = /kerala-landscape|saffron-threads|growing-chamber|cultivation-process/;
const capFor = (name) => (HERO.test(name) ? 1600 : 1100);
const QUALITY = 78;

const kb = (n) => (n / 1024).toFixed(0) + ' KB';

const files = (await readdir(dir)).filter((f) => extname(f).toLowerCase() === '.png');

let before = 0;
let after = 0;

for (const file of files) {
  const src = join(dir, file);
  const out = join(dir, basename(file, extname(file)) + '.webp');
  const cap = capFor(file);

  const srcSize = (await stat(src)).size;
  await sharp(src)
    .resize(cap, cap, { fit: 'inside', withoutEnlargement: true })
    .webp({ quality: QUALITY })
    .toFile(out);
  const outSize = (await stat(out)).size;

  before += srcSize;
  after += outSize;
  const pct = (100 - (outSize / srcSize) * 100).toFixed(0);
  console.log(`${file.padEnd(32)} ${kb(srcSize).padStart(9)} -> ${kb(outSize).padStart(8)}  (-${pct}%)`);
}

console.log('-'.repeat(64));
console.log(`TOTAL${' '.repeat(27)} ${kb(before).padStart(9)} -> ${kb(after).padStart(8)}  (-${(100 - (after / before) * 100).toFixed(0)}%)`);
