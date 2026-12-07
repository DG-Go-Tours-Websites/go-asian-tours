// Extract the goasiantours.com packages into database/seeders/data/source/packages.json.
// Text is copied as written (only HTML entities and whitespace are normalised). Nothing is invented.
//
// Usage: node scripts/source-import/extract-asia-packages.mjs <dump-dir> <out.json>
//   <dump-dir>/src/package-*.json          WordPress REST: /wp-json/wp/v2/package?per_page=100&page=N
//   <dump-dir>/src/tax-package_category-*.json, tax-package-destination-*.json   the two package taxonomies
//   <dump-dir>/src/media-*.json            /wp-json/wp/v2/media?include=<featured_media ids>
//   <dump-dir>/html/package/<slug>.html    each public package page (the API body is empty: the theme renders ACF fields)
//   <dump-dir>/html/**/*.html              any other pages: their package cards give subtitle, rating, reviews, card photo
import { readFileSync, writeFileSync, readdirSync, statSync } from 'node:fs';
import { join } from 'node:path';
import { ent, text } from './extract-asia-packages-lib.mjs';

const [dir, out] = process.argv.slice(2);
const json = (pattern) => readdirSync(join(dir, 'src')).filter((f) => pattern.test(f)).flatMap((f) => JSON.parse(readFileSync(join(dir, 'src', f), 'utf8')));
const walk = (d) => readdirSync(d).flatMap((f) => (statSync(join(d, f)).isDirectory() ? walk(join(d, f)) : f.endsWith('.html') ? [join(d, f)] : []));

const one = (s) => text(s).replace(/\s+/g, ' ').trim();
const full = (src) => src.replace(/-\d+x\d+(\.(jpe?g|png|webp))$/i, '$1').replace(/^http:/, 'https:');

const posts = json(/^package-\d+\.json$/);
const cats = Object.fromEntries(json(/^tax-package_category-\d+\.json$/).map((t) => [t.id, t.slug]));
const dests = json(/^tax-package-destination-\d+\.json$/);
const destById = Object.fromEntries(dests.map((t) => [t.id, t]));
const media = Object.fromEntries(json(/^media-\d+\.json$/).map((m) => [m.id, { url: m.source_url, alt: m.alt_text || '' }]));

// ---- package cards on every page (home, destination pages ...): the first card found for a slug wins
const cards = {};
for (const file of walk(join(dir, 'html'))) {
  const h = readFileSync(file, 'utf8');
  for (const block of h.split(/data-elementor-type="loop-item"/).slice(1)) {
    const href = block.match(/href="https:\/\/goasiantours\.com\/package\/([^/"]+)\/?"/);
    if (!href || cards[href[1]]) continue;
    const end = block.search(/<\/a>\s*<\/div>\s*<\/div>\s*<\/div>\s*<\/div>\s*<\/div>\s*<div data-elementor-type="loop-item"|data-elementor-type="loop-item"/);
    const b = end > 0 ? block.slice(0, end) : block.slice(0, 20000);
    const h4 = [...b.matchAll(/<h4[^>]*>([\s\S]*?)<\/h4>/g)].map((m) => one(m[1]));
    const ps = [...b.matchAll(/<p class="elementor-heading-title[^"]*">([\s\S]*?)<\/p>/g)].map((m) => one(m[1]));
    const price = b.match(/<h6[^>]*>[\s\S]*?\$\s?([\d,]+)[\s\S]*?<\/h6>/);
    const ul = b.match(/<ul>([\s\S]*?)<\/ul>/);
    cards[href[1]] = {
      subtitle: (h4.find((x) => x.startsWith('-')) || '').replace(/^-\s*/, '') || null,
      duration: (h4.find((x) => /^\(.*\)$/.test(x)) || '').replace(/^\(|\)$/g, '') || null,
      rating: (ps.find((x) => /^\d(\.\d)?$/.test(x)) ?? null),
      reviews: +((ps.find((x) => /reviews?$/i.test(x)) || '').match(/\d+/)?.[0] || 0) || null,
      price: price ? +price[1].replace(/,/g, '') : null,
      inclusions: ul ? [...ul[1].matchAll(/<li[^>]*>([\s\S]*?)<\/li>/g)].map((m) => one(m[1])).filter(Boolean) : [],
      image: (b.match(/data-dce-background-image-url="([^"]+)"/) || [])[1] || null,
      best_seller: /BEST SELLER/i.test(b),
    };
  }
}

