# Content to confirm

Nothing below was invented as fact. Each item is copied from goasiantours.com (2026-12-07), a placeholder (`[CONFIRM: ...]`, SAMPLE, PLACEHOLDER) or a short label written for this build. **A person must confirm or replace each item before launch.** Edit in the admin unless noted. Search the code and admin for `[CONFIRM` to find every placeholder.

## Business details (Admin > Site settings)
| Item | Now | Where it shows |
|---|---|---|
| Legal company name | "Go Asian Tours" (`[CONFIRM]`: the registered name) | Consent text, footer, legal pages |
| Phone | +1 571-290-2949 (as on goasiantours.com) | header, footer, contact, request-a-quote band, phone bar |
| Email | info@goasiantours.com (as on the source) | footer, contact |
| Address | Kilroys House, Patrick Street, Mullingar, Co. Westmeath, N91 N6CW, Ireland (as on the source) | footer, contact, structured data |
| Opening hours | the three lines on the source contact page (GMT+7) | contact page |
| Facebook / Instagram / TikTok | the source's links | footer, structured data `sameAs` |
| Google rating badge | **OFF and empty**. Turn it on only with the real Google Business Profile rating | survey heroes |
| Notification emails, GTM ID | empty | enquiry emails, all pages |
| reCAPTCHA keys | Google test keys; enter real keys in Admin > reCAPTCHA | all forms |
| GoHighLevel token + location | empty (integration off); Admin > GoHighLevel | CRM |
| Google Sheet | not connected; Admin > Google Sheets | enquiry log |
| Domain, hosting, GitHub repository | not set up; `APP_URL` local | canonical, sitemap, deploy |

## Claims copied from the source but hidden until confirmed
These appear on goasiantours.com but are **not shown** here, because they are numbers or awards that must be true:
- Per-package star ratings (4.5 to 5) and review counts on the package cards.
- "People going: N+ Booked" on every package (e.g. "500+ Booked").
- BEST SELLER labels (22 packages).
- Hero trust badges: "10,000+ travelers", "4.9/5 on Google", "since 2010".
- The newsletter signup ("Stay connected on special offers"): no newsletter list is connected.
To show any of them, confirm the number with the owner and add it back (the data is in `database/seeders/data/source/packages.json`).

## Copied text with claims to check before running ads
- **Shared sections** (home, About, package and country pages): "The GoAsianTours Difference" (skip-the-line entry, verified local partners, multilingual guides, curated upgrades and spa retreats), "The GoAsianTours Standard" (bespoke itineraries, five-star stays, VIP access, multilingual guides, seamless travel), "Exclusive Offers Just for You" ("limited-time savings": confirm there is a current offer), Why Us ("24/7 concierge team", "certified, multilingual guides", behind-the-scenes access to temples, palaces, private villas, dining with master chefs, meditating with monks).
- **About**: "Bespoke Journeys", "Our Story", "What Sets Us Apart" as on the source.
- **Package prices**: the "From $" prices are copied from the source cards (2026-12-07). Confirm they are current; they are emitted as an `Offer` in the package structured data.
- **Package inclusions, itineraries, overnights**: copied word for word; confirm hotels and inclusions are still what is sold.

## Reviews (Admin > Testimonials)
92 reviews were imported from the source pages **switched off** (no review section shows). Several carry relative dates ("4 days ago", "3 months ago") and the same reviews appear on several pages. Confirm which are real, permissioned guest reviews, set the date, and switch those on. Each one can be tied to its country (done automatically when the review appeared on exactly one country page).

## Team (Admin > Team)
8 travel consultants from goasiantours.com/meet-the-team (names, photos, roles, bios). Confirm they still work for the company and are happy to be shown. The source's chat widget ("Hi, I'm Adam") was not copied.

## Countries and regions
- **Regions** (tour types East Asia, Southeast Asia, South Asia & the Himalayas) do not exist on the source. Their one-line summaries list the countries plus a short description written for this build: `[CONFIRM]` (Admin > Tour types).
- **Tibet, Taiwan and South Korea** have packages but no country page on the source: they show only their name, no text or photo of their own. `[CONFIRM]` text and photo (Admin > Destinations).
- **Travel styles** are the eight "Unlock the Essence of Asia" cards of the source home page. Packages were put in a style from the source's package categories (`CatalogSeeder::styleForCategory()`); check the matches in Admin > Travel styles.

## Survey (Admin > Hero quiz)
Copied from the source survey: time of year, travel style (driving yourself / tour guide driving / don't know), group size, days, flights booked, budget ($2K / $4K / $6K per person), how likely, age range. **Added for this build**: "Which country would you like to visit?" (19 countries + "Not sure yet"), so leads can be grouped by region in GHL. Remove it if not wanted (never rename a live step key).

## Articles (Admin > Posts)
56 articles copied. "The Ultimate Southeast Asia Travel Bucket List" is still Lorem ipsum on the source: imported **unpublished** and noindex. Check that the travel facts in the others are still current.

## Legal
Terms and Conditions and Privacy Policy are the source text with a `[CONFIRM: ... reviewed by a qualified lawyer ...]` banner (Admin > Pages). They need legal review for the company trading as Go Asian Tours. The consent wording in `config/goasian.php` is the sister sites' text: confirm it is approved for this company and bump the terms version if anything changes.

## Design
- **Fonts**: Satoshi (Indian Type Foundry, free licence) and Mansory (headings), self-hosted copies of the source's files. `[CONFIRM]` the Mansory licence covers web use on this domain.
- **Partner logos** ("Our Partners"): the seven sister brands shown on the source, including Dream Trips Scotland and Go Scottish Tours. Confirm the list.
- **Photos**: all photos are the company's own goasiantours.com images (owner confirmed rights, 2026-12-07); `/photo-credits` says so.

## Tracking and ops
- New GHL sub-account/location, new Google Sheet + Apps Script, new reCAPTCHA keys for the new domain, new GTM container and Google Ads conversion, new notification email.
- Cookie banner/consent management for non-US visitors: not built.
- Hosting: `.deploy.env` for this site (git-ignored), SSH key login; never a password in the repository.
