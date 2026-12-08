// Portfolio: no-reload filtering, progressive "load more" and an accessible lightbox.
export function initPortfolio() {
    document.querySelectorAll('[data-portfolio]').forEach(setup);
}

function setup(root) {
    const grid = root.querySelector('[data-portfolio-grid]');
    const buttons = [...root.querySelectorAll('[data-filter]')];
    const more = root.querySelector('[data-portfolio-more]');
    const remote = root.dataset.remote; // URL for server-side filtering + pagination
    const status = root.querySelector('[data-portfolio-status]');
    let current = root.dataset.initial || 'all';
    let loading = false;

    const announce = (msg) => { if (status) status.textContent = msg; };

    const setActive = (cat) => buttons.forEach((b) => b.setAttribute('aria-pressed', String(b.dataset.filter === cat)));

    const clientFilter = (cat) => {
        let shown = 0;
        // A grid may curate its own 'All' set via data-in-all; otherwise 'All' shows everything.
        const curated = !!grid.querySelector('[data-in-all]');
        grid.querySelectorAll('[data-category]').forEach((card) => {
            const match = cat === 'all' ? (!curated || card.hasAttribute('data-in-all')) : card.dataset.category === cat;
            card.classList.toggle('is-hidden', !match);
            if (match) {
                shown++;
                card.classList.add('is-entering');
                requestAnimationFrame(() => requestAnimationFrame(() => card.classList.remove('is-entering')));
            }
        });
        announce(`${shown} projects shown`);
    };

    const fetchPage = async (cat, page, append) => {
        if (loading) return;
        loading = true;
        root.setAttribute('aria-busy', 'true');
        if (more) more.disabled = true;
        try {
            const url = new URL(remote, window.location.origin);
            if (cat !== 'all') url.searchParams.set('category', cat);
            url.searchParams.set('page', page);
            const res = await fetch(url, { headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) throw new Error(res.statusText);
            const data = await res.json();
            if (append) grid.insertAdjacentHTML('beforeend', data.html);
            else grid.innerHTML = data.html;
            if (more) {
                more.hidden = !data.next_page;
                more.dataset.nextPage = data.next_page || '';
            }
            announce(`${grid.children.length} of ${data.total} projects shown`);
        } catch (e) {
            announce('Could not load projects. Please try again.');
        } finally {
            loading = false;
            root.removeAttribute('aria-busy');
            if (more) more.disabled = false;
        }
    };

    buttons.forEach((btn) => btn.addEventListener('click', () => {
        const cat = btn.dataset.filter;
        if (cat === current) return;
        current = cat;
        setActive(cat);
        if (remote) {
            fetchPage(cat, 1, false);
            const u = new URL(window.location.href);
            cat === 'all' ? u.searchParams.delete('category') : u.searchParams.set('category', cat);
            history.replaceState(null, '', u);
        } else {
            clientFilter(cat);
        }
    }));

    if (more && remote) {
        more.addEventListener('click', (e) => {
            e.preventDefault();
            const page = Number(more.dataset.nextPage);
            if (page) fetchPage(current, page, true);
        });
    }

    initLightbox(root, grid);
}

function initLightbox(root, grid) {
    const modalEl = document.getElementById('lightbox');
    if (!modalEl || !window.bootstrap) return;
    const modal = window.bootstrap.Modal.getOrCreateInstance(modalEl);
    const img = modalEl.querySelector('[data-lightbox-img]');
    const caption = modalEl.querySelector('[data-lightbox-caption]');
    let items = [];
    let index = 0;
    let opener = null;

    const show = (i) => {
        index = (i + items.length) % items.length;
        const b = items[index];
        modalEl.classList.toggle('lightbox--tall', b.dataset.tall === '1');
        img.closest('.lightbox__figure')?.scrollTo?.(0, 0);
        img.src = b.dataset.full;
        img.alt = b.querySelector('img')?.alt || '';
        caption.textContent = `${b.dataset.title} · ${index + 1} / ${items.length}`;
    };

    grid.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-lightbox]');
        if (!btn) return;
        items = [...grid.querySelectorAll('.work-card:not(.is-hidden) [data-lightbox]')];
        opener = btn;
        show(items.indexOf(btn));
        modal.show();
    });

    if (modalEl.dataset.bound) return;
    modalEl.dataset.bound = '1';
    modalEl.querySelector('[data-lightbox-prev]').addEventListener('click', () => show(index - 1));
    modalEl.querySelector('[data-lightbox-next]').addEventListener('click', () => show(index + 1));
    modalEl.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') show(index - 1);
        if (e.key === 'ArrowRight') show(index + 1);
    });
    modalEl.addEventListener('hidden.bs.modal', () => { img.removeAttribute('src'); opener?.focus(); });
}
