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
    d.setAttribute("aria-current", i === 0 ? "true" : "false");
    (function (n) { d.addEventListener("click", function () { go(n); restart(); }); })(i);
    dotsWrap.appendChild(d);
  }
  function go(n) {
    idx = (n + slides) % slides;
    track.style.transform = "translateX(-" + idx * 100 + "%)";
    cur.textContent = ("0" + (idx + 1)).slice(-2);
    dotsWrap.querySelectorAll(".h-dot").forEach(function (el, k) {
      el.classList.toggle("active", k === idx);
      el.setAttribute("aria-current", k === idx ? "true" : "false");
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


/* ---------- Bangla UI translation (text-matched) ---------- */
(function () {
  var BN = {
    "Home": "\u09b9\u09cb\u09ae", "About \u25be": "\u0986\u09ae\u09be\u09a6\u09c7\u09b0 \u09b8\u09ae\u09cd\u09aa\u09b0\u09cd\u0995\u09c7 \u25be", "Services \u25be": "\u09b8\u09c7\u09ac\u09be\u09b8\u09ae\u09c2\u09b9 \u25be", "Projects \u25be": "\u09aa\u09cd\u09b0\u0995\u09b2\u09cd\u09aa\u09b8\u09ae\u09c2\u09b9 \u25be",
    "Gallery": "\u0997\u09cd\u09af\u09be\u09b2\u09be\u09b0\u09bf", "News": "\u0996\u09ac\u09b0", "Careers": "\u0995\u09cd\u09af\u09be\u09b0\u09bf\u09af\u09be\u09b0", "Contact": "\u09af\u09cb\u0997\u09be\u09af\u09cb\u0997",
    "Get a Quotation": "\u0995\u09cb\u099f\u09c7\u09b6\u09a8 \u09aa\u09be\u09a8", "Get a Quotation \u2192": "\u0995\u09cb\u099f\u09c7\u09b6\u09a8 \u09aa\u09be\u09a8 \u2192",
    "Visit Ecommerce \u2197": "\u0987-\u0995\u09ae\u09be\u09b0\u09cd\u09b8 \u09a6\u09c7\u0996\u09c1\u09a8 \u2197", "Dark": "\u09a1\u09be\u09b0\u09cd\u0995", "Light": "\u09b2\u09be\u0987\u099f",
    "All Services": "\u09b8\u09ac \u09b8\u09c7\u09ac\u09be", "Track Your RFQ": "\u0986\u09aa\u09a8\u09be\u09b0 RFQ \u099f\u09cd\u09b0\u09cd\u09af\u09be\u0995 \u0995\u09b0\u09c1\u09a8",
    "Company Profile (PDF)": "\u0995\u09cb\u09ae\u09cd\u09aa\u09be\u09a8\u09bf \u09aa\u09cd\u09b0\u09cb\u09ab\u09be\u0987\u09b2 (PDF)",
    "Built on trust. Delivered with precision.": "\u0986\u09b8\u09cd\u09a5\u09be\u09b0 \u0989\u09aa\u09b0 \u0997\u09a1\u09bc\u09be\u0964 \u09a8\u09bf\u0996\u09c1\u0981\u09a4\u09ad\u09be\u09ac\u09c7 \u09b8\u09b0\u09ac\u09b0\u09be\u09b9\u0964",
    "Services & Solutions": "\u09b8\u09c7\u09ac\u09be \u0993 \u09b8\u09ae\u09be\u09a7\u09be\u09a8", "The strength of the company": "\u0995\u09cb\u09ae\u09cd\u09aa\u09be\u09a8\u09bf\u09b0 \u09b6\u0995\u09cd\u09a4\u09bf",
    "Our Projects": "\u0986\u09ae\u09be\u09a6\u09c7\u09b0 \u09aa\u09cd\u09b0\u0995\u09b2\u09cd\u09aa\u09b8\u09ae\u09c2\u09b9", "From drawing to delivery": "\u09a1\u09cd\u09b0\u09df\u09bf\u0982 \u09a5\u09c7\u0995\u09c7 \u09a1\u09c7\u09b2\u09bf\u09ad\u09be\u09b0\u09bf",
    "Team behind the success": "\u09b8\u09be\u09ab\u09b2\u09cd\u09af\u09c7\u09b0 \u09aa\u09c7\u099b\u09a8\u09c7\u09b0 \u09a6\u09b2", "What our clients say": "\u0995\u09cd\u09b2\u09be\u09af\u09bc\u09c7\u09a8\u09cd\u099f\u09b0\u09be \u09af\u09be \u09ac\u09b2\u09c7\u09a8",
    "Our valuable clients": "\u0986\u09ae\u09be\u09a6\u09c7\u09b0 \u09ae\u09c2\u09b2\u09cd\u09af\u09ac\u09be\u09a8 \u0995\u09cd\u09b2\u09be\u09af\u09bc\u09c7\u09a8\u09cd\u099f", "Questions, answered": "\u09aa\u09cd\u09b0\u09b6\u09cd\u09a8\u09c7\u09b0 \u0989\u09a4\u09cd\u09a4\u09b0",
    "Have a steel building project in mind?": "\u0986\u09aa\u09a8\u09be\u09b0 \u09ae\u09be\u09a5\u09be\u09df \u0995\u09bf \u098f\u0995\u099f\u09bf \u09b8\u09cd\u099f\u09bf\u09b2 \u09ac\u09bf\u09b2\u09cd\u09a1\u09bf\u0982 \u09aa\u09cd\u09b0\u0995\u09a8\u09cd\u09aa \u0986\u099b\u09c7?",
    "Filter by phase \u2014 every card links to a full project page with specifications, gallery and videos.": "\u09ab\u09c7\u099c \u0985\u09a8\u09c1\u09af\u09be\u09df\u09c0 \u09ab\u09bf\u09b2\u09cd\u099f\u09be\u09b0 \u0995\u09b0\u09c1\u09a8 \u2014 \u09aa\u09cd\u09b0\u09a4\u09bf\u099f\u09bf \u0995\u09be\u09b0\u09cd\u09a1\u09c7 \u09b8\u09cd\u09aa\u09c7\u09b8\u09bf\u09ab\u09bf\u0995\u09c7\u09b6\u09a8, \u0997\u09cd\u09af\u09be\u09b2\u09be\u09b0\u09bf \u0993 \u09ad\u09bf\u09a1\u09bf\u0993\u09b8\u09b9 \u09aa\u09c2\u09b0\u09cd\u09a3 \u09aa\u09cd\u09b0\u0995\u09b2\u09cd\u09aa \u09aa\u09c7\u099c \u09b0\u09af\u09bc\u09c7\u099b\u09c7\u0964",
    "Straight answers before you talk to our engineers.": "\u0986\u09ae\u09be\u09a6\u09c7\u09b0 \u0987\u099e\u09cd\u099c\u09bf\u09a8\u09bf\u09df\u09be\u09b0\u09a6\u09c7\u09b0 \u09b8\u09be\u09a5\u09c7 \u0995\u09a5\u09be \u09ac\u09b2\u09be\u09b0 \u0986\u0997\u09c7 \u09b8\u09cb\u099c\u09be \u0989\u09a4\u09cd\u09a4\u09b0\u0964",
    "Since 2004 \u00b7 Steel Building & Construction": "\u09e8\u09e6\u09e6\u09ea \u09b8\u09be\u09b2 \u09a5\u09c7\u0995\u09c7 \u00b7 \u09b8\u09cd\u099f\u09bf\u09b2 \u09ac\u09bf\u09b2\u09cd\u09a1\u09bf\u0982 \u0993 \u09a8\u09bf\u09b0\u09cd\u09ae\u09be\u09a3",
    "Completed \u00b7 Chittagong": "\u09b8\u09ae\u09cd\u09aa\u09a8\u09cd\u09a8 \u00b7 \u099a\u099f\u09cd\u099f\u0997\u09cd\u09b0\u09be\u09ae", "Ongoing \u00b7 Gazipur \u00b7 Narayanganj \u00b7 Mirsharai": "\u099a\u09b2\u09ae\u09be\u09a8 \u00b7 \u0997\u09be\u099c\u09c0\u09aa\u09c1\u09b0 \u00b7 \u09a8\u09be\u09b0\u09be\u09df\u09a3\u0997\u099e\u09cd\u099c \u00b7 \u09ae\u09c0\u09b0\u09b8\u09b0\u09be\u0987",
    "About EPEC": "EPEC \u09b8\u09ae\u09cd\u09aa\u09b0\u09cd\u0995\u09c7", "What We Do": "\u0986\u09ae\u09b0\u09be \u09af\u09be \u0995\u09b0\u09bf", "Why EPEC": "\u0995\u09c7\u09a8 EPEC",
    "Portfolio": "\u09aa\u09cb\u09b0\u09cd\u099f\u09ab\u09cb\u09b2\u09bf\u0993", "Featured Project \u00b7 On Going": "\u09ac\u09c8\u09b6\u09bf\u09b7\u09cd\u099f\u09cd\u09af\u09aa\u09c2\u09b0\u09cd\u09a3 \u09aa\u09cd\u09b0\u0995\u09b2\u09cd\u09aa \u00b7 \u099a\u09b2\u09ae\u09be\u09a8",
    "How We Work": "\u0986\u09ae\u09b0\u09be \u0995\u09c0\u0997\u09be\u09ad\u09c7 \u0995\u09be\u099c \u0995\u09b0\u09bf", "Leadership": "\u09a8\u09c7\u09a4\u09c3\u09a4\u09cd\u09ac", "Testimonials": "\u09aa\u09cd\u09b0\u09b6\u0982\u09b8\u09be\u09aa\u09a4\u09cd\u09b0",
    "Trusted By": "\u0986\u09b8\u09cd\u09a5\u09be\u09ad\u09be\u099c\u09a8", "FAQ": "\u09b8\u09be\u09a7\u09be\u09b0\u09a3 \u09aa\u09cd\u09b0\u09b6\u09cd\u09a8",
    "Steel buildings.Delivered as promised.": "\u09b8\u09cd\u099f\u09bf\u09b2 \u09ac\u09bf\u09b2\u09cd\u09a1\u09bf\u0982\u0964 \u09aa\u09cd\u09b0\u09a4\u09bf\u09b6\u09cd\u09b0\u09c1\u09a4\u09bf \u09ae\u09a4\u09cb \u09b8\u09b0\u09ac\u09b0\u09be\u09b9\u0964",
    "Industrial landmarks,engineered to last.": "\u09b6\u09bf\u09b2\u09cd\u09aa \u09b2\u09cd\u09af\u09be\u09a8\u09cd\u09a1\u09ae\u09be\u09b0\u09cd\u0995, \u099f\u09bf\u0995\u09c7 \u09a5\u09be\u0995\u09be\u09b0 \u099c\u09a8\u09cd\u09af \u09a8\u09bf\u09b0\u09cd\u09ae\u09bf\u09a4\u0964",
    "Now buildingacross Bangladesh.": "\u098f\u0996\u09a8 \u09b8\u09be\u09b0\u09be\u09a6\u09c7\u09b6\u09c7 \u09a8\u09bf\u09b0\u09cd\u09ae\u09be\u09a3 \u099a\u09b2\u099b\u09c7\u0964",
    "Proper planning, disciplined steps and continuous support \u2014 from the first drawing to final handover.": "\u09b8\u09a0\u09bf\u0995 \u09aa\u09b0\u09bf\u0995\u09b2\u09cd\u09aa\u09a8\u09be, \u09b6\u09c3\u0999\u09cd\u0996\u09b2\u09be\u09ac\u09a6\u09cd\u09a7 \u09a7\u09be\u09aa \u0993 \u0985\u09ac\u09cd\u09af\u09be\u09b9\u09a4 \u09b8\u09b9\u09be\u09df\u09a4\u09be \u2014 \u09aa\u09cd\u09b0\u09a5\u09ae \u09a1\u09cd\u09b0\u09df\u09bf\u0982 \u09a5\u09c7\u0995\u09c7 \u099a\u09c2\u09a1\u09bc\u09be\u09a8\u09cd\u09a4 \u09b9\u09b8\u09cd\u09a4\u09be\u09a8\u09cd\u09a4\u09b0 \u09aa\u09b0\u09cd\u09af\u09a8\u09cd\u09a4\u0964",
    "\u260e Call Office": "\u2610 \u0985\u09ab\u09bf\u09b8\u09c7 \u0995\u09b2 \u0995\u09b0\u09c1\u09a8", "View Projects": "\u09aa\u09cd\u09b0\u0995\u09b2\u09cd\u09aa \u09a6\u09c7\u0996\u09c1\u09a8",
    "See Completed Works \u2192": "\u09b8\u09ae\u09cd\u09aa\u09a8\u09cd\u09a8 \u0995\u09be\u099c \u09a6\u09c7\u0996\u09c1\u09a8 \u2192", "Ongoing Projects \u2192": "\u099a\u09b2\u09ae\u09be\u09a8 \u09aa\u09cd\u09b0\u0995\u09b2\u09cd\u09aa \u2192",
    "Book a Factory Visit": "\u09ab\u09cd\u09af\u09be\u0995\u09cd\u099f\u09b0\u09bf \u09ad\u09bf\u099c\u09bf\u099f \u09ac\u09c1\u0995 \u0995\u09b0\u09c1\u09a8", "More About Us \u2192": "\u0986\u09ae\u09be\u09a6\u09c7\u09b0 \u09b8\u09ae\u09cd\u09aa\u09b0\u09cd\u0995\u09c7 \u0986\u09b0\u0993 \u2192",
    "View Project \u2192": "\u09aa\u09cd\u09b0\u0995\u09b2\u09cd\u09aa \u09a6\u09c7\u0996\u09c1\u09a8 \u2192", "Get Quote for Similar Work": "\u098f\u09b0 \u09ae\u09a4\u09cb \u0995\u09be\u099c\u09c7\u09b0 \u0995\u09cb\u099f\u09c7\u09b6\u09a8 \u09aa\u09be\u09a8",
    "See All Projects \u2192": "\u09b8\u09ac \u09aa\u09cd\u09b0\u0995\u09b2\u09cd\u09aa \u09a6\u09c7\u0996\u09c1\u09a8 \u2192",
    "Nationwide delivery \u00b7 8 landmark projects across Bangladesh": "\u09b8\u09be\u09b0\u09be\u09a6\u09c7\u09b6\u09c7 \u09a1\u09c7\u09b2\u09bf\u09ad\u09be\u09b0\u09bf \u00b7 \u09b8\u09be\u09b0\u09be\u09a6\u09c7\u09b6\u09c7 \u09ee\u099f\u09bf \u09b2\u09cd\u09af\u09be\u09a8\u09cd\u09a1\u09ae\u09be\u09b0\u09cd\u0995 \u09aa\u09cd\u09b0\u0995\u09b2\u09cd\u09aa",
    "Chittagong \u00b7 15,000\u2013323,000 sqft industrial landmarks": "\u099a\u099f\u09cd\u099f\u0997\u09cd\u09b0\u09be\u09ae \u00b7 \u09e7\u09eb,\u09e6\u09e6\u09e6\u2013\u09e9\u09e8\u09e9,\u09e6\u09e6\u09e6 \u09ac\u09b0\u09cd\u0997\u09ab\u09c1\u099f \u09b6\u09bf\u09b2\u09cd\u09aa \u09ad\u09ac\u09a8",
    "Gazipur \u00b7 Mirsharai \u00b7 Narayanganj \u2014 now building": "\u0997\u09be\u099c\u09c0\u09aa\u09c1\u09b0 \u00b7 \u09ae\u09c0\u09b0\u09b8\u09b0\u09be\u0987 \u00b7 \u09a8\u09be\u09b0\u09be\u09df\u09a3\u0997\u099e\u09cd\u099c \u2014 \u098f\u0996\u09a8 \u09a8\u09bf\u09b0\u09cd\u09ae\u09be\u09a3\u09be\u09a7\u09c0\u09a8",
    "ISO-certified quality": "ISO-\u09aa\u09cd\u09b0\u09a4\u09cd\u09af\u09be\u09df\u09bf\u09a4 \u09ae\u09be\u09a8", "Head office \u2014 Uttara, Dhaka": "\u09aa\u09cd\u09b0\u09a7\u09be\u09a8 \u0985\u09ab\u09bf\u09b8 \u2014 \u0989\u09a4\u09cd\u09a4\u09b0\u09be, \u09a2\u09be\u0995\u09be",
    "2 factories \u2014 Tangail": "\u09e8\u099f\u09bf \u0995\u09be\u09b0\u0996\u09be\u09a8\u09be \u2014 \u099f\u09be\u0999\u09cd\u0997\u09be\u0987\u09b2", "All": "\u09b8\u09ac", "Completed": "\u09b8\u09ae\u09cd\u09aa\u09a8\u09cd\u09a8", "On Going": "\u099a\u09b2\u09ae\u09be\u09a8", "Upcoming": "\u0986\u09b8\u09a8\u09cd\u09a8",
    "Full name": "\u09aa\u09c2\u09b0\u09cd\u09a3 \u09a8\u09be\u09ae", "Company": "\u0995\u09cb\u09ae\u09cd\u09aa\u09be\u09a8\u09bf", "Email": "\u0987\u09ae\u09c7\u0987\u09b2", "Phone / WhatsApp": "\u09ab\u09cb\u09a8 / WhatsApp",
    "Service needed": "\u09aa\u09cd\u09b0\u09df\u09cb\u099c\u09a8\u09c0\u09df \u09b8\u09c7\u09ac\u09be", "Related project (optional)": "\u09b8\u0982\u09b6\u09cd\u09b2\u09bf\u09b7\u09cd\u099f \u09aa\u09cd\u09b0\u0995\u09b2\u09cd\u09aa (\u0990\u099a\u09cd\u099b\u09bf\u0995)",
    "Project location": "\u09aa\u09cd\u09b0\u0995\u09b2\u09cd\u09aa\u09c7\u09b0 \u0985\u09ac\u09b8\u09cd\u09a5\u09be\u09a8", "Approx. building size": "\u0986\u09a8\u09c1\u09ae\u09be\u09a8\u09bf\u0995 \u09ad\u09ac\u09a8\u09c7\u09b0 \u0986\u0995\u09be\u09b0",
    "Requirement details": "\u099a\u09be\u09b9\u09bf\u09a6\u09be\u09b0 \u09ac\u09bf\u09ac\u09b0\u09a3", "Attach drawings / BOQ / specs (PDF, JPG, DWG, ZIP)": "\u09a1\u09cd\u09b0\u09df\u09bf\u0982 / BOQ / \u09b8\u09cd\u09aa\u09c7\u09b8\u09bf\u09ab\u09bf\u0995\u09c7\u09b6\u09a8 \u09b8\u0982\u09af\u09c1\u0995\u09cd\u09a4 \u0995\u09b0\u09c1\u09a8 (PDF, JPG, DWG, ZIP)",
    "I agree to be contacted about this enquiry by phone, email or WhatsApp.": "\u0986\u09ae\u09bf \u098f\u0987 \u0985\u09a8\u09c1\u09b8\u09a8\u09cd\u09a7\u09be\u09a8 \u09b8\u09ae\u09cd\u09aa\u09b0\u09cd\u0995\u09c7 \u09ab\u09cb\u09a8, \u0987\u09ae\u09c7\u0987\u09b2 \u09ac\u09be WhatsApp-\u098f \u09af\u09cb\u0997\u09be\u09af\u09cb\u0997 \u0995\u09b0\u09a4\u09c7 \u09b8\u09ae\u09cd\u09ae\u09a4 \u0986\u099b\u09bf\u0964",
    "Project / company name": "\u09aa\u09cd\u09b0\u0995\u09b2\u09cd\u09aa / \u0995\u09cb\u09ae\u09cd\u09aa\u09be\u09a8\u09bf\u09b0 \u09a8\u09be\u09ae", "When do you need it?": "\u0995\u0996\u09a8 \u09aa\u09cd\u09b0\u09df\u09cb\u099c\u09a8?",
    "Project stage": "\u09aa\u09cd\u09b0\u0995\u09b2\u09cd\u09aa\u09c7\u09b0 \u09aa\u09b0\u09cd\u09af\u09be\u09df", "Building type": "\u09ad\u09ac\u09a8\u09c7\u09b0 \u09a7\u09b0\u09a8", "Eave height (metres)": "\u0995\u09be\u09b0\u09cd\u09a8\u09bf\u09b8 \u0989\u099a\u09cd\u09cd\u09af\u09a4\u09be (\u09ae\u09bf\u099f\u09be\u09b0)",
    "Length (metres)": "\u09a6\u09c8\u09b0\u09cd\u0998\u09cd\u09af (\u09ae\u09bf\u099f\u09be\u09b0)", "Width / clear span (metres)": "\u09aa\u09cd\u09b0\u09b8\u09cd\u09a5 / \u0995\u09cd\u09b2\u09bf\u09af\u09bc\u09be\u09b0 \u09b8\u09cd\u09aa\u09cd\u09af\u09be\u09a8 (\u09ae\u09bf\u099f\u09be\u09b0)",
    "Approximate floor area": "\u0986\u09a8\u09c1\u09ae\u09be\u09a8\u09bf\u0995 \u09ab\u09cd\u09b2\u09cb\u09b0 \u098f\u09b0\u09bf\u09df\u09be", "Wall cladding": "\u0993\u09df\u09be\u09b2 \u0995\u09cd\u09b2\u09cd\u09af\u09be\u09a1\u09bf\u0982", "Roofing": "\u09b0\u09c1\u09ab\u09bf\u0982",
    "Insulation": "\u0987\u09a8\u09b8\u09c1\u09b2\u09c7\u09b6\u09a8", "Mezzanine / floors": "\u09ae\u09c7\u099c\u09be\u09a8\u09be\u0987\u09a8 / \u09ab\u09cd\u09b2\u09cb\u09b0", "Overhead crane": "\u0993\u09ad\u09be\u09b0\u09b9\u09c7\u09a1 \u0995\u09cd\u09b0\u09c7\u09a8",
    "Openings (shutters / docks)": "\u0996\u09cb\u09b2\u09be \u099c\u09be\u09df\u0997\u09be (\u09b6\u09be\u099f\u09be\u09b0 / \u09a1\u0995)", "Floor loading / use": "\u09ab\u09cd\u09b2\u09cb\u09b0 \u09b2\u09cb\u09a1 / \u09ac\u09cd\u09af\u09ac\u09b9\u09be\u09b0",
    "Civil & RCC works": "\u09b8\u09bf\u09ad\u09bf\u09b2 \u0993 RCC \u0995\u09be\u099c", "Steel structure erection": "\u09b8\u09cd\u099f\u09bf\u09bb \u0995\u09be\u09a0\u09be\u09ae\u09cb \u09b8\u09cd\u09a5\u09be\u09aa\u09a8", "Architectural & finishing": "\u0986\u09b0\u09cd\u0995\u09bf\u099f\u09c7\u0995\u099a\u09be\u09b0\u09be\u09b2 \u0993 \u09ab\u09bf\u09a8\u09bf\u09b6\u09bf\u0982",
    "MEP coordination": "MEP \u09b8\u09ae\u09a8\u09cd\u09ac\u09df", "Site condition": "\u09b8\u09be\u0987\u099f\u09c7\u09b0 \u0985\u09ac\u09b8\u09cd\u09a5\u09be", "Architectural design": "\u0986\u09b0\u09cd\u0995\u09bf\u099f\u09c7\u0995\u099a\u09be\u09b0\u09be\u09b2 \u09a1\u09bf\u099c\u09be\u0987\u09a8",
    "Structural design & calculations": "\u09b8\u09cd\u099f\u09cd\u09b0\u09be\u0995\u099a\u09be\u09b0\u09be\u09b2 \u09a1\u09bf\u099c\u09be\u0987\u09a8 \u0993 \u09b9\u09bf\u09b8\u09be\u09ac", "Fabrication shop drawings": "\u09ab\u09cd\u09af\u09be\u09ac\u09cd\u09b0\u09bf\u0995\u09c7\u09b6\u09a8 \u09b6\u09aa \u09a1\u09cd\u09b0\u09df\u09bf\u0982", "3D modelling / BIM": "3D \u09ae\u09a1\u09c7\u09b2\u09bf\u0982 / BIM",
    "Approval / authority submission support": "\u0985\u09a8\u09c1\u09ae\u09cb\u09a6\u09a8 / \u0995\u09b0\u09cd\u09a4\u09c3\u09aa\u0995\u09cd\u09b7 \u099c\u09ae\u09be \u09b8\u09b9\u09be\u09df\u09a4\u09be", "Plot size": "\u09aa\u09cd\u09b2\u099f\u09c7\u09b0 \u0986\u0995\u09be\u09b0", "Purpose": "\u0989\u09a6\u09cd\u09a6\u09c7\u09b6\u09cd\u09af",
    "Products needed": "\u09aa\u09cd\u09b0\u09df\u09cb\u099c\u09a8\u09c0\u09df \u09aa\u09a3\u09cd\u09af", "Approx. quantity": "\u0986\u09a8\u09c1\u09ae\u09be\u09a8\u09bf\u0995 \u09aa\u09b0\u09bf\u09ae\u09be\u09a3", "Tell us about your requirement": "\u0986\u09aa\u09a8\u09be\u09b0 \u09aa\u09cd\u09b0\u09df\u09cb\u099c\u09a8 \u09b8\u09ae\u09cd\u09aa\u09b0\u09cd\u0995\u09c7 \u09ac\u09b2\u09c1\u09a8",
    "Compiled brief": "\u09b8\u0982\u0995\u09b2\u09bf\u09a4 \u09b8\u0982\u0995\u09cd\u09b7\u09c7\u09aa", "Drawings / documents (optional)": "\u09a1\u09cd\u09b0\u09df\u09bf\u0982 / \u09a8\u09a5\u09bf (\u0990\u099a\u09cd\u099b\u09bf\u0995)",
    "Browse Projects": "\u09aa\u09cd\u09b0\u0995\u09b2\u09cd\u09aa \u09a6\u09c7\u0996\u09c1\u09a8", "Back Home": "\u09b9\u09cb\u09ae\u09c7 \u09ab\u09bf\u09b0\u09c1\u09a8", "Continue on WhatsApp": "WhatsApp-\u098f \u098f\u0997\u09bf\u09df\u09c7 \u09af\u09be\u09a8",
    "What happens next": "\u098f\u09b0\u09aa\u09b0 \u0995\u09c0 \u09b9\u09ac\u09c7", "Talk to us directly": "\u09b8\u09b0\u09be\u09b8\u09b0\u09bf \u0995\u09a5\u09be \u09ac\u09b2\u09c1\u09a8",
    "Get in Touch": "\u09af\u09cb\u0997\u09be\u09af\u09cb\u0997 \u0995\u09b0\u09c1\u09a8", "Your name": "\u0986\u09aa\u09a8\u09be\u09b0 \u09a8\u09be\u09ae", "Phone": "\u09ab\u09cb\u09a8", "Message": "\u09ac\u09be\u09b0\u09cd\u09a4\u09be",
    "Preferred date": "\u09aa\u099b\u09a8\u09cd\u09a6\u09c7\u09b0 \u09a4\u09be\u09b0\u09bf\u0996", "Visit location": "\u09ad\u09bf\u099c\u09bf\u099f\u09c7\u09b0 \u09b8\u09cd\u09a5\u09be\u09a8", "What would you like to see?": "\u0986\u09aa\u09a8\u09bf \u0995\u09c0 \u09a6\u09c7\u0996\u09a4\u09c7 \u099a\u09be\u09a8?",
    "Best time": "\u09b8\u09c7\u09b0\u09be \u09b8\u09ae\u09df", "Topic (optional)": "\u09ac\u09bf\u09b7\u09df (\u0990\u099a\u09cd\u099b\u09bf\u0995)", "Send us a message": "\u0986\u09ae\u09be\u09a6\u09c7\u09b0 \u09ac\u09be\u09b0\u09cd\u09a4\u09be \u09aa\u09be\u09a0\u09be\u09a8", "Request a Callback": "\u0995\u09b2\u09ac\u09cd\u09af\u09be\u0995\u09c7\u09b0 \u0985\u09a8\u09c1\u09b0\u09cb\u09a7 \u0995\u09b0\u09c1\u09a8",
    "Keyword": "\u0995\u09c0\u0993\u09df\u09be\u09b0\u09cd\u09a1", "Phase": "\u09ab\u09c7\u099c", "Category": "\u0995\u09cd\u09af\u09be\u099f\u09be\u0997\u09b0\u09bf", "Type": "\u09a7\u09b0\u09a8", "Location": "\u0985\u09ac\u09b8\u09cd\u09a5\u09be\u09a8", "Sort": "\u09b8\u09be\u099c\u09be\u09a8",
    "Search Projects": "\u09aa\u09cd\u09b0\u0995\u09b2\u09cd\u09aa \u0996\u09c1\u0981\u099c\u09c1\u09a8", "Reset all filters": "\u09b8\u09ac \u09ab\u09bf\u09b2\u09cd\u099f\u09be\u09b0 \u09b0\u09bf\u09b8\u09c7\u099f",
    "What's included": "\u09af\u09be \u0985\u09a8\u09cd\u09a4\u09b0\u09cd\u09ad\u09c1\u0995\u09cd\u09a4", "Our process": "\u0986\u09ae\u09be\u09a6\u09c7\u09b0 \u09aa\u09cd\u09b0\u0995\u09cd\u09b0\u09bf\u09af\u09bc\u09be", "Recent work": "\u09b8\u09be\u09ae\u09cd\u09aa\u09cd\u09aa\u09cd\u09b0\u09a4\u09bf\u0995 \u0995\u09be\u099c",
    "Building size (sqft)": "\u09ad\u09ac\u09a8\u09c7\u09b0 \u0986\u0995\u09be\u09b0 (\u09ac\u09b0\u09cd\u0997\u09ab\u09c1\u099f)", "Building use": "\u09ad\u09ac\u09a8\u09c7\u09b0 \u09ac\u09cd\u09af\u09ac\u09b9\u09be\u09b0", "Eave height": "\u0995\u09be\u09b0\u09cd\u09a8\u09bf\u09b8 \u0989\u099a\u09cd\u099a\u09a4\u09be",
    "Get Exact Quotation \u2192": "\u09b8\u09a0\u09bf\u0995 \u0995\u09cb\u099f\u09c7\u09b6\u09a8 \u09aa\u09be\u09a8 \u2192", "Our Services": "\u0986\u09ae\u09be\u09a6\u09c7\u09b0 \u09b8\u09c7\u09ac\u09be", "Discuss your building": "\u0986\u09aa\u09a8\u09be\u09b0 \u09ad\u09ac\u09a8 \u09a8\u09bf\u09df\u09c7 \u0986\u09b2\u09cb\u099a\u09a8\u09be \u0995\u09b0\u09c1\u09a8",
    "Company Profile": "\u0995\u09cb\u09ae\u09cd\u09aa\u09be\u09a8\u09bf \u09aa\u09cd\u09b0\u09cb\u09ab\u09be\u0987\u09b2", "What we do": "\u0986\u09ae\u09b0\u09be \u09af\u09be \u0995\u09b0\u09bf", "How we deliver": "\u0986\u09ae\u09b0\u09be \u0995\u09c0\u0997\u09be\u09ac\u09c7 \u09b8\u09b0\u09ac\u09b0\u09be\u09b9 \u0995\u09b0\u09bf",
    "EPEC at a glance": "\u098f\u0995 \u09a8\u099c\u09b0\u09c7 EPEC", "Discuss your project": "\u0986\u09aa\u09a8\u09be\u09b0 \u09aa\u09cd\u09b0\u0995\u09b2\u09cd\u09aa \u09a8\u09bf\u09df\u09c7 \u0986\u09b2\u09cb\u099a\u09a8\u09be \u0995\u09b0\u09c1\u09a8",
    "News & Updates": "\u0996\u09ac\u09b0 \u0993 \u0986\u09aa\u09a1\u09c7\u099f", "Work with EPEC": "EPEC-\u098f\u09b0 \u09b8\u09be\u09a5\u09c7 \u0995\u09be\u099c \u0995\u09b0\u09c1\u09a8", "Open positions": "\u0996\u09be\u09b2\u09bf \u09aa\u09a6",
    "How to apply": "\u0995\u09c0\u0997\u09be\u09ac\u09c7 \u0986\u09ac\u09c7\u09a6\u09a8 \u0995\u09b0\u09ac\u09c7\u09a8", "Life at EPEC": "EPEC-\u098f \u099c\u09c0\u09ac\u09a8", "Send CV \u2192": "CV \u09aa\u09be\u09a0\u09be\u09a8 \u2192",
    "Don't see your role?": "\u0986\u09aa\u09a8\u09be\u09b0 \u09ad\u09c2\u09ae\u09bf\u0995\u09be \u09a6\u09c7\u0996\u099a\u09c7\u09a8 \u09a8\u09be?",
    "Quotation reference": "\u0995\u09cb\u099f\u09c7\u09b6\u09a8 \u09b0\u09c7\u09ab\u09be\u09b0\u09c7\u09a8\u09cd\u09b8", "Need to add details?": "\u09ac\u09bf\u09ac\u09b0\u09a3 \u09af\u09cb\u0997 \u0995\u09b0\u09a4\u09c7 \u099a\u09be\u09a8?", "Request status": "\u0985\u09a8\u09c1\u09b0\u09cb\u09a7\u09c7\u09b0 \u0985\u09ac\u09b8\u09cd\u09a5\u09be", "Reference": "\u09b0\u09c7\u09ab\u09be\u09b0\u09c7\u09a8\u09cd\u09b8",
    "Project Overview": "\u09aa\u09cd\u09b0\u0995\u09b2\u09cd\u09aa \u09b8\u09be\u09b0\u09b8\u0982\u0995\u09cd\u09b7\u09c7\u09aa", "Project Details": "\u09aa\u09cd\u09b0\u0995\u09b2\u09cd\u09aa\u09c7\u09b0 \u09ac\u09bf\u09ac\u09b0\u09a3", "Photo Gallery": "\u09ab\u09c2\u099f\u09cb \u0997\u09cd\u09af\u09be\u09b2\u09be\u09b0\u09bf", "Project Video": "\u09aa\u09cd\u09b0\u0995\u09b2\u09cd\u09aa \u09ad\u09bf\u09a1\u09bf\u0993",
    "Similar Projects": "\u098f\u0995\u0987 \u09a7\u09b0\u09a8\u09c7\u09b0 \u09aa\u09cd\u09b0\u0995\u09b2\u09cd\u09aa", "Load Map": "\u09ae\u09cd\u09af\u09be\u09aa \u09b2\u09cb\u09a1 \u0995\u09b0\u09c1\u09a8", "\u2190 All Projects": "\u2190 \u09b8\u09ac \u09aa\u09cd\u09b0\u0995\u09b2\u09cd\u09aa", "Next Project \u2192": "\u09aa\u09b0\u09ac\u09b0\u09cd\u09a4\u09c0 \u09aa\u09cd\u09b0\u0995\u09b2\u09cd\u09aa \u2192",
    "WhatsApp Us": "\u0986\u09ae\u09be\u09a6\u09c7\u09b0 WhatsApp \u0995\u09b0\u09c1\u09a8", "Download Brochure (PDF)": "\u09ac\u09cd\u09b0\u09cb\u09b6\u09bf\u0993\u09b0 \u09a1\u09be\u0989\u09a8\u09b2\u09cb\u09a1 (PDF)", "Start a Similar Project": "\u098f\u0995\u0987 \u09a7\u09b0\u09a8\u09c7\u09b0 \u09aa\u09cd\u09b0\u0995\u09b2\u09cd\u09aa \u09b6\u09c1\u09b0\u09c1 \u0995\u09b0\u09c1\u09a8",
    "Project Brochure": "\u09aa\u09cd\u09b0\u0995\u09b2\u09cd\u09aa \u09ac\u09cd\u09b0\u09cb\u09b6\u09bf\u0993\u09b0", "Register Your Interest": "\u0986\u09b7\u09b9 \u09a8\u09bf\u09ac\u09a8\u09cd\u09a7\u09a8 \u0995\u09b0\u09c1\u09a8", "Key Facts": "\u09ae\u09c2\u09b2 \u09a4\u09a5\u09cd\u09af",
    "Quick Links": "\u09a6\u09cd\u09b0\u09c1\u09a4 \u09b2\u09bf\u0999\u09cd\u0995", "Contact Us": "\u09af\u09cb\u0997\u09be\u09af\u09cb\u0997", "Head Office": "\u09aa\u09cd\u09b0\u09a7\u09be\u09a8 \u0985\u09ab\u09bf\u09b8",
    "Continue \u2192": "\u099a\u09be\u09b2\u09bf\u09df\u09c7 \u09af\u09be\u09a8 \u2192", "\u2190 Back": "\u2190 \u09aa\u09c7\u099b\u09a8\u09c7", "Request Quotation \u2192": "\u0995\u09cb\u099f\u09c7\u09b6\u09a8 \u0985\u09a8\u09c1\u09b0\u09cb\u09a7 \u0995\u09b0\u09c1\u09a8 \u2192",
    "Submit Guided Request \u2192": "\u09a8\u09bf\u09b0\u09cd\u09a6\u09c7\u09b6\u09bf\u09a4 \u0985\u09a8\u09c1\u09b0\u09cb\u09a7 \u09aa\u09be\u09a0\u09be\u09a8 \u2192", "Send via WhatsApp": "WhatsApp-\u098f \u09aa\u09be\u09a0\u09be\u09a8", "Track Request \u2192": "\u099f\u09cd\u09b0\u09cd\u09af\u09be\u0995 \u0995\u09b0\u09c1\u09a8 \u2192",
    "Send Message \u2192": "\u09ac\u09be\u09b0\u09cd\u09a4\u09be \u09aa\u09be\u09a0\u09be\u09a8 \u2192", "Request Visit \u2192": "\u09ad\u09bf\u099c\u09bf\u099f\u09c7\u09b0 \u0985\u09a8\u09c1\u09b0\u09cb\u09a7 \u2192", "Request Callback \u2192": "\u0995\u09b2\u09ac\u09cd\u09af\u09be\u0995\u09c7\u09b0 \u0985\u09a8\u09c1\u09b0\u09cb\u09a7 \u2192",
    "Step 1 of 3 \u2014 Your details": "\u09a7\u09be\u09aa \u09e7/\u09e9 \u2014 \u0986\u09aa\u09a8\u09be\u09b0 \u09ac\u09bf\u09ac\u09b0\u09a3", "Step 2 of 3 \u2014 Project details": "\u09a7\u09be\u09aa \u09e8/\u09e9 \u2014 \u09aa\u09cd\u09b0\u0995\u09b2\u09cd\u09aa\u09c7\u09b0 \u09ac\u09bf\u09ac\u09b0\u09a3", "Step 3 of 3 \u2014 Attachments & confirmation": "\u09a7\u09be\u09aa \u09e9/\u09e9 \u2014 \u09b8\u0982\u09af\u09c1\u0995\u09cd\u09a4\u09bf \u0993 \u09a8\u09bf\u09b6\u09cd\u099a\u09bf\u09a4\u0995\u09b0\u09a3",
    "Step 1 of 4 \u2014 Your details": "\u09a7\u09be\u09aa \u09e7/\u09ea \u2014 \u0986\u09aa\u09a8\u09be\u09b0 \u09ac\u09bf\u09ac\u09b0\u09a3", "Step 2 of 4 \u2014 Project basics": "\u09a7\u09be\u09aa \u09e8/\u09ea \u2014 \u09aa\u09cd\u09b0\u0995\u09b2\u09cd\u09aa\u09c7\u09b0 \u09ae\u09c2\u09b2\u09ad\u09c2\u09a4",
    "Step 3 of 4 \u2014 Guided requirements": "\u09a7\u09be\u09aa \u09e9/\u09ea \u2014 \u09a8\u09bf\u09b0\u09cd\u09a6\u09c7\u09b6\u09bf\u09a4 \u09aa\u09cd\u09b0\u09df\u09cb\u099c\u09a8", "Step 4 of 4 \u2014 Review & confirm": "\u09a7\u09be\u09aa \u09ea/\u09ea \u2014 \u09aa\u09b0\u09cd\u09af\u09be\u09b2\u09cb\u099a\u09a8\u09be \u0993 \u09a8\u09bf\u09b6\u09cd\u099a\u09bf\u09a4\u0995\u09b0\u09a3"
  };
  var BN_PH = {
    "Search projects, services, pages\u2026": "\u09aa\u09cd\u09b0\u0995\u09b2\u09cd\u09aa, \u09b8\u09c7\u09ac\u09be, \u09aa\u09c7\u099c \u0996\u09c1\u0981\u099c\u09c1\u09a8\u2026",
    "Project name, location\u2026": "\u09aa\u09cd\u09b0\u0995\u09b2\u09cd\u09aa\u09c7\u09b0 \u09a8\u09be\u09ae, \u0985\u09ac\u09b8\u09cd\u09a5\u09be\u09a8\u2026"
  };
  var SEL = "h1,h2,h3,h4,.lead,.eyebrow,.btn,.chip,.nav-link,.phase-tab,.tab-btn,label,.side-card h3,.form-card h3,.form-note,.m-sub-link,.stat-lbl,.slide-fact,.slide-in p,#themeLbl,.res-count,.crumbs span,.footer h4,.foot-links a";
  function norm(t) { return (t || "").replace(/\s+/g, " ").trim(); }
  function applyAuto(lang) {
    document.querySelectorAll(SEL).forEach(function (el) {
      if (el.closest("[data-i18n]")) return;
      if (el.querySelector("svg") || el.querySelector("img")) return;
      if (el.querySelector("a") && el.tagName !== "A" && !el.classList.contains("btn")) return;
      if (el.dataset.bnOrig === undefined) el.dataset.bnOrig = el.innerHTML;
      var t = norm(el.textContent);
      var star = /\*$/.test(t);
      if (star) t = t.replace(/\s*\*$/, "");
      if (lang === "bn") { if (BN[t]) el.textContent = BN[t] + (star ? " *" : ""); }
      else el.innerHTML = el.dataset.bnOrig;
    });
    document.querySelectorAll("input[placeholder],textarea[placeholder]").forEach(function (el) {
      if (el.dataset.bnPh === undefined) el.dataset.bnPh = el.getAttribute("placeholder") || "";
      var k = norm(el.dataset.bnPh);
      if (lang === "bn" && BN_PH[k]) el.setAttribute("placeholder", BN_PH[k]);
      if (lang === "en") el.setAttribute("placeholder", el.dataset.bnPh);
    });
  }
  window.__bnAuto = applyAuto;
  var btn = document.getElementById("langToggle");
  if (btn) btn.addEventListener("click", function () { applyAuto(document.documentElement.lang === "bn" ? "bn" : "en"); });
})();