// ---- ACF field values on a package page, in document order: [{field, html}]
function acf(h) {
  const out = [];
  const re = /acf_field_list&quot;:&quot;([a-z_0-9]+)&quot;[\s\S]*?<div class="dynamic-content-for-elementor-acf\s*">([\s\S]*?)<\/div>\s*<\/div>\s*<\/div>/g;
  for (const m of h.matchAll(re)) out.push({ field: m[1], html: m[2] });
  return out;
}
const imgs = (h) => [...h.matchAll(/<img[^>]+src="([^"]+wp-content\/uploads[^"]+)"/g)].map((m) => full(m[1]));

// heading text that follows a label ("Duration" -> "8 Days / 7 Nights") in the page-template widgets
function after(t, label) {
  const lines = t.split('\n');
  const i = lines.findIndex((l) => l.replace(/^#+\s*/, '').trim().toLowerCase() === label.toLowerCase());
  return i >= 0 ? (lines.slice(i + 1).find((l) => l.trim() && !l.startsWith('[img')) || '').replace(/^#+\s*/, '').trim() : null;
}
const section = (t, from, to) => { const a = t.indexOf(from); if (a < 0) return ''; const b = to ? t.indexOf(to, a + from.length) : -1; return t.slice(a + from.length, b < 0 ? undefined : b); };

const result = [];
for (const p of posts) {
  let h;
  try { h = readFileSync(join(dir, 'html', 'package', `${p.slug}.html`), 'utf8'); } catch { console.warn('no page for', p.slug); continue; }
  const body = h.slice(h.indexOf('data-elementor-type="single-post"'), h.indexOf('data-elementor-type="footer"'));
  const t = text(body.replace(/<(script|style|svg|noscript)[\s\S]*?<\/\1>/g, '').replace(/<h[1-6][^>]*>/g, '\n## ').replace(/<li[^>]*>/g, '\n- ').replace(/<img[^>]+src="([^"]+)"[^>]*>/g, '\n[img $1]\n'));

  const title = ent(p.title.rendered).trim();
  // hero paragraph: the first paragraph after the title
  const heroLines = section(t, `## ${title}`, 'Get quote').split('\n').map((l) => l.trim()).filter((l) => l && !l.startsWith('[img') && !l.startsWith('##'));
  const intro = heroLines[0] || null;
  const itineraryIntro = (section(t, '## Itinerary\n', 'ITINERARY DETAILS').trim().split('\n')[0] || '').trim() || null;

  // days: day / featured_image / title / content repeat; highlights: tour_highlights_content / image_one / image_two
  const fields = acf(body);
  const days = []; const highlights = [];
  for (const f of fields) {
    if (f.field === 'day') days.push({ n: +(one(f.html).match(/\d+/) || [days.length + 1])[0], label: one(f.html), title: null, body: '', image: null });
    const d = days[days.length - 1];
    if (!d) continue;
    if (f.field === 'featured_image' && !d.image) d.image = imgs(f.html)[0] || null;
    if (f.field === 'title' && !d.title) d.title = one(f.html);
    if (f.field === 'content' && !d.body) d.body = text(f.html);
    if (f.field === 'tour_highlights_content') highlights.push({ n: d.n, items: [...f.html.matchAll(/<li[^>]*>([\s\S]*?)<\/li>/g)].map((m) => one(m[1])).filter(Boolean), images: [] });
    if (/^tour_highlights_image_(one|two)$/.test(f.field) && highlights.length) highlights[highlights.length - 1].images.push(...imgs(f.html));
  }
  // highlight titles: the "## <title>" lines inside the Tour Highlights block, in order (same as the day titles)
  const hlBlock = section(t, '## Tour Highlights', '## Accommodations');
  const hlTitles = [...hlBlock.matchAll(/\n##\s*\n?([^\n]+)\n/g)].map((m) => m[1].trim()).filter((x) => x && !x.startsWith('-'));
  highlights.forEach((x, i) => { x.title = hlTitles[i] || days[i]?.title || null; });

  const acc = section(t, '## Accommodations', '## Package Includes').split('\n').filter((l) => l.startsWith('- ')).map((l) => l.slice(2).trim());
  const overnights = acc.map((line) => {
    const m = line.match(/^(.*?)\s+[–-]\s+(\d+)\s+Nights?\b\s*(.*)$/i);
    return m ? { place: m[1].trim(), nights: +m[2], text: m[3].replace(/^in\s+/i, '').trim() || null } : { place: line, nights: null, text: null };
  });
  const includes = section(t, '## Package Includes', '## Enquire Now').split('\n').filter((l) => l.startsWith('- ')).map((l) => l.slice(2).trim());
  const mapImg = (section(t, '## Package Includes', '## Enquire Now').match(/\[img ([^\]]+)\]/) || [])[1];

  const duration = after(t, 'Duration');
  const priceText = after(t, 'Price');
  const booked = after(t, 'PEOPLE GOING');
  const dn = (duration || '').match(/(\d+)\s*Days?\s*\/\s*(\d+)\s*Nights?/i);

  const terms = (p['package-destination'] || []).map((id) => destById[id]).filter(Boolean);
  const countries = terms.filter((x) => !x.parent).map((x) => x.slug);
  const places = terms.filter((x) => x.parent).map((x) => ({ slug: x.slug, name: ent(x.name), country: destById[x.parent]?.slug || null }));
  const card = cards[p.slug] || null;

  result.push({
    source_id: p.id, slug: p.slug, url: p.link, title, modified: p.modified, menu_order: p.menu_order,
    intro, itinerary_intro: itineraryIntro, duration, days_count: dn ? +dn[1] : null, nights: dn ? +dn[2] : null,
    price_from: priceText && /\d/.test(priceText) ? +priceText.replace(/[^\d.]/g, '') : card?.price ?? null, booked,
    countries, places, categories: (p.package_category || []).map((id) => cats[id]).filter(Boolean),
    itinerary: days.map(({ n, title: dt, body: db, image }) => ({ n, title: dt, body: db, image })),
    highlights: highlights.map(({ title: ht, items, images }, i) => ({ n: i + 1, title: ht, items, images: [...new Set(images)].slice(0, 2) })),
    overnights, includes, map: mapImg ? full(mapImg) : null,
    cover: media[p.featured_media]?.url || card?.image || null, cover_alt: media[p.featured_media]?.alt || '',
    card: card ? { subtitle: card.subtitle, rating: card.rating, reviews: card.reviews, image: card.image, best_seller: card.best_seller, inclusions: card.inclusions, duration: card.duration, price: card.price } : null,
  });
}
result.sort((a, b) => a.source_id - b.source_id);
writeFileSync(out, JSON.stringify(result, null, 1) + '\n');
for (const r of result) {
  console.log([r.slug.slice(0, 48).padEnd(48), (r.countries.join('+') || '-').padEnd(16), `${r.days_count}d/${r.nights}n`.padEnd(7), `$${r.price_from}`.padEnd(8),
    `it${r.itinerary.length}`, `hl${r.highlights.length}`, `on${r.overnights.length}`, `inc${r.includes.length}`, r.card ? `card ${r.card.rating}/${r.card.reviews}` : 'NO CARD', r.intro ? '' : 'NO INTRO'].join(' '));
}
console.log(result.length, 'packages;', result.filter((r) => !r.card).length, 'without a card;', result.filter((r) => r.itinerary.length !== r.days_count).length, 'with day count mismatch');
