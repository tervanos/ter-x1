/*!
 * Vocalis – main.js
 * One jQuery IIFE. Each feature: numbered banner, null-guarded, self-invoked.
 * Reveal animations run from runPageAnimations() after the preloader leaves,
 * so no element needs a 1.5s data-delay to wait for it.
 */
(function ($) {
  "use strict";

  // =========================================================================
  // Function Table of Contents
  // =========================================================================
  //
  //  [00] motion flags
  //  [01] initSmoothScroll
  //  [02] initMobileMenu
  //  [03] setBackgroundImages
  //  [04] initStickyHeader
  //  [05] setHoverActiveClass
  //  [06] counterUp
  //  [07] funMarquee
  //  [08] currentYear
  //  [09] initBackToTop
  //  [10] handleVideoModal
  //  [11] initSliders
  //  [12] initFadeAnim
  //  [13] runSplitAnimations
  //  [14] initImageReveal
  //  [15] initStackingCards
  //  [16] initParallax
  //  [17] initPreloader -> runPageAnimations
  //  [18] initIcons (Lucide only)
  //  [19] initButtonEffects (.btn-circle fill from cursor, [data-magnetic])
  //  [20] initCustomSelects (select.custom-select → accessible listbox)
  //  [21] initDatePickers (input[data-datepicker] → calendar popover)
  //  [22] initFormValidation (form[data-validate])
  //  [23] initTranscript (hero phone screen: listening → spoken words → clean text, once)
  //  [24] initPricingToggle (monthly / yearly prices)
  //  [25] initSheen (Home 02 chrome panels: bands slide with scroll, scrubbed)
  //  [26] initGenerated (dot charts, heatmap, growth bars, tick rulers, 0/1 block, built once)
  //  [27] initCopy (button[data-copy] copies its text, shows "Copied" for 2 s)
  //  [28] initPlayOnView (Home 02 product demos play once in view)
  //  [29] initCapsNav (capabilities side nav follows the section in view)
  //  [30] initRulerTabs (use-case tabs: ruler mark slides under the active tab)
  //  [31] initStories (customer story cards: hover / tap / focus opens one, others collapse)
  //  [32] initHeroTilt (hero product window tilts back and settles flat on scroll)
  //  [33] initCasesScroll (use cases: pinned on desktop, scroll steps the tabs left to right)
  //  [34] initDither (Home 03: Bayer-dithered bars on canvas, bar charts, grow once in view)
  //  [35] initTypeHeads (Home 03: `//` headings type once in view)
  //  [36] initFeatTabs (Home 03: feature tabs switch the product window, walk through once)
  //  [37] (retired: Home 03 compare section is now static before/after cards)
  //  [38] initDotWave (Home 03 footer: static dot field on canvas)
  //  [39] initDash (Home 03 hero window: team switcher, counts, charts, cohort grids, live feed;
  //       also grows the platform bento bars)
  //  [40] initIde (Home 04 hero: the agent run previews once after the preloader)
  //  [41] initFlowLine (Home 04: the step line fills with the scroll, steps light up)
  //  [42] initPlayFour (Home 04: plan, review, queue, model bars and terminal play once in view)
  //  [43] initSurfaceTabs (Home 04: Terminal / Editor / Desktop / GitHub tabs, keyboard)
  //  [44] initPromptChips (Home 04 CTA: example chips type into the prompt)
  //  [45] initClipFan (Home 05 hero: waveforms; the clips slide out of the recording once)
  //  [46] initCapPick (Home 05: caption style buttons restyle the caption on the photo)
  //  [47] initDub (Home 05: language buttons swap the dubbed line and waveform)
  //  [48] initRailFive (Home 05: creators rail, Swiper)
  //  [49] initPlayers (audio/video players: play, scrub, captions, speech voice, on every home)
  //  [50] initComments (blog comments: reply moves the form under a comment, likes, new comment)
  //  [51] initBentoOne (Home 01 feature cards: each small app stage plays once in view)
  //  [52] initReviewsOne (Home 01 reviews: topic filters, live count, ratings chart fills once in view)
  //  [53] initFilterGroups (team pages on every demo: filter buttons show a group of cards, live count)
  //  [54] initHowSteps (Home 03 how-it-works: steps light up in turn, the rail fills)
  //  [55] initReportsThree (Home 03: every number, bar, grid and widget animates as its section enters)
  //  [56] initGraphs (every demo: [data-graph] mini graphs draw once as they scroll in)
  //  [57] initCountdown (coming-soon pages: [data-countdown] ticks days/hours/minutes/seconds to a launch date)
  //  [58] initHeroField (Home 03 hero: dot field that lights up under the cursor like a click heatmap)
  //  [59] initDashDepth (Home 03 hero: product window settles from a 3D tilt on scroll, leans toward the cursor)
  //  [60] initHeroTerrain (Home 03 hero: lit 3D bar field of events by hour and weekday; follows the cursor, waves on press)
  //  [61] initLegalToc (Privacy and Terms pages: marks the part in view in the "On this page" list)
  //  [62] initPenMarks (Home 03: pen strokes and pen loops draw once in view)
  //  [63] initNotFoundPath (404 pages: shows the address that was asked for)
  //  [64] initIdeApp (Home 04 hero: every control in the editor window answers: views, files, tabs, menus, agent)
  //  [65] initAddons (ai-coding pricing: token pack picker and agent stepper update the totals)
  //  [66] initRunStory (ai-coding features: the sticky ticket list follows the five windows)
  //  [67] initDocs (ai-coding docs: sidebar filter, section in view, code tabs, feedback)
  //  [68] initStudio (Home 05 hero: the editor window answers: modes, tools, frame, captions, tracks, zoom, export)
  //
  // =========================================================================

  // =============================================
  //  [00] motion flags
  // =============================================
  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  const hasGsap = typeof gsap !== "undefined";
  if (hasGsap) {
    const plugins = [];
    if (typeof ScrollTrigger !== "undefined") plugins.push(ScrollTrigger);
    if (typeof SplitText !== "undefined") plugins.push(SplitText);
    if (typeof ScrollToPlugin !== "undefined") plugins.push(ScrollToPlugin);
    gsap.registerPlugin(...plugins);
    gsap.config({ nullTargetWarn: false });
  }
  if (!reduceMotion && hasGsap) document.documentElement.classList.add("js-motion");

  // One easing family for the whole template
  const EASE = "power3.out";

  let lenis = null;

  // =============================================
  //  [01] initSmoothScroll
  // =============================================
  const initSmoothScroll = () => {
    if (reduceMotion || typeof Lenis === "undefined" || !hasGsap) return;

    lenis = new Lenis();
    lenis.on("scroll", ScrollTrigger.update);
    gsap.ticker.add((time) => {
      lenis.raf(time * 1000);
    });
    gsap.ticker.lagSmoothing(0);

    // Lenis caches the page height: re-sync whenever ScrollTrigger recalculates (pins change height)
    ScrollTrigger.addEventListener("refresh", () => {
      requestAnimationFrame(() => lenis.resize());
    });

    let resizeTimeout;
    window.addEventListener("resize", () => {
      clearTimeout(resizeTimeout);
      resizeTimeout = setTimeout(() => ScrollTrigger.refresh(), 200);
    });
  };
  initSmoothScroll();

  // In-page anchors scroll with the same engine (offset clears the sticky header)
  document.querySelectorAll('a[href^="#"]:not([href="#"])').forEach((link) => {
    link.addEventListener("click", (event) => {
      const target = document.querySelector(link.getAttribute("href"));
      if (!target) return;
      event.preventDefault();
      if (lenis) lenis.scrollTo(target, { offset: -88 });
      else target.scrollIntoView({ behavior: reduceMotion ? "auto" : "smooth" });
    });
  });

  // =============================================
  //  [02] initMobileMenu
  // =============================================
  const initMobileMenu = () => {
    const area = document.querySelector(".hamburger-area");
    if (!area) return;

    if ($.fn.meanmenu) {
      $(".mainmenu").meanmenu({
        meanMenuContainer: ".mobile_menu",
        meanScreenWidth: "991",
        siteLogo: "", // meanmenu 1.0.2+ injects "<a>Site Logo</a>" by default; the drawer has its own logo
        // plain words: meanmenu swaps these with .text() on click, so markup would show as text;
        // the plus/minus icon is drawn in layout/_mobile-menu.scss
        meanExpand: "Show submenu",
        meanContract: "Hide submenu",
      });
    }

    const trigger = document.querySelector(".header__right-hamburger");
    const open = () => {
      area.classList.add("opened");
      trigger?.setAttribute("aria-expanded", "true");
      lenis?.stop();
    };
    const close = () => {
      area.classList.remove("opened");
      trigger?.setAttribute("aria-expanded", "false");
      lenis?.start();
      trigger?.focus();
    };

    trigger?.addEventListener("click", open);
    area.querySelector(".hamburger_close_btn")?.addEventListener("click", close);
    area.querySelector(".hamburger_bg")?.addEventListener("click", close);
    document.addEventListener("keydown", (event) => {
      if (event.key === "Escape" && area.classList.contains("opened")) close();
    });
  };
  initMobileMenu();

  // =============================================
  //  [03] setBackgroundImages
  // =============================================
  const setBackgroundImages = () => {
    const elements = document.querySelectorAll("[data-background]");
    elements.forEach((element) => {
      const src = element.getAttribute("data-background");
      element.style.backgroundImage = `url(${src})`;
      element.classList.add("background-image");
      element.removeAttribute("data-background");
    });
  };
  setBackgroundImages();

  // =============================================
  //  [04] initStickyHeader
  //  .sticky when scrolling up past 400px, .transformed (hidden) when scrolling down
  // =============================================
  const initStickyHeader = () => {
    const header = document.querySelector(".header-common");
    if (!header) return;

    let lastScrollTop = window.scrollY;
    let ticking = false;

    const update = () => {
      const current = window.scrollY;
      if (current <= 400) {
        header.classList.remove("sticky", "transformed");
      } else if (current > lastScrollTop) {
        header.classList.remove("sticky");
        header.classList.add("transformed");
      } else {
        header.classList.add("sticky");
        header.classList.remove("transformed");
      }
      lastScrollTop = current;
      ticking = false;
    };

    window.addEventListener(
      "scroll",
      () => {
        if (!ticking) {
          requestAnimationFrame(update);
          ticking = true;
        }
      },
      { passive: true },
    );
  };
  initStickyHeader();

  // =============================================
  //  [05] setHoverActiveClass
  //  Hover one card -> it gets .active, siblings lose it.
  // =============================================
  const setHoverActiveClass = (listenerSelector, targetSelector, activeClass = "active") => {
    const items = document.querySelectorAll(listenerSelector);
    items.forEach((item) => {
      item.addEventListener("mouseenter", () => {
        document.querySelectorAll(targetSelector).forEach((el) => el.classList.remove(activeClass));
        item.classList.add(activeClass);
      });
    });
  };
  // setHoverActiveClass(".pricing__item", ".pricing__item");

  // =============================================
  //  [06] counterUp
  //  <span class="counter-item">2.4k+</span> — text must START with the number
  //  (put literal text around it in a sibling, not inside).
  // =============================================
  const counterUp = () => {
    const items = document.querySelectorAll(".counter-item");
    if (!items.length || !hasGsap || reduceMotion) return;

    items.forEach((item) => {
      const match = item.textContent.trim().match(/^([\d.,]+)(.*)$/);
      if (!match) return;
      const raw = match[1].replace(/,/g, "");
      const suffix = match[2] || "";
      const decimals = raw.includes(".") ? raw.split(".")[1].length : 0;
      const end = parseFloat(raw);
      const useComma = match[1].includes(",");
      const proxy = { val: 0 };
      const format = (v) => {
        const fixed = v.toFixed(decimals);
        return useComma ? Number(fixed).toLocaleString("en-US", { minimumFractionDigits: decimals }) : fixed;
      };

      item.textContent = format(0) + suffix;
      gsap.to(proxy, {
        val: end,
        duration: 1.6,
        ease: "power2.out",
        scrollTrigger: { trigger: item, start: "top 88%", once: true },
        onUpdate: () => {
          item.textContent = format(proxy.val) + suffix;
        },
      });
    });
  };

  // =============================================
  //  [07] funMarquee
  //  <div class="slide-track" data-speed="40" data-gap="48" data-direction="left">…</div>
  //  Logo/brand strips only. Static under reduced motion.
  // =============================================
  const funMarquee = () => {
    if (reduceMotion || !$.fn.marquee) return;
    $(".slide-track").each(function () {
      const t = $(this);
      t.marquee({
        speed: Number(t.attr("data-speed")) || 40,
        gap: Number(t.attr("data-gap")) || 48,
        delayBeforeStart: 0,
        direction: t.attr("data-direction") || "left",
        duplicated: true,
        startVisible: true,
        pauseOnHover: true,
      });
    });
  };
  funMarquee();

  // =============================================
  //  [08] currentYear
  // =============================================
  const currentYear = () => {
    document.querySelectorAll(".current-year").forEach((el) => {
      el.textContent = new Date().getFullYear();
    });
  };
  currentYear();

  // =============================================
  //  [09] initBackToTop
  //  .progress-wrap ring fills with scroll progress (replaces vendor backToTop.js)
  // =============================================
  const initBackToTop = () => {
    const wrap = document.querySelector(".progress-wrap");
    const path = wrap?.querySelector("path");
    if (!wrap || !path) return;

    const length = path.getTotalLength();
    path.style.strokeDasharray = `${length} ${length}`;
    path.style.strokeDashoffset = `${length}`;

    const update = () => {
      const scroll = window.scrollY;
      const height = document.documentElement.scrollHeight - window.innerHeight;
      path.style.strokeDashoffset = `${height > 0 ? length - (scroll * length) / height : length}`;
      wrap.classList.toggle("active-progress", scroll > 120);
    };
    update();
    window.addEventListener("scroll", update, { passive: true });

    wrap.setAttribute("role", "button");
    wrap.setAttribute("tabindex", "0");
    wrap.setAttribute("aria-label", "Back to top");
    const toTop = () => {
      if (lenis) lenis.scrollTo(0);
      else window.scrollTo({ top: 0, behavior: reduceMotion ? "auto" : "smooth" });
    };
    wrap.addEventListener("click", toTop);
    wrap.addEventListener("keydown", (event) => {
      if (event.key === "Enter" || event.key === " ") {
        event.preventDefault();
        toTop();
      }
    });
  };
  initBackToTop();

  // =============================================
  //  [10] handleVideoModal
  //  Trigger: <button type="button" data-video-id="YOUTUBE_ID">…</button>
  //  Native <dialog id="globalVideoModal"> once per page — no Bootstrap JS needed.
  //  On-page video: <button data-video-target="#tourFive"> opens another dialog.video-dialog
  //  that holds a [data-player] ([49]); it plays from the start with sound and stops on close.
  // =============================================
  const handleVideoModal = (dialogId, iframeId) => {
    const dialog = document.getElementById(dialogId);
    const iframe = document.getElementById(iframeId);
    if (!dialog || !iframe || typeof dialog.showModal !== "function") return;

    const close = () => dialog.close();
    document.querySelectorAll("[data-video-id]").forEach((btn) => {
      btn.addEventListener("click", () => {
        iframe.src = `https://www.youtube.com/embed/${btn.dataset.videoId}?autoplay=1&rel=0`;
        dialog.showModal();
        lenis?.stop();
      });
    });
    dialog.querySelector(".video-dialog__close")?.addEventListener("click", close);
    // click on the backdrop closes it
    dialog.addEventListener("click", (event) => {
      if (event.target === dialog) close();
    });
    dialog.addEventListener("close", () => {
      iframe.src = "";
      lenis?.start();
    });
  };
  handleVideoModal("globalVideoModal", "globalVideoIFrame");

  const handlePlayerModal = () => {
    document.querySelectorAll("[data-video-target]").forEach((btn) => {
      const dialog = document.querySelector(btn.dataset.videoTarget);
      if (!dialog || typeof dialog.showModal !== "function") return;
      const player = () => dialog.querySelector("[data-player]")?._player;
      btn.addEventListener("click", () => {
        dialog.showModal();
        lenis?.stop();
        player()?.seek(0);
        player()?.play();
      });
      if (dialog.dataset.bound) return;
      dialog.dataset.bound = "1";
      dialog.querySelector(".video-dialog__close")?.addEventListener("click", () => dialog.close());
      dialog.addEventListener("click", (event) => event.target === dialog && dialog.close());
      dialog.addEventListener("close", () => {
        player()?.pause();
        lenis?.start();
      });
    });
  };
  handlePlayerModal();

  // =============================================
  //  [11] initSliders
  //  Two house configs: nav-clicked (default) and continuous strip (.common-slider).
  // =============================================
  const initSliders = () => {
    if (typeof Swiper === "undefined") return;

    document.querySelectorAll(".testimonial__slider, .stories__slider").forEach((slider) => {
      const section = slider.closest("section");
      new Swiper(slider, {
        slidesPerView: 1,
        spaceBetween: 24,
        speed: 700,
        loop: true,
        navigation: {
          nextEl: section?.querySelector(".navigation-next"),
          prevEl: section?.querySelector(".navigation-prev"),
        },
        pagination: { el: section?.querySelector(".pagination"), clickable: true },
        // [data-single] = one large quote per slide; otherwise 1 / 2 / 3 cards
        breakpoints: slider.hasAttribute("data-single") ? {} : {
          768: { slidesPerView: 2 },
          1200: { slidesPerView: 3, spaceBetween: 32 },
        },
        a11y: { enabled: true },
      });
    });

    document.querySelectorAll(".common-slider").forEach((slider) => {
      new Swiper(slider, {
        slidesPerView: "auto",
        spaceBetween: 32,
        speed: 6000,
        loop: true,
        allowTouchMove: false,
        autoplay: reduceMotion ? false : { delay: 1, disableOnInteraction: false, pauseOnMouseEnter: true },
      });
    });
  };
  initSliders();

  // =============================================
  //  [12] initFadeAnim
  //  <div class="fade-anim" data-direction="bottom|top|left|right" data-offset="40"
  //       data-duration="0.9" data-delay="0.1" data-ease="power3.out" data-on-scroll="1">
  //  Called from runPageAnimations(). Reduced motion: elements stay as they are.
  // =============================================
  const initFadeAnim = () => {
    if (!hasGsap || reduceMotion) return;
    gsap.utils.toArray(".fade-anim").forEach((item) => {
      const direction = item.getAttribute("data-direction") || "bottom";
      const offset = parseFloat(item.getAttribute("data-offset")) || 40;
      const duration = parseFloat(item.getAttribute("data-duration")) || 0.9;
      const delay = parseFloat(item.getAttribute("data-delay")) || 0;
      const ease = item.getAttribute("data-ease") || EASE;
      const onScroll = parseInt(item.getAttribute("data-on-scroll") ?? "1", 10);

      const settings = { opacity: 0, ease, duration, delay };
      if (direction === "top") settings.y = -offset;
      if (direction === "bottom") settings.y = offset;
      if (direction === "left") settings.x = -offset;
      if (direction === "right") settings.x = offset;
      if (onScroll === 1) settings.scrollTrigger = { trigger: item, start: "top 88%", once: true };
      settings.clearProps = "transform";

      gsap.from(item, settings);
    });
  };

  // =============================================
  //  [13] runSplitAnimations
  //  .title-animation        lines rise from a mask (headings)
  //  .title-animation-words  words rise with a short stagger (sub-headlines)
  //  data-on-scroll="0" plays right after the preloader (hero headline).
  //  Waits for fonts so line breaks are measured with the real font.
  // =============================================
  const runSplitAnimations = () => {
    if (!hasGsap || typeof SplitText === "undefined") return;
    const targets = document.querySelectorAll(".title-animation, .title-animation-words");
    if (!targets.length) return;

    if (reduceMotion) {
      targets.forEach((el) => gsap.set(el, { opacity: 1 }));
      return;
    }

    document.fonts.ready.then(() => {
      targets.forEach((el) => {
        const byWords = el.classList.contains("title-animation-words");
        const onScroll = el.getAttribute("data-on-scroll") !== "0";
        const delay = parseFloat(el.getAttribute("data-delay")) || 0;

        SplitText.create(el, {
          type: byWords ? "lines,words" : "lines",
          linesClass: "split-line",
          mask: "lines",
          autoSplit: true,
          onSplit(self) {
            gsap.set(el, { opacity: 1 });
            return gsap.from(byWords ? self.words : self.lines, {
              yPercent: 100,
              opacity: byWords ? 0 : 1,
              duration: 0.9,
              ease: EASE,
              stagger: byWords ? 0.04 : 0.08,
              delay,
              scrollTrigger: onScroll ? { trigger: el, start: "top 88%", once: true } : undefined,
            });
          },
        });
      });
    });
  };

  // =============================================
  //  [14] initImageReveal
  //  <div class="img-frame img-reveal"><img …></div> — wipe in once, image settles from 1.1
  // =============================================
  const initImageReveal = () => {
    if (!hasGsap || reduceMotion) return;
    document.querySelectorAll(".img-reveal").forEach((frame) => {
      const img = frame.querySelector("img");
      const tl = gsap.timeline({ scrollTrigger: { trigger: frame, start: "top 85%", once: true } });
      tl.fromTo(frame, { clipPath: "inset(0 0 100% 0)" }, { clipPath: "inset(0 0 0% 0)", duration: 1.1, ease: "power3.inOut" });
      if (img) tl.from(img, { scale: 1.1, duration: 1.4, ease: EASE, clearProps: "transform" }, 0);
    });
  };

  // =============================================
  //  [15] initStackingCards
  //  .stack-cards > .stack-item — cards pin and scale down while the next one arrives (≥992px)
  // =============================================
  const initStackingCards = () => {
    if (!hasGsap || reduceMotion) return;
    const wrappers = document.querySelectorAll(".stack-cards");
    if (!wrappers.length) return;

    const mm = gsap.matchMedia();
    mm.add("(min-width: 992px)", () => {
      wrappers.forEach((wrap) => {
        const items = wrap.querySelectorAll(".stack-item");
        items.forEach((item, index) => {
          if (index === items.length - 1) return;
          gsap.to(item, {
            scale: 0.92,
            opacity: 0.6,
            ease: "none",
            scrollTrigger: {
              trigger: item,
              start: "top 15%",
              endTrigger: wrap,
              end: "bottom 85%",
              scrub: 1,
            },
          });
        });
      });
    });
  };

  // =============================================
  //  [16] initParallax
  //  <div class="img-frame"><img class="parallax" data-speed="0.08" …></div>
  //  Images inside a frame only, ≤ 10% travel. Never on decoration.
  // =============================================
  const initParallax = () => {
    if (!hasGsap || reduceMotion) return;
    document.querySelectorAll(".parallax").forEach((el) => {
      const speed = Math.min(parseFloat(el.getAttribute("data-speed")) || 0.08, 0.1);
      gsap.fromTo(
        el,
        { yPercent: -100 * speed, scale: 1 + speed * 2 },
        {
          yPercent: 100 * speed,
          ease: "none",
          scrollTrigger: { trigger: el.parentElement, start: "top bottom", end: "bottom top", scrub: true },
        },
      );
    });
  };

  // =============================================
  //  [17] initPreloader -> runPageAnimations
  // =============================================
  const runPageAnimations = () => {
    // pins first, so every trigger further down the page measures after the pin space
    initCasesScroll();
    initFadeAnim();
    runSplitAnimations();
    counterUp();
    initImageReveal();
    initStackingCards();
    initParallax();
    initTranscript();
    initSheen();
    initPlayOnView();
    initCapsNav();
    initHeroTilt();
    initDither();
    initTypeHeads();
    initFeatTabs();
    initDash();
    initIde();
    initAutoPreview();
    initFlowLine();
    initPlayFour();
    playClipFan();
    if (typeof ScrollTrigger !== "undefined") ScrollTrigger.refresh();
  };

  // =============================================
  //  [18] initIcons
  //  Lucide icon set: <i data-lucide="arrow-right"></i> → inline SVG. (Font Awesome / Remix need no JS.)
  // =============================================
  const initIcons = () => {
    if (typeof lucide === "undefined") return;
    lucide.createIcons({ attrs: { "stroke-width": 1.75, "aria-hidden": "true" } });
  };
  initIcons();

  // =============================================
  //  [19] initButtonEffects
  //  .btn-circle > .btn-dot   fill grows from where the pointer entered / leaves where it exits
  //  [data-magnetic="0.25"] > .magnetic-item   item follows the pointer (strength = share of its size)
  //  Fine pointers only; nothing under reduced motion.
  // =============================================
  const initButtonEffects = () => {
    const finePointer = window.matchMedia("(pointer: fine)").matches;

    document.querySelectorAll(".btn-circle").forEach((btn) => {
      const dot = btn.querySelector(".btn-dot");
      if (!dot) return;
      const place = (event) => {
        const rect = btn.getBoundingClientRect();
        dot.style.left = `${event.clientX - rect.left}px`;
        dot.style.top = `${event.clientY - rect.top}px`;
      };
      btn.addEventListener("pointerenter", place);
      btn.addEventListener("pointerleave", place);
    });

    if (!finePointer || reduceMotion || !hasGsap) return;
    document.querySelectorAll("[data-magnetic]").forEach((wrap) => {
      const item = wrap.querySelector(".magnetic-item") || wrap.firstElementChild;
      if (!item) return;
      const strength = Math.min(parseFloat(wrap.getAttribute("data-magnetic")) || 0.25, 0.4);
      const xTo = gsap.quickTo(item, "x", { duration: 0.4, ease: EASE });
      const yTo = gsap.quickTo(item, "y", { duration: 0.4, ease: EASE });
      wrap.addEventListener("pointermove", (event) => {
        const rect = wrap.getBoundingClientRect();
        xTo((event.clientX - rect.left - rect.width / 2) * strength);
        yTo((event.clientY - rect.top - rect.height / 2) * strength);
      });
      wrap.addEventListener("pointerleave", () => {
        xTo(0);
        yTo(0);
      });
    });
  };
  initButtonEffects();

  const CHEVRON_SVG =
    '<svg class="select-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';

  // =============================================
  //  [20] initCustomSelects
  //  <select class="custom-select" id="guests" name="guests" required>
  //    <option value="">Choose party size</option> … </select>
  //  WAI-ARIA "select-only combobox": focus stays on the trigger (role=combobox), the open
  //  option is announced through aria-activedescendant. The native select stays in the DOM
  //  (hidden) so submit, reset and validation keep working.
  //  Keys: ↓/↑/Enter/Space/Alt+↓ open · ↑/↓ Home End PageUp PageDown move · type-ahead ·
  //  Enter/Space/Tab choose · Esc closes.
  // =============================================
  const closeAllSelects = (except) => {
    document.querySelectorAll(".select-box.is-open").forEach((box) => {
      if (box !== except) box._close?.();
    });
  };

  const enhanceSelect = (select) => {
    if (select.classList.contains("is-enhanced")) return;
    const uid = select.id || `select-${Math.random().toString(36).slice(2, 8)}`;
    select.id = uid;
    const label = document.querySelector(`label[for="${uid}"]`);
    if (label && !label.id) label.id = `${uid}-label`;

    const box = document.createElement("div");
    box.className = "select-box";
    box.innerHTML =
      `<button type="button" class="select-trigger" id="${uid}-trigger" role="combobox" aria-haspopup="listbox" aria-expanded="false" aria-controls="${uid}-list"${label ? ` aria-labelledby="${label.id}"` : ""}>` +
      `<span class="select-value"></span>${CHEVRON_SVG}</button>` +
      `<ul class="select-list" role="listbox" id="${uid}-list"${label ? ` aria-labelledby="${label.id}"` : ""} hidden></ul>`;
    select.after(box);
    select.classList.add("is-enhanced");
    select.setAttribute("tabindex", "-1");
    select.setAttribute("aria-hidden", "true");

    const trigger = box.querySelector(".select-trigger");
    const list = box.querySelector(".select-list");
    const valueEl = box.querySelector(".select-value");
    let active = null;
    let typed = "";
    let typedTimer;

    const options = () => [...list.querySelectorAll(".select-option")];
    const enabled = () => options().filter((o) => o.getAttribute("aria-disabled") !== "true");
    const isOpen = () => box.classList.contains("is-open");

    const sync = () => {
      const opt = select.options[select.selectedIndex];
      const isPlaceholder = !opt || opt.value === "";
      valueEl.textContent = opt ? opt.textContent : "";
      valueEl.classList.toggle("is-placeholder", isPlaceholder);
      options().forEach((li) =>
        li.setAttribute("aria-selected", String(!isPlaceholder && li.dataset.index === String(select.selectedIndex))),
      );
      box.classList.toggle("is-invalid", select.classList.contains("is-invalid"));
      trigger.setAttribute("aria-invalid", select.getAttribute("aria-invalid") || "false");
      const described = select.getAttribute("aria-describedby");
      if (described) trigger.setAttribute("aria-describedby", described);
      trigger.disabled = select.disabled;
    };

    const build = () => {
      list.innerHTML = "";
      // a first option with value "" is the placeholder: shown in the trigger, not selectable
      [...select.options].forEach((opt, i) => {
        const li = document.createElement("li");
        li.className = "select-option";
        li.id = `${uid}-opt-${i}`;
        li.setAttribute("role", "option");
        li.dataset.value = opt.value;
        li.dataset.index = String(i);
        li.textContent = opt.textContent;
        if (opt.disabled || (opt.value === "" && i === 0)) li.setAttribute("aria-disabled", "true");
        list.appendChild(li);
      });
      sync();
    };

    const setActive = (li) => {
      options().forEach((o) => o.classList.remove("is-active"));
      active = li || null;
      if (!li) {
        trigger.removeAttribute("aria-activedescendant");
        return;
      }
      li.classList.add("is-active");
      trigger.setAttribute("aria-activedescendant", li.id);
      // keep the active option inside the scrollable list without scrolling the page
      const top = li.offsetTop;
      const bottom = top + li.offsetHeight;
      if (top < list.scrollTop) list.scrollTop = top;
      else if (bottom > list.scrollTop + list.clientHeight) list.scrollTop = bottom - list.clientHeight;
    };

    const open = () => {
      if (select.disabled || isOpen()) return;
      closeAllSelects(box);
      const rect = trigger.getBoundingClientRect();
      box.classList.toggle("opens-up", window.innerHeight - rect.bottom < 300 && rect.top > 300);
      list.hidden = false;
      box.classList.add("is-open");
      trigger.setAttribute("aria-expanded", "true");
      setActive(options().find((o) => o.getAttribute("aria-selected") === "true") || enabled()[0]);
    };
    const close = () => {
      box.classList.remove("is-open");
      list.hidden = true;
      trigger.setAttribute("aria-expanded", "false");
      setActive(null);
    };
    box._close = close;

    const choose = (li) => {
      if (!li || li.getAttribute("aria-disabled") === "true") return;
      const changed = select.selectedIndex !== Number(li.dataset.index);
      select.selectedIndex = Number(li.dataset.index);
      if (changed) {
        select.dispatchEvent(new Event("input", { bubbles: true }));
        select.dispatchEvent(new Event("change", { bubbles: true }));
      }
      sync();
      close();
    };

    const move = (step) => {
      const items = enabled();
      if (!items.length) return;
      const current = items.indexOf(active);
      setActive(items[Math.min(Math.max(current + step, 0), items.length - 1)]);
    };

    trigger.addEventListener("click", () => (isOpen() ? close() : open()));
    trigger.addEventListener("keydown", (event) => {
      const { key } = event;
      if (!isOpen()) {
        if (["ArrowDown", "ArrowUp", "Enter", " "].includes(key)) {
          event.preventDefault();
          open();
        } else if (key.length === 1 && /\S/.test(key)) {
          // type-ahead while closed selects directly, like a native select
          open();
          typed = key.toLowerCase();
          const match = enabled().find((o) => o.textContent.trim().toLowerCase().startsWith(typed));
          if (match) setActive(match);
        }
        return;
      }
      switch (key) {
        case "ArrowDown":
          event.preventDefault();
          if (event.altKey) return;
          move(1);
          break;
        case "ArrowUp":
          event.preventDefault();
          if (event.altKey) return choose(active);
          move(-1);
          break;
        case "PageDown":
          event.preventDefault();
          move(10);
          break;
        case "PageUp":
          event.preventDefault();
          move(-10);
          break;
        case "Home":
          event.preventDefault();
          setActive(enabled()[0]);
          break;
        case "End":
          event.preventDefault();
          setActive(enabled().at(-1));
          break;
        case "Enter":
        case " ":
          event.preventDefault();
          choose(active);
          break;
        case "Tab":
          choose(active);
          break;
        case "Escape":
          event.preventDefault();
          close();
          break;
        default:
          if (key.length === 1) {
            clearTimeout(typedTimer);
            typed += key.toLowerCase();
            typedTimer = setTimeout(() => (typed = ""), 600);
            const match = enabled().find((o) => o.textContent.trim().toLowerCase().startsWith(typed));
            if (match) setActive(match);
          }
      }
    });
    trigger.addEventListener("blur", (event) => {
      // clicking an option keeps focus logic simple: mousedown on the list is prevented below
      if (isOpen() && !box.contains(event.relatedTarget)) close();
    });
    list.addEventListener("mousedown", (event) => event.preventDefault()); // keep focus on the trigger
    list.addEventListener("click", (event) => choose(event.target.closest(".select-option")));
    list.addEventListener("mousemove", (event) => {
      const li = event.target.closest(".select-option");
      if (li && li !== active && li.getAttribute("aria-disabled") !== "true") setActive(li);
    });
    if (label) {
      label.addEventListener("click", (event) => {
        event.preventDefault();
        trigger.focus();
      });
    }

    // stay in sync with code changes, validation state and form reset
    select.addEventListener("change", sync);
    new MutationObserver(sync).observe(select, {
      attributes: true,
      attributeFilter: ["class", "aria-invalid", "aria-describedby", "disabled"],
    });
    new MutationObserver(build).observe(select, { childList: true });
    select.form?.addEventListener("reset", () => setTimeout(sync, 0));
    build();
  };

  const initCustomSelects = () => {
    document.querySelectorAll("select.custom-select").forEach(enhanceSelect);
    document.addEventListener("click", (event) => {
      if (!event.target.closest(".select-box")) closeAllSelects();
    });
  };
  initCustomSelects();

  // =============================================
  //  [21] initDatePickers
  //  <input class="form-control" id="date" name="date" data-datepicker data-min="today"
  //         data-max="+90" data-disable-days="1" data-week-start="1" required>
  //  Visible input shows "Sat, 14 Mar 2027"; a hidden input with the same name submits 2027-03-14.
  //  Keyboard in the grid: arrows ±1 day / ±1 week, PageUp/PageDown month, Home/End week, Enter/Space pick, Esc close.
  // =============================================
  const pad = (n) => String(n).padStart(2, "0");
  const toISO = (d) => `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
  const fromISO = (s) => {
    const m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(s || "");
    return m ? new Date(Number(m[1]), Number(m[2]) - 1, Number(m[3])) : null;
  };
  const addDays = (d, n) => new Date(d.getFullYear(), d.getMonth(), d.getDate() + n);
  const today = () => {
    const n = new Date();
    return new Date(n.getFullYear(), n.getMonth(), n.getDate());
  };
  const parseLimit = (value) => {
    if (!value) return null;
    if (value === "today") return today();
    if (/^[+-]\d+$/.test(value)) return addDays(today(), Number(value));
    return fromISO(value);
  };
  const ARROW_LEFT = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>';
  const ARROW_RIGHT = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>';
  const CALENDAR_SVG = '<svg class="datepicker-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>';

  const enhanceDatePicker = (input) => {
    if (input.dataset.enhanced) return;
    input.dataset.enhanced = "true";
    const locale = document.documentElement.lang || "en";
    const min = parseLimit(input.dataset.min);
    const max = parseLimit(input.dataset.max);
    const disabledDays = (input.dataset.disableDays || "").split(",").filter(Boolean).map(Number);
    const weekStart = Number(input.dataset.weekStart ?? 1);
    const fmtDisplay = new Intl.DateTimeFormat(locale, { weekday: "short", day: "numeric", month: "short", year: "numeric" });
    const fmtLabel = new Intl.DateTimeFormat(locale, { weekday: "long", day: "numeric", month: "long", year: "numeric" });
    const fmtTitle = new Intl.DateTimeFormat(locale, { month: "long", year: "numeric" });
    const fmtDay = new Intl.DateTimeFormat(locale, { weekday: "short" });
    const fmtDayLong = new Intl.DateTimeFormat(locale, { weekday: "long" });

    // wrap + hidden ISO field that carries the name
    const wrap = document.createElement("div");
    wrap.className = "datepicker-wrap";
    input.before(wrap);
    wrap.appendChild(input);
    wrap.insertAdjacentHTML("beforeend", CALENDAR_SVG);
    const hidden = document.createElement("input");
    hidden.type = "hidden";
    hidden.name = input.name;
    input.removeAttribute("name");
    wrap.appendChild(hidden);
    // not readonly: readonly fields are skipped by browser validation, so "required" would never fire.
    // Typing is blocked instead; the calendar is the only way to set a value.
    input.autocomplete = "off";
    input.setAttribute("inputmode", "none");
    input.addEventListener("beforeinput", (event) => event.preventDefault());
    input.addEventListener("paste", (event) => event.preventDefault());
    input.setAttribute("role", "combobox");
    input.setAttribute("aria-haspopup", "dialog");
    input.setAttribute("aria-controls", `${input.id}-calendar`);
    input.setAttribute("aria-expanded", "false");

    const pop = document.createElement("div");
    pop.className = "datepicker";
    pop.id = `${input.id}-calendar`;
    pop.setAttribute("role", "dialog");
    pop.setAttribute("aria-label", "Choose a date");
    pop.hidden = true;
    wrap.appendChild(pop);

    let view = fromISO(input.dataset.value) || min || today();
    view = new Date(view.getFullYear(), view.getMonth(), 1);
    let focusDate = null;

    const isDisabled = (d) => (min && d < min) || (max && d > max) || disabledDays.includes(d.getDay());
    const selected = () => fromISO(hidden.value);
    // quiet = form reset: fire "input" only, so validation ([22] checks on "change") does not
    // flag the freshly emptied field right after a successful submit
    const set = (d, quiet = false) => {
      hidden.value = d ? toISO(d) : "";
      input.value = d ? fmtDisplay.format(d) : "";
      input.dataset.value = hidden.value;
      input.dispatchEvent(new Event("input", { bubbles: true }));
      if (!quiet) input.dispatchEvent(new Event("change", { bubbles: true }));
    };

    const render = () => {
      const first = new Date(view.getFullYear(), view.getMonth(), 1);
      const offset = (first.getDay() - weekStart + 7) % 7;
      const start = addDays(first, -offset);
      const sel = selected();
      const now = today();
      const prevDisabled = min && new Date(view.getFullYear(), view.getMonth(), 0) < min;
      const nextDisabled = max && new Date(view.getFullYear(), view.getMonth() + 1, 1) > max;
      let head = "";
      for (let i = 0; i < 7; i++) {
        const d = addDays(start, i);
        head += `<th scope="col" abbr="${fmtDayLong.format(d)}">${fmtDay.format(d).slice(0, 2)}</th>`;
      }
      let rows = "";
      for (let w = 0; w < 6; w++) {
        rows += "<tr>";
        for (let i = 0; i < 7; i++) {
          const d = addDays(start, w * 7 + i);
          const iso = toISO(d);
          const isSel = Boolean(sel && toISO(sel) === iso);
          const cls = ["datepicker__day", d.getMonth() !== view.getMonth() ? "is-outside" : "", toISO(d) === toISO(now) ? "is-today" : "", isSel ? "is-selected" : ""].filter(Boolean).join(" ");
          rows += `<td role="gridcell" aria-selected="${isSel}"><button type="button" class="${cls}" data-date="${iso}" tabindex="-1" aria-label="${fmtLabel.format(d)}"${isDisabled(d) ? " disabled" : ""}>${d.getDate()}</button></td>`;
        }
        rows += "</tr>";
      }
      pop.innerHTML = `<div class="datepicker__head"><button type="button" class="datepicker__nav" data-step="-1" aria-label="Previous month"${prevDisabled ? " disabled" : ""}>${ARROW_LEFT}</button><span class="datepicker__title" aria-live="polite">${fmtTitle.format(view)}</span><button type="button" class="datepicker__nav" data-step="1" aria-label="Next month"${nextDisabled ? " disabled" : ""}>${ARROW_RIGHT}</button></div><table class="datepicker__grid" role="grid"><thead><tr>${head}</tr></thead><tbody>${rows}</tbody></table><div class="datepicker__foot"><button type="button" data-action="today">Today</button><button type="button" data-action="clear">Clear</button></div>`;
      const target = focusDate && pop.querySelector(`[data-date="${toISO(focusDate)}"]:not(:disabled)`);
      const fallback = pop.querySelector(".datepicker__day.is-selected:not(:disabled)") || pop.querySelector(".datepicker__day:not(.is-outside):not(:disabled)");
      const tabStop = target || fallback;
      if (tabStop) tabStop.tabIndex = 0;
      return tabStop;
    };

    const open = () => {
      document.querySelectorAll(".datepicker.is-open").forEach((p) => p !== pop && p._close?.());
      closeAllSelects();
      const sel = selected();
      if (sel) view = new Date(sel.getFullYear(), sel.getMonth(), 1);
      focusDate = sel || (min && min > today() ? min : today());
      if (focusDate.getMonth() !== view.getMonth() || focusDate.getFullYear() !== view.getFullYear()) view = new Date(focusDate.getFullYear(), focusDate.getMonth(), 1);
      const rect = input.getBoundingClientRect();
      pop.classList.toggle("opens-up", window.innerHeight - rect.bottom < 380 && rect.top > 380);
      pop.hidden = false;
      pop.classList.add("is-open"); // synchronous, so the focus below lands on a visible day
      const stop = render();
      input.setAttribute("aria-expanded", "true");
      stop?.focus({ preventScroll: true });
    };
    const close = (focusInput = true) => {
      pop.classList.remove("is-open");
      pop.hidden = true;
      input.setAttribute("aria-expanded", "false");
      if (focusInput) input.focus({ preventScroll: true });
    };
    pop._close = () => close(false);

    const moveFocus = (d) => {
      focusDate = d;
      if (d.getMonth() !== view.getMonth() || d.getFullYear() !== view.getFullYear()) view = new Date(d.getFullYear(), d.getMonth(), 1);
      const btn = render();
      const exact = pop.querySelector(`[data-date="${toISO(d)}"]`);
      (exact && !exact.disabled ? exact : btn)?.focus({ preventScroll: true });
      if (exact && !exact.disabled) {
        pop.querySelectorAll(".datepicker__day").forEach((b) => (b.tabIndex = -1));
        exact.tabIndex = 0;
      }
    };

    input.addEventListener("click", () => (pop.hidden ? open() : close()));
    input.addEventListener("keydown", (event) => {
      if (["ArrowDown", "Enter", " "].includes(event.key)) {
        event.preventDefault();
        open();
      }
      if (event.key === "Escape" && !pop.hidden) close();
      if (event.key === "Backspace" || event.key === "Delete") {
        event.preventDefault();
        if (hidden.value) set(null);
      }
    });
    pop.addEventListener("click", (event) => {
      const nav = event.target.closest(".datepicker__nav");
      const day = event.target.closest(".datepicker__day");
      const action = event.target.closest("[data-action]")?.dataset.action;
      if (nav) {
        view = new Date(view.getFullYear(), view.getMonth() + Number(nav.dataset.step), 1);
        focusDate = null;
        render();
        pop.querySelector(`.datepicker__nav[data-step="${nav.dataset.step}"]`)?.focus();
      } else if (day && !day.disabled) {
        set(fromISO(day.dataset.date));
        close();
      } else if (action === "today" && !isDisabled(today())) {
        set(today());
        close();
      } else if (action === "clear") {
        set(null);
        close();
      }
    });
    pop.addEventListener("keydown", (event) => {
      const day = event.target.closest(".datepicker__day");
      if (event.key === "Escape") {
        event.preventDefault();
        close();
        return;
      }
      if (!day) return;
      const d = fromISO(day.dataset.date);
      if ((event.key === "Enter" || event.key === " ") && !day.disabled) {
        event.preventDefault();
        set(d);
        close();
        return;
      }
      const keys = {
        ArrowLeft: () => addDays(d, -1),
        ArrowRight: () => addDays(d, 1),
        ArrowUp: () => addDays(d, -7),
        ArrowDown: () => addDays(d, 7),
        PageUp: () => new Date(d.getFullYear(), d.getMonth() - 1, d.getDate()),
        PageDown: () => new Date(d.getFullYear(), d.getMonth() + 1, d.getDate()),
        Home: () => addDays(d, -((d.getDay() - weekStart + 7) % 7)),
        End: () => addDays(d, 6 - ((d.getDay() - weekStart + 7) % 7)),
      };
      if (keys[event.key]) {
        event.preventDefault();
        moveFocus(keys[event.key]());
      }
    });
    document.addEventListener("click", (event) => {
      if (!pop.hidden && !wrap.contains(event.target)) close(false);
    });
    input.form?.addEventListener("reset", () => setTimeout(() => set(null, true), 0));

    if (input.dataset.value) set(fromISO(input.dataset.value));
  };

  const initDatePickers = () => {
    document.querySelectorAll("input[data-datepicker]").forEach(enhanceDatePicker);
  };
  initDatePickers();

  // =============================================
  //  [22] initFormValidation
  //  <form novalidate data-validate data-success="We'll confirm by email within the hour">
  //    each field: .form-field > label + control + <p class="field-error" id="x-error"></p>
  //    one <p class="form-status" role="status"></p> at the end
  //  Required / email / pattern / minlength via the browser's constraint rules; messages from
  //  data-error on the control, else a sentence built from the label. No backend: demo success.
  // =============================================
  const initFormValidation = () => {
    document.querySelectorAll("form[data-validate]").forEach((form) => {
      const status = form.querySelector(".form-status");
      const controls = () => [...form.querySelectorAll("input:not([type=hidden]), select, textarea")].filter((c) => !c.disabled);
      const labelOf = (c) => form.querySelector(`label[for="${c.id}"]`)?.textContent.replace(/\(optional\)/i, "").trim() || c.name || "This field";
      const errorEl = (c) => c.closest(".form-field")?.querySelector(".field-error");

      const message = (c) => {
        if (c.dataset.error) return c.dataset.error;
        if (c.validity.valueMissing) return `${labelOf(c)} is required`;
        if (c.validity.typeMismatch && c.type === "email") return "Enter an email address like name@example.com";
        if (c.validity.tooShort) return `${labelOf(c)} needs at least ${c.minLength} characters`;
        if (c.validity.patternMismatch) return c.title || `Check the ${labelOf(c).toLowerCase()} format`;
        return c.validationMessage;
      };
      const check = (c) => {
        const ok = c.checkValidity();
        c.classList.toggle("is-invalid", !ok);
        c.setAttribute("aria-invalid", String(!ok));
        const err = errorEl(c);
        if (err) {
          if (!err.id) err.id = `${c.id || c.name}-error`;
          err.textContent = ok ? "" : message(c);
          const described = new Set((c.getAttribute("aria-describedby") || "").split(" ").filter(Boolean));
          described.add(err.id);
          c.setAttribute("aria-describedby", [...described].join(" "));
        }
        return ok;
      };
      const focusTarget = (c) => (c.classList.contains("is-enhanced") ? c.nextElementSibling?.querySelector(".select-trigger") : c);

      // an old success or error line goes away as soon as the visitor edits the form again
      const clearStatus = () => {
        if (status && status.textContent) {
          status.className = "form-status";
          status.textContent = "";
        }
      };
      controls().forEach((c) => {
        const evt = c.tagName === "SELECT" || c.dataset.datepicker !== undefined ? "change" : "blur";
        // blur only judges a field the visitor typed in (leaving an empty field is not an error yet)
        c.addEventListener(evt, () => (c.dataset.touched || c.classList.contains("is-invalid") || evt === "change") && check(c));
        c.addEventListener("input", () => {
          c.dataset.touched = "1";
          clearStatus();
          if (c.classList.contains("is-invalid")) check(c);
        });
      });

      form.addEventListener("submit", (event) => {
        event.preventDefault();
        const invalid = controls().filter((c) => !check(c));
        if (status) {
          status.className = "form-status";
          status.textContent = "";
        }
        if (invalid.length) {
          focusTarget(invalid[0])?.focus();
          if (status) {
            status.classList.add("is-error");
            status.textContent = `Please check ${invalid.length === 1 ? "1 field" : `${invalid.length} fields`}: ${invalid.map(labelOf).join(", ")}`;
          }
          return;
        }
        const button = form.querySelector('[type="submit"]');
        button?.classList.add("is-busy");
        button?.setAttribute("aria-busy", "true");
        // No backend in a template: simulate the request
        setTimeout(() => {
          button?.classList.remove("is-busy");
          button?.removeAttribute("aria-busy");
          // other blocks can use what was sent (the comment thread [50] adds the new comment)
          const sent = new FormData(form);
          form.reset();
          controls().forEach((c) => {
            delete c.dataset.touched;
            c.classList.remove("is-invalid");
            c.removeAttribute("aria-invalid");
            const err = errorEl(c);
            if (err) err.textContent = "";
          });
          if (status) {
            status.classList.add("is-success");
            status.textContent = form.dataset.success || "Thanks — your message is on its way";
          }
          form.dispatchEvent(new CustomEvent("form:sent", { detail: sent }));
        }, 700);
      });
    });
  };
  initFormValidation();

  // =============================================
  //  [23] initTranscript
  //  <div class="transcript" data-transcript> with [data-transcript-spoken] words (.filler marks
  //  filler words), [data-transcript-clean] and [data-transcript-state]. Plays once after the
  //  preloader: waveform moves while "Listening", words appear, fillers strike out, clean text
  //  rises in, waveform settles. Reduced motion: final state, nothing moves.
  // =============================================
  const initTranscript = () => {
    const card = document.querySelector("[data-transcript]");
    if (!card) return;
    const state = card.querySelector("[data-transcript-state]");
    const words = card.querySelectorAll("[data-transcript-spoken] > span");
    const fillers = card.querySelectorAll("[data-transcript-spoken] .filler");
    const clean = card.querySelector("[data-transcript-clean]");
    const bars = card.querySelectorAll(".transcript__wave span");
    const setState = (text) => {
      if (state) state.textContent = text;
    };

    if (!hasGsap || reduceMotion) {
      setState("Inserted");
      return;
    }

    // resting bar heights come from the CSS; the wave returns to them when the speech ends
    const rest = [...bars].map((bar) => gsap.getProperty(bar, "scaleY"));
    gsap.set(words, { opacity: 0, y: 6 });
    gsap.set(fillers, { textDecorationColor: "transparent" });
    gsap.set(clean, { opacity: 0, y: 12 });

    const tl = gsap.timeline({ delay: 0.3 });
    tl.call(() => setState("Listening"))
      // the waveform moves only for the length of the "speech", then settles — no loop
      .to(bars, {
        scaleY: () => gsap.utils.random(0.35, 1.4),
        duration: 0.18,
        ease: "power1.inOut",
        repeat: 7,
        yoyo: true,
        stagger: { each: 0.02, from: "center" },
      }, 0)
      .to(words, { opacity: 1, y: 0, duration: 0.25, ease: EASE, stagger: 0.05 }, 0.1)
      .call(() => setState("Writing"))
      .to(fillers, { textDecorationColor: "currentColor", opacity: 0.55, duration: 0.25, stagger: 0.08 })
      .to(bars, { scaleY: (i) => rest[i], duration: 0.4, ease: EASE }, "<")
      .to(clean, { opacity: 1, y: 0, duration: 0.8, ease: EASE })
      .call(() => setState("Inserted"));
  };

  // =============================================
  //  [24] initPricingToggle
  //  .pricing__toggle button[data-period="month|year"] swaps [data-price-month] / [data-price-year]
  //  inside the same <section>, and keeps aria-pressed in sync.
  // =============================================
  const initPricingToggle = () => {
    document.querySelectorAll(".pricing__toggle").forEach((group) => {
      const section = group.closest("section") || document;
      const buttons = group.querySelectorAll("button[data-period]");
      buttons.forEach((btn) => {
        btn.addEventListener("click", () => {
          const yearly = btn.getAttribute("data-period") === "year";
          buttons.forEach((b) => {
            b.classList.toggle("is-active", b === btn);
            b.setAttribute("aria-pressed", String(b === btn));
          });
          section.querySelectorAll("[data-price-month]").forEach((el) => (el.hidden = yearly));
          section.querySelectorAll("[data-price-year]").forEach((el) => (el.hidden = !yearly));
        });
      });
    });
  };
  initPricingToggle();

  // =============================================
  //  [25] initSheen
  //  .chrome[data-sheen] panels: the chrome bands slide sideways while the panel crosses the
  //  viewport (scrubbed to scroll, stops when scrolling stops). Reduced motion: still bands.
  // =============================================
  const initSheen = () => {
    if (!hasGsap || reduceMotion || typeof ScrollTrigger === "undefined") return;
    document.querySelectorAll("[data-sheen]").forEach((el) => {
      gsap.fromTo(el, { "--sheen-x": "0px" }, {
        "--sheen-x": "360px",
        ease: "none",
        scrollTrigger: { trigger: el, start: "top bottom", end: "bottom top", scrub: 0.6 },
      });
    });
  };

  // =============================================
  //  [26] initGenerated
  //  Builds the repetitive decoration once, so the HTML stays short:
  //  .dots[data-dots="2,3,4"] dot-matrix columns (value = filled dots of 7),
  //  [data-heat] a 7 x 18 heatmap, [data-bars="96"] growth bars, [data-ruler] tick rulers (data-ruler-majors="4"),
  //  [data-bits] a block of 0/1 characters. All aria-hidden in the markup.
  // =============================================
  const initGenerated = () => {
    document.querySelectorAll("[data-dots]").forEach((box) => {
      const values = box.dataset.dots.split(",").map(Number);
      box.style.setProperty("--cols", values.length);
      box.innerHTML = values
        .map((v) => `<span>${Array.from({ length: 7 }, (_, i) => `<i${i < v ? ' class="on"' : ""}></i>`).join("")}</span>`)
        .join("");
    });

    document.querySelectorAll("[data-bars]").forEach((box) => {
      const n = Number(box.dataset.bars) || 80;
      let html = "";
      for (let i = 0; i < n; i++) {
        const t = i / (n - 1);
        const h = 6 + 94 * Math.pow(t, 2.4); // slow start, steep finish
        html += `<i style="height:${h.toFixed(1)}%"></i>`;
      }
      box.innerHTML = html;
    });

    document.querySelectorAll("[data-ruler]").forEach((ruler) => {
      const majors = Number(ruler.dataset.rulerMajors) || 0;
      const count = majors ? 100 : 90;
      const every = majors ? count / majors : 0;
      const mark = ruler.querySelector(".ruler__mark");
      let html = "";
      for (let i = 0; i < count; i++) html += `<i${every && i % every === 0 ? ' class="is-major"' : ""}></i>`;
      ruler.innerHTML = html;
      if (mark) ruler.appendChild(mark);
    });

    // heatmap: 7 days x 18 hours (06:00-23:00), level 0-4 from a working-week shape
    document.querySelectorAll("[data-heat]").forEach((grid) => {
      let html = "";
      for (let d = 0; d < 7; d++) {
        for (let h = 0; h < 18; h++) {
          const hour = h + 6;
          const weekend = d > 4;
          let v = Math.exp(-((hour - 10) ** 2) / 6) + 0.8 * Math.exp(-((hour - 15) ** 2) / 5);
          v = weekend ? v * 0.25 : v * (d === 0 || d === 3 ? 1 : 0.85);
          v += ((d * 7 + h * 3) % 5) * 0.03; // fixed texture, same on every load
          const level = Math.min(4, Math.round(v * 4));
          html += `<i class="l${level}"></i>`;
        }
      }
      grid.innerHTML = html;
    });

    document.querySelectorAll("[data-bits]").forEach((el) => {
      let out = "";
      for (let i = 0; i < 560; i++) out += Math.random() > 0.28 ? "1" : Math.random() > 0.5 ? "0" : " ";
      el.textContent = out;
    });
  };
  initGenerated();

  // =============================================
  //  [27] initCopy
  //  <button data-copy="text"> with a .code-copy__label. Copies with the Clipboard API and
  //  shows "Copied" for two seconds.
  // =============================================
  const initCopy = () => {
    document.querySelectorAll("[data-copy]").forEach((btn) => {
      const label = btn.querySelector(".code-copy__label");
      const original = label ? label.textContent : "";
      const done = () => {
        btn.classList.add("is-copied");
        if (label) label.textContent = "Copied";
        setTimeout(() => {
          btn.classList.remove("is-copied");
          if (label) label.textContent = original;
        }, 2000);
      };
      // fallback for pages opened from disk or browsers that block the Clipboard API
      const legacyCopy = (text) => {
        const area = document.createElement("textarea");
        area.value = text;
        area.setAttribute("readonly", "");
        area.style.cssText = "position:fixed;opacity:0;pointer-events:none";
        document.body.appendChild(area);
        area.select();
        let ok = false;
        try {
          ok = document.execCommand("copy");
        } catch (e) {
          ok = false;
        }
        area.remove();
        if (ok) done();
      };
      btn.addEventListener("click", () => {
        const text = btn.dataset.copy;
        if (navigator.clipboard && window.isSecureContext) {
          navigator.clipboard.writeText(text).then(done, () => legacyCopy(text));
        } else {
          legacyCopy(text);
        }
      });
    });
  };
  initCopy();

  // =============================================
  //  [28] initPlayOnView
  //  Small product demos that play once when they scroll into view, then rest:
  //  [data-hero-app] chat ([data-ask-step]) + its dot chart, [data-play="chat|live|flow|orbit|
  //  prompt|sources|donut|line|heat|hbars"], .dots columns and [data-growth] bars. Reduced motion: final state.
  // =============================================
  const initPlayOnView = () => {
    if (!hasGsap || reduceMotion || typeof ScrollTrigger === "undefined") return;
    const once = (trigger, start, build) => {
      const tl = gsap.timeline({ paused: true });
      build(tl);
      ScrollTrigger.create({ trigger, start, once: true, onEnter: () => tl.play() });
    };
    const dotsIn = (tl, box, at) => {
      const cols = box.querySelectorAll("span");
      tl.from(cols, { opacity: 0, scaleY: 0.2, transformOrigin: "bottom", duration: 0.5, ease: EASE, stagger: 0.025 }, at);
    };

    // Hero story, once: numbers count up, sparklines draw, rows land, the chat answers,
    // then the approval card appears and a pointer clicks Approve; the draft is sent and
    // the KPIs update (sent +1, waiting -1).
    const hero = document.querySelector("[data-hero-app]");
    if (hero) {
      const countUp = (tl, el, at) => {
        const m = el.textContent.trim().match(/^([\d,]+(?:\.\d+)?)(.*)$/);
        if (!m) return;
        const end = parseFloat(m[1].replace(/,/g, ""));
        const dec = (m[1].split(".")[1] || "").length;
        const fmt = (v) => v.toLocaleString("en-US", { minimumFractionDigits: dec, maximumFractionDigits: dec }) + m[2];
        const o = { v: 0 };
        el.textContent = fmt(0);
        tl.to(o, { v: end, duration: 1.4, ease: "power2.out", onUpdate: () => (el.textContent = fmt(o.v)) }, at);
      };
      const bump = (el, by) => {
        if (!el) return;
        const n = parseInt(el.textContent.replace(/,/g, ""), 10) + by;
        el.textContent = n.toLocaleString("en-US");
        el.classList.add("is-bump");
        setTimeout(() => el.classList.remove("is-bump"), 1600);
      };
      once(hero, "top 90%", (tl) => {
        hero.querySelectorAll(".app__kpis [data-hero-count]").forEach((b) => countUp(tl, b, 0.3));
        tl.from(hero.querySelectorAll(".spark"), { clipPath: "inset(0 100% 0 0)", duration: 1.2, ease: "power2.inOut", stagger: 0.12 }, 0.4);
        const dots = hero.querySelector(".dots");
        if (dots) dotsIn(tl, dots, 0.5);
        tl.from(hero.querySelectorAll(".app__table tbody tr"), { opacity: 0, x: -10, duration: 0.45, ease: EASE, stagger: 0.08 }, 0.7);
        tl.from(hero.querySelectorAll("[data-ask-step]"), { opacity: 0, y: 10, duration: 0.5, ease: EASE, stagger: 0.5 }, 0.8);

        const cards = document.querySelectorAll("[data-hero-card]");
        tl.from(cards, { opacity: 0, y: 18, scale: 0.97, duration: 0.6, ease: EASE, stagger: 0.25 }, 1.4);
        const metric = document.querySelector(".hero-card.is-metric");
        if (metric) {
          tl.from(metric.querySelectorAll(".hero-card__bars i"), { scaleY: 0, transformOrigin: "bottom", duration: 0.5, ease: EASE, stagger: 0.04 }, 1.7);
          const big = metric.querySelector("[data-hero-count]");
          if (big) countUp(tl, big, 1.7);
        }

        const cursor = document.querySelector("[data-hero-cursor]");
        const approve = document.querySelector("[data-hero-approve]");
        if (cursor && approve) {
          tl.fromTo(cursor, { opacity: 0, x: 170, y: -110 }, { opacity: 1, x: 0, y: 0, duration: 1, ease: "power2.inOut" }, 2.6)
            .to(cursor, { scale: 0.86, duration: 0.12, yoyo: true, repeat: 1, ease: "power1.inOut" })
            .to(approve, { scale: 0.95, duration: 0.12, yoyo: true, repeat: 1, ease: "power1.inOut" }, "<")
            .call(() => {
              approve.classList.add("is-sent");
              const label = approve.querySelector("em");
              if (label) label.textContent = "Sent";
              const status = document.querySelector("[data-hero-status]");
              if (status) status.textContent = "Sent to Dana";
              const queue = document.querySelector("[data-hero-queue]");
              if (queue) queue.textContent = "3 of 3";
              bump(hero.querySelector('[data-hero-count="sent"]'), 1);
              bump(hero.querySelector('[data-hero-count="wait"]'), -1);
            })
            .to(cursor, { opacity: 0, x: 40, y: 30, duration: 0.6, ease: EASE }, "+=0.6");
        }
      });
    }

    document.querySelectorAll("[data-play]").forEach((el) => {
      const kind = el.dataset.play;
      if (kind === "chat") {
        const state = el.querySelector("[data-chat-state]");
        once(el, "top 80%", (tl) => {
          tl.call(() => state && (state.textContent = "Answering"))
            .from(el.querySelectorAll("[data-chat-step]"), { opacity: 0, y: 10, duration: 0.5, ease: EASE, stagger: 0.7 })
            .call(() => state && (state.textContent = "Answered"));
        });
      }
      if (kind === "live") {
        once(el, "top 80%", (tl) => {
          const dots = el.querySelector(".dots");
          if (dots) dotsIn(tl, dots, 0);
          tl.from(el.querySelectorAll(".mini-status p"), { opacity: 0, y: 8, duration: 0.4, ease: EASE, stagger: 0.12 }, 0.4);
        });
      }
      if (kind === "flow") {
        once(el, "top 80%", (tl) => {
          const steps = el.querySelectorAll("[data-flow-step]");
          const lines = el.querySelectorAll("[data-flow-line]");
          steps.forEach((step, i) => {
            tl.from(step, { opacity: 0, y: 8, duration: 0.4, ease: EASE }, i * 0.32);
            if (lines[i]) tl.from(lines[i], { scaleX: 0, scaleY: 0, duration: 0.3, ease: "none" }, i * 0.32 + 0.22);
          });
          tl.from(el.querySelectorAll(".flow__pct"), { opacity: 0, scale: 0.6, duration: 0.3, ease: EASE, stagger: 0.1 });
        });
      }
      if (kind === "orbit") {
        once(el, "top 85%", (tl) => {
          tl.fromTo(el, { "--spin": "-70deg" }, { "--spin": "0deg", duration: 1.6, ease: EASE })
            .from(el.querySelectorAll(".orbit__items i"), { opacity: 0, scale: 0.5, duration: 0.5, ease: EASE, stagger: 0.06 }, 0);
        });
      }
      if (kind === "prompt") {
        const target = el.querySelector("[data-type-text]");
        if (!target) return;
        const full = target.dataset.typeText;
        once(el, "top 85%", (tl) => {
          const proxy = { n: 0 };
          tl.call(() => {
            target.textContent = "";
            el.classList.add("is-typing");
          })
            .to(proxy, {
              n: full.length,
              duration: full.length * 0.045,
              ease: "none",
              onUpdate: () => (target.textContent = full.slice(0, Math.round(proxy.n))),
            })
            .call(() => el.classList.remove("is-typing"));
        });
      }
      if (kind === "donut") {
        once(el, "top 80%", (tl) => {
          tl.from(el.querySelectorAll(".donut__seg"), { strokeDasharray: "0 100", duration: 0.9, ease: EASE, stagger: 0.25 });
        });
      }
      if (kind === "line") {
        once(el, "top 80%", (tl) => {
          tl.from(el.querySelectorAll(".line-chart__line"), { strokeDashoffset: 1, duration: 1.4, ease: "power2.inOut", stagger: 0.2 })
            .from(el.querySelector(".line-chart__area"), { opacity: 0, duration: 0.6, ease: EASE }, 0.6)
            .from(el.querySelector(".line-chart__dot"), { opacity: 0, scale: 0, duration: 0.4, ease: EASE });
        });
      }
      if (kind === "heat") {
        once(el, "top 80%", (tl) => {
          tl.from(el.querySelectorAll(".heat__grid i"), { opacity: 0, duration: 0.4, ease: EASE, stagger: { each: 0.004, grid: [7, 18], from: "start", axis: "x" } });
        });
      }
      if (kind === "hbars") {
        once(el, "top 80%", (tl) => {
          tl.from(el.querySelectorAll(".hbars__bar i"), { scaleX: 0, transformOrigin: "left", duration: 0.8, ease: EASE, stagger: 0.1 });
        });
      }
      if (kind === "sources") {
        once(el, "top 85%", (tl) => {
          tl.from(el.querySelectorAll("[data-source-row]"), { opacity: 0, y: 8, duration: 0.4, ease: EASE, stagger: 0.25 })
            .from(el.querySelectorAll(".sources__ok"), { opacity: 0, scale: 0.4, duration: 0.3, ease: EASE, stagger: 0.2 });
        });
      }
    });

    document.querySelectorAll("[data-growth]").forEach((box) => {
      once(box, "top 80%", (tl) => {
        tl.from(box.querySelectorAll(".growth__bars i"), {
          scaleY: 0,
          transformOrigin: "bottom",
          duration: 0.9,
          ease: EASE,
          stagger: { each: 0.008 },
        });
      });
    });
  };

  // =============================================
  //  [29] initCapsNav
  //  [data-caps-nav] links (href="#cap-…") mark the capability in view; [data-caps-count]
  //  shows its number and [data-caps-fill] tracks progress through the list.
  // =============================================
  const initCapsNav = () => {
    const nav = document.querySelector("[data-caps-nav]");
    if (!nav || typeof ScrollTrigger === "undefined") return;
    const links = [...nav.querySelectorAll('a[href^="#cap-"]')];
    const count = nav.querySelector("[data-caps-count]");
    links.forEach((link, i) => {
      const target = document.querySelector(link.getAttribute("href"));
      if (!target) return;
      ScrollTrigger.create({
        trigger: target,
        start: "top 55%",
        end: "bottom 55%",
        onToggle: (self) => {
          if (!self.isActive) return;
          links.forEach((l) => {
            l.classList.toggle("is-active", l === link);
            if (l === link) l.setAttribute("aria-current", "true");
            else l.removeAttribute("aria-current");
          });
          if (count) count.textContent = String(i + 1).padStart(2, "0");
        },
      });
    });
    // progress bar under the head follows the scroll through the four blocks
    const fill = nav.querySelector("[data-caps-fill]");
    const list = document.querySelector(".caps-two__list");
    if (fill && list && hasGsap) {
      ScrollTrigger.create({
        trigger: list,
        start: "top 55%",
        end: "bottom 55%",
        onUpdate: (self) => (fill.style.transform = `scaleX(${0.25 + self.progress * 0.75})`),
      });
    }
  };

  // =============================================
  //  [30] initRulerTabs
  //  [data-ruler-tabs] (Bootstrap pills) + the following [data-ruler]: the tall mark slides
  //  under the active tab, and follows on resize.
  // =============================================
  const initRulerTabs = () => {
    document.querySelectorAll("[data-ruler-tabs]").forEach((tabs) => {
      const ruler = tabs.parentElement.querySelector("[data-ruler]");
      const mark = ruler && ruler.querySelector(".ruler__mark");
      if (!mark) return;
      const place = () => {
        const active = tabs.querySelector(".active") || tabs.firstElementChild;
        const r = ruler.getBoundingClientRect();
        const a = active.getBoundingClientRect();
        mark.style.transform = `translateX(${a.left + a.width / 2 - r.left}px)`;
      };
      tabs.querySelectorAll("[data-bs-toggle]").forEach((btn) => btn.addEventListener("shown.bs.tab", place));
      window.addEventListener("resize", place);
      place();
    });
  };
  initRulerTabs();

  // =============================================
  //  [31] initStories
  //  [data-stories] > .story cards: one is open, the others show a logo and a + button.
  //  Clicking a closed card opens it (flex-grow transition in CSS).
  // =============================================
  const initStories = () => {
    document.querySelectorAll("[data-stories]").forEach((group) => {
      const cards = [...group.querySelectorAll(".story")];
      const open = (card) => {
        cards.forEach((c) => {
          const on = c === card;
          c.classList.toggle("is-open", on);
          const btn = c.querySelector(".story__toggle");
          if (btn) btn.setAttribute("aria-expanded", String(on));
        });
      };
      // mouse: opens on hover after a short pause (so passing over a card does nothing);
      // touch and keyboard: tap / click, or focus the card's toggle
      const canHover = window.matchMedia("(hover: hover) and (pointer: fine)").matches;
      let timer = null;
      cards.forEach((card) => {
        const btn = card.querySelector(".story__toggle");
        if (btn) {
          btn.addEventListener("click", () => open(card));
          btn.addEventListener("focus", () => open(card));
        }
        card.addEventListener("click", (e) => {
          if (!card.classList.contains("is-open") && !e.target.closest("a")) open(card);
        });
        if (canHover) {
          card.addEventListener("mouseenter", () => {
            clearTimeout(timer);
            if (!card.classList.contains("is-open")) timer = setTimeout(() => open(card), 140);
          });
          card.addEventListener("mouseleave", () => clearTimeout(timer));
        }
      });
    });
  };
  initStories();

  // =============================================
  //  [32] initHeroTilt
  //  [data-hero-tilt] starts tilted back (rotateX via --tilt, a little smaller) and
  //  settles flat as the stage scrolls up. Scrubbed, so it never plays on its own.
  //  Reduced motion: stays flat.
  // =============================================
  const initHeroTilt = () => {
    const frame = document.querySelector("[data-hero-tilt]");
    if (!frame || !hasGsap || reduceMotion || typeof ScrollTrigger === "undefined") return;
    gsap.fromTo(
      frame,
      { "--tilt": "18deg", "--tilt-scale": 0.9 },
      {
        "--tilt": "0deg",
        "--tilt-scale": 1,
        ease: "none",
        scrollTrigger: { trigger: frame.parentElement, start: "top 85%", end: "top 15%", scrub: 0.6 },
      }
    );
    // the chrome band opens from a framed card to full width over the same scroll
    gsap.fromTo(
      frame.parentElement,
      { clipPath: "inset(0% 3% 0% 3% round 20px)" },
      {
        clipPath: "inset(0% 0% 0% 0% round 0px)",
        ease: "none",
        scrollTrigger: { trigger: frame.parentElement, start: "top 85%", end: "top 15%", scrub: 0.6 },
      }
    );
    // overlay cards lean a few pixels toward the pointer (desktop pointers only)
    const cards = frame.querySelectorAll("[data-hero-card]");
    if (!cards.length || !window.matchMedia("(hover: hover) and (min-width: 992px)").matches) return;
    const movers = [...cards].map((card, i) => ({
      depth: i % 2 ? -10 : 14,
      x: gsap.quickTo(card, "x", { duration: 0.8, ease: EASE }),
      // yPercent, so it never fights the intro tween on y
      y: gsap.quickTo(card, "yPercent", { duration: 0.8, ease: EASE }),
    }));
    const stage = frame.parentElement;
    stage.addEventListener("pointermove", (e) => {
      const r = stage.getBoundingClientRect();
      const px = (e.clientX - r.left) / r.width - 0.5;
      const py = (e.clientY - r.top) / r.height - 0.5;
      movers.forEach((m) => {
        m.x(px * m.depth);
        m.y(py * m.depth * 0.6);
      });
    });
    stage.addEventListener("pointerleave", () => movers.forEach((m) => (m.x(0), m.y(0))));
  };

  // =============================================
  //  [33] initCasesScroll
  //  [data-cases-scroll] section with Bootstrap tabs. Every tab change (click, arrow keys or
  //  scroll) slides the new panel in from the side it comes from: forward = from the right.
  //  Desktop (>= 992px): the section pins and scrolling steps the tabs left to right
  //  (reading order); a thin fill under the ruler shows progress; clicking a tab scrolls to
  //  that step. Mobile and reduced motion: plain tabs, no pin.
  // =============================================
  const initCasesScroll = () => {
    const section = document.querySelector("[data-cases-scroll]");
    if (!section || !hasGsap || typeof ScrollTrigger === "undefined" || !window.bootstrap) return;
    const tabs = [...section.querySelectorAll('[role="tab"]')];
    const n = tabs.length;
    if (n < 2) return;
    let current = Math.max(0, tabs.findIndex((t) => t.classList.contains("active")));

    tabs.forEach((tab, i) => {
      tab.addEventListener("show.bs.tab", () => {
        const dir = i >= current ? 1 : -1;
        current = i;
        if (reduceMotion) return;
        const pane = section.querySelector(tab.dataset.bsTarget);
        if (!pane) return;
        gsap.fromTo(
          pane.querySelectorAll(".case-pane > *, .case-shot"),
          { x: 36 * dir, opacity: 0 },
          { x: 0, opacity: 1, duration: 0.6, ease: EASE, stagger: 0.06, delay: 0.05, clearProps: "transform,opacity" }
        );
      });
    });
    if (reduceMotion) return;

    gsap.matchMedia().add("(min-width: 992px)", () => {
      section.classList.add("is-scroll-tabs");
      const ruler = section.querySelector("[data-ruler]");
      let fill = ruler ? ruler.querySelector(".ruler__fill") : null;
      if (ruler && !fill) {
        fill = document.createElement("span");
        fill.className = "ruler__fill";
        ruler.appendChild(fill);
      }
      let jumping = false;
      const st = ScrollTrigger.create({
        trigger: section,
        start: "top top",
        end: () => "+=" + Math.round(window.innerHeight * 0.6 * (n - 1)),
        pin: true,
        anticipatePin: 1,
        invalidateOnRefresh: true,
        onUpdate: (self) => {
          if (fill) fill.style.setProperty("--p", self.progress.toFixed(4));
          if (jumping) return;
          const i = Math.min(n - 1, Math.floor(self.progress * n));
          if (i !== current) window.bootstrap.Tab.getOrCreateInstance(tabs[i]).show();
        },
      });
      // a click while pinned moves the scroll to that step, so scroll and tabs agree
      const onClick = (e) => {
        if (!st.isActive) return;
        const i = tabs.indexOf(e.currentTarget);
        const y = st.start + ((i + 0.5) / n) * (st.end - st.start);
        jumping = true;
        const release = () => (jumping = false);
        if (lenis) lenis.scrollTo(y, { duration: 0.8, onComplete: release });
        else {
          window.scrollTo({ top: y, behavior: "smooth" });
          setTimeout(release, 900);
        }
      };
      tabs.forEach((t) => t.addEventListener("click", onClick));
      return () => {
        section.classList.remove("is-scroll-tabs");
        tabs.forEach((t) => t.removeEventListener("click", onClick));
        if (fill) fill.remove();
      };
    });
  };

  // =============================================
  //  [34] initDither (Home 03)
  //  Ordered (Bayer 4×4) dithering painted on small canvases and scaled up with
  //  image-rendering: pixelated, so the "gradient" bars are real pixels, not CSS gradients.
  //  [data-dither-field]                     grid of ruled cells + vertical bars (a growth chart)
  //  [data-dither-field][data-dither-layout="frame"]  bars around the edge, the CTA sits inside
  //  [data-dither-block][data-dither-tone="grey"]     one canvas of equaliser-style bars
  //  [data-wave="N"]                         N bar-chart columns (<i> with --h)
  //  Bars grow once when they enter the view; reduced motion: drawn, not animated.
  // =============================================
  const BAYER = [0, 8, 2, 10, 12, 4, 14, 6, 3, 11, 1, 9, 15, 7, 13, 5].map((v) => (v + 0.5) / 16);
  // colours come from the host's CSS tokens, so dark blocks get the lifted accent
  const toneOf = (el, tone) => {
    const css = getComputedStyle(el);
    const rgb = (name) => css.getPropertyValue(name).split(",").map((n) => parseInt(n, 10) || 0);
    return tone === "grey" ? [...rgb("--text-color-rgb"), 64] : [...rgb("--accent-color-rgb"), 255];
  };
  const DITHER_PX = 3; // css px per dither pixel

  // small seeded random, so every load draws the same picture
  const seeded = (seed) => () => {
    seed = (seed * 16807) % 2147483647;
    return (seed - 1) / 2147483646;
  };

  // fill a canvas: density(u, v) returns 0–1 for each pixel (u, v in 0–1, v = 0 at the top)
  const paintDither = (canvas, density, tone) => {
    // layout size, not getBoundingClientRect: bars may be scaled to 0 while waiting to grow
    const host = canvas.parentElement;
    const w = Math.max(2, Math.round(host.offsetWidth / DITHER_PX));
    const h = Math.max(2, Math.round(host.offsetHeight / DITHER_PX));
    canvas.width = w;
    canvas.height = h;
    const ctx = canvas.getContext("2d");
    const img = ctx.createImageData(w, h);
    const [r, g, b, a] = toneOf(host, tone);
    for (let y = 0; y < h; y++) {
      for (let x = 0; x < w; x++) {
        if (density(x / w, y / h, x, y) > BAYER[(y & 3) * 4 + (x & 3)]) {
          const i = (y * w + x) * 4;
          img.data[i] = r;
          img.data[i + 1] = g;
          img.data[i + 2] = b;
          img.data[i + 3] = a;
        }
      }
    }
    ctx.putImageData(img, 0, 0);
  };

  // dense at the bottom, thinning toward the top
  const barDensity = (top, bottom) => (u, v) => top + (bottom - top) * v;

  const growOnView = (targets, trigger, opts = {}) => {
    if (!hasGsap || reduceMotion || typeof ScrollTrigger === "undefined" || !targets.length) return;
    gsap.set(targets, { scaleY: 0, transformOrigin: "50% 100%" });
    gsap.to(targets, {
      scaleY: 1,
      duration: opts.duration || 0.9,
      ease: EASE,
      stagger: opts.stagger || 0.06,
      scrollTrigger: { trigger, start: "top 85%", once: true },
    });
  };

  const initDither = () => {
    const painters = [];

    // ---- grid fields (chart, CTA frame, hero skyline)
    document.querySelectorAll("[data-dither-field]").forEach((field) => {
      if (field.dataset.ditherReady) return;
      field.dataset.ditherReady = "1";
      const layout = field.dataset.ditherLayout || "chart";
      const frame = layout === "frame";
      const skyline = layout === "skyline";
      const cols = skyline ? (window.innerWidth < 768 ? 12 : 24) : frame ? 12 : 6;
      const rows = skyline ? 10 : 8;
      field.style.setProperty("--cols", cols);
      field.style.setProperty("--rows", rows);
      const rnd = seeded(frame ? 41 : 7);
      const bars = [];
      const addBar = (c, r, spanC, spanR, tone, density) => {
        const bar = document.createElement("span");
        bar.className = "df-bar" + (tone === "grey" ? " is-grey" : "");
        bar.style.gridColumn = `${c} / span ${spanC}`;
        bar.style.gridRow = `${r} / span ${spanR}`;
        const canvas = document.createElement("canvas");
        bar.appendChild(canvas);
        field.appendChild(bar);
        bars.push(bar);
        painters.push(() => paintDither(canvas, density, tone));
      };

      if (skyline) {
        // a city of bars rising left to right behind the product window (a growth curve)
        for (let c = 1; c <= cols; c++) {
          const trend = 3 + (c / cols) * 6;
          const h = Math.max(2, Math.min(rows, Math.round(trend + (rnd() - 0.5) * 3)));
          const grey = c % 5 === 0;
          addBar(c, rows - h + 1, 1, h, grey ? "grey" : "accent", barDensity(0.06, grey ? 0.55 : 0.8));
        }
      } else if (!frame) {
        // ruled background cells, then a rising bar per column (the last one is the forecast, grey)
        for (let r = 1; r <= rows; r++) {
          for (let c = 1; c <= cols; c++) {
            const cell = document.createElement("span");
            cell.className = "df-cell";
            cell.style.gridArea = `${r} / ${c}`;
            field.appendChild(cell);
          }
        }
        [3, 4, 4, 6, 7, 8].forEach((h, i) => {
          const forecast = i === cols - 1;
          addBar(i + 1, rows - h + 1, 1, h, forecast ? "grey" : "accent", barDensity(0.18 + rnd() * 0.1, forecast ? 0.7 : 1));
        });
      } else {
        // a ring of short bars: three columns each side, top and bottom rows between them
        const ring = [];
        for (let r = 1; r <= rows; r++) {
          for (let c = 1; c <= cols; c++) {
            const side = c <= 3 || c > cols - 3;
            if (side || r === 1 || r === rows) ring.push([c, r]);
          }
        }
        ring.forEach(([c, r]) => {
          if (rnd() < 0.22) return; // gaps keep it from reading as a border
          const tone = rnd() < 0.3 ? "grey" : "accent";
          addBar(c, r, 1, 1, tone, barDensity(0.08 + rnd() * 0.25, 0.5 + rnd() * 0.5));
        });
      }
      growOnView(bars, field, { stagger: frame ? 0.012 : skyline ? 0.03 : 0.08, duration: frame ? 0.7 : 1 });
    });

    // ---- single-canvas blocks (pricing grain, result grain, stat cross corners)
    document.querySelectorAll("[data-dither-block]").forEach((block, n) => {
      if (block.dataset.ditherReady) return;
      block.dataset.ditherReady = "1";
      const canvas = document.createElement("canvas");
      block.appendChild(canvas);
      const tone = block.dataset.ditherTone || "accent";
      const rnd = seeded(97 + n * 13);
      const heights = Array.from({ length: 40 }, () => 0.25 + rnd() * 0.75);
      painters.push(() => {
        const colW = Math.max(14, Math.round(block.offsetWidth / 9)) / DITHER_PX;
        paintDither(
          canvas,
          (u, v, x) => {
            const col = Math.floor(x / colW);
            if (x % colW < 1.5) return 0; // gap between bars
            const hgt = heights[col % heights.length];
            const fromBottom = 1 - v;
            return fromBottom > hgt ? 0 : 0.2 + 0.8 * (1 - fromBottom / hgt) * 0.9;
          },
          tone
        );
      });
      if (hasGsap && !reduceMotion && typeof ScrollTrigger !== "undefined") {
        gsap.fromTo(
          canvas,
          { clipPath: "inset(100% 0% 0% 0%)" },
          { clipPath: "inset(0% 0% 0% 0%)", duration: 1.1, ease: EASE, scrollTrigger: { trigger: block, start: "top 90%", once: true } }
        );
      }
    });

    // ---- bar charts made of <i> elements
    document.querySelectorAll("[data-wave]").forEach((wave, n) => {
      if (wave.children.length) return;
      const count = parseInt(wave.dataset.wave, 10) || 32;
      const rnd = seeded(23 + n * 31);
      const items = [];
      for (let i = 0; i < count; i++) {
        const trend = 0.35 + 0.45 * (i / count); // slow growth
        const weekly = (i % 7 === 5 || i % 7 === 6) ? -0.18 : 0; // weekend dip
        const h = Math.min(1, Math.max(0.12, trend + weekly + (rnd() - 0.5) * 0.18));
        const bar = document.createElement("i");
        bar.style.setProperty("--h", `${Math.round(h * 100)}%`);
        wave.appendChild(bar);
        items.push(bar);
      }
      growOnView(items, wave, { stagger: 0.015, duration: 0.6 });
    });

    // footer mark: its bars rise once, like the logo drawing itself
    document.querySelectorAll("[data-mark-rise]").forEach((mark) => growOnView([...mark.children], mark, { stagger: 0.1, duration: 1.1 }));

    const paintAll = () => painters.forEach((p) => p());
    paintAll();
    let t;
    window.addEventListener("resize", () => {
      clearTimeout(t);
      t = setTimeout(paintAll, 200);
    });
  };

  // =============================================
  //  [35] initTypeHeads (Home 03 inner pages)
  //  h2[data-type-head] = <span>label</span> text. The text rises once from a short offset
  //  when the heading enters the viewport (same feel as .title-animation). Reduced motion:
  //  shown as is.
  // =============================================
  const initTypeHeads = () => {
    if (!hasGsap || reduceMotion || typeof ScrollTrigger === "undefined") return;
    document.querySelectorAll("[data-type-head]").forEach((head) => {
      if (head.dataset.typeReady) return;
      head.dataset.typeReady = "1";
      const label = head.querySelector("span");
      const text = document.createElement("span");
      text.className = "type-head__text";
      [...head.childNodes].forEach((node) => node !== label && text.append(node));
      head.append(text);
      gsap.from(text, {
        yPercent: 24,
        opacity: 0,
        duration: 0.9,
        ease: EASE,
        scrollTrigger: { trigger: head, start: "top 88%", once: true },
      });
    });
  };

  // =============================================
  //  [36] initFeatTabs (Home 03)
  //  [data-feat-list] buttons (role="tab", data-feat="i") show .feat-pane[data-feat-pane="i"];
  //  the note above and the window title follow the pane's data-note / data-title. Each pane's
  //  .fx parts rise in and its bars grow when it shows. Once the section is in view it walks
  //  through the six features once, and stops for good on any user input. Arrow keys / Home /
  //  End move between tabs. Reduced motion: panes switch at once, no walk.
  // =============================================
  const initFeatTabs = () => {
    const list = document.querySelector("[data-feat-list]");
    if (!list) return;
    const items = [...list.querySelectorAll("[data-feat]")];
    const panes = [...document.querySelectorAll("[data-feat-pane]")];
    const note = document.querySelector("[data-feat-note]");
    const title = document.querySelector("[data-feat-title]");
    const animate = hasGsap && !reduceMotion;
    let current = 0;
    let auto = animate;
    let timer;

    const show = (i, focus) => {
      current = i;
      items.forEach((b, k) => {
        const on = k === i;
        b.classList.toggle("is-active", on);
        b.setAttribute("aria-selected", on ? "true" : "false");
        b.tabIndex = on ? 0 : -1;
      });
      panes.forEach((p, k) => {
        p.hidden = k !== i;
        p.classList.toggle("is-active", k === i);
      });
      const pane = panes[i];
      if (note && pane) note.innerHTML = pane.dataset.note;
      if (title && pane) title.textContent = pane.dataset.title;
      if (focus) items[i].focus();
      if (!animate || !pane) return;
      gsap.fromTo(pane.querySelectorAll(".fx"), { opacity: 0, y: 10 }, { opacity: 1, y: 0, duration: 0.5, stagger: 0.06, ease: EASE, overwrite: true });
      gsap.fromTo(pane.querySelectorAll(".fv-track i, .fv-slider i, .g-track i"), { scaleX: 0 }, { scaleX: 1, duration: 0.9, delay: 0.15, stagger: 0.08, ease: EASE, transformOrigin: "0 50%", overwrite: true });
      gsap.fromTo(pane.querySelectorAll(".fv-curves path"), { clipPath: "inset(0 100% 0 0)" }, { clipPath: "inset(0 0% 0 0)", duration: 1.2, stagger: 0.12, ease: "power2.out" });
    };
    const stop = () => {
      auto = false;
      clearTimeout(timer);
    };
    const walk = () => {
      if (!auto) return;
      timer = setTimeout(() => {
        if (!auto) return;
        if (current >= items.length - 1) return stop();
        show(current + 1);
        walk();
      }, 4200);
    };

    items.forEach((b, i) =>
      b.addEventListener("click", () => {
        stop();
        show(i);
      })
    );
    list.addEventListener("keydown", (e) => {
      const step = { ArrowDown: 1, ArrowRight: 1, ArrowUp: -1, ArrowLeft: -1 }[e.key];
      if (step) {
        e.preventDefault();
        stop();
        show((current + step + items.length) % items.length, true);
      } else if (e.key === "Home" || e.key === "End") {
        e.preventDefault();
        stop();
        show(e.key === "Home" ? 0 : items.length - 1, true);
      }
    });
    const stage = list.closest("section");
    if (stage) stage.addEventListener("pointerdown", stop, { once: true });
    show(0);
    if (animate && typeof ScrollTrigger !== "undefined") {
      ScrollTrigger.create({ trigger: list, start: "top 70%", once: true, onEnter: () => { show(0); walk(); } });
    }
  };

  // =============================================
  //  [38] initDotWave (Home 03 footer)
  //  canvas[data-dot-wave]: a static field of dots whose size follows two crossing waves.
  //  Drawn once and on resize; nothing moves.
  // =============================================
  const initDotWave = () => {
    document.querySelectorAll("canvas[data-dot-wave]").forEach((canvas) => {
      const draw = () => {
        const box = canvas.getBoundingClientRect();
        if (!box.width) return;
        const dpr = Math.min(2, window.devicePixelRatio || 1);
        const css = getComputedStyle(canvas);
        const accent = css.getPropertyValue("--accent-color-rgb").trim() || "47, 85, 255";
        const ink = css.getPropertyValue("--text-color-rgb").trim() || "14, 14, 16";
        canvas.width = Math.round(box.width * dpr);
        canvas.height = Math.round(box.height * dpr);
        const ctx = canvas.getContext("2d");
        ctx.scale(dpr, dpr);
        const gap = 9;
        for (let y = gap / 2; y < box.height; y += gap) {
          for (let x = gap / 2; x < box.width; x += gap) {
            const wave = Math.sin(x * 0.022 + Math.sin(y * 0.03) * 1.6) * 0.5 + 0.5;
            const fade = Math.sin((y / box.height) * Math.PI);
            const r = 0.4 + 1.5 * wave * fade;
            ctx.fillStyle = wave * fade > 0.72 ? `rgba(${accent}, .8)` : `rgba(${ink}, .16)`;
            ctx.beginPath();
            ctx.arc(x, y, r, 0, Math.PI * 2);
            ctx.fill();
          }
        }
      };
      draw();
      let t;
      window.addEventListener("resize", () => {
        clearTimeout(t);
        t = setTimeout(draw, 200);
      });
    });
  };
  initDotWave();

  // =============================================
  //  [39] initDash (Home 03 hero product window)
  //  [data-dash]            the stage; works once it is in view
  //  [data-dash-switch]     Growth / Product / Engineering tabs → .dash__view[data-view]
  //  svg[data-dash-chart]   two series from data-a / data-b, area under a; drawn left to right;
  //                         y/x axes from data-unit / data-from, crosshair + tooltip follow the pointer
  //  svg[data-spark]        KPI sparkline, drawn in with its view
  //  b[data-count]          counts up (data-prefix / data-suffix, decimals from the value)
  //  [data-cohort]          retention heat grid
  //  [data-dash-feed]       six events from template[data-feed-tpl] arrive one by one, then it stops
  //  Reduced motion: every view in its final state, the feed as written.
  // =============================================
  const SVGNS = "http://www.w3.org/2000/svg";
  const svgEl = (name, attrs) => {
    const el = document.createElementNS(SVGNS, name);
    Object.entries(attrs).forEach(([k, v]) => el.setAttribute(k, v));
    return el;
  };

  const MONTHS = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
  const buildDashChart = (svg) => {
    const a = svg.dataset.a.split(",").map(Number);
    const b = svg.dataset.b.split(",").map(Number);
    const n = a.length;
    const max = Math.max(...a, ...b) * 1.12;
    const W = 400;
    const H = 150;
    const yOf = (v) => H - (v / max) * (H - 10);
    const path = (arr) => arr.map((v, i) => `${i ? "L" : "M"}${((i / (n - 1)) * W).toFixed(1)},${yOf(v).toFixed(1)}`).join("");
    [0.25, 0.5, 0.75].forEach((f) => svg.appendChild(svgEl("line", { class: "grid-line", x1: 0, x2: W, y1: H * f, y2: H * f })));
    const g = svgEl("g", { class: "dash-chart__plot" });
    g.appendChild(svgEl("path", { class: "area", d: `${path(a)}L${W},${H}L0,${H}Z` }));
    g.appendChild(svgEl("path", { class: "line-b", d: path(b) }));
    g.appendChild(svgEl("path", { class: "line-a", d: path(a) }));
    svg.appendChild(g);

    // axes, crosshair and tooltip around the svg (decorative, like the chart itself)
    const make = (tag, cls, parent) => {
      const el = document.createElement(tag);
      el.className = cls;
      if (parent) parent.appendChild(el);
      return el;
    };
    const unit = svg.dataset.unit || "";
    const fmt = (v) => `${Math.round(v)}${unit}`;
    const plot = make("div", "dash-plot");
    plot.setAttribute("aria-hidden", "true");
    svg.parentNode.insertBefore(plot, svg);
    const yCol = make("div", "dash-plot__y", plot);
    const box = make("div", "dash-plot__box", plot);
    const xRow = make("p", "dash-plot__x", plot);
    box.appendChild(svg);
    [0.25, 0.5, 0.75].forEach((f) => {
      const lab = make("span", "", yCol);
      lab.style.top = `${f * 100}%`;
      lab.textContent = fmt(((H - H * f) / (H - 10)) * max);
    });
    const from = new Date(`${svg.dataset.from || "2026-09-07"}T12:00:00`);
    const dateOf = (i) => {
      const d = new Date(from.getTime() + i * 7 * 864e5);
      return `${MONTHS[d.getMonth()]} ${d.getDate()}`;
    };
    [0, Math.round((n - 1) / 3), Math.round((2 * (n - 1)) / 3), n - 1].forEach((i) => (make("span", "", xRow).textContent = dateOf(i)));
    const line = make("span", "dash-plot__line", box);
    const dotB = make("i", "dash-plot__dot is-b", box);
    const dotA = make("i", "dash-plot__dot is-a", box);
    const tip = make("div", "dash-plot__tip", box);
    tip.innerHTML = `<b></b><span><i></i>${svg.dataset.la || ""}<em></em></span><span><i class="is-b"></i>${svg.dataset.lb || ""}<em></em></span>`;
    const [tipDate, tipA, tipB] = [tip.querySelector("b"), ...tip.querySelectorAll("em")];
    const place = (i) => {
      const x = `${(i / (n - 1)) * 100}%`;
      [line, dotA, dotB, tip].forEach((el) => el.style.setProperty("--x", x));
      dotA.style.setProperty("--y", `${(yOf(a[i]) / H) * 100}%`);
      dotB.style.setProperty("--y", `${(yOf(b[i]) / H) * 100}%`);
      tip.classList.toggle("is-flip", i / (n - 1) > 0.6);
      tipDate.textContent = `Week of ${dateOf(i)}`;
      tipA.textContent = `${a[i]}${unit}`;
      tipB.textContent = `${b[i]}${unit}`;
    };
    place(n - 1);
    box.addEventListener("pointermove", (e) => {
      const r = box.getBoundingClientRect();
      place(Math.round(Math.min(1, Math.max(0, (e.clientX - r.left) / r.width)) * (n - 1)));
      plot.classList.add("is-hover");
    });
    box.addEventListener("pointerleave", () => {
      plot.classList.remove("is-hover");
      place(n - 1);
    });
    svg._endDot = dotA;
    return g;
  };

  // KPI sparkline: svg[data-spark] → line and a light fill, in a group that draws in
  const buildSpark = (svg) => {
    const v = svg.dataset.spark.split(",").map(Number);
    const lo = Math.min(...v);
    const hi = Math.max(...v);
    const pts = v.map((k, i) => [(i / (v.length - 1)) * 80, 21 - ((k - lo) / (hi - lo || 1)) * 18]);
    const d = pts.map(([x, y], i) => `${i ? "L" : "M"}${x.toFixed(1)},${y.toFixed(1)}`).join("");
    const g = svgEl("g", {});
    g.appendChild(svgEl("path", { class: "is-fill", d: `${d}L80,24L0,24Z` }));
    g.appendChild(svgEl("path", { d }));
    svg.appendChild(g);
    return g;
  };

  const buildCohort = (host) => {
    const rows = [
      ["Nov 3", [100, 64, 52, 46, 43, 41]],
      ["Nov 10", [100, 66, 55, 48, 45]],
      ["Nov 17", [100, 69, 57, 51]],
      ["Nov 24", [100, 71, 60]],
      ["Dec 1", [100, 72]],
    ];
    const head = ["", "W0", "W1", "W2", "W3", "W4", "W5"];
    head.forEach((t) => {
      const s = document.createElement("span");
      s.textContent = t;
      host.appendChild(s);
    });
    rows.forEach(([label, vals]) => {
      const l = document.createElement("span");
      l.textContent = label;
      host.appendChild(l);
      for (let i = 0; i < 6; i++) {
        const s = document.createElement("span");
        if (vals[i] !== undefined) {
          const alpha = 0.1 + (vals[i] / 100) * 0.8;
          s.className = "is-cell" + (alpha > 0.55 ? " is-strong" : "");
          s.style.setProperty("--a", alpha.toFixed(2));
          s.textContent = vals[i];
        }
        host.appendChild(s);
      }
    });
  };

  const initDash = () => {
    const stage = document.querySelector("[data-dash]");
    if (!stage || stage.dataset.dashReady) return;
    stage.dataset.dashReady = "1";
    const views = [...stage.querySelectorAll(".dash__view")];
    const tabs = [...document.querySelectorAll("[data-dash-switch] [data-dash-view]")];
    const title = stage.querySelector("[data-dash-title]");
    const animate = hasGsap && !reduceMotion;
    const plots = new Map();
    stage.querySelectorAll("[data-dash-chart]").forEach((svg) => plots.set(svg, buildDashChart(svg)));
    const sparks = new Map();
    stage.querySelectorAll("svg[data-spark]").forEach((svg) => sparks.set(svg, buildSpark(svg)));
    // every retention grid on the page (hero window and the platform bento)
    document.querySelectorAll("[data-cohort]").forEach((host) => !host.children.length && buildCohort(host));
    // bento step bars and the "Ask" funnel grow once in view
    document.querySelectorAll(".steps").forEach((el) => growOnView([...el.querySelectorAll("i")], el, { stagger: 0.08 }));
    if (hasGsap && !reduceMotion && typeof ScrollTrigger !== "undefined") {
      document.querySelectorAll(".ask .funnel").forEach((list) => {
        const items = [...list.children];
        items.forEach((li) => li.style.setProperty("--grow", "0"));
        ScrollTrigger.create({
          trigger: list,
          start: "top 85%",
          once: true,
          onEnter: () => items.forEach((li, i) => setTimeout(() => li.style.setProperty("--grow", "1"), i * 140)),
        });
      });
    }
    let seen = false;

    const formatCount = (el, v) => {
      const raw = el.dataset.count;
      const dec = raw.includes(".") ? raw.split(".")[1].length : 0;
      el.textContent = (el.dataset.prefix || "") + v.toLocaleString("en-US", { minimumFractionDigits: dec, maximumFractionDigits: dec }) + (el.dataset.suffix || "");
    };

    // play one view: counts, chart, bars, cohort cells
    const playView = (view) => {
      if (!animate) return;
      view.querySelectorAll("b[data-count]").forEach((el) => {
        const state = { v: 0 };
        gsap.to(state, { v: parseFloat(el.dataset.count), duration: 1.4, ease: EASE, onUpdate: () => formatCount(el, state.v) });
      });
      view.querySelectorAll("[data-dash-chart]").forEach((svg) => {
        gsap.fromTo(plots.get(svg), { clipPath: "inset(0% 100% 0% 0%)" }, { clipPath: "inset(0% 0% 0% 0%)", duration: 1.6, ease: "power2.inOut" });
        if (svg._endDot) gsap.fromTo(svg._endDot, { opacity: 0, scale: 0.3 }, { opacity: 1, scale: 1, duration: 0.4, delay: 1.45, ease: EASE });
      });
      view.querySelectorAll("svg[data-spark]").forEach((svg, i) => {
        gsap.fromTo(sparks.get(svg), { clipPath: "inset(0% 100% 0% 0%)" }, { clipPath: "inset(0% 0% 0% 0%)", duration: 1.1, delay: 0.2 + i * 0.08, ease: "power2.out" });
      });
      view.querySelectorAll(".funnel li").forEach((li, i) => {
        li.style.setProperty("--grow", "0");
        setTimeout(() => li.style.setProperty("--grow", "1"), 120 + i * 110);
      });
      const cells = view.querySelectorAll(".cohort .is-cell");
      if (cells.length) gsap.fromTo(cells, { opacity: 0 }, { opacity: 1, duration: 0.3, stagger: 0.025, ease: "none" });
    };

    const show = (i, focus) => {
      tabs.forEach((t, k) => {
        const on = k === i;
        t.classList.toggle("is-active", on);
        t.setAttribute("aria-selected", on ? "true" : "false");
        t.tabIndex = on ? 0 : -1;
      });
      views.forEach((v, k) => (v.hidden = k !== i));
      if (title) title.textContent = views[i].dataset.title;
      if (focus) tabs[i].focus();
      if (seen) playView(views[i]);
    };
    tabs.forEach((t, i) => t.addEventListener("click", () => show(i)));
    const list = tabs[0] && tabs[0].parentElement;
    if (list) {
      list.addEventListener("keydown", (e) => {
        const cur = tabs.findIndex((t) => t.classList.contains("is-active"));
        const step = { ArrowRight: 1, ArrowDown: 1, ArrowLeft: -1, ArrowUp: -1 }[e.key];
        if (step) {
          e.preventDefault();
          show((cur + step + tabs.length) % tabs.length, true);
        } else if (e.key === "Home" || e.key === "End") {
          e.preventDefault();
          show(e.key === "Home" ? 0 : tabs.length - 1, true);
        }
      });
    }

    // live feed: six arrivals, then it rests
    const feed = stage.querySelector("[data-dash-feed]");
    const tpl = stage.querySelector("template[data-feed-tpl]");
    const counter = stage.querySelector("[data-feed-count]");
    const runFeed = () => {
      if (!feed || !tpl || !animate) return;
      const incoming = [...tpl.content.querySelectorAll("li")];
      let rate = 1284;
      incoming.forEach((li, k) => {
        setTimeout(() => {
          const item = li.cloneNode(true);
          item.classList.add("is-new");
          feed.prepend(item);
          [...feed.children].forEach((el, idx) => {
            const time = el.querySelector("time");
            if (time) time.textContent = idx === 0 ? "now" : `${idx * 2}s`;
            if (idx > 0) el.classList.remove("is-new");
          });
          while (feed.children.length > 5) feed.lastElementChild.remove();
          gsap.from(item, { opacity: 0, y: -8, duration: 0.45, ease: EASE });
          rate += 3 + Math.round(Math.random() * 9);
          if (counter) counter.textContent = `${rate.toLocaleString("en-US")}/min`;
        }, 1400 + k * 1700);
      });
    };

    const start = () => {
      if (seen) return;
      seen = true;
      playView(views.find((v) => !v.hidden) || views[0]);
      runFeed();
    };
    if (!animate) {
      seen = true;
      return;
    }
    // hide the numbers and lines until the window is seen, so they arrive rather than reset
    views.forEach((v) => v.querySelectorAll("b[data-count]").forEach((el) => formatCount(el, 0)));
    plots.forEach((g) => gsap.set(g, { clipPath: "inset(0% 100% 0% 0%)" }));
    sparks.forEach((g) => gsap.set(g, { clipPath: "inset(0% 100% 0% 0%)" }));
    plots.forEach((g, svg) => svg._endDot && gsap.set(svg._endDot, { opacity: 0 }));
    if (typeof ScrollTrigger !== "undefined") {
      ScrollTrigger.create({ trigger: stage, start: "top 80%", once: true, onEnter: start });
    } else {
      start();
    }
  };

  // =============================================
  //  [40] initIde (Home 04 hero, fig. 1)
  //  fig. 1 is a player ([49]): the ticket types in (and is read aloud when sound is on), each
  //  agent step arrives at its data-at, the diff lines light up with the edit, the test count
  //  runs up, the pull request lands. After the preloader it previews once, muted; the bar
  //  under the window replays and scrubs it. Reduced motion: the finished state until pressed.
  // =============================================
  // [data-player-autopreview]: a muted run the first time the player is mostly on screen,
  // like a background video; Play then restarts it with the voice
  const initAutoPreview = () => {
    if (reduceMotion || !("IntersectionObserver" in window)) return;
    document.querySelectorAll("[data-player-autopreview]").forEach((el) => {
      if (!el._player) return;
      const io = new IntersectionObserver(
        (entries) => {
          if (!entries[0].isIntersecting) return;
          io.disconnect();
          if (!el.classList.contains("is-started")) el._player.preview();
        },
        { threshold: 0.45 }
      );
      io.observe(el);
    });
  };
  const initIde = () => {
    const fig = document.querySelector(".ide-four[data-player]");
    if (!fig || !fig._player || reduceMotion) return;
    fig._player.preview();
  };

  // =============================================
  //  [64] initIdeApp (Home 04 hero: the editor window responds like a real app)
  //  Everything is a preview: nothing is saved or sent, but every control answers.
  //   title bar    [data-ide-act="side|agent"] hide/show the sidebar and agent panel, back/forward
  //                walk the editor history, the title opens the command palette (also ⌘P / ⇧⌘P
  //                while focus is inside the window), "pr" opens pull request #482 in a tab
  //   activity bar [data-ide-panel-btn] switches the sidebar: explorer, search (searches every file),
  //                source control (commit, then sync), testing (run all), extensions (filter, install);
  //                [data-ide-menu="account|manage"] open their menus
  //   explorer     [data-dir] folders open/close, [data-open] files open in tabs, Outline lists the
  //                symbols of the open file, Timeline its history, "collapse" closes every folder
  //   editor       tabs switch, close (× or middle click); file text comes from
  //                <script type="text/plain" data-ide-file> (highlighted here, GitHub Dark Dimmed),
  //                <template data-ide-page> holds Settings (live font size, wrap, line numbers) and
  //                the pull request (approve, then merge). tax.ts is in the page because the agent run
  //                ([40], [49]) animates its diff.
  //   agent        history menu switches threads, + starts one, the composer posts a message and
  //                gets a reply; mode, model and context pickers. Esc closes any menu.
  // =============================================
  const initIdeApp = () => {
    const app = document.querySelector("[data-ide-app]");
    if (!app) return;
    const win = app.querySelector("[data-ide]");
    const body = app.querySelector(".ide-four__body");
    const tree = app.querySelector("[data-ide-tree]");
    const tabs = app.querySelector("[data-ide-tabs]");
    const view = app.querySelector("[data-ide-view]");
    if (!win || !body || !tree || !tabs || !view) return;
    const $ = (sel) => app.querySelector(sel);
    const $$ = (sel) => [...app.querySelectorAll(sel)];
    const empty = $("[data-ide-empty]");
    const crumb = $("[data-ide-crumb]");
    const title = $("[data-ide-title]");
    const pos = $("[data-ide-pos]");
    const lang = $("[data-ide-lang]");
    const esc = (s) => String(s).replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;");
    const base = (path) => path.split("/").pop();
    const isPage = (path) => path.startsWith("vocalis://");

    // ---- file text ----
    const sources = {};
    $$("script[data-ide-file]").forEach((s) => (sources[s.dataset.ideFile] = s.textContent.replace(/^\n/, "").replace(/\n$/, "")));
    const taxPane = view.querySelector('[data-pane="src/cart/tax.ts"]');
    if (taxPane) {
      // the final text of tax.ts (deleted diff lines left out), for search and the outline
      sources["src/cart/tax.ts"] = [...taxPane.children]
        .filter((li) => !li.classList.contains("is-del"))
        .map((li) => li.querySelector("code").textContent.replace(/\s+$/, ""))
        .join("\n");
    }
    const files = $$("[data-ide-tree] [data-open]").map((b) => b.dataset.open);
    const pages = {};
    $$("template[data-ide-page]").forEach((t) => (pages[t.dataset.idePage] = t));
    const nodeFor = (path) => tree.querySelector(`[data-open="${path}"]`);
    const iconFor = (path) => {
      if (isPage(path)) return `<i class="${pages[path]?.dataset.icon || "ri-file-line"} fi-page" aria-hidden="true"></i>`;
      return nodeFor(path)?.querySelector(".fi")?.outerHTML || "";
    };
    const nameFor = (path) => (isPage(path) ? pages[path]?.dataset.name || path : base(path));

    // ---- highlighting, one line at a time ----
    const KW = /^(import|export|from|type|interface|const|let|var|return|function|async|await|if|else|new|default|for|of|in|true|false|null|undefined|typeof|as|extends)$/;
    const BUILTIN = /^(string|number|boolean|unknown|void|any|never)$/;
    const tsLine = (line) => {
      const re = /(\/\/.*$)|("(?:[^"\\]|\\.)*"|'(?:[^'\\]|\\.)*'|`(?:[^`\\]|\\.)*`)|(\b\d[\d_.]*\b)|([A-Za-z_$][\w$]*)|([\s\S])/g;
      let out = "";
      let m;
      while ((m = re.exec(line))) {
        const [tok, com, str, num, id] = m;
        if (com) out += `<em class="t-c">${esc(com)}</em>`;
        else if (str) out += `<em class="t-s">${esc(str)}</em>`;
        else if (num) out += `<em class="t-n">${num}</em>`;
        else if (id) {
          if (KW.test(id)) out += `<em class="t-k">${id}</em>`;
          else if (BUILTIN.test(id) || /^[A-Z]/.test(id)) out += `<em class="t-t">${id}</em>`;
          else if (/^\s*(\(|<[A-Z])/.test(line.slice(re.lastIndex))) out += `<em class="t-f">${id}</em>`;
          else out += id;
        } else out += esc(tok);
      }
      return out;
    };
    const jsonLine = (line) =>
      esc(line)
        .replace(/(&quot;(?:[^&]|&(?!quot;))*?&quot;)(\s*:)/g, '<em class="t-p">$1</em>$2')
        .replace(/(:\s*|\[\s*|,\s*)(&quot;(?:[^&]|&(?!quot;))*?&quot;)/g, '$1<em class="t-s">$2</em>')
        .replace(/\b(true|false|null)\b/g, '<em class="t-k">$1</em>')
        .replace(/(:\s*)(-?\d[\d.]*)/g, '$1<em class="t-n">$2</em>');
    const mdLine = (line) => {
      if (/^#{1,6}\s/.test(line)) return `<em class="t-h">${esc(line)}</em>`;
      return esc(line)
        .replace(/^(\s*)([-*]|\d+\.)(\s)/, '$1<em class="t-k">$2</em>$3')
        .replace(/`([^`]+)`/g, '<em class="t-s">`$1`</em>');
    };
    const kind = (path) => (path.endsWith(".json") ? "json" : path.endsWith(".md") ? "md" : "ts");
    const paint = { ts: tsLine, json: jsonLine, md: mdLine };

    const paneFor = (path) => {
      let pane = view.querySelector(`[data-pane="${path}"]`);
      if (pane) return pane;
      if (isPage(path)) {
        if (!pages[path]) return null;
        pane = document.createElement("div");
        pane.dataset.pane = path;
        pane.appendChild(pages[path].content.cloneNode(true));
      } else {
        if (!(path in sources)) return null;
        pane = document.createElement("ol");
        pane.className = "code-four";
        const fn = paint[kind(path)];
        pane.innerHTML = sources[path]
          .split("\n")
          .map((line, i) => `<li><span>${i + 1}</span><code>${fn(line) || " "}</code></li>`)
          .join("");
      }
      pane.dataset.pane = path;
      view.appendChild(pane);
      return pane;
    };

    // ---- folders ----
    const isOpen = (dir) => tree.querySelector(`[data-dir="${dir}"]`)?.getAttribute("aria-expanded") === "true";
    const syncTree = () => {
      tree.querySelectorAll("li[data-in]").forEach((li) => {
        const parts = li.dataset.in.split("/");
        li.hidden = !parts.every((_, i) => isOpen(parts.slice(0, i + 1).join("/")));
      });
    };
    const reveal = (path) => {
      if (isPage(path)) return;
      const parts = path.split("/").slice(0, -1);
      parts.forEach((_, i) => tree.querySelector(`[data-dir="${parts.slice(0, i + 1).join("/")}"]`)?.setAttribute("aria-expanded", "true"));
      syncTree();
    };

    // ---- outline ----
    const outline = $("[data-ide-outline]");
    const paintOutline = () => {
      if (!outline) return;
      const src = active && !isPage(active) ? sources[active] || "" : "";
      const syms = [];
      src.split("\n").forEach((line, i) => {
        const m = line.match(/^(?:export\s+)?(?:async\s+)?(function|const|type|interface)\s+([A-Za-z_$][\w$]*)/) || line.match(/^(#{1,3})\s+(.+)/) || line.match(/^\s{2}"([\w@/.-]+)":\s*[{\[]/);
        if (!m) return;
        const isMd = m[1] && m[1].startsWith("#");
        const kindIcon = isMd ? "ri-hashtag" : m[1] === "function" ? "ri-function-line" : m[1] === "type" || m[1] === "interface" ? "ri-shapes-line" : "ri-brackets-line";
        const label = m[2] || m[1];
        syms.push(`<li><button type="button" data-open="${active}" data-line="${i + 1}"><i class="${kindIcon}" aria-hidden="true"></i><span>${esc(label)}</span></button></li>`);
      });
      outline.innerHTML = syms.join("") || '<li class="is-empty"><span>No symbols in this file</span></li>';
    };

    // ---- tabs and history ----
    let active = tabs.querySelector(".is-active")?.dataset.tab || null;
    const scroll = {};
    let back = [];
    let fwd = [];
    const btnBack = $('[data-ide-act="back"]');
    const btnFwd = $('[data-ide-act="forward"]');
    const syncHistory = () => {
      if (btnBack) btnBack.disabled = !back.length;
      if (btnFwd) btnFwd.disabled = !fwd.length;
    };
    const tabFor = (path) => tabs.querySelector(`[data-tab="${path}"]`);
    const makeTab = (path) => {
      const node = nodeFor(path);
      const mod = node?.classList.contains("is-mod") && !node.classList.contains("is-clean") ? '<b aria-label="modified">M</b>' : "";
      const tab = document.createElement("div");
      tab.className = "ide-four__tab";
      tab.dataset.tab = path;
      tab.innerHTML = `<button type="button" class="ide-four__tab-open" aria-pressed="false">${iconFor(path)}${esc(nameFor(path))}${mod}</button><button type="button" class="ide-four__tab-x" aria-label="Close ${esc(nameFor(path))}"><i class="ri-close-line" aria-hidden="true"></i></button>`;
      const current = tabFor(active);
      if (current) current.after(tab);
      else tabs.appendChild(tab);
      return tab;
    };

    const setPos = (text) => {
      if (!pos) return;
      pos.hidden = !text;
      pos.textContent = text || "";
    };
    const show = (path, record = true) => {
      if (record && active && active !== path) {
        back.push(active);
        fwd = [];
      }
      if (active) scroll[active] = { top: view.scrollTop, left: view.scrollLeft };
      active = path;
      syncHistory();
      tabs.querySelectorAll(".ide-four__tab").forEach((t) => {
        const on = t.dataset.tab === path;
        t.classList.toggle("is-active", on);
        t.querySelector(".ide-four__tab-open")?.setAttribute("aria-pressed", String(on));
        if (on) {
          // keep the active tab in view when the row overflows (scrolls the row, never the page)
          const l = t.offsetLeft;
          const r = l + t.offsetWidth;
          if (l < tabs.scrollLeft) tabs.scrollLeft = l;
          else if (r > tabs.scrollLeft + tabs.clientWidth) tabs.scrollLeft = r - tabs.clientWidth;
        }
      });
      $$("[data-ide-tree] [data-open], [data-ide-changes] [data-open]").forEach((b) => (b.dataset.open === path ? b.setAttribute("aria-current", "true") : b.removeAttribute("aria-current")));
      paintOutline();
      syncContext();

      if (!path) {
        view.hidden = true;
        if (empty) empty.hidden = false;
        if (title) title.textContent = "checkout-web";
        if (crumb) crumb.innerHTML = "";
        setPos("");
        if (lang) lang.hidden = true;
        return;
      }
      const pane = paneFor(path);
      view.querySelectorAll("[data-pane]").forEach((p) => (p.hidden = p !== pane));
      view.hidden = false;
      if (empty) empty.hidden = true;
      view.setAttribute("aria-label", nameFor(path));
      const saved = scroll[path] || { top: 0, left: 0 };
      view.scrollTop = saved.top;
      view.scrollLeft = saved.left;
      if (title) title.textContent = nameFor(path);
      if (crumb) {
        if (isPage(path)) crumb.innerHTML = `${iconFor(path)}<span>${esc(path === "vocalis://settings" ? "Settings" : "Pull request #482")}</span>`;
        else {
          const dirs = path.split("/").slice(0, -1).map((d) => `<span>${esc(d)}</span><i class="ri-arrow-right-s-line"></i>`);
          const sym = path === "src/cart/tax.ts" ? '<i class="ri-arrow-right-s-line"></i><span class="ide-four__sym">ƒ</span><span>taxFor</span>' : "";
          crumb.innerHTML = `${dirs.join("")}${iconFor(path)}<span>${esc(base(path))}</span>${sym}`;
        }
      }
      setPos(isPage(path) ? "" : path === "src/cart/tax.ts" ? "Ln 9, Col 41" : "Ln 1, Col 1");
      if (lang) {
        lang.hidden = isPage(path);
        const k = kind(path);
        lang.innerHTML = k === "json" ? '<i class="ri-braces-line" aria-hidden="true"></i>JSON' : k === "md" ? '<i class="ri-markdown-line" aria-hidden="true"></i>Markdown' : '<i class="ri-braces-line" aria-hidden="true"></i>TypeScript';
      }
    };

    // jump to a line: scroll it into the middle third of the editor and mark it
    const goLine = (line, col = 1) => {
      const pane = view.querySelector(`[data-pane="${active}"]`);
      if (!pane || !line) return;
      const rows = [...pane.children].filter((li) => !li.classList.contains("is-del"));
      const li = rows[line - 1];
      if (!li) return;
      pane.querySelectorAll(".is-hit").forEach((x) => x.classList.remove("is-hit"));
      li.classList.add("is-hit");
      view.scrollTop = Math.max(0, li.offsetTop - view.clientHeight / 3);
      setPos(`Ln ${line}, Col ${col}`);
    };

    const open = (path, line, col) => {
      if (!path) return;
      if (!isPage(path) && !(path in sources)) return;
      if (!tabFor(path)) makeTab(path);
      reveal(path);
      show(path);
      if (line) goLine(line, col);
    };
    const close = (path) => {
      const tab = tabFor(path);
      if (!tab) return;
      const next = tab.nextElementSibling || tab.previousElementSibling;
      tab.remove();
      back = back.filter((p) => p !== path);
      fwd = fwd.filter((p) => p !== path);
      if (path === active) show(next ? next.dataset.tab : null, false);
      syncHistory();
    };
    const go = (dir) => {
      const from = dir < 0 ? back : fwd;
      const to = dir < 0 ? fwd : back;
      const path = from.pop();
      if (!path) return;
      if (active) to.push(active);
      if (!tabFor(path)) makeTab(path);
      reveal(path);
      show(path, false);
    };

    // ---- layout toggles ----
    const toggleLayout = (cls, btn) => {
      const off = body.classList.toggle(cls);
      btn?.setAttribute("aria-pressed", String(!off));
    };

    // ---- sidebar panels ----
    const panelBtns = $$("[data-ide-panel-btn]");
    const showPanel = (name) => {
      $$("[data-panel]").forEach((p) => (p.hidden = p.dataset.panel !== name));
      panelBtns.forEach((b) => {
        if (!b.classList.contains("ide-four__act")) return;
        const on = b.dataset.idePanelBtn === name;
        b.classList.toggle("is-active", on);
        b.setAttribute("aria-pressed", String(on));
      });
      body.classList.remove("is-no-side");
      $('[data-ide-act="side"]')?.setAttribute("aria-pressed", "true");
      if (name === "search") setTimeout(() => $("[data-ide-search]")?.focus({ preventScroll: true }), 0);
    };

    // search every file; results grouped by file, click opens at the line
    const searchInput = $("[data-ide-search]");
    const results = $("[data-ide-results]");
    const searchSum = $("[data-ide-search-sum]");
    const searchHint = searchSum?.innerHTML;
    const runSearch = () => {
      if (!searchInput || !results) return;
      const q = searchInput.value.trim();
      if (!q) {
        results.innerHTML = "";
        if (searchSum) searchSum.innerHTML = searchHint;
        return;
      }
      const needle = q.toLowerCase();
      let total = 0;
      let fileCount = 0;
      const html = files
        .map((path) => {
          const hits = [];
          (sources[path] || "").split("\n").forEach((line, i) => {
            const at = line.toLowerCase().indexOf(needle);
            if (at < 0) return;
            const start = Math.max(0, at - 18);
            const pre = (start ? "…" : "") + line.slice(start, at).replace(/^\s+/, "");
            hits.push(`<li><button type="button" data-open="${path}" data-line="${i + 1}" data-col="${at + 1}">${esc(pre)}<mark>${esc(line.substr(at, q.length))}</mark>${esc(line.slice(at + q.length, at + q.length + 40))}</button></li>`);
          });
          if (!hits.length) return "";
          total += hits.length;
          fileCount += 1;
          const dir = path.split("/").slice(0, -1).join("/");
          return `<div class="ide-four__hitgroup"><p>${iconFor(path)}<b>${esc(base(path))}</b><span>${esc(dir)}</span><em>${hits.length}</em></p><ul>${hits.slice(0, 12).join("")}</ul></div>`;
        })
        .join("");
      results.innerHTML = html;
      if (searchSum) searchSum.textContent = total ? `${total} result${total > 1 ? "s" : ""} in ${fileCount} file${fileCount > 1 ? "s" : ""}` : `No results for “${q}”`;
    };
    searchInput?.addEventListener("input", runSearch);

    // extensions: filter and install
    const extInput = $("[data-ide-ext-search]");
    extInput?.addEventListener("input", () => {
      const q = extInput.value.trim().toLowerCase();
      let shown = 0;
      $$("[data-ide-exts] li").forEach((li) => {
        const on = !q || li.textContent.toLowerCase().includes(q);
        li.hidden = !on;
        if (on) shown++;
      });
      const none = $("[data-ide-ext-none]");
      if (none) none.hidden = shown > 0;
    });
    const toggleExt = (btn) => {
      if (btn.classList.contains("is-busy")) return;
      if (btn.getAttribute("aria-pressed") === "true") {
        btn.setAttribute("aria-pressed", "false");
        btn.classList.remove("is-on");
        btn.textContent = "Install";
        return;
      }
      btn.classList.add("is-busy");
      btn.textContent = "Installing…";
      setTimeout(() => {
        btn.classList.remove("is-busy");
        btn.classList.add("is-on");
        btn.setAttribute("aria-pressed", "true");
        btn.textContent = "Installed";
      }, 900);
    };

    // source control: commit, then sync
    const commitBtn = $("[data-ide-commit]");
    const commitMsg = $("[data-ide-commit-msg]");
    let scmState = "changes";
    const doCommit = () => {
      if (!commitBtn) return;
      const label = commitBtn.querySelector("span");
      const note = $("[data-ide-scm-note]");
      if (scmState === "changes") {
        if (!commitMsg?.value.trim()) {
          commitMsg?.focus();
          return;
        }
        scmState = "ahead";
        $$("[data-ide-changes] li").forEach((li) => (li.hidden = true));
        const count = $("[data-ide-change-count]");
        if (count) count.textContent = "0";
        const badge = $("[data-ide-scm-badge]");
        if (badge) badge.hidden = true;
        $$("[data-ide-tree] .is-mod, [data-ide-tree] .has-mod").forEach((n) => n.classList.add("is-clean"));
        tabs.querySelectorAll(".ide-four__tab-open b").forEach((b) => b.remove());
        if (note) {
          note.hidden = false;
          note.textContent = `Committed 3f9c2e1 “${commitMsg.value.trim()}”`;
        }
        if (label) label.textContent = "Sync Changes 1↑";
        commitBtn.querySelector("i").className = "ri-refresh-line";
        if (commitMsg) commitMsg.value = "";
      } else if (scmState === "ahead") {
        scmState = "synced";
        commitBtn.disabled = true;
        if (label) label.textContent = "Synced";
        commitBtn.querySelector("i").className = "ri-check-line";
        const sync = $("[data-ide-sync]");
        if (sync) sync.innerHTML = '<i class="ri-refresh-line" aria-hidden="true"></i>0↓ 0↑';
        if (note) note.textContent = "Pushed fix/eu-tax-rounding to origin. Pull request #482 is up to date.";
      }
    };

    // testing: run all
    let running = false;
    const runTests = () => {
      if (running) return;
      running = true;
      const sum = $("[data-ide-test-sum]");
      const icons = $$("[data-ide-tests] i");
      icons.forEach((i) => (i.className = "ri-loader-4-line is-spin"));
      if (sum) sum.textContent = "Running 148 tests…";
      icons.forEach((icon, k) =>
        setTimeout(() => (icon.className = "ri-checkbox-circle-fill"), 350 + k * 220)
      );
      setTimeout(() => {
        running = false;
        if (sum) sum.textContent = "148 passed · 0 failed · 3.9 s";
      }, 400 + icons.length * 220);
    };

    // settings page: live font size, wrap, line numbers, model; search filters rows
    app.addEventListener("change", (e) => {
      const el = e.target.closest("[data-ide-set]");
      if (!el) return;
      const key = el.dataset.ideSet;
      if (key === "font") app.style.setProperty("--code-size", `${el.value}px`);
      if (key === "wrap") body.classList.toggle("is-wrap", el.checked);
      if (key === "lines") body.classList.toggle("is-no-lines", !el.checked);
      if (key === "model") pickValue("model", el.value);
    });
    app.addEventListener("input", (e) => {
      const el = e.target.closest("[data-ide-set-search]");
      if (!el) return;
      const q = el.value.trim().toLowerCase();
      const page = el.closest(".ide-settings");
      let shown = 0;
      page.querySelectorAll(".ide-settings__row").forEach((row) => {
        const on = !q || (row.dataset.key + " " + row.textContent).toLowerCase().includes(q);
        row.hidden = !on;
        if (on) shown++;
      });
      const none = page.querySelector("[data-ide-set-none]");
      if (none) none.hidden = shown > 0;
    });

    // pull request: approve, then merge
    const prAction = (btn) => {
      const page = btn.closest(".ide-pr");
      const state = page.querySelector("[data-ide-pr-state]");
      if (btn.matches("[data-ide-pr-approve]")) {
        btn.disabled = true;
        btn.innerHTML = '<i class="ri-check-line" aria-hidden="true"></i>Approved';
        page.querySelector("[data-ide-pr-merge]").disabled = false;
        if (state) state.innerHTML = '<i class="ri-checkbox-circle-line" aria-hidden="true"></i>Approved';
      } else {
        btn.disabled = true;
        btn.innerHTML = '<i class="ri-git-merge-line" aria-hidden="true"></i>Merged';
        if (state) {
          state.classList.add("is-merged");
          state.innerHTML = '<i class="ri-git-merge-line" aria-hidden="true"></i>Merged';
        }
        const card = $('[data-thread="eu"] .ide-four__pr');
        if (card) {
          card.classList.add("is-merged");
          card.querySelector("i").className = "ri-git-merge-line";
          const sub = card.querySelector("p span");
          if (sub) sub.textContent = "#482 · merged into main";
          const view482 = card.querySelector(".ide-four__pr-btn");
          if (view482) view482.textContent = "View";
        }
        addNote("ri-git-merge-line", "Pull request #482 was merged into main");
      }
    };

    // ---- menus ----
    let openMenu = null;
    const closeMenu = () => {
      if (!openMenu) return;
      openMenu.pop.hidden = true;
      openMenu.btn.setAttribute("aria-expanded", "false");
      openMenu = null;
    };
    const toggleMenu = (btn) => {
      const pop = $(`[data-ide-pop="${btn.dataset.ideMenu}"]`);
      if (!pop) return;
      const same = openMenu && openMenu.pop === pop;
      closeMenu();
      if (same) return;
      if (btn.dataset.ideMenu === "context") fillContext();
      if (btn.dataset.ideMenu === "notes") btn.classList.remove("has-dot");
      pop.hidden = false;
      // place it next to its button, inside the window
      const w = win.getBoundingClientRect();
      const b = btn.getBoundingClientRect();
      const p = pop.getBoundingClientRect();
      const inActivity = !!btn.closest(".ide-four__activity");
      let left = inActivity ? b.right - w.left + 6 : b.left - w.left;
      let top = inActivity ? b.bottom - w.top - p.height : b.bottom - w.top + 6;
      if (btn.closest(".ide-four__status, .ide-four__composer")) top = b.top - w.top - p.height - 6;
      left = Math.min(Math.max(8, left), w.width - p.width - 8);
      top = Math.min(Math.max(8, top), w.height - p.height - 8);
      pop.style.left = `${left}px`;
      pop.style.top = `${top}px`;
      btn.setAttribute("aria-expanded", "true");
      openMenu = { pop, btn };
      pop.querySelector("button, input")?.focus({ preventScroll: true });
    };

    const pickValue = (kindName, value) => {
      const label = $(`[data-ide-${kindName}]`);
      if (label) label.textContent = value;
      $$(`[data-ide-pick="${kindName}"]`).forEach((b) => b.setAttribute("aria-checked", String(b.dataset.value === value)));
      if (kindName === "mode") {
        const icon = { Agent: "ri-infinity-line", Plan: "ri-list-check-2", Ask: "ri-question-answer-line" }[value];
        const i = label?.previousElementSibling;
        if (i && icon) i.className = icon;
      }
    };

    // notifications
    const notes = $("[data-ide-notes]");
    const bell = $('[data-ide-menu="notes"]');
    const addNote = (icon, text) => {
      if (!notes) return;
      const p = document.createElement("p");
      p.className = "ide-four__note";
      p.innerHTML = `<i class="${icon}" aria-hidden="true"></i><span>${esc(text)}</span>`;
      notes.prepend(p);
      bell?.classList.add("has-dot");
    };

    // account
    let signedIn = true;
    const toggleSign = () => {
      signedIn = !signedIn;
      const name = $("[data-ide-account-name]");
      const sub = $("[data-ide-account-sub]");
      const item = $('[data-ide-cmd="sign"]');
      if (name) name.textContent = signedIn ? "Hanna Berg" : "Not signed in";
      if (sub) sub.textContent = signedIn ? "GitHub · Team plan" : "Sign in to sync settings";
      if (item) item.textContent = signedIn ? "Sign out" : "Sign in with GitHub";
      $('[data-ide-pop="account"] .ide-four__pop-head img')?.toggleAttribute("hidden", !signedIn);
      $('[data-ide-menu="account"]')?.classList.toggle("is-signed-out", !signedIn);
    };

    // ---- agent: threads, composer, context ----
    const chat = $("[data-ide-chat]");
    const threadTitle = $("[data-ide-thread-title]");
    const historyPop = $('[data-ide-pop="history"]');
    const showThread = (id) => {
      let target = $(`[data-thread="${id}"]`);
      if (!target) return;
      $$("[data-thread]").forEach((t) => (t.hidden = t !== target));
      if (threadTitle) threadTitle.textContent = id === "eu" ? "EU tax over €1,000" : target.dataset.title || "Thread";
      $$("[data-ide-thread]").forEach((b) => (b.dataset.ideThread === id ? b.setAttribute("aria-current", "true") : b.removeAttribute("aria-current")));
      if (chat) chat.scrollTop = id === "eu" ? 0 : chat.scrollHeight;
    };
    let newCount = 0;
    const newThread = () => {
      const blank = $('[data-thread="new"]');
      if (!blank) return;
      // the blank thread is reused until something is asked in it
      if (blank.querySelector(".ide-four__ask")) {
        newCount += 1;
        const done = blank;
        done.dataset.thread = `new-${newCount}`;
        const item = historyPop?.querySelector('[data-ide-thread="new"]');
        if (item) item.dataset.ideThread = `new-${newCount}`;
        const fresh = document.createElement("div");
        fresh.className = "ide-four__thread-body";
        fresh.dataset.thread = "new";
        fresh.dataset.title = "New thread";
        fresh.innerHTML = '<p class="ide-four__new"><i class="ri-sparkling-2-line" aria-hidden="true"></i>Ask for a change in checkout-web. The agent reads the code, plans, and waits for your go before it edits.</p>';
        done.after(fresh);
      }
      showThread("new");
      $("[data-ide-prompt]")?.focus({ preventScroll: true });
    };

    const prompt = $("[data-ide-prompt]");
    const composer = $("[data-ide-composer]");
    const send = () => {
      const text = prompt?.value.trim();
      if (!text || !chat) return;
      let thread = $$("[data-thread]").find((t) => !t.hidden);
      if (!thread) return;
      if (thread.dataset.thread === "new") {
        thread.querySelector(".ide-four__new")?.remove();
        const label = text.length > 34 ? `${text.slice(0, 32)}…` : text;
        thread.dataset.title = label;
        if (threadTitle) threadTitle.textContent = label;
        if (historyPop && !historyPop.querySelector('[data-ide-thread="new"]')) {
          const item = document.createElement("button");
          item.type = "button";
          item.setAttribute("role", "menuitem");
          item.dataset.ideThread = "new";
          item.innerHTML = `${esc(label)}<em>now</em>`;
          historyPop.querySelector(".ide-four__pop-label").after(item);
        }
        // the history item follows the thread when a newer one takes the "new" slot
      }
      const ask = document.createElement("div");
      ask.className = "ide-four__ask";
      ask.innerHTML = `<p class="ide-four__who"><img src="assets/images/home4/h4-person-hanna.jpg" alt="" width="40" height="40" /><b>Hanna</b><span>now</span></p><p>${esc(text)}</p>`;
      thread.appendChild(ask);
      const ctx = $$("[data-ide-ctx-file]").map((c) => base(c.dataset.ideCtxFile));
      const mode = $("[data-ide-mode]")?.textContent || "Agent";
      const reply = document.createElement("p");
      reply.className = "ide-four__reply is-thinking";
      reply.innerHTML = '<span class="ide-four__dots" aria-label="Thinking"><i></i><i></i><i></i></span>';
      thread.appendChild(reply);
      prompt.value = "";
      chat.scrollTop = chat.scrollHeight;
      setTimeout(() => {
        reply.classList.remove("is-thinking");
        const where = ctx.length ? ` starting from <code>${esc(ctx.join("</code>, <code>"))}</code>` : "";
        reply.innerHTML =
          mode === "Ask"
            ? `This is a preview, so I can't read the repository here. In the app I would answer from the code${where}.`
            : `This is a preview, so nothing runs here. In the app I would ${mode === "Plan" ? "write a plan" : "plan the change, edit the files and run your tests"}${where}, then wait for your go.`;
        chat.scrollTop = chat.scrollHeight;
      }, reduceMotion ? 0 : 900);
    };
    composer?.addEventListener("submit", (e) => {
      e.preventDefault();
      send();
    });
    prompt?.addEventListener("keydown", (e) => {
      if (e.key === "Enter" && !e.shiftKey && !e.isComposing) {
        e.preventDefault();
        send();
      }
    });

    const ctxBox = $("[data-ide-ctx]");
    const addBtn = $('[data-ide-menu="context"]');
    const chipFor = (path) => {
      const chip = document.createElement("button");
      chip.type = "button";
      chip.className = "ide-four__chip";
      chip.dataset.ideCtxFile = path;
      chip.setAttribute("aria-label", `Remove ${base(path)} from context`);
      chip.innerHTML = `${iconFor(path)}${esc(base(path))}<i class="ri-close-line" aria-hidden="true"></i>`;
      return chip;
    };
    // the first chip follows the open file, as in the app; added chips stay
    const syncContext = () => {
      if (!ctxBox || !addBtn) return;
      const auto = ctxBox.querySelector("[data-ide-ctx-auto]") || ctxBox.querySelector("[data-ide-ctx-file]");
      if (auto && !auto.hasAttribute("data-ide-ctx-auto")) auto.setAttribute("data-ide-ctx-auto", "");
      if (!active || isPage(active)) {
        auto?.remove();
        return;
      }
      if (ctxBox.querySelector(`[data-ide-ctx-file="${active}"]:not([data-ide-ctx-auto])`)) {
        auto?.remove();
        return;
      }
      const chip = chipFor(active);
      chip.setAttribute("data-ide-ctx-auto", "");
      if (auto) auto.replaceWith(chip);
      else ctxBox.insertBefore(chip, addBtn);
    };
    const fillContext = () => {
      const list = $("[data-ide-ctx-list]");
      if (!list) return;
      list.innerHTML = files
        .map((path) => {
          const on = !!ctxBox?.querySelector(`[data-ide-ctx-file="${path}"]`);
          return `<button type="button" role="menuitemcheckbox" aria-checked="${on}" data-ide-ctx-add="${path}">${iconFor(path)}<span>${esc(base(path))}</span><em>${esc(path.split("/").slice(0, -1).join("/"))}</em></button>`;
        })
        .join("");
    };

    // ---- command palette ----
    const palette = $("[data-ide-palette]");
    const pInput = $("[data-ide-palette-input]");
    const pList = $("[data-ide-palette-list]");
    const commands = [
      ["Toggle sidebar", () => toggleLayout("is-no-side", $('[data-ide-act="side"]'))],
      ["Toggle agent panel", () => toggleLayout("is-no-agent", $('[data-ide-act="agent"]'))],
      ["Open settings", () => open("vocalis://settings")],
      ["Open pull request #482", () => open("vocalis://pr/482")],
      ["Run all tests", () => (showPanel("tests"), runTests())],
      ["Search in files", () => showPanel("search")],
      ["New agent thread", () => newThread()],
      ["Close all editors", () => [...tabs.children].forEach((t) => close(t.dataset.tab))],
    ];
    let pItems = [];
    let pIndex = 0;
    const paintPalette = () => {
      const q = pInput.value.trim();
      const cmdMode = q.startsWith(">");
      const needle = (cmdMode ? q.slice(1) : q).trim().toLowerCase();
      pItems = cmdMode
        ? commands.filter(([name]) => name.toLowerCase().includes(needle)).map(([name, fn]) => ({ label: name, icon: '<i class="ri-terminal-box-line fi-page" aria-hidden="true"></i>', run: fn }))
        : files
            .filter((p) => p.toLowerCase().includes(needle))
            .map((p) => ({ label: base(p), sub: p.split("/").slice(0, -1).join("/"), icon: iconFor(p), run: () => open(p) }));
      pIndex = 0;
      pList.innerHTML =
        pItems.map((it, i) => `<li role="option" aria-selected="${i === 0}" data-i="${i}">${it.icon}<span>${esc(it.label)}</span>${it.sub ? `<em>${esc(it.sub)}</em>` : ""}</li>`).join("") ||
        '<li class="is-empty">No matching results</li>';
    };
    const movePalette = (d) => {
      if (!pItems.length) return;
      pIndex = (pIndex + d + pItems.length) % pItems.length;
      pList.querySelectorAll("[data-i]").forEach((li) => li.setAttribute("aria-selected", String(+li.dataset.i === pIndex)));
      pList.querySelector(`[data-i="${pIndex}"]`)?.scrollIntoView({ block: "nearest" });
    };
    const openPalette = (prefix = "") => {
      if (!palette || !pInput) return;
      closeMenu();
      palette.hidden = false;
      pInput.value = prefix;
      paintPalette();
      pInput.focus({ preventScroll: true });
    };
    const closePalette = () => {
      if (palette) palette.hidden = true;
    };
    const runPalette = (i) => {
      const it = pItems[i];
      closePalette();
      it?.run();
    };
    pInput?.addEventListener("input", paintPalette);
    pInput?.addEventListener("keydown", (e) => {
      if (e.key === "ArrowDown") (e.preventDefault(), movePalette(1));
      else if (e.key === "ArrowUp") (e.preventDefault(), movePalette(-1));
      else if (e.key === "Enter") (e.preventDefault(), runPalette(pIndex));
    });
    pList?.addEventListener("click", (e) => {
      const li = e.target.closest("[data-i]");
      if (li) runPalette(+li.dataset.i);
    });
    palette?.addEventListener("click", (e) => {
      if (e.target === palette) closePalette();
    });

    // ---- one click handler for the window ----
    app.addEventListener("click", (e) => {
      const t = e.target;
      const menuBtn = t.closest("[data-ide-menu]");
      if (menuBtn) return toggleMenu(menuBtn);
      if (openMenu && !t.closest("[data-ide-pop]")) closeMenu();

      const dir = t.closest("[data-dir]");
      if (dir) {
        dir.setAttribute("aria-expanded", String(dir.getAttribute("aria-expanded") !== "true"));
        return syncTree();
      }
      const ctxAdd = t.closest("[data-ide-ctx-add]");
      if (ctxAdd) {
        const path = ctxAdd.dataset.ideCtxAdd;
        const existing = ctxBox?.querySelector(`[data-ide-ctx-file="${path}"]`);
        if (existing) existing.remove();
        else ctxBox?.insertBefore(chipFor(path), addBtn);
        return fillContext();
      }
      const chip = t.closest("[data-ide-ctx-file]");
      if (chip) return chip.remove();
      const file = t.closest("[data-open]");
      if (file) {
        open(file.dataset.open, parseInt(file.dataset.line || "0", 10), parseInt(file.dataset.col || "1", 10));
        return;
      }
      const tab = t.closest(".ide-four__tab");
      if (tab) return t.closest(".ide-four__tab-x") ? close(tab.dataset.tab) : show(tab.dataset.tab);
      const panelBtn = t.closest("[data-ide-panel-btn]");
      if (panelBtn) {
        const name = panelBtn.dataset.idePanelBtn;
        const current = $(`.ide-four__act[data-ide-panel-btn="${name}"]`);
        // a second click on the active view hides the sidebar, as in the app
        if (panelBtn.classList.contains("ide-four__act") && current?.classList.contains("is-active") && !body.classList.contains("is-no-side")) {
          return toggleLayout("is-no-side", $('[data-ide-act="side"]'));
        }
        return showPanel(name);
      }
      const fold = t.closest("[data-ide-fold]");
      if (fold) {
        const openNow = fold.getAttribute("aria-expanded") !== "true";
        fold.setAttribute("aria-expanded", String(openNow));
        const list = fold.nextElementSibling;
        if (list) list.hidden = !openNow;
        return;
      }
      const tryBtn = t.closest("[data-ide-try]");
      if (tryBtn && searchInput) {
        searchInput.value = tryBtn.dataset.ideTry;
        return runSearch();
      }
      const ext = t.closest("[data-ide-ext]");
      if (ext) return toggleExt(ext);
      if (t.closest("[data-ide-commit]")) return doCommit();
      if (t.closest("[data-ide-run-tests]")) return runTests();
      const prBtn = t.closest("[data-ide-pr-approve], [data-ide-pr-merge]");
      if (prBtn) return prAction(prBtn);
      const pick = t.closest("[data-ide-pick]");
      if (pick) {
        pickValue(pick.dataset.idePick, pick.dataset.value);
        return closeMenu();
      }
      const thread = t.closest("[data-ide-thread]");
      if (thread) {
        showThread(thread.dataset.ideThread);
        return closeMenu();
      }
      const cmd = t.closest("[data-ide-cmd]");
      if (cmd) {
        const c = cmd.dataset.ideCmd;
        closeMenu();
        if (c === "palette") return openPalette(">");
        if (c === "settings") return open("vocalis://settings");
        if (c === "ext") return showPanel("ext");
        if (c === "updates") return addNote("ri-download-cloud-2-line", "Vocalis Code 1.42.0 is the latest version");
        if (c === "sign") return toggleSign();
        if (c === "sync") {
          const l = $("[data-ide-sync-label]");
          if (l) l.textContent = l.textContent.endsWith("On") ? "Settings Sync is Off" : "Settings Sync is On";
        }
        return;
      }
      const act = t.closest("[data-ide-act]");
      if (!act) return;
      const a = act.dataset.ideAct;
      if (a === "side") toggleLayout("is-no-side", act);
      else if (a === "agent") toggleLayout("is-no-agent", act);
      else if (a === "back") go(-1);
      else if (a === "forward") go(1);
      else if (a === "pr") open("vocalis://pr/482");
      else if (a === "palette") openPalette();
      else if (a === "new-thread") newThread();
      else if (a === "collapse") {
        tree.querySelectorAll("[data-dir]").forEach((d) => d.setAttribute("aria-expanded", "false"));
        syncTree();
      } else if (a === "clear-search" && searchInput) {
        searchInput.value = "";
        runSearch();
      }
    });
    // middle click closes a tab
    tabs.addEventListener("auxclick", (e) => {
      const tab = e.target.closest(".ide-four__tab");
      if (tab && e.button === 1) {
        e.preventDefault();
        close(tab.dataset.tab);
      }
    });
    // keys while focus is inside the window: Esc closes, ⌘P / Ctrl+P opens the palette
    app.addEventListener("keydown", (e) => {
      if (e.key === "Escape") {
        if (palette && !palette.hidden) {
          closePalette();
          $('[data-ide-act="palette"]')?.focus({ preventScroll: true });
        } else if (openMenu) {
          const btn = openMenu.btn;
          closeMenu();
          btn.focus({ preventScroll: true });
        }
        return;
      }
      if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === "p") {
        e.preventDefault();
        openPalette(e.shiftKey ? ">" : "");
      }
    });
    document.addEventListener("click", (e) => {
      if (openMenu && !app.contains(e.target)) closeMenu();
    });

    syncTree();
    syncHistory();
    paintOutline();
    syncContext();
  };
  initIdeApp();

  // =============================================
  //  [65] initAddons (ai-coding pricing: add-ons)
  //  [data-addons] holds the token pack radios (data-price, data-tasks) and [data-stepper]
  //  (data-min, data-max, data-unit = price per step). Picking a pack updates the monthly price,
  //  the tasks it covers and the gauge; the stepper updates its own total. Works without motion.
  // =============================================
  const initAddons = () => {
    document.querySelectorAll("[data-addons]").forEach((root) => {
      const price = root.querySelector("[data-pack-price]");
      const tasks = root.querySelector("[data-pack-tasks]");
      const gauge = root.querySelector("[data-pack-gauge]");
      const radios = [...root.querySelectorAll('input[name="tokenPack"]')];
      const maxTasks = Math.max(...radios.map((r) => parseFloat(r.dataset.tasks) || 0), 1);
      const money = (n) => "$" + Number(n).toLocaleString("en-US");
      const paintPack = () => {
        const r = radios.find((x) => x.checked);
        if (!r) return;
        if (price) price.textContent = money(r.dataset.price);
        if (tasks) tasks.textContent = Number(r.dataset.tasks).toLocaleString("en-US");
        if (gauge) gauge.style.setProperty("--g", (parseFloat(r.dataset.tasks) / maxTasks).toFixed(3));
      };
      radios.forEach((r) => r.addEventListener("change", paintPack));
      paintPack();

      root.querySelectorAll("[data-stepper]").forEach((st) => {
        const out = st.querySelector("[data-step-value]");
        const total = st.closest(".addon-four")?.querySelector("[data-step-total]");
        const min = parseInt(st.dataset.min || "0", 10);
        const max = parseInt(st.dataset.max || "99", 10);
        const unit = parseFloat(st.dataset.unit || "0");
        let n = parseInt(out?.textContent || "0", 10);
        const paint = () => {
          if (out) out.textContent = String(n);
          if (total) total.textContent = money(n * unit);
          st.querySelector('[data-step="-1"]').disabled = n <= min;
          st.querySelector('[data-step="1"]').disabled = n >= max;
        };
        st.addEventListener("click", (e) => {
          const b = e.target.closest("[data-step]");
          if (!b) return;
          n = Math.min(max, Math.max(min, n + parseInt(b.dataset.step, 10)));
          paint();
        });
        paint();
      });
    });
  };
  initAddons();

  // =============================================
  //  [66] initRunStory (ai-coding features: one ticket in five windows)
  //  [data-run-story] holds [data-run-link] items (the sticky list, desktop only) and
  //  [data-run-frame] plates. The frame crossing the middle of the screen becomes the active
  //  step: .is-active on its link and frame, .is-past on earlier links, --run-p (0 → 1) for
  //  the rail. Links scroll through the shared anchor handler above.
  // =============================================
  const initRunStory = () => {
    document.querySelectorAll("[data-run-story]").forEach((story) => {
      const links = [...story.querySelectorAll("[data-run-link]")];
      const frames = [...story.querySelectorAll("[data-run-frame]")];
      if (!frames.length) return;
      const last = Math.max(frames.length - 1, 1);
      const setStep = (index) => {
        links.forEach((link, k) => {
          link.classList.toggle("is-active", k === index);
          link.classList.toggle("is-past", k < index);
          if (k === index) link.setAttribute("aria-current", "step");
          else link.removeAttribute("aria-current");
        });
        frames.forEach((frame, k) => frame.classList.toggle("is-active", k === index));
        story.style.setProperty("--run-p", (index / last).toFixed(3));
      };
      setStep(0);
      links.forEach((link, k) => link.addEventListener("click", () => setStep(k)));
      if (!("IntersectionObserver" in window)) {
        frames.forEach((frame) => frame.classList.add("is-active"));
        return;
      }
      const watch = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) setStep(frames.indexOf(entry.target));
          });
        },
        { rootMargin: "-45% 0px -50% 0px" }
      );
      frames.forEach((frame) => watch.observe(frame));
    });
  };
  initRunStory();

  // =============================================
  //  [67] initDocs (ai-coding docs: sidebar filter, section in view, code tabs, feedback)
  //  [data-docs]          the page; [data-docs-side] sidebar ([data-docs-toggle] opens it
  //                       below lg), [data-docs-filter] hides links that do not match ("/"
  //                       focuses it, Esc clears it), [data-docs-toc] "On this page".
  //  The heading nearest the top of the screen marks its link in both navs (.is-active) and
  //  names itself in the toggle ([data-docs-current]).
  //  [data-doc-tabs]      role="tab" buttons show their role="tabpanel"; arrow keys move.
  //  [data-docs-vote]     yes / no, answered in [data-docs-thanks].
  // =============================================
  const initDocs = () => {
    const docs = document.querySelector("[data-docs]");

    document.querySelectorAll("[data-doc-tabs]").forEach((box) => {
      const tabs = [...box.querySelectorAll('[role="tab"]')];
      const select = (tab, focus) => {
        tabs.forEach((t) => {
          const on = t === tab;
          t.setAttribute("aria-selected", on ? "true" : "false");
          t.tabIndex = on ? 0 : -1;
          const pane = document.getElementById(t.getAttribute("aria-controls"));
          if (pane) pane.hidden = !on;
        });
        if (focus) tab.focus();
      };
      tabs.forEach((tab, i) => {
        tab.addEventListener("click", () => select(tab));
        tab.addEventListener("keydown", (e) => {
          const step = { ArrowRight: 1, ArrowLeft: -1 }[e.key];
          if (step) {
            e.preventDefault();
            select(tabs[(i + step + tabs.length) % tabs.length], true);
          } else if (e.key === "Home" || e.key === "End") {
            e.preventDefault();
            select(tabs[e.key === "Home" ? 0 : tabs.length - 1], true);
          }
        });
      });
    });

    if (!docs) return;
    const side = docs.querySelector("[data-docs-side]");
    const toggle = docs.querySelector("[data-docs-toggle]");
    const current = docs.querySelector("[data-docs-current]");
    const filter = docs.querySelector("[data-docs-filter]");
    const empty = docs.querySelector("[data-docs-empty]");
    const article = docs.querySelector("[data-docs-article]");
    const sideLinks = [...docs.querySelectorAll("[data-docs-link]")];
    const tocLinks = [...docs.querySelectorAll("[data-docs-toc] a[href^='#']")];

    const setOpen = (open) => {
      if (!side || !toggle) return;
      side.classList.toggle("is-open", open);
      toggle.setAttribute("aria-expanded", open ? "true" : "false");
    };
    toggle?.addEventListener("click", () => setOpen(!side.classList.contains("is-open")));
    // below lg the open menu pushes the article down: close it, then scroll again once the
    // article has moved back up (the shared anchor handler measured it with the menu open)
    side?.addEventListener("click", (e) => {
      const link = e.target.closest("a");
      if (!link || !toggle || getComputedStyle(toggle).display === "none") return;
      setOpen(false);
      const hash = link.getAttribute("href");
      const target = hash.startsWith("#") ? document.querySelector(hash) : null;
      if (!target) return;
      requestAnimationFrame(() => {
        if (lenis) lenis.scrollTo(target, { offset: -88, immediate: reduceMotion });
        else target.scrollIntoView({ behavior: reduceMotion ? "auto" : "smooth" });
      });
    });

    // sidebar filter
    const runFilter = () => {
      const q = filter.value.trim().toLowerCase();
      let shown = 0;
      side.querySelectorAll(".docs-four__group").forEach((group) => {
        const title = group.querySelector(".docs-four__group-title")?.textContent.toLowerCase() || "";
        let inGroup = 0;
        group.querySelectorAll("li").forEach((li) => {
          const hit = !q || li.textContent.toLowerCase().includes(q) || title.includes(q);
          li.hidden = !hit;
          if (hit) inGroup += 1;
        });
        group.hidden = inGroup === 0;
        shown += inGroup;
      });
      if (empty) empty.hidden = shown > 0;
    };
    if (filter && side) {
      filter.addEventListener("input", runFilter);
      filter.addEventListener("keydown", (e) => {
        if (e.key === "Escape") {
          filter.value = "";
          runFilter();
          filter.blur();
        }
      });
      document.addEventListener("keydown", (e) => {
        if (e.key !== "/" || e.ctrlKey || e.metaKey || e.altKey) return;
        const el = document.activeElement;
        if (el && (el.isContentEditable || /^(INPUT|TEXTAREA|SELECT)$/.test(el.tagName))) return;
        e.preventDefault();
        setOpen(true);
        filter.focus();
      });
    }

    // the section in view
    const heads = article ? [...article.querySelectorAll("h2[id], h3[id]")] : [];
    let activeId = "";
    const mark = (id) => {
      if (id === activeId) return;
      activeId = id;
      tocLinks.forEach((a) => a.classList.toggle("is-active", a.getAttribute("href") === `#${id}`));
      // the sidebar may not list an h3: fall back to the h2 above it
      let sideId = id;
      if (!sideLinks.some((a) => a.getAttribute("href") === `#${sideId}`)) {
        const at = heads.findIndex((h) => h.id === id);
        for (let k = at; k >= 0; k -= 1) {
          if (heads[k].tagName === "H2") {
            sideId = heads[k].id;
            break;
          }
        }
      }
      sideLinks.forEach((a) => {
        const on = a.getAttribute("href") === `#${sideId}`;
        a.classList.toggle("is-active", on);
        if (on) {
          a.setAttribute("aria-current", "location");
          if (current) current.textContent = a.textContent.trim();
        } else a.removeAttribute("aria-current");
      });
    };
    if (heads.length) {
      let queued = false;
      const spy = () => {
        queued = false;
        const line = Math.min(260, window.innerHeight * 0.35);
        let id = heads[0].id;
        heads.forEach((h) => {
          if (h.getBoundingClientRect().top <= line) id = h.id;
        });
        // at the very bottom the last heading may never reach the line
        if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 4) id = heads[heads.length - 1].id;
        mark(id);
      };
      window.addEventListener(
        "scroll",
        () => {
          if (!queued) {
            queued = true;
            requestAnimationFrame(spy);
          }
        },
        { passive: true }
      );
      spy();
    }

    // was this page helpful?
    const thanks = docs.querySelector("[data-docs-thanks]");
    const votes = [...docs.querySelectorAll("[data-docs-vote]")];
    votes.forEach((btn) =>
      btn.addEventListener("click", () => {
        votes.forEach((b) => b.setAttribute("aria-pressed", b === btn ? "true" : "false"));
        if (thanks)
          thanks.textContent =
            btn.dataset.docsVote === "yes"
              ? "Thanks. Glad it helped."
              : "Thanks. Tell us what was missing on Discord or through support, and we will fix the page.";
      })
    );
  };
  initDocs();

  // =============================================
  //  [41] initFlowLine (Home 04)
  //  [data-flow]: the line fills with the scroll (scrubbed both ways) and each step (.flow__step or
  //  [data-run-step]) lights when the fill reaches it. Without motion every step is lit.
  // =============================================
  const initFlowLine = () => {
    const flow = document.querySelector("[data-flow]");
    if (!flow) return;
    const fill = flow.querySelector("[data-flow-fill]");
    const steps = [...flow.querySelectorAll(".flow__step, [data-run-step]")];
    if (!hasGsap || reduceMotion || typeof ScrollTrigger === "undefined" || !fill) {
      steps.forEach((s) => s.classList.add("is-lit"));
      return;
    }
    const paint = (p) => {
      fill.style.setProperty("--fill", p.toFixed(3));
      steps.forEach((s, i) => s.classList.toggle("is-lit", p > i / steps.length));
    };
    paint(0);
    ScrollTrigger.create({
      trigger: flow,
      start: "top 78%",
      end: "top 28%",
      onUpdate: (self) => paint(self.progress),
    });
  };

  // =============================================
  //  [42] initPlayFour (Home 04)
  //  Small demos that play once when they come into view:
  //   [data-play-four="plan"]    approve is pressed, then the three steps tick done
  //   [data-play-four="review"]  the comment thread arrives, the suggestion is applied
  //   [data-play-four="queue"], [data-models]  progress and speed bars grow (CSS --grow 0 → 1)
  //   [data-tty-type]            the terminal prints line by line
  //  Reduced motion: each demo shows its resting state.
  // =============================================
  const initPlayFour = () => {
    if (!hasGsap || reduceMotion || typeof ScrollTrigger === "undefined") return;
    const once = (el, fn, start = "top 75%") => ScrollTrigger.create({ trigger: el, start, once: true, onEnter: fn });

    document.querySelectorAll('[data-play-four="plan"]').forEach((card) => {
      const items = card.querySelectorAll(".plan-card__steps li");
      const btn = card.querySelector("[data-plan-approve]");
      once(card, () => {
        const tl = gsap.timeline({ delay: 0.3 });
        if (btn) {
          tl.add(() => btn.classList.add("is-pressed"))
            .add(() => {
              btn.classList.remove("is-pressed");
              btn.textContent = "Running";
            }, "+=0.18");
        }
        items.forEach((li) => tl.add(() => li.classList.add("is-done"), "+=0.55"));
        if (btn) tl.add(() => (btn.textContent = "Done · 50 of 50 green"), "+=0.4");
      });
    });

    document.querySelectorAll('[data-play-four="review"]').forEach((card) => {
      const thread = card.querySelector(".review-card__thread");
      const btn = card.querySelector("[data-review-apply]");
      if (!thread) return;
      gsap.set(thread, { autoAlpha: 0, y: 12 });
      once(card, () => {
        const tl = gsap.timeline({ delay: 0.4 });
        tl.to(thread, { autoAlpha: 1, y: 0, duration: 0.6, ease: EASE });
        if (btn) {
          tl.add(() => btn.classList.add("is-pressed"), "+=1.4").add(() => {
            btn.classList.remove("is-pressed");
            btn.textContent = "Applied in 3f9c2e1";
          }, "+=0.18");
        }
      });
    });

    document.querySelectorAll('[data-play-four="queue"], [data-models]').forEach((box) => {
      const bars = box.querySelectorAll(".bar, .speed");
      bars.forEach((b) => b.style.setProperty("--grow", "0"));
      once(box, () => bars.forEach((b, i) => setTimeout(() => b.style.setProperty("--grow", "1"), 120 * i)));
    });

    document.querySelectorAll("[data-tty-type]").forEach((tty) => {
      const lines = tty.querySelectorAll("p");
      gsap.set(lines, { autoAlpha: 0 });
      once(tty, () => gsap.to(lines, { autoAlpha: 1, duration: 0.2, stagger: 0.22, ease: "none" }));
    });
  };

  // =============================================
  //  [43] initSurfaceTabs (Home 04)
  //  [data-surf-tabs] role="tablist": buttons show the panel named in aria-controls.
  //  Click, arrows, Home and End; roving tabindex. The new panel fades in (not under reduced motion).
  // =============================================
  const initSurfaceTabs = () => {
    document.querySelectorAll("[data-surf-tabs]").forEach((list) => {
      const tabs = [...list.querySelectorAll('[role="tab"]')];
      const panelOf = (t) => document.getElementById(t.getAttribute("aria-controls"));
      const select = (tab, focus) => {
        tabs.forEach((t) => {
          const on = t === tab;
          t.classList.toggle("is-active", on);
          t.setAttribute("aria-selected", String(on));
          t.tabIndex = on ? 0 : -1;
          const panel = panelOf(t);
          if (panel) panel.hidden = !on;
        });
        if (focus) tab.focus();
        const panel = panelOf(tab);
        if (panel && hasGsap && !reduceMotion) gsap.fromTo(panel, { autoAlpha: 0, y: 10 }, { autoAlpha: 1, y: 0, duration: 0.45, ease: EASE });
      };
      tabs.forEach((tab, i) => {
        tab.addEventListener("click", () => select(tab, false));
        tab.addEventListener("keydown", (e) => {
          const last = tabs.length - 1;
          const to = { ArrowRight: i === last ? 0 : i + 1, ArrowLeft: i === 0 ? last : i - 1, Home: 0, End: last }[e.key];
          if (to === undefined) return;
          e.preventDefault();
          select(tabs[to], true);
        });
      });
    });
  };
  initSurfaceTabs();

  // =============================================
  //  [44] initPromptChips (Home 04 CTA)
  //  [data-prompt-chip] buttons type their text into [data-prompt-text] (set at once under
  //  reduced motion) and mark themselves active.
  // =============================================
  const initPromptChips = () => {
    document.querySelectorAll("[data-prompt]").forEach((box) => {
      const out = box.querySelector("[data-prompt-text]");
      const chips = box.querySelectorAll("[data-prompt-chip]");
      if (!out) return;
      let timer = null;
      chips.forEach((chip) => {
        chip.addEventListener("click", () => {
          chips.forEach((c) => c.classList.toggle("is-active", c === chip));
          const text = chip.textContent.trim();
          clearInterval(timer);
          if (reduceMotion) {
            out.textContent = text;
            return;
          }
          let i = 0;
          out.textContent = "";
          timer = setInterval(() => {
            out.textContent = text.slice(0, ++i);
            if (i >= text.length) clearInterval(timer);
          }, 24);
        });
      });
      chips[0]?.classList.add("is-active");
    });
  };
  initPromptChips();

  // =============================================
  //  [45] initClipFan (Home 05 hero)
  //  Fills the static waveforms ([data-wave-bars="n"], optional data-wave-seed). In the hero
  //  the vertical clips ([data-clip]) start tucked behind the main recording ([data-clip-main])
  //  and slide out to their places once, after the preloader: the cut, shown as it happens.
  //  Reduced motion or no GSAP: the final layout, nothing moves.
  // =============================================
  const fillWave = (el, n, seed) => {
    const rnd = seeded(seed);
    el.innerHTML = "";
    for (let i = 0; i < n; i += 1) {
      const span = document.createElement("span");
      const shape = 0.45 + 0.55 * Math.abs(Math.sin((i / n) * Math.PI * 3.2 + seed));
      span.style.setProperty("--h", (0.16 + 0.84 * shape * (0.35 + 0.65 * rnd())).toFixed(3));
      el.appendChild(span);
    }
  };
  document.querySelectorAll("[data-wave-bars]").forEach((el, i) => {
    fillWave(el, parseInt(el.dataset.waveBars, 10) || 32, parseInt(el.dataset.waveSeed, 10) || 3 + i);
  });

  let playClipFan = () => {};
  const initClipFan = () => {
    const root = document.querySelector("[data-clipfan]");
    if (!root || !hasGsap || reduceMotion) return;
    const main = root.querySelector("[data-clip-main]");
    const clips = [...root.querySelectorAll("[data-clip]")].filter((c) => c.offsetParent !== null);
    if (!main || !clips.length) return;
    const mb = main.getBoundingClientRect();
    clips.forEach((c) => {
      const b = c.getBoundingClientRect();
      const dx = mb.left + mb.width / 2 - (b.left + b.width / 2);
      gsap.set(c, { x: dx * 0.55, y: 48, opacity: 0, scale: 0.9 });
    });
    playClipFan = () => {
      gsap.to(clips, { x: 0, y: 0, opacity: 1, scale: 1, duration: 1.1, ease: "power3.out", stagger: 0.12, delay: 0.45, clearProps: "transform,opacity" });
    };
  };
  initClipFan();

  // =============================================
  //  [46] initCapPick (Home 05 captions)
  //  [data-cap] buttons inside [data-cap-pick] set data-style on [data-cap-view], so the
  //  burned-in caption on the photo shows that caption style.
  // =============================================
  const initCapPick = () => {
    document.querySelectorAll("[data-cap-pick]").forEach((root) => {
      const view = root.querySelector("[data-cap-view]");
      const btns = root.querySelectorAll("[data-cap]");
      btns.forEach((btn) => {
        btn.addEventListener("click", () => {
          btns.forEach((b) => {
            b.classList.toggle("is-active", b === btn);
            b.setAttribute("aria-pressed", String(b === btn));
          });
          if (view) view.dataset.style = btn.dataset.cap;
        });
      });
    });
  };
  initCapPick();

  // =============================================
  //  [47] initDub (Home 05 dubbing)
  //  [data-dub-lang] buttons swap the dubbed line, its label and its waveform.
  // =============================================
  const DUB = {
    es: { code: "ES", name: "Spanish", time: "your voice · 0:43", lang: "es", text: "La mayoría de los equipos graba una gran hora cada semana, y luego nadie la ve." },
    de: { code: "DE", name: "German", time: "your voice · 0:46", lang: "de", text: "Die meisten Teams nehmen jede Woche eine starke Stunde auf, und dann schaut sie niemand." },
    ja: { code: "JA", name: "Japanese", time: "your voice · 0:40", lang: "ja", text: "多くのチームは毎週すばらしい1時間を収録する。でも、誰も見ていない。" },
    pt: { code: "PT", name: "Portuguese", time: "your voice · 0:44", lang: "pt", text: "A maioria das equipes grava uma ótima hora toda semana, e depois ninguém assiste." },
    hi: { code: "HI", name: "Hindi", time: "your voice · 0:42", lang: "hi", text: "ज़्यादातर टीमें हर हफ़्ते एक बढ़िया घंटा रिकॉर्ड करती हैं, और फिर कोई उसे नहीं देखता।" },
  };
  const initDub = () => {
    const root = document.querySelector("[data-dub]");
    if (!root) return;
    const btns = root.querySelectorAll("[data-dub-lang]");
    const wave = root.querySelector(".dub__row.is-dub [data-wave-bars]");
    const set = (sel, val) => {
      const el = root.querySelector(sel);
      if (el) el.textContent = val;
    };
    btns.forEach((btn, n) => {
      btn.addEventListener("click", () => {
        const d = DUB[btn.dataset.dubLang];
        if (!d) return;
        btns.forEach((b) => {
          b.classList.toggle("is-active", b === btn);
          b.setAttribute("aria-pressed", String(b === btn));
        });
        set("[data-dub-code]", d.code);
        set("[data-dub-name]", d.name);
        set("[data-dub-time]", d.time);
        const text = root.querySelector("[data-dub-text]");
        if (text) {
          text.textContent = d.text;
          text.lang = d.lang;
          text.dataset.lang = d.lang;
        }
        if (wave) {
          const rnd = seeded(7 + n * 13);
          wave.querySelectorAll("span").forEach((s, i, all) => {
            const shape = 0.45 + 0.55 * Math.abs(Math.sin((i / all.length) * Math.PI * 3.2 + n * 1.7));
            s.style.setProperty("--h", (0.16 + 0.84 * shape * (0.35 + 0.65 * rnd())).toFixed(3));
          });
        }
      });
    });
  };
  initDub();

  // =============================================
  //  [48] initRailFive (Home 05 creators rail, Swiper; prev/next live in the same section)
  // =============================================
  const initRailFive = () => {
    if (typeof Swiper === "undefined") return;
    document.querySelectorAll("[data-rail]").forEach((el) => {
      const section = el.closest("section");
      new Swiper(el, {
        slidesPerView: 1.3,
        spaceBetween: 16,
        speed: reduceMotion ? 0 : 650,
        grabCursor: true,
        // trackpads scroll the rail sideways; vertical wheel still scrolls the page
        mousewheel: { forceToAxis: true },
        keyboard: { enabled: true, onlyInViewport: true },
        navigation: {
          nextEl: section?.querySelector(".rail-five__next"),
          prevEl: section?.querySelector(".rail-five__prev"),
        },
        breakpoints: {
          576: { slidesPerView: 2.2 },
          992: { slidesPerView: 3.3, spaceBetween: 20 },
          1200: { slidesPerView: 4, spaceBetween: 24 },
        },
      });
    });
  };
  initRailFive();

  // =============================================
  //  [49] initPlayers (audio and video players on every home)
  //  [data-player data-duration="9" data-lang="en-US"] is a timeline the visitor plays.
  //  Nothing runs until Play is pressed; before that the player shows its last frame.
  //   controls  [data-player-toggle] play/pause/replay · [data-player-time] · [data-player-dur]
  //             [data-player-track] (role=slider, click/drag/arrow keys) with [data-player-fill]
  //             [data-player-seek="t"] jump · [data-player-sound] · [data-player-cc] · [data-player-full]
  //             (fullscreen takes [data-player-screen] if there is one, else the root)
  //   timed     [data-at="t" data-until="t2"] → .is-on while inside, .is-past after
  //             [data-mark="t"] → .is-marked from t · [data-type] types its text between at/until
  //             [data-say] speaks its text (or the attribute value) when the playhead reaches
  //             data-at, with the browser's most natural voice (data-lang on it or the player)
  //             at a calm 0.92 rate (data-rate to change). A line that is also [data-type]
  //             types along with the voice, letter by letter inside each spoken word, and the
  //             playhead waits at its data-until until the voice has finished. Muted, typing
  //             keeps a human rhythm (slower on spaces and punctuation).
  //             [data-tally="148"] counts up between at/until · [data-path="t:x,y;t:x,y"] moves
  //             an element (left/top in %) along the points
  //   waves     [data-player-wave="40"] builds bars; played bars get .is-past; a wave with
  //             [data-player-live] (+ data-at/until) moves only while that window plays
  //   root      --p (0–1), .is-started .is-playing .is-ended .is-muted .is-cc-off
  //  Only one player sounds at a time; a player pauses when it leaves the screen.
  //  Reduced motion: players still work when pressed; live waves stay still.
  // =============================================
  const fmtTime = (t) => {
    const s = Math.max(0, Math.floor(t));
    return `${Math.floor(s / 60)}:${String(s % 60).padStart(2, "0")}`;
  };
  const speech = "speechSynthesis" in window ? window.speechSynthesis : null;
  let voices = [];
  const loadVoices = () => (voices = speech ? speech.getVoices() : []);
  if (speech) {
    loadVoices();
    speech.addEventListener?.("voiceschanged", loadVoices);
  }
  // the most human voice the browser has: neural/"Natural" voices first (Edge, Windows 11, macOS
  // Premium/Enhanced), then the well-known good ones, then any voice in the language
  const pickVoice = (lang) => {
    const base = lang.slice(0, 2).toLowerCase();
    const pool = voices.filter((v) => v.lang && v.lang.replace("_", "-").toLowerCase().startsWith(base));
    const exact = (v) => v.lang.replace("_", "-").toLowerCase() === lang.toLowerCase();
    const tiers = [
      /natural|neural|premium|enhanced|online/i,
      /samantha|ava|allison|aria|jenny|guy|libby|sonia|daniel|karen|moira|google/i,
    ];
    for (const re of tiers) {
      const v = pool.find((x) => exact(x) && re.test(x.name)) || pool.find((x) => re.test(x.name));
      if (v) return v;
    }
    return pool.find(exact) || pool[0] || null;
  };
  // human typing: each character gets a weight (spaces and punctuation take longer, letters
  // vary a little), seeded so a seek always shows the same text. Returns cumulative 0–1 marks.
  const typingMarks = (text) => {
    const rnd = seeded(text.length * 31 + 7);
    const w = [...text].map((ch) => {
      if (/[.!?]/.test(ch)) return 5;
      if (/[,;:]/.test(ch)) return 3.2;
      if (ch === " ") return 1.5 + rnd() * 0.8;
      return 0.65 + rnd() * 0.7;
    });
    const sum = w.reduce((a, b) => a + b, 0) || 1;
    let acc = 0;
    return w.map((x) => (acc += x) / sum);
  };
  const typedCount = (marks, k) => {
    if (k <= 0) return 0;
    if (k >= 1) return marks.length;
    let n = 0;
    while (n < marks.length && marks[n] <= k) n++;
    return n;
  };
  const players = [];

  const initPlayers = () => {
    document.querySelectorAll("[data-player]").forEach((root) => {
      const duration = parseFloat(root.dataset.duration || "10");
      const lang = root.dataset.lang || "en-US";
      const q = (sel) => [...root.querySelectorAll(sel)];
      const toggles = q("[data-player-toggle]");
      const times = q("[data-player-time]");
      const track = root.querySelector("[data-player-track]");
      const fill = root.querySelector("[data-player-fill]");
      const timed = q("[data-at], [data-mark]");
      const typed = q("[data-type]").map((el) => ({ el, text: el.textContent, marks: typingMarks(el.textContent) }));
      const talks = q("[data-say]");
      const tallies = q("[data-tally]");
      const clocks = q("[data-player-clock]");
      const paths = q("[data-path]").map((el) => ({
        el,
        pts: el.dataset.path.split(";").map((p) => {
          const [t, xy] = p.split(":");
          const [x, y] = xy.split(",").map(Number);
          return { t: parseFloat(t), x, y };
        }),
      }));
      q("[data-player-dur]").forEach((el) => (el.textContent = fmtTime(duration)));

      // waveforms: seeded bar heights, built once
      const waves = q("[data-player-wave]").map((w, wi) => {
        if (!w.childElementCount) {
          const n = parseInt(w.dataset.playerWave, 10) || 32;
          const rnd = seeded(parseInt(w.dataset.seed || String(11 + wi * 7), 10));
          for (let i = 0; i < n; i++) {
            const b = document.createElement("span");
            const shape = 0.4 + 0.6 * Math.abs(Math.sin((i / n) * Math.PI * 2.6 + wi));
            b.style.setProperty("--h", (0.18 + 0.82 * shape * (0.35 + 0.65 * rnd())).toFixed(3));
            w.appendChild(b);
          }
        }
        return { w, bars: [...w.children], live: w.hasAttribute("data-player-live") };
      });

      let t = duration;
      let playing = false;
      let last = 0;
      let raf = 0;
      let liveTick = 0;
      let muted = !speech;
      let autoMuted = false; // muted by preview(), not by the visitor
      const soundSyncs = [];
      const spoken = new Set();
      // the line being spoken: its typing follows the voice word by word, and the playhead
      // waits at the line's data-until until the voice has finished it
      let voice = null; // { el, a, until, len, idx, boundary, start, rate, done }
      if (!speech) root.classList.add("no-speech");

      const at = (el, name) => parseFloat(el.getAttribute(name));
      const render = (silent) => {
        const p = Math.min(1, t / duration);
        // before the first play the stage shows its last frame, the controls read 0:00
        const started = root.classList.contains("is-started");
        const shown = started ? t : 0;
        root.style.setProperty("--p", p.toFixed(4));
        if (fill) fill.style.transform = `scaleX(${shown / duration})`;
        if (track) {
          track.setAttribute("aria-valuenow", String(Math.round(shown)));
          track.setAttribute("aria-valuetext", `${fmtTime(shown)} of ${fmtTime(duration)}`);
        }
        times.forEach((el) => (el.textContent = fmtTime(shown)));
        timed.forEach((el) => {
          if (el.hasAttribute("data-at")) {
            const a = at(el, "data-at");
            const u = el.hasAttribute("data-until") ? at(el, "data-until") : Infinity;
            el.classList.toggle("is-on", t >= a && t < u);
            el.classList.toggle("is-past", t >= u);
          }
          if (el.hasAttribute("data-mark")) el.classList.toggle("is-marked", t >= at(el, "data-mark"));
        });
        typed.forEach(({ el, text, marks }) => {
          const a = at(el, "data-at") || 0;
          const u = el.hasAttribute("data-until") ? at(el, "data-until") : a + 2;
          let k = Math.max(0, Math.min(1, (t - a) / (u - a)));
          if (voice && voice.el === el && !voice.done) k = Math.min(k, voiceProgress());
          const n = typedCount(marks, k);
          el.textContent = text.slice(0, n);
          el.classList.toggle("is-typing", n > 0 && n < text.length);
        });
        // running timecode: base seconds + playhead, HH:MM:SS (+ :FF with data-fps)
        clocks.forEach((el) => {
          const v = parseFloat(el.dataset.playerClock) + (started ? t : 0);
          const fps = parseInt(el.dataset.fps || "0", 10);
          const hms = [Math.floor(v / 3600), Math.floor((v % 3600) / 60), Math.floor(v % 60)];
          if (fps) hms.push(Math.floor((v % 1) * fps));
          el.textContent = hms.map((n) => String(n).padStart(2, "0")).join(":");
        });
        tallies.forEach((el) => {
          const a = at(el, "data-at") || 0;
          const u = el.hasAttribute("data-until") ? at(el, "data-until") : a + 1;
          const k = Math.max(0, Math.min(1, (t - a) / (u - a)));
          el.textContent = String(Math.round(parseFloat(el.dataset.tally) * k));
        });
        paths.forEach(({ el, pts }) => {
          let i = 0;
          while (i < pts.length - 1 && t > pts[i + 1].t) i++;
          const A = pts[i];
          const B = pts[Math.min(i + 1, pts.length - 1)];
          const k = B.t > A.t ? Math.max(0, Math.min(1, (t - A.t) / (B.t - A.t))) : 1;
          const e = k < 0.5 ? 2 * k * k : 1 - Math.pow(-2 * k + 2, 2) / 2;
          el.style.left = `${A.x + (B.x - A.x) * e}%`;
          el.style.top = `${A.y + (B.y - A.y) * e}%`;
        });
        waves.forEach(({ w, bars, live }) => {
          const n = bars.length;
          // a wave with data-at/until fills across its own window, otherwise across the whole player
          const wa = w.hasAttribute("data-at") ? at(w, "data-at") : 0;
          const wu = w.hasAttribute("data-until") ? at(w, "data-until") : duration;
          const wp = started ? Math.max(0, Math.min(1, (t - wa) / (wu - wa))) : 0;
          bars.forEach((b, i) => b.classList.toggle("is-past", i / n < wp));
          if (!live) return;
          const on = playing && !reduceMotion && (!w.hasAttribute("data-at") || w.classList.contains("is-on"));
          if (on && performance.now() - liveTick > 90) {
            liveTick = performance.now();
            bars.forEach((b) => b.style.setProperty("--lv", (0.25 + Math.random() * 0.95).toFixed(2)));
          } else if (!on) {
            bars.forEach((b) => b.style.removeProperty("--lv"));
          }
        });
        if (!silent && playing && !muted) {
          talks.forEach((el) => {
            const a = at(el, "data-at") || 0;
            if (t >= a && !spoken.has(el)) {
              spoken.add(el);
              say(el, a);
            }
          });
        }
      };
      // how far through its line the voice is (0–1): word boundaries when the voice reports them,
      // otherwise an estimate from elapsed time at a natural ~14 characters a second
      const voiceProgress = () => {
        if (!voice) return 1;
        if (voice.done) return 1;
        if (!voice.start) return 0;
        const now = performance.now();
        const cps = 14 * voice.rate; // characters a second at this pace
        // with word boundaries: the current word types out letter by letter while it is said
        const pos = voice.boundary
          ? voice.from + Math.min(voice.idx - voice.from, ((now - voice.bt) / 1000) * cps * 1.25)
          : ((now - voice.start) / 1000) * cps;
        // never step back (a late first boundary can report less than the time estimate)
        voice.shown = Math.max(voice.shown || 0, Math.min(0.98, pos / voice.len));
        return voice.shown;
      };
      const say = (el, a) => {
        if (!speech) return;
        const text = el.getAttribute("data-say") || el.textContent.trim();
        if (!text) return;
        speech.cancel();
        const u = new SpeechSynthesisUtterance(text);
        u.lang = el.closest("[data-lang]")?.dataset.lang || lang;
        const v = pickVoice(u.lang);
        if (v) {
          u.voice = v;
          u.lang = v.lang;
        }
        // a calm speaking pace (about 150 words a minute); data-rate on the line can change it
        u.rate = parseFloat(el.closest("[data-rate]")?.dataset.rate || "0.92");
        u.pitch = 1;
        const until = el.hasAttribute("data-until") ? at(el, "data-until") : a + 3;
        const line = { el, a, until, len: text.length, idx: 0, from: 0, bt: 0, boundary: false, start: 0, rate: u.rate, done: false };
        voice = line;
        u.onstart = () => (line.start = performance.now());
        u.onboundary = (e) => {
          if (e.name && e.name !== "word") return;
          line.boundary = true;
          const end = e.charLength ? e.charIndex + e.charLength : text.indexOf(" ", e.charIndex + 1);
          // everything before this word is already typed (or further, if the estimate ran ahead)
          line.from = Math.max(line.idx, e.charIndex, (line.shown || 0) * text.length);
          line.idx = end > 0 ? end : text.length;
          line.bt = performance.now();
        };
        const finish = () => {
          line.done = true;
          if (playing) render(true);
        };
        u.onend = finish;
        u.onerror = finish;
        speech.speak(u);
      };
      const setButtons = () => {
        root.classList.toggle("is-playing", playing);
        root.classList.toggle("is-ended", !playing && t >= duration && root.classList.contains("is-started"));
        toggles.forEach((b) => {
          b.setAttribute("aria-pressed", String(playing));
          const label = b.dataset.label || "";
          b.setAttribute("aria-label", `${playing ? "Pause" : "Play"}${label ? " " + label : ""}`);
        });
      };
      // when the playhead moves by hand, lines already passed stay quiet
      const resync = () => {
        spoken.clear();
        talks.forEach((el) => {
          if (t > (at(el, "data-at") || 0) + 0.15) spoken.add(el);
        });
        if (speech) speech.cancel();
        voice = null;
      };
      const frame = (now) => {
        if (!playing) return;
        const next = t + (now - last) / 1000;
        last = now;
        // hold the playhead at the end of a spoken line until the voice is done with it
        // (never longer than 6 s, in case the browser drops the end event)
        if (voice && !voice.done && !muted && next >= voice.until) {
          if (!voice.held) voice.held = now;
          if (now - voice.held < 6000) {
            t = Math.min(t, voice.until - 0.001);
            render();
            raf = requestAnimationFrame(frame);
            return;
          }
          voice.done = true;
        }
        t = next;
        if (t >= duration) {
          t = duration;
          playing = false;
          render();
          setButtons();
          return;
        }
        render();
        raf = requestAnimationFrame(frame);
      };
      const api = {
        root,
        play() {
          players.forEach((o) => o !== api && o.pause());
          if (t >= duration) {
            t = 0;
            spoken.clear();
          }
          if (!root.classList.contains("is-started")) {
            root.classList.add("is-started");
            t = 0;
            spoken.clear();
          }
          playing = true;
          last = performance.now();
          setButtons();
          raf = requestAnimationFrame(frame);
        },
        pause() {
          if (!playing) return;
          playing = false;
          cancelAnimationFrame(raf);
          if (speech) speech.cancel();
          voice = null;
          render(true);
          setButtons();
        },
        seek(to) {
          root.classList.add("is-started");
          t = Math.max(0, Math.min(duration, to));
          resync();
          render(true);
          setButtons();
        },
        // muted run from the start, used by heroes that show themselves once on load
        preview() {
          muted = true;
          autoMuted = !!speech;
          soundSyncs.forEach((f) => f());
          root.classList.add("is-muted");
          api.seek(0);
          api.play();
        },
      };
      players.push(api);

      toggles.forEach((b) =>
        b.addEventListener("click", () => {
          // the visitor's own press brings back the voice a muted preview switched off
          if (autoMuted) {
            autoMuted = false;
            muted = false;
            soundSyncs.forEach((f) => f());
            if (playing) api.pause();
            api.seek(0);
            api.play();
            return;
          }
          playing ? api.pause() : api.play();
        })
      );
      q("[data-player-seek]").forEach((b) =>
        b.addEventListener("click", () => {
          api.seek(parseFloat(b.dataset.playerSeek));
          if (!playing) api.play();
        })
      );
      q("[data-player-sound]").forEach((b) => {
        const sync = () => {
          root.classList.toggle("is-muted", muted);
          b.setAttribute("aria-pressed", String(!muted));
          b.setAttribute("aria-label", muted ? "Turn sound on" : "Turn sound off");
        };
        sync();
        soundSyncs.push(sync);
        b.addEventListener("click", () => {
          autoMuted = false;
          muted = !muted;
          if (muted && speech) speech.cancel();
          if (!muted) resync();
          sync();
        });
      });
      q("[data-player-cc]").forEach((b) => {
        b.setAttribute("aria-pressed", "true");
        b.addEventListener("click", () => {
          const off = root.classList.toggle("is-cc-off");
          b.setAttribute("aria-pressed", String(!off));
        });
      });
      const screen = root.querySelector("[data-player-screen]") || root;
      q("[data-player-full]").forEach((b) => {
        if (!screen.requestFullscreen) {
          b.hidden = true;
          return;
        }
        b.addEventListener("click", () => {
          if (document.fullscreenElement) document.exitFullscreen();
          else screen.requestFullscreen().catch(() => {});
        });
      });
      if (track) {
        track.setAttribute("role", "slider");
        track.setAttribute("tabindex", "0");
        track.setAttribute("aria-valuemin", "0");
        track.setAttribute("aria-valuemax", String(Math.round(duration)));
        if (!track.hasAttribute("aria-label")) track.setAttribute("aria-label", "Seek");
        const fromX = (x) => {
          const r = track.getBoundingClientRect();
          return ((x - r.left) / r.width) * duration;
        };
        let drag = false;
        track.addEventListener("pointerdown", (e) => {
          drag = true;
          track.setPointerCapture(e.pointerId);
          api.seek(fromX(e.clientX));
        });
        track.addEventListener("pointermove", (e) => drag && api.seek(fromX(e.clientX)));
        track.addEventListener("pointerup", () => (drag = false));
        track.addEventListener("keydown", (e) => {
          const step = { ArrowRight: 2, ArrowLeft: -2, ArrowUp: 2, ArrowDown: -2 }[e.key];
          if (step) api.seek(t + step);
          else if (e.key === "Home") api.seek(0);
          else if (e.key === "End") api.seek(duration);
          else if (e.key === " " || e.key === "k") playing ? api.pause() : api.play();
          else return;
          e.preventDefault();
        });
      }
      if ("IntersectionObserver" in window) {
        new IntersectionObserver((entries) => entries.forEach((en) => !en.isIntersecting && api.pause())).observe(root);
      }
      render(true);
      setButtons();
      root._player = api;
    });
    // [data-player-open="#id"] elsewhere on the page: bring that player into view and play it from the start
    document.querySelectorAll("[data-player-open]").forEach((btn) =>
      btn.addEventListener("click", () => {
        const target = document.querySelector(btn.dataset.playerOpen);
        const api = target && target._player;
        if (!api) return;
        const top = target.getBoundingClientRect().top + window.scrollY - 96;
        if (lenis) lenis.scrollTo(top, { duration: reduceMotion ? 0 : 1 });
        else window.scrollTo({ top, behavior: reduceMotion ? "auto" : "smooth" });
        api.seek(0);
        api.play();
        target.querySelector("[data-player-toggle]")?.focus({ preventScroll: true });
      })
    );
  };
  initPlayers();

  // =============================================
  //  [68] initStudio (Home 05 hero: the editor window answers like a real editor)
  //  [data-studio] is also a [data-player] (block [49]), so it runs after initPlayers and
  //  drives the edit through root._player. Modes show their inspector panel; tools: select
  //  (pick a clip, the inspector reads it), blade (cut a V1 clip, undo / redo), text (pick a
  //  caption to restyle it); keys V C T while focus is in the editor. Aspect 16:9 / 9:16 / 1:1
  //  draws the export frame, which follows the speaker of each shot. Caption look, height
  //  and key words; track eye / speaker buttons; timeline zoom (the playhead stays in view);
  //  previous / next cut; dub languages and the schedule; Export fills its button.
  //  [data-studio-ask] a typed request (or a [data-studio-suggest] chip) moves the same
  //  controls: frame, pauses, caption look and height, dub languages, music, schedule, export.
  // =============================================
  const initStudio = () => {
    document.querySelectorAll("[data-studio]").forEach((root) => {
      const api = root._player;
      if (!api) return;
      const q = (sel) => [...root.querySelectorAll(sel)];
      const one = (sel) => root.querySelector(sel);
      const duration = parseFloat(root.dataset.duration || "32");
      const now = () => (parseFloat(root.style.getPropertyValue("--p")) || 0) * duration;
      const clips = q("[data-studio-clip]");
      const hint = one("[data-studio-hint]");
      const say = (text) => hint && (hint.textContent = text);

      // ---------- modes ----------
      const modes = q("[data-studio-mode]");
      const setMode = (name, focus) => {
        modes.forEach((b) => {
          const on = b.dataset.studioMode === name;
          b.setAttribute("aria-selected", String(on));
          b.tabIndex = on ? 0 : -1;
          if (on && focus) b.focus();
        });
        q("[data-studio-panel]").forEach((p) => (p.hidden = p.dataset.studioPanel !== name));
      };
      modes.forEach((b, i) => {
        b.addEventListener("click", () => setMode(b.dataset.studioMode));
        b.addEventListener("keydown", (e) => {
          const n = modes.length;
          const to = { ArrowRight: i + 1, ArrowLeft: i - 1 + n, Home: 0, End: n - 1 }[e.key];
          if (to === undefined) return;
          e.preventDefault();
          setMode(modes[to % n].dataset.studioMode, true);
        });
      });

      // ---------- tools ----------
      const hints = {
        select: "Click the timeline to move the playhead",
        blade: "Click a clip on V1 to cut it there",
        text: "Pick a caption on C1 to restyle it",
      };
      let tool = "select";
      const setTool = (name) => {
        tool = name;
        q("[data-studio-tool]").forEach((b) => {
          const on = b.dataset.studioTool === name;
          b.classList.toggle("is-on", on);
          b.setAttribute("aria-pressed", String(on));
        });
        root.classList.toggle("is-blade", name === "blade");
        say(hints[name]);
      };
      q("[data-studio-tool]").forEach((b) => b.addEventListener("click", () => setTool(b.dataset.studioTool)));
      root.addEventListener("keydown", (e) => {
        if (e.ctrlKey || e.metaKey || e.altKey || e.target.matches("input, textarea")) return;
        const name = { v: "select", c: "blade", t: "text" }[e.key.toLowerCase()];
        if (name) setTool(name);
      });

      // select: the clip under the pointer fills the inspector (the lanes still seek)
      const fillClip = (clip) => {
        clips.forEach((c) => c.classList.toggle("is-selected", c === clip));
        const [name, tin, len] = clip.dataset.studioClip.split("|");
        const set = (sel, v) => one(sel) && (one(sel).textContent = v);
        set("[data-studio-clip-name]", name);
        set("[data-studio-clip-in]", tin);
        set("[data-studio-clip-len]", len);
      };

      // blade: a cut line where the clip was clicked; undo / redo walk the cuts
      const cutsLabel = one("[data-studio-cuts]");
      const undoBtn = one("[data-studio-undo]");
      const redoBtn = one("[data-studio-redo]");
      const done = [];
      const undone = [];
      let trimmed = false;
      const refreshCuts = () => {
        if (undoBtn) undoBtn.disabled = !done.length;
        if (redoBtn) redoBtn.disabled = !undone.length;
        if (cutsLabel) cutsLabel.textContent = `${clips.length + done.length} cuts · ${trimmed ? "0:30 · 4 pauses out" : fmtTime(duration)}`;
      };
      clips.forEach((clip) =>
        clip.addEventListener("pointerdown", (e) => {
          if (tool === "select") return fillClip(clip);
          if (tool !== "blade") return;
          e.stopPropagation();
          const r = clip.getBoundingClientRect();
          const x = Math.min(0.94, Math.max(0.06, (e.clientX - r.left) / r.width));
          const mark = document.createElement("i");
          mark.className = "edit-five__cut";
          mark.setAttribute("aria-hidden", "true");
          mark.style.setProperty("--c", x.toFixed(3));
          clip.appendChild(mark);
          done.push(mark);
          undone.length = 0;
          say(`Cut ${clip.dataset.studioClip.split("|")[0]} at ${Math.round(x * 100)}%`);
          refreshCuts();
        })
      );
      undoBtn?.addEventListener("click", () => {
        const mark = done.pop();
        if (!mark) return;
        undone.push({ mark, parent: mark.parentNode });
        mark.remove();
        say("Cut removed");
        refreshCuts();
      });
      redoBtn?.addEventListener("click", () => {
        const step = undone.pop();
        if (!step) return;
        step.parent.appendChild(step.mark);
        done.push(step.mark);
        say("Cut put back");
        refreshCuts();
      });

      // text: a caption on C1 opens the caption panel at that line
      q(".edit-five__sub").forEach((sub) =>
        sub.addEventListener("pointerdown", (e) => {
          if (tool !== "text") return;
          e.stopPropagation();
          api.seek(parseFloat(sub.dataset.at || "0") + 0.05);
          setMode("captions");
          say(`Restyling “${sub.textContent.trim()}”`);
        })
      );

      // ---------- frame: 16:9, 9:16, 1:1; it follows the speaker of the shot on screen ----------
      const label = one("[data-studio-frame-label]");
      const follow = one("[data-studio-follow]");
      const shots = q(".edit-five__shot");
      let aspect = "wide";
      const speakerX = () => {
        const shot = shots.find((s) => s.classList.contains("is-on")) || shots[shots.length - 1];
        const x = parseFloat((shot.style.getPropertyValue("--o") || "50%").split(" ")[0]);
        // keep the frame inside the picture
        const half = aspect === "tall" ? 15.8 : 28.2;
        return Math.max(half, Math.min(100 - half, x));
      };
      const placeFrame = () => {
        if (aspect === "wide") return;
        root.style.setProperty("--fx", `${follow && !follow.checked ? 50 : speakerX()}%`);
      };
      q("[data-studio-aspect]").forEach((b) =>
        b.addEventListener("click", () => {
          aspect = b.dataset.studioAspect;
          q("[data-studio-aspect]").forEach((o) => o.setAttribute("aria-checked", String(o === b)));
          root.classList.toggle("is-tall", aspect === "tall");
          root.classList.toggle("is-square", aspect === "square");
          if (label) label.textContent = `${aspect === "tall" ? "9:16" : "1:1"} · ${follow?.checked ? "follows the speaker" : "centred"}`;
          placeFrame();
        })
      );
      follow?.addEventListener("change", () => {
        if (label && aspect !== "wide") label.textContent = `${aspect === "tall" ? "9:16" : "1:1"} · ${follow.checked ? "follows the speaker" : "centred"}`;
        placeFrame();
      });
      one("[data-studio-silence]")?.addEventListener("change", (e) => {
        trimmed = e.target.checked;
        say(trimmed ? "4 pauses cut · 2.1 s shorter" : "Pauses kept");
        refreshCuts();
      });

      // ---------- captions: look, height, key words ----------
      const radios = (attr, apply) =>
        q(`[${attr}]`).forEach((b, i, all) =>
          b.addEventListener("click", () => {
            all.forEach((o) => o.setAttribute("aria-checked", String(o === b)));
            apply(b.getAttribute(attr));
          })
        );
      radios("data-studio-style", (v) => {
        root.classList.toggle("cap-tape", v === "tape");
        root.classList.toggle("cap-bold", v === "bold");
      });
      radios("data-studio-pos", (v) => root.classList.toggle("cap-mid", v === "mid"));
      one("[data-studio-hl]")?.addEventListener("change", (e) => root.classList.toggle("no-hl", !e.target.checked));

      // ---------- tracks: V1 eye, C1 eye (= CC), A1 speaker (= sound), A2 speaker ----------
      const trackBtn = (name) => one(`[data-studio-track="${name}"]`);
      const icon = (b, on, yes, no) => {
        b.setAttribute("aria-pressed", String(on));
        const i = b.querySelector("i");
        if (i) i.className = on ? yes : no;
      };
      const syncTracks = () => {
        const cc = !root.classList.contains("is-cc-off");
        const sound = !root.classList.contains("is-muted");
        root.classList.toggle("is-c-off", !cc);
        if (trackBtn("captions")) icon(trackBtn("captions"), cc, "ri-eye-line", "ri-eye-off-line");
        if (trackBtn("voice")) icon(trackBtn("voice"), sound, "ri-volume-up-line", "ri-volume-mute-line");
      };
      new MutationObserver(syncTracks).observe(root, { attributes: true, attributeFilter: ["class"] });
      syncTracks();
      trackBtn("video")?.addEventListener("click", (e) => {
        const off = root.classList.toggle("is-v-off");
        icon(e.currentTarget, !off, "ri-eye-line", "ri-eye-off-line");
      });
      trackBtn("captions")?.addEventListener("click", () => one("[data-player-cc]")?.click());
      trackBtn("voice")?.addEventListener("click", () => one("[data-player-sound]")?.click());
      trackBtn("music")?.addEventListener("click", (e) => {
        const off = root.classList.toggle("is-m-off");
        icon(e.currentTarget, !off, "ri-volume-up-line", "ri-volume-mute-line");
      });

      // ---------- previous / next cut ----------
      const bounds = clips.map((c) => parseFloat(c.dataset.at)).sort((a, b) => a - b);
      q("[data-studio-step]").forEach((b) =>
        b.addEventListener("click", () => {
          const t = now();
          const to =
            b.dataset.studioStep === "1"
              ? bounds.find((x) => x > t + 0.05)
              : [...bounds].reverse().find((x) => x < t - 0.6);
          api.seek(to === undefined ? (b.dataset.studioStep === "1" ? duration : 0) : to + 0.01);
        })
      );

      // ---------- zoom; while playing the lanes scroll to keep the playhead in view ----------
      const lanes = one("[data-studio-lanes]");
      const inner = lanes?.firstElementChild;
      const zoom = one("[data-studio-zoom]");
      zoom?.addEventListener("input", () => inner?.style.setProperty("--zoom", zoom.value));
      const keepHead = () => {
        if (!lanes || !inner || zoom?.value === "1") return;
        const x = (now() / duration) * inner.scrollWidth;
        const left = lanes.scrollLeft;
        const w = lanes.clientWidth;
        if (x < left + 24 || x > left + w - 40) lanes.scrollLeft = Math.max(0, x - w * 0.3);
      };
      // one light tick while the editor is on screen: frame follows the speaker, playhead stays in view
      let tick = 0;
      const run = () => {
        if (!tick) tick = setInterval(() => (placeFrame(), root.classList.contains("is-playing") && keepHead()), 200);
      };
      const stop = () => (clearInterval(tick), (tick = 0));
      if ("IntersectionObserver" in window) {
        new IntersectionObserver((en) => (en[0].isIntersecting ? run() : stop())).observe(root);
      } else run();

      // ---------- dub and publish ----------
      const exportLabel = one("[data-studio-export-label]");
      const langs = q("[data-studio-lang]");
      const clipCount = () => clips.length * (1 + langs.filter((l) => l.checked).length);
      const resetExport = () => {
        const btn = one("[data-studio-export]");
        btn?.classList.remove("is-done");
        btn?.querySelector(".edit-five__export-bar")?.style.setProperty("--x", "0");
        if (exportLabel) exportLabel.textContent = `Export ${clipCount()} clips`;
      };
      langs.forEach((l) => l.addEventListener("change", resetExport));
      const sched = q("[data-studio-sched]");
      const schedCount = one("[data-studio-sched-count]");
      const countSched = () => schedCount && (schedCount.textContent = `${sched.filter((s) => s.checked).length} of ${sched.length}`);
      sched.forEach((s) => s.addEventListener("change", countSched));
      countSched();
      resetExport();

      // ---------- export: the bar fills the button, then the clips are ready ----------
      const exportBtn = one("[data-studio-export]");
      let exporting = 0;
      exportBtn?.addEventListener("click", () => {
        if (exporting) return;
        if (exportBtn.classList.contains("is-done")) return resetExport();
        const bar = exportBtn.querySelector(".edit-five__export-bar");
        const n = clipCount();
        const finish = () => {
          exporting = 0;
          bar?.style.setProperty("--x", "0");
          exportBtn.classList.add("is-done");
          if (exportLabel) exportLabel.textContent = `${n} clips ready`;
        };
        if (reduceMotion) return finish();
        const start = performance.now();
        const total = 2400;
        if (exportLabel) exportLabel.textContent = `Exporting 1 of ${n}`;
        const step = (ts) => {
          const k = Math.min(1, (ts - start) / total);
          bar?.style.setProperty("--x", k.toFixed(3));
          if (exportLabel) exportLabel.textContent = `Exporting ${Math.max(1, Math.ceil(k * n))} of ${n}`;
          if (k < 1) exporting = requestAnimationFrame(step);
          else finish();
        };
        exporting = requestAnimationFrame(step);
      });


      // ---------- ask Studio: a plain request moves the same controls a person would ----------
      const askForm = one("[data-studio-ask]");
      const askInput = one("[data-studio-ask-input]");
      const reply = one("[data-studio-reply]");
      const press = (sel) => one(sel)?.click();
      const setBox = (sel, on) => {
        const box = one(sel);
        if (!box || box.checked === on) return;
        box.checked = on;
        box.dispatchEvent(new Event("change", { bubbles: true }));
      };
      const rules = [
        [/vertical|9:16|tall|reels?|shorts|tiktok|portrait/, () => (press('[data-studio-aspect="tall"]'), "9:16 frame on the speaker")],
        [/square|1:1/, () => (press('[data-studio-aspect="square"]'), "1:1 frame")],
        [/wide|16:9|landscape|youtube/, () => (press('[data-studio-aspect="wide"]'), "back to 16:9")],
        [/pause|silen|\bums?\b|filler/, () => (setBox("[data-studio-silence]", true), "4 pauses cut, 2.1 s shorter")],
        [/tape|yellow/, () => (press('[data-studio-style="tape"]'), "tape captions")],
        [/bold|outline|big/, () => (press('[data-studio-style="bold"]'), "bold captions")],
        [/\bbox|black/, () => (press('[data-studio-style="box"]'), "box captions")],
        [/middle|centre|center/, () => (press('[data-studio-pos="mid"]'), "captions in the middle")],
        [/lower|bottom/, () => (press('[data-studio-pos="low"]'), "captions in the lower third")],
        [/german|deutsch|spanish|portuguese|hindi/, (text) => {
          const names = ["Spanish", "German", "Portuguese", "Hindi"];
          const boxes = q("[data-studio-lang]");
          const picked = names.filter((n, i) => text.includes(n.toLowerCase()) || (i === 1 && text.includes("deutsch")));
          picked.forEach((n) => {
            const box = boxes[names.indexOf(n)];
            if (box && !box.checked) {
              box.checked = true;
              box.dispatchEvent(new Event("change", { bubbles: true }));
            }
          });
          setMode("dub");
          return `dubbed into ${picked.join(" and ")}`;
        }],
        [/no music|music off|mute (the )?music|drop the music/, () => (root.classList.contains("is-m-off") || press('[data-studio-track="music"]'), "music bed off")],
        [/schedule|publish|post /, () => (setMode("publish"), "schedule open")],
        [/export|render/, () => (press("[data-studio-export]"), "exporting")],
      ];
      const ask = (raw) => {
        const text = ` ${raw.toLowerCase()} `;
        const did = rules.filter(([re]) => re.test(text)).map(([, act]) => act(text));
        reply.hidden = false;
        reply.classList.toggle("is-miss", !did.length);
        reply.textContent = did.length
          ? `Done: ${did.join(" · ")}`
          : "In this preview Studio can reframe, cut pauses, restyle captions, dub, drop the music and export. Try one of these:";
      };
      askForm?.addEventListener("submit", (e) => {
        e.preventDefault();
        const text = askInput.value.trim();
        if (!text) return askInput.focus();
        reply.hidden = false;
        reply.classList.remove("is-miss");
        reply.textContent = "Working on it…";
        setTimeout(() => ask(text), reduceMotion ? 0 : 650);
      });
      q("[data-studio-suggest]").forEach((b) =>
        b.addEventListener("click", () => {
          askInput.value = b.textContent.trim();
          askForm.requestSubmit();
        })
      );

      refreshCuts();
    });
  };
  initStudio();

  // =============================================
  //  [50] initComments
  //  section.comments > ol[data-comment-list] > li.comment > article.comment__body + ol.comment__replies (components/_comments.scss)
  //  form[data-comment-form] (also data-validate): Reply buttons ([data-reply-to] = the comment's li id)
  //  move the form under that comment and fill the hidden parent field; Cancel or Esc puts it back.
  //  After [22] validates and fires "form:sent", the comment is added to the thread, marked
  //  "Awaiting review" (no backend in a template). Like buttons toggle aria-pressed and the count.
  // =============================================
  const initComments = () => {
    document.querySelectorAll("form[data-comment-form]").forEach((form) => {
      const section = form.closest("section") || document;
      const list = section.querySelector("[data-comment-list]");
      const count = section.querySelector("[data-comment-count]");
      const parentField = form.querySelector("[data-reply-parent]");
      const note = form.querySelector("[data-replying]");
      const noteName = form.querySelector("[data-replying-name]");
      const textField = form.querySelector("textarea");
      // new initials follow the case the page already uses (some demos set them in capitals)
      const upper = section.dataset.initials !== "lower";
      const home = document.createComment("comment form");
      form.before(home);
      let opener = null;

      const reset = (focusBack) => {
        parentField.value = "";
        note.hidden = true;
        form.classList.remove("is-reply");
        home.after(form);
        if (focusBack && opener) opener.focus();
        opener = null;
      };

      section.addEventListener("click", (e) => {
        const like = e.target.closest(".comment__like");
        if (like) {
          const on = like.getAttribute("aria-pressed") !== "true";
          const n = like.querySelector(".like-count");
          like.setAttribute("aria-pressed", String(on));
          like.querySelector("i").className = on ? "ri-thumb-up-fill" : "ri-thumb-up-line";
          n.textContent = String(Number(n.textContent) + (on ? 1 : -1));
          return;
        }
        const reply = e.target.closest("[data-reply-to]");
        if (reply) {
          const li = document.getElementById(reply.dataset.replyTo);
          if (!li) return;
          // replies to a reply join the same thread, one level deep
          const top = li.parentElement.closest(".comment") || li;
          opener = reply;
          parentField.value = top.id;
          noteName.textContent = reply.dataset.replyName;
          note.hidden = false;
          form.classList.add("is-reply");
          li.querySelector(":scope > .comment__body").after(form);
          textField.focus({ preventScroll: true });
          form.scrollIntoView({ block: "nearest", behavior: reduceMotion ? "auto" : "smooth" });
          return;
        }
        if (e.target.closest("[data-reply-cancel]")) reset(true);
      });
      form.addEventListener("keydown", (e) => {
        if (e.key === "Escape" && form.classList.contains("is-reply")) reset(true);
      });

      form.addEventListener("form:sent", (e) => {
        const data = e.detail;
        const name = String(data.get("name") || "").trim();
        const text = String(data.get("comment") || "").trim();
        const parentId = data.get("parent");
        const id = `c-new-${Date.now()}`;
        const initials =
          name
            .split(/\s+/)
            .map((w) => (w.match(/[\p{L}\p{N}]/u) || [""])[0])
            .join("")
            .slice(0, 2)
            .toLowerCase() || "·";
        const date = new Date();

        // built with textContent so nothing a visitor types becomes markup
        const li = document.createElement("li");
        li.className = "comment is-new";
        li.id = id;
        li.innerHTML = `<article class="comment__body"><span class="comment__avatar" aria-hidden="true"></span><div class="comment__main"><header class="comment__meta"><span class="comment__name"></span><span class="comment__pending">Awaiting review</span><time></time></header><p class="comment__text"></p></div></article>`;
        li.querySelector(".comment__avatar").textContent = upper ? initials.toUpperCase() : initials;
        li.querySelector(".comment__name").textContent = name;
        const time = li.querySelector("time");
        time.dateTime = date.toISOString();
        time.textContent = "Just now";
        li.querySelector(".comment__text").textContent = text;

        const parent = parentId && document.getElementById(parentId);
        if (parent) {
          let replies = parent.querySelector(":scope > .comment__replies");
          if (!replies) {
            replies = document.createElement("ol");
            replies.className = "comment__replies";
            parent.append(replies);
          }
          replies.append(li);
        } else {
          list.append(li);
        }
        if (count) count.textContent = String(Number(count.textContent) + 1);
        const status = form.querySelector(".form-status");
        reset(false);
        // the thank-you line stays with the form, the new comment is shown where it landed
        li.scrollIntoView({ block: "center", behavior: reduceMotion ? "auto" : "smooth" });
        if (status) status.textContent = form.dataset.success;
      });
    });
  };
  initComments();

  // =============================================
  //  [51] initBentoOne
  //  .bento-one (sections/_features-one.scss): the grid gets .is-ready (stages drop to their
  //  start state), then each .bento-one__card gets .is-played once it is well in view; CSS
  //  transitions do the rest. Reduced motion or no IntersectionObserver: finished state as is.
  // =============================================
  const initBentoOne = () => {
    const grid = document.querySelector(".bento-one");
    if (!grid || reduceMotion || !("IntersectionObserver" in window)) return;
    grid.classList.add("is-ready");
    const io = new IntersectionObserver(
      (entries) => {
        entries.forEach((e) => {
          if (!e.isIntersecting) return;
          e.target.classList.add("is-played");
          io.unobserve(e.target);
        });
      },
      { rootMargin: "0px 0px -18% 0px", threshold: 0.35 }
    );
    grid.querySelectorAll(".bento-one__card").forEach((card) => io.observe(card));
  };
  initBentoOne();

  // =============================================
  //  [52] initReviewsOne
  //  [data-rev] > button[data-rev-filter] + p[data-rev-status] + .rev-one__grid > [data-rev-tag]
  //  (sections/_reviews-one.scss). A filter shows its cards (hidden on the rest), updates
  //  aria-pressed and the live count; shown cards settle in with .is-in. Cards whose scroll
  //  reveal never ran (they were hidden) are set visible. [data-rev-score] gets .is-ready,
  //  then .is-played in view, so the ratings bars fill once. Reduced motion: no fill or settle.
  // =============================================
  const initReviewsOne = () => {
    const score = document.querySelector("[data-rev-score]");
    if (score && !reduceMotion && "IntersectionObserver" in window) {
      score.classList.add("is-ready");
      const io = new IntersectionObserver(
        (entries) => {
          if (!entries[0].isIntersecting) return;
          score.classList.add("is-played");
          io.disconnect();
        },
        { threshold: 0.4 }
      );
      io.observe(score);
    }

    const box = document.querySelector("[data-rev]");
    if (!box) return;
    const buttons = box.querySelectorAll("[data-rev-filter]");
    const cols = box.querySelectorAll("[data-rev-tag]");
    const status = box.querySelector("[data-rev-status]");
    buttons.forEach((btn) => {
      btn.addEventListener("click", () => {
        const tag = btn.dataset.revFilter;
        buttons.forEach((b) => {
          const on = b === btn;
          b.classList.toggle("is-active", on);
          b.setAttribute("aria-pressed", on ? "true" : "false");
        });
        let shown = 0;
        cols.forEach((col) => {
          const show = tag === "all" || col.dataset.revTag === tag;
          col.hidden = !show;
          col.classList.remove("is-in");
          if (!show) return;
          shown += 1;
          const card = col.firstElementChild;
          if (hasGsap) {
            gsap.killTweensOf(card);
            gsap.set(card, { opacity: 1, clearProps: "transform" });
          }
          if (!reduceMotion) {
            void col.offsetWidth; // restart the settle animation
            col.classList.add("is-in");
          }
        });
        if (status) status.textContent = `Showing ${shown} ${shown === 1 ? "review" : "reviews"}`;
        if (typeof ScrollTrigger !== "undefined") ScrollTrigger.refresh();
      });
    });
  };
  initReviewsOne();

  // =============================================
  //  [53] initFilterGroups
  //  Any [data-filter-group] > button[data-filter="all|<tag>"] + [data-filter-status] +
  //  items [data-filter-tag="<tag> <tag2>"] (a space-separated list). A button shows the items
  //  that carry its tag (hidden on the rest), sets .is-active + aria-pressed and announces the
  //  count; shown items get .is-in so each demo can settle them in with its own keyframe.
  //  Items whose scroll reveal never ran (they were hidden) are set visible.
  // =============================================
  const initFilterGroups = () => {
    document.querySelectorAll("[data-filter-group]").forEach((group) => {
      const buttons = group.querySelectorAll("[data-filter]");
      const items = group.querySelectorAll("[data-filter-tag]");
      const status = group.querySelector("[data-filter-status]");
      buttons.forEach((btn) => {
        btn.addEventListener("click", () => {
          const tag = btn.dataset.filter;
          buttons.forEach((b) => {
            const on = b === btn;
            b.classList.toggle("is-active", on);
            b.setAttribute("aria-pressed", on ? "true" : "false");
          });
          let shown = 0;
          items.forEach((item) => {
            const show = tag === "all" || item.dataset.filterTag.split(" ").includes(tag);
            item.hidden = !show;
            item.classList.remove("is-in");
            if (!show) return;
            shown += 1;
            if (hasGsap) {
              const self = item.matches(".fade-anim") ? [item] : [];
              [...self, ...item.querySelectorAll(".fade-anim")].forEach((el) => {
                gsap.killTweensOf(el);
                gsap.set(el, { opacity: 1, clearProps: "transform" });
              });
              item.querySelectorAll(".img-reveal").forEach((frame) => {
                const img = frame.querySelector("img");
                gsap.killTweensOf(frame);
                gsap.set(frame, { clipPath: "inset(0 0 0% 0)" });
                if (img) {
                  gsap.killTweensOf(img);
                  gsap.set(img, { clearProps: "transform" });
                }
              });
            }
            if (!reduceMotion) {
              void item.offsetWidth; // restart the settle animation
              item.classList.add("is-in");
            }
          });
          if (status) status.textContent = `Showing ${shown} ${shown === 1 ? "person" : "people"}`;
          if (typeof ScrollTrigger !== "undefined") ScrollTrigger.refresh();
        });
      });
    });
  };
  initFilterGroups();

  // =============================================
  //  [54] initHowSteps (Home 03)
  //  [data-how] holds three .how-step columns. Once in view each step is marked .is-done in
  //  turn: its node turns accent and the rail to the next step fills (CSS). Reduced motion:
  //  every step done at once.
  // =============================================
  const initHowSteps = () => {
    const grid = document.querySelector("[data-how]");
    if (!grid) return;
    const steps = [...grid.querySelectorAll(".how-step")];
    const done = () => steps.forEach((st, i) => setTimeout(() => st.classList.add("is-done"), 350 + i * 650));
    if (reduceMotion || !("IntersectionObserver" in window)) {
      steps.forEach((st) => st.classList.add("is-done"));
      return;
    }
    const io = new IntersectionObserver(
      (entries) => {
        if (!entries[0].isIntersecting) return;
        io.disconnect();
        done();
      },
      { threshold: 0.35 }
    );
    io.observe(grid);
  };
  // =============================================
  //  [55] initReportsThree (Home 03)
  //  Every report-type visual on the page plays once when its section enters (GSAP +
  //  ScrollTrigger): metric chips count up, the small retention grid fills in, the replay
  //  progress runs, flags switch on and count their rollout, the alert slides in, warehouse
  //  syncs tick off, the retention terminal types its lines and the result band counts.
  //  Things other blocks already animate ([data-dash], .counter-item, dither, waves) are
  //  left alone. Reduced motion or no GSAP: the static markup is the final state.
  // =============================================
  const initReportsThree = () => {
    if (!document.body.classList.contains("home-three") || !hasGsap || reduceMotion || typeof ScrollTrigger === "undefined") return;
    const NUM = /-?\d[\d,]*(?:\.\d+)?/;

    // count the first number inside a text-only element, keeping what is around it
    const countText = (el, opts = {}) => {
      if (!el || el.closest("[data-dash], .counter-item") || el.dataset.countReady) return null;
      const text = el.textContent;
      const m = text.match(NUM);
      if (!m) return null;
      el.dataset.countReady = "1";
      const raw = m[0];
      const end = parseFloat(raw.replace(/,/g, ""));
      const dec = raw.includes(".") ? raw.split(".")[1].length : 0;
      const comma = raw.includes(",");
      const before = text.slice(0, m.index);
      const after = text.slice(m.index + raw.length);
      const fmt = (v) => before + (comma ? Math.round(v).toLocaleString("en-US") : v.toFixed(dec)) + after;
      el.textContent = fmt(0);
      const state = { v: 0 };
      return gsap.to(state, { v: end, duration: opts.duration || 1.4, delay: opts.delay || 0, ease: "power2.out", paused: true, onUpdate: () => (el.textContent = fmt(state.v)) });
    };
    const onEnter = (trigger, fn, start = "top 80%") => ScrollTrigger.create({ trigger, start, once: true, onEnter: fn });

    // teams: metric chips rise in and count
    document.querySelectorAll(".team-tile").forEach((card, i) => {
      const chip = card.querySelector(".team-tile__chip");
      if (!chip) return;
      const tw = countText(chip.querySelector("b"), { duration: 1.2 });
      gsap.set(chip, { y: 14, opacity: 0 });
      onEnter(card, () => {
        gsap.to(chip, { y: 0, opacity: 1, duration: 0.6, delay: 0.25 + i * 0.08, ease: EASE });
        tw && tw.delay(0.35 + i * 0.08).play();
      });
    });

    // funnel steps: the bars already grow ([34]); their labels count with them
    document.querySelectorAll(".bento .steps").forEach((steps) => {
      const tws = [...steps.querySelectorAll("b")].map((b, i) => countText(b, { duration: 1.1, delay: i * 0.06 }));
      onEnter(steps, () => tws.forEach((t) => t && t.play()), "top 85%");
    });

    // retention grids outside the dashboard: cells fill in from the top-left
    document.querySelectorAll(".bento [data-cohort]").forEach((grid) => {
      onEnter(grid, () => {
        const cells = grid.querySelectorAll(".is-cell");
        gsap.fromTo(cells, { opacity: 0, scale: 0.6 }, { opacity: 1, scale: 1, duration: 0.4, ease: EASE, stagger: { each: 0.02, from: "start" } });
      });
    });

    // replay card: progress runs to its point, markers drop in, the error line appears
    document.querySelectorAll(".bento .player").forEach((player) => {
      const done = player.querySelector(".player__done");
      const marks = player.querySelectorAll(".player__mark");
      const err = player.querySelector(".player__time .is-bad");
      const cursor = player.querySelector(".player__cursor");
      gsap.set(done, { scaleX: 0, transformOrigin: "0 50%" });
      gsap.set(marks, { scale: 0 });
      if (err) gsap.set(err, { opacity: 0, x: -6 });
      onEnter(player, () => {
        const tl = gsap.timeline();
        tl.to(done, { scaleX: 1, duration: 1.3, ease: "power2.inOut" })
          .to(marks, { scale: 1, duration: 0.35, ease: "back.out(2)", stagger: 0.12 }, 0.2);
        if (cursor) tl.from(cursor, { x: -40, y: 24, duration: 1.1, ease: "power2.out" }, 0);
        if (err) tl.to(err, { opacity: 1, x: 0, duration: 0.4, ease: EASE }, 1.1);
      });
    });

    // feature flags: switches flip on in turn and the rollout counts
    document.querySelectorAll(".bento .flags").forEach((list) => {
      const rows = [...list.children];
      const plan = rows.map((li, i) => {
        const sw = li.querySelector("i");
        const on = sw && sw.classList.contains("is-on");
        if (on) sw.classList.remove("is-on");
        return { sw, on, tw: countText(li.querySelector(".mono"), { duration: 1 }), i };
      });
      gsap.set(rows, { opacity: 0, y: 10 });
      onEnter(list, () => {
        gsap.to(rows, { opacity: 1, y: 0, duration: 0.5, ease: EASE, stagger: 0.1 });
        plan.forEach(({ sw, on, tw, i }) => {
          gsap.delayedCall(0.45 + i * 0.22, () => {
            if (on) sw.classList.add("is-on");
            tw && tw.play();
          });
        });
      });
    });

    // alert: arrives like a notification, the drop counts
    document.querySelectorAll(".bento .alert-msg").forEach((msg) => {
      const tw = countText(msg.querySelector("b"), { duration: 0.9 });
      const btn = msg.querySelector(".alert-msg__btn");
      gsap.set(msg, { x: 28, opacity: 0 });
      if (btn) gsap.set(btn, { opacity: 0, y: 6 });
      onEnter(msg, () => {
        gsap.to(msg, { x: 0, opacity: 1, duration: 0.7, ease: EASE, delay: 0.15 });
        tw && tw.delay(0.5).play();
        if (btn) gsap.to(btn, { opacity: 1, y: 0, duration: 0.4, ease: EASE, delay: 0.9 });
      });
    });

    // warehouse syncs: rows land, then each check ticks
    document.querySelectorAll(".bento .syncs").forEach((list) => {
      const rows = [...list.children];
      const ticks = rows.map((li) => li.querySelector("em"));
      gsap.set(rows, { opacity: 0, x: -14 });
      gsap.set(ticks, { opacity: 0, scale: 0.8 });
      onEnter(list, () => {
        gsap.to(rows, { opacity: 1, x: 0, duration: 0.5, ease: EASE, stagger: 0.12 });
        gsap.to(ticks, { opacity: 1, scale: 1, duration: 0.4, ease: "back.out(2)", stagger: 0.18, delay: 0.5 });
      });
    });

    // closer look: the retention mini terminal prints line by line, percentages count
    document.querySelectorAll(".look-card .mini-term").forEach((term) => {
      const lines = [...term.children];
      const tws = [];
      lines.forEach((l) => {
        const em = l.querySelector("em");
        if (!em) return;
        const node = [...l.childNodes].find((n) => n.nodeType === 3 && NUM.test(n.textContent));
        if (!node) return;
        const span = document.createElement("span");
        span.textContent = node.textContent;
        node.replaceWith(span);
        tws.push(countText(span, { duration: 1 }));
      });
      gsap.set(lines, { opacity: 0, x: -8 });
      onEnter(term, () => {
        gsap.to(lines, { opacity: 1, x: 0, duration: 0.35, ease: EASE, stagger: 0.28, delay: 0.2 });
        tws.forEach((t, i) => t && t.delay(0.4 + i * 0.28).play());
      });
    });

    // result band: each claim's number counts as the band enters
    document.querySelectorAll(".cross-three .cross-cell:not(.is-cta) p > b").forEach((b, i) => {
      const tw = countText(b, { duration: 1.4 });
      if (tw) onEnter(b.closest(".cross-three"), () => tw.delay(i * 0.12).play());
    });
  };
  initReportsThree();

  // =============================================
  //  [56] initGraphs (every demo)
  //  One hook for small graphs. Each plays once when it is 88% up the viewport;
  //  data-delay="0.2" offsets the start. Without JS or with reduced motion the
  //  CSS final state shows. Numbers beside a graph use .counter-item ([06]).
  //    data-graph="cols"   children <i style="--h: …"> rise from the baseline
  //    data-graph="bars"   [data-bar] or .g-track > i grow from the left in turn
  //    data-graph="stack"  children <i> fill a stacked bar left to right
  //    data-graph="line"   the svg is drawn left to right, then [data-dot] lands
  //    data-graph="vars"   elements with inline custom properties (--w, --h, --p) grow from 0
  //    data-graph="fill"   [data-fill] grows from 0 to its CSS width (star fill)
  //    data-graph="race"   <i data-t="4.2"> bars run at one speed, so each stops at
  //                        its own time; [data-time] in the same row counts with it
  //    data-countup        (on a figure, not a graph) counts up keeping sign and unit
  // =============================================
  const initGraphs = () => {
    const graphs = document.querySelectorAll("[data-graph]");
    if (!graphs.length || !hasGsap || reduceMotion || typeof ScrollTrigger === "undefined") return;

    graphs.forEach((g) => {
      if (g.dataset.graphReady) return;
      g.dataset.graphReady = "1";
      const tl = gsap.timeline({ paused: true, delay: parseFloat(g.dataset.delay) || 0, defaults: { ease: EASE } });
      const type = g.dataset.graph;

      if (type === "cols") {
        const cols = [...g.children];
        gsap.set(cols, { scaleY: 0, transformOrigin: "50% 100%" });
        tl.to(cols, { scaleY: 1, duration: 0.8, stagger: 0.045 });
      } else if (type === "bars") {
        const bars = g.querySelectorAll("[data-bar], .g-track > i");
        gsap.set(bars, { scaleX: 0, transformOrigin: "0% 50%" });
        tl.to(bars, { scaleX: 1, duration: 1.1, stagger: 0.08 });
      } else if (type === "stack") {
        const parts = [...g.children];
        gsap.set(parts, { scaleX: 0, transformOrigin: "0% 50%" });
        tl.to(parts, { scaleX: 1, duration: 0.42, ease: "power1.inOut", stagger: 0.36 });
      } else if (type === "line") {
        const svg = g.matches("svg") ? g : g.querySelector("svg");
        const dot = g.querySelector("[data-dot]");
        gsap.set(svg, { clipPath: "inset(-10% 100% -10% 0%)" });
        if (dot) gsap.set(dot, { scale: 0 });
        tl.to(svg, { clipPath: "inset(-10% 0% -10% 0%)", duration: 1.5, ease: "power2.inOut" });
        if (dot) tl.to(dot, { scale: 1, duration: 0.35, ease: "back.out(2)" }, "-=0.1");
      } else if (type === "vars") {
        // bars drawn from inline custom properties (style="--w: 0.57"): each grows from 0
        const items = g.matches("[style*='--']") ? [g] : [...g.querySelectorAll("[style*='--']")];
        items.forEach((el, i) => {
          const from = {};
          const to = {};
          // read the authored values (style="--w: 0.57" or "--h: 84%") and tween 0 → value
          el.getAttribute("style").replace(/(--[\w-]+)\s*:\s*([\d.]+)([a-z%]*)/g, (_, name, num, unit) => {
            from[name] = "0" + unit;
            to[name] = num + unit;
          });
          if (Object.keys(to).length) tl.fromTo(el, from, { ...to, duration: 1.1 }, i * 0.1);
        });
      } else if (type === "fill") {
        tl.from(g.querySelectorAll("[data-fill]"), { width: 0, duration: 1.3, ease: "power2.out" });
      } else if (type === "race") {
        const lanes = [...g.querySelectorAll("[data-t]")];
        const longest = Math.max(...lanes.map((l) => parseFloat(l.dataset.t) || 1));
        const full = 2.2; // seconds the longest bar takes on screen
        gsap.set(lanes, { scaleX: 0, transformOrigin: "0% 50%" });
        lanes.forEach((lane) => {
          const dur = (full * (parseFloat(lane.dataset.t) || 1)) / longest;
          tl.to(lane, { scaleX: 1, duration: dur, ease: "none" }, 0);
          const label = lane.closest("li")?.querySelector("[data-time]");
          const m = label && label.textContent.trim().match(/^([\d.]+)(.*)$/);
          if (!m) return;
          const end = parseFloat(m[1]);
          const dec = (m[1].split(".")[1] || "").length;
          const p = { v: 0 };
          label.textContent = (0).toFixed(dec) + m[2];
          tl.to(p, { v: end, duration: dur, ease: "none", onUpdate: () => (label.textContent = p.v.toFixed(dec) + m[2]) }, 0);
        });
      }

      ScrollTrigger.create({ trigger: g, start: "top 88%", once: true, onEnter: () => tl.play() });
    });

    // [data-countup]: any small figure ("+12.4%", "−0.2%", "41 h", "$1.1M", "8,412") counts
    // up from zero once in view, keeping its sign, prefix, separators and unit.
    document.querySelectorAll("[data-countup]").forEach((el) => {
      if (el.dataset.countReady) return;
      const m = el.textContent.trim().match(/^([^\d]*?)(\d[\d,]*(?:\.\d+)?)(.*)$/);
      if (!m) return;
      el.dataset.countReady = "1";
      const [, pre, num, post] = m;
      const end = parseFloat(num.replace(/,/g, ""));
      const dec = (num.split(".")[1] || "").length;
      const comma = num.includes(",");
      const fmt = (v) => (comma ? v.toLocaleString("en-US", { minimumFractionDigits: dec, maximumFractionDigits: dec }) : v.toFixed(dec));
      const p = { v: 0 };
      el.textContent = pre + fmt(0) + post;
      gsap.to(p, {
        v: end,
        duration: 1.4,
        delay: parseFloat(el.dataset.delay) || 0,
        ease: "power2.out",
        scrollTrigger: { trigger: el, start: "top 90%", once: true },
        onUpdate: () => (el.textContent = pre + fmt(p.v) + post),
      });
    });
  };
  initGraphs();

  // =============================================
  //  [57] initCountdown
  //  <el data-countdown="ISO date"> with [data-cd="d|h|m|s"] numbers, optional
  //  [data-cd-bar] (width from data-countdown-start to the date), [data-cd-pct] and
  //  [data-cd-state] ("Live" once the date has passed). A changed number gets .is-tick
  //  for a short settle (CSS, off under reduced motion).
  // =============================================
  const initCountdown = () => {
    document.querySelectorAll("[data-countdown]").forEach((box) => {
      const end = Date.parse(box.dataset.countdown);
      if (Number.isNaN(end)) return;
      const start = Date.parse(box.dataset.countdownStart || "");
      const nums = {};
      box.querySelectorAll("[data-cd]").forEach((el) => (nums[el.dataset.cd] = el));
      const bar = box.querySelector("[data-cd-bar]");
      const pct = box.querySelector("[data-cd-pct]");
      const state = box.querySelector("[data-cd-state]");
      const pad = (n) => String(n).padStart(2, "0");
      let timer = 0;
      const set = (key, value) => {
        const el = nums[key];
        if (!el || el.textContent === value) return;
        el.textContent = value;
        el.classList.remove("is-tick");
        void el.offsetWidth;
        el.classList.add("is-tick");
      };
      const tick = () => {
        const left = Math.max(0, end - Date.now());
        const sec = Math.floor(left / 1000);
        set("d", String(Math.floor(sec / 86400)));
        set("h", pad(Math.floor((sec % 86400) / 3600)));
        set("m", pad(Math.floor((sec % 3600) / 60)));
        set("s", pad(sec % 60));
        if (!Number.isNaN(start) && end > start) {
          const done = Math.min(100, Math.max(0, ((Date.now() - start) / (end - start)) * 100));
          if (bar) bar.style.setProperty("--w", done.toFixed(1) + "%");
          if (pct) pct.textContent = Math.floor(done) + "% of the way";
        }
        if (!left) {
          box.classList.add("is-live");
          if (state) state.textContent = "Live";
          clearInterval(timer);
        }
      };
      tick();
      timer = setInterval(tick, 1000);
    });
  };
  initCountdown();


  // =============================================
  //  [58] initHeroField
  //  canvas[data-field] inside a positioned parent. Draws a faint dot grid once; with a
  //  fine pointer, dots near the cursor grow and turn accent and cool down over ~1s
  //  (a live click heatmap), and a press sends one ring through the grid. The frame
  //  loop runs only while something is warm, then stops. Reduced motion: static grid.
  // =============================================
  const initHeroField = () => {
    document.querySelectorAll("canvas[data-field]").forEach((canvas) => {
      const host = canvas.parentElement;
      const ctx = canvas.getContext("2d");
      if (!ctx || !host) return;
      const css = getComputedStyle(document.body);
      const ink = (css.getPropertyValue("--text-color-rgb") || "14, 14, 16").trim();
      const accent = (css.getPropertyValue("--accent-color-rgb") || "47, 85, 255").trim();
      const GAP = 22;
      const REACH = 150;
      let dots = [];
      let w = 0;
      let h = 0;
      let dpr = 1;
      let pointer = null;
      let rings = [];
      let raf = 0;
      let last = 0;

      const build = () => {
        dpr = Math.min(window.devicePixelRatio || 1, 2);
        w = host.clientWidth;
        h = host.clientHeight;
        canvas.width = w * dpr;
        canvas.height = h * dpr;
        canvas.style.width = w + "px";
        canvas.style.height = h + "px";
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        dots = [];
        // the 3D terrain ([60]) owns the bottom band of the same parent
        const band = parseFloat(getComputedStyle(host).getPropertyValue("--terrain-h")) || 0;
        const copyH = h - band;
        const cols = Math.floor(w / GAP);
        const rows = Math.floor(h / GAP);
        const ox = (w - (cols - 1) * GAP) / 2;
        const oy = (h - (rows - 1) * GAP) / 2;
        for (let r = 0; r < rows; r++) {
          for (let c = 0; c < cols; c++) {
            const x = ox + c * GAP;
            const y = oy + r * GAP;
            // quiet near the edges and behind the centred copy, so text stays clean
            const edge = Math.min(1, x / 90, (w - x) / 90, y / 70, (h - y) / 70);
            const cx = (x - w / 2) / (w * 0.34);
            const cy = (y - copyH * 0.5) / (copyH * 0.46);
            const centre = Math.min(1, Math.max(0.28, Math.hypot(cx, cy) - 0.2));
            const inBand = y > copyH ? 0.35 : 1;
            dots.push({ x, y, base: Math.max(0, edge) * centre * inBand, heat: 0 });
          }
        }
        draw();
      };

      const draw = () => {
        ctx.clearRect(0, 0, w, h);
        for (const d of dots) {
          if (d.base <= 0 && d.heat < 0.02) continue;
          if (d.heat < 0.02) {
            ctx.fillStyle = `rgba(${ink}, ${0.16 * d.base})`;
            ctx.fillRect(d.x - 1, d.y - 1, 2, 2);
          } else {
            const r = 1 + d.heat * 2.4;
            ctx.fillStyle = `rgba(${accent}, ${0.2 + 0.8 * d.heat})`;
            ctx.beginPath();
            ctx.arc(d.x, d.y, r, 0, Math.PI * 2);
            ctx.fill();
          }
        }
      };

      const frame = (t) => {
        const dt = Math.min(0.05, (t - (last || t)) / 1000);
        last = t;
        rings = rings.filter((g) => (g.age += dt) < 0.9);
        let warm = !!pointer || rings.length > 0;
        for (const d of dots) {
          let target = 0;
          if (pointer) {
            const dist = Math.hypot(d.x - pointer.x, d.y - pointer.y);
            if (dist < REACH) target = 1 - dist / REACH;
          }
          for (const g of rings) {
            const radius = g.age * 520;
            const band = Math.abs(Math.hypot(d.x - g.x, d.y - g.y) - radius);
            if (band < 16) target = Math.max(target, (1 - band / 16) * (1 - g.age / 0.9));
          }
          d.heat = Math.max(target, d.heat * Math.pow(0.04, dt));
          if (d.heat > 0.02) warm = true;
        }
        draw();
        raf = warm ? requestAnimationFrame(frame) : 0;
        if (!raf) last = 0;
      };
      const wake = () => {
        if (!raf) raf = requestAnimationFrame(frame);
      };

      build();
      new ResizeObserver(() => build()).observe(host);
      if (reduceMotion || !window.matchMedia("(hover: hover) and (pointer: fine)").matches) return;

      const at = (e) => {
        const box = canvas.getBoundingClientRect();
        return { x: e.clientX - box.left, y: e.clientY - box.top };
      };
      host.addEventListener("pointermove", (e) => {
        pointer = at(e);
        wake();
      });
      host.addEventListener("pointerleave", () => {
        pointer = null;
        wake();
      });
      host.addEventListener("pointerdown", (e) => {
        rings.push({ ...at(e), age: 0 });
        wake();
      });
      // one ring from the centre when the hero first shows, so the field is noticed
      setTimeout(() => {
        rings.push({ x: w / 2, y: (h - (parseFloat(getComputedStyle(host).getPropertyValue("--terrain-h")) || 0)) * 0.5, age: 0 });
        wake();
      }, 1400);
    });
  };
  initHeroField();

  // =============================================
  //  [59] initDashDepth
  //  [data-dash] stage with .dash: the window starts tipped back (rotateX) and settles
  //  flat as the stage scrolls up; a fine pointer leans it a few degrees toward the
  //  cursor and moves the pinned notes the other way. Off under reduced motion.
  // =============================================
  const initDashDepth = () => {
    if (!hasGsap || reduceMotion) return;
    const stage = document.querySelector("[data-dash]");
    const dash = stage && stage.querySelector(".dash");
    if (!dash) return;
    gsap.set(dash, { transformPerspective: 1800, transformOrigin: "50% 0%" });
    if (typeof ScrollTrigger !== "undefined") {
      gsap.fromTo(
        dash,
        { rotateX: 14, scale: 0.95 },
        { rotateX: 0, scale: 1, ease: "none", scrollTrigger: { trigger: stage, start: "top 95%", end: "top 25%", scrub: 0.6 } }
      );
    }
    if (!window.matchMedia("(hover: hover) and (pointer: fine)").matches) return;
    const turn = gsap.quickTo(dash, "rotateY", { duration: 0.8, ease: EASE });
    const notes = [...stage.querySelectorAll(".hero-three__note")].map((n) => ({
      x: gsap.quickTo(n, "x", { duration: 0.9, ease: EASE }),
      y: gsap.quickTo(n, "y", { duration: 0.9, ease: EASE }),
    }));
    stage.addEventListener("pointermove", (e) => {
      const box = stage.getBoundingClientRect();
      const px = (e.clientX - box.left) / box.width - 0.5;
      const py = (e.clientY - box.top) / box.height - 0.5;
      turn(px * 5);
      notes.forEach((n) => {
        n.x(px * -18);
        n.y(py * -12);
      });
    });
    stage.addEventListener("pointerleave", () => {
      turn(0);
      notes.forEach((n) => {
        n.x(0);
        n.y(0);
      });
    });
  };
  initDashDepth();
  // =============================================
  //  [60] initHeroTerrain
  //  canvas[data-terrain] inside a positioned parent: a 3D bar field drawn in
  //  perspective (hours across, weekdays into depth: when events arrive). Bars grow in
  //  once from the centre over a receding floor grid. Faces are solid and lit (top,
  //  front, side) and fade into the page with depth. With a fine pointer the camera
  //  turns toward the cursor, bars under it rise and turn accent, and a label reads
  //  that hour's count; a press sends a wave through the bars, in step with the ring
  //  of the dot field above ([58]). The frame loop runs only while something moves.
  //  Reduced motion: final frame, static.
  // =============================================
  const initHeroTerrain = () => {
    document.querySelectorAll("canvas[data-terrain]").forEach((canvas) => {
      const host = canvas.parentElement;
      const ctx = canvas.getContext("2d");
      if (!ctx || !host) return;
      const css = getComputedStyle(document.body);
      const ink = (css.getPropertyValue("--text-color-rgb") || "14, 14, 16").trim();
      const acc = (css.getPropertyValue("--accent-color-rgb") || "47, 85, 255").trim();
      const mono = (css.getPropertyValue("--ff-mono") || "monospace").trim();
      const rgbOf = (v, fb) => (v || fb).split(",").map((k) => parseFloat(k)).slice(0, 3);
      const bgRgb = rgbOf(getComputedStyle(host).getPropertyValue("--background-color-rgb"), "245, 244, 240");
      const accRgb = rgbOf(acc, "47, 85, 255");
      const white = [255, 255, 255];
      const mixRgb = (p, q, t) => p.map((v, i) => v + (q[i] - v) * t);
      const rgbStr = (c) => `rgb(${c.map((v) => Math.round(v)).join(", ")})`;
      const WAVE_SPEED = 520; // px/s, same as the dot field ring
      let waves = [];
      let lastT = 0;
      const DAYS = ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"];
      const ROWS = 7;
      const D = 9; // camera distance to the nearest row (world units)
      let cols = 24;
      let bars = [];
      let W = 0;
      let H = 0;
      let dpr = 1;
      let f = 1;
      let camH = 12;
      let cy = 0;
      let fieldH = 260;
      let yaw = 0;
      let yawTo = 0;
      let lift = 0;
      let liftTo = 0;
      let pointer = null;
      let grow = reduceMotion ? 1 : 0;
      let growStart = 0;
      let raf = 0;
      let hot = null;

      // events per hour: busy weekday afternoons, quiet nights and weekends
      const level = (hour, day) => {
        const day1 = Math.exp(-Math.pow((hour - 14) / 4.2, 2));
        const morning = 0.55 * Math.exp(-Math.pow((hour - 10) / 2.2, 2));
        const weekend = day >= 5 ? 0.45 : 1;
        const wobble = 0.08 * Math.sin(hour * 1.7 + day * 2.3) + 0.05 * Math.cos(hour * 0.6 - day);
        return Math.max(0.06, (0.1 + 0.9 * Math.max(day1, morning)) * weekend + wobble);
      };

      const build = () => {
        dpr = Math.min(window.devicePixelRatio || 1, 2);
        W = host.clientWidth;
        H = host.clientHeight;
        canvas.width = W * dpr;
        canvas.height = H * dpr;
        canvas.style.width = W + "px";
        canvas.style.height = H + "px";
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        cols = W < 768 ? 12 : 24;
        fieldH = parseFloat(getComputedStyle(host).getPropertyValue("--terrain-h")) || 260;
        // near row spans the width; field depth spans fieldH on screen
        f = (0.98 * W * D) / cols;
        camH = (fieldH - 24) / (f * (1 / D - 1 / (D + ROWS)));
        cy = H - 18 - (f * camH) / D;
        const step = 24 / cols;
        bars = [];
        for (let r = 0; r < ROWS; r++) {
          for (let c = 0; c < cols; c++) {
            const hour = Math.round(c * step);
            const v = level(hour + step / 2, r);
            bars.push({
              x: c - cols / 2 + 0.5,
              z: r + 0.5,
              v,
              heat: 0,
              bump: 0,
              label: `${DAYS[r]} ${String(hour).padStart(2, "0")}:00`,
              count: Math.round(v * 13800 * (cols === 12 ? 2 : 1) / 10) * 10,
              delay: Math.hypot((c - cols / 2) / cols, (r - ROWS / 2) / ROWS) * 0.9,
            });
          }
        }
        draw();
      };

      // world (x across, y up, z into the screen) -> screen, after the camera yaw
      const project = (x, y, z) => {
        const zc0 = ROWS / 2;
        const cos = Math.cos(yaw);
        const sin = Math.sin(yaw);
        const xr = x * cos - (z - zc0) * sin;
        const zr = x * sin + (z - zc0) * cos + zc0 + D;
        const ch = camH * (1 + lift);
        return [W / 2 + (f * xr) / zr, cy + (f * (ch - y)) / zr, zr];
      };
      const ease = (t) => 1 - Math.pow(1 - Math.min(1, Math.max(0, t)), 3);
      const poly = (pts, fill, stroke) => {
        ctx.beginPath();
        ctx.moveTo(pts[0][0], pts[0][1]);
        for (let i = 1; i < pts.length; i++) ctx.lineTo(pts[i][0], pts[i][1]);
        ctx.closePath();
        ctx.fillStyle = fill;
        ctx.fill();
        if (stroke) {
          ctx.strokeStyle = stroke;
          ctx.stroke();
        }
      };

      const draw = () => {
        ctx.clearRect(0, 0, W, H);
        ctx.lineWidth = 1;
        const half = 0.36;
        const maxH = 3.1;
        // floor grid under the bars, fading into the page with depth
        const edgeX = cols / 2;
        for (let r = 0; r <= ROWS; r++) {
          const p0 = project(-edgeX, 0, r);
          const p1 = project(edgeX, 0, r);
          ctx.strokeStyle = `rgba(${ink}, ${(0.09 * (1 - (r / ROWS) * 0.7)).toFixed(3)})`;
          ctx.beginPath();
          ctx.moveTo(p0[0], p0[1]);
          ctx.lineTo(p1[0], p1[1]);
          ctx.stroke();
        }
        ctx.strokeStyle = `rgba(${ink}, 0.06)`;
        ctx.beginPath();
        for (let c = 0; c <= cols; c++) {
          const p0 = project(c - edgeX, 0, 0);
          const p1 = project(c - edgeX, 0, ROWS);
          ctx.moveTo(p0[0], p0[1]);
          ctx.lineTo(p1[0], p1[1]);
        }
        ctx.stroke();
        const order = bars
          .map((b) => ({ b, depth: project(b.x, 0, b.z)[2] }))
          .sort((p, q) => q.depth - p.depth);
        hot = null;
        for (const { b } of order) {
          const g = ease((grow - b.delay) / 0.9);
          const hgt = Math.max(0.02, b.v * maxH * g * (1 + b.heat * 0.6) + b.bump * 0.9 * g);
          const x0 = b.x - half;
          const x1 = b.x + half;
          const z0 = b.z - half;
          const z1 = b.z + half;
          const P = (x, y, z) => project(x, y, z);
          const top = [P(x0, hgt, z0), P(x1, hgt, z0), P(x1, hgt, z1), P(x0, hgt, z1)];
          const front = [P(x0, 0, z0), P(x1, 0, z0), P(x1, hgt, z0), P(x0, hgt, z0)];
          const cam = project(b.x, 0, b.z)[0] < W / 2;
          const side = cam
            ? [P(x1, 0, z0), P(x1, 0, z1), P(x1, hgt, z1), P(x1, hgt, z0)]
            : [P(x0, 0, z0), P(x0, 0, z1), P(x0, hgt, z1), P(x0, hgt, z0)];
          // fade with depth and toward the frame edges, so the copy above stays quiet
          const sx = top[0][0];
          const edge = Math.min(1, sx / 120, (W - sx) / 120);
          const fade = Math.max(0, edge) * (1 - (b.z / ROWS) * 0.55);
          if (fade <= 0.01) continue;
          // solid lit faces: busier hours sit deeper in the accent, the bars under the
          // cursor or the wave go full accent; depth and frame edges fade into the page
          const t = Math.min(1, Math.max(b.heat, b.bump * 0.8, b.v * b.v * 0.66));
          const mat = mixRgb(white, accRgb, t);
          const face = (k) => rgbStr(mixRgb(bgRgb, mat.map((v) => v * k), fade));
          const line = `rgba(${ink}, ${(0.12 * fade * (1 - t * 0.5)).toFixed(3)})`;
          poly(side, face(0.8), line);
          poly(front, face(0.9), line);
          poly(top, face(1), line);
          if (!hot || b.heat > hot.b.heat) hot = { b, at: top[0] };
        }
        // label over the warmest bar
        if (hot && hot.b.heat > 0.55) {
          const text = `${hot.b.label} · ${hot.b.count.toLocaleString("en-US")} events`;
          ctx.font = `500 11px ${mono}`;
          const tw = ctx.measureText(text).width + 34;
          const lx = Math.min(W - tw - 8, Math.max(8, hot.at[0] - tw / 2));
          // stay inside the terrain band, clear of the copy above
          const ly = Math.max(H - fieldH - 56, hot.at[1] - 48);
          ctx.globalAlpha = Math.min(1, (hot.b.heat - 0.55) * 8);
          // stem from the card down to the bar
          ctx.strokeStyle = `rgba(${ink}, 0.2)`;
          ctx.beginPath();
          ctx.moveTo(hot.at[0], ly + 28);
          ctx.lineTo(hot.at[0], hot.at[1] - 2);
          ctx.stroke();
          ctx.fillStyle = "#fff";
          ctx.strokeStyle = `rgba(${ink}, 0.14)`;
          ctx.beginPath();
          ctx.roundRect(lx, ly, tw, 28, 7);
          ctx.fill();
          ctx.stroke();
          ctx.fillStyle = `rgb(${acc})`;
          ctx.beginPath();
          ctx.arc(lx + 13, ly + 14, 3, 0, Math.PI * 2);
          ctx.fill();
          ctx.fillStyle = `rgb(${ink})`;
          ctx.fillText(text, lx + 23, ly + 18);
          ctx.globalAlpha = 1;
        }
      };

      const frame = (now) => {
        const dt = Math.min(0.05, (now - (lastT || now)) / 1000);
        lastT = now;
        if (grow < 1) {
          grow = Math.min(1, (now - growStart) / 1000 / 1.9);
          // once grown, one wave rolls out from the busiest hour
          if (grow >= 1) {
            const peak = bars.reduce((m, b) => (b.v > m.v ? b : m), bars[0]);
            const [px, py] = project(peak.x, 0, peak.z);
            waves.push({ x: px, y: py, age: 0 });
          }
        }
        waves = waves.filter((w) => (w.age += dt) < 1.3);
        yaw += (yawTo - yaw) * 0.08;
        lift += (liftTo - lift) * 0.08;
        let moving = grow < 1 || Math.abs(yawTo - yaw) > 0.0005 || Math.abs(liftTo - lift) > 0.0005;
        for (const b of bars) {
          let target = 0;
          if (pointer) {
            const [px, py] = project(b.x, b.v * 1.3, b.z);
            const d = Math.hypot(px - pointer.x, (py - pointer.y) * 1.4);
            if (d < 130) target = 1 - d / 130;
          }
          b.heat += (target - b.heat) * 0.16;
          if (Math.abs(target - b.heat) > 0.004) moving = true;
          let bump = 0;
          if (waves.length) {
            const [bx, by] = project(b.x, 0, b.z);
            for (const w of waves) {
              const off = Math.abs(Math.hypot(bx - w.x, (by - w.y) * 1.6) - w.age * WAVE_SPEED);
              if (off < 46) bump = Math.max(bump, (1 - off / 46) * (1 - w.age / 1.3));
            }
          }
          b.bump = Math.max(bump, b.bump * Math.pow(0.02, dt));
          if (b.bump > 0.01) moving = true;
        }
        draw();
        if (waves.length) moving = true;
        raf = moving ? requestAnimationFrame(frame) : 0;
        if (!raf) lastT = 0;
      };
      const wake = () => {
        if (!raf) raf = requestAnimationFrame(frame);
      };

      build();
      new ResizeObserver(() => build()).observe(host);
      if (reduceMotion) return;

      // a press anywhere in the hero sends a wave through the bars
      host.addEventListener("pointerdown", (e) => {
        const box = canvas.getBoundingClientRect();
        waves.push({ x: e.clientX - box.left, y: e.clientY - box.top, age: 0 });
        wake();
      });

      // grow once when the hero is first on screen
      new IntersectionObserver((entries, io) => {
        if (!entries[0].isIntersecting) return;
        io.disconnect();
        setTimeout(() => {
          growStart = performance.now();
          wake();
        }, 500);
      }).observe(canvas);

      if (!window.matchMedia("(hover: hover) and (pointer: fine)").matches) return;
      host.addEventListener("pointermove", (e) => {
        const box = canvas.getBoundingClientRect();
        pointer = { x: e.clientX - box.left, y: e.clientY - box.top };
        yawTo = (pointer.x / W - 0.5) * -0.16;
        liftTo = (pointer.y / H - 0.5) * 0.18;
        wake();
      });
      host.addEventListener("pointerleave", () => {
        pointer = null;
        yawTo = 0;
        liftTo = 0;
        wake();
      });
    });
  };
  initHeroTerrain();

  // =============================================
  //  [61] initLegalToc (every demo: privacy.html, terms.html)
  //  The link of the last part whose top has passed 160px from the viewport
  //  top gets .is-active. One passive scroll listener, read in a frame.
  // =============================================
  const initLegalToc = () => {
    const toc = document.querySelector("[data-legal-toc]");
    if (!toc) return;
    const pairs = [...toc.querySelectorAll('a[href^="#"]')]
      .map((a) => [document.getElementById(a.getAttribute("href").slice(1)), a])
      .filter(([part]) => part);
    if (!pairs.length) return;
    let queued = false;
    const mark = () => {
      queued = false;
      let current = pairs[0];
      pairs.forEach((pair) => {
        if (pair[0].getBoundingClientRect().top <= 160) current = pair;
      });
      pairs.forEach(([, a]) => a.classList.toggle("is-active", a === current[1]));
    };
    window.addEventListener(
      "scroll",
      () => {
        if (!queued) {
          queued = true;
          requestAnimationFrame(mark);
        }
      },
      { passive: true }
    );
    mark();
  };
  initLegalToc();

  // =============================================
  //  [62] initPenMarks (Home 03)
  //  .pen-mark gets .is-drawn the first time it is in view; CSS draws the stroke with a
  //  clip-path. Without .js-motion (reduced motion) the stroke is simply there.
  // =============================================
  const initPenMarks = () => {
    const marks = document.querySelectorAll(".pen-mark, .pen-draw");
    if (!marks.length) return;
    if (!("IntersectionObserver" in window)) {
      marks.forEach((m) => m.classList.add("is-drawn"));
      return;
    }
    const io = new IntersectionObserver(
      (entries) => {
        entries.forEach((e) => {
          if (!e.isIntersecting) return;
          e.target.classList.add("is-drawn");
          io.unobserve(e.target);
        });
      },
      { rootMargin: "0px 0px -15% 0px" }
    );
    marks.forEach((m) => io.observe(m));
  };
  initPenMarks();

  // =============================================
  //  [63] initNotFoundPath (404 pages)
  //  [data-404-path] shows the path the visitor asked for, so they can spot a typo.
  //  [data-404-guess] offers the closest link from [data-404-pages] ("Did you mean …?") when
  //  the last part of the path is a few letters off; hidden when nothing is close.
  //  [data-404-back] goes back a page, or home when there is no page to go back to.
  //  Opened as /404.html itself, the demo text in the markup stays.
  // =============================================
  const initNotFoundPath = () => {
    const el = document.querySelector("[data-404-path]");
    const back = document.querySelector("[data-404-back]");
    back?.addEventListener("click", () => {
      if (window.history.length > 1 && document.referrer) window.history.back();
      else window.location.href = document.querySelector(".bare-page__top .brand-logo")?.href || "/";
    });
    if (!el) return;
    const { pathname, search } = window.location;
    if (/\/404(\.html)?$/.test(pathname)) return;
    el.textContent = pathname + search;

    const guess = document.querySelector("[data-404-guess]");
    const guessLink = document.querySelector("[data-404-guess-link]");
    if (!guess || !guessLink) return;
    const slug = (s) => s.toLowerCase().split(/[?#]/)[0].replace(/\/+$/, "").split("/").pop().replace(/\.html?$/, "");
    const asked = slug(pathname);
    const distance = (a, b) => {
      const row = Array.from({ length: b.length + 1 }, (_, i) => i);
      for (let i = 1; i <= a.length; i += 1) {
        let prev = i - 1;
        row[0] = i;
        for (let j = 1; j <= b.length; j += 1) {
          const keep = row[j];
          row[j] = Math.min(row[j] + 1, row[j - 1] + 1, prev + (a[i - 1] === b[j - 1] ? 0 : 1));
          prev = keep;
        }
      }
      return row[b.length];
    };
    let best = null;
    document.querySelectorAll("[data-404-pages] a[href]").forEach((a) => {
      const d = distance(asked, slug(a.getAttribute("href")));
      if (!best || d < best.d) best = { a, d };
    });
    if (asked && best && best.d <= Math.max(2, Math.floor(asked.length / 3))) {
      guessLink.href = best.a.getAttribute("href");
      guessLink.textContent = best.a.textContent.trim();
    } else {
      guess.hidden = true;
    }
  };
  initNotFoundPath();

  window.addEventListener("load", () => {
    const preloader = document.querySelector(".preloader");
    if (!preloader) {
      runPageAnimations();
      return;
    }
    if (!hasGsap || reduceMotion) {
      preloader.remove();
      runPageAnimations();
      return;
    }
    let finished = false;
    const finish = () => {
      if (finished) return;
      finished = true;
      preloader.remove();
      runPageAnimations();
    };
    gsap.to(preloader, { opacity: 0, duration: 0.5, delay: 0.2, ease: "power2.out", onComplete: finish });
    // fallback: GSAP's ticker pauses in background tabs — never leave the preloader up
    setTimeout(finish, 1200);
  });
})(jQuery);
