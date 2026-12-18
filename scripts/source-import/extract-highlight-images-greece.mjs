// Builds highlights[] of every package in packages.json from the "Tour Highlights" tab of its source page: an ACF repeater accordion with one
// <li class="dce-acf-repeater-item"> per day (title "DAY 1 | ..." or "DAY 1: ...", lists/paragraphs of checklist items, two acfimage-bg photos).
// Result per day: {title: "Day N: Title", text, bullets: [one per list item / paragraph], images: [up to 2 photo URLs]}.
// Usage: node scripts/source-import/extract-highlight-images-greece.mjs database/seeders/data/source/packages.json
import { readFileSync, writeFileSync } from 'node:fs';
const file = process.argv[2];
const pkgs = JSON.parse(readFileSync(file, 'utf8'));
const decode = (s) => s.replace(/<br\s*\/?>/gi, ' ').replace(/<[^>]+>/g, '').replace(/&nbsp;/g, ' ').replace(/&amp;/g, '&').replace(/&quot;/g, '"')
  .replace(/&#0?39;|&#8217;/g, '\u2019').replace(/&#8211;/g, '\u2013').replace(/&#8212;/g, '\u2014').replace(/&#(\d+);/g, (_, n) => String.fromCharCode(+n)).replace(/\s+/g, ' ').trim();
const full = (u) => u.replace(/-\d+x\d+(\.(jpe?g|png|webp))$/i, '$1');
for (const p of pkgs) {
  const html = await (await fetch(p.url, { headers: { 'User-Agent': 'Mozilla/5.0' } })).text();
  const at = [...html.matchAll(/Tour Highlights/gi)].map((m) => m.index).pop() ?? 0;
  const items = html.slice(at).split('<li class="dce-acf-repeater-item').slice(1);
  const out = [];
  for (const it of items) {
    const noStyle = it.replace(/<style[\s\S]*?<\/style>/g, '').split('<div id="e-n-tab-content-')[0]; // the last day ends where the next tab panel starts
    const endFig = noStyle.lastIndexOf('</figure>'); // the last item otherwise runs on into the rest of the page
    const clean = endFig > 0 ? noStyle.slice(0, endFig + 9) : noStyle;
    const raw = decode((clean.match(/accordion-title">\s*([\s\S]*?)\s*<\/span>/) || [, ''])[1]);
    if (!raw) continue;
    const m = raw.match(/^day\s*(\d+)\s*(?:[:|.\-\u2013\u2014]|I(?=\s))\s*(.*)$/i);
    const title = m ? `Day ${m[1]}: ${m[2]}` : raw;
    const body = clean.slice(clean.indexOf('acc_content')).replace(/<figure[\s\S]*?<\/figure>/g, '');
    const lastUl = body.lastIndexOf('</ul>'); // a paragraph after the last list (e.g. driving times) is not part of the checklist
    const bullets = [...body.matchAll(/<li[^>]*>([\s\S]*?)<\/li>|<p[^>]*>([\s\S]*?)<\/p>/g)].filter((x) => x[1] !== undefined || lastUl < 0 || x.index < lastUl).map((x) => decode(x[1] ?? x[2] ?? '').replace(/^[\u2013\u2014-]\s+/, '')).filter(Boolean);
    const images = [...new Set([...clean.matchAll(/acfimage-bg"[^>]*background-image:\s*url\(([^)]+)\)/g)].map((x) => full(x[1].replace(/&quot;|["']/g, ''))))].slice(0, 2);
    out.push({ title, text: bullets.join('; '), bullets, images });
  }
  if (out.length) p.highlights = out;
  console.log(p.slug.padEnd(62), out.length, 'highlights,', out.reduce((n, h) => n + h.images.length, 0), 'photos');
}
writeFileSync(file, JSON.stringify(pkgs, null, 1));
