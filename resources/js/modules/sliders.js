// Swiper is loaded only on pages that contain a slider.
export async function initSliders() {
    const els = [...document.querySelectorAll('[data-swiper]')];
    if (!els.length) return;
    // Wait until a slider is about to scroll into view (its static layout comes from swiper/css in app.js).
    await new Promise((resolve) => {
        const io = new IntersectionObserver((entries) => {
            if (entries.some((e) => e.isIntersecting)) { io.disconnect(); resolve(); }
        }, { rootMargin: '800px 0px' });
        els.forEach((el) => io.observe(el));
    });
    const [{ default: Swiper }, { Navigation, A11y, Keyboard }] = await Promise.all([import('swiper'), import('swiper/modules')]);
    els.forEach((el) => {
        const id = el.dataset.swiper;
        new Swiper(el, {
            modules: [Navigation, A11y, Keyboard],
            slidesPerView: 1.15,
            spaceBetween: 16,
            keyboard: { enabled: true, onlyInViewport: true },
            navigation: { prevEl: `[data-swiper-prev="${id}"]`, nextEl: `[data-swiper-next="${id}"]` },
            a11y: { enabled: true },
            breakpoints: {
                576: { slidesPerView: 2.1, spaceBetween: 18 },
                992: { slidesPerView: Number(el.dataset.perView || 3), spaceBetween: 20 },
                1400: { slidesPerView: Number(el.dataset.perViewXl || el.dataset.perView || 4), spaceBetween: 24 },
            },
        });
    });
}
