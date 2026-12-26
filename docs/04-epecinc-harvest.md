# EPEC Inc (epecinc.com) — content & media harvest

Harvested 2026-12-26 via the site's public WordPress REST API (`/wp-json/wp/v2/media`, ~100 image items) and page content. epecinc.com is EPEC's USA subsidiary site (EPEC USA Inc, New York) — same group, so its people/media are company assets. Direct downloads are blocked from the build sandbox; URLs below are the migration source list for Phase 0.

## Team (people + photos)

| Person | Role (epecinc.com) | Photo |
|---|---|---|
| Mrs. Mahmuda Khatun Tamanna | Chairman | — (not on epecinc; keep old-site photo `653f36552c10c.jpg`) |
| Engr. S. M. Shahjaman Shameem | Managing Director | `wp-content/uploads/2026/04/IMG_0508-2048x1365-1.jpg` |
| Md Solaiman Akhter | Director, Business Development & Operations | `IMG_0530-2048x1365-1.jpg` |
| Engr. Md. Mahmudul Alam | Director | — (keep old-site photo `65f524754ec57.jpg`) |
| Engr. Tahazzibul Munir | Director (Marketing) | — (keep old-site photo `663098bf96e85.png`) |
| Engr. Atiqur Rahman | Director | `IMG_0576-2048x1365-1.jpg` |
| Engr. Kamal Hossain | Director (was "Resident Engineer" on old site) | `IMG_0581-2048x1365-1.jpg` |
| Engr. Md. Abdul Malek | Advisor | `IMG_0597-2048x1365-1.jpg` |
| Md. Mosharof Hossen | GM, Finance & Accounts | `IMG_0549-2048x1365-1.jpg` |
| Md. Sahinur Jaman (Babu) | Manager, Finance & Accounts | `IMG_0550-2048x1365-1.jpg` |

Notes / confirm with client:
- `IMG_0571-2048x1365-1.jpg` ("Engr. Atiqur Rahman (Parvez)") — epecinc lists Atiqur twice (home + team pages). Probably one person duplicated in the template; only one wired in. Confirm.
- `IMG_0557-2048x1365-1.jpg` — untitled portrait in the same shoot; person unknown. Identify or discard.
- All `IMG_0xxx` portraits are 2048×1365 landscape shots from one 2026-04-04 shoot (consistent look — good for leadership cards with `object-fit: cover`).
- Laravel target paths (download → rename): `public/uploads/team/md-shahjaman.jpg`, `solaiman-akhter.jpg`, `atiqur-rahman.jpg`, `kamal-hossain.jpg`, `abdul-malek.jpg`, `mosharof-hossen.jpg`, `sahinur-jaman.jpg`. MD fallback in Blade already points at `md-shahjaman.jpg`.

## Videos

**None.** Media library `media_type=video` is empty; no YouTube/Vimeo/mp4 embeds found in page content scans. Their Facebook page is facebook.com/epecsteelbuilding — videos may live there (not scrapeable). Action: upload real EPEC project videos to YouTube and swap the demo ID (`aqz-KE-bpKQ`) in the gallery/lightbox.

## Other media worth migrating (Phase 0)

- Project photos not in our portfolio yet: `Airport-Terminal-Saidpur.jpg`, `ARS-Footware.jpeg` (+`-1`), `Pragoti-Industries.jpeg`, `Rajbari-Jute.jpg`, `Jamuna-Railway.jpeg`, `Jihan-Footwear.jpg`, `Bangladesh-Auto-Industries.jpg`, `Islam-garments-Ltd.jpg`, `1010-444-1.jpg`, `2-1.jpg`, `d08e3a4a…jpg`. Verify each against the real project list before publishing.
- Factory/service set (2026/05, `*-scaled.jpg`): fabricated-steel supply, building construction, steel factory interior, architect designing — good service-page imagery.
- Client logos: `New-Project-1…6-Photoroom.png` (7 files) — filenames are generic; identify each logo before use on the client strip.
- Testimonial portraits are stock photos (titles are stock captions) — do not present as real clients.
- Logos (`LOGO-PNG*.png`, `Logo.webp`, `888*.png`) — superseded by the user-supplied wide lockup already in use.

## Content findings — applied

1. **Core values upgraded** to epecinc's six named values (Quality, Safety & Environment; People & Relationships; Transparency & Accountability; Risk Awareness; Integrity; Financial Responsibility) in prototype + Laravel fallbacks.
2. **Global offices on Contact page** — New York (225 West 34th St Fl 9 Office 1023, NY 10122; +1 212-518-6455; info@epecinc.com) and Kuala Lumpur (Wangsa Maju; +60 11-3615 4758; info.epecbd@gmail.com) cards added (prototype + Laravel); already linked from the global-presence modal.
3. **Leadership expanded** — Solaiman Akhter, Atiqur Rahman, Abdul Malek, Mosharof Hossen, Sahinur Jaman added with real photos (prototype now, Laravel via DB at migration); Kamal Hossain role updated to Director per epecinc.
4. **New MD photo** wired in prototype; Laravel fallback path renamed to `uploads/team/md-shahjaman.jpg`.

## Content findings — candidates (not yet applied)

- Service copy angles: "Fabricated Steel Supply — from Bangladesh to the USA", "Construction Components Export", "Project & Site Coordination" — enrich Steel Building / Trading pages with the export story.
- Positioning line: "total compliance engineering and construction management", "end-to-end from concept to commissioning, strict HSE".
- Motto already in use: **“We Deliver.”**
- Project mention: Panbo-Bangla Mushroom Ltd, Mymensingh (joint-venture) — add only if verified in project list.
- Facts from company profile: factory at Maderjani/Motherjani, Karatia, Tangail (Dhaka–Tangail highway); ISO 9001 / 14001 / 45001 (specify on Awards page after certificate check); tel +88 02 48958182-83.
- Facebook: facebook.com/epecsteelbuilding — add social link once current handle confirmed.

## Content findings — do NOT copy

- Template junk stats: "2.6x average growth, 98.6% satisfaction, 302M transactions, 287+ PROJCTS delivered" — meaningless/inflated; our verified OQ-7 numbers only.
- Real-estate template leftovers: "Explore Exclusive Properties in the Nashville areas", "Malfrey Signature", "Development Services" — unrelated template residue on their site.
- Testimonial quotes attributed to stock-photo people (Jasmine Juthi, Sumen Das, "Susan Barkley, buyer") — unverified; only publish with client confirmation.
- Founding-year conflicts across sources (2004 ours / 2005 / 2007 / 2014 theirs) — settle once under OQ-7; don't republish until confirmed.
- Duplicated team entries on epecinc (Atiqur ×2, Solaiman ×3 with "Front Desk") — template duplication, ignore.
