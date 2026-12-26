#!/usr/bin/env python3
"""Gate-3 inner-template generator (prototype only).
Reuses the homepage header/footer/drawer from index.html so every
inner page shares the exact menu/theme system. Re-run after editing
index.html header/footer. Phase 3 ports these bodies to Blade views.
"""
import os

HERE = os.path.dirname(os.path.abspath(__file__))
IDX = open(os.path.join(HERE, "index.html"), encoding="utf-8").read()
UPL = "https://epec.appvaley.com/uploads/project/"
SECU = "https://epec.appvaley.com/uploads/section/"

# ---------- shared blocks extracted from the approved homepage ----------
hs = IDX.index('<div class="topbar">')
he = IDX.index("</aside>") + len("</aside>")
header = IDX[hs:he]
fs = IDX.index("<footer")
fe = IDX.index("</nav>", IDX.index("mobile-bar")) + len("</nav>")
footer = IDX[fs:fe]

# inline theme-toggle script (single source, copied from index.html)
ts = IDX.index("/* Theme toggle")
script_start = IDX.rindex("<script>", 0, ts)
script_end = IDX.index("</script>", ts) + len("</script>")
THEME_SCRIPT = IDX[script_start:script_end]

# inline pre-paint theme init (from index <head>)
is_ = IDX.index("/* Theme init")
is_e = IDX.index("</script>", is_) + len("</script>")
THEME_INIT = IDX[IDX.rindex("<script>", 0, is_):is_e]


def fix_links(snip):
    """Remaining in-page anchors in header/footer -> back to homepage sections."""
    return snip.replace('href="#', 'href="index.html#')


header, footer = fix_links(header), fix_links(footer)

PIN = '<svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M12 21s-7-5.5-7-11a7 7 0 1114 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>'
CHECK = '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.4"><path d="M4 12.5l5 5L20 6.5"/></svg>'
ARROW = '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>'

CTA = f"""
<section class="cta-band">
  <div class="wrap">
    <div><h2>Have a steel building<br><span class="hl">project in mind?</span></h2>
    <p>Attach drawings or a BOQ and our engineers respond with pricing — response within 1 working day, drawings kept confidential.</p></div>
    <div class="cta-btns">
      <a class="btn btn-cta" href="get-quotation.html">Get a Quotation →</a>
      <a class="btn btn-ghostlight" href="tel:+8801713009928">☎ +880 1713-009928</a>
      <a class="btn btn-ghostlight" href="https://wa.me/8801713009928">WhatsApp</a>
    </div>
  </div>
</section>"""

def hero(crumbs, h1, lead, badges=""):
    b = f'<div class="badges">{badges}</div>' if badges else ""
    return f"""<section class="page-hero"><div class="wrap">
      <nav class="crumbs" aria-label="Breadcrumb">{crumbs}</nav>
      <h1>{h1}</h1><p>{lead}</p>{b}
    </div></section>"""

# ---------- project data (from old site; final list from DB export) ----------
PROJECTS = [
 dict(title="AK Khan Power Plant", loc="Chittagong, Bangladesh", img="638f06af38c21.jpg",
      phase="completed", status="Completed", category="commercial", ptype="peb", location="chittagong", size=15000),
 dict(title="AKK Pen-Fabric Co Ltd — Unit 02", loc="Chittagong, Bangladesh", img="638f029539cfa.jpg",
      phase="completed", status="Completed", category="commercial", ptype="factory", location="chittagong", size=120000),
 dict(title="AKK Pen-Fabric Co Ltd — Unit 01", loc="Chittagong, Bangladesh", img="638f014d852d0.jpg",
      phase="completed", status="Completed", category="commercial", ptype="factory", location="chittagong", size=115000),
 dict(title="Bangladesh Auto Industries Ltd", loc="Mirsharai Economic Zone, Chittagong", img="638f0e217b6d9.jpg",
      phase="ongoing", status="On Going", category="commercial", ptype="factory", location="chittagong", size=323000),
 dict(title="Bangladesh Auto Industries — Unit 02", loc="Chittagong, Bangladesh", img="638f2e3229009.jpg",
      phase="ongoing", status="On Going", category="commercial", ptype="factory", location="chittagong", size=232000),
 dict(title="Avesta Aluminium Ltd", loc="Siddhirganj, Narayanganj", img="638f3672ddefb.jpg",
      phase="ongoing", status="On Going", category="commercial", ptype="peb", location="narayanganj", size=65000),
 dict(title="Aramit Thai Aluminium Industries", loc="Kashimpur, Konabari, Gazipur", img="638f3984434f8.jpg",
      phase="upcoming", status="Upcoming", category="commercial", ptype="factory", location="gazipur", size=300000),
 dict(title="AK Khan Bamboo Furniture Project", loc="Chittagong, Bangladesh", img="638f039b36495.jpg",
      phase="completed", status="Completed", category="commercial", ptype="peb", location="chittagong", size=60000),
]
TYPE_LBL = {"peb": "Pre-engineered Building", "factory": "Factory Building", "warehouse": "Warehouse"}
BADGE = {"completed": "b-completed", "ongoing": "b-ongoing", "upcoming": "b-upcoming"}

def card(p):
    hay = f"{p['title']} {p['loc']} {p['status']} commercial {TYPE_LBL[p['ptype']]}".lower()
    return f"""<article class="proj-card" data-phase="{p['phase']}" data-category="{p['category']}" data-type="{p['ptype']}" data-location="{p['location']}" data-size="{p['size']}" data-search="{hay}">
        <div class="proj-media"><span class="badge {BADGE[p['phase']]}">{p['status']}</span><img src="{UPL}{p['img']}" alt="{p['title']}" loading="lazy"></div>
        <div class="proj-body"><h3><a href="project-detail.html">{p['title']}</a></h3>
          <p class="proj-loc">{PIN}{p['loc']}</p>
          <div class="proj-meta"><span class="pchip">{TYPE_LBL[p['ptype']]}</span><span class="pchip"><b>{p['size']:,}</b> sqft</span></div>
          <div class="proj-foot"><a class="proj-quote" href="get-quotation.html?project={p['title'].lower().replace(' ','-')}">Get Quote for Similar Work</a><span class="proj-arrow">{ARROW}</span></div></div>
      </article>"""


BD_MAP = """
  <div class="map-wrap" id="mapView" style="display:none">
    <div>
      <svg class="bd-map" viewBox="0 0 400 520" role="img" aria-label="Map of EPEC project locations in Bangladesh">
        <path class="bd-land" d="M150,42 L212,24 L252,46 L236,82 L272,98 L262,142 L288,178 L302,232 L332,282 L306,332 L322,382 L286,432 L250,472 L214,456 L204,420 L168,398 L150,350 L120,300 L104,240 L116,180 L96,130 L122,88 Z"/>
        <text x="368" y="36" class="pin-lab">N ↑</text>
        <circle cx="152" cy="178" r="4.5" fill="#8FA6C2"/><text x="142" y="174" text-anchor="end" class="pin-lab">Tangail factories</text>
        <circle cx="194" cy="230" r="4.5" fill="#8FA6C2"/><text x="184" y="226" text-anchor="end" class="pin-lab">Dhaka</text>
        <a href="project-detail.html"><circle class="pin" cx="188" cy="198" r="7" fill="#1F94D2"/><text x="200" y="194" class="pin-lab">Aramit · Gazipur</text></a>
        <a href="project-detail.html"><circle class="pin" cx="210" cy="254" r="7" fill="#F15A25"/><text x="222" y="250" class="pin-lab">Avesta · Narayanganj</text></a>
        <a href="project-detail.html"><circle class="pin" cx="296" cy="310" r="7" fill="#F15A25"/><text x="284" y="306" text-anchor="end" class="pin-lab">Bangladesh Auto 01</text></a>
        <a href="project-detail.html"><circle class="pin" cx="272" cy="334" r="7" fill="#F15A25"/><text x="260" y="330" text-anchor="end" class="pin-lab">Bangladesh Auto 02</text></a>
        <a href="project-detail.html"><circle class="pin" cx="244" cy="352" r="7" fill="#1E9E6A"/><text x="232" y="348" text-anchor="end" class="pin-lab">AKK Pen-Fabric 01</text></a>
        <a href="project-detail.html"><circle class="pin" cx="270" cy="372" r="7" fill="#1E9E6A"/><text x="258" y="368" text-anchor="end" class="pin-lab">AK Khan Power Plant</text></a>
        <a href="project-detail.html"><circle class="pin" cx="294" cy="396" r="7" fill="#1E9E6A"/><text x="282" y="392" text-anchor="end" class="pin-lab">AKK Pen-Fabric 02</text></a>
      </svg>
      <p style="font-size:12.5px;color:var(--muted);margin-top:10px">Schematic map — indicative project locations. Click a pin to open the project.</p>
    </div>
    <div class="map-list">
      <p style="font-weight:700;color:var(--navy);margin-bottom:4px">Projects by location</p>
      <a class="map-item" href="project-detail.html"><span class="map-dot" style="background:#F15A25"></span><span><b>Mirsharai Economic Zone, Chittagong</b><span>Bangladesh Auto Industries (Unit 01 &amp; 02) · On Going</span></span></a>
      <a class="map-item" href="project-detail.html"><span class="map-dot" style="background:#1E9E6A"></span><span><b>Chittagong</b><span>AK Khan Power Plant · AKK Pen-Fabric Unit 01 &amp; 02 · Completed</span></span></a>
      <a class="map-item" href="project-detail.html"><span class="map-dot" style="background:#F15A25"></span><span><b>Narayanganj</b><span>Avesta Aluminium Ltd · 65,000 sqft · On Going</span></span></a>
      <a class="map-item" href="project-detail.html"><span class="map-dot" style="background:#1F94D2"></span><span><b>Gazipur</b><span>Aramit Thai Aluminium Industries · 300,000 sqft · Upcoming</span></span></a>
    </div>
  </div>
"""

# ---------- PAGE: projects listing ----------
opt = lambda v, t: f'<option value="{v}">{t}</option>'
projects_body = hero(
    '<a href="index.html">Home</a><span class="sep">›</span><span>Projects</span>',
    'Our <span class="hl">Projects</span>',
    'Steel buildings and construction delivered across Bangladesh — filter by phase, category, type or location. Every project opens a full page with specifications, gallery and video.',
    '<span class="chip">Completed</span><span class="chip">On Going</span><span class="chip">Upcoming</span>') + f"""
<section class="section" style="padding-top:0">
 <div class="wrap">
  <div class="filter-bar"><div class="filter-card">
   <form class="filter-grid" onsubmit="return false" role="search" aria-label="Filter projects">
    <div class="field"><label for="fKeyword">Keyword</label><input id="fKeyword" type="search" placeholder="Project name, location…"></div>
    <div class="field"><label for="fPhase">Phase</label><select id="fPhase"><option value="">All phases</option>{opt('completed','Completed')}{opt('ongoing','On Going')}{opt('upcoming','Upcoming')}</select></div>
    <div class="field"><label for="fCategory">Category</label><select id="fCategory"><option value="">All categories</option>{opt('commercial','Commercial')}{opt('industrial','Industrial')}{opt('residential','Residential')}</select></div>
    <div class="field"><label for="fType">Type</label><select id="fType"><option value="">All types</option>{opt('peb','Pre-engineered Building')}{opt('factory','Factory Building')}{opt('warehouse','Warehouse')}</select></div>
    <div class="field"><label for="fLocation">Location</label><select id="fLocation"><option value="">All locations</option>{opt('dhaka','Dhaka')}{opt('chittagong','Chittagong')}{opt('gazipur','Gazipur')}{opt('narayanganj','Narayanganj')}{opt('tangail','Tangail')}</select></div>
    <button class="btn btn-cta btn-sm" type="submit">Search Projects</button>
   </form>
   <div class="fchip-row" id="activeChips" aria-live="polite"></div>
  </div></div>
  <div class="list-toolbar">
    <span class="res-count" id="resCount">8 projects</span>
    <div class="field" style="width:190px"><label for="fSort" style="margin-bottom:4px">Sort</label>
      <select id="fSort" style="padding:9px 12px">{opt('newest','Newest first')}{opt('size-desc','Size: largest')}{opt('size-asc','Size: smallest')}</select></div>
    <div class="view-toggles" role="group" aria-label="View mode">
      <button type="button" id="viewGrid" class="on">▦ Grid</button><button type="button" id="viewList">☰ List</button><button type="button" id="viewMap">◎ Map</button>
    </div>
  </div>
  {BD_MAP}
  <div class="proj-grid" id="projGrid">
    {''.join(card(p) for p in PROJECTS)}
  </div>
  <div class="empty-state" id="emptyState">
    <h3>No projects match those filters</h3>
    <p>Try removing a filter — or tell us what you are planning and we will quote it.</p>
    <p style="margin-top:18px"><button class="btn btn-navy btn-sm" id="resetFilters" type="button">Reset all filters</button>
    <a class="btn btn-cta btn-sm" href="get-quotation.html">Get a Quotation</a></p>
  </div>
  <nav class="pagination" aria-label="Project pages">
    <span class="cur">1</span><a href="projects.html">2</a><a href="projects.html">3</a><a href="projects.html">Next →</a>
  </nav>
 </div>
</section>
{CTA}"""

# ---------- PAGE: project detail ----------
spec_rows = [("Project Location", "Chittagong, Bangladesh"), ("Project Type", "Pre-engineered Building"),
 ("Category", "Commercial"), ("Phase / Status", "Completed"), ("Duration", "As per agreement"),
 ("Start Date", "—"), ("Completion Date", "—"), ("Area / Size", "15,000 Square Ft"), ("Construction Status", "Completed")]
