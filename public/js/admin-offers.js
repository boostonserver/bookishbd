document.addEventListener('DOMContentLoaded', () => {
    initializeOfferForm();
    initializeDeleteConfirmations();
});

function initializeOfferForm() {
    const form = document.querySelector('[data-offer-form]');

    if (!(form instanceof HTMLFormElement)) {
        return;
    }

    const specialTargets = form.querySelector('[data-special-targets]');
    const publisherTargets = form.querySelector('[data-publisher-targets]');
    const comboBuilder = form.querySelector('[data-combo-builder]');
    const comboList = form.querySelector('[data-combo-list]');
    const comboTemplate = document.querySelector('[data-combo-template]');
    const addComboButton = form.querySelector('[data-add-combo-item]');
    const methodSelect = form.querySelector('[data-discount-method]');
    const currencyInput = form.querySelector('[data-offer-currency]');
    const discountPrefix = form.querySelector('[data-discount-prefix]');
    const discountSuffix = form.querySelector('[data-discount-suffix]');
    const discountHelp = form.querySelector('[data-discount-help]');
    const minimumQuantityHelp = form.querySelector('[data-minimum-quantity-help]');

    const refreshKind = () => {
        const selectedKind = form.querySelector('[data-offer-kind]:checked')?.value;
        const isCombo = selectedKind === 'combo';
        const isPublisher = selectedKind === 'publisher';
        const isSpecial = selectedKind === 'special_discount' || (!isCombo && !isPublisher);

        if (specialTargets instanceof HTMLElement) {
            specialTargets.hidden = !isSpecial;
            setSectionControlsEnabled(specialTargets, isSpecial);
        }

        if (publisherTargets instanceof HTMLElement) {
            publisherTargets.hidden = !isPublisher;
            setSectionControlsEnabled(publisherTargets, isPublisher);
            if (isPublisher && window.jQuery) {
                window.jQuery(publisherTargets).find('.offer-select2').trigger('change.select2');
            }
        }

        if (comboBuilder instanceof HTMLElement) {
            comboBuilder.hidden = !isCombo;
            setSectionControlsEnabled(comboBuilder, isCombo);
        }

        if (minimumQuantityHelp instanceof HTMLElement) {
            minimumQuantityHelp.textContent = isCombo
                ? 'Minimum number of complete combo sets required.'
                : 'Minimum number of eligible units in the product line.';
        }
    };

    const refreshDiscountMethod = () => {
        const method = methodSelect instanceof HTMLSelectElement
            ? methodSelect.value
            : 'percentage';
        const currency = currencyInput instanceof HTMLInputElement
            ? currencyInput.value.toUpperCase()
            : 'BDT';
        const isPercentage = method === 'percentage';

        if (discountPrefix instanceof HTMLElement) {
            discountPrefix.textContent = currency;
            discountPrefix.parentElement?.classList.toggle('d-none', isPercentage);
        }

        if (discountSuffix instanceof HTMLElement) {
            discountSuffix.classList.toggle('d-none', !isPercentage);
        }

        if (discountHelp instanceof HTMLElement) {
            discountHelp.textContent = {
                percentage: 'Percentage is calculated from the eligible subtotal.',
                fixed_amount: 'Fixed amount is deducted per product unit or per combo set.',
                fixed_price: 'Sets the final unit price or final price for one complete combo set.',
            }[method] ?? '';
        }
    };

    form.querySelectorAll('[data-offer-kind]').forEach((input) => {
        input.addEventListener('change', refreshKind);
    });

    methodSelect?.addEventListener('change', refreshDiscountMethod);
    currencyInput?.addEventListener('input', refreshDiscountMethod);

    addComboButton?.addEventListener('click', () => {
        if (!(comboList instanceof HTMLElement) || !(comboTemplate instanceof HTMLTemplateElement)) {
            return;
        }

        const index = nextComboIndex(comboList);
        const html = comboTemplate.innerHTML.replaceAll('__INDEX__', String(index));
        comboList.insertAdjacentHTML('beforeend', html);
        initializeSelect2(comboList.lastElementChild);
        updateComboRemoveButtons(comboList);
    });

    comboList?.addEventListener('click', (event) => {
        const target = event.target;

        if (!(target instanceof Element)) {
            return;
        }

        const removeButton = target.closest('[data-remove-combo-item]');

        if (!(removeButton instanceof HTMLButtonElement)) {
            return;
        }

        const row = removeButton.closest('[data-combo-row]');

        if (row && comboList.querySelectorAll('[data-combo-row]').length > 2) {
            row.remove();
            updateComboRemoveButtons(comboList);
        }
    });

    form.addEventListener('submit', (event) => {
        const selectedKind = form.querySelector('[data-offer-kind]:checked')?.value;

        if (selectedKind === 'combo' && hasDuplicateComboProducts(form)) {
            event.preventDefault();
            window.alert('Each product may appear only once in a combo offer.');
            return;
        }

        const submitButton = form.querySelector('[data-submit-button]');
        const submitLabel = form.querySelector('[data-submit-label]');

        if (submitButton instanceof HTMLButtonElement) {
            submitButton.disabled = true;
            submitButton.setAttribute('aria-busy', 'true');
        }

        if (submitLabel instanceof HTMLElement) {
            submitLabel.textContent = 'Saving...';
        }
    });

    initializeSelect2(form);
    refreshKind();
    refreshDiscountMethod();

    if (comboList instanceof HTMLElement) {
        updateComboRemoveButtons(comboList);
    }
}

