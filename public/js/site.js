
(function(){
  "use strict";
  var fa = function(n){ return Number(n).toLocaleString("fa-IR"); };
  document.querySelectorAll("svg").forEach(function(svg){
    svg.setAttribute("aria-hidden","true"); svg.setAttribute("focusable","false");
  });

  /* منوی موبایل */
  var burger = document.getElementById("burger");
  var mobileMenu = document.getElementById("mobileMenu");
  function setMenu(open){
    document.body.classList.toggle("menu-open", open);
    burger.setAttribute("aria-expanded", open ? "true" : "false");
    if(open){
      var first = mobileMenu.querySelector("nav a");
      if(first) setTimeout(function(){ first.focus(); }, 60);
    }
  }
  burger.addEventListener("click", function(){
    setMenu(!document.body.classList.contains("menu-open"));
  });
  mobileMenu.querySelectorAll("a").forEach(function(a){
    a.addEventListener("click", function(){ setMenu(false); });
  });
  document.addEventListener("keydown", function(e){
    if(e.key === "Escape" && document.body.classList.contains("menu-open")){
      setMenu(false); burger.focus();
    }
  });

  /* لینک فعال منوی دسکتاپ */
  var navLinks = document.querySelectorAll(".nav-links a");
  var spy = new IntersectionObserver(function(entries){
    entries.forEach(function(e){
      if(e.isIntersecting){
        navLinks.forEach(function(a){
          a.classList.toggle("active", a.getAttribute("href") === "#" + e.target.id);
        });
      }
    });
  }, {rootMargin:"-40% 0px -55% 0px"});
  ["home","services","works","about","pricing","faq"].forEach(function(id){
    var el = document.getElementById(id);
    if(el) spy.observe(el);
  });

  /* اسلایدرهای موبایل: نقطه‌ها، قبلی/بعدی، شمارنده و نوار پیشرفت */
  var sliderDefs = [
    [".svc-grid", "خدمات"],
    ["#worksGrid", "نمونه‌کارها"],
    [".steps", "روند انجام پروژه"],
    [".plans", "تعرفه‌ها"],
    [".members", "تیم ما"]
  ];
  sliderDefs.forEach(function(def){
    var track = document.querySelector(def[0]);
    if(!track) return;
    track.setAttribute("tabindex", "0");
    track.setAttribute("aria-label", def[1] + " — برای دیدن بقیه بکشید");

    var controls = document.createElement("div");
    controls.className = "slider-controls";
    var prev = document.createElement("button");
    prev.className = "slider-arrow"; prev.setAttribute("aria-label", "مورد قبلی");
    prev.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m9 6 6 6-6 6"/></svg>';
    var next = document.createElement("button");
    next.className = "slider-arrow"; next.setAttribute("aria-label", "مورد بعدی");
    next.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m15 6-6 6 6 6"/></svg>';
    var dotsBox = document.createElement("div");
    dotsBox.className = "slider-dots";
    var count = document.createElement("span");
    count.className = "slider-count"; count.setAttribute("aria-hidden", "true");
    var prog = document.createElement("div");
    prog.className = "slider-progress"; prog.setAttribute("aria-hidden", "true");
    prog.innerHTML = "<i></i>";
    track.parentNode.insertBefore(controls, track.nextSibling);
    controls.appendChild(prev); controls.appendChild(dotsBox);
    controls.appendChild(count); controls.appendChild(next);
    controls.parentNode.insertBefore(prog, controls.nextSibling);

    function items(){
      return Array.prototype.filter.call(track.children, function(el){
        return !el.classList.contains("hide");
      });
    }
    function current(){
      var list = items(), edge = track.getBoundingClientRect().right, best = 0, bd = Infinity;
      list.forEach(function(it, i){
        var d = Math.abs(it.getBoundingClientRect().right - edge);
        if(d < bd){ bd = d; best = i; }
      });
      return {list:list, index:best};
    }
    function buildDots(){
      dotsBox.innerHTML = "";
      items().forEach(function(item, i){
        var d = document.createElement("button");
        d.setAttribute("aria-label", def[1] + " — مورد " + fa(i + 1));
        d.innerHTML = "<i></i>";
        d.addEventListener("click", function(){ goTo(i); });
        dotsBox.appendChild(d);
      });
      sync();
    }
    function sync(){
      var c = current();
      if(!c.list.length) return;
      Array.prototype.forEach.call(dotsBox.children, function(d, i){
        d.classList.toggle("on", i === c.index);
      });
      count.textContent = fa(c.index + 1) + " از " + fa(c.list.length);
      prog.firstChild.style.width = ((c.index + 1) / c.list.length * 100) + "%";
    }
    function goTo(i){
      var c = current();
      if(!c.list.length) return;
      var t = Math.max(0, Math.min(i, c.list.length - 1));
      c.list[t].scrollIntoView({
        behavior: window.matchMedia("(prefers-reduced-motion: reduce)").matches ? "auto" : "smooth",
        inline:"start", block:"nearest"
      });
    }
    prev.addEventListener("click", function(){ goTo(current().index - 1); });
    next.addEventListener("click", function(){ goTo(current().index + 1); });
    var ticking = false;
    track.addEventListener("scroll", function(){
      if(ticking) return;
      ticking = true;
      requestAnimationFrame(function(){ sync(); ticking = false; });
    }, {passive:true});
    window.addEventListener("resize", sync);
    new MutationObserver(function(){ buildDots(); })
      .observe(track, {attributes:true, attributeFilter:["class"], subtree:true});
    buildDots();
  });

  /* فیلتر نمونه‌کارها */
  var filterBtns = document.querySelectorAll(".filters button");
  var works = document.querySelectorAll("#worksGrid .work");
  filterBtns.forEach(function(btn){
    btn.addEventListener("click", function(){
      filterBtns.forEach(function(b){
        b.classList.remove("on"); b.setAttribute("aria-pressed", "false");
      });
      btn.classList.add("on"); btn.setAttribute("aria-pressed", "true");
      var f = btn.getAttribute("data-filter");
      works.forEach(function(w){
        w.classList.toggle("hide", !(f === "all" || w.getAttribute("data-cat") === f));
      });
    });
  });

  /* نظر مشتریان */
  var slides = document.querySelectorAll(".tst-slide");
  var tstDots = document.getElementById("tstDots");
  var cur = 0, timer = null, tstPaused = false;
  var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
  slides.forEach(function(_, i){
    var d = document.createElement("button");
    d.setAttribute("aria-label", "نمایش نظر " + fa(i + 1));
    d.innerHTML = "<i></i>";
    if(i === 0) d.classList.add("on");
    d.addEventListener("click", function(){ go(i); restart(); });
    tstDots.appendChild(d);
  });
  var dots = tstDots.querySelectorAll("button");
  function go(i){
    cur = (i + slides.length) % slides.length;
    slides.forEach(function(s, j){ s.classList.toggle("on", j === cur); });
    dots.forEach(function(d, j){ d.classList.toggle("on", j === cur); });
    var st = document.getElementById("tstStatus");
    if(st) st.textContent = "نظر " + fa(cur + 1) + " از " + fa(slides.length);
  }
  function restart(){
    clearInterval(timer);
    if(tstPaused || reduceMotion.matches) return;
    timer = setInterval(function(){ if(!document.hidden) go(cur + 1); }, 7000);
  }
  var tstPause = document.getElementById("tstPause");
  tstPause.addEventListener("click", function(){
    tstPaused = !tstPaused;
    tstPause.setAttribute("aria-pressed", tstPaused ? "true" : "false");
    tstPause.setAttribute("aria-label", tstPaused ? "ادامه‌ی چرخش خودکار نظرات" : "توقف چرخش خودکار نظرات");
    tstPause.innerHTML = tstPaused
      ? '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.5v13l11-6.5z"/></svg>'
      : '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="6" y="5" width="4" height="14" rx="1"/><rect x="14" y="5" width="4" height="14" rx="1"/></svg>';
    restart();
  });
  document.getElementById("tstNext").addEventListener("click", function(){ go(cur + 1); restart(); });
  document.getElementById("tstPrev").addEventListener("click", function(){ go(cur - 1); restart(); });
  var tstCard = document.getElementById("tstCard"), touchX = null;
  tstCard.addEventListener("mouseenter", function(){ clearInterval(timer); });
  tstCard.addEventListener("mouseleave", restart);
  tstCard.addEventListener("focusin", function(){ clearInterval(timer); });
  tstCard.addEventListener("focusout", restart);
  tstCard.addEventListener("touchstart", function(e){ touchX = e.touches[0].clientX; }, {passive:true});
  tstCard.addEventListener("touchend", function(e){
    if(touchX === null) return;
    var dx = e.changedTouches[0].clientX - touchX;
    if(Math.abs(dx) > 45){ go(dx > 0 ? cur - 1 : cur + 1); restart(); }
    touchX = null;
  }, {passive:true});
  restart();

  /* پرسش‌های متداول */
  var faqItems = document.querySelectorAll(".faq-item");
  function setFaq(item, open){
    var a = item.querySelector(".faq-a");
    var q = item.querySelector(".faq-q");
    item.classList.toggle("open", open);
    q.setAttribute("aria-expanded", open ? "true" : "false");
    a.style.maxHeight = open ? a.scrollHeight + "px" : "0px";
  }
  faqItems.forEach(function(item, i){
    var a = item.querySelector(".faq-a");
    a.id = "faq-a-" + (i + 1);
    a.setAttribute("role", "region");
    item.querySelector(".faq-q").setAttribute("aria-controls", a.id);
    if(item.classList.contains("open")) setFaq(item, true);
    item.querySelector(".faq-q").addEventListener("click", function(){
      var willOpen = !item.classList.contains("open");
      faqItems.forEach(function(it){ setFaq(it, false); });
      if(willOpen) setFaq(item, true);
    });
  });
  window.addEventListener("resize", function(){
    faqItems.forEach(function(item){
      if(item.classList.contains("open")) setFaq(item, true);
    });
  });

  /* انتخاب پلن از بخش تعرفه‌ها */
  var serviceSel = document.getElementById("service");
  var planOption = document.getElementById("planOption");
  document.querySelectorAll("[data-plan]").forEach(function(a){
    a.addEventListener("click", function(){
      planOption.textContent = a.getAttribute("data-plan");
      planOption.value = a.getAttribute("data-plan");
      serviceSel.value = a.getAttribute("data-plan");
    });
  });

  /* کپی شماره و ایمیل */
  document.querySelectorAll("[data-copy]").forEach(function(btn){
    btn.addEventListener("click", function(){
      var text = btn.getAttribute("data-copy");
      function done(){
        var old = btn.textContent;
        btn.textContent = "کپی شد";
        setTimeout(function(){ btn.textContent = old; }, 1800);
      }
      if(navigator.clipboard && navigator.clipboard.writeText){
        navigator.clipboard.writeText(text).then(done).catch(done);
      } else { done(); }
    });
  });

  /* نوار چسبان نزدیک تماس و فوتر پنهان می‌شود */
  var stickyCta = document.getElementById("stickyCta");
  var hideZones = [document.getElementById("contact"), document.getElementById("footer")];
  var zoneState = hideZones.map(function(){ return false; });
  var zoneIO = new IntersectionObserver(function(entries){
    entries.forEach(function(e){
      var idx = hideZones.indexOf(e.target);
      if(idx > -1) zoneState[idx] = e.isIntersecting;
    });
    stickyCta.classList.toggle("hide", zoneState.some(Boolean));
  }, {rootMargin:"0px 0px -40% 0px"});
  hideZones.forEach(function(z){ if(z) zoneIO.observe(z); });

  ["name","phone","msg"].forEach(function(id){
    var el = document.getElementById(id);
    el.addEventListener("input", function(){
      this.closest(".field").classList.remove("invalid");
      this.setAttribute("aria-invalid", "false");
    });
    el.addEventListener("blur", function(){
      if(!this.value.trim()) return;
      if(id === "name") check("f-name", this.value.trim().length >= 2);
      if(id === "phone") check("f-phone", this.value.replace(/[^0-9۰-۹]/g, "").length >= 10);
      if(id === "msg") check("f-msg", this.value.trim().length >= 10);
    });
  });

  /* فرم تماس: ارسال به سرور */
  var form = document.getElementById("contactForm");
  var note = document.getElementById("formNote");
  var submitBtn = form.querySelector('button[type="submit"]');
  function check(id, ok){
    var field = document.getElementById(id);
    field.classList.toggle("invalid", !ok);
    var input = field.querySelector("input, textarea");
    if(input) input.setAttribute("aria-invalid", ok ? "false" : "true");
    return ok;
  }
  form.addEventListener("submit", function(ev){
    ev.preventDefault();
    var name = document.getElementById("name").value.trim();
    var phoneRaw = document.getElementById("phone").value.trim();
    var phoneDigits = phoneRaw.replace(/[^0-9۰-۹]/g, "");
    var msg = document.getElementById("msg").value.trim();
    var ok = true;
    ok = check("f-name", name.length >= 2) && ok;
    ok = check("f-phone", phoneDigits.length >= 10) && ok;
    ok = check("f-msg", msg.length >= 10) && ok;
    if(!ok){
      note.textContent = "چند فیلد کامل نیست؛ فیلدهایی را که قرمز شده‌اند بررسی کنید.";
      note.classList.add("show");
      var firstBad = form.querySelector(".field.invalid input, .field.invalid textarea");
      if(firstBad) firstBad.focus();
      return;
    }
    submitBtn.disabled = true;
    note.classList.remove("show");
    var token = document.querySelector('meta[name="csrf-token"]').getAttribute("content");
    fetch(form.getAttribute("action"), {
      method: "POST",
      headers: {"Content-Type": "application/json", "X-CSRF-TOKEN": token, "Accept": "application/json"},
      body: JSON.stringify({
        name: name,
        phone: phoneRaw,
        service: document.getElementById("service").value,
        budget: document.getElementById("budget").value,
        message: msg
      })
    }).then(function(res){
      return res.json().then(function(data){ return {ok: res.ok, data: data}; });
    }).then(function(r){
      if(r.ok){
        note.textContent = "سپاس‌گزاریم " + name + ". درخواست شما ثبت شد؛ حداکثر تا پایان روز کاری بعد تماس می‌گیریم.";
        note.classList.add("show");
        form.reset();
      } else {
        var first = r.data && r.data.errors ? Object.values(r.data.errors)[0][0] : "ارسال نشد. دوباره تلاش کنید.";
        note.textContent = first;
        note.classList.add("show");
      }
    }).catch(function(){
      note.textContent = "ارتباط برقرار نشد. دوباره تلاش کنید یا با دفتر تماس بگیرید.";
      note.classList.add("show");
    }).then(function(){
      submitBtn.disabled = false;
    });
  });
})();