spec_html = "".join(f"<tr><th>{k}</th><td>{v}</td></tr>" for k, v in spec_rows)
detail_imgs = [UPL + "638f06af38c21.jpg", UPL + "638f039b36495.jpg", UPL + "638f029539cfa.jpg", SECU + "65476aa8e354a.jpg"]
thumbs = "".join(f'<button type="button" class="d-thumb{" on" if i==0 else ""}" data-full="{u}"><img src="{u}" alt="AK Khan Power Plant photo {i+1}"></button>' for i, u in enumerate(detail_imgs))
sim = "".join(card(p) for p in PROJECTS[1:4])
detail_body = hero(
    '<a href="index.html">Home</a><span class="sep">›</span><a href="projects.html">Projects</a><span class="sep">›</span><span>AK Khan Power Plant</span>',
    'AK Khan <span class="hl">Power Plant</span>',
    'Chittagong, Bangladesh · Commercial · 15,000 sqft pre-engineered steel building.',
    '<span class="badge b-completed" style="position:static">Completed</span><span class="chip">Pre-engineered Building</span>') + f"""
<section class="section" style="padding-top:44px"><div class="wrap">
 <div class="detail-layout">
  <div>
    <div class="d-main-img"><img id="detailMainImg" src="{detail_imgs[0]}" alt="AK Khan Power Plant steel building"></div>
    <div class="d-thumbs">{thumbs}</div>
    <div class="d-tabs" role="tablist" aria-label="Project details">
      <button class="d-tab" role="tab" aria-selected="true" data-tab="overview">Overview</button>
      <button class="d-tab" role="tab" aria-selected="false" data-tab="details">Project Details</button>
      <button class="d-tab" role="tab" aria-selected="false" data-tab="gallery">Gallery &amp; Video</button>
    </div>
    <div class="d-pane active" data-pane="overview">
      <h2 class="title" style="font-size:28px;margin-bottom:18px">Project <span class="hl">Overview</span></h2>
      <table class="spec-table">{spec_html}</table>
    </div>
    <div class="d-pane" data-pane="details">
      <h2 class="title" style="font-size:28px;margin-bottom:16px">Project <span class="hl">Details</span></h2>
      <p style="margin-bottom:16px">Complete design, fabrication and erection of a pre-engineered steel building for AK Khan Power Plant, executed by EPEC's in-house engineering and site teams under our quality, health, safety and environment commitments.</p>
      <ul class="values-list">
        <li>{CHECK}Structural design and shop drawings prepared in-house</li>
        <li>{CHECK}Fabrication at EPEC Tangail factories with QA inspection</li>
        <li>{CHECK}Transportation and on-site erection by EPEC crews</li>
        <li>{CHECK}Documented handover with maintenance support</li>
      </ul>
      <p style="margin-top:14px;font-size:13.5px;color:var(--muted)">Full scope text is managed in the CMS (<i>Project → Details</i>) and will be populated from the migrated database in the build phase.</p>
    </div>
    <div class="d-pane" data-pane="gallery">
      <h2 class="title" style="font-size:28px;margin-bottom:18px">Photo <span class="hl">Gallery</span></h2>
      <div class="g-grid">
        <a class="g-item" href="{UPL}638f06af38c21.jpg" target="_blank" rel="noopener"><img src="{UPL}638f06af38c21.jpg" alt="Power plant building exterior"><span class="g-cap">Building exterior</span></a>
        <a class="g-item" href="{UPL}638f039b36495.jpg" target="_blank" rel="noopener"><img src="{UPL}638f039b36495.jpg" alt="Steel structure detail"><span class="g-cap">Steel structure</span></a>
        <a class="g-item" href="{UPL}638f029539cfa.jpg" target="_blank" rel="noopener"><img src="{UPL}638f029539cfa.jpg" alt="Erection progress"><span class="g-cap">Erection progress</span></a>
      </div>
      <h2 class="title" style="font-size:28px;margin:30px 0 16px">Project <span class="hl">Video</span></h2>
      <button type="button" class="v-card" data-full="{UPL}638f06af38c21.jpg" data-caption="AK Khan Power Plant — project video" data-video="DGSd37-FK5E">
        <img src="{UPL}638f06af38c21.jpg" alt="Project video thumbnail"><span class="play-btn"><svg viewBox="0 0 24 24"><path d="M6 4l14 8-14 8z"/></svg></span>
        <span class="v-meta"><b>Project Video</b><span>Embedded from project media in build</span></span>
      </button>
    </div>
        <h2 style="margin-top:36px">Construction Progress</h2>
    <div class="prog-item"><img src="{UPL}638f06af38c21.jpg" alt="Steel fabrication at Tangail factory" loading="lazy"><div><span class="prog-when">Mar 2026 · Completed</span><br><b>Fabrication — Tangail Factory</b><p style="font-size:14.5px">Primary steel members fabricated, blast-cleaned, painted and QA-inspected before dispatch.</p><div class="prog-bar"><span style="width:100%"></span></div></div></div>
    <div class="prog-item"><img src="{UPL}638f0e217b6d9.jpg" alt="Steel erection on site" loading="lazy"><div><span class="prog-when">Apr 2026 · Completed</span><br><b>Steel Erection</b><p style="font-size:14.5px">Main frames erected and bolted to programme by EPEC site crews under resident-engineer supervision.</p><div class="prog-bar"><span style="width:100%"></span></div></div></div>
    <div class="prog-item"><img src="{UPL}638f3984434f8.jpg" alt="Cladding and roofing works" loading="lazy"><div><span class="prog-when">May 2026 · Completed</span><br><b>Cladding & Roofing</b><p style="font-size:14.5px">Wall cladding, roofing and openings installed; building weather-tight ahead of fit-out.</p><div class="prog-bar"><span style="width:100%"></span></div></div></div>
    <div class="prog-item"><div><span class="prog-when">Jun 2026 · Completed</span><br><b>Handover</b><p style="font-size:14.5px">Documented handover with as-built drawings, test certificates and maintenance support activated.</p><div class="prog-bar"><span style="width:100%"></span></div></div></div>
<div class="map-frame" style="margin-top:34px"><div class="map-facade" data-map-src="https://www.google.com/maps?q=Chittagong%2C%20Bangladesh&output=embed"><div><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M12 21s-7-5.5-7-11a7 7 0 1114 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg><p><b>Project location — Chittagong</b></p><p class="form-note" style="margin:6px 0 14px">The map loads on demand to keep this page fast.</p><button type="button" class="btn btn-navy btn-sm">Load Map</button></div></div></div>
    <div class="prevnext">
      <a class="btn btn-outline btn-sm" href="projects.html">← All Projects</a>
      <a class="btn btn-outline btn-sm" href="project-detail.html">Next Project →</a>
    </div>
  </div>
  <div>
    <div class="side-card">
      <h3>Start a Similar Project</h3>
      <p style="font-size:14.5px">Get a quotation for a building like this one — tell us your size and location.</p>
      <div class="side-actions">
        <a class="btn btn-cta" href="get-quotation.html?project=ak-khan-power-plant">Get a Quotation →</a>
        <a class="btn btn-outline" href="tel:+8801713009928">☎ Call +880 1713-009928</a>
        <a class="btn btn-outline" href="https://wa.me/8801713009928">WhatsApp Us</a>
      </div>
      <div class="share-row">
        <a href="https://www.facebook.com/sharer/sharer.php?u=https://epec.com.bd/projects/ak-khan-power-plant" target="_blank" rel="noopener">Facebook</a>
        <a href="https://www.linkedin.com/sharing/share-offsite/?url=https://epec.com.bd/projects/ak-khan-power-plant" target="_blank" rel="noopener">LinkedIn</a>
        <a href="https://wa.me/?text=AK%20Khan%20Power%20Plant%20—%20EPEC%20project">WhatsApp</a>
      </div>
    </div>
    <div class="side-card">
      <h3>Project Brochure</h3>
      <p style="font-size:14.5px">Download the one-page project summary (PDF) — specs, scope and key facts.</p>
      <div class="side-actions"><a class="btn btn-outline" href="assets/ak-khan-brochure.pdf" download>⬇ Download Brochure (PDF)</a></div>
    </div>
    <div class="side-card">
      <h3>Register Your Interest</h3>
      <p style="font-size:14.5px">Planning something similar? Register to receive project updates and launch information.</p>
      <form class="mini-form interest-form">
        <div class="field"><label>Your name <span class="req">*</span></label><input name="name" required minlength="2" placeholder="Full name"></div>
        <div class="field"><label>Email <span class="req">*</span></label><input type="email" name="email" required placeholder="you@company.com"></div>
        <div class="field"><label>Phone / WhatsApp</label><input name="phone" placeholder="+880 …"></div>
        <input type="hidden" name="project" value="AK Khan Power Plant">
        <button class="btn btn-cta btn-sm" type="submit">Register Interest →</button>
      </form>
      <div class="success-panel mini-success" hidden><p style="font-weight:700;color:var(--good)">✓ Thank you — we will keep you updated.</p></div>
    </div>
    <div class="side-card">
      <h3>Key Facts</h3>
      <table class="spec-table" style="border:0;box-shadow:none;background:none">
        <tr><th>Size</th><td>15,000 sqft</td></tr>
        <tr><th>Status</th><td>Completed</td></tr>
        <tr><th>Category</th><td>Commercial</td></tr>
        <tr><th>Location</th><td>Chittagong</td></tr>
      </table>
    </div>
  </div>
 </div>
 <h2 class="title" style="margin-top:56px">Similar <span class="hl">Projects</span></h2>
 <div class="proj-grid" style="margin-top:28px">{sim}</div>
</div></section>
{CTA}"""

# ---------- PAGE: gallery ----------
PHOTOS = [
 ("638f06af38c21.jpg","ak-khan","AK Khan Power Plant — exterior","wide"),
 ("638f029539cfa.jpg","akk","AKK Pen-Fabric Unit 02",""), ("638f014d852d0.jpg","akk","AKK Pen-Fabric Unit 01",""),
 ("638f0e217b6d9.jpg","bangladesh-auto","Bangladesh Auto Industries — Mirsharai",""),
 ("638f2e3229009.jpg","bangladesh-auto","Bangladesh Auto Industries — Unit 02",""),
 ("638f3672ddefb.jpg","avesta","Avesta Aluminium — Narayanganj","wide"),
 ("638f3984434f8.jpg","aramit","Aramit Thai Aluminium — Gazipur",""),
 ("638f039b36495.jpg","ak-khan","AK Khan Bamboo Furniture Project",""),
]
photo_items = "".join(
    f'<button type="button" class="g-item {w}" data-project="{pr}" data-caption="{cap}" data-full="{UPL}{img}"><img src="{UPL}{img}" alt="{cap}" loading="lazy"><span class="g-cap">{cap}</span></button>'
    for img, pr, cap, w in PHOTOS)
featured_video = (
    '<button type="button" class="v-card" data-full="assets/team/team-group.jpg" '
    'data-caption="EPEC Company Video" data-video="DGSd37-FK5E">'
    '<img src="assets/team/team-group.jpg" alt="EPEC team \u2014 company video" loading="lazy">'
    '<span class="play-btn"><svg viewBox="0 0 24 24"><path d="M6 4l14 8-14 8z"/></svg></span>'
    '<span class="v-meta"><b>EPEC Company Video</b><span>Watch our company film \u00b7 tap to play</span></span></button>'
)
video_items = featured_video + "".join(
    f'<button type="button" class="v-card" data-full="{UPL}{img}" data-caption="{cap}" data-video="DGSd37-FK5E"><img src="{UPL}{img}" alt="{cap} video" loading="lazy"><span class="play-btn"><svg viewBox="0 0 24 24"><path d="M6 4l14 8-14 8z"/></svg></span><span class="v-meta"><b>{cap}</b><span>Project video · tap to play</span></span></button>'
    for img, cap in [("638f06af38c21.jpg","AK Khan Power Plant"),("638f3672ddefb.jpg","Avesta Aluminium erection"),("638f0e217b6d9.jpg","Bangladesh Auto Industries")])
LIGHTBOX = """
<div class="lightbox" id="lightbox" role="dialog" aria-label="Image viewer">
  <button class="lb-btn" id="lbClose" aria-label="Close viewer"><svg viewBox="0 0 24 24" fill="none" stroke-width="2.2"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
  <button class="lb-btn" id="lbPrev" aria-label="Previous image"><svg viewBox="0 0 24 24" fill="none" stroke-width="2.2"><path d="M15 5l-7 7 7 7"/></svg></button>
  <div class="lb-box"><img id="lbImg" src="" alt="Gallery image"><p class="lb-cap" id="lbCaption"></p><p class="lb-count" id="lbCount"></p></div>
  <button class="lb-btn" id="lbNext" aria-label="Next image"><svg viewBox="0 0 24 24" fill="none" stroke-width="2.2"><path d="M9 5l7 7-7 7"/></svg></button>
</div>"""
detail_body = detail_body + LIGHTBOX
gallery_body = hero(
    '<a href="index.html">Home</a><span class="sep">›</span><span>Gallery</span>',
    'Project <span class="hl">Gallery</span>',
    'Photographs and videos from EPEC sites across Bangladesh — filter by project, click any image to view it full-screen.') + f"""
<section class="section" style="padding-top:44px"><div class="wrap" id="galleryWrap">
  <div style="display:flex;justify-content:space-between;gap:18px;flex-wrap:wrap;align-items:center;margin-bottom:22px">
    <div class="g-tabs" role="tablist" aria-label="Gallery type">
      <button class="g-tab" role="tab" aria-selected="true" data-gtab="photos">📷 Photos</button>
      <button class="g-tab" role="tab" aria-selected="false" data-gtab="videos">▶ Videos</button>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap" aria-label="Filter by project">
      <button type="button" class="g-fchip on" data-gfilter="all">All Projects</button>
      <button type="button" class="g-fchip" data-gfilter="ak-khan">AK Khan</button>
      <button type="button" class="g-fchip" data-gfilter="akk">AKK Pen-Fabric</button>
      <button type="button" class="g-fchip" data-gfilter="bangladesh-auto">Bangladesh Auto</button>
      <button type="button" class="g-fchip" data-gfilter="avesta">Avesta</button>
      <button type="button" class="g-fchip" data-gfilter="aramit">Aramit Thai</button>
    </div>
  </div>
  <div id="gPhotos" class="g-grid">{photo_items}</div>
  <div id="gVideos" class="g-grid" style="display:none">{video_items}</div>
</div></section>
{CTA}
{LIGHTBOX}"""

