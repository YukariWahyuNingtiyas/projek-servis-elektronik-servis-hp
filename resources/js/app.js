

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

function initLogoutConfirmation() {
    let pendingForm = null;
    let modal = null;

    function closeModal() {
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
        pendingForm = null;
    }

    function ensureModal() {
        if (modal) {
            return modal;
        }

        modal = document.createElement('div');
        modal.id = 'logout-confirm-modal';
        modal.setAttribute('role', 'dialog');
        modal.setAttribute('aria-modal', 'true');
        modal.setAttribute('aria-labelledby', 'logout-confirm-title');
        modal.className = 'fixed inset-0 z-50 hidden items-center justify-center bg-black/40 px-4';
        modal.innerHTML = `
            <div class="w-full max-w-sm rounded-xl bg-white border border-outline-variant p-6 shadow-lg flex flex-col gap-4">
                <div class="flex items-start gap-3">
                    <span class="w-10 h-10 rounded-full bg-error-container text-error flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-xl" aria-hidden="true">logout</span>
                    </span>
                    <div>
                        <h2 id="logout-confirm-title" class="text-base font-bold text-on-surface">Konfirmasi Keluar Akun</h2>
                        <p class="mt-1 text-sm text-on-surface-variant">Apakah Anda yakin ingin keluar dari akun Anda sekarang?</p>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-2 pt-1">
                    <button type="button" data-logout-cancel class="px-4 py-2 rounded-lg border border-outline-variant bg-white text-xs font-semibold text-on-surface hover:bg-surface-low">
                        Batal
                    </button>
                    <button type="button" data-logout-confirm class="px-4 py-2 rounded-lg bg-error text-on-error text-xs font-semibold hover:opacity-95">
                        Ya, Keluar
                    </button>
                </div>
            </div>
        `;

        document.body.appendChild(modal);

        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                closeModal();
            }
        });

        modal.querySelector('[data-logout-cancel]').addEventListener('click', closeModal);

        modal.querySelector('[data-logout-confirm]').addEventListener('click', function () {
            if (!pendingForm) {
                closeModal();
                return;
            }
            const formToSubmit = pendingForm;
            formToSubmit.dataset.logoutConfirmed = 'true';
            closeModal();
            formToSubmit.submit();
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
                closeModal();
            }
        });

        return modal;
    }

    document.addEventListener('submit', function (event) {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) {
            return;
        }

        const isLogoutForm = form.matches('form[data-confirm-logout], form[action$="/logout"]');
        if (!isLogoutForm || form.dataset.logoutConfirmed === 'true') {
            return;
        }

        event.preventDefault();
        pendingForm = form;
        const dialog = ensureModal();
        dialog.classList.remove('hidden');
        dialog.classList.add('flex');

        const cancelBtn = dialog.querySelector('[data-logout-cancel]');
        if (cancelBtn) {
            cancelBtn.focus();
        }
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initLogoutConfirmation);
} else {
    initLogoutConfirmation();
}
