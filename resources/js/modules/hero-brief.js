// Homepage hero form: focus the business name field on load (desktop only, so phones don't
// open the keyboard over the hero), then ask "new or existing business?" before the brief.
export function initHeroBrief() {
    const form = document.querySelector('[data-hero-form]');
    if (!form) return;
    const input = form.querySelector('[data-autofocus]');
    const stageInput = form.querySelector('[data-stage-input]');
    const modalEl = document.getElementById('stageModal');

    const desktop = window.matchMedia('(min-width: 992px) and (pointer: fine)').matches;
    if (input && desktop && !location.hash && window.scrollY < 80) {
        input.focus({ preventScroll: true });
    }

    if (!modalEl || !window.bootstrap?.Modal) return;
    const modal = window.bootstrap.Modal.getOrCreateInstance(modalEl);
    const nameSlot = modalEl.querySelector('[data-stage-name]');
    let chosen = false;

    form.addEventListener('submit', (e) => {
        if (chosen) return;
        e.preventDefault();
        if (!form.reportValidity()) return;
        const name = input.value.trim();
        if (!name) { input.value = ''; form.reportValidity(); return; }
        nameSlot.textContent = name;
        modal.show();
    });

    modalEl.addEventListener('shown.bs.modal', () => modalEl.querySelector('[data-stage]')?.focus());
    modalEl.addEventListener('hidden.bs.modal', () => { if (!chosen) input.focus(); });

    modalEl.querySelectorAll('[data-stage]').forEach((btn) => btn.addEventListener('click', () => {
        chosen = true;
        stageInput.value = btn.dataset.stage;
        stageInput.disabled = false;
        btn.classList.add('is-chosen');
        form.submit();
    }));

    // Coming back with the browser's back button: allow asking again.
    window.addEventListener('pageshow', () => { chosen = false; stageInput.disabled = true; });
}
