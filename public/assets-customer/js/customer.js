/* DEMENSI STUDIO — customer motion layer (GSAP + ScrollTrigger + Lenis).
   Everything degrades gracefully: no GSAP / reduced motion = static, fully usable page. */
(() => {
    const d = document,
        root = d.documentElement;
    const $ = (s, c = d) => [...c.querySelectorAll(s)];
    const reduce = matchMedia("(prefers-reduced-motion: reduce)").matches;
    const fine = matchMedia("(hover:hover) and (pointer:fine)").matches;
    const ok = !reduce && window.gsap && window.ScrollTrigger;

    // ---- nav state
    const nav = d.getElementById("ds-nav");
    const onScroll = () =>
        nav && nav.classList.toggle("is-scrolled", scrollY > 30);
    addEventListener("scroll", onScroll, { passive: true });
    onScroll();

    // ---- loader (first visit per session only)
    const loader = d.getElementById("ds-loader");
    let introPlayed = false;
    const finishLoader = () => {
        try {
            sessionStorage.setItem("dsSeen", "1");
        } catch (e) {}
        if (loader) {
            loader.classList.add("is-done");
            setTimeout(() => loader.remove(), 1000);
        }
        setTimeout(playIntro, loader ? 350 : 0);
    };

    // ---- page curtain between pages
    const curtain = d.getElementById("ds-curtain");
    addEventListener(
        "pageshow",
        () => curtain && curtain.classList.remove("is-on"),
    );
    if (!reduce && curtain)
        d.addEventListener("click", (e) => {
            const a = e.target.closest("a[href]");
            if (
                !a ||
                e.defaultPrevented ||
                e.metaKey ||
                e.ctrlKey ||
                e.shiftKey ||
                a.target === "_blank" ||
                a.hasAttribute("download")
            )
                return;
            const u = new URL(a.href, location.href);
            if (
                u.origin !== location.origin ||
                (u.pathname === location.pathname && u.hash)
            )
                return;
            e.preventDefault();
            curtain.classList.add("is-on");
            setTimeout(() => (location.href = a.href), 480);
        });

    if (!ok) {
        // static fallback
        const t = loader ? 900 : 0;
        setTimeout(finishLoader, t);
        return;
    }
    gsap.registerPlugin(ScrollTrigger);
    root.classList.add("js-anim");

    // ---- smooth scroll
    let lenis = null;
    if (window.Lenis) {
        lenis = new Lenis({
            duration: 1.1,
            smoothWheel: true,
            wheelMultiplier: 0.9,
        });
        lenis.on("scroll", ScrollTrigger.update);
        gsap.ticker.add((t) => lenis.raf(t * 1000));
        gsap.ticker.lagSmoothing(0);
        $('a[href^="#"]').forEach((a) =>
            a.addEventListener("click", (e) => {
                const id = a.getAttribute("href");
                if (id.length < 2) return;
                const el = d.querySelector(id);
                if (!el) return;
                e.preventDefault();
                lenis.scrollTo(el, { offset: -50, duration: 1.4 });
            }),
        );
    }

    // ---- split text into masked words (keeps <em>/<br>)
    const split = (el) => {
        const walker = d.createTreeWalker(el, NodeFilter.SHOW_TEXT),
            nodes = [];
        while (walker.nextNode()) nodes.push(walker.currentNode);
        nodes.forEach((n) => {
            const frag = d.createDocumentFragment();
            n.textContent.split(/(\s+)/).forEach((p) => {
                if (!p) return;
                if (/^\s+$/.test(p))
                    return frag.appendChild(d.createTextNode(" "));
                const o = d.createElement("span"),
                    i = d.createElement("span");
                o.className = "w";
                i.textContent = p;
                o.appendChild(i);
                frag.appendChild(o);
            });
            n.parentNode.replaceChild(frag, n);
        });
        return $(".w > span", el);
    };

    const heroWords = $('[data-split="hero"]').flatMap(split);
    gsap.set(heroWords, { yPercent: 115, rotate: 4 });
    const stageLayers = $("[data-stage] .layer");
    gsap.set(stageLayers, { opacity: 0, y: 40, scale: 0.94 });

    function playIntro() {
        if (introPlayed) return;
        introPlayed = true;
        const tl = gsap.timeline({ defaults: { ease: "power4.out" } });
        tl.to(
            heroWords,
            { yPercent: 0, rotate: 0, duration: 1.25, stagger: 0.12 },
            0,
        )
            .to(
                "[data-hero-in]",
                {
                    opacity: 1,
                    y: 0,
                    duration: 1,
                    stagger: 0.12,
                    clearProps: "transform",
                },
                0.45,
            )
            .to(
                stageLayers,
                {
                    opacity: 1,
                    y: 0,
                    scale: 1,
                    duration: 1.4,
                    stagger: 0.14,
                    ease: "expo.out",
                },
                0.3,
            );
        gsap.set("[data-hero-in]", { y: 28 });
    }

    // ---- scroll reveals
    $("[data-reveal]").forEach((el) =>
        gsap.fromTo(
            el,
            { opacity: 0, y: 46 },
            {
                opacity: 1,
                y: 0,
                duration: 1.1,
                ease: "power3.out",
                scrollTrigger: { trigger: el, start: "top 88%", once: true },
            },
        ),
    );
    $("[data-stagger]").forEach((box) =>
        gsap.fromTo(
            box.children,
            { opacity: 0, y: 40 },
            {
                opacity: 1,
                y: 0,
                duration: 0.95,
                stagger: 0.11,
                ease: "power3.out",
                scrollTrigger: { trigger: box, start: "top 85%", once: true },
            },
        ),
    );
    $('[data-split]:not([data-split="hero"])').forEach((el) => {
        const w = split(el);
        gsap.set(w, { yPercent: 110 });
        gsap.to(w, {
            yPercent: 0,
            duration: 1.1,
            stagger: 0.07,
            ease: "power4.out",
            scrollTrigger: { trigger: el, start: "top 85%", once: true },
        });
    });
    // scrubbed word-by-word fill (animated typography)
    $("[data-scrub-words]").forEach((el) => {
        const w = split(el);
        gsap.fromTo(
            w,
            { opacity: 0.16 },
            {
                opacity: 1,
                stagger: 0.06,
                ease: "none",
                scrollTrigger: {
                    trigger: el,
                    start: "top 78%",
                    end: "bottom 45%",
                    scrub: 0.6,
                },
            },
        );
    });
    // cinematic image reveals
    $("[data-clip]").forEach((el) => {
        const img = el.querySelector("img,.ph");
        const tl = gsap.timeline({
            scrollTrigger: { trigger: el, start: "top 90%", once: true },
        });
        tl.fromTo(
            el,
            { clipPath: "inset(100% 0 0 0)" },
            {
                clipPath: "inset(0% 0 0 0)",
                duration: 1.3,
                ease: "power4.inOut",
            },
        );
        if (img)
            tl.fromTo(
                img,
                { scale: 1.35 },
                { scale: 1, duration: 1.6, ease: "power3.out" },
                0,
            );
    });
    // layered parallax
    $("[data-parallax]").forEach((el) =>
        gsap.to(el, {
            y: -+el.dataset.parallax * 160,
            ease: "none",
            scrollTrigger: {
                trigger: el.parentElement || el,
                start: "top bottom",
                end: "bottom top",
                scrub: true,
            },
        }),
    );
    // fanned process stack
    $("[data-fan]").forEach((el, i) =>
        gsap.fromTo(
            el,
            { rotateX: -28, y: 90, opacity: 0, transformPerspective: 900 },
            {
                rotateX: 0,
                y: 0,
                opacity: 1,
                duration: 1.2,
                ease: "power3.out",
                scrollTrigger: { trigger: el, start: "top 90%", once: true },
            },
        ),
    );
    // cinematic section transition: sections lift away slightly as the next arrives
    $("[data-lift]").forEach((el) =>
        gsap.to(el, {
            scale: 0.97,
            opacity: 0.55,
            ease: "none",
            scrollTrigger: {
                trigger: el,
                start: "bottom 70%",
                end: "bottom top",
                scrub: true,
            },
        }),
    );
    // line draw
    $("[data-draw]").forEach((el) =>
        gsap.fromTo(
            el,
            { scaleX: 0 },
            {
                scaleX: 1,
                transformOrigin: "left",
                duration: 1.4,
                ease: "power3.inOut",
                scrollTrigger: { trigger: el, start: "top 92%", once: true },
            },
        ),
    );

    // ---- pointer-driven depth (desktop only)
    if (fine) {
        $("[data-tilt]").forEach((el) => {
            const max = +el.dataset.tilt || 6;
            el.addEventListener("pointermove", (e) => {
                const r = el.getBoundingClientRect(),
                    x = (e.clientX - r.left) / r.width - 0.5,
                    y = (e.clientY - r.top) / r.height - 0.5;
                el.style.setProperty("--mx", (x + 0.5) * 100 + "%");
                el.style.setProperty("--my", (y + 0.5) * 100 + "%");
                gsap.to(el, {
                    rotationY: x * max,
                    rotationX: -y * max,
                    transformPerspective: 900,
                    duration: 0.45,
                    ease: "power2.out",
                });
            });
            el.addEventListener("pointerleave", () =>
                gsap.to(el, {
                    rotationX: 0,
                    rotationY: 0,
                    duration: 0.8,
                    ease: "power3.out",
                }),
            );
        });
        $("[data-magnetic]").forEach((el) => {
            el.addEventListener("pointermove", (e) => {
                const r = el.getBoundingClientRect();
                gsap.to(el, {
                    x: (e.clientX - r.left - r.width / 2) * 0.22,
                    y: (e.clientY - r.top - r.height / 2) * 0.32,
                    duration: 0.4,
                    ease: "power3.out",
                });
            });
            el.addEventListener("pointerleave", () =>
                gsap.to(el, {
                    x: 0,
                    y: 0,
                    duration: 0.9,
                    ease: "elastic.out(1,.4)",
                }),
            );
        });
        $("[data-stage]").forEach((stage) => {
            const host = stage.closest("section") || stage,
                layers = $(".layer[data-depth]", stage);
            host.addEventListener("pointermove", (e) => {
                const r = host.getBoundingClientRect(),
                    nx = (e.clientX - r.left) / r.width - 0.5,
                    ny = (e.clientY - r.top) / r.height - 0.5;
                gsap.to(stage, {
                    rotationY: nx * 14,
                    rotationX: -ny * 10,
                    transformPerspective: 1100,
                    duration: 1,
                    ease: "power2.out",
                });
                layers.forEach((l) =>
                    gsap.to(l.firstElementChild || l, {
                        x: nx * l.dataset.depth * 38,
                        y: ny * l.dataset.depth * 26,
                        duration: 1.1,
                        ease: "power2.out",
                    }),
                );
            });
        });
        $(".spot").forEach((el) =>
            el.addEventListener("pointermove", (e) => {
                const r = el.getBoundingClientRect();
                el.style.setProperty("--x", e.clientX - r.left + "px");
                el.style.setProperty("--y", e.clientY - r.top + "px");
            }),
        );
    }

    // ---- live "open now" badge (WIB)
    $("[data-open-now]").forEach((el) => {
        const [oh, om] = el.dataset.open.split(":").map(Number),
            [ch, cm] = el.dataset.close.split(":").map(Number);
        const p = new Intl.DateTimeFormat("en-GB", {
            timeZone: "Asia/Jakarta",
            hour: "2-digit",
            minute: "2-digit",
            hour12: false,
        }).formatToParts(new Date());
        const now =
            +p.find((x) => x.type === "hour").value * 60 +
            +p.find((x) => x.type === "minute").value;
        const open = now >= oh * 60 + om && now < ch * 60 + cm;
        el.classList.toggle("is-open", open);
        el.querySelector("span").textContent = open
            ? "Open now"
            : "Closed right now";
    });

    // kick off
    if (loader) setTimeout(finishLoader, 1250);
    else finishLoader();
    addEventListener("load", () => ScrollTrigger.refresh());
})();
