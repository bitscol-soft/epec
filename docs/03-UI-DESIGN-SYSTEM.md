# EPEC UI Design System — Gate 2 Prototype Notes

| Item | Detail |
|---|---|
| Companion to | `01-SRS-…` (FR-H1…H12 homepage) · `02-DEVELOPMENT-PLAN-…` Phase 1 |
| Prototype | **`prototype/index.html`** (+ `assets/style.css`, `assets/app.js`) — open via the live preview or any static server |
| Status | **For client review (Gate 2).** Approve/amend this homepage before inner-template design (Gate 3) and before any Blade build. |

## 1. Design tokens (single source — ported to Tailwind in Phase 3)

| Token | Value | Use |
|---|---|---|
| `--navy` / `--navy-2` | `#0E2E50` / `#0A2138` | Headings, header/footer, dark sections (existing EPEC brand navy) |
| `--steel` / `--steel-2` | `#1966B2` / `#1F94D2` | Links, secondary accents, “Completed” badge, focus ring |
| `--cta` / `--cta-dark` | `#F15A25` / `#D9481B` | Primary CTA buttons, eyebrows, badges, active states (never small body text) |
| `--ink` / `--body` / `--muted` | `#131B24` / `#42536A` / `#71839B` | Text hierarchy |
| `--paper` / `--line` | `#F5F7FA` / `#DFE6EE` | Alt section background, borders |
| Display font | **Archivo** 600–900, uppercase headings | Industrial, confident (Al-Muraqib cleanliness + construction gravity) |
| Body font | **Inter** 400–700 | Legibility (already used on old site) |
| Shape | Radius 14 px cards / 9 px small, pill buttons, soft navy shadows | Modern B2B, not sharp-corner legacy template |
| Motion | Reveal-on-scroll, counters, slider crossfade; `prefers-reduced-motion` disables all | Subtle, credible |

Breakpoints: `>1150` full nav + mega-menu · `≤1150` glass drawer menu · `≤820` single-column sections, stats 2×2 · `≤600` stacked cards, 3-col client logos. Sticky mobile bottom bar (Call / WhatsApp / Get Quotation) appears `≤820px` — the STI “sticky action” pattern adapted for EPEC.

**Menu bar (redesigned pass):** Desktop — Projects mega-menu (v2): a centred 940 px glass panel anchored to the header bar — left **featured-project visual** (photo, gradient scrim, glass CTA pill), right 4 taxonomy columns (Phase/Category/Location/Type) with orange-accent headings and slide-in arrow links, over a gradient footer strip with phone + pill CTA; width-capped (`100vw − 40px`) and simplified (no featured panel) at 1151–1240 px so it can never overflow. Nav links get an animated steel→orange underline; links tighten at 1151–1320 px. Drawer Projects accordion uses **filter chips** (segmented Phase row, wrapping Category/Location/Type pills, “See All Projects”) instead of a long link stack. Tablet/mobile (≤1150 px) — desktop nav and header CTA are replaced by a **slide-in glass drawer** (right, `min(88vw,384px)`, blurred backdrop overlay, body scroll-lock): logo + close button, **accordion** sections for About/Services/Projects/Sister Concerns (one open at a time; Projects expands into Phase/Category/Location/Type groups), plain Gallery/Contact links, and a footer with full-width **Get a Quotation**, Call/WhatsApp row, ecommerce link and contact note. Behaviour: Esc/overlay/X/link-tap closes, focus moves to Close on open and returns to the burger on close, auto-closes past 1150 px, burger rotates 90° as an open-state cue. Small-screen economy: theme toggle becomes icon-only ≤640 px, logo sub-line drops ≤420 px, topbar email hides ≤560 px. Phase 3 port: same markup from View-Composer data; drawer/accordion as one Alpine component.

## 2. Homepage sections (as prototyped, FR mapping)

