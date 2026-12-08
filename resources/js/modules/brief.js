// Logo maker brief: one question per screen. Without JS the same form shows every question
// stacked with a single submit button, so it always works.
export function initBrief() {
    const root = document.querySelector('[data-qb]');
    if (!root) return;
    const form = root.querySelector('[data-qb-form]');
    const steps = [...root.querySelectorAll('[data-qb-step]')];
    const total = steps.length;
    const prev = root.querySelector('[data-qb-prev]');
    const next = root.querySelector('[data-qb-next]');
    const meter = root.querySelector('[data-qb-meter]');
    const current = root.querySelector('[data-qb-current]');
    const bar = root.querySelector('[data-qb-bar]');
    const dots = [...root.querySelectorAll('[data-qb-dots] li')];
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let index = Math.min(Math.max(Number(root.dataset.start) || 1, 1), total) - 1;

    root.classList.add('is-js');
    [prev, next, meter, root.querySelector('[data-qb-dots]')].forEach((el) => el && (el.hidden = false));

    const field = (step) => step.querySelector('input:not([type=hidden]):not([tabindex="-1"]), select, textarea');
    const errorEl = (step) => step.querySelector('[data-qb-error]');

    function setError(step, message) {
        const el = errorEl(step);
        const input = step.querySelector('.qb-field, .qb-phone');
        el.textContent = message || '';
        el.hidden = !message;
        input?.classList.toggle('is-invalid', Boolean(message));
    }

    // Client-side check for the current question; the server validates everything again.
    function validate(step) {
        const input = step.querySelector('input[required]');
        if (input) {
            const value = input.value.trim();
            if (!value) {
                setError(step, input.type === 'email' ? 'Please enter your email address.' : input.id === 'keyword' ? 'Please describe your business in a few words.' : 'Please enter your business name.');
                return false;
            }
            if (input.type === 'email' && !input.checkValidity()) {
                setError(step, 'Please enter a valid email address.');
                return false;
            }
        }
        const phone = step.querySelector('#phone');
        if (phone && phone.value.trim() && !/^[0-9()\-.\s]{5,30}$/.test(phone.value.trim())) {
            setError(step, 'Please enter a valid phone number.');
            return false;
        }
        setError(step, '');
        return true;
    }

    function show(i, dir = 1, focus = true) {
        const from = steps[index];
        index = i;
        steps.forEach((s, n) => {
            const active = n === index;
            s.classList.toggle('is-active', active);
            s.classList.remove('from-left', 'from-right');
            s.toggleAttribute('inert', !active);
            if (active && !reduce && from && from !== s) s.classList.add(dir > 0 ? 'from-right' : 'from-left');
        });
        const last = index === total - 1;
        prev.disabled = index === 0;
        next.classList.toggle('is-submit', last);
        next.setAttribute('aria-label', last ? 'Send brief' : 'Next question');
        current.textContent = String(index + 1);
        bar.style.width = `${((index + 1) / total) * 100}%`;
        dots.forEach((d, n) => { d.classList.toggle('is-done', n < index); d.classList.toggle('is-current', n === index); });
        if (focus) field(steps[index])?.focus({ preventScroll: true });
    }

    function go(delta) {
        const target = index + delta;
        if (target < 0 || target >= total) return;
        if (delta > 0 && !validate(steps[index])) { field(steps[index])?.focus(); return; }
        show(target, delta);
    }

    prev.addEventListener('click', () => go(-1));

    form.addEventListener('submit', (e) => {
        // The arrow (and Enter) moves forward until the last question, then it sends the brief.
        if (index < total - 1) { e.preventDefault(); go(1); return; }
        const bad = steps.findIndex((s) => !validate(s));
        if (bad !== -1) { e.preventDefault(); show(bad, -1); return; }
        if (form.dataset.sending) { e.preventDefault(); return; }
        form.dataset.sending = '1';
        next.disabled = true;
        next.classList.add('is-loading');
    });
    window.addEventListener('pageshow', () => { delete form.dataset.sending; next.disabled = false; next.classList.remove('is-loading'); });

    // Clear an error as soon as the visitor starts fixing it.
    steps.forEach((s) => s.addEventListener('input', () => { if (!errorEl(s).hidden) setError(s, ''); }));

    // Choosing an industry is an answer in itself: move on.
    root.querySelector('#industry')?.addEventListener('change', (e) => { if (e.target.value) setTimeout(() => go(1), 180); });

    // Alt + arrows move between questions (plain arrows stay inside the text field).
    document.addEventListener('keydown', (e) => {
        if (!e.altKey) return;
        if (e.key === 'ArrowRight') { e.preventDefault(); index < total - 1 ? go(1) : form.requestSubmit(next); }
        if (e.key === 'ArrowLeft') { e.preventDefault(); go(-1); }
    });

    show(index, 1, true);
}