# ---------- PAGE: CMS service detail (template for /page/{slug}) ----------
svc_body = hero(
    '<a href="index.html">Home</a><span class="sep">›</span><a href="index.html#services">Services</a><span class="sep">›</span><span>EPEC Steel Building</span>',
    'EPEC Steel <span class="hl">Building</span>',
    'Pre-engineered steel buildings — planned, fabricated, transported, erected and maintained by one accountable team.') + f"""
<section class="section" style="padding-top:44px"><div class="wrap"><div class="doc-layout">
  <div class="doc-body">
    <p>From industrial factories to commercial complexes, EPEC delivers complete pre-engineered steel building solutions. One team owns your building from the first structural calculation to final handover — which is why 90% of our work comes from clients who have built with us before.*</p>
    <h2>How a steel building happens</h2>
    <div class="step-list">
      <div class="step-row"><span class="n">01</span><div><h4>Planning &amp; Design</h4><p>Site study, loads and codes, structural design, shop drawings and documentation — reviewed with you before a single plate is cut.</p></div></div>
      <div class="step-row"><span class="n">02</span><div><h4>Fabrication</h4><p>Precision cutting, welding and coating at our Tangail factories under EPEC quality control and inspection.</p></div></div>
      <div class="step-row"><span class="n">03</span><div><h4>Transportation &amp; Erection</h4><p>Safe transport to site and fast, safe erection by experienced EPEC crews — anywhere in Bangladesh.</p></div></div>
      <div class="step-row"><span class="n">04</span><div><h4>Delivery &amp; Maintenance</h4><p>Documented handover, then ongoing maintenance support from the team that built it.</p></div></div>
    </div>
    <h2>Included in every project</h2>
    <ul>
      <li>{CHECK}Executive involvement and transparent progress reporting</li>
      <li>{CHECK}Best-in-class materials from trusted supply partners</li>
      <li>{CHECK}QHSE commitment — quality, health, safety and environment</li>
      <li>{CHECK}On-time delivery backed by repeat-client track record</li>
    </ul>
    <h2>Recent work</h2>
    <div class="g-grid">
      <a class="g-item" href="{UPL}638f0e217b6d9.jpg" target="_blank" rel="noopener"><img src="{UPL}638f0e217b6d9.jpg" alt="Bangladesh Auto Industries" loading="lazy"><span class="g-cap">Bangladesh Auto Industries · 323,000 sqft</span></a>
      <a class="g-item" href="{UPL}638f06af38c21.jpg" target="_blank" rel="noopener"><img src="{UPL}638f06af38c21.jpg" alt="AK Khan Power Plant" loading="lazy"><span class="g-cap">AK Khan Power Plant · Chittagong</span></a>
      <a class="g-item" href="{UPL}638f3984434f8.jpg" target="_blank" rel="noopener"><img src="{UPL}638f3984434f8.jpg" alt="Aramit Thai Aluminium" loading="lazy"><span class="g-cap">Aramit Thai · Gazipur</span></a>
    </div>
    <p style="font-size:12.5px;color:var(--muted);margin-top:18px">*Per company profile — verify before launch (SRS OQ-7). This template is the generic CMS page used for About, Service and Factory pages.</p>
  </div>
  <div>
    <div class="side-card"><h3>Our Services</h3>
      <a class="doc-side-link on" href="page.html">EPEC Steel Building <span>→</span></a>
      <a class="doc-side-link" href="page.html">Construction Management <span>→</span></a>
      <a class="doc-side-link" href="page.html">EPEC Real Estate Ltd <span>→</span></a>
      <a class="doc-side-link" href="page.html">EPEC Design Studio <span>→</span></a>
      <a class="doc-side-link" href="page.html">Trading &amp; E-Commerce <span>→</span></a>
    </div>
    <div class="side-card" style="background:linear-gradient(150deg,#0E2E50,#143A5E);color:#D5E2F0">
      <h3 style="color:#fff">Discuss your building</h3>
      <p style="font-size:14.5px;color:#B9CCE2">Send drawings or a BOQ — our engineers respond with pricing within 1 working day.</p>
      <div class="side-actions"><a class="btn btn-cta" href="get-quotation.html?service=steel-building">Get a Quotation →</a></div>
    </div>
  </div>
</div></div></section>
{CTA}"""

# ---------- PAGE: sister concern ----------
sister_body = hero(
    '<a href="index.html">Home</a><span class="sep">›</span><a href="sister-concern.html">Sister Concerns</a><span class="sep">›</span><span>Progati Steel</span>',
    'Progati <span class="hl">Steel</span>',
    'EPEC sister concern — steel supply and fabrication supporting our building projects from Tangail.') + f"""
<section class="section" style="padding-top:44px"><div class="wrap"><div class="doc-layout">
  <div class="doc-body">
    <div class="d-main-img" style="margin-bottom:28px"><img src="{SECU}63a41d337a4e5.jpeg" alt="Progati Steel facility" loading="lazy"></div>
    <p>Progati Steel is part of the EPEC group of sister concerns, supporting our pre-engineered steel building work with reliable steel supply and fabrication capacity. Together with EPEC Steel Building and our Trading &amp; E-Commerce arm (Steel Bazar), the group controls quality from raw material to erected building.</p>
    <h2>What we do</h2>
    <ul>
      <li>{CHECK}Steel materials sourced to specification with mill certification</li>
      <li>{CHECK}Fabrication support for PEB components and accessories</li>
      <li>{CHECK}Supply coordination for EPEC project sites nationwide</li>
      <li>{CHECK}Online trading via Steel Bazar (steel-bazar.com)</li>
    </ul>
    <p>Final sister-concern copy, imagery and social links are managed per-concern in the CMS (Sister Concerns module) and migrated from the current database in the build phase.</p>
  </div>
  <div>
    <div class="side-card"><h3>Contact</h3>
      <table class="spec-table" style="border:0;box-shadow:none;background:none">
        <tr><th>Address</th><td>Rabna Bypass, Shibpur, Tangail Sadar, Tangail-1900</td></tr>
        <tr><th>Phone</th><td>+880 1958-123589</td></tr>
        <tr><th>Email</th><td>info@progatisteel.com</td></tr>
      </table>
      <div class="side-actions">
        <a class="btn btn-outline" href="tel:+8801958123589">☎ Call Factory</a>
        <a class="btn btn-cta" href="get-quotation.html">Get a Quotation →</a>
      </div>
    </div>
    <div class="side-card"><h3>More Sister Concerns</h3>
      <a class="doc-side-link on" href="sister-concern.html">Progati Steel <span>→</span></a>
      <a class="doc-side-link" href="sister-concern.html">EPEC Trading (Steel Bazar) <span>→</span></a>
      <a class="doc-side-link" href="sister-concern.html">EPEC Design Studio <span>→</span></a>
    </div>
  </div>
</div></div></section>
{CTA}"""

# ---------- PAGE: contact ----------
def office(icon, name, addr, email, phone, area):
    return f"""<article class="office-card">
      <span class="svc-icon">{icon}</span><h3>{name}</h3>
      <p><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M12 21s-7-5.5-7-11a7 7 0 1114 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg><span>{addr}</span></p>
      <p><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg><a href="mailto:{email}">{email}</a></p>
      <p><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M5 4h4l2 5-2.5 1.5a12 12 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2z"/></svg><a href="tel:{phone.replace(' ','')}">{phone}</a></p>
      <p style="margin-top:14px"><a class="proj-quote" href="https://www.google.com/maps/search/?api=1&query={area}" target="_blank" rel="noopener">Get Directions →</a></p>
    </article>"""

ICO_H = '<svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M3 21h18M5 21V9l7-5 7 5v12M9 21v-5h6v5"/></svg>'
ICO_F = '<svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M3 21h18M5 21V10l5 3V10l5 3V6h4v15M8 17h.01M12 17h.01M16 17h.01"/></svg>'
contact_body = hero(
    '<a href="index.html">Home</a><span class="sep">›</span><span>Contact</span>',
    'Get in <span class="hl">Touch</span>',
    'Visit our head office in Uttara or either Tangail factory — or send a message and we will reply within one working day.') + f"""
<section class="section" style="padding-top:44px"><div class="wrap">
  <div class="service-grid" style="grid-template-columns:repeat(3,1fr);margin-bottom:36px">
    {office(ICO_H, "Head Office", "H.I. Naz Garden, Flat B1 & B3, House 5, Road 14B, Sector 4, Uttara, Dhaka-1230", "info.epecbd@gmail.com", "+88 02 48958182-83", "Uttara+Sector+4+Dhaka")}
    {office(ICO_F, "Factory 1", "Maderjani, Karatia, Tangail-1903", "info@epec.com.bd", "+880 1713-009928", "Karatia+Tangail")}
    {office(ICO_F, "Factory 2", "Rabna Bypass, Shibpur, Tangail Sadar, Tangail-1900", "info@progatisteel.com", "+880 1958-123589", "Shibpur+Tangail")}
  </div>
  <h2 style="margin:0 0 16px">Global Offices</h2>
  <div class="service-grid" style="grid-template-columns:repeat(2,1fr);margin-bottom:36px">
    {office(ICO_H, "EPEC Inc — New York, USA", "225 West 34th Street, Floor 9, Office 1023, New York, NY 10122, USA", "info@epecinc.com", "+1 (212) 518-6455", "New+York+NY")}
    {office(ICO_H, "Malaysia Office — Kuala Lumpur", "A 15-02, Wangsa 9 Residency, Jalan Wangsa Perdana 1, Wangsa Maju, 53300 Kuala Lumpur, Malaysia", "info.epecbd@gmail.com", "+60 11-3615 4758", "Wangsa+Maju+Kuala+Lumpur")}
  </div>
  <div class="form-layout">
    <div class="map-frame"><div class="map-facade" data-map-src="https://www.google.com/maps?q=Uttara%20Sector%204%2C%20Dhaka%2C%20Bangladesh&output=embed"><div><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M12 21s-7-5.5-7-11a7 7 0 1114 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg><p><b>Head Office — Uttara, Dhaka</b></p><p class="form-note" style="margin:6px 0 14px">The map loads on demand to keep this page fast.</p><button type="button" class="btn btn-navy btn-sm">Load Map</button></div></div></div>
    <div class="form-card">
      <h3 style="font-family:var(--font-display);color:var(--navy);text-transform:uppercase;font-size:19px;margin-bottom:6px" class="form-h">Send us a message</h3>
      <p style="font-size:14px;margin-bottom:20px">We reply within 1 working day.</p>
      <div class="success-panel" id="contactSuccess" style="text-align:left;padding:0 0 14px">
        <p style="font-weight:700;color:var(--good)">✓ Thank you — your message has been sent. We will reply within 1 working day.</p>
      </div>
      <form id="contactForm">
        <div class="form-grid">
          <div class="field"><label for="cName">Your name <span class="req">*</span></label><input id="cName" name="name" required minlength="2" placeholder="Full name"></div>
          <div class="field"><label for="cPhone">Phone <span class="req">*</span></label><input id="cPhone" name="phone" required placeholder="+880 …"></div>
          <div class="field full"><label for="cEmail">Email <span class="req">*</span></label><input id="cEmail" name="email" type="email" required placeholder="you@company.com"></div>
          <div class="field full"><label for="cMsg">Message <span class="req">*</span></label><textarea id="cMsg" name="message" rows="4" required minlength="2" placeholder="How can we help?"></textarea></div>
        </div>
        <button class="btn btn-cta" type="submit" style="width:100%;justify-content:center;margin-top:20px">Send Message →</button>
        <p class="form-note">Prefer a quotation with drawings? Use <a href="get-quotation.html" style="color:var(--steel);font-weight:700">Get a Quotation</a>.</p>
      </form>
    </div>
  </div>
  <div class="dual-forms">
    <div class="form-card">
      <h3 style="font-family:var(--font-display);color:var(--navy);text-transform:uppercase;font-size:19px;margin-bottom:6px">Book a Factory Visit</h3>
      <p style="font-size:14px;margin-bottom:18px">See fabrication in Tangail or meet us in Uttara — pick a date and we will confirm.</p>
      <form class="visit-form"><div class="form-grid">
        <div class="field"><label>Your name <span class="req">*</span></label><input name="name" required minlength="2" placeholder="Full name"></div>
        <div class="field"><label>Phone <span class="req">*</span></label><input name="phone" required placeholder="+880 …"></div>
        <div class="field"><label>Email <span class="req">*</span></label><input name="email" type="email" required placeholder="you@company.com"></div>
        <div class="field"><label>Preferred date <span class="req">*</span></label><input name="date" type="date" required></div>
        <div class="field full"><label>Visit location</label><select name="factory"><option>Factory 1 — Karatia, Tangail</option><option>Factory 2 — Rabna Bypass, Tangail</option><option>Head Office — Uttara, Dhaka</option></select></div>
        <div class="field full"><label>What would you like to see?</label><textarea name="message" rows="3" placeholder="e.g. PEB fabrication line, ongoing project samples…"></textarea></div>
      </div>
      <button class="btn btn-navy" type="submit" style="width:100%;justify-content:center;margin-top:18px">Request Visit →</button></form>
      <div class="success-panel mini-success" hidden><p style="font-weight:700;color:var(--good)">✓ Visit requested — we will call to confirm your date.</p></div>
    </div>
    <div class="form-card">
      <h3 style="font-family:var(--font-display);color:var(--navy);text-transform:uppercase;font-size:19px;margin-bottom:6px">Request a Callback</h3>
      <p style="font-size:14px;margin-bottom:18px">Prefer we call you? Leave a number and a good time.</p>
      <form class="callback-form"><div class="form-grid">
        <div class="field"><label>Your name <span class="req">*</span></label><input name="name" required minlength="2" placeholder="Full name"></div>
        <div class="field"><label>Phone <span class="req">*</span></label><input name="phone" required placeholder="+880 …"></div>
        <div class="field"><label>Email <span class="req">*</span></label><input name="email" type="email" required placeholder="you@company.com"></div>
        <div class="field"><label>Best time</label><select name="time"><option>Morning (9am–12pm)</option><option>Afternoon (12–4pm)</option><option>Evening (4–7pm)</option></select></div>
        <div class="field full"><label>Topic <span style="text-transform:none;letter-spacing:0">(optional)</span></label><input name="topic" placeholder="e.g. Steel building for a garment factory"></div>
      </div>
      <button class="btn btn-navy" type="submit" style="width:100%;justify-content:center;margin-top:18px">Request Callback →</button></form>
      <div class="success-panel mini-success" hidden><p style="font-weight:700;color:var(--good)">✓ Callback requested — our team will call at your preferred time.</p></div>
    </div>
  </div>
</div></section>"""

