/* EPEC prototype interactions — vanilla JS (Phase 3 ports to Alpine) */
(function () {
  "use strict";
  var reduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  /* theme toggle: wired inline in index.html (single binding, dataset-guarded) */

  /* header shadow */
  var header = document.getElementById("siteHeader");
  window.addEventListener("scroll", function () {
    header.classList.toggle("scrolled", window.scrollY > 8);
  }, { passive: true });

  /* mobile drawer menu (≤1150px): slide-in glass panel + accordions */
  var menuBtn = document.getElementById("menuBtn");
  var drawer = document.getElementById("mobileDrawer");
  var overlay = document.getElementById("drawerOverlay");
  var drawerClose = document.getElementById("drawerClose");
  function openDrawer() {
    document.body.classList.add("drawer-open");
    menuBtn.setAttribute("aria-expanded", "true");
    drawer.setAttribute("aria-hidden", "false");
    drawerClose.focus();
  }
  function closeDrawer(focusBack) {
    if (!document.body.classList.contains("drawer-open")) return;
    document.body.classList.remove("drawer-open");
    menuBtn.setAttribute("aria-expanded", "false");
    drawer.setAttribute("aria-hidden", "true");
    if (focusBack) menuBtn.focus();
  }
  menuBtn.addEventListener("click", function () {
    document.body.classList.contains("drawer-open") ? closeDrawer(true) : openDrawer();
  });
  drawerClose.addEventListener("click", function () { closeDrawer(true); });
  overlay.addEventListener("click", function () { closeDrawer(true); });
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") closeDrawer(true);
  });
  window.addEventListener("resize", function () {
    if (window.innerWidth > 1150) closeDrawer(false);
  });
  drawer.querySelectorAll("a").forEach(function (a) {
    a.addEventListener("click", function () { closeDrawer(false); });
  });
  /* accordions: one section open at a time */
  var accHeads = drawer.querySelectorAll(".m-acc-head");
  accHeads.forEach(function (head) {
    head.addEventListener("click", function () {
      var acc = head.parentElement;
      var willOpen = !acc.classList.contains("open");
      drawer.querySelectorAll(".m-acc.open").forEach(function (o) {
        o.classList.remove("open");
        o.querySelector(".m-acc-head").setAttribute("aria-expanded", "false");
      });
      if (willOpen) {
        acc.classList.add("open");
        head.setAttribute("aria-expanded", "true");
      }
    });
  });

  /* hero slider */
  var track = document.getElementById("heroTrack");
  if (track) {
  var slides = track.children.length;
  var dotsWrap = document.getElementById("heroDots");
  var cur = document.getElementById("hCur");
  var idx = 0, timer = null;
  for (var i = 0; i < slides; i++) {
    var d = document.createElement("button");
    d.className = "h-dot" + (i === 0 ? " active" : "");
    d.setAttribute("aria-label", "Go to slide " + (i + 1));
    (function (n) { d.addEventListener("click", function () { go(n); restart(); }); })(i);
    dotsWrap.appendChild(d);
  }
  function go(n) {
    idx = (n + slides) % slides;
    track.style.transform = "translateX(-" + idx * 100 + "%)";
    cur.textContent = ("0" + (idx + 1)).slice(-2);
    dotsWrap.querySelectorAll(".h-dot").forEach(function (el, k) {
      el.classList.toggle("active", k === idx);
    });
  }
  function restart() {
    if (reduced) return;
    clearInterval(timer);
    timer = setInterval(function () { go(idx + 1); }, 6000);
  }
  document.getElementById("heroNext").addEventListener("click", function () { go(idx + 1); restart(); });
  document.getElementById("heroPrev").addEventListener("click", function () { go(idx - 1); restart(); });
  var hero = document.querySelector(".hero");
  hero.addEventListener("mouseenter", function () { clearInterval(timer); });
  hero.addEventListener("mouseleave", restart);
  hero.addEventListener("focusin", function () { clearInterval(timer); });
  hero.addEventListener("focusout", function () { setTimeout(function () { if (!hero.contains(document.activeElement)) restart(); }, 0); });
  document.addEventListener("visibilitychange", function () { if (document.hidden) clearInterval(timer); else restart(); });
  restart();
  }

  /* counters */
  var counters = document.querySelectorAll("[data-count]");
  var cObs = new IntersectionObserver(function (entries) {
    entries.forEach(function (e) {
      if (!e.isIntersecting) return;
      cObs.unobserve(e.target);
      var target = +e.target.getAttribute("data-count");
      if (reduced) { e.target.textContent = target; return; }
      var t0 = null;
      function step(ts) {
        if (!t0) t0 = ts;
        var p = Math.min((ts - t0) / 1400, 1);
        e.target.textContent = Math.round(target * (1 - Math.pow(1 - p, 3)));
        if (p < 1) requestAnimationFrame(step);
      }
      requestAnimationFrame(step);
    });
  }, { threshold: 0.4 });
  counters.forEach(function (c) { cObs.observe(c); });

  /* about tabs */
  var tabBtns = document.querySelectorAll(".tab-btn");
  tabBtns.forEach(function (btn) {
    btn.addEventListener("click", function () {
      tabBtns.forEach(function (b) { b.setAttribute("aria-selected", "false"); });
      btn.setAttribute("aria-selected", "true");
      document.querySelectorAll(".tab-pane").forEach(function (p) {
        p.classList.toggle("active", p.getAttribute("data-pane") === btn.getAttribute("data-tab"));
      });
    });
  });

  /* project phase filter */
  var phaseBtns = document.querySelectorAll(".phase-tab");
  phaseBtns.forEach(function (btn) {
    btn.addEventListener("click", function () {
      phaseBtns.forEach(function (b) { b.setAttribute("aria-selected", "false"); });
      btn.setAttribute("aria-selected", "true");
      var f = btn.getAttribute("data-filter");
      document.querySelectorAll(".proj-card[data-phase]").forEach(function (card) {
        card.classList.toggle("hidden", f !== "all" && card.getAttribute("data-phase") !== f);
      });
    });
  });

  /* testimonials rotator */
  var tsts = document.querySelectorAll(".tst");
  if (tsts.length && document.getElementById("tstDots")) {
  var tDots = document.getElementById("tstDots");
  var tIdx = 0, tTimer = null;
  tsts.forEach(function (_, k) {
    var b = document.createElement("button");
    b.className = "tst-dot" + (k === 0 ? " active" : "");
    b.setAttribute("aria-label", "Show testimonial " + (k + 1));
    b.addEventListener("click", function () { showT(k); restartT(); });
    tDots.appendChild(b);
  });
  function showT(n) {
    tIdx = (n + tsts.length) % tsts.length;
    tsts.forEach(function (t, k) { t.classList.toggle("active", k === tIdx); });
    tDots.querySelectorAll(".tst-dot").forEach(function (d, k) { d.classList.toggle("active", k === tIdx); });
  }
  function restartT() {
    if (reduced) return;
    clearInterval(tTimer);
    tTimer = setInterval(function () { showT(tIdx + 1); }, 5500);
  }
  restartT();
  }

  /* reveal on scroll */
  var rObs = new IntersectionObserver(function (entries) {
    entries.forEach(function (e) {
      if (e.isIntersecting) { e.target.classList.add("in"); rObs.unobserve(e.target); }
    });
  }, { threshold: 0.12 });
  document.querySelectorAll(".reveal").forEach(function (el) { rObs.observe(el); });
})();

