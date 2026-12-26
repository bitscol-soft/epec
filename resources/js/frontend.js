/* EPEC public frontend — ported from approved Gate 2/3 prototype (prototype/assets/style.css) */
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

/* ---- inner page behaviours (prototype/assets/inner.js) ---- */
/* EPEC inner-template behaviours (prototype) — Phase 3 ports to Alpine/Blade */
(function () {
  "use strict";
  var reduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  /* ---------- projects listing: live filter + list toggle + reset ---------- */
  var grid = document.getElementById("projGrid");
  if (grid) {
    var cards = Array.prototype.slice.call(grid.querySelectorAll(".proj-card[data-phase]"));
    var fKw = document.getElementById("fKeyword"), fPhase = document.getElementById("fPhase"),
        fCat = document.getElementById("fCategory"), fType = document.getElementById("fType"),
        fLoc = document.getElementById("fLocation"), fSort = document.getElementById("fSort");
    var countEl = document.getElementById("resCount"), emptyEl = document.getElementById("emptyState");
    var chipsEl = document.getElementById("activeChips");
    function apply() {
      var kw = (fKw.value || "").toLowerCase().trim();
      var vis = 0; var labels = [];
      if (fPhase.value) labels.push(["fPhase", fPhase.options[fPhase.selectedIndex].text]);
      if (fCat.value) labels.push(["fCategory", fCat.options[fCat.selectedIndex].text]);
      if (fType.value) labels.push(["fType", fType.options[fType.selectedIndex].text]);
      if (fLoc.value) labels.push(["fLocation", fLoc.options[fLoc.selectedIndex].text]);
      if (kw) labels.push(["fKeyword", "“" + kw + "”"]);
      cards.forEach(function (c) {
        var ok = (!fPhase.value || c.dataset.phase === fPhase.value) &&
                 (!fCat.value || c.dataset.category === fCat.value) &&
                 (!fType.value || c.dataset.type === fType.value) &&
                 (!fLoc.value || c.dataset.location === fLoc.value) &&
                 (!kw || c.dataset.search.indexOf(kw) > -1);
        c.classList.toggle("hidden", !ok);
        if (ok) vis++;
      });
      /* sort by size */
      if (fSort.value === "size-desc" || fSort.value === "size-asc") {
        var sorted = cards.slice().sort(function (a, b) {
          return fSort.value === "size-desc" ? b.dataset.size - a.dataset.size : a.dataset.size - b.dataset.size;
        });
        sorted.forEach(function (c) { grid.appendChild(c); });
      }
      countEl.textContent = vis + (vis === 1 ? " project" : " projects");
      emptyEl.style.display = vis ? "none" : "block";
      chipsEl.innerHTML = labels.map(function (l) {
        return '<button type="button" class="fchip" data-clear="' + l[0] + '">' + l[1] + ' ✕</button>';
      }).join("");
      chipsEl.querySelectorAll("[data-clear]").forEach(function (ch) {
        ch.addEventListener("click", function () {
          var el = document.getElementById(ch.dataset.clear);
          el.value = ""; apply();
        });
      });
    }
    [fKw, fPhase, fCat, fType, fLoc, fSort].forEach(function (el) {
      el.addEventListener("input", apply); el.addEventListener("change", apply);
    });
    var reset = document.getElementById("resetFilters");
    if (reset) reset.addEventListener("click", function () {
      [fKw, fPhase, fCat, fType, fLoc].forEach(function (el) { el.value = ""; }); apply();
    });
    var gBtn = document.getElementById("viewGrid"), lBtn = document.getElementById("viewList"), mBtn = document.getElementById("viewMap"), mapView = document.getElementById("mapView");
    function setView(mode) {
      if (lBtn) lBtn.classList.toggle("on", mode === "list");
      if (gBtn) gBtn.classList.toggle("on", mode === "grid");
      if (mBtn) mBtn.classList.toggle("on", mode === "map");
      if (mode === "list") grid.classList.add("list-view"); else grid.classList.remove("list-view");
      grid.style.display = mode === "map" ? "none" : "";
      if (mapView) mapView.style.display = mode === "map" ? "" : "none";
    }
    if (gBtn) gBtn.addEventListener("click", function () { setView("grid"); });
    if (lBtn) lBtn.addEventListener("click", function () { setView("list"); });
    if (mBtn) mBtn.addEventListener("click", function () { setView("map"); });
    apply();
  }

  /* ---------- project detail: thumb swap + tabs ---------- */
  var mainImg = document.getElementById("detailMainImg");
  if (mainImg) {
    var thumbs = document.querySelectorAll(".d-thumb");
    thumbs.forEach(function (t) {
      t.addEventListener("click", function () {
        thumbs.forEach(function (x) { x.classList.remove("on"); });
        t.classList.add("on");
        mainImg.src = t.dataset.full;
        mainImg.alt = t.alt;
      });
    });
  }
  document.querySelectorAll(".d-tab").forEach(function (btn) {
    btn.addEventListener("click", function () {
      document.querySelectorAll(".d-tab").forEach(function (b) { b.setAttribute("aria-selected", "false"); });
      btn.setAttribute("aria-selected", "true");
      document.querySelectorAll(".d-pane").forEach(function (p) {
        p.classList.toggle("active", p.dataset.pane === btn.dataset.tab);
      });
    });
  });

  /* ---------- gallery: tabs + project filter + lightbox ---------- */
  var gWrap = document.getElementById("galleryWrap");
  if (gWrap) {
    var photos = Array.prototype.slice.call(gWrap.querySelectorAll(".g-item"));
    document.querySelectorAll(".g-tab").forEach(function (btn) {
      btn.addEventListener("click", function () {
        document.querySelectorAll(".g-tab").forEach(function (b) { b.setAttribute("aria-selected", "false"); });
        btn.setAttribute("aria-selected", "true");
        var tab = btn.dataset.gtab;
        document.getElementById("gPhotos").style.display = tab === "photos" ? "" : "none";
        document.getElementById("gVideos").style.display = tab === "videos" ? "" : "none";
      });
    });
    document.querySelectorAll(".g-fchip").forEach(function (chip) {
      chip.addEventListener("click", function () {
        document.querySelectorAll(".g-fchip").forEach(function (c) { c.classList.remove("on"); });
        chip.classList.add("on");
        var f = chip.dataset.gfilter;
        photos.forEach(function (it) {
          it.style.display = (f === "all" || it.dataset.project === f) ? "" : "none";
        });
      });
    });
    /* lightbox */
    var lb = document.getElementById("lightbox"), lbImg = document.getElementById("lbImg"),
        lbCap = document.getElementById("lbCaption"), lbCount = document.getElementById("lbCount");
    var lbList = [], lbIdx = 0;
    function openLb(item) {
      lbList = photos.filter(function (p) { return p.style.display !== "none"; });
      lbIdx = Math.max(0, lbList.indexOf(item));
      renderLb();
      lb.classList.add("open"); document.body.style.overflow = "hidden";
      document.getElementById("lbClose").focus();
    }
    function renderLb() {
      var it = lbList[lbIdx]; if (!it) return;
      var vf = lb.querySelector(".video-frame"); if (vf) { vf.innerHTML = ""; vf.style.display = "none"; }
      lbImg.style.display = "";
      lbImg.src = it.dataset.full || it.querySelector("img").src;
      lbCap.textContent = it.dataset.caption || "";
      lbCount.textContent = (lbIdx + 1) + " / " + lbList.length;
    }
    function closeLb() { lb.classList.remove("open"); document.body.style.overflow = ""; }
    photos.forEach(function (it) { it.addEventListener("click", function () { openLb(it); }); });
    document.getElementById("lbClose").addEventListener("click", closeLb);
    document.getElementById("lbPrev").addEventListener("click", function () { lbIdx = (lbIdx - 1 + lbList.length) % lbList.length; renderLb(); });
    document.getElementById("lbNext").addEventListener("click", function () { lbIdx = (lbIdx + 1) % lbList.length; renderLb(); });
    lb.addEventListener("click", function (e) { if (e.target === lb) closeLb(); });
    document.addEventListener("keydown", function (e) {
      if (!lb.classList.contains("open")) return;
      if (e.key === "Escape") closeLb();
      if (e.key === "ArrowLeft") document.getElementById("lbPrev").click();
      if (e.key === "ArrowRight") document.getElementById("lbNext").click();
    });
    /* video cards: play embedded video in lightbox (facade) */
    document.querySelectorAll(".v-card").forEach(function (vc) {
      vc.addEventListener("click", function () {
        var vid = vc.dataset.video;
        var frame = lb.querySelector(".video-frame");
        if (vid) {
          if (!frame) { frame = document.createElement("div"); frame.className = "video-frame"; lbImg.parentNode.insertBefore(frame, lbImg.nextSibling); }
          frame.innerHTML = '<iframe src="https://www.youtube-nocookie.com/embed/' + vid + '?autoplay=1&rel=0" title="Project video" allow="accelerometer; autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>';
          frame.style.display = "block"; lbImg.style.display = "none";
          lbCap.textContent = vc.dataset.caption || "Project video";
        } else {
          if (frame) { frame.innerHTML = ""; frame.style.display = "none"; }
          lbImg.style.display = ""; lbImg.src = vc.dataset.full || vc.querySelector("img").src;
          lbCap.textContent = vc.dataset.caption || "";
        }
        lbCount.textContent = "Video";
        lb.classList.add("open"); document.body.style.overflow = "hidden";
      });
    });
  }

  /* ---------- RFQ: prefill from URL + draft autosave + fake submit ---------- */
  var rfq = document.getElementById("rfqForm");
  if (rfq) {
    var q = new URLSearchParams(window.location.search);
    var svc = document.getElementById("rfqService"), proj = document.getElementById("rfqProject");
    if (q.get("service") && svc) svc.value = q.get("service");
    if (q.get("project") && proj) proj.value = q.get("project").replace(/-/g, " ");
    /* restore draft */
    var saved = null;
    try { saved = JSON.parse(localStorage.getItem("epec-rfq-draft") || "null"); } catch (e) {}
    if (saved) {
      rfq.querySelectorAll("[name]").forEach(function (el) {
        if (saved[el.name] !== undefined && el.type !== "checkbox") el.value = saved[el.name];
      });
      var note = document.getElementById("draftNote");
      if (note) note.textContent = "Draft restored from this device.";
    }
    rfq.addEventListener("input", function () {
      var data = {};
      rfq.querySelectorAll("[name]").forEach(function (el) { if (el.type !== "file") data[el.name] = el.value; });
      try { localStorage.setItem("epec-rfq-draft", JSON.stringify(data)); } catch (e) {}
      var note = document.getElementById("draftNote");
      if (note) note.textContent = "Draft saved on this device ✓";
    });
    var fileInput = document.getElementById("rfqFile"), fileList = document.getElementById("rfqFileList");
    if (fileInput) fileInput.addEventListener("change", function () {
      fileList.innerHTML = Array.prototype.map.call(fileInput.files, function (f) {
        return "<span class='ffile'>📎 " + f.name + " (" + Math.max(1, Math.round(f.size / 1024)) + " KB)</span>";
      }).join("");
    });
    /* submit: real POST to QuotationController (no prototype fake-success) */
  }
  /* contact submit: real POST to ContactController */
})();
/* ---------- RFQ multi-step wizard + drag & drop + WhatsApp continuation ---------- */
(function () {
  var form = document.getElementById("rfqForm");
  if (!form) return;
  var steps = form.querySelectorAll(".rfq-step"),
      bars = document.querySelectorAll("#rfqProgress span"),
      label = document.getElementById("rfqStepLabel"),
      back = document.getElementById("rfqBack"),
      next = document.getElementById("rfqNext"),
      submit = document.getElementById("rfqSubmit"),
      wa = document.getElementById("rfqWhatsapp");
  if (!steps.length) return;
  var labels = { 1: "Step 1 of 3 — Your details", 2: "Step 2 of 3 — Project details", 3: "Step 3 of 3 — Attachments & confirmation" };
  var cur = 1;
  function show(n) {
    cur = n;
    steps.forEach(function (s) { s.hidden = parseInt(s.getAttribute("data-step"), 10) !== n; });
    bars.forEach(function (b, i) { b.classList.toggle("on", i < n); });
    if (label) label.textContent = labels[n];
    if (back) back.hidden = n === 1;
    if (next) next.hidden = n === 3;
    if (submit) submit.hidden = n !== 3;
  }
  function validStep(n) {
    var fields = steps[n - 1].querySelectorAll("input,select,textarea");
    for (var i = 0; i < fields.length; i++) {
      if (!fields[i].checkValidity()) { fields[i].reportValidity(); fields[i].focus(); return false; }
    }
    return true;
  }
  if (next) next.addEventListener("click", function () { if (validStep(cur)) show(Math.min(3, cur + 1)); });
  if (back) back.addEventListener("click", function () { show(Math.max(1, cur - 1)); });
  if (wa) wa.addEventListener("click", function () {
    var g = function (id) { var e = document.getElementById(id); return e ? e.value : ""; };
    var txt = "Hello EPEC, I would like a quotation.\n" + (g("rfqName") ? "Name: " + g("rfqName") + "\n" : "") + (g("rfqService") ? "Service: " + g("rfqService") + "\n" : "") + (g("rfqLoc") ? "Location: " + g("rfqLoc") + "\n" : "") + (g("rfqMsg") ? "Requirement: " + g("rfqMsg") : "");
    wa.href = "https://wa.me/8801713009928?text=" + encodeURIComponent(txt);
  });
  var drop = document.getElementById("rfqDrop"), file = document.getElementById("rfqFile");
  if (drop && file) {
    drop.addEventListener("click", function (e) { if (e.target !== file) file.click(); });
    ["dragenter", "dragover"].forEach(function (ev) { drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.add("drag"); }); });
    ["dragleave", "drop"].forEach(function (ev) { drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.remove("drag"); }); });
    drop.addEventListener("drop", function (e) { if (e.dataTransfer && e.dataTransfer.files) { file.files = e.dataTransfer.files; file.dispatchEvent(new Event("change", { bubbles: true })); } });
  }
  show(1);
})();