# ---------- PAGE: get quotation (RFQ) ----------
rfq_body = hero(
    '<a href="index.html">Home</a><span class="sep">›</span><span>Get a Quotation</span>',
    'Get a <span class="hl">Quotation</span>',
    'Tell us about your requirement — attach drawings, BOQ or specs and our engineering team will respond with pricing.',
    '<span class="chip">⏱ Response within 1 working day*</span><span class="chip">🔒 Drawings kept confidential</span><span class="chip">✍ NDA available for tenders</span>') + f"""
<section class="section" style="padding-top:44px"><div class="wrap"><div class="form-layout">
  <div class="form-card">
    <div class="success-panel" id="rfqSuccess">
      <span class="ok"><svg viewBox="0 0 24 24" fill="none" stroke-width="2.6"><path d="M4 12.5l5 5L20 6.5"/></svg></span>
      <h3>Request received</h3>
      <p>Thank you — our engineering team will respond within 1 working day.<br>Your reference: <b id="rfqRef" style="color:var(--cta-dark)">EPEC-RFQ-2026-0000</b></p>
      <p style="margin-top:16px"><a class="btn btn-navy btn-sm" href="projects.html">Browse Projects</a> <a class="btn btn-outline btn-sm" href="index.html">Back Home</a></p>
    </div>
    <div class="rfq-mode" role="tablist" aria-label="Choose quotation form">
      <button type="button" class="rfq-mode-btn on" id="modeQuick" role="tab" aria-selected="true">&#9889; Quick Request<span>3 short steps — best with drawings ready</span></button>
      <button type="button" class="rfq-mode-btn" id="modeAdv" role="tab" aria-selected="false">&#129517; Guided Requirements<span>Advanced — guided questions compile your brief</span></button>
    </div>
    <form id="rfqForm">
      <div class="rfq-progress" id="rfqProgress"><span class="on"></span><span></span><span></span></div>
      <p class="rfq-step-label" id="rfqStepLabel">Step 1 of 3 — Your details</p>
      <div class="form-grid rfq-step" data-step="1">
        <div class="field"><label for="rfqName">Full name <span class="req">*</span></label><input id="rfqName" name="name" required minlength="2" placeholder="Your full name"></div>
        <div class="field"><label for="rfqCompany">Company</label><input id="rfqCompany" name="company" placeholder="Company / organization"></div>
        <div class="field"><label for="rfqEmail">Email <span class="req">*</span></label><input id="rfqEmail" name="email" type="email" required placeholder="you@company.com"></div>
        <div class="field"><label for="rfqPhone">Phone / WhatsApp <span class="req">*</span></label><input id="rfqPhone" name="phone" required placeholder="+880 …"></div>
      </div>
      <div class="form-grid rfq-step" data-step="2" hidden>
        <div class="field"><label for="rfqService">Service needed</label>
          <select id="rfqService" name="service"><option value="">Select a service…</option>{opt('steel-building','EPEC Steel Building')}{opt('construction-management','Construction Management')}{opt('real-estate','EPEC Real Estate Ltd')}{opt('design-studio','EPEC Design Studio')}{opt('trading','Trading & E-Commerce')}{opt('fabricated-steel-supply','Fabricated Steel Supply')}{opt('construction-components-export','Construction Components Export')}{opt('project-site-coordination','Project & Site Coordination')}{opt('industrial-steel-solutions','Industrial Steel Solutions')}{opt('other','Other / Not sure')}</select></div>
        <div class="field"><label for="rfqProject">Related project <span style="text-transform:none;letter-spacing:0">(optional)</span></label><input id="rfqProject" name="project" placeholder="e.g. similar to AK Khan Power Plant"></div>
        <div class="field"><label for="rfqLoc">Project location</label><input id="rfqLoc" name="location" placeholder="District / area"></div>
        <div class="field"><label for="rfqSize">Approx. building size</label>
          <select id="rfqSize" name="size"><option value="">Select range…</option>{opt('s','Under 10,000 sqft')}{opt('m','10,000 – 50,000 sqft')}{opt('l','50,000 – 150,000 sqft')}{opt('xl','150,000 sqft +')}{opt('unknown','Not sure yet')}</select></div>
        <div class="field full"><label for="rfqMsg">Requirement details <span class="req">*</span></label><textarea id="rfqMsg" name="message" rows="4" required minlength="10" placeholder="Building type, span, height, cladding, timeline — anything you know so far."></textarea></div>
        </div>
      <div class="form-grid rfq-step" data-step="3" hidden>
        <div class="field full"><label for="rfqFile">Attach drawings / BOQ / specs <span style="text-transform:none;letter-spacing:0">(PDF, JPG, DWG, ZIP)</span></label>
          <div class="dropzone" id="rfqDrop">Drag &amp; drop your drawings here — or click to browse
          <input id="rfqFile" name="attachment" type="file" multiple accept=".pdf,.jpg,.jpeg,.png,.dwg,.zip" style="display:block;margin:12px auto 0"></div>
          <div id="rfqFileList"></div>
          <p class="form-note">Files are kept confidential and used only to prepare your quotation.</p></div>
        <div class="field full"><label class="consent"><input type="checkbox" required id="rfqConsent"><span>I agree to be contacted about this enquiry by phone, email or WhatsApp. <span class="req">*</span></span></label></div>
      </div>
      <div class="rfq-nav">
        <button type="button" class="btn btn-outline" id="rfqBack" hidden>← Back</button>
        <button type="button" class="btn btn-cta" id="rfqNext">Continue →</button>
        <button class="btn btn-cta" type="submit" id="rfqSubmit" hidden>Request Quotation →</button>
        <a class="btn btn-outline" id="rfqWhatsapp" href="https://wa.me/8801713009928" target="_blank" rel="noopener">Continue on WhatsApp</a>
      </div>
      <p class="form-note" id="draftNote" style="text-align:center;margin-top:12px">Your draft is saved automatically on this device.</p>
    </form>
    <form id="rfqAdvForm" hidden>
      <div class="rfq-progress" id="advProgress"><span class="on"></span><span></span><span></span><span></span></div>
      <p class="rfq-step-label" id="advStepLabel">Step 1 of 4 — Your details</p>
      <div class="form-grid adv-step" data-astep="1">
        <div class="field"><label for="advName">Full name <span class="req">*</span></label><input id="advName" name="name" required minlength="2" placeholder="Your full name"></div>
        <div class="field"><label for="advCompany">Company</label><input id="advCompany" name="company" placeholder="Company / organization"></div>
        <div class="field"><label for="advEmail">Email <span class="req">*</span></label><input id="advEmail" name="email" type="email" required placeholder="you@company.com"></div>
        <div class="field"><label for="advPhone">Phone / WhatsApp <span class="req">*</span></label><input id="advPhone" name="phone" required placeholder="+880 …"></div>
      </div>
      <div class="form-grid adv-step" data-astep="2" hidden>
        <div class="field"><label for="advService">Service needed <span class="req">*</span></label>
          <select id="advService" name="service" required><option value="">Select a service…</option>{opt('steel-building','EPEC Steel Building')}{opt('construction-management','Construction Management')}{opt('real-estate','EPEC Real Estate Ltd')}{opt('design-studio','EPEC Design Studio')}{opt('trading','Trading & E-Commerce')}{opt('fabricated-steel-supply','Fabricated Steel Supply')}{opt('construction-components-export','Construction Components Export')}{opt('project-site-coordination','Project & Site Coordination')}{opt('industrial-steel-solutions','Industrial Steel Solutions')}{opt('other','Other / Not sure')}</select></div>
        <div class="field"><label for="advProject">Project / company name</label><input id="advProject" name="project" placeholder="e.g. New garment factory, Gazipur"></div>
        <div class="field"><label for="advLoc">Project location</label><input id="advLoc" name="location" placeholder="District / area"></div>
        <div class="field"><label for="advTimeline">When do you need it?</label>
          <select id="advTimeline" name="adv_timeline"><option value="">Select…</option><option>As soon as possible</option><option>Within 1–3 months</option><option>In 3–6 months</option><option>Just exploring for now</option></select></div>
        <div class="field"><label for="advStage">Project stage</label>
          <select id="advStage" name="adv_stage"><option value="">Select…</option><option>Concept only — no drawings yet</option><option>Drawings ready</option><option>Tender / BOQ issued</option><option>Construction already started</option></select></div>
      </div>
      <div class="adv-step" data-astep="3" hidden>
        <div class="adv-panel" data-panel="steel-building">
          <p class="form-note" style="margin-bottom:14px">Building specs — answer what you know; “Not sure” is fine, our engineers will advise.</p>
          <div class="form-grid">
            <div class="field"><label for="advBType">Building type</label><select id="advBType" name="adv_btype"><option value="">Select…</option><option>PEB (pre-engineered)</option><option>Conventional steel</option><option>Hybrid (steel + RCC)</option><option>Not sure — advise me</option></select></div>
            <div class="field"><label for="advHeight">Eave height (metres)</label><input id="advHeight" name="adv_height" type="number" min="1" step="any" placeholder="e.g. 8"></div>
            <div class="field"><label for="advLen">Length (metres)</label><input id="advLen" name="adv_len" type="number" min="1" step="any" placeholder="e.g. 60"></div>
            <div class="field"><label for="advWid">Width / clear span (metres)</label><input id="advWid" name="adv_wid" type="number" min="1" step="any" placeholder="e.g. 30"></div>
            <div class="field full"><label>Approximate floor area</label><output id="advArea" class="adv-area">Enter length &amp; width to see the approximate floor area.</output><input type="hidden" name="size" id="advSize"></div>
            <div class="field"><label for="advCladding">Wall cladding</label><select id="advCladding" name="adv_cladding"><option value="">Select…</option><option>Metal sheet</option><option>Sandwich panel</option><option>RCC / brick wall</option><option>Not sure</option></select></div>
            <div class="field"><label for="advRoof">Roofing</label><select id="advRoof" name="adv_roof"><option value="">Select…</option><option>Standing seam metal</option><option>Corrugated sheet</option><option>With skylights / ventilation</option><option>Not sure</option></select></div>
            <div class="field"><label for="advInsulation">Insulation</label><select id="advInsulation" name="adv_insulation"><option value="">Select…</option><option>None needed</option><option>Insulation blanket</option><option>Sandwich panel roof/wall</option><option>Not sure</option></select></div>
            <div class="field"><label for="advMezz">Mezzanine / floors</label><select id="advMezz" name="adv_mezz"><option value="">Select…</option><option>No mezzanine</option><option>Office mezzanine</option><option>Storage mezzanine</option><option>Multi-storey</option></select></div>
            <div class="field"><label for="advCrane">Overhead crane</label><select id="advCrane" name="adv_crane"><option value="">Select…</option><option>None</option><option>1–5 ton</option><option>5–20 ton</option><option>Over 20 ton</option></select></div>
            <div class="field"><label for="advOpen">Openings (shutters / docks)</label><input id="advOpen" name="adv_open" placeholder="e.g. 4 roller shutters, 2 dock levelers"></div>
            <div class="field"><label for="advLoad">Floor loading / use</label><input id="advLoad" name="adv_load" placeholder="e.g. garment factory, 500 kg/m²"></div>
          </div>
        </div>
        <div class="adv-panel" data-panel="construction-management" hidden>
          <p class="form-note" style="margin-bottom:14px">Construction scope — tick everything you want EPEC to handle.</p>
          <div class="form-grid">
            <div class="field full"><label class="consent"><input type="checkbox" name="adv_cm_scope" value="Civil & RCC works"><span>Civil &amp; RCC works</span></label>
              <label class="consent"><input type="checkbox" name="adv_cm_scope" value="Steel structure erection"><span>Steel structure erection</span></label>
              <label class="consent"><input type="checkbox" name="adv_cm_scope" value="Architectural & finishing"><span>Architectural &amp; finishing</span></label>
              <label class="consent"><input type="checkbox" name="adv_cm_scope" value="MEP coordination"><span>MEP coordination</span></label></div>
            <div class="field"><label for="advSite">Site condition</label><select id="advSite" name="adv_site"><option value="">Select…</option><option>New site (greenfield)</option><option>Existing building (brownfield / expansion)</option><option>Retrofit / repair</option></select></div>
          </div>
        </div>
        <div class="adv-panel" data-panel="design-studio" hidden>
          <p class="form-note" style="margin-bottom:14px">Design deliverables — tick what you need.</p>
          <div class="form-grid">
            <div class="field full"><label class="consent"><input type="checkbox" name="adv_ds_deliv" value="Architectural design"><span>Architectural design</span></label>
              <label class="consent"><input type="checkbox" name="adv_ds_deliv" value="Structural design & calculations"><span>Structural design &amp; calculations</span></label>
              <label class="consent"><input type="checkbox" name="adv_ds_deliv" value="Fabrication shop drawings"><span>Fabrication shop drawings</span></label>
              <label class="consent"><input type="checkbox" name="adv_ds_deliv" value="3D modelling / BIM"><span>3D modelling / BIM</span></label>
              <label class="consent"><input type="checkbox" name="adv_ds_deliv" value="Approval support"><span>Approval / authority submission support</span></label></div>
          </div>
        </div>
        <div class="adv-panel" data-panel="real-estate" hidden>
          <div class="form-grid">
            <div class="field"><label for="advPlot">Plot size</label><input id="advPlot" name="adv_plot" placeholder="e.g. 10 katha / 7,200 sqft"></div>
            <div class="field"><label for="advPurpose">Purpose</label><select id="advPurpose" name="adv_purpose"><option value="">Select…</option><option>Residential</option><option>Commercial</option><option>Industrial</option><option>Mixed use</option></select></div>
          </div>
        </div>
        <div class="adv-panel" data-panel="trading" hidden>
          <div class="form-grid">
            <div class="field full"><label for="advProducts">Products needed</label><textarea id="advProducts" name="adv_products" rows="3" placeholder="e.g. roofing sheets, purlins, fasteners…"></textarea></div>
            <div class="field"><label for="advQty">Approx. quantity</label><input id="advQty" name="adv_qty" placeholder="e.g. 5,000 sqft of sheeting"></div>
          </div>
        </div>
        <div class="adv-panel" data-panel="other" hidden>
          <div class="form-grid">
            <div class="field full"><label for="advGeneric">Tell us about your requirement</label><textarea id="advGeneric" name="adv_generic" rows="4" placeholder="Anything you know so far — size, location, timeline…"></textarea></div>
          </div>
        </div>
      </div>
      <div class="adv-step" data-astep="4" hidden>
        <p class="form-note" style="margin-bottom:12px">Please review your brief — this is exactly what our engineers will receive.</p>
        <div id="advSummary" class="adv-summary"></div>
        <div class="field full" style="margin-top:14px"><label for="advMsg">Compiled brief</label><textarea id="advMsg" name="message" rows="6" readonly></textarea></div>
        <div class="field full" style="margin-top:16px"><label>Drawings / documents <span style="text-transform:none;letter-spacing:0">(optional)</span></label>
          <div class="dropzone" id="advDrop">Drag &amp; drop files here — or click to browse
          <input id="advFile" name="attachment" type="file" multiple accept=".pdf,.jpg,.jpeg,.png,.dwg,.zip" style="display:block;margin:12px auto 0"></div>
          <div id="advFileList"></div></div>
        <div class="field full"><label class="consent"><input type="checkbox" required id="advConsent"><span>I agree to be contacted about this enquiry by phone, email or WhatsApp. <span class="req">*</span></span></label></div>
      </div>
      <div class="rfq-nav">
        <button type="button" class="btn btn-outline" id="advBack" hidden>← Back</button>
        <button type="button" class="btn btn-cta" id="advNext">Continue →</button>
        <button class="btn btn-cta" type="submit" id="advSubmit" hidden>Submit Guided Request →</button>
        <a class="btn btn-outline" id="advWhatsapp" href="https://wa.me/8801713009928" target="_blank" rel="noopener">Send via WhatsApp</a>
      </div>
      <p class="form-note" id="advDraftNote" style="text-align:center;margin-top:12px">Your draft is saved automatically on this device.</p>
    </form>
  </div>
  <div>
    <div class="side-card"><h3>What happens next</h3>
      <div class="next-steps">
        <div class="next-step"><span class="n">1</span><div><b>We review</b><p>Our engineers study your drawings and scope.</p></div></div>
        <div class="next-step"><span class="n">2</span><div><b>We respond</b><p>Pricing and honest advice within 1 working day.*</p></div></div>
        <div class="next-step"><span class="n">3</span><div><b>We build</b><p>Design → fabrication → erection → handover.</p></div></div>
      </div>
    </div>
    <div class="side-card"><h3>Talk to us directly</h3>
      <div class="side-actions">
        <a class="btn btn-outline" href="tel:+8801713009928">☎ +880 1713-009928</a>
        <a class="btn btn-outline" href="https://wa.me/8801713009928">WhatsApp</a>
        <a class="btn btn-outline" href="mailto:info@epec.com.bd">✉ info@epec.com.bd</a>
      </div>
      <p class="form-note" style="margin-top:14px">*Response-time promise to be confirmed by EPEC before launch (SRS OQ-7). Prototype submits locally only — the build stores to the quotations inbox and emails sales.</p>
    </div>
  </div>
</div></div></section>"""