/* ---------- site search + EN/BN toggle ---------- */
(function () {
  var SEARCH_INDEX = [
    { t: "AK Khan Power Plant", c: "Project · Completed · Chittagong · 15,000 sqft", u: "project-detail.html" },
    { t: "Bangladesh Auto Industries — Mirsharai", c: "Project · On Going · Mirsharai Economic Zone · 323,000 sqft", u: "project-detail.html" },
    { t: "Avesta Aluminium Ltd", c: "Project · On Going · Narayanganj · 65,000 sqft", u: "project-detail.html" },
    { t: "Aramit Thai Aluminium Industries", c: "Project · Upcoming · Gazipur · 300,000 sqft", u: "project-detail.html" },
    { t: "AKK Pen-Fabric Co Ltd Unit 01", c: "Project · Completed · Chittagong · 115,000 sqft", u: "project-detail.html" },
    { t: "AKK Pen-Fabric Co Ltd Unit 02", c: "Project · Completed · Chittagong · 120,000 sqft", u: "project-detail.html" },
    { t: "AK Khan Bamboo Furniture Project", c: "Project · Completed · Chittagong · 60,000 sqft", u: "project-detail.html" },
    { t: "EPEC Steel Building", c: "Service · Design, fabrication, erection", u: "service-steel-building.html" },
    { t: "Construction Management", c: "Service · Planning to handover", u: "service-construction-management.html" },
    { t: "EPEC Real Estate Ltd", c: "Service · Acquisition to handover", u: "service-real-estate.html" },
    { t: "EPEC Design Studio", c: "Service · Interiors and metalwork", u: "service-design-studio.html" },
    { t: "Trading & E-Commerce", c: "Service · Steel Bazar store", u: "service-trading.html" },
    { t: "Company Profile", c: "About EPEC", u: "company-profile.html" },
    { t: "Mission, Vision & Values", c: "About EPEC", u: "mission-vision-values.html" },
    { t: "Message from the MD", c: "About EPEC", u: "message-from-md.html" },
    { t: "Leadership & Team", c: "About EPEC", u: "leadership-team.html" },
    { t: "Awards & Certifications", c: "About EPEC", u: "awards-certifications.html" },
    { t: "Gallery", c: "Photos and videos", u: "gallery.html" },
    { t: "Get a Quotation", c: "RFQ with drawing upload", u: "get-quotation.html" },
    { t: "Contact Us", c: "Offices, factories, map", u: "contact.html" },
    { t: "News & Updates", c: "Journal", u: "news.html" },
    { t: "Careers", c: "Work with EPEC", u: "careers.html" }
  ];
  var sBtn = document.getElementById("searchBtn"), panel = document.getElementById("siteSearch"),
      input = document.getElementById("siteSearchInput"), results = document.getElementById("siteSearchResults"),
      closeBtn = document.getElementById("siteSearchClose");
  function render(q) {
    if (!results) return;
    q = (q || "").trim().toLowerCase();
    var hits = q ? SEARCH_INDEX.filter(function (x) { return (x.t + " " + x.c).toLowerCase().indexOf(q) > -1; }) : SEARCH_INDEX.slice(0, 6);
    results.innerHTML = hits.length
      ? hits.map(function (x) { return '<a class="search-item" href="' + x.u + '"><b>' + x.t + "</b><span>" + x.c + "</span></a>"; }).join("")
      : '<p style="color:var(--muted)">No matches — try “Mirsharai” or “steel building”.</p>';
  }
  if (sBtn && panel) {
    sBtn.addEventListener("click", function () { panel.hidden = !panel.hidden; if (!panel.hidden) { render(input.value); input.focus(); } });
    closeBtn.addEventListener("click", function () { panel.hidden = true; sBtn.focus(); });
    input.addEventListener("input", function () { render(input.value); });
    document.addEventListener("keydown", function (e) { if (e.key === "Escape" && !panel.hidden) panel.hidden = true; });
  }

  var I18N = {
    en: {
      "nav.home": "Home", "nav.about": 'About <span class="chev">▾</span>', "nav.services": 'Services <span class="chev">▾</span>',
      "nav.projects": 'Projects <span class="chev">▾</span>', "nav.gallery": "Gallery", "nav.news": "News", "nav.contact": "Contact",
      "hero1.h1": 'Steel buildings.<br><span class="hl">Delivered</span> as promised.',
      "hero2.h1": 'Industrial landmarks,<br><span class="hl">engineered</span> to last.',
      "hero3.h1": 'Now building<br>across <span class="hl">Bangladesh.</span>'
    },
    bn: {
      "nav.home": "হোম", "nav.about": 'আমাদের সম্পর্কে <span class="chev">▾</span>', "nav.services": 'সেবাসমূহ <span class="chev">▾</span>',
      "nav.projects": 'প্রকল্পসমূহ <span class="chev">▾</span>', "nav.gallery": "গ্যালারি", "nav.news": "খবর", "nav.contact": "যোগাযোগ",
      "hero1.h1": 'ইস্পাত ভবন।<br><span class="hl">প্রতিশ্রুতি</span> অনুযায়ী বিতরণ।',
      "hero2.h1": 'শিল্পের <span class="hl">ল্যান্ডমার্ক</span>,<br>দীর্ঘস্থায়ীভাবে নির্মিত।',
      "hero3.h1": 'এখন সারা <span class="hl">বাংলাদেশে</span> নির্মাণ চলছে।'
    }
  };
  var langBtn = document.getElementById("langToggle");
  function applyLang(lang) {
    var dict = I18N[lang] || I18N.en;
    document.querySelectorAll("[data-i18n]").forEach(function (el) {
      var k = el.getAttribute("data-i18n");
      if (dict[k]) el.innerHTML = dict[k];
    });
    document.documentElement.lang = lang === "bn" ? "bn" : "en";
    try { localStorage.setItem("epec-lang", lang); } catch (e) {}
  }
  if (langBtn) {
    var saved = "en";
    try { saved = localStorage.getItem("epec-lang") || "en"; } catch (e) {}
    applyLang(saved === "bn" ? "bn" : "en");
    langBtn.addEventListener("click", function () {
      var cur = document.documentElement.lang === "bn" ? "bn" : "en";
      applyLang(cur === "bn" ? "en" : "bn");
    });
  }
})();

