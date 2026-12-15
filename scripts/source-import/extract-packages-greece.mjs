// Extracts the gogreecetours.com packages into database/seeders/data/source/packages.json (format read by `php artisan source:import`).
// The package pages are Elementor templates (the REST API returns an empty body), so the rendered HTML is parsed.
// Usage: node scripts/source-import/extract-packages-greece.mjs <rest-package.json> <folder-with-{slug}.html> <coach-tours.txt> <rest-media.json> <out.json>
// Text is copied as written (only HTML entities and whitespace are normalised). Nothing is invented.
import { readFileSync, writeFileSync } from 'node:fs';

const [pkgFile, htmlDir, coachTxt, mediaFile, out] = process.argv.slice(2);
const ent = (s) => s.replace(/&#8217;|&#039;|&#39;|&rsquo;/g, '’').replace(/&#8216;/g, '‘').replace(/&#8220;|&#8221;|&quot;/g, '"').replace(/&#8211;/g, '–').replace(/&#038;|&amp;/g, '&')
  .replace(/&#8212;/g, '—').replace(/&#8230;/g, '…').replace(/&nbsp;|&#160;/g, ' ');
const toText = (h) => ent(h.replace(/<(script|style|noscript|svg|template)[\s\S]*?<\/\1>/g, '').replace(/<(h[1-6])[^>]*>/g, '\n## ').replace(/<li[^>]*>/g, '\n- ')
  .replace(/<(p|div|br|section|a|span|img)[^>]*>/g, '\n').replace(/<[^>]+>/g, '')).replace(/[ \t]+/g, ' ').replace(/ *\n */g, '\n').replace(/\n{2,}/g, '\n').trim();

const typeOf = { 61: 'chauffeur-driven', 62: 'coach-tours', 65: 'self-drive' };
const media = Object.fromEntries(JSON.parse(readFileSync(mediaFile, 'utf8')).map((m) => [m.id, m.source_url]));
const full = (u) => u && u.replace(/-\d+x\d+(\.[a-z]+)$/i, '$1');

// coach prices from the Coach Tours listing: "<title> / ## From $5,300 / ## $4,782"
const coach = {};
const ct = readFileSync(coachTxt, 'utf8').split('\n').map((l) => l.trim());
ct.forEach((l, i) => { const m = l.match(/^## From \$([\d,]+)$/); const n = ct[i + 1]?.match(/^## \$([\d,]+)$/); if (m && n) coach[ct[i - 1].replace(/^##\s*/, '')] = { was: +m[1].replace(/,/g, ''), now: +n[1].replace(/,/g, '') }; });

const section = (t, from, to) => { const a = t.indexOf(from); if (a < 0) return ''; const b = to ? t.indexOf(to, a + from.length) : -1; return t.slice(a + from.length, b < 0 ? undefined : b); };
const pkgs = JSON.parse(readFileSync(pkgFile, 'utf8')).filter((p) => !/north-island|south-island/.test(p.slug)); // New Zealand leftovers on the source
const result = [];
for (const p of pkgs) {
  const t = toText(readFileSync(`${htmlDir}/${p.slug}.html`, 'utf8'));
  const title = ent(p.title.rendered).trim();
  const type = typeOf[(p['tour-type'] || [])[0]];

  // header: first "X" line (closes the menu), then "## Title" and the intro paragraph
  const head = t.slice(t.indexOf('\nX\n') + 3);
  const hl = head.split('\n');
  const description = (hl[1] || '').trim();
  const dur = head.match(/Duration\s*\n\s*(\d+)\s*Days?\s*\/\s*(\d+)\s*Nights?/i);

  // itinerary: "Day N" / title / body lines
  const it = section(t, '## Itinerary Details', '## Tour Highlights').split('\n').map((l) => l.trim()).filter((l) => l && l !== '-');
  const itinerary = [];
  for (let i = 0; i < it.length; i++) {
    const d = it[i].match(/^Day (\d+)$/i);
    if (!d) continue;
    const body = [];
    let j = i + 2;
    while (j < it.length && !/^Day \d+$/i.test(it[j])) body.push(it[j++]);
    itinerary.push({ n: +d[1], title: it[i + 1], body: body.join('\n'), images: [] });
  }

  // highlights per day: "DAY n | title" then one line per activity (bulleted or plain, depending on the page template)
  const bare = (l) => l.replace(/^- /, '').trim();
  const hs = section(t, '## Tour Highlights', '## Accommodations').split('\n').map((l) => l.trim()).filter((l) => l && l !== '-' && l !== '##');
  const highlights = [];
  for (const l of hs) {
    const m = l.match(/^(?:## )?DAY\s+(\d+)\s*\|\s*(.+)$/i);
    if (m) highlights.push({ title: `Day ${m[1]}: ${m[2].trim()}`, items: [] });
    else if (highlights.length) highlights.at(-1).items.push(bare(l));
  }
  const hlOut = highlights.map((h) => ({ title: h.title, text: h.items.join('; ') + (h.items.length ? '.' : '') }));

  const overnights = section(t, '## Accommodations', '## Package Includes').split('\n').map((l) => bare(l).match(/^(\d+) nights? hotel accommodation in (.+?)(?:\s+with\s+\w+)?$/i)).filter(Boolean).map((m) => ({ place: m[2].replace(/\s*\(.*\)$/, '').trim(), nights: +m[1] }));

  // package includes: "Category:" lines + the lines under them => "Category: line"
  const includes = [];
  let cat = '';
  for (const l0 of section(t, '## Package Includes', '## Enquire Now').split('\n').map((x) => x.trim()).filter(Boolean)) {
    const l = bare(l0);
    if (/^–\s/.test(l) || l === '-') continue;
    if (l.endsWith(':') && !l0.startsWith('- ')) cat = l.slice(0, -1);
    else includes.push(cat ? `${cat}: ${l}` : l);
  }

  const c = coach[title] || coach[title.replace('JourneyAncient', 'JourneyAncient')];
  const days = dur ? +dur[1] : itinerary.length;
  result.push({
    source_id: p.id, slug: p.slug, url: p.link, title, days_in_title: days, tour_type: [type], description, itinerary, highlights: hlOut, overnights, includes,
    price_from: c ? c.now : null, price_was: c ? c.was : null, cover: full(media[p.featured_media] || null), modified: p.modified,
  });
}
writeFileSync(out, JSON.stringify(result, null, 1));
for (const r of result) console.log([r.slug.slice(0, 50).padEnd(50), r.tour_type[0].padEnd(16), 'd' + r.days_in_title, 'it' + r.itinerary.length, 'hl' + r.highlights.length, 'on' + r.overnights.length, 'inc' + r.includes.length, 'desc' + r.description.length, r.price_from ? '$' + r.price_was + '/' + r.price_from : '', r.cover ? 'cover' : 'NOCOVER'].join(' '));