# ---------- PAGE: 404 ----------
nf_body = f"""
<section class="section"><div class="wrap">
  <div class="nf-card reveal in">
    <div class="nf-code">404</div>
    <h2 class="title" style="font-size:28px">Page not <span class="hl">found</span></h2>
    <p style="margin:14px auto 26px;max-width:440px">The page you are looking for may have moved. Try one of these instead:</p>
    <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
      <a class="btn btn-cta" href="index.html">← Back Home</a>
      <a class="btn btn-outline" href="projects.html">Browse Projects</a>
      <a class="btn btn-outline" href="get-quotation.html">Get a Quotation</a>
    </div>
  </div>
</div></section>"""

# ---------- PAGES: About sub-menus (separate pages) ----------
TEAMU = "https://epec.appvaley.com/uploads/team/"
AWARDU = "https://epec.appvaley.com/uploads/award/"
ABOUT_LINKS = [
    ("company-profile.html", "Company Profile"),
    ("mission-vision-values.html", "Mission, Vision &amp; Values"),
    ("message-from-md.html", "Message from the MD"),
    ("leadership-team.html", "Leadership &amp; Team"),
    ("board-of-directors.html", "Board of Directors"),
    ("awards-certifications.html", "Awards &amp; Certifications"),
]

def about_side(active):
    links = "".join(
        f'<a class="doc-side-link{" on" if href == active else ""}" href="{href}">{label} <span>→</span></a>'
        for href, label in ABOUT_LINKS)
    return f'<div class="side-card"><h3>About EPEC</h3>{links}</div>'

ABOUT_CTA = """
    <div class="side-card" style="background:linear-gradient(150deg,#0E2E50,#143A5E);color:#D5E2F0">
      <h3 style="color:#fff">Discuss your project</h3>
      <p style="font-size:14.5px;color:#B9CCE2">Send drawings or a BOQ — our engineers respond with pricing within 1 working day.</p>
      <div class="side-actions"><a class="btn btn-cta" href="get-quotation.html">Get a Quotation →</a></div>
    </div>"""

def about_crumbs(page):
    return f'<a href="index.html">Home</a><span class="sep">›</span><span>About</span><span class="sep">›</span><span>{page}</span>'

company_body = hero(
    about_crumbs("Company Profile"),
    'Company <span class="hl">Profile</span>',
    'Environmental Protection Engineering &amp; Consultants Ltd — contracting and construction management since 2004, headquartered in Uttara, Dhaka.') + f"""
<section class="section" style="padding-top:44px"><div class="wrap"><div class="doc-layout">
  <div class="doc-body">
    <div class="d-main-img" style="margin-bottom:28px"><img src="assets/team/team-group.jpg" alt="EPEC leadership and team together at the head office" loading="lazy" width="1600" height="1067"></div>
    <p>Environmental Protection Engineering &amp; Consultants Ltd (EPEC) is a contracting and construction management firm, founded in 2004 and located at Uttara, Dhaka. We offer personalised, professional service in a cost-effective and timely approach — without sacrificing quality. In today's competitive market, repeat customers make up 90% of our clientele, returning to us for everything from renovations to full buildings.</p>
    <h2>What we do</h2>
    <ul>
      <li>{CHECK}<b>EPEC Steel Building</b> — planning &amp; design, fabrication, transportation &amp; erection, delivery &amp; maintenance</li>
      <li>{CHECK}<b>Construction Management</b> — planning, drawings &amp; documentation, implementation, handover &amp; maintenance</li>
      <li>{CHECK}<b>EPEC Real Estate Ltd</b> — acquisition, planning &amp; design, construction and handover</li>
      <li>{CHECK}<b>EPEC Design Studio</b> — interior design, wooden &amp; MS furniture, stairs, railings, grills and main gates</li>
      <li>{CHECK}<b>Trading &amp; E-Commerce</b> — durable, standard-quality products with safe delivery via Steel Bazar</li>
    </ul>
    <h2>How we deliver</h2>
    <p>Our engineers plan every stage before steel is cut: drawings and documentation first, fabrication at our Tangail factories under QA inspection, then transportation and on-site erection by EPEC crews — closing with documented handover and maintenance support.</p>
    <p style="font-size:12.5px;color:var(--muted)">*Repeat-clientele figure per company profile — to be re-verified before launch (SRS OQ-7). Final copy and imagery are managed in the CMS and migrated from the current database in the build phase.</p>
  </div>
  <div>
    {about_side("company-profile.html")}
    <div class="side-card"><h3>EPEC at a glance</h3>
      <table class="spec-table" style="border:0;box-shadow:none;background:none">
        <tr><th>Founded</th><td>2004</td></tr>
        <tr><th>Head office</th><td>Uttara, Dhaka</td></tr>
        <tr><th>Factories</th><td>Tangail (2)</td></tr>
        <tr><th>Motto</th><td>“We Deliver”</td></tr>
      </table>
    </div>
        <h2 style="margin-top:36px">Downloads</h2>
    <p style="margin-bottom:18px">Company documents for consultants, contractors and clients.</p>
    <div style="display:grid;gap:16px;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));margin-bottom:30px">
      <div class="side-card"><h3>Company Profile</h3><p style="font-size:14px">Who we are, what we do, factories and contact details (PDF, 2 pages).</p><div class="side-actions"><a class="btn btn-navy btn-sm" href="assets/epec-company-profile.pdf" download>⬇ Download PDF</a></div></div>
      <div class="side-card"><h3>PEB Specifications</h3><p style="font-size:14px">Typical design parameters, materials and standards for our pre-engineered buildings (PDF).</p><div class="side-actions"><a class="btn btn-outline btn-sm" href="assets/peb-specifications.pdf" download>⬇ Download PDF</a></div></div>
      <div class="side-card"><h3>QC &amp; HSE Statement</h3><p style="font-size:14px">Quality control and health, safety &amp; environment commitments (PDF).</p><div class="side-actions"><a class="btn btn-outline btn-sm" href="assets/qc-hse-statement.pdf" download>⬇ Download PDF</a></div></div>
    </div>
    {ABOUT_CTA}
  </div>
</div></div></section>
{CTA}"""

mission_body = hero(
    about_crumbs("Mission, Vision &amp; Values"),
    'Mission, Vision <span class="hl">&amp; Values</span>',
    'The principles behind every EPEC steel building — safely delivered, on time, without compromise.') + f"""
<section class="section" style="padding-top:44px"><div class="wrap"><div class="doc-layout">
  <div class="doc-body">
    <h2 style="margin-top:0">Our Mission</h2>
    <p>To safely deliver any project, any time, in any environment for our customers, shareholders, employees, and the communities we serve. Our mission defines what we set out to do each day.</p>
    <h2>Our Vision</h2>
    <p>To be the country's Contractor and Employer of Choice by safely and consistently delivering successful and innovative projects and services anywhere in the country. To that end, EPEC Ltd's motto is simply: <b>“We Deliver.”</b></p>
    <h2>Our Values</h2>
    <ul class="values-list">
      <li>{CHECK}<b>Quality, Safety &amp; Environment</b> — the highest standards in every project, with safety, sustainability and environmental responsibility first.</li>
      <li>{CHECK}<b>People &amp; Relationships</b> — an open, collaborative workplace built on mutual trust, respect and shared success.</li>
      <li>{CHECK}<b>Transparency &amp; Accountability</b> — honesty, discipline and clear communication in all our business.</li>
      <li>{CHECK}<b>Risk Awareness</b> — proactive, best-in-class risk management for project reliability and safety.</li>
      <li>{CHECK}<b>Integrity</b> — strong ethical values, doing the right thing in every situation.</li>
      <li>{CHECK}<b>Financial Responsibility</b> — managing resources efficiently for sustainable stakeholder value.</li>
    </ul>
    <p>These values are operational, not decorative: they shape how we plan, fabricate, erect and hand over every building — and they are why most of our work comes from returning clients.</p>
  </div>
  <div>
    {about_side("mission-vision-values.html")}
    {ABOUT_CTA}
  </div>
</div></div></section>
{CTA}"""

md_body = hero(
    about_crumbs("Message from the MD"),
    'Message from <span class="hl">the MD</span>',
    'Executive involvement and genuine client satisfaction — a note from our Managing Director.') + f"""
<section class="section" style="padding-top:44px"><div class="wrap"><div class="doc-layout">
  <div class="doc-body">
    <div class="md-feature">
      <img src="https://epecinc.com/wp-content/uploads/2026/04/IMG_0508-2048x1365-1-768x512.jpg" alt="Engr. S. M. Shahjaman Shameem, Managing Director" loading="lazy">
      <div class="md-feature-info">
        <span class="md-role">Managing Director</span>
        <h2>Engr. S. M. Shahjaman Shameem</h2>
        <p>Executive sponsor for every EPEC project — from the first drawing to final handover.</p>
        <div class="md-chips">
          <span class="md-chip">Head Office · Uttara, Dhaka</span>
          <span class="md-chip">Factories · Tangail</span>
          <span class="md-chip">Est. 2004</span>
        </div>
      </div>
    </div>
    <p class="md-quote"><span class="qm">“</span>Our commitment is executive involvement and genuine client satisfaction. When we promise a date, we build backwards from it — safely, transparently, and without compromise.<span>”</span></p>
    <p style="margin-top:26px">Every EPEC project carries executive attention from first drawing to final handover. Our clients return to us — project after project — because we keep our dates, protect their budgets and never hide a problem behind paperwork.</p>
    <p>With two factories in Tangail and an established head office in Uttara, we control quality where it matters most: in design, fabrication and erection. That is how we continue to deliver steel buildings our clients can trust for decades.</p>
    <div class="md-sign">
      <span class="md-sign-name">Engr. S. M. Shahjaman Shameem</span>
      <span>Managing Director, EPEC</span>
    </div>
  </div>
  <div>
    {about_side("message-from-md.html")}
    <div class="side-card md-office">
      <h3>Office of the MD</h3>
      <p>Questions for leadership, partnership or project matters — reach the MD's office directly.</p>
      <div class="side-actions">
        <a class="btn btn-navy" href="get-quotation.html">Get a Quotation</a>
        <a class="btn btn-outline" href="leadership-team.html">Meet the Leadership Team</a>
      </div>
    </div>
    {ABOUT_CTA}
  </div>
</div></div></section>
{CTA}"""

TEAM = [
    ("Mrs. Mahmuda Khatun Tamanna", "Chairman", "assets/team/chairman-mahmuda.jpg"),
    ("Engr. S. M. Shahjaman Shameem", "Managing Director", "https://epecinc.com/wp-content/uploads/2026/04/IMG_0508-2048x1365-1-768x512.jpg"),
    ("Md Solaiman Akhter", "Director, Business Development &amp; Operations", "https://epecinc.com/wp-content/uploads/2026/04/IMG_0530-2048x1365-1-768x512.jpg"),
    ("Engr. Md. Mahmudul Alam", "Director", "65f524754ec57.jpg"),
    ("Engr. Tahazzibul Munir", "Director (Marketing)", "663098bf96e85.png"),
    ("Engr. Atiqur Rahman", "Director", "https://epecinc.com/wp-content/uploads/2026/04/IMG_0576-2048x1365-1-768x512.jpg"),
    ("Engr. Kamal Hossain", "Director", "https://epecinc.com/wp-content/uploads/2026/04/IMG_0581-2048x1365-1-768x512.jpg"),
    ("Engr. Md. Abdul Malek", "Advisor", "https://epecinc.com/wp-content/uploads/2026/04/IMG_0597-2048x1365-1-768x512.jpg"),
    ("Md. Mosharof Hossen", "GM, Finance &amp; Accounts", "https://epecinc.com/wp-content/uploads/2026/04/IMG_0549-2048x1365-1-768x512.jpg"),
    ("Md. Sahinur Jaman (Babu)", "Manager, Finance &amp; Accounts", "https://epecinc.com/wp-content/uploads/2026/04/IMG_0550-2048x1365-1-768x512.jpg"),
]

