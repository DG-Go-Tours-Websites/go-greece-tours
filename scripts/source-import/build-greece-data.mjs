// Builds the gogreecetours.com content files read by `php artisan source:import` (all except packages.json, which
// extract-packages-greece.mjs writes): page-content.json, posts.json and landings/*.php.
// Usage: node scripts/source-import/build-greece-data.mjs <folder with the fetched source: full-*.json, pg/*.txt>
// Text is copied as written (entities and whitespace normalised). Nothing is invented.
import { readFileSync, writeFileSync, mkdirSync } from 'node:fs';
const src = process.argv[2];
const J = (f) => JSON.parse(readFileSync(`${src}/${f}`, 'utf8'));
const T = (f) => readFileSync(`${src}/pg/${f}`, 'utf8').split('\n').map((l) => l.trim());
const D = 'database/seeders/data/source';
const ent = (s) => s.replace(/&#8217;|&#039;|&#39;|&rsquo;/g, '’').replace(/&#8216;/g, '‘').replace(/&#8220;|&#8221;|&quot;/g, '"').replace(/&#8211;/g, '–').replace(/&#038;|&amp;/g, '&')
  .replace(/&#8212;/g, '—').replace(/&#8230;/g, '…').replace(/&nbsp;|&#160;/g, ' ');
const esc = (s) => s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
const media = Object.fromEntries(J('full-media-all.json').map((m) => [m.id, m.source_url]));
const upl = (u) => (u || '').replace(/^.*wp-content\/uploads\//, 'src:').replace(/-\d+x\d+(\.[a-z]+)$/i, '$1');

// Elementor body -> plain h2/h3/p/ul/li/strong/em/a
function simple(html) {
  html = html.replace(/<(script|style|noscript|svg|template)[\s\S]*?<\/\1>/g, '');
  const out = [];
  html = html.replace(/<!--[\s\S]*?-->/g, '');
  const re = /<\/?(h[1-6]|p|ul|ol|li|strong|b|em|i|a|br)\b([^>]*)>|<\/?[a-z][^>]*>|([^<]+)/gi;
  let m;
  while ((m = re.exec(html))) {
    if (m[3] !== undefined) { out.push(esc(ent(m[3]).replace(/\s+/g, ' '))); continue; }
    if (!m[1]) continue; // any other tag (div, span, img ...) is dropped
    const closing = m[0].startsWith('</');
    let tag = m[1].toLowerCase();
    if (tag === 'b') tag = 'strong'; if (tag === 'i') tag = 'em';
    if (/^h[1-6]$/.test(tag)) tag = tag === 'h1' || tag === 'h2' ? 'h2' : 'h3';
    if (tag === 'br') { out.push('<br>'); continue; }
    if (tag === 'a') { const h = m[2].match(/href="([^"]+)"/); out.push(closing ? '</a>' : h ? `<a href="${h[1].replace(/^https?:\/\/(www\.)?gogreecetours\.com/, '')}">` : '<a>'); continue; }
    out.push(closing ? `</${tag}>` : `<${tag}>`);
  }
  return out.join('').replace(/<(p|li|h2|h3|strong|em)>\s*<\/\1>/g, '').replace(/<a>\s*<\/a>/g, '').replace(/<(p|li)>\s*(<(strong|em)>\s*<\/\3>)?\s*<\/\1>/g, '')
    .replace(/<\/(p|ul|ol|h2|h3|li)>/g, '</$1>\n').replace(/\n{2,}/g, '\n').trim();
}

const pages = J('full-pages.json');
const rest = (slug) => simple(pages.find((p) => p.slug === slug).content.rendered);
const termsBody = rest('terms-and-conditions').replace(/^<h2>Terms And Conditions<\/h2>\n?/i, '');
const privacyBody = rest('privacy-policy').replace(/^<h2>[^<]*<\/h2>\n?/i, '');

// FAQs: "N. question" + answer line
const fl = T('frequently-asked-questions.txt');
const faq = [];
fl.forEach((l, i) => { const m = l.match(/^(\d+)\. (.+\?)$/); if (m) faq.push(`<h3>${m[1]}. ${esc(m[2])}</h3><p>${esc(fl[i + 1])}</p>`); });

const about = `<h2>Our Story, Your Journey</h2>
<p>At GoGreeceTours, we specialize in creating unforgettable experiences across one of the world’s most stunning destinations. From the ancient wonders of Athens to the sun-drenched islands of the Aegean, we design tours that immerse you in the true essence of Greece.</p>
<p>Whether you’re looking for an independent self-drive exploration, a luxurious chauffeur-driven journey, or a comfortable coach tour, we offer travel experiences that are seamless, flexible, and completely unforgettable. Our mission is simple: to help travelers check off their bucket lists and enjoy a once-in-a-lifetime journey through the heart of the Mediterranean.</p>
<h2>What Sets Us Apart</h2>
<ul><li><strong>Custom-Tailored Adventures</strong> Whether you seek independence, luxury, or group fun, we create personalized tours for you.</li>
<li><strong>Stress-Free Travel</strong> From flights to activities, we handle all the details so you can fully enjoy your journey.</li>
<li><strong>A Personal Touch</strong> Every traveler is unique, and we go the extra mile to make sure your trip is just for you.</li></ul>
<h2>Our Story</h2>
<p>GoGreeceTours was born from a passion for travel and a deep appreciation for Greece’s rich history and Mediterranean beauty. What began as sharing local insights with friends has grown into a trusted travel company serving couples, friends, and culture-seekers from across the US and beyond.</p>
<p>Over the years, we’ve learned that travelers want the freedom to explore without stress—knowing every logistical detail is taken care of. That’s why our tours are built around flexibility, expert planning, and reliable 24/7 support.</p>
<p>Today, we’re proud to be a part of countless memories, helping people experience Greece in authentic and unforgettable ways.</p>`;

const whyUs = (() => {
  const wl = T('why-us.txt');
  const steps = [];
  wl.forEach((l, i) => { const m = l.match(/^## Step (\d)$/); if (m) steps.push(`<h3>Step ${m[1]}: ${esc(wl[i + 1].replace(/^## /, ''))}</h3><p>${esc(wl[i + 2])}</p>`); });
  return `<h2>The Difference Is In The Details</h2>
<p>Planning your trip of a lifetime? Don’t just travel—experience Greece the way it was meant to be. At GoGreeceTours, we go beyond the basics. From start to finish, we craft seamless journeys full of comfort, freedom, and awe-inspiring Mediterranean moments you’ll talk about for years.</p>
<h2>Our Simple Travel Formula</h2>
<p>We make exploring Greece effortless, enriching, and entirely stress-free. Our streamlined process gives you the freedom to enjoy the Mediterranean—while we handle all the planning behind the scenes. From honeymoons to group vacations, every trip is tailored, organized, and expertly managed from start to finish.</p>
<h2>Your Journey, Made Seamless</h2>
${steps.join('\n')}`;
})();

// team: name, intro, photo from the Meet Our Team page
const th = readFileSync(`${src}/pg/meet-our-team.html`, 'utf8');
const team = [];
for (const m of th.matchAll(/data-dce-background-image-url="(https:\/\/gogreecetours\.com\/wp-content\/uploads\/2026\/04\/[^"]+)"/g)) {
  const rest = th.slice(m.index);
  const name = ent((rest.match(/<h3 class="elementor-heading-title[^>]*>([^<]+)<\/h3>/) || [])[1] || '').trim();
  const intro = ent(((rest.match(/<h3[\s\S]*?<p>([\s\S]*?)<\/p>/) || [])[1] || '').replace(/<[^>]+>/g, '')).replace(/\s+/g, ' ').trim();
  if (name && !team.some((t) => t.name === name)) team.push({ name, intro, bio: '', photo: upl(m[1]) });
}
const adam = J('full-team.json').find((a) => a.slug === 'adam-smith');
if (adam) { const b = simple(adam.content.rendered); const t = team.find((x) => x.name === 'Adam Smith'); if (t && b) t.bio = b; }

// testimonials: the three Greek reviews of the source (the New Zealand ones on the same pages are left out)
const testimonials = [
  { name: 'Sarah G.', date: '', text: 'Driving through the Peloponnese was an absolute dream! GoGreeceTours provided the perfect rental car and mapped out an incredibly scenic coastal route. I loved having the independence to stop at quiet fishing villages and ancient ruins at my own pace, knowing my boutique hotels were already secured. Highly recommend their self-drive packages!', photo: 'src:2025/09/Sarah-G.png' },
  { name: 'James P.', date: '', text: 'My chauffeur-driven journey through mainland Greece was nothing short of spectacular! The itinerary was perfectly tailored to my pace, and having a local expert at the wheel took all the stress out of the vacation. We stopped at fantastic authentic tavernas I never would have found on my own. Can’t wait for my next trip with GoGreeceTours!', photo: 'src:2025/09/James-P.-.png' },
  { name: 'Susan L.', date: '', text: 'My coach journey through the Greek mainland was nothing short of spectacular! The itinerary was perfectly organized, and the group size felt personal and friendly. We saw all the major landmarks I’ve always dreamed of seeing, plus some beautiful hidden stops along the coast. I would definitely recommend GoGreeceTours to anyone looking for a premium group experience!', photo: 'src:2025/09/Susan-L.-.png' },
];

const contentPages = [
  { slug: 'about-us', url: 'https://gogreecetours.com/about-us/', title: 'About Us', hero: ['About', 'Us'], packages: [], body: about },
  { slug: 'why-us', url: 'https://gogreecetours.com/why-us/', title: 'Why Us', hero: ['Why Us?', 'Go Greece Tours'], packages: [], body: whyUs },
  { slug: 'terms-and-conditions', url: 'https://gogreecetours.com/terms-and-conditions/', title: 'Terms and Conditions', hero: ['Terms and', 'Conditions'], packages: [], body: termsBody },
  { slug: 'privacy-policy', url: 'https://gogreecetours.com/privacy-policy/', title: 'Privacy Policy', hero: ['Privacy', 'Policy'], packages: [], body: privacyBody },
  { slug: 'frequently-asked-questions', url: 'https://gogreecetours.com/frequently-asked-questions/', title: 'Frequently Asked Questions', hero: ['Frequently Asked', 'Questions'], packages: [], body: faq.join('\n') },
];
writeFileSync(`${D}/page-content.json`, JSON.stringify({ pages: contentPages, testimonials, team }, null, 1));

// posts
const posts = J('full-posts.json').map((p) => ({
  source_id: p.id, slug: p.slug, url: p.link, date: p.date, modified: p.modified, title: ent(p.title.rendered), excerpt: simple(p.excerpt.rendered).replace(/<[^>]+>/g, ' ').replace(/\s+/g, ' ').trim(),
  category: '', categories: p.categories, body: simple(p.content.rendered), words: 0, image: { url: media[p.featured_media] ? media[p.featured_media].replace(/-\d+x\d+(\.[a-z]+)$/i, '$1') : null, alt: '', w: 0 },
}));
writeFileSync(`${D}/posts.json`, JSON.stringify(posts, null, 1));

// landing pages for the three tour types
const php = (v, ind = 0) => {
  const pad = '    '.repeat(ind + 1), end = '    '.repeat(ind);
  if (Array.isArray(v) && !v.length) return '[]';
  if (Array.isArray(v)) return '[\n' + v.map((x) => pad + php(x, ind + 1)).join(',\n') + ',\n' + end + ']';
  if (v && typeof v === 'object') return '[\n' + Object.entries(v).map(([k, x]) => `${pad}${JSON.stringify(k)} => ${php(x, ind + 1)}`).join(',\n') + ',\n' + end + ']';
  return typeof v === 'string' ? "'" + v.replace(/\\/g, '\\\\').replace(/'/g, "\\'") + "'" : String(v);
};
const pk = JSON.parse(readFileSync(`${D}/packages.json`, 'utf8'));
const pillars = [['pin', 'Greece, Your Way', 'Exceptional quality, comfort, and clear pricing across all our tailored itineraries.'], ['check', 'Seamless Adventures', 'We handle the planning for a flawlessly crafted, stress-free Greek getaway.'], ['globe', 'Unlock Greece', 'Discover hidden gems and ancient wonders with authentic, local insider access.'], ['headset', 'Your Greek Story', 'Travel without a single worry with round-the-clock support from our expert team.']];
const reviews = (n) => testimonials.slice(n, n + 3).map((t) => [t.name, 'Google review', t.text]);
const types = {
  'self-drive': { name: 'Self Drive', img: 'src:2026/03/self-drive-2-scaled.webp', title: 'Find the best value self drive', blurb: 'Experience Greece’s stunning landscapes and ancient culture at your own pace with our expertly crafted self-drive itineraries.', ih: 'Your Greece, Your Way', ip: 'Explore Greece at your own pace with our self-drive tours. Discover scenic coastal roads, ancient ruins, and traditional villages. With a comfortable rental car, a carefully crafted itinerary, and 24/7 support, you’ll enjoy total flexibility and peace of mind.', eb: 'Drive your Greek adventure' },
  'chauffeur-driven': { name: 'Chauffeur Driven', img: 'src:2026/03/chauffeur-driven-2-scaled.webp', title: 'Find the best value chauffeur driven', blurb: 'Experience Greece’s stunning landscapes and ancient culture in ultimate comfort. Sit back, relax, and let our professional drivers guide you through expertly crafted itineraries.', ih: 'Travel in Luxury and Comfort', ip: 'Sit back, relax, and enjoy Greece’s breathtaking coastlines and ancient wonders without the stress of navigating unfamiliar roads. Our chauffeur-driven tours feature a professional, English-speaking local driver who knows the most scenic routes, historic hidden gems, and authentic cultural highlights. With luxury air-conditioned vehicles, 24/7 support, and personalized itineraries, this is the ultimate way to explore the Mediterranean in comfort.', eb: 'Sit back & savor Greece' },
  'coach-tours': { name: 'Coach Tours', img: 'src:2026/03/coach-tour-2-scaled.webp', title: 'Find the best value coach tours', blurb: 'Experience Greece’s stunning landscapes and ancient culture in total comfort. Let us handle the driving while you relax, socialize, and take in the sights on our expertly crafted guided coach tours.', ih: 'Explore Premium Coach Tours for All Groups', ip: 'Experience Greece with ease. Our coach tours offer the perfect blend of comfort, convenience, and cultural discovery. Sit back and relax in our modern coaches while expert guides share Greece’s ancient wonders and stunning Mediterranean scenery.', eb: 'Your guided Greek journey' },
};
mkdirSync(`${D}/landings`, { recursive: true });
for (const [slug, t] of Object.entries(types)) {
  const list = pk.filter((p) => p.tour_type[0] === slug).map((p) => p.slug);
  const data = {
    title: `${t.name} Tours of Greece`, seo_title: `${t.name} Tours of Greece | Go Greece Tours`, meta_description: t.blurb,
    sections: [
      { type: 'hero', image: t.img, eyebrow: t.eb, title: t.title, accent: 'Trip to Greece', text: t.blurb, trust: ['4.9 · 207+ reviews', '24/7 support', 'Local Greek experts'] },
      { type: 'features', eyebrow: 'Go Greece Tours', title: 'Greece,', accent: 'your way.', text: '', items: pillars, button: 'Get Quote Now!' },
      { type: 'intro', image: t.img, eyebrow: t.eb, title: t.ih, accent: '', paras: [t.ip], checks: [], button: 'Get Quote Now!' },
      { type: 'packages', eyebrow: t.name, title: `${t.name} tour`, accent: 'packages', text: '', packages: list },
      { type: 'reviews', eyebrow: 'What Travelers Are Saying About Our Tours', title: 'Real travelers.', accent: 'Real stories.', items: reviews(0) },
    ],
  };
  writeFileSync(`${D}/landings/${slug}.php`, `<?php\n\n// Copied from https://gogreecetours.com/${slug}/ (2026-12-15). Photos are "src:YYYY/MM/file" references downloaded by source:import.\nreturn ${php(data)};\n`);
}
console.log('pages', contentPages.length, 'faq', faq.length, 'team', team.length, 'posts', posts.length, 'terms chars', termsBody.length, 'privacy', privacyBody.length);
