const initializeFileInputs = () => {
    document.querySelectorAll('[data-file-input]').forEach((input) => {
        if (!(input instanceof HTMLInputElement)) {
            return;
        }

        input.addEventListener('change', () => {
            const label = input.nextElementSibling;
            const file = input.files?.[0];

            if (!(label instanceof HTMLLabelElement)) {
                return;
            }

            label.textContent = file?.name ?? 'Choose file';
        });
    });
};

const initializeCharacterCounters = () => {
    document.querySelectorAll('[data-character-count-for]').forEach((counter) => {
        if (!(counter instanceof HTMLElement)) {
            return;
        }

        const inputId = counter.dataset.characterCountFor;
        const input = inputId ? document.getElementById(inputId) : null;

        if (!(input instanceof HTMLInputElement || input instanceof HTMLTextAreaElement)) {
            return;
        }

        const updateCounter = () => {
            const maximum = input.maxLength > 0 ? input.maxLength : null;
            counter.textContent = maximum
                ? `${input.value.length} / ${maximum}`
                : `${input.value.length}`;
        };

        input.addEventListener('input', updateCounter);
        updateCounter();
    });
};

const initializeConfirmationForms = () => {
    document.querySelectorAll('[data-confirm-form]').forEach((form) => {
        if (!(form instanceof HTMLFormElement)) {
            return;
        }

        form.addEventListener('submit', (event) => {
            const message = form.dataset.confirmMessage
                ?? 'Are you sure you want to continue?';

            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });
};

const initializeSubmitStates = () => {
    document.querySelectorAll('[data-admin-form]').forEach((form) => {
        if (!(form instanceof HTMLFormElement)) {
            return;
        }

        form.addEventListener('submit', () => {
            if (!form.checkValidity()) {
                return;
            }

            const button = form.querySelector('[data-submit-button]');

            if (!(button instanceof HTMLButtonElement)) {
                return;
            }

            const label = button.querySelector('[data-submit-label]');
            const loadingText = button.dataset.loadingText ?? 'Saving...';

            button.disabled = true;
            button.setAttribute('aria-busy', 'true');

            if (label instanceof HTMLElement) {
                label.innerHTML = `<i class="fas fa-circle-notch fa-spin mr-1" aria-hidden="true"></i>${loadingText}`;
            }
        });
    });
};

document.addEventListener('DOMContentLoaded', () => {
    initializeFileInputs();
    initializeCharacterCounters();
    initializeConfirmationForms();
    initializeSubmitStates();
});
