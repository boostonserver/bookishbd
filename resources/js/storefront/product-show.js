const ready = (callback) => {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', callback, { once: true });
        return;
    }

    callback();
};

ready(() => {
    initialiseGallery();
    initialiseTabs();
    initialiseOrderActions();
    initialiseCopyLink();
});

function initialiseGallery() {
    const mainImage = document.getElementById('product-main-image');
    const thumbnails = Array.from(document.querySelectorAll('.bb-product-thumb-btn, .product-thumbnail'));

    if (!mainImage || thumbnails.length === 0) {
        return;
    }

    thumbnails.forEach((thumbnail) => {
        thumbnail.addEventListener('click', () => {
            const source = thumbnail.dataset.imageSrc;
            const alt = thumbnail.dataset.imageAlt;

            if (!source) {
                return;
            }

            mainImage.classList.add('opacity-40');

            const preload = new Image();
            preload.onload = () => {
                mainImage.src = source;
                mainImage.alt = alt || '';
                mainImage.classList.remove('opacity-40');
            };
            preload.onerror = () => mainImage.classList.remove('opacity-40');
            preload.src = source;

            thumbnails.forEach((item) => {
                const isActive = item === thumbnail;
                item.classList.toggle('active', isActive);
                item.classList.toggle('border-gold', isActive);
                item.classList.toggle('border-borderGold', !isActive);
                item.setAttribute('aria-pressed', isActive ? 'true' : 'false');
            });
        });
    });
}

function initialiseTabs() {
    const buttons = Array.from(document.querySelectorAll('.product-tab-btn'));
    const panels = Array.from(document.querySelectorAll('.product-tab-panel'));

    if (buttons.length === 0 || panels.length === 0) {
        return;
    }

    const activate = (target) => {
        buttons.forEach((button) => {
            const isActive = button.dataset.tabTarget === target;
            button.classList.toggle('active', isActive);
            button.classList.toggle('border-gold', isActive);
            button.classList.toggle('text-textGold', isActive);
            button.classList.toggle('border-transparent', !isActive);
            button.classList.toggle('text-gray-500', !isActive);
            button.setAttribute('aria-selected', isActive ? 'true' : 'false');
            button.tabIndex = isActive ? 0 : -1;
        });

        panels.forEach((panel) => {
            panel.classList.toggle('hidden', panel.dataset.tabPanel !== target);
        });

        if (typeof window.setupReadMore === 'function') {
            setTimeout(window.setupReadMore, 40);
        }
    };

    buttons.forEach((button, index) => {
        button.addEventListener('click', () => activate(button.dataset.tabTarget));
        button.addEventListener('keydown', (event) => {
            if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) {
                return;
            }

            event.preventDefault();
            let nextIndex = index;

            if (event.key === 'ArrowRight') {
                nextIndex = (index + 1) % buttons.length;
            } else if (event.key === 'ArrowLeft') {
                nextIndex = (index - 1 + buttons.length) % buttons.length;
            } else if (event.key === 'Home') {
                nextIndex = 0;
            } else if (event.key === 'End') {
                nextIndex = buttons.length - 1;
            }

            buttons[nextIndex].focus();
            activate(buttons[nextIndex].dataset.tabTarget);
        });
    });
}

