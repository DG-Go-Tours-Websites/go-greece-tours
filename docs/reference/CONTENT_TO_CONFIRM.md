# Content to confirm

Nothing below was invented as fact. Each item is copied from gogreecetours.com or is a placeholder (`[CONFIRM: ...]`, SAMPLE, PLACEHOLDER) that **a human must confirm or replace before running ads**. Sources: `CONTENT_SOURCES.md`.

## Accounts, keys, settings (enter in the admin, never in code)
| Item | Now |
|---|---|
| Admin login | Seeded from `ADMIN_SEED_EMAIL` / `ADMIN_SEED_PASSWORD` in `.env`. **Change the local password; set a strong one on the live site** |
| reCAPTCHA v2 keys for the live domain | Google test keys (Admin > reCAPTCHA) |
| GoHighLevel token + location ID | empty, integration off (Admin > GoHighLevel). Needs its own location |
| Google Sheet + Apps Script token | not connected (Admin > Google Sheets) |
| Google Tag Manager ID, Google Ads conversion | empty (Admin > Site settings; attach the conversion to `enquiry_thank_you`) |
| Notification email(s) | empty |
| Domain, hosting, `.deploy.env`, GitHub repository | not set up; `APP_URL` is local |
| Social links | Facebook copied from the source; Instagram unknown |
| Logo | the source's round badge logo, resized (`public/images/site/logo*.png`, favicon). Upload a high-quality version in Site settings |

## Business details copied from the source (confirm they are right)
- Phone +1 978-951-2191, email marketing@gogreecetours.com and the address "Kilroy's House, Patrick Street, Mullingar, Co. Westmeath, N91 N6CW" are as shown on gogreecetours.com. An Irish address for a Greece brand looks like a leftover.
- Claims copied as published: "120+ / 89 / 15 / 182+" stats bar, "4.9 · 207+ reviews", "Trusted by 10,000+", "Rated 4.9/5". The home page says "89 Private Tours" but the site lists 30 packages. Confirm every number is true and provable (Google Ads policy).
- Offer text "Get $1,000 Off" and the early-booking / "Summer 2026, reserve by May 15th" block: the expired deadline was **dropped**; confirm the real current offer and its terms.
- Prices (`price_from` / `price_was`) come from the source listing; coach prices from the Coach Tours listing. Terms say prices are in euros: confirm the currency shown to US travelers.
- Source package intros for some chauffeur packages say "self-drive" (copied as is); every card on the source lists "Rental Car", so inclusion lists were derived per tour type. Review them.
- The source still contains New Zealand leftovers (reviews, "Start Your New Zealand Quote" pop-ups, images from gonewzealandtours.com). None were copied.
- Per-card "N reviews" and "N people booked" counters were not copied.
- Source fonts are Inter + Inter Tight; the platform uses Inter only.

## Written for this build: review before launch
- Destination texts, highlight places and taglines, Travel style texts, page FAQs and tour type FAQs (`greece.php`, `page-faqs.php`, `TourTypeFaqSeeder`). Answers that depend on what is included are marked `[CONFIRM]`.
- The 5 starter general FAQs are replaced by the 22 source FAQs on import.
- 3 testimonials and 6 team members are copied from the source; confirm names/photos/roles.
- "Our Partners" strip uses the platform's sister-brand logos.

## Images
- Package, page and blog photos come from gogreecetours.com (owner confirms rights).
- Seed photos in `database/seed-images` (hero, destinations, travel styles, menu cards, bands) were generated for this build and several are AI-made: `credits.json` marks origin `[CONFIRM]`. Replace with real or licensed photos, then update `/photo-credits`.

## Legal
- Terms and Privacy are copied from the source. The consent wording (`config/gogreece.php`) and terms version (`2026-12-draft-1`) need legal review for the real company; bump the version after any change.

## Home page copy (2026-12-15 pixel copy)
- Omitted from the source: "N people booked this month" chips, numeric review counts on cards and the New Zealand ticker text (the ticker shows Greek package titles). Card inclusion lists (Rental Car / Private Driver / Coach Transport, Expert Guide) are generic: confirm.
- Stats band and hero figures (120+ locations, 89 private tours, 15 guides, 182+ reviews, 214/149/12/7) and the "4.9, 207+ reviews" badge are copied from the source: confirm they are true for Go Greece Tours.
- The expired "Summer 2026, reserve by May 15th" deadline was dropped from Special Offers; "Save up to $1,000" is kept.
- Body text uses the system sans-serif, as the source renders it (Inter is declared there but never loaded).
- Home "Three Ways To Travel" cards show review counts copied from the source (Self Drive 24, Chauffeur Driven 28, Coach Tours 25; hard-coded in `home.blade.php`): confirm they are real for Go Greece Tours.

- **Tour-type pages: package card numbers** (`database/seeders/data/source/trip-badges.php`): "N People Booked This Month" and "N Customer Reviews" per package are copied from gogreecetours.com; confirm they are real for Go Greece Tours (some packages have none on the source).

- Package page trust pills (copied from the owner’s screenshot): "Trusted by 10,000+ Luxury Travelers", "Rated 4.9/5 on Google & Trip Advisor", "Tailored Adventure for Over 10 Years". Confirm they are true. Day photos: no package has per-day photos imported yet; add them to the itinerary days or the gallery.
- Package Map tab: each package shows the route-map image its source page uses (30 different files). On the source, "Mainland to Island: Peloponnese to Paros" uses a map titled "Cyclades Escape" (a source mismatch, copied as is); replace it if wrong. The map image is import-only (no admin field yet).
