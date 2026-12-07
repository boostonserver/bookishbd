const initializePasswordToggles = () => {
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        if (!(button instanceof HTMLButtonElement)) {
            return;
        }

        const inputId = button.dataset.passwordToggle;
        const input = inputId ? document.getElementById(inputId) : null;
        const icon = button.querySelector('i');

        if (!(input instanceof HTMLInputElement)) {
            return;
        }

        button.addEventListener('click', () => {
            const isVisible = input.type === 'text';
            input.type = isVisible ? 'password' : 'text';
            button.setAttribute('aria-label', isVisible ? 'Show password' : 'Hide password');
            button.setAttribute('aria-pressed', isVisible ? 'false' : 'true');

            if (icon instanceof HTMLElement) {
                icon.classList.toggle('fa-eye', isVisible);
                icon.classList.toggle('fa-eye-slash', !isVisible);
            }

            input.focus({ preventScroll: true });
        });
    });
};

const initializeConfirmationForms = () => {
    document.querySelectorAll('[data-confirm-form]').forEach((form) => {
        if (!(form instanceof HTMLFormElement)) {
            return;
        }

        form.addEventListener('submit', (event) => {
            const message = form.dataset.confirmMessage ?? 'Are you sure you want to continue?';

            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });
};

const initializeSubmitStates = () => {
    document.querySelectorAll('[data-customer-form]').forEach((form) => {
        if (!(form instanceof HTMLFormElement)) {
            return;
        }

        form.addEventListener('submit', () => {
            if (!form.checkValidity()) {
                return;
            }

            const button = form.querySelector('[data-submit-button]');
            const label = button?.querySelector('[data-submit-label]');

            if (!(button instanceof HTMLButtonElement)) {
                return;
            }

            button.disabled = true;
            button.setAttribute('aria-busy', 'true');

            if (label instanceof HTMLElement) {
                const spinner = document.createElement('i');
                spinner.className = 'fas fa-circle-notch fa-spin';
                spinner.setAttribute('aria-hidden', 'true');

                label.replaceChildren(spinner, document.createTextNode(` ${button.dataset.loadingText ?? 'Saving...'}`));
            }
        });
    });
};

const initializeAddressEditors = () => {
    document.querySelectorAll('[data-address-toggle]').forEach((button) => {
        if (!(button instanceof HTMLButtonElement)) {
            return;
        }

        const targetId = button.dataset.addressToggle;
        const target = targetId ? document.getElementById(targetId) : null;

        if (!(target instanceof HTMLElement)) {
            return;
        }

        button.addEventListener('click', () => {
            const shouldOpen = target.hidden;
            target.hidden = !shouldOpen;

            document.querySelectorAll(`[data-address-toggle="${CSS.escape(targetId)}"]`).forEach((toggle) => {
                toggle.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');
            });

            if (shouldOpen) {
                target.querySelector('input:not([type="hidden"])')?.focus({ preventScroll: true });
            }
        });
    });
};

const initializeDismissibleAlerts = () => {
    document.querySelectorAll('.customer-alert__close').forEach((button) => {
        if (!(button instanceof HTMLButtonElement)) {
            return;
        }

        button.addEventListener('click', () => {
            button.closest('.customer-alert')?.remove();
        });
    });
};

const initializeSidebarLogout = () => {
    const logoutBtn = document.getElementById('customer-sidebar-logout-btn');
    if (!logoutBtn) {
        return;
    }

    logoutBtn.addEventListener('click', (event) => {
        const form = document.getElementById('adminlte-user-logout-form');
        if (form instanceof HTMLFormElement) {
            event.preventDefault();
            form.submit();
        }
    });
};

document.addEventListener('DOMContentLoaded', () => {
    initializePasswordToggles();
    initializeConfirmationForms();
    initializeSubmitStates();
    initializeAddressEditors();
    initializeDismissibleAlerts();
    initializeSidebarLogout();
});