/* پیشرفت مطالعه، دکمه بازگشت به بالا و سایه‌ی هدر */
(function(){
  "use strict";
  var header = document.getElementById("header");
  var bar = document.createElement("div");
  bar.className = "scroll-progress"; bar.setAttribute("aria-hidden", "true");
  bar.innerHTML = "<i></i>";
  document.body.appendChild(bar);
  var fill = bar.firstChild;
  var topBtn = document.createElement("button");
  topBtn.className = "to-top"; topBtn.type = "button";
  topBtn.setAttribute("aria-label", "بازگشت به بالای صفحه");
  topBtn.innerHTML = '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m6 14 6-6 6 6"/></svg>';
  document.body.appendChild(topBtn);
  function onScroll(){
    var y = window.scrollY || document.documentElement.scrollTop;
    var h = document.documentElement.scrollHeight - window.innerHeight;
    fill.style.width = (h > 0 ? Math.min(100, (y / h) * 100) : 0) + "%";
    if (header) header.classList.toggle("scrolled", y > 12);
    topBtn.classList.toggle("show", y > 600);
  }
  topBtn.addEventListener("click", function(){ window.scrollTo({ top: 0, behavior: "smooth" }); });
  window.addEventListener("scroll", onScroll, { passive: true });
  onScroll();
})();
