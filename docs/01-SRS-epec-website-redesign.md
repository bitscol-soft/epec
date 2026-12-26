# EPEC Website Redesign — Software Requirements Specification (SRS)

| Item | Detail |
|---|---|
| Project | Redesign of **epec.com.bd** — Environmental Protection Engineering & Consultants Ltd (EPEC) |
| Document | SRS + Website Features List, v1.0 — for client approval before UI design |
| Date | 2026-12-26 |
| Current site | `epec.com.bd` is down; last working copy is the staging mirror at **epec.appvaley.com** |
| Reference designs | **Al Muraqib** (bitscol-soft.github.io/al_muraqib_web/en) · **STI Builders** (stibuilders.com) |
| Existing codebase | This repository — Laravel 9.19 / PHP 8.0 / Blade + Bootstrap 5 + AdminLTE admin (see §3) |
| Status | **Draft for approval.** Open decisions are listed in §14 — UI design starts after Gate 1 (§02 Development Plan). |

---

## 1. Purpose and scope

### 1.1 Purpose
Specify *what* the redesigned EPEC website must do — pages, features, content, design direction, and quality bars — so that (a) the client can approve scope and budget, and (b) frontend/UI design in the next phase has an unambiguous brief.

### 1.2 In scope (Phase 1 — this redesign)
- Public **frontend** redesign of all existing page types (home, projects, project detail, gallery, contact, static/CMS pages, sister concerns) using the design language of the two reference sites.
- Reuse of the existing Laravel backend, database tables, and **AdminLTE admin panel** (all current CMS modules keep working; small additions only — §7.12).
- Project discovery rebuilt properly: shareable filtered URLs, working search (GET + pagination), improved project URLs (`/projects/{slug}`) with 301 redirects from old numeric URLs.
- A new **“Get a Quotation” (RFQ)** enquiry flow modelled on Al Muraqib, in addition to the existing contact form (scope decision OQ-3, §14).
- SEO, performance, accessibility and security fixes identified in the code audit (§3.3).
- Content migration from the old site (database + uploaded images) — see §9.

### 1.3 Out of scope (Phase 1)
- Online shop / checkout. EPEC Trading already has an external store (**steel-bazar.com**, linked as “Visit Ecommerce”); Phase 1 keeps that link only. (OQ-6)
- Admin panel *redesign* (AdminLTE stays; only new quotation inbox is added). (OQ-9)
- Bengali language version. The structure will be i18n-ready; BN is a Phase-2 decision. (OQ-2)
- Client portal, job applications, online payment, tender submission portal.
- Laravel/framework major upgrade (assessed as a separate decision, OQ-10).

---

## 2. Business understanding (from the old site)

- **Company:** Environmental Protection Engineering & Consultants Ltd — a steel-building and construction company founded in **2004**, Uttara, Dhaka. Motto: **“We Deliver.”**
- **Positioning:** Pre-engineered steel buildings (PEB), construction management, real estate, interior/design studio, and steel trading/e-commerce. Repeat clients ≈ 90% of business (old site claim — to be re-verified before republication, §14 OQ-7).
- **Footprint:** Head office — H.I. Naz Garden, Flat B1 & B3, House 5, Road 14B, Sector 4, Uttara, Dhaka-1230 · Factory 1 — Maderjani, Karatia, Tangail-1903 · Factory 2 — Rabna Bypass, Shibpur, Tangail Sadar, Tangail-1900.
- **Leadership (from old site):** Chairman — Mrs. Mahmuda Khatun Tamanna; Managing Director — Engr. S. M. Shahjaman Shameem; Directors — Engr. Md. Mahmudul Alam, Engr. Tahazzibul Munir; plus resident/dy. chief engineers. (Full list in §9.3.)
- **Audiences:** (1) industrial/factory owners & procurement teams needing steel buildings — primary; (2) developers, contractors and consultants — partner audience; (3) real-estate and interior/Design Studio customers; (4) sister-concern stakeholders; (5) prospective engineers/employees (no careers section today).

---

## 3. Existing system audit (this repository)

