export function initVideos() {
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Hero background video: lazy source, pause toggle, respects reduced motion & data saver
    document.querySelectorAll('[data-bg-video]').forEach((video) => {
        const toggle = document.querySelector(`[data-video-toggle="${video.id}"]`);
        const saveData = navigator.connection && navigator.connection.saveData;
        const setIcon = () => { if (toggle) { toggle.innerHTML = video.paused ? '<i class="bi bi-play-fill"></i>' : '<i class="bi bi-pause-fill"></i>'; toggle.setAttribute('aria-label', video.paused ? 'Play background video' : 'Pause background video'); } };
        if (reduce || saveData) { setIcon(); toggle?.addEventListener('click', () => { loadSrc(video); video.paused ? video.play() : video.pause(); setIcon(); }); return; }
        // The poster shows first; the (multi-MB) video starts once everything the page needs has loaded.
        const start = () => { if (video.dataset.loaded) return; loadSrc(video); video.play().catch(() => {}); };
        const whenIdle = () => ('requestIdleCallback' in window ? requestIdleCallback(start, { timeout: 2500 }) : setTimeout(start, 600));
        if (document.readyState === 'complete') whenIdle(); else window.addEventListener('load', whenIdle, { once: true });
        video.addEventListener('play', setIcon);
        video.addEventListener('pause', setIcon);
        toggle?.addEventListener('click', () => { loadSrc(video); video.paused ? video.play() : video.pause(); });
        setIcon();
    });

    // Click-to-play testimonial videos (only one at a time)
    document.querySelectorAll('[data-video-card]').forEach((card) => {
        const video = card.querySelector('video');
        const btn = card.querySelector('[data-video-play]');
        btn?.addEventListener('click', () => {
            document.querySelectorAll('[data-video-card] video').forEach((v) => { if (v !== video) v.pause(); });
            video.controls = true;
            video.play();
        });
        video.addEventListener('play', () => card.classList.add('is-playing'));
        video.addEventListener('pause', () => card.classList.remove('is-playing'));
        video.addEventListener('ended', () => card.classList.remove('is-playing'));
    });
}

function loadSrc(video) {
    if (video.dataset.loaded) return;
    video.querySelectorAll('source[data-src]').forEach((s) => (s.src = s.dataset.src));
    video.load();
    video.dataset.loaded = '1';
}
