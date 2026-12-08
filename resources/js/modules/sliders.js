// Swiper is loaded only on pages that contain a slider.
export async function initSliders() {
    const els = document.querySelectorAll('[data-swiper]');
    if (!els.length) return;
    const [{ default: Swiper }, { Navigation, A11y, Keyboard }] = await Promise.all([import('swiper'), import('swiper/modules')]);
    await import('swiper/css');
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