/* search: popular chips + outside click */
(function () {
  var panel = document.getElementById("siteSearch"), input = document.getElementById("siteSearchInput"), sBtn = document.getElementById("searchBtn");
  if (!panel || !input) return;
  document.querySelectorAll(".search-chip[data-q]").forEach(function (ch) {
    ch.addEventListener("click", function () { input.value = ch.getAttribute("data-q"); input.dispatchEvent(new Event("input", { bubbles: true })); input.focus(); });
  });
  document.addEventListener("click", function (e) { if (panel.hidden) return; if (!panel.contains(e.target) && sBtn && !sBtn.contains(e.target)) panel.hidden = true; });
})();

/* ---------- WhatsApp quick menu ---------- */
(function () {
  var m = document.getElementById("waMenu"), b = document.getElementById("waMenuBtn"), p = document.getElementById("waMenuPanel");
  if (!m || !b || !p) return;
  b.addEventListener("click", function (e) { e.stopPropagation(); p.hidden = !p.hidden; b.setAttribute("aria-expanded", String(!p.hidden)); });
  document.addEventListener("click", function (e) { if (!p.hidden && !m.contains(e.target)) { p.hidden = true; b.setAttribute("aria-expanded", "false"); } });
  document.addEventListener("keydown", function (e) { if (e.key === "Escape" && !p.hidden) p.hidden = true; });
})();

