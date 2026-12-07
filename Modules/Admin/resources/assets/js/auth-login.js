document.addEventListener('DOMContentLoaded', () => {
    initializePasswordToggle();
    initializeLoginForm();
});

function initializePasswordToggle() {
    const passwordInput = document.querySelector('#password');
    const toggleButton = document.querySelector('#password-toggle');

    if (!(passwordInput instanceof HTMLInputElement)) {
        return;
    }

    if (!(toggleButton instanceof HTMLButtonElement)) {
        return;
    }

    const icon = toggleButton.querySelector('i');

    toggleButton.addEventListener('click', () => {
        const passwordIsVisible = passwordInput.type === 'text';

        passwordInput.type = passwordIsVisible ? 'password' : 'text';

        toggleButton.setAttribute(
            'aria-label',
            passwordIsVisible ? 'Show password' : 'Hide password',
        );

        toggleButton.setAttribute(
            'aria-pressed',
            passwordIsVisible ? 'false' : 'true',
        );

        if (icon) {
            icon.classList.toggle('fa-eye', passwordIsVisible);
            icon.classList.toggle('fa-eye-slash', !passwordIsVisible);
        }

        passwordInput.focus({
            preventScroll: true,
        });
    });
}

function initializeLoginForm() {
    const form = document.querySelector('#admin-login-form');
    const submitButton = document.querySelector('#login-submit');

    if (!(form instanceof HTMLFormElement)) {
        return;
    }

    if (!(submitButton instanceof HTMLButtonElement)) {
        return;
    }

    const label = submitButton.querySelector('.auth-submit__label');

    form.addEventListener('submit', () => {
        submitButton.disabled = true;
        submitButton.setAttribute('aria-busy', 'true');

        if (label) {
            label.textContent =
                submitButton.dataset.loadingText ?? 'Signing in...';
        }

        const icon = submitButton.querySelector('i');

        if (icon) {
            icon.className = 'fas fa-circle-notch fa-spin';
        }
    });
}