// Purposeful, lightweight motion. Everything is skipped for prefers-reduced-motion.
const reduce = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

export async function initMotion() {
    const counters = document.querySelectorAll('[data-count]');
    const reveals = document.querySelectorAll('[data-reveal]');
    const parallax = document.querySelectorAll('[data-parallax]');
    const hero = document.querySelector('[data-hero]');

    if (reduce()) {
        counters.forEach((el) => (el.textContent = el.dataset.count));
        return;
    }

    // Reveal via IntersectionObserver (no GSAP needed, keeps main bundle small)
    if (reveals.length) {
        document.documentElement.classList.add('js-motion');
        const io = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const delay = Number(el.dataset.revealDelay || 0);
                setTimeout(() => el.classList.add('is-revealed'), delay);
                io.unobserve(el);
            });
        }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
        reveals.forEach((el) => io.observe(el));
    }

    if (!counters.length && !parallax.length && !hero) return;

    const [{ gsap }, { ScrollTrigger }] = await Promise.all([import('gsap'), import('gsap/ScrollTrigger')]);
    gsap.registerPlugin(ScrollTrigger);

    if (hero) heroIntro(gsap, hero);

    counters.forEach((el) => {
        const target = Number(el.dataset.count) || 0;
        const obj = { v: 0 };
        el.textContent = '0';
        ScrollTrigger.create({
            trigger: el,
            start: 'top 90%',
            once: true,
            onEnter: () => gsap.to(obj, { v: target, duration: 1.6, ease: 'power2.out', onUpdate: () => (el.textContent = Math.round(obj.v).toLocaleString()) }),
        });
    });

    parallax.forEach((el) => {
        const amount = Number(el.dataset.parallax) || 40;
        gsap.fromTo(el, { yPercent: -amount / 10 }, { yPercent: amount / 10, ease: 'none', scrollTrigger: { trigger: el.parentElement, start: 'top bottom', end: 'bottom top', scrub: true } });
    });
}

/** Cinematic hero entrance: masked headline lines, accent underline draw, staggered form + trust badges. */
function heroIntro(gsap, hero) {
    const section = hero.closest('.hero');
    const lines = hero.querySelectorAll('[data-hero-line]');

    // Service-page heroes use the simpler fade-up.
    if (!lines.length) {
        gsap.from(hero.querySelectorAll('[data-hero-item]'), { y: 40, opacity: 0, duration: 1.1, ease: 'power3.out', stagger: 0.12, delay: 0.1, clearProps: 'all' });
        return;
    }

    const media = section?.querySelector('[data-hero-media]');
    const accent = hero.querySelector('.hero__accent');
    const fades = hero.querySelectorAll('[data-hero-fade]');
    const trust = hero.querySelectorAll('[data-hero-trust]');

    gsap.set(lines, { yPercent: 110, opacity: 1 });
    gsap.set(fades, { y: 24, opacity: 0 });
    gsap.set(trust, { y: 14, opacity: 0 });
    if (accent) accent.style.setProperty('--accent-scale', '0');
    document.documentElement.classList.add('hero-ready');

    const tl = gsap.timeline({ defaults: { ease: 'power4.out' }, delay: 0.15 });
    if (media) tl.fromTo(media, { scale: 1.08 }, { scale: 1, duration: 2.4, ease: 'power2.out' }, 0);
    tl.to(lines, { yPercent: 0, duration: 1.15, stagger: 0.12 }, 0.1)
      .to(fades, { y: 0, opacity: 1, duration: 0.9, stagger: 0.1, ease: 'power3.out', clearProps: 'transform' }, 0.55)
      .to(trust, { y: 0, opacity: 1, duration: 0.6, stagger: 0.06, ease: 'power2.out', clearProps: 'transform' }, 0.9);
    if (accent) {
        const s = { v: 0 };
        tl.to(s, { v: 1, duration: 0.9, ease: 'power3.inOut', onUpdate: () => accent.style.setProperty('--accent-scale', s.v) }, 0.75);
    }

    // Gentle depth on scroll: video drifts slower than the page.
    if (media && section) {
        gsap.to(media, { yPercent: 12, ease: 'none', scrollTrigger: { trigger: section, start: 'top top', end: 'bottom top', scrub: true } });
    }
}