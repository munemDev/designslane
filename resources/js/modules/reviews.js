// Reviews page: client-side search + platform filter (same as reference search box, plus filter)
export function initReviews() {
    const root = document.querySelector('[data-reviews]');
    if (!root) return;
    const input = root.querySelector('[data-reviews-search]');
    const buttons = [...root.querySelectorAll('[data-reviews-platform]')];
    const cards = [...root.querySelectorAll('[data-review]')];
    const empty = root.querySelector('[data-reviews-empty]');
    const status = root.querySelector('[data-reviews-status]');
    let platform = 'all';

    const apply = () => {
        const q = (input?.value || '').trim().toLowerCase();
        let n = 0;
        cards.forEach((c) => {
            const ok = (platform === 'all' || c.dataset.platform === platform) && (!q || c.textContent.toLowerCase().includes(q));
            c.hidden = !ok;
            if (ok) n++;
        });
        if (empty) empty.hidden = n > 0;
        if (status) status.textContent = `${n} reviews shown`;
    };
    input?.addEventListener('input', apply);
    buttons.forEach((b) => b.addEventListener('click', () => {
        platform = b.dataset.reviewsPlatform;
        buttons.forEach((x) => x.setAttribute('aria-pressed', String(x === b)));
        apply();
    }));
}