function setSectionControlsEnabled(section, enabled) {
    section.querySelectorAll('input, select, textarea, button').forEach((control) => {
        if (control instanceof HTMLInputElement && control.type === 'hidden') {
            return;
        }

        control.disabled = !enabled;
    });
}

function initializeSelect2(scope) {
    if (!window.jQuery || typeof window.jQuery.fn.select2 !== 'function') {
        return;
    }

    const root = scope instanceof Element ? scope : document;

    root.querySelectorAll('.offer-select2, .offer-combo-product').forEach((select) => {
        const $select = window.jQuery(select);

        if ($select.hasClass('select2-hidden-accessible')) {
            return;
        }

        const options = {
            width: '100%',
            placeholder: select.dataset.placeholder || 'Select an option',
            allowClear: !select.multiple,
        };

        if (select.dataset.productSearchUrl) {
            options.minimumInputLength = 1;
            options.ajax = {
                url: select.dataset.productSearchUrl,
                dataType: 'json',
                delay: 250,
                cache: true,
                data: (params) => ({
                    q: params.term || '',
                    page: params.page || 1,
                    currency: document.querySelector('[data-offer-currency]')?.value || '',
                }),
                processResults: (data) => data,
            };
        }

        $select.select2(options);
    });
}

function nextComboIndex(comboList) {
    const indexes = Array.from(comboList.querySelectorAll('[name]'))
        .filter((element) => element.name.startsWith('combo_items['))
        .map((element) => element.name.match(/combo_items\[(\d+)]/))
        .filter(Boolean)
        .map((match) => Number(match[1]));

    return indexes.length === 0 ? 0 : Math.max(...indexes) + 1;
}

function reindexComboRows(comboList) {
    comboList.querySelectorAll('[data-combo-row]').forEach((row, index) => {
        row.querySelectorAll('[name], [id], label[for]').forEach((element) => {
            if (element.hasAttribute('name')) {
                element.setAttribute(
                    'name',
                    element.getAttribute('name').replace(/combo_items\[\d+]/, `combo_items[${index}]`),
                );
            }

            if (element.hasAttribute('id')) {
                element.setAttribute(
                    'id',
                    element.getAttribute('id').replace(/_(\d+)$/, `_${index}`),
                );
            }

            if (element.hasAttribute('for')) {
                element.setAttribute(
                    'for',
                    element.getAttribute('for').replace(/_(\d+)$/, `_${index}`),
                );
            }
        });
    });
}

function updateComboRemoveButtons(comboList) {
    const rows = comboList.querySelectorAll('[data-combo-row]');
    const disable = rows.length <= 2;

    rows.forEach((row) => {
        const button = row.querySelector('[data-remove-combo-item]');

        if (button instanceof HTMLButtonElement) {
            button.disabled = disable;
        }
    });
}

function hasDuplicateComboProducts(form) {
    const selected = Array.from(form.querySelectorAll('.offer-combo-product'))
        .map((select) => select.value)
        .filter(Boolean);

    return new Set(selected).size !== selected.length;
}

function initializeDeleteConfirmations() {
    document.querySelectorAll('[data-confirm-form]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const message = form.dataset.confirm || 'Continue with this action?';

            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });
}