def timg(img):
    return img if img.startswith(("http", "assets/")) else TEAMU + img

def person(name, role, img):
    return f'<article class="person"><img src="{timg(img)}" alt="{name}, {role}" loading="lazy"><div class="person-body"><b>{name}</b><span>{role}</span></div></article>'

def md_person(name, role, img):
    if role == "Managing Director":
        return (f'<article class="person featured"><img src="{timg(img)}" alt="{name}, {role}" loading="lazy">'
                f'<div class="person-body"><b>{name}</b><span>{role}</span>'
                f'<p>Executive sponsor for every project — read his message to clients and partners.</p>'
                f'<a class="md-link" href="message-from-md.html">Message from the MD →</a></div></article>')
    return person(name, role, img)

leadership_body = hero(
    about_crumbs("Leadership &amp; Team"),
    'Leadership <span class="hl">&amp; Team</span>',
    'The people behind EPEC’s delivery — executive leadership, directors and resident engineers on site.') + f"""
<section class="section" style="padding-top:44px"><div class="wrap">
  <div class="team-grid wide">
    {"".join(md_person(n, r, i) for n, r, i in TEAM)}
  </div>
  <div class="doc-layout" style="margin-top:44px">
    <div class="doc-body">
      <h2 style="margin-top:0">Our wider engineering team</h2>
      <p>Behind our leadership, EPEC's engineers and site teams deliver projects across Bangladesh:</p>
      <ul>
        <li>{CHECK}<b>Engr. Rakibul Islam</b> — Deputy Chief Engineer</li>
        <li>{CHECK}<b>Engr. Atiqur Rahman</b> — Resident Engineer</li>
        <li>{CHECK}<b>Engr. Md. Atiqur Rahman Parvez</b> — Resident Engineer</li>
      </ul>
      <p>Team profiles, photographs and designations are managed in the CMS (Team module) and published here from the migrated database.</p>
    </div>
    <div>
      {about_side("leadership-team.html")}
      {ABOUT_CTA}
    </div>
  </div>
</div></div></section>
{CTA}"""

board_body = hero(
    about_crumbs("Board of Directors"),
    'Board of <span class="hl">Directors</span>',
    'The governing body behind EPEC — oversight, strategy and accountability at the top of the company.') + f"""
<section class="section" style="padding-top:44px"><div class="wrap"><div class="doc-layout">
  <div class="doc-body">
    <div class="md-feature">
      <img src="assets/team/chairman-mahmuda.jpg" alt="Mrs. Mahmuda Khatun Tamanna, Chairman" loading="lazy">
      <div class="md-feature-info">
        <span class="md-role">Chairman</span>
        <h2>Mrs. Mahmuda Khatun Tamanna</h2>
        <p>Chairman of the Board — strategic oversight and governance for EPEC's growth in Bangladesh and beyond.</p>
        <div class="md-chips"><span class="md-chip">Board of Directors</span><span class="md-chip">Est. 2004</span></div>
      </div>
    </div>
    <div class="team-grid">
      {"".join(md_person(n, r, i) for n, r, i in TEAM[1:8])}
    </div>
    <p style="margin-top:22px">The Board sets EPEC's direction — quality, safety and compliance standards, financial discipline, and long-term value for clients, employees and shareholders. Day-to-day leadership is profiled on our <a href="leadership-team.html">Leadership &amp; Team</a> page.</p>
  </div>
  <div>
    {about_side("board-of-directors.html")}
    {ABOUT_CTA}
  </div>
</div></div></section>
{CTA}"""

awards_body = hero(
    about_crumbs("Awards &amp; Certifications"),
    'Awards &amp; <span class="hl">Certifications</span>',
    'Recognition of the quality and discipline behind every EPEC steel building.') + f"""
<section class="section" style="padding-top:44px"><div class="wrap"><div class="doc-layout">
  <div class="doc-body">
    <div class="award-logos" style="margin:0 0 30px">
      <figure><img src="{AWARDU}iso-logo.png" alt="ISO certification" loading="lazy"></figure>
      <figure><img src="{AWARDU}logo-2.png" alt="Award partner logo" loading="lazy"></figure>
      <figure><img src="{AWARDU}63905fa70040e.png" alt="Certification" loading="lazy"></figure>
      <figure><img src="https://epec.appvaley.com/uploads/award65388fca6fdcb.jpg" alt="Award" loading="lazy"></figure>
    </div>
    <p>EPEC's certifications and awards reflect a simple operating discipline: documented quality with health, safety and environment at every stage — from raw material selection and fabrication in Tangail to erection and handover on site.</p>
    <h2>What this means for clients</h2>
    <ul>
      <li>{CHECK}Certified materials and fabrication processes, inspected before dispatch</li>
      <li>{CHECK}QHSE commitment on every site — quality, health, safety and environment</li>
      <li>{CHECK}Documented handover with maintenance support after completion</li>
    </ul>
    <p style="font-size:12.5px;color:var(--muted)">Final award list, certificate images and verification are managed in the CMS (Awards module) and confirmed with EPEC before launch.</p>
  </div>
  <div>
    {about_side("awards-certifications.html")}
    {ABOUT_CTA}
  </div>
</div></div></section>
{CTA}"""

# ---------- PAGES: Services (separate pages) ----------
SVC_LINKS = [
    ("service-steel-building.html", "EPEC Steel Building", "steel-building"),
    ("service-construction-management.html", "Construction Management", "construction-management"),
    ("service-real-estate.html", "EPEC Real Estate Ltd", "real-estate"),
    ("service-design-studio.html", "EPEC Design Studio", "design-studio"),
    ("service-trading.html", "Trading &amp; E-Commerce", "trading"),
    ("service-fabricated-steel-supply.html", "Fabricated Steel Supply", "fabricated-steel-supply"),
    ("service-construction-components-export.html", "Construction Components Export", "construction-components-export"),
    ("service-project-site-coordination.html", "Project &amp; Site Coordination", "project-site-coordination"),
    ("service-industrial-steel-solutions.html", "Industrial Steel Solutions", "industrial-steel-solutions"),
]

def svc_side(active):
    links = "".join(
        f'<a class="doc-side-link{" on" if href == active else ""}" href="{href}">{label} <span>→</span></a>'
        for href, label, _ in SVC_LINKS)
    return f'<div class="side-card"><h3>Our Services</h3>{links}</div>'

def svc_cta(slug):
    return f"""
    <div class="side-card" style="background:linear-gradient(150deg,#0E2E50,#143A5E);color:#D5E2F0">
      <h3 style="color:#fff">Discuss your building</h3>
      <p style="font-size:14.5px;color:#B9CCE2">Send drawings or a BOQ — our engineers respond with pricing within 1 working day.</p>
      <div class="side-actions"><a class="btn btn-cta" href="get-quotation.html?service={slug}">Get a Quotation →</a></div>
    </div>"""

def svc_page(filename, label, h1, lead, img, alt, intro, included, steps, work, extra=""):
    slug = next(s for f, _, s in SVC_LINKS if f == filename)
    inc = "".join(f"<li>{CHECK}{i}</li>" for i in included)
    steps_html = "".join(
        f'<div class="step-row"><span class="n">{i:02d}</span><div><h4>{t}</h4><p>{d}</p></div></div>'
        for i, (t, d) in enumerate(steps, 1))
    work_html = "".join(
        f'<a class="g-item" href="{UPL}{im}" target="_blank" rel="noopener"><img src="{UPL}{im}" alt="{cap}" loading="lazy"><span class="g-cap">{cap}</span></a>'
        for im, cap in work)
    crumbs = f'<a href="index.html">Home</a><span class="sep">›</span><span>Services</span><span class="sep">›</span><span>{label}</span>'
    return hero(crumbs, h1, lead) + f"""
<section class="section" style="padding-top:44px"><div class="wrap"><div class="doc-layout">
  <div class="doc-body">
    <div class="d-main-img" style="margin-bottom:28px"><img src="{img}" alt="{alt}" loading="lazy"></div>
    <p>{intro}</p>
    <h2>What's included</h2>
    <ul>{inc}</ul>
    <h2>Our process</h2>
    {steps_html}
    {extra}
    <h2>Recent work</h2>
    <div class="g-grid">{work_html}</div>
    <p style="font-size:12.5px;color:var(--muted);margin-top:18px">Service copy and photos are managed in the CMS (Services module) and migrated from the current database in the build phase.</p>
  </div>
  <div>
    {svc_side(filename)}
    {svc_cta(slug)}
  </div>
</div></div></section>
{CTA}"""

EST_HTML = '<div class="estimator" id="estimator">\n      <h3>Steel Building Cost Estimator</h3>\n      <p class="form-note" style="margin-bottom:16px">Instant indicative budget for a steel building in Bangladesh — adjust the inputs and we will price it exactly from your drawings.</p>\n      <form id="estForm">\n        <div class="form-grid">\n          <div class="field"><label for="estArea">Building size (sqft)</label><input id="estArea" type="number" min="1000" step="1000" value="60000"></div>\n          <div class="field"><label for="estType">Building use</label><select id="estType"><option value="warehouse">Warehouse (PEB)</option><option value="factory">Industrial factory</option><option value="commercial">Commercial complex</option><option value="cold">Cold storage</option></select></div>\n          <div class="field"><label for="estHeight">Eave height</label><select id="estHeight"><option value="lt6">Up to 6 m</option><option value="6-9" selected>6–9 m</option><option value="9-12">9–12 m</option><option value="12+">Over 12 m</option></select></div>\n          <div class="field"><label for="estCladding">Wall cladding</label><select id="estCladding"><option value="metal" selected>Metal sheet</option><option value="sandwich">Sandwich panel</option><option value="rcc">RCC / brick wall</option></select></div>\n        </div>\n      </form>\n      <p style="margin-top:18px">Indicative range<br><span class="est-out" id="estOut">৳ –</span><br><span class="form-note" id="estOutSub">Enter your building size to see an indicative range.</span></p>\n      <a class="btn btn-cta" id="estQuoteBtn" href="get-quotation.html?service=steel-building" style="margin-top:16px">Get Exact Quotation →</a>\n      <p class="est-note">Indicative only, for budgeting. Your final price depends on the structural design, steel tonnage, foundations, location and current steel rates \\u2014 our engineers confirm it from your drawing or BOQ within 1 working day.</p>\n    </div>\n'

svc_steel_body = svc_page(
    "service-steel-building.html", "EPEC Steel Building",
    'EPEC <span class="hl">Steel Building</span>',
    'Planning, fabrication, transportation and erection of pre-engineered steel buildings — executed in-house, on time, without compromising quality.',
    "assets/slider-1.jpg", "Steel building erection at dusk by EPEC",
    "From the first structural drawing to the final bolt, EPEC Steel Building delivers complete pre-engineered buildings for factories, warehouses, power plants and commercial facilities across Bangladesh.",
    ["Planning &amp; Design — structural engineering and shop drawings in-house",
     "Fabrication — precision fabrication at our Tangail factories under QA inspection",
     "Transportation &amp; Erection — safe logistics and fast on-site erection by EPEC crews",
     "Delivery &amp; Maintenance — documented handover with ongoing support"],
    [("Planning &amp; Design", "Site study, loads and codes, structural design, shop drawings and documentation — reviewed with you before a single plate is cut."),
     ("Fabrication", "Steel members fabricated, blast-cleaned, painted and inspected at our Tangail factories."),
     ("Transportation &amp; Erection", "Members transported to site and erected safely to programme by experienced EPEC crews."),
     ("Delivery &amp; Maintenance", "Documented handover, then ongoing maintenance support — the reason clients return.")],
    [("638f06af38c21.jpg", "AK Khan Power Plant · 15,000 sqft"),
     ("638f0e217b6d9.jpg", "Bangladesh Auto Industries · 323,000 sqft"),
     ("638f3984434f8.jpg", "Aramit Thai Aluminium · 300,000 sqft")], extra=EST_HTML)

svc_cm_body = svc_page(
    "service-construction-management.html", "Construction Management",
    'Construction <span class="hl">Management</span>',
    'End-to-end project management — planning, documentation, implementation and handover handled by EPEC.',
    "assets/slider-3.jpg", "Large-scale construction managed by EPEC",
    "EPEC's construction management arm runs your project the way we run our own steel buildings: planned backwards from the handover date, documented at every stage, and supervised on site by our resident engineers.",
    ["Planning &amp; Designing — programme, budget and risk planning before work starts",
     "Drawings &amp; Project Documentation — complete, controlled project records",
     "Construction &amp; Implementation — supervised execution to specification and schedule",
     "Handover &amp; Maintenance — documented handover with aftercare support"],
    [("Consultation &amp; Planning", "We study your site, scope and deadline, then build the programme and budget around them."),
     ("Drawings &amp; Documentation", "Designs, drawings and approvals are coordinated and documented before mobilisation."),
     ("Implementation", "Resident engineers supervise execution daily — quality, safety and progress reported transparently."),
     ("Handover &amp; Maintenance", "Snag-free documented handover, followed by responsive maintenance support.")],
    [("638f0e217b6d9.jpg", "Bangladesh Auto Industries · Mirsharai EZ"),
     ("638f3672ddefb.jpg", "Avesta Aluminium · Narayanganj"),
     ("638f06af38c21.jpg", "AK Khan Power Plant · Chittagong")])

svc_re_body = svc_page(
    "service-real-estate.html", "EPEC Real Estate Ltd",
    'EPEC <span class="hl">Real Estate Ltd</span>',
    'Acquisition, planning, construction and handover — one accountable partner for your development.',
    "assets/slider-2.jpg", "Completed industrial building by EPEC Real Estate",
    "EPEC Real Estate Ltd applies the group's engineering discipline to development projects: sound acquisition advice, rigorous planning and construction management, and clean documented handover.",
    ["Acquisition — site and asset assessment with engineering due diligence",
     "Planning &amp; Designing — feasibility, drawings and approvals coordination",
     "Construction &amp; Implementation — managed build to programme and specification",
     "Handover &amp; Maintenance — documented transfer with aftercare support"],
    [("Acquisition", "Sites and assets assessed for structural, logistical and commercial suitability."),
     ("Planning &amp; Design", "Feasibility, design development and documentation handled end-to-end."),
     ("Construction", "Managed construction with EPEC resident-engineer supervision."),
     ("Handover", "Documented handover and maintenance support after completion.")],
    [("638f029539cfa.jpg", "AKK Pen-Fabric Unit 02 · 120,000 sqft"),
     ("638f014d852d0.jpg", "AKK Pen-Fabric Unit 01 · 115,000 sqft"),
     ("638f039b36495.jpg", "AK Khan Bamboo Furniture · 60,000 sqft")])

