// Fills the Overnights, Package Includes and Map tabs of packages.json from each source package page (Elementor tabs widget, tab 3 = Overnights,
// tab 4 = Package Includes, tab 5 = Map). overnights -> [{place, nights, label}] (label = the source line), includes -> ["Heading: item", ...],
// map -> image URL. Usage: node scripts/source-import/extract-tabs-greece.mjs database/seeders/data/source/packages.json
import { readFileSync, writeFileSync } from 'node:fs';
const file = process.argv[2];
const pkgs = JSON.parse(readFileSync(file, 'utf8'));
const txt = (s) => s.replace(/<br\s*\/?>/gi, ' ').replace(/<[^>]+>/g, '').replace(/&nbsp;/g, ' ').replace(/&amp;/g, '&').replace(/&quot;/g, '"')
  .replace(/&#0?39;|&#8217;/g, '\u2019').replace(/&#8211;/g, '\u2013').replace(/&#8212;/g, '\u2014').replace(/&#(\d+);/g, (_, n) => String.fromCharCode(+n)).replace(/\s+/g, ' ').trim();
const panel = (html, n) => {
  const a = html.search(new RegExp(`<div id="e-n-tab-content-\\d+" role="tabpanel"[^>]*data-tab-index="${n}"`));
  if (a < 0) return '';
  const b = html.slice(a + 10).search(/<div id="e-n-tab-content-\d+" role="tabpanel"/);
  return html.slice(a, b < 0 ? a + 40000 : a + 10 + b).replace(/<style[\s\S]*?<\/style>/g, '');
};
const fix = (s) => s.replace(/brealfast/gi, 'breakfast').replace(/acommodation/gi, 'accommodation');
for (const p of pkgs) {
  const html = await (await fetch(p.url, { headers: { 'User-Agent': 'Mozilla/5.0' } })).text();
  // Overnights
  const ov = panel(html, 3);
  const lines = [...ov.matchAll(/<li[^>]*>([\s\S]*?)<\/li>/g)].map((m) => fix(txt(m[1]))).filter(Boolean);
  const overnights = lines.map((l) => {
    const m = l.match(/^(\d+)\s+nights?\s+(?:hotel\s+)?(?:accommodation\s+)?(?:in|at)\s+(.+?)(?:\s+with\b.*)?$/i);
    return { place: m ? m[2].trim() : l, nights: m ? +m[1] : 0, label: l };
  });
  // Package Includes: groups of heading + list / paragraph
  const inc = panel(html, 4);
  const items = [];
  let head = '';
  for (const m of inc.matchAll(/<h5[\s\S]*?<\/h5>|<p[^>]*>([\s\S]*?)<\/p>|<ul[^>]*>([\s\S]*?)<\/ul>/g)) {
    if (m[0].startsWith('<h5')) continue;
    if (m[1] !== undefined) {
      // a paragraph: segments separated by <br>; a bold segment ending in ":" is a heading, other segments are items (leading dash removed).
      // A single long segment with 3+ inner " - " separators is a run of items.
      for (const seg of m[1].split(/<br\s*\/?>/i)) {
        const t = fix(txt(seg));
        if (!t) continue;
        if (/<strong/.test(seg) && /:\s*$/.test(t) && t.length < 60) { head = t.replace(/:$/, ''); continue; }
        const body = t.replace(/^[\u2013\u2014-]\s*/, '');
        const parts = (body.match(/\s[\u2013\u2014-]\s/g) || []).length >= 3 ? body.split(/\s[\u2013\u2014-]\s/).map((x) => x.trim()).filter(Boolean) : [body];
        for (const part of parts) items.push(head ? `${head}: ${part}` : part);
      }
    } else {
      for (const li of m[2].matchAll(/<li[^>]*>([\s\S]*?)<\/li>/g)) { const t = fix(txt(li[1])); if (!t) continue; if (/<strong/.test(li[1]) && /:\s*$/.test(t) && t.length < 60) { head = t.replace(/:$/, ''); continue; } items.push(head ? `${head}: ${t}` : t); }
    }
  }
  const map = (panel(html, 5).match(/<img[^>]+src="([^"]+wp-content\/uploads[^"]+)"/) || [])[1] ?? null;
  if (overnights.length) p.overnights = overnights;
  if (items.length) p.includes = items;
  p.map = map ? map.replace(/-\d+x\d+(\.(jpe?g|png|webp))$/i, '$1') : null;
  console.log(p.slug.padEnd(62), 'ov', overnights.length, 'inc', items.length, 'map', p.map ? p.map.split('/').pop().slice(0, 30) : '-');
}
writeFileSync(file, JSON.stringify(pkgs, null, 1));