/* ---------- analytics: dataLayer + optional GA4 (meta analytics-id) ---------- */
window.trackEvent = window.trackEvent || function (name, params) {
  try {
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push(Object.assign({ event: name }, params || {}));
    if (window.gtag) window.gtag("event", name, params || {});
  } catch (e) {}
};
(function () {
  var meta = document.querySelector('meta[name="analytics-id"]');
  var id = meta && meta.content ? meta.content.trim() : "";
  if (id) {
    var s = document.createElement("script"); s.async = true;
    s.src = "https://www.googletagmanager.com/gtag/js?id=" + encodeURIComponent(id);
    document.head.appendChild(s);
    window.dataLayer = window.dataLayer || [];
    window.gtag = function () { window.dataLayer.push(arguments); };
    window.gtag("js", new Date()); window.gtag("config", id);
  }
  document.addEventListener("click", function (e) {
    var a = e.target.closest ? e.target.closest("a[href]") : null; if (!a) return;
    var href = a.getAttribute("href") || "";
    if (href.indexOf("wa.me") > -1) trackEvent("whatsapp_click", { label: (a.textContent || "").trim().slice(0, 60) });
    else if (href.indexOf(".pdf") > -1) trackEvent("brochure_download", { label: href.split("/").pop() });
    else if (href.indexOf("tel:") === 0) trackEvent("phone_click", { label: href });
  });
  document.addEventListener("submit", function (e) {
    var f = e.target; if (!f || !f.id) return;
    if (f.id === "rfqForm") trackEvent("rfq_submit", { type: "quick" });
    if (f.id === "rfqAdvForm") trackEvent("rfq_submit", { type: "guided" });
  });
})();

/* ---------- compact header on scroll + back-to-top ---------- */
(function () {
  var h = document.querySelector(".site-header"), t = document.getElementById("toTop");
  function onS() {
    var y = window.scrollY || document.documentElement.scrollTop || 0;
    if (h) h.classList.toggle("compact", y > 60);
    if (t) t.classList.toggle("show", y > 600);
  }
  document.addEventListener("scroll", function () { window.requestAnimationFrame(onS); }, { passive: true });
  onS();
  if (t) t.addEventListener("click", function () { window.scrollTo({ top: 0, behavior: "smooth" }); });
})();