1. **Topbar** (FR-G1) — phone/email/socials + orange *Visit Ecommerce* (steel-bazar.com).
2. **Sticky header** — logo lockup *(placeholder “E” mark; real `header-logo` from settings in Phase 3)*, composer-style menus, Projects **mega-menu** (Phase/Category/Location/Type), persistent **Get a Quotation** CTA.
3. **Hero slider** (FR-H1) — CMS-shaped slides, trust chips, dual CTA, arrows/dots/counter, auto-advance pauses on hover.
4. **Stats band** (FR-H2) — 2004 · 22+ years · 90% repeat clients* · 3 locations. *Old-site claims — **verify (OQ-7)**.
5. **About tabs** (FR-H3) — About/Mission/Vision/Values with real old-site copy.
6. **Services grid** (FR-H4) — 5 units with real sub-items + a “Not sure?” CTA card (Al-Muraqib group-card pattern).
7. **Awards strip** (FR-H5) — real award logos from old uploads.
8. **Why EPEC** (FR-H6) — dark section, 4 strength cards.
9. **Projects by phase** (FR-H7) — working phase filter; 8 real projects (photo, location, category, sq ft); “Get Quote for Similar Work” per card (RFQ prefill pattern, FR-Q3); final card → full portfolio.
10. **Process strip** (FR-H8) — Planning → Fabrication → Transport/Erection → Delivery.
11. **Leadership** (FR-H10) — MD message + Chairman/Directors/Resident Engineer cards (real photos/names). *MD quote wording is placeholder pending EPEC approval.*
12. **Testimonials + Clients** (FR-H11) — rotating quotes *(placeholder copy — must be replaced with verified testimonials)* beside client logo grid (Orion, Pragati, AK Khan, EON, N.S. Footwear, Euro Jeans, Raj Construction, Avesta).
13. **CTA band** (FR-H12) — RFQ promise line (“response within 1 working day · drawings confidential” — *confirm SLA, OQ-3/OQ-7*) + Call/WhatsApp.
14. **Footer** (FR-G3) — services, quick links, HQ contact block, BITSCOL credit.

## 3. Prototype honesty notes
- Photos/logos are **hot-linked from epec.appvaley.com** for review fidelity only; Phase 3/5 migrates them into `public/uploads` (optimised WebP + alt text). If a photo fails to load, layout still holds (fixed aspect ratios).
- Buttons/links are anchors within the prototype; inner pages (projects list/detail, gallery, contact, RFQ, CMS pages) are **Gate 3**, not faked here.
- All copy is real EPEC copy except items marked *verify/placeholder* above.

## 4. Blade component mapping (Phase 3)
`topbar/header/mega-menu → frontend.partials.header` · `hero-slider/stats/about-tabs/services/awards/why/projects/process/leadership/testimonials/clients/cta → components.frontend.*` sections inside `frontend/home.blade.php` · tokens → `tailwind.config.js` theme + `resources/css/app.css` · JS behaviours (slider/tabs/filter/counters/reveal) → Alpine + small vanilla modules in `resources/js/app.js`; no jQuery.

## 5. Gate 2 — client feedback checklist
1. Overall feel: industrial-premium navy/orange right for EPEC? Any brand colour/font objection?
2. Hero headline direction (“Steel buildings. Delivered as promised.”) and slide photos acceptable?
3. Section order/completeness — anything to add, remove, or promote (e.g. Sister Concerns, Gallery)?
4. Stats & 90% claim publishable? MD quote + testimonial replacements to supply (Phase 0/OQ-7).
5. Mobile sticky bar + “Get Quote for Similar Work” per project — approved conversion pattern?

On approval → Gate 3 inner templates (projects list/detail, RFQ, contact, gallery, CMS page), then Phase 3–4 build.

## 6. Gate 3 — Inner templates (built 2026-12-26)

Static prototypes in `prototype/` (generated by `_build_inner.py`, which reuses the homepage header/footer/drawer verbatim — re-run it after any header/footer change):

| Prototype | Template covers | Key behaviours (tested) |
|---|---|---|
| `projects.html` | Projects listing (FR-J) | Glass filter card (keyword/phase/category/type/location) with active-filter chips, live result count, grid/list toggle, sort by size, empty state + reset; shareable-URL design (GET params in build) |
| `project-detail.html` | Project detail (FR-D) | Thumbnail gallery swap, Overview spec table / Details / Gallery & Video tabs, photo grid, video card, map embed, sticky CTA sidebar (prefilled RFQ + Call/WhatsApp + share), key-facts card, similar projects, prev/next |
| `gallery.html` | Gallery (FR-Y) | Photo/Video tabs, filter-by-project chips, wide-tile grid, full lightbox (prev/next, counter, Esc, keyboard arrows) |
| `page.html` | CMS pages (FR-P) | Generic `/page/{slug}` template: hero + doc body (numbered process steps, checklist, media strip) + services sidebar + dark CTA card — used for About/Service/Factory pages |
| `sister-concern.html` | Sister concerns (FR-P3) | Banner, intro, capabilities, contact-facts sidebar, sibling-concern links |
| `contact.html` | Contact (FR-C) | 3 office/factory cards (real data), map embed, validated message form with success state |
| `get-quotation.html` | RFQ (FR-Q) | Trust chips, prefill via `?service=&project=`, attachment picker with file list, consent, **localStorage draft autosave/restore**, success panel with generated reference; prototype submits locally — build wires to `quotations` table + admin inbox + sales email |
| `404.html` | Not-found | Glass card, gradient 404, recovery links |

