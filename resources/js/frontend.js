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
    /* video cards reuse lightbox shell with caption note */
    document.querySelectorAll(".v-card").forEach(function (vc) {
      vc.addEventListener("click", function () {
        lbImg.src = vc.dataset.full || vc.querySelector("img").src;
        lbCap.textContent = (vc.dataset.caption || "") + " — video footage to be embedded from project media in build.";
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
