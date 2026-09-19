import './bootstrap';

/**
 * Script ligero exclusivo para el Panel Administrativo
 */
document.addEventListener('DOMContentLoaded', () => {
    // 1. Previsualización dinámica de imágenes al subir archivos
    initImagePreviews();

    // 2. Gestión y cierre automático de Notificaciones Toast
    initAdminToasts();

    // 3. Prevenir múltiples envíos en formularios con indicador de carga
    initAdminFormLoading();

    // 4. Pulido visual automático del panel
    initAdminPremiumPolish();
});

/**
 * 1. Previsualización dinámica de imágenes para inputs con data-preview
 */
function initImagePreviews() {
    document.querySelectorAll('input[type="file"][data-preview]').forEach(input => {
        input.addEventListener('change', function () {
            const previewId = this.getAttribute('data-preview');
            const previewEl = document.getElementById(previewId);
            if (!previewEl) return;

            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (evt) {
                    previewEl.src = evt.target.result;
                    previewEl.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            }
        });
    });
}

/**
 * 2. Gestión y cierre automático de Notificaciones Toast
 */
function initAdminToasts() {
    const toasts = document.querySelectorAll('[data-toast]');
    toasts.forEach(toast => {
        const dismissBtn = toast.querySelector('[data-dismiss-toast]');

        const removeToast = () => {
            toast.classList.remove('toast-animate-in');
            toast.classList.add('toast-animate-out');
            setTimeout(() => toast.remove(), 350);
        };

        if (dismissBtn) {
            dismissBtn.addEventListener('click', removeToast);
        }

        setTimeout(removeToast, 6000);
    });
}

/**
 * 3. Prevenir múltiples envíos en formularios con indicador visual de carga
 */
function initAdminFormLoading() {
    document.querySelectorAll('form[data-loading]').forEach(form => {
        form.addEventListener('submit', function () {
            if (!this.checkValidity()) return;

            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = `
                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span>Procesando...</span>
                `;
            }
        });
    });
}

/**
 * 4. Pulido visual transversal para tarjetas, tablas y bloques del panel.
 */
function initAdminPremiumPolish() {
    const content = document.querySelector('.admin-content');
    if (!content) return;

    content.querySelectorAll('[class*="grid"] > .bg-white, [class*="grid"] > .bg-slate-50').forEach((card, index) => {
        card.classList.add('admin-kpi-card');
        card.style.animationDelay = `${Math.min(index * 45, 240)}ms`;
    });

    content.querySelectorAll('table').forEach(table => {
        const wrapper = table.closest('.overflow-x-auto');
        if (wrapper) {
            wrapper.classList.add('rounded-2xl', 'border', 'border-slate-200/80', 'shadow-sm');
        }
    });

    document.querySelectorAll('.admin-nav a').forEach((link, index) => {
        link.style.transitionDelay = `${Math.min(index * 8, 120)}ms`;
    });
}
