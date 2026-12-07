// Extract the goasiantours.com inner pages into database/seeders/data/source/page-content.json:
//   pages        Terms and Conditions, Privacy Policy (cleaned rich text)
//   faqs         the 14 questions on /faqs/
//   team         the "Meet The Team" pop-ups (name, photo, full bio)
//   testimonials every distinct review card on the site (name, photo, text, the page it was on)
// Text is copied as written. Usage: node scripts/source-import/extract-asia-pages.mjs <dump-dir> <out.json>
import { readFileSync, writeFileSync, readdirSync, statSync } from 'node:fs';
import { join, basename } from 'node:path';
import { ent, text } from './extract-asia-packages-lib.mjs';

const [dir, out] = process.argv.slice(2);
const one = (s) => text(s).replace(/\s+/g, ' ').trim();
const full = (src) => src.replace(/-\d+x\d+(\.(jpe?g|png|webp))$/i, '$1').replace(/^http:/, 'https:');
const read = (f) => readFileSync(join(dir, f), 'utf8');
const walk = (d) => readdirSync(d).flatMap((f) => (statSync(join(d, f)).isDirectory() ? walk(join(d, f)) : f.endsWith('.html') ? [join(d, f)] : []));

// Keep only simple, safe tags (Html::clean runs again on import).
const clean = (h) => {
  h = h.replace(/<(script|style|noscript|form|iframe|svg|button)[\s\S]*?<\/\1>/gi, '').replace(/<img[^>]*>/gi, '');
  h = h.replace(/<(\/?)(h1|h2)(\s[^>]*)?>/gi, '<$1h2>').replace(/<(\/?)(h3|h4|h5|h6)(\s[^>]*)?>/gi, '<$1h3>');
  h = h.replace(/<(\/?)(p|ul|ol|li|strong|b|em|i|blockquote|br)(\s[^>]*)?>/gi, (m, c, t) => `<${c}${t.toLowerCase() === 'b' ? 'strong' : t.toLowerCase() === 'i' ? 'em' : t.toLowerCase()}>`);
  h = h.replace(/<a\s[^>]*href="([^"]+)"[^>]*>/gi, (m, href) => `<a href="${href.replace(/^https?:\/\/(www\.)?goasiantours\.com/i, '')}">`);
  h = h.replace(/<(?!\/?(h2|h3|p|ul|ol|li|strong|em|blockquote|br|a)\b)[^>]+>/gi, '');
  return ent(h).replace(/<p>\s*<\/p>|<h[23]>\s*<\/h[23]>|<li>\s*<\/li>/g, '').replace(/[ \t]+/g, ' ').replace(/\s*\n\s*/g, '\n').replace(/\n{2,}/g, '\n').trim();
};

// ---- Terms and Privacy from the REST dump (their body is plain text-editor content)
const rest = JSON.parse(read('src/pages-1.json'));
const pages = ['terms-and-conditions', 'privacy-policy'].map((slug) => {
  const p = rest.find((x) => x.slug === slug);
  return { slug, url: p.link, title: one(p.title.rendered), modified: p.modified, body: clean(p.content.rendered) };
});

// ---- FAQs: nested accordion items (<summary> question, then the answer panel)
const faqHtml = read('html/page/faqs.html');
const faqs = [];
for (const m of faqHtml.matchAll(/<summary[^>]*>([\s\S]*?)<\/summary>([\s\S]*?)<\/details>/g)) {
  const q = one(m[1]); const a = clean(m[2]);
  if (q && a && !faqs.some((f) => f.question === q)) faqs.push({ question: q, answer: a });
}

// ---- Team: the pop-ups on /meet-the-team/ (h2 name, background photo, text-editor bio)
const teamHtml = read('html/page/meet-the-team.html');
const team = [];
for (const block of teamHtml.split(/data-elementor-type="popup"/).slice(1)) {
  const b = block.slice(0, 30000);
  const name = b.match(/<h2[^>]*>([\s\S]*?)<\/h2>/);
  const bio = b.match(/elementor-widget-text-editor[\s\S]*?<div class="elementor-widget-container">([\s\S]*?)<\/div>/);
  const photo = b.match(/data-dce-background-image-url="([^"]+)"/);
  if (!name || !bio) continue;
  const n = one(name[1]);
  if (team.some((t) => t.name.toLowerCase() === n.toLowerCase())) continue;
  const body = clean(bio[1]).replace(/^<p>Bio:\s*/i, '<p>');
  team.push({ name: n.charAt(0).toUpperCase() + n.slice(1), photo: photo ? full(photo[1]) : null, bio: body, intro: one(body).slice(0, 400) });
}
// card order and teasers on the page itself
const teaser = {};
for (const m of teamHtml.matchAll(/<h2[^>]*>([^<]{2,20})<\/h2>[\s\S]{0,1500}?<p>([^<]*…)<\/p>/g)) teaser[one(m[1]).toLowerCase()] ||= one(m[2]);
team.forEach((t) => { t.teaser = teaser[t.name.toLowerCase()] || null; });

// ---- Testimonials: review cards (h2 name, star image, h2 relative date, text, "See it on Google") on any page
const testimonials = [];
for (const file of walk(join(dir, 'html'))) {
  const h = readFileSync(file, 'utf8');
  const page = basename(file, '.html').replace(/^destinations__/, 'destinations/');
  const re = /<img[^>]+src="([^"]+)"[^>]*>(?:(?!<img)[\s\S]){0,900}?<h[2-6][^>]*>([^<]{2,40})<\/h[2-6]>(?:(?!<h[2-6])[\s\S]){0,1200}?star-icon[\s\S]{0,900}?<h[2-6][^>]*>([^<]*ago)<\/h[2-6]>[\s\S]{0,900}?(?:elementor-widget-text-editor[\s\S]*?<div class="elementor-widget-container">|<p[^>]*>)([\s\S]*?)<\/(?:div|p)>/gi;
  for (const m of h.matchAll(re)) {
    const name = one(m[2]); const quote = one(m[4]);
    if (!quote || quote.length < 40) continue;
    const found = testimonials.find((t) => t.name === name && t.text === quote);
    if (found) { if (!found.pages.includes(page)) found.pages.push(page); continue; }
    testimonials.push({ name, photo: /star-icon|logo/i.test(m[1]) ? null : full(m[1]), text: quote, when: one(m[3]), pages: [page] });
  }
}

writeFileSync(out, JSON.stringify({ pages, faqs, team, testimonials }, null, 1) + '\n');
console.log(pages.map((p) => `${p.slug}: ${one(p.body).split(' ').length} words`).join('; '));
console.log(faqs.length, 'faqs;', team.length, 'team:', team.map((t) => t.name + (t.photo ? '' : ' (no photo)')).join(', '));
console.log(testimonials.length, 'testimonials:', testimonials.map((t) => `${t.name} [${t.pages.length}]`).join(', '));
