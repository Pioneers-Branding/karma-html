(() => {
  const $$ = (s) => [...document.querySelectorAll(s)], calm = matchMedia("(prefers-reduced-motion: reduce)").matches, root = document.documentElement;
  const button = document.querySelector(".pulse"); button.onclick = () => dispatchEvent(new Event("karma:pulse"));
  $$("[data-film]").forEach((b) => (b.onclick = () => {
    const box = document.createElement("div"), f = document.createElement("iframe"); box.className = "on"; f.title = b.getAttribute("aria-label"); f.allow = "autoplay; encrypted-media; picture-in-picture; fullscreen"; f.allowFullscreen = true;
    f.src = `https://www.youtube-nocookie.com/embed/${b.dataset.film}?autoplay=1&rel=0`; box.append(f); b.replaceWith(box); f.focus();
  }));
  $$(".ring figure").forEach((f, n) => f.style.setProperty("--n", n));
  if (calm) return;

  root.classList.add("nh-js");
  const seen = new IntersectionObserver((es) => es.forEach((e) => { if (e.isIntersecting) { e.target.classList.add("in"); seen.unobserve(e.target); } }), { rootMargin: "0px 0px -8% 0px" });
  for (const s of [".day-head > *", ".day li", ".treat h2", ".treat li", ".doc .nh-wrap > div > *", ".heard h2", ".cover .nh-wrap > div > *", ".cover li", ".places li", ".his > *", ".start .nh-wrap > div > *"])
    $$(s).forEach((e) => { e.classList.add("rise"); e.style.setProperty("--d", Math.min([...e.parentNode.children].indexOf(e), 8)); seen.observe(e); });

  const room = document.querySelector(".room"), rooms = document.querySelector(".rooms"), ring = document.querySelector(".ring"), land = document.querySelector(".land"), dusk = document.querySelector(".stage .desert"); let queued = false;
  const paint = () => {
    queued = false; const h = innerHeight, a = room.getBoundingClientRect(), b = rooms.getBoundingClientRect(), g = Math.min(1, Math.max(0, (h * 0.35 - a.top) / (a.height - h * 0.85)));
    room.style.setProperty("--g", 1 - (1 - g) ** 2);
    if (scrollY < h * 1.2) dusk.style.setProperty("--p", Math.min(1, scrollY / h));
    const l = land.getBoundingClientRect(); if (l.top < h && l.bottom > 0) land.style.setProperty("--p", Math.min(1, (h - l.top) / h));
    if (b.top < h && b.bottom > 0) ring.style.setProperty("--turn", `${(-(h - b.top) / (h + b.height)) * 200 + 10}deg`);
  };
  addEventListener("scroll", () => { if (!queued) { queued = true; requestAnimationFrame(paint); } }, { passive: true }); addEventListener("resize", paint); paint();

  if (matchMedia("(hover: hover)").matches) $$("[data-tilt]").forEach((e) => {
    e.onpointermove = (p) => { const r = e.getBoundingClientRect(); e.style.setProperty("--tx", (p.clientX - r.left) / r.width - 0.5); e.style.setProperty("--ty", (p.clientY - r.top) / r.height - 0.5); };
    e.onpointerleave = () => { e.style.removeProperty("--tx"); e.style.removeProperty("--ty"); };
  });
})();
