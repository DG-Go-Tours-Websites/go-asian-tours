# Design system

Hand-built with Tailwind CSS v4, copied from the look of goasiantours.com (2026-12-07). **Every brand-specific value lives in one place: the `@theme` block in `resources/css/app.css`.** Re-skinning = editing that block (plus the logo, the ornaments and the seeded copy).

## Tokens (`resources/css/app.css`)
| Token | Value | Use |
|---|---|---|
| `--color-brand-pine` | `#263E41` deep pine | header after scroll, bands, footer bar, tabs, text (`ink`) |
| `--color-brand-pine-dark` | `#011A1D` | hero overlays |
| `--color-brand-teal` | `#396465` | secondary buttons (`btn-teal`), active tab, links in rich text |
| `--color-brand-teal-light` | `#71B9BB` | small accents on dark |
| `--color-brand-copper` | `#A15F41` | primary CTA (`btn-primary`), "Complete the survey" box, icons |
| `--color-brand-copper-dark` | `#774933` | hover, error text, survey border |
| `--color-brand-clay` | `#CC8B6C` | accents and prices on dark backgrounds, focus ring. Not for small text on white |
| `--color-brand-frost` / `sand` / `mist` | `#EBF1F1` / `#F7EDE9` / `#F1F1F1` | image placeholders, light panels, grey sections (`gat-section-grey`) |
| `--color-brand-gold` | `#FFB000` | rating stars only |
| `--color-ink-soft` | `#5B5B5B` | body copy on white |
| `--font-sans` | Satoshi (self-hosted, `resources/fonts`) | body |
| `--font-display` | Mansory (self-hosted; `[CONFIRM]` web licence) | uppercase headings |

Utilities are generated automatically: `bg-brand-copper`, `text-brand-pine`, `border-brand-clay`, `font-display`, etc.

## Component classes (`@layer components`)
`.btn` + `.btn-primary | .btn-teal | .btn-white | .btn-outline | .btn-outline-light`, `.btn-sm`; `.field-label`, `.field-input`, `.field-error`; `.gat-h2` (section title) with `.gat-lead` (smaller first line); `.gat-eyebrow`; `.gat-ornament`; `.gat-tile` (photo tile with a dark fade and white text); `.gat-section-grey`; `.gat-timeline` (package day timeline); `.gat-prose` / `.prose-ggt` (rich text); `.container-x` (max-width + gutters).

## Blade pieces
| Piece | Purpose |
|---|---|
| `partials/gat/title` | section title: copper ornament (`diamond`, `flourish`, `keys`, `crown`, `camera`, `partners`), optional lead line, uppercase title, intro |
| `partials/gat/survey-hero` | photo hero with h1, intro, copper "Complete the survey" box and `<x-hero-survey>` |
| `partials/gat/{consult-strip,difference,standard,offer-band,testimonials,partners,articles,request-quote}` | the source's shared sections |
| `<x-gat-package-card :package :level>` | the source's package card (photo + title + "(N Days / N Nights)", inclusions, price, Get Quote) |
| `<x-hero-survey>` | data-driven multi-step survey (Admin > Hero quiz) ending in `<x-enquiry-form>` |
| `<x-enquiry-form form-id form-name :package :extras :modal :quiz>` | the shared enquiry form (consent, reCAPTCHA, honeypot) |
| `<x-faq-item question open>` | native `<details>` accordion |
| `<x-picture :path alt sizes priority hires>` | responsive WebP `<img>` from the Media table |
| `<x-icon name>` | inline SVG icon set |
| `<x-google-rating>` | Google rating badge (only when switched on with the real rating) |
| Modal | `partials/modal.blade.php`, opened with `$store.modal.show({form, packageId, title, subtitle, prefill})` |
| Admin | `<x-admin.field>`, `<x-admin.rich>` (Trix), `<x-admin.image>` |

## Headings
Mansory, uppercase, set once in `@layer base` of `app.css`. Section titles go through `partials/gat/title`; page h1s are in the heroes (`survey-hero`, `layouts/inner`, the package hero). Avoid `!text-*` overrides on headings.

## Layout rules
Mobile first; sections use `py-20 sm:py-24`; content in `.container-x`; side gutters never below 16px; nothing wider than the viewport. Motion respects `prefers-reduced-motion`. Focus ring: clay, 3px.

## Re-skinning for another GoTour brand
1. Change the colour/font tokens in `@theme`, the `@font-face` blocks and the preload list in `App\Support\Seo::fontPreloads()`.
2. Check contrast of text-on-colour pairs (AA 4.5:1 normal, 3:1 large).
3. Admin > Site settings: brand name, legal company name, logo, favicon, default SEO.
4. Replace the catalogue (`database/seeders/data/*.php`, `CatalogSeeder`, `QuizSeeder`, `PagesSeeder`), `config/*.php` defaults, `database/seed-images/` + `credits.json` + `ImageSeeder::ALT`, and the ornaments/logos in `public/images/site`.
5. Run `npm run build` and `php artisan test`.
