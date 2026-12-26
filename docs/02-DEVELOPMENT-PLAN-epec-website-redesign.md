# EPEC Website Redesign — Detailed Development Plan

| Item | Detail |
|---|---|
| Companion to | `docs/01-SRS-epec-website-redesign.md` (requirements FR-*/OQ-*) |
| Date / version | 2026-12-26 · v1.0 (for Gate-1 approval, together with the SRS) |
| Flow agreed with client | **① SRS + this plan → ② Frontend/UI design → ③ Development → ④ Launch.** No UI pixels before Gate 1; no full build before homepage design approval (Gate 2). |
| Effort convention | Person-days for **one full-stack developer + designer review**; ranges reflect content/image readiness. Calendar time depends on client feedback speed (content approval is usually the long pole). |

---

## 1. Roadmap at a glance

```
Phase 0  Discovery, data export & content audit      (Gate 0: content frozen)
Phase 1  UI/UX design system + homepage prototype    (Gate 2: homepage approved)
Phase 2  UI design — all inner page templates        (Gate 3: full UI approved)
Phase 3  Frontend build (Blade + Tailwind/Vite)      ┐
Phase 4  Backend changes (slugs, RFQ, search, fixes) ├→ staging
Phase 5  Content migration, SEO, QA                  (Gate 4: launch approval)
Phase 6  Launch on epec.com.bd + post-launch watch
```

Indicative total: **38–56 person-days** (≈ 8–11 elapsed weeks with normal review cycles; Phase 1–2 design can overlap Phase 0 once tokens are set).

| Phase | Deliverable | Est. |
|---|---|---|
| 0 Discovery & content | DB/uploads export verified · content audit sheet (claims to confirm, OQ-7) · photo/data gap list | 3–5 d |
| 1 Design system + home | Tokens, component library, clickable/static homepage (all sections) on real migrated content | 6–9 d |
| 2 Inner templates | Projects list/filter, project detail, gallery, page/service, sister concern, contact, RFQ, 404 | 6–8 d |
| 3 Frontend build | All Blade views + Tailwind/Alpine assets replacing Bootstrap/jQuery frontend | 8–12 d |
| 4 Backend | Slugs+redirects, GET search/filters, quotations+inbox, settings keys, security hardening, sitemap v2 | 5–8 d |
| 5 Migration/QA/SEO | Data import to staging, image optimisation pass, a11y/SEO/perf QA, crawl test | 4–6 d |
| 6 Launch | Cutover, redirect & mail verification, Search Console, rollback window | 2–3 d |

---

## 2. Phase 0 — Discovery, export & content audit (do first, blocks everything)

| # | Task | Output |
|---|---|---|
| 0.1 | Export from old server: **database dump + `uploads/` tree**; store outside this repo (release archive). Verify row counts per table (projects, pages, team…) | `backup-epec-YYYYMMDD.sql/.zip` + restore check |
| 0.2 | Spin local/staging Laravel from this repo, import dump, confirm every CMS value renders on the *old* frontend (baseline) | Working staging of current site |
| 0.3 | Content audit with client: confirm/replace every §9.4 item (stats, 90% claim, ISO scope, testimonials, response-time SLA for RFQ, notification email, founders/MD message, factory photos) | Signed content sheet answering OQ-7 |
| 0.4 | Photo shot-list (hero steel erection, factory lines Tangail 1/2, office/HQ, MD portrait, Design Studio interiors) — shoot or select from uploads | Asset folder, optimised |
| 0.5 | Gate 1 decisions (SRS §14 OQs 1–10) recorded; hosting/domain/mail access confirmed | Decision log in this doc |

**Exit criteria:** staging runs old site on real data; content gaps owned by named person with dates.

---

## 3. Phase 1–2 — Frontend / UI design plan (the immediate next step after SRS approval)

### 3.1 Design system (from SRS §11)
- **Tokens:** colours (navy `#0E2E50` primary-dark, steel blue `#1966B2`, CTA orange `#F15A25` — orange on white fails AA for small text, so orange = large/bold/buttons with white text checked ≥ 4.5:1, neutrals `#F4F6F8/#1A1A1A`), type scale (display Archivo/Barlow Condensed 700; body Inter 400/500/600), spacing 8-pt, radius/shadow scale, breakpoints `360 / 768 / 1024 / 1280 / 1440`.
- **Component inventory (Blade components in `resources/views/components/frontend/`):** `topbar`, `header` (+mega-menu), `mobile-drawer`, `hero-slider`, `stats-band`, `section-heading`, `about-tabs`, `service-card`, `why-card`, `award-strip`, `project-card`, `project-filters`, `spec-table`, `media-gallery` (slider+lightbox+video), `office-card`, `testimonial-card`, `client-marquee`, `cta-band`, `sticky-cta-bar`, `form-input`, `breadcrumb`, `pagination`, `seo-meta`.
- **Motion rules:** subtle reveal + counters + marquee only; IntersectionObserver; `prefers-reduced-motion` respected; slider auto-pauses. No parallax/gimmicks (B2B credibility).

