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
      <button type="button" id="viewGrid" class="on">▦ Grid</button><button type="button" id="viewList">☰ List</button>
    </div>
  </div>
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
      <button type="button" class="v-card" data-full="{UPL}638f06af38c21.jpg" data-caption="AK Khan Power Plant — project video">
        <img src="{UPL}638f06af38c21.jpg" alt="Project video thumbnail"><span class="play-btn"><svg viewBox="0 0 24 24"><path d="M6 4l14 8-14 8z"/></svg></span>
        <span class="v-meta"><b>Project Video</b><span>Embedded from project media in build</span></span>
      </button>
    </div>
    <div class="map-frame" style="margin-top:34px;min-height:280px"><iframe title="Project location map — Chittagong" loading="lazy" src="https://www.google.com/maps?q=Chittagong%2C%20Bangladesh&output=embed"></iframe></div>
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
video_items = "".join(
    f'<button type="button" class="v-card" data-full="{UPL}{img}" data-caption="{cap}"><img src="{UPL}{img}" alt="{cap} video" loading="lazy"><span class="play-btn"><svg viewBox="0 0 24 24"><path d="M6 4l14 8-14 8z"/></svg></span><span class="v-meta"><b>{cap}</b><span>Project video · embed in build</span></span></button>'
    for img, cap in [("638f06af38c21.jpg","AK Khan Power Plant"),("638f3672ddefb.jpg","Avesta Aluminium erection"),("638f0e217b6d9.jpg","Bangladesh Auto Industries")])
LIGHTBOX = """
<div class="lightbox" id="lightbox" role="dialog" aria-label="Image viewer">
  <button class="lb-btn" id="lbClose" aria-label="Close viewer"><svg viewBox="0 0 24 24" fill="none" stroke-width="2.2"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
  <button class="lb-btn" id="lbPrev" aria-label="Previous image"><svg viewBox="0 0 24 24" fill="none" stroke-width="2.2"><path d="M15 5l-7 7 7 7"/></svg></button>
  <div class="lb-box"><img id="lbImg" src="" alt="Gallery image"><p class="lb-cap" id="lbCaption"></p><p class="lb-count" id="lbCount"></p></div>
  <button class="lb-btn" id="lbNext" aria-label="Next image"><svg viewBox="0 0 24 24" fill="none" stroke-width="2.2"><path d="M9 5l7 7-7 7"/></svg></button>
</div>"""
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
  <div class="form-layout">
    <div class="map-frame"><iframe title="EPEC head office map — Uttara, Dhaka" loading="lazy" src="https://www.google.com/maps?q=Uttara%20Sector%204%2C%20Dhaka%2C%20Bangladesh&output=embed"></iframe></div>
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
    <form id="rfqForm" novalidate>
      <div class="form-grid">
        <div class="field"><label for="rfqName">Full name <span class="req">*</span></label><input id="rfqName" name="name" required minlength="2" placeholder="Your full name"></div>
        <div class="field"><label for="rfqCompany">Company</label><input id="rfqCompany" name="company" placeholder="Company / organization"></div>
        <div class="field"><label for="rfqEmail">Email <span class="req">*</span></label><input id="rfqEmail" name="email" type="email" required placeholder="you@company.com"></div>
        <div class="field"><label for="rfqPhone">Phone / WhatsApp <span class="req">*</span></label><input id="rfqPhone" name="phone" required placeholder="+880 …"></div>
        <div class="field"><label for="rfqService">Service needed</label>
          <select id="rfqService" name="service"><option value="">Select a service…</option>{opt('steel-building','EPEC Steel Building')}{opt('construction-management','Construction Management')}{opt('real-estate','EPEC Real Estate Ltd')}{opt('design-studio','EPEC Design Studio')}{opt('trading','Trading & E-Commerce')}{opt('other','Other / Not sure')}</select></div>
        <div class="field"><label for="rfqProject">Related project <span style="text-transform:none;letter-spacing:0">(optional)</span></label><input id="rfqProject" name="project" placeholder="e.g. similar to AK Khan Power Plant"></div>
        <div class="field"><label for="rfqLoc">Project location</label><input id="rfqLoc" name="location" placeholder="District / area"></div>
        <div class="field"><label for="rfqSize">Approx. building size</label>
          <select id="rfqSize" name="size"><option value="">Select range…</option>{opt('s','Under 10,000 sqft')}{opt('m','10,000 – 50,000 sqft')}{opt('l','50,000 – 150,000 sqft')}{opt('xl','150,000 sqft +')}{opt('unknown','Not sure yet')}</select></div>
        <div class="field full"><label for="rfqMsg">Requirement details <span class="req">*</span></label><textarea id="rfqMsg" name="message" rows="4" required minlength="10" placeholder="Building type, span, height, cladding, timeline — anything you know so far."></textarea></div>
        <div class="field full"><label for="rfqFile">Attach drawings / BOQ / specs <span style="text-transform:none;letter-spacing:0">(PDF, JPG, DWG, ZIP)</span></label>
          <input id="rfqFile" name="attachment" type="file" multiple accept=".pdf,.jpg,.jpeg,.png,.dwg,.zip">
          <div id="rfqFileList"></div>
          <p class="form-note">Files are kept confidential and used only to prepare your quotation.</p></div>
        <div class="field full"><label class="consent"><input type="checkbox" required id="rfqConsent"><span>I agree to be contacted about this enquiry by phone, email or WhatsApp. <span class="req">*</span></span></label></div>
      </div>
      <button class="btn btn-cta" type="submit" style="width:100%;justify-content:center;margin-top:20px;padding:16px">Request Quotation →</button>
      <p class="form-note" id="draftNote" style="text-align:center;margin-top:12px">Your draft is saved automatically on this device.</p>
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
    <div class="d-main-img" style="margin-bottom:28px"><img src="assets/about-epec.jpg" alt="EPEC engineers reviewing fabrication drawings at a steel building erection site" loading="lazy"></div>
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
      <li>{CHECK}Uncompromising commitment to Quality, Health, Safety &amp; Environment</li>
      <li>{CHECK}Transparency, accountability and discipline in our business</li>
      <li>{CHECK}Best-in-class risk awareness, integrity in all we do</li>
      <li>{CHECK}Financial responsibility to our stakeholders</li>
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
    <p class="md-quote"><span class="qm">“</span>Our commitment is executive involvement and genuine client satisfaction. When we promise a date, we build backwards from it — safely, transparently, and without compromise.<span>”</span></p>
    <div class="md-person">
      <img src="{TEAMU}653f3941a59b6.jpg" alt="Engr. S. M. Shahjaman Shameem, Managing Director" loading="lazy">
      <div><b>Engr. S. M. Shahjaman Shameem</b><span>Managing Director</span></div>
    </div>
    <p style="margin-top:26px">Every EPEC project carries executive attention from first drawing to final handover. Our clients return to us — project after project — because we keep our dates, protect their budgets and never hide a problem behind paperwork.</p>
    <p>With two factories in Tangail and an established head office in Uttara, we control quality where it matters most: in design, fabrication and erection. That is how we continue to deliver steel buildings our clients can trust for decades.</p>
    <p style="font-size:12.5px;color:var(--muted)"><i>Message from the Managing Director — final wording to be confirmed by EPEC (SRS §9.4). Managed in the CMS (Sections → Message from MD).</i></p>
  </div>
  <div>
    {about_side("message-from-md.html")}
    {ABOUT_CTA}
  </div>