function initialiseOrderActions() {
    const container = document.getElementById('product-order-actions');

    if (!container) {
        return;
    }

    const quantityInput = container.querySelector('#product-quantity');
    const minusButton = container.querySelector('.js-qty-minus');
    const plusButton = container.querySelector('.js-qty-plus');
    const addToCartButton = container.querySelector('.js-add-to-cart');
    const addToCartLabel = container.querySelector('.js-add-to-cart-label');
    const buyNowQuantity = container.querySelector('.js-buy-now-quantity');
    const message = container.querySelector('.js-cart-message');
    const price = document.getElementById('product-display-price');
    const comparePrice = document.getElementById('product-compare-price');

    if (!quantityInput) {
        return;
    }

    const minimum = 1;
    const maximum = Math.max(minimum, Number(container.dataset.maxQuantity || 1));
    const unitPrice = Number(container.dataset.unitPrice || 0);
    const unitComparePrice = Number(container.dataset.comparePrice || 0);
    const currency = container.dataset.currency || 'BDT';

    const formatMoney = (amount) => {
        const formatted = new Intl.NumberFormat('en-US', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 0,
        }).format(amount);

        return currency === 'BDT' ? `৳ ${formatted}` : `${currency} ${formatted}`;
    };

    const normaliseQuantity = () => {
        const parsed = Number.parseInt(quantityInput.value, 10);
        const quantity = Math.min(maximum, Math.max(minimum, Number.isNaN(parsed) ? minimum : parsed));

        quantityInput.value = String(quantity);

        if (buyNowQuantity) {
            buyNowQuantity.value = String(quantity);
        }

        if (minusButton) {
            minusButton.disabled = quantity <= minimum;
        }

        if (plusButton) {
            plusButton.disabled = quantity >= maximum;
        }

        if (price) {
            price.textContent = formatMoney(unitPrice * quantity);
        }

        if (comparePrice && unitComparePrice > 0) {
            comparePrice.textContent = formatMoney(unitComparePrice * quantity);
        }

        return quantity;
    };

    const buyNowForm = container.querySelector('.js-buy-now-form');
    if (buyNowForm) {
        buyNowForm.addEventListener('submit', () => {
            if (buyNowQuantity && quantityInput) {
                buyNowQuantity.value = String(quantityInput.value || 1);
            }
        });
    }

    minusButton?.addEventListener('click', () => {
        quantityInput.value = String(Number(quantityInput.value) - 1);
        normaliseQuantity();
    });

    plusButton?.addEventListener('click', () => {
        quantityInput.value = String(Number(quantityInput.value) + 1);
        normaliseQuantity();
    });

    quantityInput.addEventListener('input', normaliseQuantity);
    quantityInput.addEventListener('change', normaliseQuantity);

    addToCartButton?.addEventListener('click', async () => {
        const quantity = normaliseQuantity();
        const endpoint = container.dataset.cartUrl;
        const productId = Number(container.dataset.productId);

        if (!endpoint || !productId) {
            showMessage(message, 'ব্যাগের ঠিকানা পাওয়া যায়নি।', false);
            return;
        }

        const originalLabel = addToCartLabel?.textContent || 'ব্যাগে নিন';
        addToCartButton.disabled = true;

        if (addToCartLabel) {
            addToCartLabel.textContent = 'যোগ হচ্ছে...';
        }

        try {
            const response = await fetch(endpoint, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken(),
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity,
                }),
            });

            const payload = await response.json().catch(() => ({}));

            if (!response.ok) {
                throw new Error(firstError(payload) || payload.message || 'পণ্যটি ব্যাগে যোগ করা যায়নি।');
            }

            updateCartCounter(payload.cart_count);
            showMessage(message, 'পণ্যটি সফলভাবে ব্যাগে যোগ হয়েছে।', true);

            document.dispatchEvent(new CustomEvent('cart:updated', {
                detail: payload,
            }));

            // Automatically open cart drawer to display item
            if (typeof window.openCartDrawer === 'function') {
                window.openCartDrawer();
            }
        } catch (error) {
            showMessage(
                message,
                error instanceof Error ? error.message : 'পণ্যটি ব্যাগে যোগ করা যায়নি।',
                false,
            );
        } finally {
            addToCartButton.disabled = false;

            if (addToCartLabel) {
                addToCartLabel.textContent = originalLabel;
            }
        }
    });

    normaliseQuantity();
}

function initialiseCopyLink() {
    const button = document.getElementById('copy-product-link');

    if (!button) {
        return;
    }

    const originalText = button.textContent;

    button.addEventListener('click', async () => {
        const url = button.dataset.copyUrl || window.location.href;

        try {
            await navigator.clipboard.writeText(url);
            button.textContent = 'কপি হয়েছে';
        } catch {
            const input = document.createElement('input');
            input.value = url;
            input.style.position = 'fixed';
            input.style.opacity = '0';
            document.body.appendChild(input);
            input.select();
            document.execCommand('copy');
            input.remove();
            button.textContent = 'কপি হয়েছে';
        }

        window.setTimeout(() => {
            button.textContent = originalText;
        }, 1800);
    });
}

function csrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
}

function firstError(payload) {
    if (!payload || typeof payload.errors !== 'object' || payload.errors === null) {
        return '';
    }

    for (const value of Object.values(payload.errors)) {
        if (Array.isArray(value) && value.length > 0) {
            return String(value[0]);
        }
    }

    return '';
}

function updateCartCounter(count) {
    if (!Number.isFinite(Number(count))) {
        return;
    }

    const counter = document.getElementById('cart-counter-badge');

    if (counter) {
        counter.textContent = String(count);
    }
}

function showMessage(element, text, success) {
    if (!element) {
        return;
    }

    element.textContent = text;
    element.classList.remove(
        'hidden',
        'border-emerald-200',
        'bg-emerald-50',
        'text-emerald-800',
        'border-red-200',
        'bg-red-50',
        'text-red-700',
    );

    element.classList.add(
        success ? 'border-emerald-200' : 'border-red-200',
        success ? 'bg-emerald-50' : 'bg-red-50',
        success ? 'text-emerald-800' : 'text-red-700',
    );
}