### 3.1 What exists and will be reused
| Layer | Current state |
|---|---|
| Backend | Laravel 9.19, PHP ^8.0.2, Sanctum, Breeze auth (login for `/admin`) |
| Frontend | Blade views (`resources/views/frontend/*`, 11 pages + header/footer/awards partials) on a Bootstrap 5 template (`assets/frontend/`), jQuery + Owl Carousel + WOW + Slick + Lightbox + FlexSlider |
| Admin | AdminLTE (`assets/backend/`) with CRUD for: sliders, services, projects (+gallery/video/banner), categories, phases, types, locations, pages, sister concerns, team, testimonials, clients, awards, gallery, sections, about-section, why-EPEC, contacts, settings, messages inbox, roles, users |
| Data | **28 Eloquent models**, 30 migrations (§10). Content is DB-driven via `Setting` key/value rows, `Section` rows, `Page` (by `parent`: about/service/factory/null), `SisterConcern`, polymorphic `Image`. |
| Nav | Driven by View Composers in `app/View/Composers/*` (pages, services, factories, sister concerns, phases/categories/locations/types mega-menu, settings, contacts) — **keep this pattern**. |
| SEO | `components/seo/seo.blade.php` (title/meta/OG/Twitter) + dynamic `sitemap.xml` from `SeoController` |
| Build | Vite 3 + Tailwind 3 + Alpine are installed (`package.json`) but the *public* frontend does **not** use them — it uses the Bootstrap template. Tailwind is therefore available for the redesign without new tooling. |

### 3.2 Public routes today
`/` home · `/page/{slug}` · `/sister-concern/{slug}` · `/gallery` · `/contact` (+`POST /contact/store`) · `/projects` · `POST /project/search` · `/category/{id}` · `/location/{id}` · `/projeect-phase/{id}` *(sic)* · `/project-type/{id}` · `/project-detail/{id}` · `/sitemap.xml` · admin under `/admin/*` behind auth.

### 3.3 Defects found in audit (to fix during redesign, not carry over)
1. **Critical:** unauthenticated `GET /migration` (runs migrations) and `GET /clear/cache` in `routes/web.php` — remove before launch.
2. Search is `POST`, non-shareable, unpaginated, and its `orWhere` chains are ungrouped (filter combinations leak). Location “search” re-runs the keyword logic on the title/address fields.
3. Project URLs are numeric (`/project-detail/33`) — weak for SEO/sharing. Typo route `/projeect-phase/{id}` is indexed.
4. `HomeController` calls `AboutSection::findOrFail(1)` and header/footer dereference `$setting->value` unguarded — any missing seed row crashes pages. Redesign must be null-safe with sensible fallbacks.
5. Contact flow mails a **hard-coded address** (`epecsteelbazar@gmail.com`) *before* saving the message, outside its try/catch; email field isn't validated as an email; no spam protection/throttle.
6. Frontend relies on jQuery + 6 slider/lightbox libraries and a 67 MB `assets/` tree; empty `alt` attributes; broken heading hierarchy; hero uses red text with black shadow. All replaced by the new design system (§11).
7. `public/uploads/` content is **not in this repo** — live images/DB exist only on the old server. Export is a critical-path task (§9.1, Plan Phase 0).

---

## 4. Reference-site analysis — concepts adopted

The redesign borrows *concepts and patterns*, not their content. Mapping:

### 4.1 From Al Muraqib (industrial manufacturer, en/)
| Concept | How EPEC adopts it |
|---|---|
| Hero with credential line (“ISO 9001 Certified · Since 2016”), dual CTA (“Get a Quotation” / “Browse Products”) and a compliance strip (ISO/DM/ESMA/Made in UAE) | Hero slider slides already carry title/subtitle/button in CMS; add a trust-chip strip under CTAs: *Since 2004 · ISO-certified* (verify) · *Steel buildings & construction* · *Tangail factories*. Primary CTA = **Get a Quotation**, secondary = **View Projects**. |
| Animated stats band (est. year, clients, projects, markets) | Stats strip after hero: Established 2004, Projects completed, Total area built (sq ft), Clients served — stored in `settings`/`sections`, values verified with client (OQ-7). No invented numbers. |
| Grouped catalogue cards with filter-by-group URLs (`/products/?group=…`) | Services as group cards on home; Projects listing filters become shareable query params (`/projects?phase=…&category=…`). |
| “Featured” spotlight cards with spec chips (capacity, height) + dual CTA (Details / Get Quote) | Featured Projects section: card shows photo, status badge, location, type, building size; CTAs *View project* + *Get a quote for similar work* (prefilled RFQ). |
| “Why us” 6-card grid + certifications row | Redesign of existing **Why EPEC** (keep 4 CMS items, add QHSE/repeat-client cards from About values) + Awards strip (§7.1). |
| Industries-we-serve + client-logo marquee (“Trusted by…”) | Clients marquee already exists in CMS (`Client` model) — restyled; industries line can footnote services. |
| **RFQ page**: “response within 1 working day”, confidentiality note, attach drawings/BOQ, CTA-prefilled product, form persisted in browser | New `/get-quotation` page (§7.10): prefill from any “Get Quote” button (`?service=`, `?project=`), optional drawing attachment, response-time promise (confirm SLA), stored to DB + emailed; admin inbox. |
| Clean sans typography, generous whitespace, sticky header with persistent CTA | New design system (§11). |