/* ---------- RFQ: advanced guided requirements mode ---------- */
(function () {
  var adv = document.getElementById("rfqAdvForm");
  if (!adv) return;
  var quick = document.getElementById("rfqForm");
  var bQ = document.getElementById("modeQuick"), bA = document.getElementById("modeAdv");
  function copyFields(from, to) {
    if (!from || !to) return;
    ["name", "company", "email", "phone", "service", "project", "location"].forEach(function (n) {
      var a = from.querySelector("[name='" + n + "']"), b = to.querySelector("[name='" + n + "']");
      if (a && b && !b.value && a.value) b.value = a.value;
    });
  }
  function setMode(toAdv) {
    if (quick) quick.hidden = toAdv;
    adv.hidden = !toAdv;
    if (bQ) { bQ.classList.toggle("on", !toAdv); bQ.setAttribute("aria-selected", String(!toAdv)); }
    if (bA) { bA.classList.toggle("on", toAdv); bA.setAttribute("aria-selected", String(toAdv)); }
    if (toAdv) copyFields(quick, adv); else copyFields(adv, quick);
  }
  if (bQ) bQ.addEventListener("click", function () { setMode(false); });
  if (bA) bA.addEventListener("click", function () { setMode(true); });

  var steps = adv.querySelectorAll(".adv-step"),
      bars = document.querySelectorAll("#advProgress span"),
      label = document.getElementById("advStepLabel"),
      back = document.getElementById("advBack"), next = document.getElementById("advNext"),
      submit = document.getElementById("advSubmit"), wa = document.getElementById("advWhatsapp"),
      svc = document.getElementById("advService");
  var labels = { 1: "Step 1 of 4 — Your details", 2: "Step 2 of 4 — Project basics", 3: "Step 3 of 4 — Guided requirements", 4: "Step 4 of 4 — Review & confirm" };
  var cur = 1;
  function show(n) {
    cur = n;
    steps.forEach(function (s) { s.hidden = parseInt(s.getAttribute("data-astep"), 10) !== n; });
    bars.forEach(function (b, i) { b.classList.toggle("on", i < n); });
    if (label) label.textContent = labels[n];
    if (back) back.hidden = n === 1;
    if (next) next.hidden = n === 4;
    if (submit) submit.hidden = n !== 4;
    if (n === 4) compile();
  }
  function validStep(n) {
    var f = steps[n - 1].querySelectorAll("input,select,textarea");
    for (var i = 0; i < f.length; i++) {
      var el = f[i];
      if (el.type === "file" || el.type === "hidden") continue;
      if (!el.checkValidity()) { el.reportValidity(); el.focus(); return false; }
    }
    return true;
  }
  if (next) next.addEventListener("click", function () { if (validStep(cur)) show(Math.min(4, cur + 1)); });
  if (back) back.addEventListener("click", function () { show(Math.max(1, cur - 1)); });

  /* service-conditional panels (value slug in prototype, label match in Laravel) */
  var panels = adv.querySelectorAll(".adv-panel");
  function svcText() { return svc && svc.selectedIndex > 0 ? svc.options[svc.selectedIndex].text.toLowerCase() : ""; }
  function panelOn(k) {
    var v = svc ? svc.value : "", t = svcText();
    if (v === "") return k === "steel-building";
    if (k === v) return true;
    if (k === "steel-building" && t.indexOf("steel") > -1) return true;
    if (k === "construction-management" && t.indexOf("construction") > -1) return true;
    if (k === "design-studio" && t.indexOf("design") > -1) return true;
    if (k === "real-estate" && t.indexOf("real estate") > -1) return true;
    if (k === "trading" && t.indexOf("trading") > -1) return true;
    if (k === "other" && t.indexOf("other") > -1) return true;
    return false;
  }
  function syncPanels() { panels.forEach(function (p) { p.hidden = !panelOn(p.getAttribute("data-panel")); }); }
  if (svc) svc.addEventListener("change", syncPanels);
  syncPanels();

  /* live floor-area estimate */
  var lenEl = document.getElementById("advLen"), widEl = document.getElementById("advWid"),
      areaEl = document.getElementById("advArea"), sizeEl = document.getElementById("advSize");
  function calcArea() {
    var l = parseFloat(lenEl && lenEl.value), w = parseFloat(widEl && widEl.value);
    if (!areaEl) return;
    if (l > 0 && w > 0) {
      var m2 = Math.round(l * w), sf = Math.round(l * w * 10.7639);
      areaEl.textContent = "\u2248 " + m2.toLocaleString("en-US") + " m\u00b2 \u00b7 " + sf.toLocaleString("en-US") + " sqft";
      if (sizeEl) sizeEl.value = sf.toLocaleString("en-US") + " sqft (approx. " + l + "m \u00d7 " + w + "m)";
    } else {
      areaEl.textContent = "Enter length & width to see the approximate floor area.";
      if (sizeEl) sizeEl.value = "";
    }
  }
  if (lenEl) lenEl.addEventListener("input", calcArea);
  if (widEl) widEl.addEventListener("input", calcArea);

  function val(id) { var e = document.getElementById(id); return e ? e.value.trim() : ""; }
  function selText(id) { var e = document.getElementById(id); return e && e.selectedIndex > 0 ? e.options[e.selectedIndex].text : ""; }
  function checks(name) { var out = []; adv.querySelectorAll("input[name='" + name + "']:checked").forEach(function (c) { out.push(c.value); }); return out.join(", "); }
  function esc(t) { return t.replace(/&/g, "&amp;").replace(/</g, "&lt;"); }
  function compile() {
    var lines = ["Guided quotation request (advanced form)"], rows = [];
    function add(lbl, v) { if (v) { lines.push(lbl + ": " + v); rows.push([lbl, v]); } }
    add("Service", selText("advService") || val("advService"));
    add("Project", val("advProject")); add("Location", val("advLoc"));
    add("Timeline", selText("advTimeline")); add("Project stage", selText("advStage"));
    if (panelOn("steel-building")) {
      add("Building type", selText("advBType"));
      add("Dimensions (L \u00d7 W)", val("advLen") && val("advWid") ? val("advLen") + "m \u00d7 " + val("advWid") + "m" : "");
      add("Eave height", val("advHeight") ? val("advHeight") + "m" : "");
      add("Approx. floor area", areaEl && areaEl.textContent.indexOf("\u2248") === 0 ? areaEl.textContent : "");
      add("Wall cladding", selText("advCladding")); add("Roof", selText("advRoof"));
      add("Insulation", selText("advInsulation")); add("Mezzanine", selText("advMezz"));
      add("Crane", selText("advCrane")); add("Openings", val("advOpen")); add("Floor loading", val("advLoad"));
    }
    if (panelOn("construction-management")) { add("Scope", checks("adv_cm_scope")); add("Site condition", selText("advSite")); }
    if (panelOn("design-studio")) add("Deliverables", checks("adv_ds_deliv"));
    if (panelOn("real-estate")) { add("Plot size", val("advPlot")); add("Purpose", selText("advPurpose")); }
    if (panelOn("trading")) { add("Products needed", val("advProducts")); add("Quantity", val("advQty")); }
    if (panelOn("other")) add("Requirement", val("advGeneric"));
    var msg = document.getElementById("advMsg");
    if (msg) msg.value = lines.join("\n");
    var sum = document.getElementById("advSummary");
    if (sum) sum.innerHTML = rows.length ? rows.map(function (r) { return "<div class='sum-row'><span>" + esc(r[0]) + "</span><b>" + esc(r[1]) + "</b></div>"; }).join("") : "<p class='form-note'>No details filled yet \u2014 go back and add a few.</p>";
    return lines.join("\n");
  }
  if (wa) wa.addEventListener("click", function () { wa.href = "https://wa.me/8801713009928?text=" + encodeURIComponent("Hello EPEC, guided quotation request:\n" + compile()); });
  adv.addEventListener("submit", function () { compile(); });

  /* drag & drop */
  var drop = document.getElementById("advDrop"), file = document.getElementById("advFile"), flist = document.getElementById("advFileList");
  if (drop && file) {
    drop.addEventListener("click", function (e) { if (e.target !== file) file.click(); });
    ["dragenter", "dragover"].forEach(function (ev) { drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.add("drag"); }); });
    ["dragleave", "drop"].forEach(function (ev) { drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.remove("drag"); }); });
    drop.addEventListener("drop", function (e) { if (e.dataTransfer && e.dataTransfer.files) { file.files = e.dataTransfer.files; file.dispatchEvent(new Event("change", { bubbles: true })); } });
  }
  if (file && flist) file.addEventListener("change", function () { flist.innerHTML = Array.prototype.map.call(file.files, function (f) { return "<span class='ffile'>\ud83d\udcce " + f.name + "</span>"; }).join(""); });

  /* draft autosave */
  try {
    var saved = JSON.parse(localStorage.getItem("epec-rfq-adv-draft") || "null");
    if (saved) {
      adv.querySelectorAll("[name]").forEach(function (el) { if (saved[el.name] !== undefined && el.type !== "file" && el.type !== "checkbox") el.value = saved[el.name]; });
      var dn = document.getElementById("advDraftNote");
      if (dn) dn.textContent = "Draft restored from this device.";
      calcArea(); syncPanels();
    }
  } catch (e) {}
  adv.addEventListener("input", function () {
    var d = {};
    adv.querySelectorAll("[name]").forEach(function (el) { if (el.type !== "file") d[el.name] = el.value; });
    try { localStorage.setItem("epec-rfq-adv-draft", JSON.stringify(d)); } catch (e) {}
    var dn = document.getElementById("advDraftNote");
    if (dn) dn.textContent = "Draft saved on this device \u2713";
    calcArea();
  });

  show(1);
})();