svc_ds_body = svc_page(
    "service-design-studio.html", "EPEC Design Studio",
    'EPEC <span class="hl">Design Studio</span>',
    'Interior design, custom furniture and metalwork — designed and fabricated in-house.',
    f"{UPL}638f039b36495.jpg", "EPEC Design Studio project work",
    "EPEC Design Studio brings the group's fabrication strength indoors: offices, homes, kitchens, commercial spaces and factories designed, visualised and fitted out by our own team.",
    ["Interior Design — office, home &amp; kitchen, commercial &amp; factory decoration",
     "Wooden &amp; MS furniture, stair, railing, grill and main gate fabrication",
     "Drawings &amp; 3D animations — see your space before we build it",
     "Turnkey fit-out — supplied, installed and handed over by EPEC"],
    [("Brief &amp; Concept", "We study how you use the space, then develop the design direction with you."),
     ("Design &amp; Visualisation", "Drawings and 3D animations let you approve every detail before fabrication."),
     ("Fabrication &amp; Fit-out", "Furniture and metalwork fabricated in-house, then installed by our crews."),
     ("Handover", "Clean documented handover with aftercare support.")],
    [("638f039b36495.jpg", "AK Khan Bamboo Furniture Project"),
     ("638f06af38c21.jpg", "AK Khan Power Plant"),
     ("638f3672ddefb.jpg", "Avesta Aluminium Ltd")])

svc_trading_body = svc_page(
    "service-trading.html", "Trading &amp; E-Commerce",
    'Trading &amp; <span class="hl">E-Commerce</span>',
    'Durable, standard-quality products with easy transfer and safe delivery — via our Steel Bazar online store.',
    UPL + "638f3672ddefb.jpg", "Steel products supplied by EPEC Trading",
    "EPEC Trading supplies durable, standard-quality products for construction and industry, with easy ordering through our Steel Bazar online store and safe nationwide delivery.",
    ["Durable products — standard quality, sourced and checked by EPEC",
     "Easy transfer — simple ordering and payment through Steel Bazar",
     "Safe delivery — carefully packed, tracked transport to your site or door",
     "After-sales support from the EPEC team"],
    [("Browse Steel Bazar", "Visit steel-bazar.com to see current products and pricing."),
     ("Enquire or Order Online", "Place your order online or talk to our team for bulk requirements."),
     ("Safe Delivery", "Products packed and transported safely to your site anywhere in Bangladesh."),
     ("Support", "EPEC after-sales support whenever you need it.")],
    [("638f3672ddefb.jpg", "Avesta Aluminium supplied project"),
     ("638f06af38c21.jpg", "AK Khan Power Plant"),
     ("638f3984434f8.jpg", "Aramit Thai Aluminium")])

svc_fab_body = svc_page(
    "service-fabricated-steel-supply.html", "Fabricated Steel Supply",
    'Fabricated Steel <span class="hl">Supply</span>',
    'High-quality fabricated steel structures and components — fabricated in Bangladesh, supplied for projects at home and worldwide.',
    "https://epecinc.com/wp-content/uploads/2026/05/factory-workers-handling-metal-parts-together-768x512.jpg", "EPEC factory workers handling fabricated steel parts",
    "We supply high-quality fabricated steel structures and construction components from our Bangladesh factories to support commercial and industrial projects across Bangladesh — and, through EPEC Inc in New York, across the USA. Durability, precision and reliable delivery come standard with every shipment.",
    ["Fabricated steel structures — beams, columns, trusses and built-up sections to drawing",
     "Precision fabrication — dimensions, hole accuracy and surface finish checked before dispatch",
     "Export packing &amp; documentation — seaworthy packing with complete shipping papers",
     "Reliable delivery — planned around your erection programme, in Bangladesh or the USA"],
    [("Enquiry &amp; Drawing Review", "Send drawings or a BOQ — we confirm sections, tonnage and pricing within 1 working day."),
     ("Fabrication &amp; QC", "Members fabricated at our Tangail factories under dimensional and weld inspection."),
     ("Packing &amp; Dispatch", "Seaworthy or economy packing, labelled by erection sequence, with full documentation."),
     ("Delivery &amp; Support", "Delivered to site or port on programme, with erection guidance from our engineers.")],
    [("638f06af38c21.jpg", "Fabricated structure — AK Khan Power Plant"),
     ("638f3672ddefb.jpg", "Fabricated members — Avesta Aluminium"),
     ("638f3984434f8.jpg", "Fabricated steel — Aramit Thai Aluminium")])

svc_exp_body = svc_page(
    "service-construction-components-export.html", "Construction Components Export",
    'Construction Components <span class="hl">Export</span>',
    'Reliable construction materials and components exported from Bangladesh — quality checked, export packed, delivered on programme.',
    "https://epecinc.com/wp-content/uploads/2026/05/building-construction-768x531.jpg", "Construction components export by EPEC",
    "We export and deliver reliable construction materials and components tailored to commercial and industrial projects — fabricated and sourced in Bangladesh, quality-checked by EPEC engineers, and delivered through EPEC Inc to projects in the USA and the region.",
    ["Steel components &amp; fabricated parts — plates, sections, connections and assemblies",
     "Sourcing &amp; consolidation — multiple items combined into one reliable shipment",
     "Export packing — seaworthy packing, clear marking and complete documentation",
     "Programme delivery — aligned to your construction schedule, not ours"],
    [("Requirement &amp; Quotation", "Share your BOQ or item list — itemised pricing within 1 working day."),
     ("Sourcing &amp; QC", "Materials sourced and inspected against specification before packing."),
     ("Packing &amp; Export", "Seaworthy packing, labelling and complete export documentation."),
     ("Delivery", "Shipped to port or site on programme, coordinated through EPEC Inc.")],
    [("638f039b36495.jpg", "Components supplied — AK Khan Bamboo project"),
     ("638f06af38c21.jpg", "Export-grade structure — AK Khan Power Plant"),
     ("638f014d852d0.jpg", "Industrial facility components — AKK Pen-fabric")])

svc_coord_body = svc_page(
    "service-project-site-coordination.html", "Project &amp; Site Coordination",
    'Project &amp; Site <span class="hl">Coordination</span>',
    'End-to-end coordination, procurement support and site management — quality controlled, on programme, at every stage.',
    "https://epecinc.com/wp-content/uploads/2026/05/architect-designing-new-project-768x513.jpg", "EPEC engineers coordinating a project",
    "We provide end-to-end project coordination, procurement support and construction management services to ensure smooth, efficient execution from concept to commissioning. Our team focuses on quality control, timely delivery and operational excellence at every stage.",
    ["Programme &amp; coordination — master schedule, milestones and transparent reporting",
     "Procurement support — materials and subcontractors coordinated to programme",
     "Site supervision — resident engineers controlling quality and safety daily",
     "Handover management — documentation, snagging and smooth takeover"],
    [("Mobilisation &amp; Plan", "Team, programme and communication plan established within days of award."),
     ("Coordination &amp; Procurement", "Materials, drawings and subcontractors coordinated to the master programme."),
     ("Site Execution Control", "Daily supervision of quality, safety and progress, reported transparently."),
     ("Handover", "Documented handover with complete project records.")],
    [("638f06af38c21.jpg", "Coordinated erection — AK Khan Power Plant"),
     ("638f3672ddefb.jpg", "Site coordination — Avesta Aluminium"),
     ("638f3984434f8.jpg", "Site delivery — Aramit Thai Aluminium")])

svc_ind_body = svc_page(
    "service-industrial-steel-solutions.html", "Industrial Steel Solutions",
    'Industrial Steel <span class="hl">Solutions</span>',
    'Customised steel fabrication for warehouses, factories and commercial infrastructure — engineered for strength and efficiency.',
    "https://epecinc.com/wp-content/uploads/2026/05/interior-view-steel-factory-768x512.jpg", "Industrial steel fabrication solutions by EPEC",
    "We provide customised steel fabrication solutions for warehouses, factories and commercial infrastructure projects — in Bangladesh and, through EPEC Inc, across the USA. Every structure is designed for strength, durability and efficient project performance.",
    ["Custom fabrication — warehouses, factories, sheds and commercial structures",
     "Structural design support — loads, spans and foundations engineered together",
     "Plant &amp; machinery steel — platforms, mezzanines, gantries and supports",
     "Erection supervision — safe, programmed installation by EPEC crews"],
    [("Requirement Study", "Use, spans, loads and site conditions studied with your team."),
     ("Design &amp; Estimate", "Structural scheme and itemised estimate within 1 working day."),
     ("Fabrication", "Custom members fabricated at Tangail under QA inspection."),
     ("Erection &amp; Handover", "Programmed erection and documented handover.")],
    [("638f3984434f8.jpg", "Industrial steel — Aramit Thai Aluminium"),
     ("638f06af38c21.jpg", "Industrial facility — AK Khan Power Plant"),
     ("638f3672ddefb.jpg", "Factory steelwork — Avesta Aluminium")])



tender_body = hero(
    '<a href="index.html">Home</a><span class="sep">\u203a</span><span>Tender &amp; BOQ</span>',
    'Tender &amp; <span class="hl">BOQ</span> Submissions',
    'Contractors and consultants: submit your BOQ enquiry through our guided form \u2014 itemised pricing from our engineers within 1 working day.') + f"""
<section class="section" style="padding-top:44px"><div class="wrap"><div class="doc-layout">
  <div class="doc-body">
    <h2 style="margin-top:0">How tender pricing works</h2>
    <div class="next-steps">
      <div class="next-step"><span class="n">1</span><div><b>Submit your BOQ &amp; drawings</b><p>Use the guided quotation form \u2014 structure, quantities and specifications in one place.</p></div></div>
      <div class="next-step"><span class="n">2</span><div><b>Itemised pricing</b><p>Our engineers study your documents and respond with itemised rates, usually within 1 working day.</p></div></div>
      <div class="next-step"><span class="n">3</span><div><b>Clarification &amp; award</b><p>We clarify scope, attend pre-bid meetings where required, and support award through handover.</p></div></div>
    </div>
    <h2>Documents to include</h2>
    <ul>
      <li>{CHECK}<span>BOQ / bill of quantities with item descriptions and units</span></li>
      <li>{CHECK}<span>Structural drawings (GA, sections) or concept sketch with dimensions</span></li>
      <li>{CHECK}<span>Project location, site conditions and access constraints</span></li>
      <li>{CHECK}<span>Required programme \u2014 tender deadline and construction start</span></li>
      <li>{CHECK}<span>Any standards or specifications the pricing must follow (BNBC, ASTM, etc.)</span></li>
    </ul>
    <p>Files are kept confidential and used only to prepare your quotation. NDAs are available for competitive tenders \u2014 mention it in your submission.</p>
  </div>
  <div>
    <div class="side-card" style="background:linear-gradient(150deg,#0E2E50,#143A5E);color:#D5E2F0">
      <h3 style="color:#fff">Submit a tender enquiry</h3>
      <p style="font-size:14.5px;color:#B9CCE2">The guided form collects everything our engineers need \u2014 building type, dimensions, cladding, crane loads and timeline \u2014 and compiles your brief automatically.</p>
      <div class="side-actions"><a class="btn btn-cta" href="get-quotation.html?mode=adv">Open Guided Form \u2192</a></div>
    </div>
    <div class="side-card"><h3>Talk to tenders desk</h3>
      <div class="side-actions">
        <a class="btn btn-outline" href="tel:+8801713009928">\u260e +880 1713-009928</a>
        <a class="btn btn-outline" href="mailto:info@epec.com.bd">\u2709 info@epec.com.bd</a>
      </div>
    </div>
  </div>
</div></div></section>
{CTA}"""

track_body = hero(
    '<a href="index.html">Home</a><span class="sep">›</span><span>Track RFQ</span>',
    'Track Your <span class="hl">RFQ</span>',
    'Enter the reference from your confirmation email to see where your quotation request stands.') + f"""
<section class="section" style="padding-top:44px"><div class="wrap"><div class="form-layout">
  <div class="form-card">
    <h3 style="font-family:var(--font-display);color:var(--navy);text-transform:uppercase;font-size:19px;margin-bottom:8px">Request status</h3>
    <form id="trackForm">
      <div class="field"><label for="trackRef">Quotation reference <span class="req">*</span></label><input id="trackRef" required placeholder="EPEC-RFQ-2026-0000" style="text-transform:uppercase"></div>
      <button class="btn btn-cta" type="submit" style="margin-top:16px">Track Request →</button>
      <p class="form-note" id="trackErr" style="color:#d33;margin-top:10px" hidden>We could not find that reference in this demo. Try EPEC-RFQ-2026-0042.</p>
    </form>
    <div id="trackResult" hidden style="margin-top:26px">
      <h3 style="font-family:var(--font-display);color:var(--navy);text-transform:uppercase;font-size:17px;margin-bottom:6px">Reference <span id="trackRefOut" style="color:var(--cta-dark)"></span></h3>
      <p class="form-note" id="trackMeta" style="margin-bottom:16px"></p>
      <div class="next-steps">
        <div class="next-step"><span class="n">1</span><div><b>Received</b><p>Your request and attachments reached our engineering team.</p></div></div>
        <div class="next-step"><span class="n" style="background:var(--cta)">2</span><div><b>Under review</b><p>Drawings and scope are being studied for pricing.</p></div></div>
        <div class="next-step"><span class="n" style="opacity:.45">3</span><div><b>Quotation sent</b><p>Pricing will be emailed and confirmed by phone or WhatsApp.</p></div></div>
      </div>
    </div>
  </div>
  <div>
    <div class="side-card"><h3>Need to add details?</h3><p style="font-size:14.5px">Reply to your confirmation email with your reference number, or call us and quote it.</p><div class="side-actions"><a class="btn btn-outline" href="tel:+8801713009928">☎ +880 1713-009928</a></div></div>
  </div>
</div></div></section>
"""

# ---------- PAGES: News/Journal + Careers ----------
NEWS_A_IMG = UPL + "638f3672ddefb.jpg"

