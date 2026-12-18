// "Start now" on a package opens the order popup; forms.js submits it to /leads.
// Without JavaScript (and from old /order links) the visitor lands on /pricing?order=<package>,
// which opens the same popup.
export function initOrder() {
    const modalEl = document.querySelector('[data-order-modal]');
    if (!modalEl || !window.bootstrap?.Modal) return;

    const form = modalEl.querySelector('[data-order-form]');
    const body = modalEl.querySelector('[data-order-body]');
    const done = modalEl.querySelector('[data-order-done]');
    const modal = window.bootstrap.Modal.getOrCreateInstance(modalEl);

    const open = (link) => {
        form.elements.package_slug.value = link.dataset.order;
        modalEl.querySelector('[data-order-name]').textContent = link.dataset.orderName;
        modalEl.querySelector('[data-order-price]').textContent = link.dataset.orderPrice;
        form.querySelector('[data-form-alert]').hidden = true;
        body.hidden = false;
        done.hidden = true;
        modal.show(link);
    };

    document.addEventListener('click', (e) => {
        const link = e.target.closest?.('a[data-order]');
        if (!link || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return; // keep "open in new tab"
        e.preventDefault();
        open(link);
    });

    modalEl.addEventListener('shown.bs.modal', () => form.elements.name.focus());

    form.addEventListener('ajax-form:success', (e) => {
        modalEl.querySelector('[data-order-message]').textContent = e.detail.message;
        body.hidden = true;
        done.hidden = false;
        done.focus();
    });

    const wanted = new URLSearchParams(window.location.search).get('order');
    const link = wanted && document.querySelector(`a[data-order="${CSS.escape(wanted)}"]`);
    if (link) open(link);
}
