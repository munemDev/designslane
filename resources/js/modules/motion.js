// Purposeful, lightweight motion. Everything is skipped for prefers-reduced-motion.
// The hero entrance is pure CSS (see "Hero entrance" in _sections.scss) so it starts with the
// first paint instead of waiting for JavaScript.
const reduce = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

export function initMotion() {
    const counters = document.querySelectorAll('[data-count]');
    const reveals = document.querySelectorAll('[data-reveal]');

    if (reduce()) {
        counters.forEach((el) => (el.textContent = el.dataset.count));
        return;
    }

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

    if (counters.length) initCounters(counters);
    initHeroDrift();
}

/** Count up from 0 once the number scrolls into view. */
function initCounters(counters) {
    const DURATION = 1600;
    const run = (el) => {
        const target = Number(el.dataset.count) || 0;
        let start;
        const tick = (now) => {
            start ??= now;
            const t = Math.min((now - start) / DURATION, 1);
            el.textContent = Math.round(target * (1 - (1 - t) ** 3)).toLocaleString();
            if (t < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    };
    const io = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            io.unobserve(entry.target);
            run(entry.target);
        });
    }, { rootMargin: '0px 0px -10% 0px' });
    counters.forEach((el) => { el.textContent = '0'; io.observe(el); });
}

/** Gentle depth on scroll: the homepage hero video drifts slower than the page. */
function initHeroDrift() {
    const media = document.querySelector('[data-hero-media]');
    const section = media?.closest('.hero');
    if (!section) return;
    let queued = false;
    const update = () => {
        queued = false;
        const progress = Math.min(Math.max(window.scrollY / section.offsetHeight, 0), 1);
        // `translate` is separate from `transform`, which the CSS entrance animates.
        media.style.translate = `0 ${(progress * 12).toFixed(2)}%`;
    };
    window.addEventListener('scroll', () => {
        if (queued) return;
        queued = true;
        requestAnimationFrame(update);
    }, { passive: true });
}