def news_card(img, date, title, excerpt):
    return f"""<article class="proj-card">
        <div class="proj-media"><span class="badge b-ongoing">{date}</span><img src="{img}" alt="{title}" loading="lazy"></div>
        <div class="proj-body"><h3><a href="news-article.html">{title}</a></h3>
          <p style="font-size:14.5px">{excerpt}</p>
          <div class="proj-foot"><a class="proj-quote" href="news-article.html">Read Article</a><span class="proj-arrow">{ARROW}</span></div></div>
      </article>"""

news_body = hero(
    '<a href="index.html">Home</a><span class="sep">›</span><span>News</span>',
    'News &amp; <span class="hl">Updates</span>',
    'Project milestones, company news and steel-building insights from EPEC.') + f"""
<section class="section" style="padding-top:44px"><div class="wrap">
  <div class="field" style="max-width:440px;margin-bottom:24px"><label for="newsSearch">Search news</label><input id="newsSearch" type="search" placeholder="Search headlines\u2026"></div>
    <div class="proj-grid">
    {news_card("assets/slider-3.jpg", "December 2026", "Bangladesh Auto Industries reaches new erection milestone in Mirsharai EZ", "Frame-by-frame steel erection continues to programme on the 323,000 sqft Unit 01 building, keeping the client's plant launch on track.")}
    {news_card("assets/slider-2.jpg", "November 2026", "EPEC launches redesigned website with online quotation requests", "Clients can now send drawings and BOQs through our new Get a Quotation flow and receive itemised pricing from our engineers.")}
    {news_card(NEWS_A_IMG, "October 2026", "Avesta Aluminium building progressing in Narayanganj", "The 65,000 sqft pre-engineered building for Avesta Aluminium is advancing through fabrication and site erection phases.")}
  </div>
  <p style="font-size:12.5px;color:var(--muted)">News articles are managed in the CMS (Pages → News) and published here from the migrated database.</p>
</div></div></section>
{CTA}"""

article_body = hero(
    '<a href="index.html">Home</a><span class="sep">›</span><a href="news.html">News</a><span class="sep">›</span><span>Article</span>',
    'Bangladesh Auto Industries reaches new <span class="hl">erection milestone</span>',
    'Mirsharai Economic Zone · December 2026 · EPEC Projects Team') + f"""
<section class="section" style="padding-top:44px"><div class="wrap"><div class="doc-layout">
  <div class="doc-body">
    <div class="d-main-img" style="margin-bottom:28px"><img src="assets/slider-3.jpg" alt="Steel construction panorama at Mirsharai" loading="lazy"></div>
    <p>Steel erection on the Bangladesh Auto Industries Unit 01 building in Mirsharai Economic Zone has reached its latest programme milestone, with large-span frames rising bay by bay across the 323,000 sqft footprint.</p>
    <p>Because fabrication at our Tangail factories runs ahead of erection, members arrive on site in sequence — keeping cranes productive and the client's plant-launch schedule intact. Our resident engineers supervise every lift, with documented QA at each stage.</p>
    <h2>What happens next</h2>
    <ul>
      <li>{CHECK}Remaining frames erected to programme</li>
      <li>{CHECK}Cladding and roofing follow behind erection</li>
      <li>{CHECK}Documented handover as per agreement</li>
    </ul>
    <p>Planning a factory or warehouse? <a href="get-quotation.html" style="color:var(--steel);font-weight:700">Send us your drawing or BOQ</a> for itemised pricing.</p>
  </div>
  <div>
    <div class="side-card"><h3>Recent News</h3>
      <a class="doc-side-link on" href="news-article.html">Bangladesh Auto erection milestone <span>→</span></a>
      <a class="doc-side-link" href="news.html">EPEC launches redesigned website <span>→</span></a>
      <a class="doc-side-link" href="news.html">Avesta Aluminium progressing <span>→</span></a>
      <a class="doc-side-link" href="news.html">All News <span>→</span></a>
    </div>
    {ABOUT_CTA}
  </div>
</div></div></section>
{CTA}"""

careers_body = hero(
    '<a href="index.html">Home</a><span class="sep">›</span><span>Careers</span>',
    'Work with <span class="hl">EPEC</span>',
    'Engineers, fabrication specialists and site teams — build what is next with us.') + f"""
<section class="section" style="padding-top:44px"><div class="wrap"><div class="doc-layout">
  <div class="doc-body">
    <h2 style="margin-top:0">Open positions</h2>
    <table class="spec-table">
      <tr><th>Site Engineer</th><td>Mirsharai Economic Zone project site · Full-time</td></tr>
      <tr><th>Fabrication Supervisor</th><td>Factory 1 — Karatia, Tangail · Full-time</td></tr>
      <tr><th>Sales Engineer (Steel Buildings)</th><td>Head Office — Uttara, Dhaka · Full-time</td></tr>
    </table>
    <h2>How to apply</h2>
    <p>Email your CV with the position title in the subject line to <a href="mailto:info@epec.com.bd" style="color:var(--steel);font-weight:700">info@epec.com.bd</a>. We review every application and contact shortlisted candidates.</p>
    <h2>Apply Online</h2>
    <p style="margin-bottom:16px">Send your CV \u2014 we review every application and contact shortlisted candidates.</p>
    <form class="apply-form" style="margin-bottom:28px">
      <div class="form-grid">
        <div class="field"><label>Full name <span class="req">*</span></label><input name="name" required minlength="2" placeholder="Your full name"></div>
        <div class="field"><label>Phone / WhatsApp <span class="req">*</span></label><input name="phone" required placeholder="+880 \u2026"></div>
        <div class="field"><label>Email <span class="req">*</span></label><input name="email" type="email" required placeholder="you@company.com"></div>
        <div class="field"><label>Position <span class="req">*</span></label><select name="position" required><option value="">Select a position\u2026</option><option>Site Engineer</option><option>Fabrication Supervisor</option><option>Sales Engineer (Steel Buildings)</option><option>General Application</option></select></div>
        <div class="field full"><label>Cover note <span style="text-transform:none;letter-spacing:0">(optional)</span></label><textarea name="message" rows="3" placeholder="Experience, qualifications\u2026"></textarea></div>
        <div class="field full"><label>CV / r\u00e9sum\u00e9 <span style="text-transform:none;letter-spacing:0">(PDF or DOC, max 5 MB)</span></label><input type="file" name="cv" accept=".pdf,.doc,.docx"></div>
      </div>
      <button class="btn btn-navy" type="submit" style="margin-top:16px">Submit Application \u2192</button>
    </form>
    <div class="mini-success" hidden><p><b>Application received (demo).</b> In production your CV goes straight to our HR inbox.</p></div>
    <h2>Life at EPEC</h2>
    <ul>
      <li>{CHECK}Work on landmark industrial projects across Bangladesh</li>
      <li>{CHECK}In-house design, fabrication and erection — learn the full chain</li>
      <li>{CHECK}Safety-first sites with resident-engineer supervision</li>
    </ul>
  </div>
  <div>
    <div class="side-card"><h3>Don't see your role?</h3>
      <p style="font-size:14.5px">Send your CV anyway — we keep strong candidates in mind for upcoming projects.</p>
      <div class="side-actions"><a class="btn btn-cta" href="mailto:info@epec.com.bd?subject=CV%20-%20EPEC%20Careers">Send CV →</a></div>
    </div>
    {ABOUT_CTA}
  </div>
</div></div></section>
{CTA}"""

PAGES = {
 "company-profile.html": ("Company Profile", "About EPEC — Environmental Protection Engineering & Consultants Ltd, steel building and construction management since 2004, Uttara Dhaka.", company_body),
 "mission-vision-values.html": ("Mission, Vision & Values", "EPEC mission, vision and company values — quality, health, safety, environment, transparency and integrity.", mission_body),
 "message-from-md.html": ("Message from the MD", "Message from Engr. S. M. Shahjaman Shameem, Managing Director of EPEC.", md_body),
 "leadership-team.html": ("Leadership & Team", "EPEC leadership and engineering team — chairman, managing director, directors and resident engineers.", leadership_body),
 "board-of-directors.html": ("Board of Directors", "Board of Directors of EPEC — Chairman Mrs. Mahmuda Khatun Tamanna, Managing Director Engr. S. M. Shahjaman Shameem and the directors behind the company.", board_body),
 "awards-certifications.html": ("Awards & Certifications", "EPEC awards and certifications recognising quality, safety and disciplined steel building delivery.", awards_body),
 "service-steel-building.html": ("EPEC Steel Building", "Planning, fabrication, transportation and erection of pre-engineered steel buildings by EPEC.", svc_steel_body),
 "service-construction-management.html": ("Construction Management", "EPEC construction management — planning, documentation, implementation, handover and maintenance.", svc_cm_body),
 "service-real-estate.html": ("EPEC Real Estate Ltd", "EPEC Real Estate Ltd — acquisition, planning, construction and handover.", svc_re_body),
 "service-design-studio.html": ("EPEC Design Studio", "EPEC Design Studio — interior design, wooden and MS furniture, stairs, railings, grills and gates.", svc_ds_body),
 "service-trading.html": ("Trading & E-Commerce", "EPEC Trading and Steel Bazar — durable standard-quality products with safe delivery.", svc_trading_body),
 "service-fabricated-steel-supply.html": ("Fabricated Steel Supply", "High-quality fabricated steel structures and components from Bangladesh, supplied worldwide by EPEC.", svc_fab_body),
 "service-construction-components-export.html": ("Construction Components Export", "Reliable construction materials and components exported from Bangladesh by EPEC.", svc_exp_body),
 "service-project-site-coordination.html": ("Project & Site Coordination", "End-to-end project coordination, procurement support and site management by EPEC.", svc_coord_body),
 "service-industrial-steel-solutions.html": ("Industrial Steel Solutions", "Customised steel fabrication for warehouses, factories and commercial infrastructure by EPEC.", svc_ind_body),
 "projects.html": ("Our Projects", "EPEC steel building and construction projects across Bangladesh — completed, ongoing and upcoming.", projects_body),
 "project-detail.html": ("AK Khan Power Plant", "AK Khan Power Plant, Chittagong — 15,000 sqft pre-engineered steel building by EPEC.", detail_body),
 "gallery.html": ("Gallery", "Photographs and videos from EPEC construction sites across Bangladesh.", gallery_body),
 "page.html": ("EPEC Steel Building", "Planning, fabrication, transportation and erection of pre-engineered steel buildings by EPEC.", svc_body),
 "sister-concern.html": ("Progati Steel", "Progati Steel — EPEC sister concern for steel supply and fabrication, Tangail.", sister_body),
 "contact.html": ("Contact Us", "Head office Uttara Dhaka and factories in Tangail — phones, emails, map and contact form.", contact_body),
 "get-quotation.html": ("Get a Quotation", "Request a quotation for your steel building project — attach drawings or BOQ, response within 1 working day.", rfq_body),
 "tender-boq.html": ("Tender & BOQ Submissions", "Submit tender and BOQ enquiries for itemised steel-building pricing within 1 working day.", tender_body),
 "track-rfq.html": ("Track Your RFQ", "Track the status of your EPEC quotation request by reference number.", track_body),
 "news.html": ("News & Updates", "EPEC news — project milestones and company updates.", news_body),
 "news-article.html": ("Bangladesh Auto Industries Milestone", "Bangladesh Auto Industries steel erection reaches a new milestone in Mirsharai Economic Zone.", article_body),
 "careers.html": ("Careers", "Work with EPEC — current openings for engineers and fabrication specialists.", careers_body),
 "404.html": ("Page Not Found", "The page you are looking for may have moved.", nf_body),
}

HEAD = """<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{title} | EPEC — Steel Building & Construction, Bangladesh</title>
<meta name="description" content="{desc}">
<meta name="color-scheme" content="light dark">
<link rel="manifest" href="manifest.webmanifest">
<link rel="apple-touch-icon" href="assets/icons/apple-touch-icon.png">
<meta name="theme-color" content="#0E2E50">
<script>if('serviceWorker' in navigator){{window.addEventListener('load',function(){{navigator.serviceWorker.register('sw.js').catch(function(){{}});}});}}</script>
<meta name="analytics-id" content="">
<script type="application/ld+json">{{"@context":"https://schema.org","@type":"Organization","name":"EPEC","legalName":"Environmental Protection Engineering & Consultants Ltd","url":"https://epec.com.bd/","email":"info@epec.com.bd","telephone":"+880-1713-009928","address":{{"@type":"PostalAddress","addressLocality":"Uttara, Dhaka","addressCountry":"BD"}}}}</script>
{init}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Archivo:wght@500;600;700;800;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css?v=26">
</head>
<body>
"""


GMODAL = """
<div class="gmodal-backdrop" id="gmodal" hidden>
  <div class="gmodal" role="dialog" aria-modal="true" aria-labelledby="gmodalTitle">
    <button class="gmodal-x" id="gmodalClose" type="button" aria-label="Close global offices"><svg viewBox="0 0 24 24" fill="none" stroke-width="2.2"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
    <p class="gmodal-kicker">Welcome to EPEC</p>
    <h2 class="gmodal-title" id="gmodalTitle">Our Global Presence</h2>
    <p class="gmodal-sub">From Bangladesh to the world — choose a location to visit that office's website.</p>
    <div class="gmap-wrap">
      <img class="gmap-img" src="assets/world-dots.png" alt="" aria-hidden="true">
      <div id="gmapPins"></div>
    </div>
    <div class="gbranch-list" id="gbranchList"></div>
    <div class="gmodal-foot">
      <button class="btn btn-navy" id="gmodalStay" type="button">Continue to Bangladesh Site</button>
      <span class="gmodal-note">Reopen anytime: Footer → Global Offices</span>
    </div>
  </div>
</div>"""

for fname, (title, desc, body) in PAGES.items():
    html = (HEAD.format(title=title, desc=desc, init=THEME_INIT)
            + header + "\n<main id=\"main\">\n" + body + "\n</main>\n"
            + footer + "\n" + GMODAL + "\n" + THEME_SCRIPT.replace('<script>', '<script>', 1)
            + '\n<script src="assets/app.js?v=26"></script>\n<script src="assets/inner.js?v=26"></script>\n</body>\n</html>\n')
    open(os.path.join(HERE, fname), "w", encoding="utf-8").write(html)
    print("built", fname, len(html))
print("done")
