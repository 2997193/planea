import * as bootstrap from 'bootstrap';

// nos sirve para reabrir un modal de borrar cuenta si la validación falló, una sustitucion a alpine
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.querySelector('[data-open-on-error="true"]');
    if (modal) bootstrap.Modal.getOrCreateInstance(modal).show();

    //oculta mensaje tras unos segundos
    document.querySelectorAll('[data-auto-hide]').forEach((el) => {
        setTimeout(() => (el.hidden = true), Number(el.dataset.autoHide) || 2000);
    });
});