All inner pages inherit the glass system, light/dark themes (incl. form controls), near-solid menu, drawer and mobile sticky bar from the homepage tokens. Homepage nav/CTAs now point at these pages. **Next: Gate 3 client review → Phase 3 Blade/Tailwind build** (routes per SRS §6; project cards/filters server-rendered from DB).

### Phase 3 build — status (2026-12-26)
The approved design is now built into the Laravel app (prototype kept in `prototype/` as reference only):
- **Assets:** design tokens → `tailwind.config.js` (navy/steel/cta, Archivo/Inter); prototype CSS/JS ported to `resources/css/frontend.css` + `resources/js/frontend.js`, added to `vite.config.js` inputs. `npm ci && npm run build` verified ✅ (frontend.css ≈57 KB, frontend.js ≈11 KB compiled).
- **Views:** new `layouts/frontend.blade.php`, header (mega-menu computed from taxonomies + featured project, drawer, theme toggle), footer, awards; rebuilt `home`, `projects`, `project-detail`, `gallery`, `contact`, `page`, `sister-concern` + new `get-quotation` — all data-driven via existing controllers/View Composers, null-safe settings.
- **Backend (Phase 4 basics):** project `slug` (auto-generated + migration backfill, `/projects/{slug}`, legacy `/project-detail/{id}` & all filter routes 301-redirect); unified GET `/projects` filters (keyword/category/phase/type/location/sort + pagination); `quotations` table/model + RFQ store (attachment on `local` disk, sales notification from `notification-email` setting, throttled) + admin Quotations inbox (list/show/download/delete, sidebar link); contact form saves before mailing with configured recipient; SEO component hardened (+canonical/OG/JSON-LD) and sitemap now uses slugs; **security:** unauthenticated `/migration` & `/clear/cache` routes removed, public `/register` disabled.
- **Not yet run-verified:** this sandbox has no PHP/`vendor`, so Artisan/Blade rendering could not be executed here. On the server/dev machine run: `composer install` → `php artisan migrate` (adds slug + quotations, backfills) → `npm ci && npm run build` → set settings `notification-email`, `whatsapp-number`, `ecommerce-url` in admin → smoke-test home/projects/RFQ/contact. Deferred polish: video pagination on gallery, settings-driven stats, image WebP pipeline (Phase 5).

## 7. Glassmorphism & themes (added pass, 2026-12-26)

**Glass system** — components sit on translucent, blurred surfaces (`backdrop-filter: blur(14–20px) saturate(150%+)`, 1 px light border, inner top highlight + soft navy shadow), floating over a fixed ambient gradient field (steel-blue / safety-orange radial washes) and per-section colour blobs. Applied to: sticky header & dropdowns/mega-menu, theme toggle, hero content panel + trust chips + slider controls, stats tiles, service/project/person/testimonial/client cards, Why-EPEC cards, CTA, mobile bar, footer gradient hairline. Fallback: every glass surface keeps ≥60 % opacity fill, so it stays legible where `backdrop-filter` is unsupported. Buttons get a one-time sheen sweep on hover; a subtle **blueprint grid** motif (engineering drawing lines) textures the Process and Why-EPEC sections.

**Light/dark themes** — semantic tokens switch under `html[data-theme="dark"]` (page background `#081426`, panels deep navy `#0D1E35`, text `#EEF4FB/#B2C5DC`, glass darkens to `rgba(22,43,69,.52)` with bright edges). Header contains a **Dark/Light toggle** (sun/moon, `aria-pressed`): choice persists in `localStorage` (`epec-theme`), first visit follows the OS `prefers-color-scheme`, and an inline pre-paint script prevents flash-of-wrong-theme. Switching animates colours (≈350 ms). Hero, Why-EPEC, CTA and footer stay dark in both themes (brand anchors); client/award logos keep soft-light tiles in dark mode so marks stay readable. Phase 3 port: tokens → Tailwind `dark:` classes / CSS variables in `resources/css/app.css`, toggle → tiny Alpine/`localStorage` module — same behaviour, no FOUC.
