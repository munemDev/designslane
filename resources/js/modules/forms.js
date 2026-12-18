// Lead forms: progressive AJAX submit with server-side validation feedback.
const UTM_KEYS = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'fbclid'];

export function captureUtm() {
    try {
        const params = new URLSearchParams(window.location.search);
        const found = {};
        UTM_KEYS.forEach((k) => { if (params.get(k)) found[k] = params.get(k).slice(0, 150); });
        if (Object.keys(found).length) sessionStorage.setItem('dc_utm', JSON.stringify(found));
        const stored = sessionStorage.getItem('dc_utm');
        if (stored) document.querySelectorAll('input[name="utm"]').forEach((i) => (i.value = stored));
    } catch (e) { /* storage disabled */ }
}

export function initForms() {
    document.querySelectorAll('form[data-ajax-form]').forEach((form) => {
        form.addEventListener('submit', async (e) => {
            if (!form.checkValidity()) {
                e.preventDefault();
                form.classList.add('was-validated');
                form.querySelector(':invalid')?.focus();
                return;
            }
            e.preventDefault();
            const btn = form.querySelector('[type="submit"]');
            const alertBox = form.querySelector('[data-form-alert]');
            if (btn.disabled) return; // duplicate submit guard
            const label = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span> Sending…';
            clearErrors(form);

            try {
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    body: new FormData(form),
                });
                const data = await res.json().catch(() => ({}));
                if (res.ok) {
                    if (data.redirect) { window.location.href = data.redirect; return; }
                    showAlert(alertBox, 'success', data.message || 'Thanks! Your brief has been sent.');
                    form.reset();
                    form.classList.remove('was-validated');
                    captureUtm();
                    form.dispatchEvent(new CustomEvent('ajax-form:success', { detail: { message: data.message } }));
                } else if (res.status === 422 && data.errors) {
                    showErrors(form, data.errors);
                    showAlert(alertBox, 'error', 'Please check the highlighted fields.');
                } else if (res.status === 429) {
                    showAlert(alertBox, 'error', 'Too many attempts. Please wait a minute and try again.');
                } else if (res.status === 419) {
                    showAlert(alertBox, 'error', 'Your session expired. Please refresh the page and try again.');
                } else {
                    showAlert(alertBox, 'error', data.message || 'Something went wrong. Please try again or email us directly.');
                }
            } catch (err) {
                showAlert(alertBox, 'error', 'Network error. Please check your connection and try again.');
            } finally {
                btn.disabled = false;
                btn.innerHTML = label;
            }
        });
    });
}

function clearErrors(form) {
    form.querySelectorAll('.is-invalid').forEach((el) => el.classList.remove('is-invalid'));
    form.querySelectorAll('[data-error-for]').forEach((el) => (el.textContent = ''));
}

function showErrors(form, errors) {
    let first = null;
    Object.entries(errors).forEach(([name, messages]) => {
        const field = form.querySelector(`[name="${name}"]`);
        const fb = form.querySelector(`[data-error-for="${name}"]`);
        if (field) { field.classList.add('is-invalid'); first ??= field; }
        if (fb) fb.textContent = messages[0];
    });
    first?.focus();
}

function showAlert(box, type, message) {
    if (!box) return;
    box.className = `alert-inline alert-inline--${type} mb-3`;
    box.innerHTML = `<i class="bi ${type === 'success' ? 'bi-check-circle' : 'bi-exclamation-circle'}" aria-hidden="true"></i><span></span>`;
    box.querySelector('span').textContent = message;
    box.hidden = false;
    box.focus?.();
}
