// Builds resources/views/components/greece-map.blade.php from Natural Earth 1:50m countries (public domain).
// Usage: node scripts/source-import/make-greece-map.mjs <ne_50m_admin_0_countries.geojson> <out.blade.php>
import { readFileSync, writeFileSync } from 'node:fs';
const [src, out] = process.argv.slice(2);
const f = JSON.parse(readFileSync(src, 'utf8')).features.find((x) => x.properties.ADMIN === 'Greece');
const k = Math.cos(38 * Math.PI / 180), S = 24; // x scaled by cos(lat), 24 units per degree
const minLon = 19.3, maxLat = 41.8;
const P = ([lon, lat]) => [((lon - minLon) * k * S), ((maxLat - lat) * S)].map((n) => +n.toFixed(1));
const ring = (r) => 'M' + r.map((p) => P(p).join(' ')).join(' L') + ' Z';
const d = f.geometry.coordinates.filter((p) => p[0].length >= 5).map((p) => ring(p[0])).join(' ');
const W = ((29.7 - minLon) * k * S), H = (41.8 - 34.7) * S;
const stops = [['ATHENS', 23.73, 37.98, 'start'], ['DELPHI', 22.5, 38.48, 'end'], ['METEORA', 21.63, 39.72, 'end'], ['NAFPLIO', 22.8, 37.57, 'end'], ['SANTORINI', 25.43, 36.39, 'start'], ['CRETE', 24.9, 35.3, 'start']];
const pts = stops.map(([n, lon, lat, a]) => [n, ...P([lon, lat]), a]);
const route = 'M' + [pts[1], pts[2], pts[0], pts[3], pts[4], pts[5]].map((p) => p[1] + ' ' + p[2]).join(' L');
const g = pts.map(([n, x, y, a], i) => `<g><circle cx="${x}" cy="${y}" r="2.2" class="gm-pulse" style="animation-delay:${(i * 0.6).toFixed(1)}s"/><circle cx="${x}" cy="${y}" r="1.5" fill="#f4ce08"/><text x="${(x + (a === 'start' ? 3.2 : -3.2)).toFixed(1)}" y="${(y + 1.2).toFixed(1)}" text-anchor="${a}" class="gm-label">${n}</text></g>`).join('');
const old = readFileSync(out.replace('greece-map', 'scotland-map'), 'utf8').split('\n');
const style = old[2];
const html = `{{-- Decorative dashed outline map of Greece (Natural Earth 1:50m, public domain) with a sample route and stops. Pass a class for size/position. Regenerate with scripts/source-import/make-greece-map.mjs. --}}
<svg {{ $attributes->merge(['class' => '']) }} viewBox="-4 -4 ${(W + 8).toFixed(1)} ${(H + 8).toFixed(1)}" fill="none" aria-hidden="true" focusable="false">
${style}
<path d="${d}" fill="#FFFFFF" fill-opacity=".045" stroke="#f4ce08" stroke-opacity=".7" stroke-width=".7" stroke-dasharray="2.2 1.8" stroke-linejoin="round" vector-effect="non-scaling-stroke" style="stroke-width:1.4px"/>
<path d="${route}" stroke="#FFFFFF" stroke-opacity=".55" stroke-width=".55" stroke-dasharray="1.2 2" stroke-linecap="round" class="gm-dash"/>
${g}</svg>
`;
writeFileSync(out, html);
console.log(out, html.length, 'viewBox', W.toFixed(1), H.toFixed(1));
