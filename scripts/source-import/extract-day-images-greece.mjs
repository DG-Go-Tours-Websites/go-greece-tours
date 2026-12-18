// Adds the per-day photos to packages.json for the Greece source. On gogreecetours.com each itinerary day is an Elementor
// ACF block: a "Day N" text widget followed by <figure class="...acfimage-bg" style="background-image: url(...)">.
// The first itinerary block on the page wins. Usage: node scripts/source-import/extract-day-images-greece.mjs database/seeders/data/source/packages.json
import { readFileSync, writeFileSync } from 'node:fs';
const file = process.argv[2];
const pkgs = JSON.parse(readFileSync(file, 'utf8'));
const full = (u) => u.replace(/-\d+x\d+(\.(jpe?g|png|webp))$/i, '$1');
for (const p of pkgs) {
  const html = await (await fetch(p.url, { headers: { 'User-Agent': 'Mozilla/5.0' } })).text();
  const marks = [
    ...[...html.matchAll(/dynamic-content-for-elementor-acf ">\s*Day\s+(\d+)\s*</gi)].map((m) => ({ at: m.index, day: +m[1] })),
    ...[...html.matchAll(/acfimage-bg"[^>]*background-image:\s*url\(([^)]+)\)/gi)].map((m) => ({ at: m.index, img: full(m[1].replace(/&quot;|["']/g, '')) })),
  ].sort((a, b) => a.at - b.at);
  const byDay = {};
  let cur = null;
  for (const m of marks) {
    if (m.day) { cur = byDay[m.day] ? null : m.day; if (cur) byDay[cur] = []; } else if (cur && byDay[cur].length === 0) byDay[cur].push(m.img);
  }
  p.itinerary = p.itinerary.map((d) => ({ ...d, images: byDay[d.n] ?? [] }));
  console.log(p.slug.padEnd(62), Object.keys(byDay).length, 'days,', Object.values(byDay).flat().length, 'photos of', p.itinerary.length);
}
writeFileSync(file, JSON.stringify(pkgs, null, 1));
