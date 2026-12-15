# Content sources: gogreecetours.com

All text, photos and structure were copied from **https://gogreecetours.com/** (WordPress + Elementor) on 2026-12-15. The owner confirmed in writing (chat, 2026-12-15) that they hold the rights to the source site's text and images.

## How it was gathered
- WordPress REST API (`/wp-json/wp/v2/`): `pages`, `posts`, `team`, `package`, `tour-type`, `media`.
- Package bodies are empty in REST, so each package page was fetched as HTML and scraped (day-by-day itinerary, highlights, inclusions, overnights). Scripts: `scripts/source-import/extract-packages-greece.mjs`, `build-greece-data.mjs`.
- Output data (committed): `database/seeders/data/source/packages.json`, `page-content.json`, `posts.json`, `landings/{self-drive,chauffeur-driven,coach-tours}.php`.
- `php artisan source:import` loads them and downloads the photos from `gogreecetours.com/wp-content/uploads/` once (cached in `storage/app/source-cache`). Flags: `--only=packages,landings,pages,faqs,team,testimonials,posts`, `--refresh`, `--no-images`.
- Home, header, footer and the three tour type landing pages were rebuilt in Blade from the live design (colours #183448, #1847A2, #E93E50, #EA9216, #F4CE08, #C7DDEC; Inter).
- No tracking codes, analytics IDs, API keys or third-party account details were copied.

## Pages
| Source URL | Becomes |
|---|---|
| / | Home (`home.blade.php`) |
| /self-drive/, /chauffeur-driven/, /coach-tours/ | Tour type landing pages (`/tours/{slug}`, 301 from the source URL) |
| /about-us/ | /about (301) |
| /why-us/ | /why-us (content page) |
| /meet-our-team/ | /meet-our-team (6 team members) |
| /testimonials/ | /testimonials (3 Greek reviews; the New Zealand ones were left out) |
| /frequently-asked-questions/ | /faqs (22 questions, 301) |
| /blog/ and posts | /blogs, /blogs/{slug} (3 posts; root post URLs 301) |
| /contact-us/ | /contact (301) |
| /terms-and-conditions/, /privacy-policy/ | same paths |
| /package/{slug}/ | /packages/{slug} (301) |

## Packages (30)
| Tour type | Title | Source URL |
|---|---|---|
| self-drive | Ancient Mainland Greece and Paros: A 10-Day Cultural Escape | https://gogreecetours.com/package/mainland-to-island-peloponnese-to-paros-adventures/ |
| chauffeur-driven | Peloponnese Seaside Discovery: Beaches, Villages and Heritage | https://gogreecetours.com/package/peloponnese-seaside-discovery-beaches-villages-and-heritage/ |
| chauffeur-driven | Private Journey to Delphi and Meteora | https://gogreecetours.com/package/private-journey-to-delphi-and-meteora/ |
| chauffeur-driven | Ancient Mainland Greece & Zakynthos: A Private Journey | https://gogreecetours.com/package/ancient-mainland-greece-zakynthos-a-private-journey/ |
| chauffeur-driven | Private Driver Journey Through the Peloponnese Coast | https://gogreecetours.com/package/private-driver-journey-through-the-peloponnese-coast/ |
| coach-tours | Greece from North to Crete: A 15-Day Cultural JourneyAncient Dion and Thessaloniki | https://gogreecetours.com/package/greece-from-north-to-crete-a-15-day-cultural-journeyancient-dion-and-thessaloniki/ |
| coach-tours | Aegean Island Discovery: Greece’s Coastal Highlights | https://gogreecetours.com/package/essence-of-the-greek-islands/ |
| coach-tours | Greece’s Ancient Treasures: Athens, Meteora and the Peloponnese | https://gogreecetours.com/package/greeces-ancient-treasures-athens-meteora-and-the-peloponnese/ |
| coach-tours | Curated Greece: Heritage, Coastines & Islands | https://gogreecetours.com/package/curated-greece-heritage-coasts/ |
| coach-tours | TIMELESS ITALY AND GREECE | https://gogreecetours.com/package/timeless-italy-and-greece/ |
| coach-tours | GREEK HERITAGE & CORFU ISLAND ESCAPE | https://gogreecetours.com/package/greek-heritage-corfu-island-escape/ |
| coach-tours | Athens, Santorini & Mykonos: A 10-Day Island Escape | https://gogreecetours.com/package/athens-santorini-mykonos-a-10-day-island-escape/ |
| coach-tours | Greece’s Ancient Wonders: An 8-Day Journey | https://gogreecetours.com/package/greeces-ancient-wonders-an-8-day-journey/ |
| self-drive | Three Cycladic Islands: Santorini, Amorgos and Paros Uncovered | https://gogreecetours.com/package/cyclades-santorini-amorgos-paros/ |
| self-drive | DISCOVER EPIRUS: A SCENIC-DRIVE JOURNEY | https://gogreecetours.com/package/discover-epirus-a-scenic-drive-journey/ |
| self-drive | Peloponnese Coastlines and Historic Towns: A 12-Day Road Trip | https://gogreecetours.com/package/peloponnese-coastal-escape-drive/ |
| self-drive | Crete by Car: A 10-Day Island Discovery | https://gogreecetours.com/package/the-ultimate-crete-drive-experience/ |
| self-drive | Ancient Greece by Road: A 10-Day Cultural Journey | https://gogreecetours.com/package/historic-greece-road-adventure/ |
| self-drive | Classical Greece by Road: Athens, Mystras and Delph | https://gogreecetours.com/package/mainland-greece-scenic-drive/ |
| self-drive | Peloponnese Heritage Coast: An 11-Day Self-Drive Journey | https://gogreecetours.com/package/peloponnese-coastal-swim-adventure/ |
| self-drive | Central and Northern Greece Road Journey: Sacred Sites, Stone Villages and Mountain Landscapes | https://gogreecetours.com/package/delphi-meteora-mountain-villages/ |
| chauffeur-driven | Private Greece Mainland and Island Journey: Historic Peloponnese and Paros | https://gogreecetours.com/package/peloponnes-to-paros-chauffeur-tour/ |
| chauffeur-driven | Private Aegean Island Journey: Santorini, Amorgos and Paros | https://gogreecetours.com/package/secret-cyclades-santorini-to-paros/ |
| chauffeur-driven | Private Epirus Journey: Zagori Villages, Vikos Gorge and the Ionian Coast | https://gogreecetours.com/package/vikos-unesco-geopark-comfort-tour/ |
| chauffeur-driven | Private Peloponnese Coastal Journey: Nafplio, Mani and Messinia | https://gogreecetours.com/package/peloponnese-riviera-private-holiday/ |
| self-drive | Mainland Greece and Zakynthos: Ancient Sites, Ionian Coast and Meteora | https://gogreecetours.com/package/classical-greece-to-zakynthos/ |
| chauffeur-driven | Private Crete Island Journey: Heritage, Villages and Coastal Landscapes | https://gogreecetours.com/package/crete-scenic-chauffeur-tour/ |
| self-drive | Private Greece Mainland and Island Journey: Historic Peloponnese and Paros | https://gogreecetours.com/package/greek-shores-hidden-villages/ |
| chauffeur-driven | Private Greece Heritage Journey: Athens, Peloponnese and Delphi | https://gogreecetours.com/package/classical-greece-uncovered/ |
| chauffeur-driven | Private Greece Journey: Ancient Sites and Coastal Retreats | https://gogreecetours.com/package/private-greece-journey-ancient-sites-and-coastal-retreats/ |

Six New Zealand packages left over on the source site were **not** copied.

## 301 redirects
In `routes/web.php`: /about-us, /contact-us, /frequently-asked-questions, /faq, /blog, /privacy-policies, /home, /home-new, /landing-page, /self-drive, /chauffeur-driven, /coach-tours, /package/{slug}, /category/{slug}, and post slugs at the root.

## Written for this build (not on the source)
Destinations (Athens, Peloponnese, Delphi & Meteora, Epirus, Cyclades, Crete, Ionian Islands), Travel styles (Slow, Scenic, Luxury, Food & Wine, Cultural & Heritage, Adventure) and their FAQs, tour type FAQs, the Greece map outline (Natural Earth, public domain). Packages are matched to destinations and styles from itinerary text on import.
