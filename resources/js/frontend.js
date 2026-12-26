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
  var idx = 0, timer = null, playing = !reduced;
  for (var i = 0; i < slides; i++) {
    var d = document.createElement("button");
    d.className = "h-dot" + (i === 0 ? " active" : "");
    d.setAttribute("aria-label", "Go to slide " + (i + 1));
    d.setAttribute("aria-current", i === 0 ? "true" : "false");
    (function (n) { d.addEventListener("click", function () { go(n); restart(); }); })(i);
    dotsWrap.appendChild(d);
  }
  function syncVideo() {
    track.querySelectorAll(".bg-video-frame").forEach(function (f) {
      var slideEl = f.closest(".slide");
      var isCur = slideEl && Array.prototype.indexOf.call(track.children, slideEl) === idx;
      if (isCur && playing && !reduced) { if (!f.getAttribute("src")) f.setAttribute("src", f.dataset.vsrc); }
      else if (f.getAttribute("src")) { f.removeAttribute("src"); }
    });
  }
  function go(n) {
    idx = (n + slides) % slides;
    track.style.transform = "translateX(-" + idx * 100 + "%)";
    cur.textContent = ("0" + (idx + 1)).slice(-2);
    dotsWrap.querySelectorAll(".h-dot").forEach(function (el, k) {
      el.classList.toggle("active", k === idx);
      el.setAttribute("aria-current", k === idx ? "true" : "false");
    });
    syncVideo();
  }
  function restart() {
    if (reduced) return;
    playing = true;
    clearInterval(timer);
    timer = setInterval(function () { go(idx + 1); }, 6000);
    syncVideo();
  }
  function pauseVideo() { playing = false; syncVideo(); }
  document.getElementById("heroNext").addEventListener("click", function () { go(idx + 1); restart(); });
  document.getElementById("heroPrev").addEventListener("click", function () { go(idx - 1); restart(); });
  var hero = document.querySelector(".hero");
  hero.addEventListener("mouseenter", function () { clearInterval(timer); pauseVideo(); });
  hero.addEventListener("focusin", function () { clearInterval(timer); pauseVideo(); });
  hero.addEventListener("focusout", function () { restart(); });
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
    function closeLb() { var vf = lb.querySelector(".video-frame"); if (vf) { vf.innerHTML = ""; vf.style.display = "none"; } lb.classList.remove("open"); document.body.style.overflow = ""; }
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
    document.querySelectorAll("button.v-card").forEach(function (vc) {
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


/* ---------- Bangla UI translation (text-matched) ---------- */
(function () {
  var BN = {
    "Home": "\u09b9\u09cb\u09ae", "About \u25be": "\u0986\u09ae\u09be\u09a6\u09c7\u09b0 \u09b8\u09ae\u09cd\u09aa\u09b0\u09cd\u0995\u09c7 \u25be", "Services \u25be": "\u09b8\u09c7\u09ac\u09be\u09b8\u09ae\u09c2\u09b9 \u25be", "Projects \u25be": "\u09aa\u09cd\u09b0\u0995\u09b2\u09cd\u09aa\u09b8\u09ae\u09c2\u09b9 \u25be",
    "Board of Directors":"\u09aa\u09b0\u09bf\u099a\u09be\u09b2\u09a8\u09be \u09aa\u09b0\u09cd\u09b7\u09a6",
    "Global Offices":"\u0997\u09cd\u09b2\u09cb\u09ac\u09be\u09b2 \u0985\u09ab\u09bf\u09b8\u09b8\u09ae\u09c2\u09b9",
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
    "Step 3 of 4 \u2014 Guided requirements": "\u09a7\u09be\u09aa \u09e9/\u09ea \u2014 \u09a8\u09bf\u09b0\u09cd\u09a6\u09c7\u09b6\u09bf\u09a4 \u09aa\u09cd\u09b0\u09df\u09cb\u099c\u09a8", "Step 4 of 4 \u2014 Review & confirm": "\u09a7\u09be\u09aa \u09ea/\u09ea \u2014 \u09aa\u09b0\u09cd\u09af\u09be\u09b2\u09cb\u099a\u09a8\u09be \u0993 \u09a8\u09bf\u09b6\u09cd\u099a\u09bf\u09a4\u0995\u09b0\u09a3",
    "There is no honest single rate — cost depends on span, height, cladding, crane loads, foundations and location. Send your drawing or BOQ through Get a Quotation and our engineers will respond with itemised pricing within 1 working day.": "একটি সং একক হার নেই — খরচ নির্ভর করে স্প্যান, উচ্ঘতা, ক্ল্যাডিং, ক্রেন লোড, ফাউন্ডেশন ও অবস্থানের উপর। আপনার ড্রয়িং বা BOQ Get a Quotation-এর মাধ্যমে পাঠান, আমাদের ইঞ্জিনিয়াররা ১ কর্মদিবসের মধ্যে আইটেমাইজড মূল্য জানাবেন।",
    "Timelines depend on size, design complexity and site access. Because fabrication runs in parallel with civil works at our Tangail factories, overall programmes are typically much shorter than conventional construction — your agreed programme is fixed before fabrication begins.": "সময়সীমা আকার, ডিজাইনের জটিলতা ও সাইট অ্যাক্সেসের উপর নির্ভর করে। যেহেতু আমাদের টাঙ্গাইল কারখানায় সিভিল কাজের সমান্তরালে ফ্যাব্রিকেশন চলে, সামগ্রিক সময়সূচী সাধারণত প্রথাগত নির্মাণের চেয়ে অনেক কম হয় — ফ্যাব্রিকেশন শুরুর আগেই আপনার সম্মত সময়সূচী চূড়ান্ত হয়।",
    "Pre-engineered steel wins on speed, clear spans, future expansion and factory-controlled quality. Conventional construction can suit small or highly customised structures. We review both honestly during your consultation and recommend what fits your project — not just ours.": "প্রি-ইঞ্জিনিয়ারড স্টিল গতি, ক্লিয়ার স্প্যান, ভবিষ্যৎ সম্প্রসারণ ও কারখানা-নিয়ন্ত্রিত মানের দিক থেকে এগিয়ে। ছোট বা অত্যন্ত কাস্টমাইজড কাঠামোর জন্য প্রথাগত নির্মাণ উপযুক্ত হতে পারে। আমরা পরামর্শের সময় দুটোই সততার সাথে পর্যালোচনা করে আপনার প্রকল্পের উপযোগী পরামর্শ দিই।",
    "A plan or sketch with dimensions, the project location, intended use and your timeline is enough to start. Attach drawings or a BOQ on the quotation page — files are kept confidential and used only to prepare your price.": "মাত্রাসহ একটি প্ল্যান বা স্কেচ, প্রকল্পের অবস্থান, উদ্দেশ্যের ব্যবহার ও সময়সীমা শুরু করার জন্য যথেষ্ট। কোটেশন পেজে ড্রয়িং বা BOQ সংযুক্ত করুন — ফাইলগুলো গোপন রাখা হয় এবং শুধু মূল্য তৈরিতে ব্যবহৃত হয়।",
    "Nationwide. Our head office is in Uttara, Dhaka, with two factories in Tangail handling fabrication and nationwide transportation and erection.": "সারাদেশব্যাপী। আমাদের প্রধান অফিস উত্তরা, ঢাকায়; টাঙ্গাইলের দুটি কারখানা থেকে সারাদেশে ফ্যাব্রিকেশন, পরিবহন ও স্থাপন করा হয়।",
    "Yes. Every project closes with documented handover, and our maintenance support stays a phone call away — which is why most of our work comes from returning clients.": "হ্যাঁ। প্রতিটি প্রকল্প নথিভुক্ত হস্তান্তর দিয়ে শেষ হয়, আর আমাদের রক্ষণাবেক্ষণ সহায়তা এক ফোন কল দূরে — এজন্যই আমাদের অধিকাংশ কাজ ফেরত আসা ক্লায়েন্টদের থেকে।",
    "Planning, fabrication, transportation and erection of pre-engineered steel buildings — executed in-house, on time, without compromising quality.": "প্রি-ইঞ্জিনিয়ারড স্টিল বিল্ডিংয়ের পরিকল্পনা, ফ্যাব্রিকেশন, পরিবহন ও স্থাপন — নিজস্ব দল দিয়ে, সময়মতো, মানের সাথে আপস না করে।",
    "End-to-end project management — planning, documentation, implementation and handover handled by EPEC.": "শুরু থেকে শেষ পর্যন্ত প্রকল্প ব্যবস্থাপনা — পরিকল্পনা, নথি, বাস্তবায়ন ও হস্তান্তর সবই EPEC সামলায়।",
    "Environmental Protection Engineering & Consultants Ltd — contracting and construction management since 2004, headquartered in Uttara, Dhaka.": "এনভায়রনমেন্টাল প্রোটেকশন ইঞ্জিনিয়ারিং অ্যান্ড কনসালটান্টস লিমিটেড — ২০০৪ সাল থেকে কন্ট্রাক্টিং ও নির্মাণ ব্যবস্থাপনা, প্রধান অফিস উত্তরা, ঢাকা।",
    "Tell us about your requirement — attach drawings, BOQ or specs and our engineering team will respond with pricing.": "আপনার প্রয়োজন জানান — ড্রয়িং, BOQ বা স্পেসিফিকেশন সংযুক্ত করুন, আমাদের ইঞ্জিনিয়ারিং টিম মূল্য জানাবে।",
    "Visit our head office in Uttara or either Tangail factory — or send a message and we will reply within one working day.": "উত্তরায় আমাদের প্রধান অফিস অথবা টাঙ্গাইলের যেকোনো কারখানা দেখুন — অথবা বার্তা পাঠান, এক কর্মদিবসের মধ্যে উত্তর দেব।",
    "Engineers, fabrication specialists and site teams — build what is next with us.": "ইঞ্জিনিয়ার, ফ্যাব্রিকেশন বিশেষজ্ঞ ও সাইট টিম — আমাদের সাথে পরবর্তী কী নির্মাণ করুন।",
    "Steel buildings and construction delivered across Bangladesh — filter by phase, category, type or location. Every project opens a full page with specifications, gallery and video.": "সারাদেশে সরবরাহ করা স্টিল বিল্ডিং ও নির্মাণ — ফেজ, ক্যাটাগরি, ধরন বা অবস্থান অনুযাযী ফিল্টার করুন। প্রতিটি প্রকল্পের পূর্ণ পেজে স্পেসিফিকেশন, গ্যালারি ও ভিডিও রয়েছে।",
    "Project milestones, company news and steel-building insights from EPEC.": "EPEC-এর প্রকল্প মাইলফলক, কোম্পানির খবর ও স্টিল-বিল্ডিং অন্তরদৃষ্টি।",
    "Enter the reference from your confirmation email to see where your quotation request stands.": "আপনার কনফার্মেশন ইমেইলের রেফারেন্স দিন, আপনার কোটেশন অনুরোধের অবস্থা দেখুন।",
    "Photographs and videos from EPEC sites across Bangladesh — filter by project, click any image to view it full-screen.": "সারাদেশে EPEC সাইটের ছবি ও ভিডিও — প্রকল্প অনুযাযী ফিল্টার করুন, পূর্ণ পর্দায় দেখতে যেকোনো ছবিতে ক্লিক করুন।",
    "The principles behind every EPEC steel building — safely delivered, on time, without compromise.": "প্রতিটি EPEC স্টিল বিল্ডিংয়ের পেছনের নীতি — নিরাপদে, সময়মতো, আপসহীনভাবে সরবরাহ।",
    "Recognition of the quality and discipline behind every EPEC steel building.": "প্রতিটি EPEC স্টিল বিল্ডিংয়ের পেছনের মান ও শৃঙ্খলার স্বীকৃতি।",
    "Executive involvement and genuine client satisfaction — a note from our Managing Director.": "নির্বাহী সম্পৃক্ততা ও প্রকৃত ক্লায়েন্ট সন্তুষ্টি — আমাদের ব্যবস্থাপনা পরিচালকের একটি বার্তা।",
    "Acquisition, planning, construction and handover — one accountable partner for your development.": "অ্যাকুইজিশন, পরিকল্পনা, নির্মাণ ও হস্তান্তর — আপনার ডেভেলপমেন্টের জন্য একক দায়িত্বশীল অংশীদার।",
    "Interior design, custom furniture and metalwork — designed and fabricated in-house.": "ইন্টেরিয়র ডিজাইন, কাস্টম আসবাব ও ধাতব কাজ — নিজস্বভাবে ডিজাইন ও তৈরি।",
    "Durable, standard-quality products with easy transfer and safe delivery — via our Steel Bazar online store.": "টেকসই, মানসম্মত পণ্য, সহজ লেনদেন ও নিরাপদ ডেলিভারি — আমাদের Steel Bazar অনলাইন স্টোরের মাধ্যমে।",
    "From the first structural drawing to the final bolt, EPEC Steel Building delivers complete pre-engineered buildings for factories, warehouses, power plants and commercial facilities across Bangladesh.": "প্রথম স্ট্রাকচারাল ড্রয়িং থেকে শেষ বোল্ট পর্যন্ত, EPEC Steel Building সারাদেশে কারখানা, গুদাম, বিদ্যুৎকেন্দ্র ও বাণিজ্যিক ভবনের সম্পূর্ণ প্রি-ইঞ্জিনিয়ারড বিল্ডিং সরবরাহ করে।",
    "EPEC's construction management arm runs your project the way we run our own steel buildings: planned backwards from the handover date, documented at every stage, and supervised on site by our resident engineers.": "EPEC-এর নির্মাণ ব্যবস্থাপনা শাখা আপনার প্রকল্প পরিচালনা করে ঠিক আমাদের নিজস্ব স্টিল বিল্ডিংয়ের মতো: হস্তান্তরের তারিখ থেকে পেছনে পরিকল্পনা, প্রতিটি ধাপে নথিভुক্ত, সাইটে আবাসিক ইঞ্জিনিয়ারদের তত্ত্বাবধান।",
    "EPEC Real Estate Ltd applies the group's engineering discipline to development projects: sound acquisition advice, rigorous planning and construction management, and clean documented handover.": "EPEC Real Estate Ltd গ্রুপের ইঞ্জিনিয়ারিং শৃঙ্খলা ডেভেলপমেন্ট প্রকল্পে প্রয়োগ করে: সঠিক অ্যাকুইজিশন পরামর্শ, কঠোর পরিকল্পনা ও নির্মাণ ব্যবস্থাপনা এবং পরিষ্কার নথিভुক্ত হস্তান্তর।",
    "EPEC Design Studio brings the group's fabrication strength indoors: offices, homes, kitchens, commercial spaces and factories designed, visualised and fitted out by our own team.": "EPEC Design Studio গ্রুপের ফ্যাব্রিকেশন শক্তি ঘরের ভেতরে আনে: অফিস, বাসা, রান্নাঘর, বাণিজ্যিক স্থান ও কারখানা — আমাদের নিজস্ব দল দ্বারা ডিজাইন, ভিজ্যুয়ালাইজ ও ফিট-আউট করা।",
    "EPEC Trading supplies durable, standard-quality products for construction and industry, with easy ordering through our Steel Bazar online store and safe nationwide delivery.": "EPEC Trading নির্মাণ ও শিল্পের জন্য টেকসই, মানসম্মত পণ্য সরবরাহ করে — আমাদের Steel Bazar অনলাইন স্টোরের মাধ্যমে সহজ অর্ডার ও সারাদেশে নিরাপদ ডেলিভারি।",
    "Industrial Steel Solutions":"\u0987\u09a8\u09cd\u09a1\u09be\u09b8\u09cd\u099f\u09cd\u09b0\u09bf\u09af\u09bc\u09be\u09b2 \u09b8\u09cd\u099f\u09bf\u09b2 \u09b8\u09b2\u09bf\u0989\u09b6\u09a8",
    "Project & Site Coordination":"\u09aa\u09cd\u09b0\u099c\u09c7\u0995\u09cd\u099f \u0993 \u09b8\u09be\u0987\u099f \u09b8\u09ae\u09a8\u09cd\u09ac\u09af\u09bc",
    "Construction Components Export":"\u0995\u09a8\u09b8\u09cd\u099f\u09cd\u09b0\u09be\u0995\u09b6\u09a8 \u0995\u09ae\u09cd\u09aa\u09cb\u09a8\u09c7\u09a8\u09cd\u099f \u09b0\u09aa\u09cd\u09a4\u09be\u09a8\u09bf",
    "Fabricated Steel Supply":"\u09ab\u09cd\u09af\u09be\u09ac\u09cd\u09b0\u09bf\u0995\u09c7\u099f\u09c7\u09a1 \u09b8\u09cd\u099f\u09bf\u09b2 \u09b8\u09b0\u09ac\u09b0\u09be\u09b9",
    "To safely deliver any project, any time, in any environment for our customers, shareholders, employees, and the communities we serve. Our mission defines what we set out to do each day.": "আমাদের গ্রাহক, শেয়ারহোল্ডার, কর্মী ও সেবা প্রদানকারী সম্প্রদায়ের জন্য যেকোনো প্রকল্প, যেকোনো সময়, যেকোনো পরিবেশে নিরাপদে সরবরাহ করা। আমাদের মিশন প্রতিদিন আমরা কী করতে চাই তা নির্ধারণ করে।",
    "Designs engineered for performance and presence — not just drawn, but proven.": "পারফরম্যান্স ও উপস্থিতির জন্য ইঞ্জিনিয়ার করা ডিজাইন — শুধু আঁকানো নয়, প্রমাণিত।",
    "Quality, health, safety and environment — without exception, at every stage.": "মান, স্বাস্থ্য, নিরাপত্তা ও পরিবেশ — প্রতিটি ধাপে, ব্যতিক্রম ছাড়া।",
    "Specified, tested steel and materials from trusted supply partners.": "বিশ্বস্ত সরবরাহ অংশীদারদের থেকে নির্দিষ্ট ও পরীক্ষিত স্টিল ও উপকরণ।",
    "Repeat clients keep coming back because handover dates are kept.": "হস্তান্তরের তারিখ রাখা হয় বলেই বারবার ক্লায়েন্ট ফিরে আসেন।",
    "A very large factory building in Mirsharai Economic Zone had to be designed, fabricated and erected to a fixed industrial schedule — with no room for material or programme slippage.": "মীরসরাই অর্থনৈতিক অঞ্চলের একটি বিশাল কারখানা ভবন নকশা, ফ্যাব্রিকেশন ও স্থাপন করতে হয়েছিল নির্দিষ্ট শিল্প সময়সূচী অনুযায়ী — উপকরণ বা সময়সূচী বিলম্বের কোনো সুজোগ ছিল না।",
    "EPEC handled design, Tangail fabrication and on-site erection in-house. Large-span frames were engineered around the client's equipment loads and future expansion bays.": "EPEC ডিজাইন, টাঙ্গাইল ফ্যাব্রিকেশন ও সাইটে স্থাপন নিজস্বভাবে সামলেছে। বড়-স্প্যান ফ্রেমগুলো ক্লায়েন্টের সরঞ্জামের লোড ও ভবিষ্যৎ সম্প্রসারণ বে অনুযাযী ইঞ্জিনিয়ার করা হয়েছিল।",
    "Steel erection is progressing frame-by-frame to programme, keeping the client's plant launch on track — the same disciplined delivery behind our repeat-client record.": "স্টিল স্থাপন সময়সূচী অনুযাযী ফ্রেম ধরে ধরে এগিয়ে চলেছে, ক্লায়েন্টের প্লান্ট লঞ্চ সঠিক পথে রেখেছে — একই শৃঙ্খলাবদ্ধ সরবরাহ আমাদের বারবার ক্লায়েন্টদের রেকর্ডের পেছনে।",
    "From power plants to pen factories — AK Khan Group and Bangladesh's leading manufacturers trust EPEC for buildings that perform.": "বিদ্যুৎকেন্দ্র থেকে কলম কারখানা পর্যন্ত — AK Khan Group ও বাংলাদেশের শীর্ষস্থানীয় প্রস্তুতকারকরা পারফর্ম্যান্স দেওয়া ভবনের জন্য EPEC-কে বিশ্বাস করেন।",
    "300,000 sq ft aluminium industry in Gazipur, 232,000 sq ft in Mirsharai Economic Zone — see what is rising right now.": "গাজীপুরে ৩,০০,০০০ বর্গফুট অ্যালুমিনিয়াম শিল্প, মীরসরাই অর্থনৈতিক অঞ্চলে ২,৩২,০০০ বর্গফুট — এখন কী উঠছে দেখুন।"
  };
  var BN_PH = {
    "Search projects, services, pages\u2026": "\u09aa\u09cd\u09b0\u0995\u09b2\u09cd\u09aa, \u09b8\u09c7\u09ac\u09be, \u09aa\u09c7\u099c \u0996\u09c1\u0981\u099c\u09c1\u09a8\u2026",
    "Project name, location\u2026": "\u09aa\u09cd\u09b0\u0995\u09b2\u09cd\u09aa\u09c7\u09b0 \u09a8\u09be\u09ae, \u0985\u09ac\u09b8\u09cd\u09a5\u09be\u09a8\u2026"
  };
  var SEL = "h1,h2,h3,h4,.lead,.eyebrow,.btn,.chip,.nav-link,.phase-tab,.tab-btn,label,.side-card h3,.form-card h3,.form-note,.m-sub-link,.stat-lbl,.slide-fact,.slide-in p,#themeLbl,.res-count,.crumbs span,.footer h4,.foot-links a,.faq-a p,.page-hero p,.doc-body>p,.spotlight p,.why-item p,.tab-pane p,.why-sec p,.why-grid p,.svc-card p";
  function norm(t) { return (t || "").replace(/\s+/g, " ").trim(); }
  function applyAuto(lang) {
    document.querySelectorAll(SEL).forEach(function (el) {
      if (el.closest("[data-i18n]")) return;
      if (el.querySelector("svg") || el.querySelector("img")) return;
      if (el.querySelector("a") && el.tagName !== "A" && !el.classList.contains("btn") && !el.closest(".faq-a")) return;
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

/* ---------- language toggle (full, Laravel) ---------- */
(function () {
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
    if (window.__bnAuto) window.__bnAuto(lang);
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

/* ---------- RFQ: open guided mode when ?mode=adv ---------- */
(function () {
  try {
    if (new URLSearchParams(window.location.search).get("mode") === "adv") {
      var b = document.getElementById("modeAdv"); if (b) b.click();
    }
  } catch (e) {}
})();

/* ---------- standalone video lightbox for pages without #galleryWrap (e.g. project detail) ---------- */
(function () {
  if (document.getElementById("galleryWrap")) return; /* gallery page has its own handler */
  var lb = document.getElementById("lightbox"); if (!lb) return;
  var lbImg = document.getElementById("lbImg"), lbCap = document.getElementById("lbCaption"), lbCount = document.getElementById("lbCount");
  var cards = Array.prototype.slice.call(document.querySelectorAll("button.v-card[data-video]"));
  if (!cards.length) return;
  var idx = 0;
  function frame() {
    var f = lb.querySelector(".video-frame");
    if (!f) { f = document.createElement("div"); f.className = "video-frame"; lbImg.parentNode.insertBefore(f, lbImg.nextSibling); }
    return f;
  }
  function render() {
    var c = cards[idx]; if (!c) return;
    var f = frame();
    f.innerHTML = '<iframe src="https://www.youtube-nocookie.com/embed/' + c.dataset.video + '?autoplay=1&rel=0" title="Project video" allow="accelerometer; autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>';
    f.style.display = "block"; lbImg.style.display = "none";
    lbCap.textContent = c.dataset.caption || "Project video";
    lbCount.textContent = cards.length > 1 ? (idx + 1) + " / " + cards.length : "Video";
  }
  function openLb(i) {
    idx = i; render();
    lb.classList.add("open"); document.body.style.overflow = "hidden";
    var cl = document.getElementById("lbClose"); if (cl) cl.focus();
  }
  function closeLb() {
    var f = frame(); f.innerHTML = ""; f.style.display = "none";
    lb.classList.remove("open"); document.body.style.overflow = "";
  }
  cards.forEach(function (c, i) { c.addEventListener("click", function () { openLb(i); }); });
  var cl = document.getElementById("lbClose"), pv = document.getElementById("lbPrev"), nx = document.getElementById("lbNext");
  if (cl) cl.addEventListener("click", closeLb);
  if (pv) pv.addEventListener("click", function () { idx = (idx - 1 + cards.length) % cards.length; render(); });
  if (nx) nx.addEventListener("click", function () { idx = (idx + 1) % cards.length; render(); });
  lb.addEventListener("click", function (e) { if (e.target === lb) closeLb(); });
  document.addEventListener("keydown", function (e) {
    if (!lb.classList.contains("open")) return;
    if (e.key === "Escape") closeLb();
    else if (e.key === "ArrowLeft" && pv) pv.click();
    else if (e.key === "ArrowRight" && nx) nx.click();
  });
})();

/* ---------- global presence welcome modal: open/close (pins/list rendered server-side) ---------- */
(function () {
  function initGlobal() {
  var modal = document.getElementById("gmodal"); if (!modal) return;
  var lastFocus = null;
  function seen() { try { return !!localStorage.getItem("epec-global-seen"); } catch (e) { return true; } }
  function markSeen() { try { localStorage.setItem("epec-global-seen", "1"); } catch (e) {} }
  function openModal() {
    lastFocus = document.activeElement;
    modal.hidden = false;
    document.body.classList.add("gmodal-open");
    var c = document.getElementById("gmodalClose"); if (c) c.focus();
  }
  function closeModal() {
    modal.hidden = true;
    document.body.classList.remove("gmodal-open");
    markSeen();
    if (lastFocus && lastFocus.focus) lastFocus.focus();
  }
  document.querySelectorAll("[data-open-global]").forEach(function (b) { b.addEventListener("click", openModal); });
  var xc = document.getElementById("gmodalClose"); if (xc) xc.addEventListener("click", closeModal);
  var stay = document.getElementById("gmodalStay"); if (stay) stay.addEventListener("click", closeModal);
  modal.addEventListener("click", function (e) { if (e.target === modal) closeModal(); });
  document.addEventListener("keydown", function (e) { if (e.key === "Escape" && !modal.hidden) closeModal(); });
  modal.querySelectorAll("a.gpin, a.gbranch").forEach(function (a) { a.addEventListener("click", markSeen); });
  if (!seen()) setTimeout(openModal, 700);
  }
  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", initGlobal); else initGlobal();
})();

/* ---------- team photo fallback: broken image -> monogram avatar ---------- */
(function () {
  function monogram(name) {
    var clean = (name || "?").replace(/^(Engr\.|Mrs\.|Md\.?|Mr\.?|Ms\.?)\s+/i, "");
    var parts = clean.split(/\s+/);
    var ini = ((parts[0] || "")[0] || "") + ((parts[1] || "")[0] || "");
    var svg = '<svg xmlns="http://www.w3.org/2000/svg" width="600" height="450"><rect width="600" height="450" fill="#143A5E"/><text x="50%" y="55%" font-family="Arial,sans-serif" font-size="150" font-weight="bold" fill="#7FA8D0" text-anchor="middle">' + ini.toUpperCase() + "</text></svg>";
    return "data:image/svg+xml;charset=UTF-8," + encodeURIComponent(svg);
  }
  document.querySelectorAll(".person img, .md-feature > img").forEach(function (img) {
    function fail() { if (!img.dataset.fb) { img.dataset.fb = "1"; img.src = monogram(img.alt || ""); } }
    if (img.complete && img.naturalWidth === 0) fail();
    img.addEventListener("error", fail);
  });
})();
