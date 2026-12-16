export function initHeader() {
    const header = document.querySelector('.site-header');
    if (!header) return;

    let lastY = 0;
    const onScroll = () => {
        const y = window.scrollY;
        header.classList.toggle('is-scrolled', y > 24);
        // Hide on scroll down, reveal on scroll up (never while a menu is open)
        const menuOpen = header.querySelector('.mega.is-open');
        header.classList.toggle('is-hidden', !menuOpen && y > 400 && y > lastY + 4);
        if (y < lastY - 4 || y < 400) header.classList.remove('is-hidden');
        lastY = y;
    };
    // Next frame, so reading the scroll position doesn't force a layout during startup.
    requestAnimationFrame(() => { lastY = window.scrollY; onScroll(); });
    window.addEventListener('scroll', onScroll, { passive: true });

    // Accessible services dropdown: click / keyboard toggles, hover on fine pointers
    document.querySelectorAll('[data-mega]').forEach((wrap) => {
        const btn = wrap.querySelector('[data-mega-toggle]');
        const panel = wrap.querySelector('.mega');
        if (!btn || !panel) return;
        const set = (open) => {
            btn.setAttribute('aria-expanded', String(open));
            panel.classList.toggle('is-open', open);
        };
        btn.addEventListener('click', () => set(btn.getAttribute('aria-expanded') !== 'true'));
        if (window.matchMedia('(hover: hover)').matches) {
            let t;
            wrap.addEventListener('mouseenter', () => { clearTimeout(t); set(true); });
            wrap.addEventListener('mouseleave', () => { t = setTimeout(() => set(false), 120); });
        }
        wrap.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') { set(false); btn.focus(); }
        });
        document.addEventListener('click', (e) => { if (!wrap.contains(e.target)) set(false); });
        wrap.addEventListener('focusout', (e) => { if (!wrap.contains(e.relatedTarget)) set(false); });
    });
}