### 4.2 From STI Builders (real-estate developer)
| Concept | How EPEC adopts it |
|---|---|
| Editorial, plain-language headlines (“Quiet buildings. Loud attention to detail.”) and short trust paragraphs | Section voice: short, confident, evidence-led copy (“Steel buildings, delivered as promised.”). No lorem ipsum anywhere. |
| Project-first portfolio: filter by stage/suburb/budget/size; scannable spec chips on cards (beds · sft · units) | Project cards/filters: status (phase), type, location, size; result count + active-filter chips. |
| Rich project detail: status + verified badges, sticky action bar (Book a visit / Call), overview, **spec/structural table**, gallery, amenities/features grid, location context | Project detail (§7.6): spec table already exists in data (duration, dates, size, status, map) — presented STI-style, plus gallery/video tabs, facts sidebar, similar projects, and a sticky mobile CTA bar (Call / WhatsApp / Get Quotation). |
| “Book a visit” flow prefilled per project (`/booking?project=…`), call-the-desk secondary CTA | Adapted as **“Book a factory visit / Get quotation for this project”** prefilling the RFQ/contact form. |
| Land-sharing page for a secondary audience (land owners) | EPEC equivalent already exists as a service: **Real Estate / Design Studio** pages via CMS `Page` (parent=service). No separate build needed; IA keeps prominent service detail pages. |
| Testimonials with initial-avatars, named role + project; news/journal cards | Testimonials restyled (real quotes only — old seeded placeholder testimonials must **not** migrate, §9). News is Phase 2 (OQ-5) — STI pattern noted for later. |
| Amenities-as-standard icon grid | Reused as “Included in every EPEC steel building” checklist (fabrication, erection, QA/QHSE…) if client approves list (content task). |

### 4.3 Deliberately *not* copied
Al Muraqib’s static-site architecture (GitHub Pages, no CMS/admin, no behaviour beyond forms) and STI’s apartment-inventory model (units/pricing tables) do not fit EPEC: EPEC needs editable projects/services/pages, an enquiry inbox, and industrial (not residential) project data. **The Laravel + Blade stack stays** (§12).

---

## 5. Users and jobs

| Persona | Job on this site | Success = |
|---|---|---|
| Industrial client (factory owner, procurement, project in-charge) | Judge EPEC’s steel-building capability fast; find comparable completed projects; request a quotation | Opens *Projects*, filters to his industry/size, requests quote in < 3 clicks from project page |
| Developer / contractor / consultant partner | Verify credentials, factories, sister concerns, past clients | Finds awards, client logos, factory addresses quickly |
| Real-estate / interior customer (Design Studio) | See interior/real-estate services and examples | Lands on a service detail page with gallery, submits enquiry |
| Land owner / private individual | Understand Design Studio / construction-management offer | Reads service page, contacts office |
| EPEC admin (non-technical) | Add/edit projects, sliders, pages, read enquiries without a developer | Existing AdminLTE CRUD + new quotation inbox; no code edits |
| Search engines / referral traffic | Index projects (they are the SEO assets: “steel building company Bangladesh” etc.) | Clean slugs, sitemap, schema, fast pages |

---

## 6. Information architecture (proposed sitemap)

```
/                        Home
/about                   About EPEC  — CMS Page (parent=about) umbrella; sub-pages stay /page/{slug}
  (About sub-pages)      Profile · Mission/Vision/Values anchors · Message from MD · Leadership · Factories
/services  (on home)     Service detail pages stay /page/{slug} (parent=service):
                           EPEC Steel Building · Construction Management ·
                           EPEC Real Estate Ltd · EPEC Design Studio · Trading & E-Commerce
/projects                All projects + filters (phase/category/type/location/keyword/sort)
/projects/{slug}         Project detail  [301 from /project-detail/{id}]
/project/{...} filters   Legacy /category/{id} etc. → redirect to /projects?category={slug-or-id}
/gallery                 Photo + video gallery (filterable by project)
/sister-concerns         Listing anchor in nav → each concern keeps /sister-concern/{slug}
                          (Steel Bazar/trading, Progati Steel, … — from DB)
/contact                 Offices & factories, map, contact form
/get-quotation           NEW — RFQ form (prefillable)
/page/{slug}             All other CMS pages (factory pages etc.)
/sitemap.xml  /robots.txt
/admin/*                 (unchanged, auth) + Quotation inbox
```
Nav (desktop): **Home · About ▾ · Services ▾ · Projects ▾ (mega-menu: Phases / Categories / Locations / Types → filtered /projects) · Sister Concerns ▾ · Gallery · Contact** + persistent CTA button **Get a Quotation**; topbar keeps phone/email/socials + **Visit Ecommerce** (steel-bazar.com). Mobile: drawer menu with accordions, sticky bottom call/WhatsApp/quote bar on project pages.

