export function initPricing() {
    // "Show all features" toggles for long feature lists
    document.querySelectorAll('[data-features-toggle]').forEach((btn) => {
        const list = document.getElementById(btn.getAttribute('aria-controls'));
        btn.addEventListener('click', () => {
            const open = list.classList.toggle('is-expanded');
            btn.setAttribute('aria-expanded', String(open));
            btn.textContent = open ? 'Show fewer features' : btn.dataset.label;
        });
    });

    // Sticky pricing category nav: highlight the group in view
    const nav = document.querySelector('[data-pricing-nav]');
    if (!nav) return;
    const links = [...nav.querySelectorAll('a[href^="#"]')];
    const map = new Map(links.map((a) => [a.getAttribute('href').slice(1), a]));
    const io = new IntersectionObserver((entries) => {
        entries.forEach((en) => {
            if (!en.isIntersecting) return;
            links.forEach((a) => a.classList.remove('is-active'));
            const a = map.get(en.target.id);
            if (a) { a.classList.add('is-active'); a.scrollIntoView({ block: 'nearest', inline: 'center', behavior: 'smooth' }); }
        });
    }, { rootMargin: '-45% 0px -50% 0px' });
    map.forEach((_, id) => { const s = document.getElementById(id); if (s) io.observe(s); });
}
