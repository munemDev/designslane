// Logo maker wizard enhancements. Every step works as a normal form POST without JS.
export function initBrief() {
    const form = document.querySelector('[data-brief-form]');
    if (!form) return;
    const panel = document.querySelector('.brief-panel');

    // Prevent double submits + leave transition
    form.addEventListener('submit', (e) => {
        if (form.dataset.submitting) { e.preventDefault(); return; }
        form.dataset.submitting = '1';
        const submitter = e.submitter;
        form.querySelectorAll('button[type="submit"]').forEach((b) => (b.disabled = true));
        // keep the clicked button's name/value (disabled buttons are not submitted)
        if (submitter?.name) {
            const h = document.createElement('input');
            h.type = 'hidden'; h.name = submitter.name; h.value = submitter.value;
            form.appendChild(h);
        }
        if (submitter && submitter.dataset.loading) submitter.innerHTML = `<span class="spinner-border spinner-border-sm" aria-hidden="true"></span> ${submitter.dataset.loading}`;
        panel?.classList.add('is-leaving');
    });
    window.addEventListener('pageshow', () => { delete form.dataset.submitting; form.querySelectorAll('button[type="submit"]').forEach((b) => (b.disabled = false)); panel?.classList.remove('is-leaving'); });

    // Enforce max selections on checkbox groups
    form.querySelectorAll('[data-max]').forEach((group) => {
        const max = Number(group.dataset.max);
        const boxes = [...group.querySelectorAll('input[type="checkbox"]')];
        const sync = () => {
            const n = boxes.filter((b) => b.checked).length;
            boxes.forEach((b) => (b.disabled = !b.checked && n >= max));
            const counter = group.parentElement.querySelector('[data-max-count]');
            if (counter) counter.textContent = `${n} / ${max} selected`;
        };
        boxes.forEach((b) => b.addEventListener('change', sync));
        sync();
    });

    // Keyboard: Alt+→ next, Alt+← back (plain arrows would hijack text inputs)
    document.addEventListener('keydown', (e) => {
        if (!e.altKey) return;
        if (e.key === 'ArrowRight') form.querySelector('[data-brief-next]')?.click();
        if (e.key === 'ArrowLeft') { const back = document.querySelector('[data-brief-back]'); if (back) window.location.href = back.href; }
    });

    // File upload list + drag/drop
    const drop = form.querySelector('[data-upload]');
    if (drop) {
        const input = drop.querySelector('input[type="file"]');
        const list = form.querySelector('[data-upload-list]');
        const render = () => {
            list.innerHTML = '';
            [...input.files].forEach((f) => {
                const li = document.createElement('li');
                li.innerHTML = '<i class="bi bi-image" aria-hidden="true"></i><span></span><small class="ms-auto text-muted"></small>';
                li.querySelector('span').textContent = f.name;
                li.querySelector('small').textContent = `${(f.size / 1024 / 1024).toFixed(1)} MB`;
                list.appendChild(li);
            });
        };
        input.addEventListener('change', render);
        ['dragenter', 'dragover'].forEach((ev) => drop.addEventListener(ev, (e) => { e.preventDefault(); drop.classList.add('is-dragover'); }));
        ['dragleave', 'drop'].forEach((ev) => drop.addEventListener(ev, (e) => { e.preventDefault(); drop.classList.remove('is-dragover'); }));
        drop.addEventListener('drop', (e) => { input.files = e.dataTransfer.files; render(); });
    }

    // Custom colour picker mirrors into text field
    form.querySelectorAll('[data-color-sync]').forEach((picker) => {
        const target = form.querySelector(picker.dataset.colorSync);
        picker.addEventListener('input', () => {
            const vals = target.value.split(',').map((s) => s.trim()).filter(Boolean);
            if (!vals.includes(picker.value)) vals.push(picker.value);
            target.value = vals.slice(-5).join(', ');
        });
    });

    // Focus the first field for quick typing
    const first = form.querySelector('[autofocus]');
    if (first && window.matchMedia('(pointer: fine)').matches) first.focus({ preventScroll: true });
}