</div></div></section>
{CTA}"""

TEAM = [
    ("Mrs. Mahmuda Khatun Tamanna", "Chairman", "653f36552c10c.jpg"),
    ("Engr. S. M. Shahjaman Shameem", "Managing Director", "653f3941a59b6.jpg"),
    ("Engr. Md. Mahmudul Alam", "Director", "65f524754ec57.jpg"),
    ("Engr. Tahazzibul Munir", "Director (Marketing)", "663098bf96e85.png"),
    ("Engr. Kamal Hossain", "Resident Engineer", "663098dd76e78.jpg"),
]

def person(name, role, img):
    return f'<article class="person"><img src="{TEAMU}{img}" alt="{name}, {role}" loading="lazy"><div class="person-body"><b>{name}</b><span>{role}</span></div></article>'

leadership_body = hero(
    about_crumbs("Leadership &amp; Team"),
    'Leadership <span class="hl">&amp; Team</span>',
    'The people behind EPEC’s delivery — executive leadership, directors and resident engineers on site.') + f"""
<section class="section" style="padding-top:44px"><div class="wrap">
  <div class="team-grid">
    {"".join(person(n, r, i) for n, r, i in TEAM)}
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

PAGES = {
 "company-profile.html": ("Company Profile", "About EPEC — Environmental Protection Engineering & Consultants Ltd, steel building and construction management since 2004, Uttara Dhaka.", company_body),
 "mission-vision-values.html": ("Mission, Vision & Values", "EPEC mission, vision and company values — quality, health, safety, environment, transparency and integrity.", mission_body),
 "message-from-md.html": ("Message from the MD", "Message from Engr. S. M. Shahjaman Shameem, Managing Director of EPEC.", md_body),
 "leadership-team.html": ("Leadership & Team", "EPEC leadership and engineering team — chairman, managing director, directors and resident engineers.", leadership_body),
 "awards-certifications.html": ("Awards & Certifications", "EPEC awards and certifications recognising quality, safety and disciplined steel building delivery.", awards_body),
 "projects.html": ("Our Projects", "EPEC steel building and construction projects across Bangladesh — completed, ongoing and upcoming.", projects_body),
 "project-detail.html": ("AK Khan Power Plant", "AK Khan Power Plant, Chittagong — 15,000 sqft pre-engineered steel building by EPEC.", detail_body),
 "gallery.html": ("Gallery", "Photographs and videos from EPEC construction sites across Bangladesh.", gallery_body),
 "page.html": ("EPEC Steel Building", "Planning, fabrication, transportation and erection of pre-engineered steel buildings by EPEC.", svc_body),
 "sister-concern.html": ("Progati Steel", "Progati Steel — EPEC sister concern for steel supply and fabrication, Tangail.", sister_body),
 "contact.html": ("Contact Us", "Head office Uttara Dhaka and factories in Tangail — phones, emails, map and contact form.", contact_body),
 "get-quotation.html": ("Get a Quotation", "Request a quotation for your steel building project — attach drawings or BOQ, response within 1 working day.", rfq_body),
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
{init}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Archivo:wght@500;600;700;800;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css?v=8">
</head>
<body>
"""

for fname, (title, desc, body) in PAGES.items():
    html = (HEAD.format(title=title, desc=desc, init=THEME_INIT)
            + header + "\n<main id=\"main\">\n" + body + "\n</main>\n"
            + footer + "\n" + THEME_SCRIPT.replace('<script>', '<script>', 1)
            + '\n<script src="assets/app.js?v=8"></script>\n<script src="assets/inner.js?v=8"></script>\n</body>\n</html>\n')
    open(os.path.join(HERE, fname), "w", encoding="utf-8").write(html)
    print("built", fname, len(html))
print("done")
