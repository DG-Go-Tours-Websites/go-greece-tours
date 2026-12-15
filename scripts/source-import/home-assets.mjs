// Downloads the images of the gogreecetours.com home page into public/images/home/ (owner confirmed rights 2026-12-15).
// Usage: node scripts/source-import/home-assets.mjs   then   php scripts/source-import/home-assets-convert.php
import fs from 'node:fs';
const U = 'https://gogreecetours.com/wp-content/uploads/';
const NZ = 'https://gonewzealandtours.com/wp-content/uploads/'; // sister-site assets the source home page itself uses (icons)
const list = {
  'hero': U + '2026/07/photo-1601581875309-fafbf2d3ed3a.avif',
  'season-spring': U + '2026/08/tulips.png', 'season-summer': U + '2026/08/beach-umbrella.png',
  'season-autumn': U + '2026/08/leaf-fall.png', 'season-winter': U + '2026/08/snow.png',
  'explore': U + '2026/03/Explore-Greece_-A-World-of-Discovery-Awaits-scaled.png',
  'offer': U + '2025/12/Greece-img-2.png', 'offer-badge': NZ + '2025/09/store-new-badges-svgrepo-com-1-1.png',
  'way-self-drive': U + '2026/03/self-drive-2-scaled.webp', 'way-chauffeur': U + '2026/03/chauffeur-driven-2-scaled.webp', 'way-coach': U + '2026/03/coach-tour-2-scaled.webp',
  'icon-self-drive': U + '2026/02/test-drive.png', 'icon-chauffeur': U + '2026/02/chauffeur-2.png', 'icon-coach': U + '2026/02/bus-2.png',
  'stars': NZ + '2025/09/star-icons.webp',
  'why-map': U + '2025/09/Greece-img-14-1.png', 'why-photo': U + '2025/10/hero-image-38-scaled.webp',
  'why-1': U + '2025/09/customer.png', 'why-2': U + '2025/09/suitcase.png', 'why-3': U + '2025/09/bus-stop.png',
  'why-4': U + '2025/09/local-market.png', 'why-5': U + '2025/09/photo-album.png', 'why-6': U + '2025/09/travelling.png',
  'side-self-drive': U + '2026/03/self-drive-scaled.webp', 'side-chauffeur': U + '2026/03/chauffeur-scaled.webp', 'side-coach': U + '2026/03/coach-tour-scaled.webp',
  'side-icon-self-drive': NZ + '2025/09/package-icon.png', 'side-icon-chauffeur': NZ + '2025/09/Layer_1.png', 'side-icon-coach': NZ + '2025/09/Layer_1-5.png',
  'stats-bg': U + '2025/12/Greece-img-9-1.png', 'stats-icon': NZ + '2025/09/Group.png',
  'quote': NZ + '2025/09/icomoon-free_quotes-right.png', 'avatar-sarah': U + '2025/09/Sarah-G.png', 'avatar-james': U + '2025/09/James-P.-.png', 'avatar-susan': U + '2025/09/Susan-L.-.png',
  'google-g': NZ + '2025/09/Google__G__Logo-1-1.png',
  'pay-1': U + '2025/09/Group-130-2.png', 'pay-2': U + '2025/09/Group-133.png', 'pay-3': U + '2025/09/Group-134.png', 'pay-4': U + '2025/09/Group-135.png',
  'partners-icon': NZ + '2025/09/Layer_1-2.png',
  'article-1': U + '2026/03/The-Benefits-of-Group-Travel_-Why-a-Greece-Coach-Tour-is-the-Ultimate-Value-scaled.webp',
  'article-2': U + '2026/03/Self-Drive-vs.-Private-Driver-in-Greece_-Which-is-Right-for-Your-Trip_-scaled.webp',
  'article-3': U + '2026/03/7-Common-Mistakes-Tourists-Make-When-Driving-in-Greece-And-How-to-Avoid-Them-scaled.webp',
  'logo': U + '2025/09/gogreece-logo.png',
};
const thumbs = fs.readFileSync(process.argv[2] || 'thumbs.txt', 'utf8').split('\n').filter(Boolean);
thumbs.forEach((t, i) => (list['gallery-' + (i + 1)] = t));
fs.mkdirSync('storage/app/home-src', { recursive: true });
for (const [name, url] of Object.entries(list)) {
  const ext = url.split('?')[0].split('.').pop();
  const f = `storage/app/home-src/${name}.${ext}`;
  if (fs.existsSync(f)) continue;
  const r = await fetch(url, { headers: { 'user-agent': 'Mozilla/5.0' } });
  if (!r.ok) { console.log('FAIL', r.status, url); continue; }
  fs.writeFileSync(f, Buffer.from(await r.arrayBuffer()));
}
console.log('done', Object.keys(list).length);