### 3.2 Homepage prototype (Gate 2 — approve this before building the rest)
Wireframe-to-high-fidelity in section order (SRS FR-H1…H12): Topbar → sticky header → hero slider + trust chips → stats band → About tabs → Services grid → Awards strip → Why EPEC → Featured projects by phase tabs → Process strip → Sister concerns → MD message + leadership preview → Testimonials + clients → CTA band → Footer. Built on **real exported content** (Phase 0), desktop + mobile frames, presented as a browsable prototype (static HTML preview in this repo's staging or Figma link — designer's choice, client clicks through).

### 3.3 Inner templates (Gate 3)
`projects` (filter bar incl. mobile sheet, grid/list, chips, empty state) · `project-detail` (media left, facts + CTA card right, spec table, tabs Overview/Details/Gallery, map, similar) · `gallery` (photo/video tabs) · `page` (CMS hero + body + sibling sidebar) · `sister-concern` · `contact` (office cards + map + form) · `get-quotation` (Al-Muraqib pattern: trust lines, prefill, attachment, progress-free single form) · `404`/empty states.

**Exit criteria:** client walks every template on mobile + desktop, copy lengths tested against real DB strings (long project titles exist — cards must truncate gracefully).

---

## 4. Phase 3 — Frontend build tasks

| # | Task | Notes |
|---|---|---|
| 3.1 | New layout `layouts/frontend.blade.php`: Vite assets (`resources/css/app.css` Tailwind theme from §3.1 tokens, `resources/js/app.js` Alpine + observers), SEO stack component, favicon | Retire jQuery/Owl/WOW/Slick/Lightbox/FlexSlider from public pages |
| 3.2 | Header/footer partials rebuilt on existing View Composers (FR-G1…G5) — same data bindings, new markup; mega-menu data unchanged | Null-safe settings access (SRS Audit #4) |
| 3.3 | Home view per approved prototype, section-by-section wired to `HomeController` data (sliders, aboutSection, services, sections, whyEpecs, awards, phase projects, clients, testimonials, teams) | Fix controller N+1 (phase loop) with eager loads |
| 3.4 | Projects list + detail, gallery, page, sister-concern, contact views per templates | Project-grid/list Blade components already exist as starting points (`components/project/*`) |
| 3.5 | RFQ + contact forms: validation errors, old-input, toasts (existing `components/toast/*`), honeypot, draft-save (S) | No `alert()` |
| 3.6 | Responsive + a11y pass per template (keyboard menus/slider/tabs, focus rings, alt strategy, reduced motion) | WCAG 2.1 AA (SRS §8) |
| 3.7 | Image pipeline: WebP conversion + responsive variants for new uploads (Intervention Image already in `composer.json`); existing uploads optimised in Phase 5 | `srcset/sizes`, dimensions, lazy/eager |

## 5. Phase 4 — Backend tasks (small, additive)

| # | Task | Acceptance |
|---|---|---|
| 4.1 | `projects.slug` migration + auto-slug in admin create/update + `Project::getRouteKeyName()`; route `/projects/{slug}`; **301** `/project-detail/{id}` → slug (controller redirect keeps old links alive) | Old bookmark → same project, 301 |
| 4.2 | Unified `GET /projects` filters (phase/category/type/location/keyword/sort) with grouped where + pagination; 301s from `/category/{id}`, `/location/{id}`, `/project-type/{id}`, `/projeect-phase/{id}`, `POST /project/search` → GET listing | Shareable URLs; combined filters correct (Audit #2 fixed) |
| 4.3 | `quotations` migration/model/controller + admin inbox views (mirror `MessageController` patterns) + `settings` keys (notification emails, whatsapp, stats) + notification mail (config address, attachment stored on `local` disk) | RFQ → row + mail; admin can read/mark/delete |
| 4.4 | Security hardening: **delete `/migration` & `/clear/cache` GET routes**; gate `/register` (remove route or admin-only); throttle contact/RFQ; validate email format; upload rules on quotation/project media | Audit #1/#5 closed; route list reviewed |
| 4.5 | `SeoController` sitemap v2 (+slugs, lastmod), `robots.txt` sitemap line, JSON-LD Organization; fix `HomeController` `findOrFail` → null-safe default | Crawl: 0× 404/500 on staging |
| 4.6 | PHPUnit: keep existing Breeze tests green; add feature tests (slug redirect, filters, RFQ store, sitemap contains slugs) | `php artisan test` green |

## 6. Phase 5 — Content migration, SEO & QA

1. Import Phase-0 dump into staging; map uploads; run slug backfill; spot-check every FR against real records (projects with video, gallery-only, sister concerns…).
2. Editorial pass: replace placeholder testimonials/fake seed content **in DB** (not code), confirm OQ-7 claims, alt texts for hero/project images (top 30).
3. Full crawl (broken links, redirects, heading/alt audit), Lighthouse on home/list/detail (targets SRS §8), device/browser matrix, keyboard-only + screen-reader smoke test, form spam/attachment tests, mail deliverability test to client inbox (SPF/DKIM check with host).
4. **Gate 4:** client signs staging (incl. mobile), Search Console property ready.

## 7. Phase 6 — Launch

1. Freeze old site edits; final DB/uploads delta-sync; deploy via existing hosting pattern (repo-root docroot + `.htaccess` — confirm, Audit §3.1 note); `composer install --no-dev`, Vite **pre-built assets committed/deployed**, `migrate`, cache clear artisan-side (not via web).
2. Verify: sitemap.xml, robots, redirects (sample 20 legacy URLs), RFQ/contact mail + admin inbox, WhatsApp/tel links, GA4 (if supplied).
3. Submit sitemap in Search Console; monitor 404s/perf 14 days; keep old frontend assets + a git tag/`pre-redesign` branch as rollback until window closes. Rollback = point docroot/tag back; DB changes are additive so old code tolerates them.

### Alternatives considered (for the record)
- **Static rebuild (Al-Muraqib style on GitHub Pages):** rejected — loses CMS/admin/RFQ inbox; every project edit becomes a deploy. Revisit only if client abandons self-editing.
- **SPA (Vue/React) + Laravel API:** rejected for Phase 1 — cost/complexity, SEO burden; SSR Blade meets all FRs. 
- **Laravel major upgrade first:** desirable hygiene, schedulable as Phase 4.5/parallel (OQ-10); not a launch blocker.

---

## 8. Risks & mitigations
| Risk | Mitigation |
|---|---|
| Old DB/uploads unrecoverable | Phase 0 first; fallback manual re-entry list scoped early |
| Unverified claims/photos embarrass at launch | OQ-7 content sheet sign-off; shot-list reshoot in Phase 0/5 |
| RFQ mail lands in spam | Authenticated SMTP + SPF/DKIM verification in Phase 5; DB inbox is the record regardless |
| Scope creep (shop, BN, careers, news) | OQ log; Phase-2 backlog (§9) priced separately |
| SEO dip at cutover | Redirect map + sitemap submitted pre-launch week; same domain |

## 9. Phase-2 backlog (noted, not committed)
Bengali `/bn/` version · News/Journal (STI pattern, needs `news` table or reuse `Page`) · Careers page · Project PDF/brochure download · Site-wide search page · AdminLTE refresh / Laravel upgrade (OQ-10) · Steel-bazar product showcase embed.

## 10. Definition of done (Phase 1)
SRS §15 acceptance met on production `epec.com.bd`; admin can edit every public content block without a developer; zero Audit-#1 security routes; Lighthouse budgets met; client trained (30-min handover + one-page admin cheat sheet).

## 11. Immediate next steps
1. ✅ **Gate 1 decided 2026-12-26:** keep Laravel + existing admin/DB (frontend-only redesign); add RFQ “Get a Quotation” in Phase 1; English-only launch (BN-ready); news/admin-redesign deferred to Phase 2. Still open: OQ-7 verified stats/claims + notification email (Phase 0 content audit), OQ-10 Laravel-upgrade timing.
2. Phase 0 export + content audit (parallel with 3) — **critical path:** DB dump + `uploads/` from the old server.
3. Phase 1 UI: design tokens + homepage prototype → **Gate 2 approval** → remaining templates → build.
