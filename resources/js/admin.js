import '@fontsource-variable/inter/wght.css';
import 'bootstrap-icons/font/bootstrap-icons.css';
import { Collapse, Dropdown, Modal, Offcanvas, Toast } from 'bootstrap';

window.bootstrap = { Collapse, Dropdown, Modal, Offcanvas, Toast };

document.addEventListener('DOMContentLoaded', () => {
    // Confirmation for destructive actions
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            if (!window.confirm(form.dataset.confirm)) e.preventDefault();
        });
    });
    // Auto-submit filter selects
    document.querySelectorAll('[data-autosubmit]').forEach((el) => el.addEventListener('change', () => el.form.submit()));
    // Image path preview
    document.querySelectorAll('[data-preview-input]').forEach((input) => {
        const img = document.getElementById(input.dataset.previewInput);
        input.addEventListener('input', () => { if (img) img.src = input.value.startsWith('http') ? input.value : '/' + input.value.replace(/^\//, ''); });
    });
});
