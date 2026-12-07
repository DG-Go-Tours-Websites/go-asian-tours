// Extract the goasiantours.com country pages (/destinations/<country>/) into database/seeders/data/source/destinations.json:
// headline, the long intro, the short intro, hero photo and the "Best Places to Visit" cards (name, note, photo).
// Text is copied as written. Usage: node scripts/source-import/extract-asia-destinations.mjs <dump-dir> <out.json>
//   <dump-dir>/html/page/destinations__<country>.html   the saved country pages
//   <dump-dir>/html/page/destinations.html               the overview (one short blurb per country)
//   <dump-dir>/html/home.html                            the mega-menu blurbs (Japan, Thailand, Vietnam, Singapore)
import { readFileSync, writeFileSync, readdirSync } from 'node:fs';
import { join } from 'node:path';
import { text, ent } from './extract-asia-packages-lib.mjs';

const [dir, out] = process.argv.slice(2);
const one = (s) => text(s).replace(/\s+/g, ' ').trim();
const full = (src) => src.replace(/-\d+x\d+(\.(jpe?g|png|webp))$/i, '$1').replace(/^http:/, 'https:');
const main = (h) => h.slice(h.indexOf('data-elementor-type="wp-page"'), h.indexOf('data-elementor-type="footer"'));
const lines = (h) => text(h.replace(/<(script|style|svg|noscript)[\s\S]*?<\/\1>/g, '').replace(/<h[1-6][^>]*>/g, '\n## ').replace(/<li[^>]*>/g, '\n- ')).split('\n').map((l) => l.trim()).filter(Boolean);

// hero photo: the first element before the "Experience X" heading (the hero and its wrappers) that has a background image
// in the inline Elementor CSS (the CSS itself is not in page order)
export function heroSlides(h) {
  const start = h.indexOf('data-elementor-type="wp-page"');
  const seg = h.slice(start, h.indexOf('Experience ', start));
  const g = seg.match(/background_slideshow_gallery&quot;:\[(.*?)\]/);
  return g ? [...g[1].matchAll(/&quot;url&quot;:&quot;(.*?)&quot;/g)].map((m) => full(m[1].replace(/\\\//g, '/'))) : [];
}
function heroImage(h) {
  const start = h.indexOf('data-elementor-type="wp-page"');
  const ids = [...h.slice(start, h.indexOf('Experience ', start)).matchAll(/data-id="([0-9a-f]+)"/g)].map((m) => m[1]);
  for (const id of ids) {
    const m = h.match(new RegExp(`\\.elementor-element-${id}[^{]*\\{[^}]*background-image:\\s*url\\("?([^")]+)`));
    if (m) return full(m[1]);
  }
  return null;
}
const firstSentence = (s) => (s || '').match(/^.*?[.!?](\s|$)/)?.[0].trim() || s || null;

// overview blurbs: "## Japan" followed by one paragraph, in the "Where Will Your Journey Begin?" block
const overview = lines(main(readFileSync(join(dir, 'html/page/destinations.html'), 'utf8')));
const blurb = {};
const begin = overview.findIndex((l) => /Where Will Your Journey Begin/i.test(l));
for (let i = begin; i > 0 && i < overview.length - 1; i++) {
  const m = overview[i].match(/^## ([A-Z][A-Za-z ]+)$/);
  if (m && !overview[i + 1].startsWith('##') && !/,/.test(m[1])) blurb[m[1].trim().toLowerCase()] ||= overview[i + 1];
}
// mega-menu blurbs on the home page header
const home = readFileSync(join(dir, 'html/home.html'), 'utf8');
const head = lines(home.slice(home.indexOf('<body'), home.indexOf('data-elementor-type="wp-page"')));
const menu = {};
head.forEach((l, i) => { const m = l.match(/^## (Japan|Thailand|Vietnam|Singapore)$/); if (m && head[i + 1]?.startsWith('## ')) menu[m[1].toLowerCase()] = head[i + 1].slice(3); });

const result = [];
for (const f of readdirSync(join(dir, 'html/page')).filter((f) => /^destinations__.+\.html$/.test(f))) {
  const slug = f.replace(/^destinations__|\.html$/g, '');
  const h = readFileSync(join(dir, 'html/page', f), 'utf8');
  const m = main(h);
  const L = lines(m);
  const hi = L.findIndex((l) => /^## Experience /i.test(l));
  // the Thailand page's heading is split ("## Experience the" + the country on the next element): fall back to the slug
  const titled = slug.split('-').map((w) => w[0].toUpperCase() + w.slice(1)).join(' ');
  let name = hi >= 0 ? L[hi].replace(/^## Experience /i, '').trim() : titled;
  if (!name || /^(the|a|an)$/i.test(name)) name = titled;
  const description = hi >= 0 ? L[hi + 1] : null;
  const summary = hi >= 0 && !L[hi + 2]?.startsWith('##') ? L[hi + 2] : null;

  // "Best Places to Visit in X" cards: destination-region loop items
  const places = [];
  for (const block of m.split(/data-elementor-type="loop-item"/).slice(1)) {
    if (!/destination-region/.test(block.slice(0, 400))) continue;
    const b = block.slice(0, 6000);
    const n = b.match(/<h4[^>]*>([\s\S]*?)<\/h4>/);
    if (!n) continue;
    const after = b.slice(b.indexOf(n[0]) + n[0].length);
    const note = (after.match(/elementor-widget-text-editor[\s\S]*?<div class="elementor-widget-container">([\s\S]*?)<\/div>/) || after.match(/<p[^>]*>([\s\S]*?)<\/p>/) || [])[1];
    const img = (b.match(/data-dce-background-image-url="([^"]+)"/) || [])[1];
    const place = { name: one(n[1]).replace(/,\s*[^,]+$/, ''), label: one(n[1]), note: note ? one(note) : null, image: img ? full(img) : null };
    if (!places.some((p) => p.label === place.label)) places.push(place);
  }
  const bestIdx = L.findIndex((l) => /^## Best Places to Visit/i.test(l));
  result.push({
    slug, url: `https://goasiantours.com/destinations/${slug}/`, name: ent(name), description, summary,
    tagline: menu[slug] || blurb[name.toLowerCase()] || firstSentence(summary || description), overview_blurb: blurb[name.toLowerCase()] || null,
    places_title: bestIdx >= 0 ? L[bestIdx].slice(3) : null, places_intro: bestIdx >= 0 && L[bestIdx + 1]?.startsWith('## ') ? L[bestIdx + 1].slice(3) : null,
    places, hero_slides: heroSlides(h), hero: heroSlides(h)[0] || heroImage(h),
  });
}
writeFileSync(out, JSON.stringify(result, null, 1) + '\n');
for (const d of result) console.log(d.slug.padEnd(12), String(d.places.length).padStart(2), 'places', d.tagline ? 'tagline' : 'NO TAGLINE', d.summary ? 'summary' : 'NO SUMMARY', d.hero ? d.hero.slice(-40) : 'NO HERO');
