// "New or existing business?" popup.
// - Opens shortly after someone lands on any page, and keeps opening until they answer.
// - It can only be closed by choosing an answer (static backdrop, Esc disabled, no close button).
// - The answer is remembered and sent with the logo brief (business_stage), so it's asked only once.
// - Homepage hero form: if the visitor hasn't answered yet, the popup opens on submit and
//   the form continues to the brief as soon as they choose.
// Without JavaScript nothing changes: the hero form goes straight to the brief.

const CHOICE_KEY = 'ds.businessStage';
const STAGES = ['new', 'existing'];
const OPEN_DELAY = 900; // let the page and hero animation settle first

const store = (area) => {
    try { return window[area]; } catch { return null; } // storage can be blocked (privacy mode)
};
const getChoice = () => {
    const v = store('localStorage')?.getItem(CHOICE_KEY);
    return STAGES.includes(v) ? v : null;
};

export function initHeroBrief() {
    // Logo brief: fill business_stage from an earlier answer if the URL didn't carry one.
    const briefStage = document.querySelector('form [name="business_stage"]:not([data-stage-input])');
    if (briefStage && !briefStage.value && getChoice()) briefStage.value = getChoice();

    const form = document.querySelector('[data-hero-form]');
    const input = form?.querySelector('[data-autofocus]');
    const stageInput = form?.querySelector('[data-stage-input]');

    // Desktop only, so phones don't open the keyboard over the hero.
    const desktop = window.matchMedia('(min-width: 992px) and (pointer: fine)').matches;
    if (input && desktop && !location.hash && window.scrollY < 80) input.focus({ preventScroll: true });

    const modalEl = document.querySelector('[data-stage-modal]');
    if (!modalEl || !window.bootstrap?.Modal) return;
    const modal = window.bootstrap.Modal.getOrCreateInstance(modalEl);
    let pendingSubmit = false; // opened from the hero form
    let submitting = false;

    const submitHero = (stage) => {
        submitting = true;
        stageInput.value = stage;
        stageInput.disabled = false;
        form.submit();
    };

    modalEl.querySelectorAll('[data-stage]').forEach((btn) => btn.addEventListener('click', () => {
        const stage = btn.dataset.stage;
        store('localStorage')?.setItem(CHOICE_KEY, stage);
        btn.classList.add('is-chosen');
        document.dispatchEvent(new CustomEvent('business-stage', { detail: { stage } }));
        if (pendingSubmit && form) submitHero(stage);
        else modal.hide();
    }));

    // From the hero form (keyboard flow) focus the first answer; on arrival Bootstrap focuses the dialog itself,
    // so no button looks pre-selected.
    modalEl.addEventListener('shown.bs.modal', () => { if (pendingSubmit) modalEl.querySelector('[data-stage]')?.focus(); });

    if (form && stageInput) {
        form.addEventListener('submit', (e) => {
            if (submitting) return;
            e.preventDefault();
            if (!form.reportValidity()) return;
            if (!input.value.trim()) { input.value = ''; form.reportValidity(); return; }
            const known = getChoice();
            if (known) return submitHero(known);
            pendingSubmit = true;
            modal.show();
        });
        // Back button (bfcache): allow submitting again.
        window.addEventListener('pageshow', () => { submitting = false; stageInput.disabled = true; });
    }

    // On arrival: every page until answered.
    if (getChoice()) return;
    const ask = () => {
        if (getChoice() || modalEl.classList.contains('show')) return;
        // Someone already ordering a package isn't interrupted: ask once they close the order form.
        const order = document.querySelector('[data-order-modal].show');
        if (order) { order.addEventListener('hidden.bs.modal', ask, { once: true }); return; }
        // Close the mobile menu or another dialog first, so the question is never stacked behind them.
        document.querySelectorAll('.modal.show, .offcanvas.show').forEach((el) => {
            const C = el.classList.contains('modal') ? window.bootstrap.Modal : window.bootstrap.Offcanvas;
            C.getInstance(el)?.hide();
        });
        modal.show();
    };
    setTimeout(ask, OPEN_DELAY);
}