---

## 7. Functional requirements

Priority: **M**ust (Phase 1 launch) / **S**hould (Phase 1 if budget allows) / **C**ould (Phase 2). IDs are traceable into the Development Plan.

### 7.1 Global shell
| ID | Requirement | Pri |
|---|---|---|
| FR-G1 | Header: topbar (phone-1, email(s), socials, ecommerce link from `settings`), logo (header-logo setting), composer-driven menus (About/Services/Factory pages, Projects mega-menu by phase/category/location/type, Sister Concerns, Gallery, Contact), **Get a Quotation** CTA. Sticky on scroll with compact state. | M |
| FR-G2 | Mobile drawer menu (accessible: focus trap, Esc, aria-expanded), accordion sub-menus, tel:/WhatsApp quick actions. | M |
| FR-G3 | Footer: footer logo, head-office address/phones/emails, mini-map (google-location setting), Services links, Quick Links (CMS pages + Gallery/Contact), socials, copyright setting, “Developed by BITSCOL” credit retained unless client says otherwise. | M |
| FR-G4 | Back-to-top, WhatsApp float (configurable), consistent active-nav highlighting, breadcrumb on inner pages. | S |
| FR-G5 | All settings/composer data null-safe with graceful fallbacks (no crashes on missing rows — fixes Audit #4). Phone/email links use `tel:`/`mailto:` with clean values. | M |
| FR-G6 | Single reusable per-page SEO block: title, description, keywords, canonical, OG (type/title/desc/image/url), Twitter `summary_large_image`, favicon from settings; JSON-LD `Organization` site-wide. | M |

### 7.2 Home
| ID | Requirement | Pri |
|---|---|---|
| FR-H1 | Hero slider from CMS `Slider` (image, title, sub-title, btn text/link, status): kicker/trust chips, primary CTA **Get a Quotation**, secondary **View Projects**; accessible slider (buttons, keyboard, pause-on-hover/focus, reduced-motion respect); slides linkable per CMS. | M |
| FR-H2 | Stats band with animated counters (values from settings, §10): *Established 2004*, projects completed, sq ft delivered, clients — labels editable in admin. | M |
| FR-H3 | About EPEC: image + tabbed **About / Mission / Vision / Values** from `AboutSection` (content exists on old site, §9.2), accessible tabs, “More about us” → About page(s). | M |
| FR-H4 | Services & Solutions grid from `Service` (+ section heading from `Section: service`): icon, name, detail expansion/link to its CMS service page. Five current services (§9.2). | M |
| FR-H5 | Awards & affiliations strip from `Award` (ISO etc.) — logo row, Al-Muraqib-style. | M |
| FR-H6 | Why EPEC from `WhyEPEC` + `Section: strength`: cards (Superior Architecture, Uncompromised Quality, Best Construction Materials, On-Time Delivery) with supporting copy. | M |
| FR-H7 | Featured/Tabbed projects by phase (Completed / Ongoing / Upcoming from `Phase`): project cards (banner, status badge, title, location, type/category, building size) + *See all projects*. Data via existing phase-grouping logic, fixed. | M |
| FR-H8 | Process strip (Planning & Design → Fabrication → Transportation & Erection → Delivery & Maintenance) — static/editorial, sourced from Steel Building service steps. | S |
| FR-H9 | Sister-concern spotlight cards (image, title, short line → `/sister-concern/{slug}`) — promotes what the old footer/nav buried. | S |
| FR-H10 | Message from MD (`Section: message-from-md`) + Team preview (`Team`, photo/name/designation → team anchor/page). Old home fetched teams but barely showed them; live old site shows a full “Team Behind the Success” — restore it. | M |
| FR-H11 | Testimonials carousel (`Testimonial`, real quotes only) beside **Valuable Clients** logo marquee/grid (`Client`). | M |
| FR-H12 | CTA band: “Start your project” — Get a Quotation / Call / WhatsApp / Book a factory visit. | M |

### 7.3 About & CMS pages (`/page/{slug}`, `/page` parents: about/service/factory)
| ID | Requirement | Pri |
|---|---|---|
| FR-P1 | Generic CMS page template: hero image + title + sub-title, rich body (existing TinyMCE HTML), related-links sidebar (sibling pages of same parent), CTA band. Used for About sub-pages, Service details, Factory pages. | M |
| FR-P2 | Service detail presentation: the Steel Building page structures its steps (Planning & Design · Fabrication · Transportation & Erection · Delivery & Maintenance); Design Studio page keeps its interior sub-list (Office/Home/Kitchen/Commercial/Factory decoration, furniture, MS stair, railing, grill, gate) as scannable list/gallery. Content from DB, not hard-coded. | M |
| FR-P3 | `/sister-concern/{slug}`: banner, image, address/phone/email/socials (DB fields), rich description, CTA. Plus nav/footer discoverability (FR-G1/H9). | M |

### 7.4 Projects listing & search
| ID | Requirement | Pri |
|---|---|---|
| FR-J1 | `/projects`: server-rendered grid (works without JS), filters **phase (=status: Completed/Ongoing/Upcoming), category, type, location, keyword** as GET query params (shareable/bookmarkable); selects/chips reflect active state; result count; clear-all. Replaces 4 separate filter routes + POST search. Legacy URLs 301 → filtered listing (§6). | M |
| FR-J2 | Sort (newest, size largest/smallest — S), pagination (24/page as today), empty-state with reset action, skeleton-free (SSR). | M |
| FR-J3 | Grid/list toggle (S) reusing card data; card = banner, status badge, title, address/location, type + category, building size, duration. Whole card clickable, keyboard accessible. | M/S |
| FR-J4 | Keyword search matches title/address/details (grouped `where` — fixes Audit #2); filters combine conjunctively. | M |

### 7.5 Project detail
| ID | Requirement | Pri |
|---|---|---|
| FR-D1 | `/projects/{slug}` (slug added, §10; old `/project-detail/{id}` 301s): breadcrumb, status + type badges, H1 title, address. | M |
| FR-D2 | Media: CMS slider images (`ProjectGallery type=slider`) as main gallery with thumbnails; **video** items embedded (existing `type=video`); photo gallery grid with lightbox (`type=gallery`). | M |
| FR-D3 | Facts/spec table: location/address, type, category, phase/status, duration, start date, completion date, building size (sq ft), construction status — STI-style labelled rows. | M |
| FR-D4 | Overview/rich details (`details` HTML), map embed (`location_map`), **Similar projects** (same type, existing logic), prev/next or back-to-list. | M |
| FR-D5 | Conversion bar: sticky top/bottom actions — **Get a Quotation** (prefilled `?project={slug}`), **Call**, **WhatsApp**; share links (copy link / Facebook / LinkedIn — S). | M |
| FR-D6 | Per-project SEO (title/description from project, OG image = banner). | M |

### 7.6 Gallery
| ID | Requirement | Pri |
|---|---|---|
| FR-Y1 | `/gallery`: tabs Photos / Videos; photos combine curated `Gallery` (status on) + project gallery images; filter by project (S); lightbox; lazy-loaded thumbnails; video embeds. | M |

### 7.7 Team, testimonials, clients, awards (admin-managed, §7.12)
| ID | Requirement | Pri |
|---|---|---|
| FR-T1 | Leadership/team presentation on About (and home preview FR-H10): photo, name, designation (socials/phone in DB are admin-only unless client wants public icons — default: not displayed). Order by role. | M |
| FR-T2 | Testimonials & client logos (FR-H11) and awards (FR-H5) render from DB with empty-state suppression (no “No Data Found” text ever visible publicly). | M |

### 7.8 Contact
| ID | Requirement | Pri |
|---|---|---|
| FR-C1 | `/contact`: cards per `Contact` row (Head Office / Factory 1 / Factory 2: `contact_of`, address, email, phone, QR/image), Google Map embed (setting), office hours if provided. | M |
| FR-C2 | Contact form (existing fields name/email/phone/message): proper validation (email format), saves to `messages`, emails the **configured** notification address(es) (setting, not hard-coded), success/error toast (no `alert()`), honeypot + throttle. Admin reads in Messages inbox (mark read/important already exists). | M |

### 7.9 Get a Quotation (RFQ) — new, Al-Muraqib pattern
| ID | Requirement | Pri |
|---|---|---|
| FR-Q1 | `/get-quotation` form: full name\*, company, email\*, phone/WhatsApp\*, service needed (select from `Service`), related project (prefilled/hidden from `?project=`), project location, approx. size/scope, message, **optional attachment** (drawing/BOQ/sketch: pdf/jpg/dwg/zip, size-capped, virus-safe handling, stored outside public webroot). Consent checkbox. | M* (*pending OQ-3) |
| FR-Q2 | Trust line (confirm wording with client): “Response within 1 working day · Drawings kept confidential.” Persist draft in browser (localStorage) — S. | M/S |
| FR-Q3 | Backend: new `quotations` table + admin inbox (list/show/delete, read/important like messages or unified inbox — Plan decides), notification email to configured sales address, spam protection, success page/state with reference note. Every “Get Quote” CTA site-wide deep-links here prefilled (`?service=`, `?project=`). | M* |

### 7.10 Search
Site-wide keyword search = FR-J4 (project search). No separate results page needed beyond `/projects?keyword=` (replaces old `frontend.search` view). Header search icon optional (C).

### 7.11 Admin / CMS (keep, extend minimally)
| ID | Requirement | Pri |
|---|---|---|
| FR-A1 | All existing AdminLTE CRUD modules remain functional against the same tables: sliders, services, projects+media, taxonomies (category/phase/type/location), pages, sister concerns, team, testimonials, clients, awards, gallery, sections, about-section, why-EPEC, contacts, settings, messages, users/roles. | M |
| FR-A2 | Additions: Quotations inbox (FR-Q3); **Stats** settings (FR-H2); project **slug** auto-generated from title (editable); image `alt` on upload (S); setting for notification email(s) + WhatsApp number replacing hard-coded `epecsteelbazar@gmail.com` (Audit #5). | M |
| FR-A3 | No public self-registration: `/register` route exists from Breeze — disable/protect in launch hardening (Plan Phase 3). | M |

### 7.12 SEO & discoverability
| ID | Requirement | Pri |
|---|---|---|
| FR-S1 | Clean heading hierarchy (one H1/page), descriptive link text, image alt from DB/editor, filename hygiene on new uploads. | M |
| FR-S2 | `sitemap.xml` regenerated including **project slugs**, pages, sister concerns, gallery/contact/quotation; linked in `robots.txt`; canonical URLs; 301 map for every legacy URL pattern (incl. `/projeect-phase/*`). | M |
| FR-S3 | Schema.org JSON-LD: `Organization`/`LocalBusiness` (HQ + factories), `WebSite`; project pages `CreativeWork`/`Article`-style facts optional (S). | M/S |
| FR-S4 | Preserve Google equity: submit new sitemap in Search Console post-launch; keep domain `epec.com.bd`. | M |

---

## 8. Non-functional requirements

| Area | Requirement |
|---|---|
| Performance | Mobile-first; LCP < 2.5 s, CLS < 0.1, INP < 200 ms on mid-range Android/4G (Lighthouse, median of runs). No jQuery on public pages; images responsive WebP (`srcset`, width/height attrs, lazy below fold, eager hero); CSS/JS via Vite build, hashed, `< 150 KB` JS initial. Client-logo/hero images compressed (no multi-MB JPEGs). |
| Responsive | 360 px → 1920 px; touch targets ≥ 44 px; project filters collapse to drawer/sheet on mobile; sticky CTA bar instead of horizontal scroll. |
| Accessibility | WCAG 2.1 AA target: contrast (navy `#0E2E50`/orange `#F15A25` checked on white), visible focus, labelled controls, keyboard-operable menus/sliders/tabs, `prefers-reduced-motion` disables animation, alt text strategy (FR-S1). |
| Browser/device | Last 2 versions Chrome/Edge/Firefox/Safari + Android WebView; graceful degradation (listings/forms work with JS off). |
| Security | Remove Audit #1 routes; CSRF everywhere (existing); throttled + honeypotted forms; upload allowlist; headers via server config; secrets in `.env` only; admin behind auth; disable open registration. |
| Compatibility | Existing data (MySQL, same tables) must keep working — no destructive schema change; additions are additive (§10). |
| Maintainability | Blade components for cards/sections; frontend assets only via Vite (`resources/css`, `resources/js`); legacy `assets/frontend` template retired after cutover (kept in repo until launch rollback window closes). |
| Analytics | GA4/Search Console tags via settings-driven snippet (placeholders until client provides IDs). |
| i18n-readiness | All UI strings in Blade/lang files; URL-safe structure; BN (`/bn/`) possible Phase 2 without redesign (OQ-2). |

---

## 9. Content inventory & migration

### 9.1 Critical path — source data
This repo contains **code + seeders only (placeholder/fake content); no `public/uploads/`**. Before design sign-off we must export from the old server (epec.appvaley.com host):
1. Full database dump (projects, pages, settings, sections, team, clients…) — *the* source of truth, superseding seeders.
2. `uploads/` tree (project banners/galleries, sliders, team photos, logos, awards, clients).
3. Confirmation of current `settings` values (logos, phones, emails, socials, map embed, copyright text) and which is the correct notification/sales email.
Fallback if export is impossible: re-enter priorities manually (home sliders, ~10 featured projects, services) — slower, and old project gallery/video would be lost. **Phase 0 in the Development Plan.**

### 9.2 Copy that exists (verified on the live old site — reuse after proofread)
- About text (est. 2004, Uttara, “repeat customers 90%”), Mission (“To safely deliver any project, any time, in any environment…”), Vision (“country’s Contractor and Employer of Choice… ‘We Deliver’”), Values list (QHSE commitment, trust/respect, transparency, risk awareness, integrity, financial responsibility).
- Services & sub-items: **Steel Building** (Planning & Design · Fabrication · Transportation & Erection · Delivery & Maintenance) · **Construction Management** (…) · **EPEC Real Estate Ltd** (…) · **EPEC Design Studio** (Interior: office/home/kitchen/commercial/factory decoration, wooden & MS furniture, MS stair, railing, grill, gate; + drawings/animation, construction, handover, maintenance) · **Trading with E-Commerce** (durable products, standard quality, easy transfer, safe delivery).
- Why EPEC: Superior Architecture · Uncompromised Quality · Best Construction Materials · On-Time Delivery.
- Offices/factories as §2. Clients incl. Orion Group, Pragati Group, N.S. Footwear, Raj Construction, Euro Jeans, A K Khan Group, EON Group, Avesta… Awards: ISO + others (logos in DB).

### 9.3 People (from live site — verify titles/photos)
Chairman: Mrs. Mahmuda Khatun Tamanna · MD: Engr. S. M. Shahjaman Shameem · Directors: Engr. Md. Mahmudul Alam, Engr. Tahazzibul Munir · Dy. Chief Engineer: Engr. Rakibul Islam · Resident Engineers: Engr. Atiqur Rahman, Engr. Kamal Hossain, Engr. Md. Atiqur Rahman Parvez (+ more in DB).

### 9.4 Content that must **not** migrate as-is
Seeded placeholder testimonials (“Tempor stet labore…”), fake factory projects from seeders/factories, and any unverified numeric claims (project counts, sq ft totals, “90% repeat”, ISO scope) — client to confirm or replace in Phase 0 content audit. New photography needed: hero(factory steel erection), factory interiors (Tangail 1 & 2), MD/chairman portraits if stale — shot list in Plan.

### 9.5 Example projects on old site (for card/slug migration QA)
AK Khan Power Plant (Chittagong, Commercial, 15,000 sqft, Completed) · AK Khan Bamboo Furniture (60,000 sqft) · AKK Pen-Fabric Unit 01/02 (115,000 / 120,000 sqft) · Aramit Thai Aluminium Industry (Gazipur, 300,000 sqft, Upcoming) · Avesta Aluminium (Narayanganj, 65,000 sqft, Ongoing) · Bangladesh Auto Industries (Mirsharai EZ, 232,000 / 323,000 sqft, Ongoing). *Illustrative — final list from DB export.*

---

## 10. Data model — reuse & additions

**Reuse as-is:** `users, roles, settings, sliders(+images), services, sections, about_sections, why_e_p_e_c_s, teams(+images), testimonials(+images), clients, awards, galleries(+images), contacts, messages, pages(+images), sister_concerns(+images), categories, locations, phases, types, projects, project_galleries, images (polymorphic)`.

**Additive changes only:**
| Change | Why |
|---|---|
| `projects.slug` (unique, indexed) + route-model binding | FR-D1/FR-S2 clean URLs; 301 from numeric |
| `quotations` table (+ optional attachment path) | FR-Q3 |
| New `settings` keys: `notification-email(s)`, `whatsapp-number`, stats (`stat-projects`, `stat-area`, `stat-clients`), `ga4-id` (optional) | FR-H2/FR-Q3/Audit #5 |
| Optional `images.alt` | FR-S1/S3 (S) |

No table drops/renames. Admin CRUD untouched except the two screens above.

---

## 11. Design direction (to be detailed in UI phase)

**Brand assets already present:** navy `#0E2E50`, steel blue `#1966B2`/`#1F94D2`, safety orange `#F15A25`, logo files in `assets/frontend/img/` + settings. The redesign **evolves** this palette (orange restricted to CTAs/accents/badges for contrast), replacing the blue-on-white Bootstrap template feel.

- **Typography:** industrial grotesque display (e.g. *Archivo* / *Barlow Condensed* for headings) + highly legible sans body (*Inter* — already loaded on old site; Heebo retired). Tight, confident scale; STI-style short editorial headings, Al-Muraqib-style specimen-clean labels/eyebrow text.
- **Motivation from references:** big imagery first (full-bleed hero, project photography), specimen/spec-table treatment, restrained motion (reveal-on-scroll, counters, marquee) via IntersectionObserver — *no* jQuery/WOW/Owl.
- **Components (Blade):** topbar, sticky header + mega-menu, mobile drawer, hero slider, stats counter, section heading (eyebrow/title/lead pattern), service card, why-card, project card, filter bar, spec table, gallery/lightbox, testimonial, client marquee, CTA band, office card, forms (contact/RFQ), footer, sticky mobile CTA bar.
- Full token/component/page specs are the **next deliverable** (UI phase, Plan §3) — this SRS freezes *requirements*, not pixels.

---

## 12. Technology decision

**Keep Laravel 9 + Blade + MySQL; build the new frontend with the already-installed Vite 3 / Tailwind 3 / Alpine stack.** Rationale: the CMS, admin, enquiry inbox, sitemap and all content tables already exist and work; both references are presentation references, not platforms (Al Muraqib is a static GitHub-Pages site with no admin — unsuitable for editable projects/pages/RFQ inbox; STI is a different domain model). A static/SPA rebuild is costed as an alternative in the Plan (§7) only so the client can consciously reject it. Framework upgrade (Laravel 9 → current) is flagged OQ-10 as a parallel/separate decision.

---

## 13. Assumptions, constraints, risks

**Assumptions:** old-server DB + uploads exportable (P0); domain `epec.com.bd` + hosting control retained by client/BITSCOL; English-first launch; steel-bazar.com stays the shop; mail via existing SMTP (deliverability to verify).
**Constraints:** shared-hosting friendliness (no Node at runtime on server — Vite build is pre-built artifacts); keep AdminLTE (no admin redesign budget in Phase 1).
**Key risks:** missing uploads/DB (§9.1) · unverified claims/photos needing reshoot · mail deliverability for RFQ notifications · scope creep (news/careers/shop) · old-URL equity if redirect map is skipped.

---

## 14. Open decisions (OQ) — needed at Gate 1

| # | Decision | Recommendation in this SRS |
|---|---|---|
| OQ-1 | Stack: keep Laravel (this repo) vs rebuild static/SPA like references | **Keep Laravel** (§12) |
| OQ-2 | Languages at launch: EN only vs EN+BN | EN launch, BN-ready structure |
| OQ-3 | Add RFQ “Get a Quotation” with drawing upload, or keep simple contact form only? | **Add RFQ** (FR-Q) — core Al-Muraqib conversion pattern |
| OQ-4 | Keep 4 project taxonomies (Phase/Category/Type/Location) as filters? | Yes — data already structured that way; UI simplifies to chips |
| OQ-5 | News/Journal and/or Careers in Phase 1? | No — Phase 2 (needs editorial process); structure noted |
| OQ-6 | E-commerce: external steel-bazar.com link only? | Yes, Phase 1 |
| OQ-7 | Confirm publishable stats/claims (projects count, sq ft, clients, 90% repeat, ISO scope, response SLA) | Client supplies verified numbers in Phase 0; nothing invented |
| OQ-8 | Keep current logo, or refresh? | Keep for Phase 1 (design around it) unless client commissions logo work |
| OQ-9 | Admin redesign in scope? | No (Phase 1 frontend only + quotation inbox) |
| OQ-10 | Upgrade Laravel 9 → current LTS now, or later? | Decide at Gate 1; site can launch on 9, upgrade as follow-up project |

**Gate 1 decisions recorded 2026-12-26:** OQ-1 ✅ Keep Laravel (no static/SPA rebuild, no forced upgrade first) · OQ-3 ✅ Add RFQ “Get a Quotation” in Phase 1 · OQ-2 ✅ English only at launch (BN-ready structure) · OQ-5/OQ-9 ✅ Phase 1 is frontend-only (news/admin redesign → Phase 2). OQ-4 (keep 4 project taxonomies), OQ-6 (external steel-bazar.com shop link) and OQ-8 (keep logo) proceed per recommendations above unless amended; OQ-7 (verified stats/claims) and OQ-10 (Laravel upgrade timing) remain for the Phase 0 content audit.

## 15. Acceptance criteria (summary — detailed QA in Plan)
All M-requirements demonstrated on staging; filters/search shareable & correct against migrated data; every legacy URL redirects; RFQ/contact deliver DB record + email; Lighthouse budgets (§8) met on home/projects/detail; keyboard-only journey completable; admin CRUD regression-passed; sitemap submitted with zero broken links in a full crawl.