/* search popover toggle (Laravel) */
(function () {
  var sBtn = document.getElementById("searchBtn"), panel = document.getElementById("siteSearch"),
      input = document.getElementById("siteSearchInput"), closeBtn = document.getElementById("siteSearchClose");
  if (!sBtn || !panel) return;
  sBtn.addEventListener("click", function () { panel.hidden = !panel.hidden; if (!panel.hidden && input) input.focus(); });
  if (closeBtn) closeBtn.addEventListener("click", function () { panel.hidden = true; sBtn.focus(); });
  document.addEventListener("keydown", function (e) { if (e.key === "Escape" && !panel.hidden) panel.hidden = true; });
  document.addEventListener("click", function (e) { if (panel.hidden) return; if (!panel.contains(e.target) && !sBtn.contains(e.target)) panel.hidden = true; });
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

/* ---------- cost estimator (steel building) ---------- */
(function () {
  var f = document.getElementById("estForm"); if (!f) return;
  function v(id) { var e = document.getElementById(id); return e ? e.value : ""; }
  function calc() {
    var area = parseFloat(v("estArea")) || 0;
    var bases = { warehouse: 3200, factory: 3800, commercial: 4500, cold: 5200 };
    var base = bases[v("estType")] || 3200, mult = 1;
    if (v("estHeight") === "9-12") mult *= 1.08;
    if (v("estHeight") === "12+") mult *= 1.16;
    if (v("estCladding") === "sandwich") mult *= 1.12;
    if (v("estCladding") === "rcc") mult *= 0.95;
    var rate = Math.round(base * mult / 10) * 10;
    var lo = Math.round(area * rate * 0.85), hi = Math.round(area * rate * 1.15);
    var fmt = function (n) { return "\u09f3" + n.toLocaleString("en-US"); };
    var out = document.getElementById("estOut"), sub = document.getElementById("estOutSub");
    if (out) out.textContent = area > 0 ? fmt(lo) + " \u2013 " + fmt(hi) : "\u09f3 \u2013";
    if (sub) sub.textContent = area > 0 ? ("Approx. " + rate.toLocaleString("en-US") + " BDT/sqft \u00b7 " + area.toLocaleString("en-US") + " sqft") : "Enter your building size to see an indicative range.";
    return { area: area, rate: rate, lo: lo, hi: hi };
  }
  f.addEventListener("input", calc); calc();
  var btn = document.getElementById("estQuoteBtn");
  if (btn) btn.addEventListener("click", function () {
    var r = calc();
    var t = "Cost estimator: " + v("estType") + " building, " + r.area.toLocaleString("en-US") + " sqft, height " + v("estHeight") + ", cladding " + v("estCladding") + " \u2014 indicative range BDT " + r.lo.toLocaleString("en-US") + " to " + r.hi.toLocaleString("en-US") + " (" + r.rate.toLocaleString("en-US") + " BDT/sqft). Please price accurately.";
    try { localStorage.setItem("epec-estimator", t); } catch (e) {}
    if (window.trackEvent) trackEvent("estimator_quote_click", {});
  });
})();

/* ---------- RFQ: prefill from estimator ---------- */
(function () {
  try {
    var t = localStorage.getItem("epec-estimator"); if (!t) return;
    var m = document.getElementById("rfqMsg");
    if (m && !m.value) { m.value = t; var n = document.getElementById("draftNote"); if (n) n.textContent = "Estimator result added \u2014 adjust or add details, then continue."; }
  } catch (e) {}
})();

/* ---------- lazy map facades ---------- */
document.querySelectorAll(".map-facade").forEach(function (fc) {
  var b = fc.querySelector("button"); if (!b) return;
  b.addEventListener("click", function () {
    var ifr = document.createElement("iframe");
    ifr.src = fc.getAttribute("data-map-src"); ifr.loading = "lazy"; ifr.title = "Map";
    ifr.setAttribute("allowfullscreen", "");
    fc.innerHTML = ""; fc.style.padding = "0"; fc.appendChild(ifr);
    if (window.trackEvent) trackEvent("map_load", {});
  });
});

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
