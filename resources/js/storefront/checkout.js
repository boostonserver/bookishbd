import $ from 'jquery';
import {
    ApiContractError,
    redirectUrlFrom,
    requireFields,
    unwrapApiData,
} from './lib/api-response';

const form = $('#checkout-form');

if (form.length > 0) {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
    const submitButton = $('#submit-order');
    const submitLabel = submitButton.text().trim() || 'কনফার্ম অর্ডার করুন';

    let quoteTimer = null;
    let quoteRequest = null;
    let orderRequest = null;
    let navigating = false;

    function idempotencyKey() {
        if (window.crypto?.randomUUID) {
            return window.crypto.randomUUID();
        }

        return `${Date.now()}-${Math.random().toString(16).slice(2)}-${Math.random().toString(16).slice(2)}`;
    }

    function payload() {
        const data = {};

        form.serializeArray().forEach(({ name, value }) => {
            const parts = name.replace(/\]/g, '').split('[');
            let cursor = data;

            parts.forEach((part, index) => {
                const next = parts[index + 1];
                const isLast = index === parts.length - 1;

                if (isLast) {
                    cursor[part] = value;
                    return;
                }

                if (!(part in cursor)) {
                    cursor[part] = /^\d+$/.test(next) ? [] : {};
                }

                cursor = cursor[part];
            });
        });

        if (Array.isArray(data.items)) {
            data.items = data.items
                .filter(Boolean)
                .map(item => ({
                    type: String(item.type || 'regular'),
                    product_id: item.product_id ? Number(item.product_id) : null,
                    offer_id: item.offer_id ? Number(item.offer_id) : null,
                    quantity: Number(item.quantity),
                }));
        }

        return data;
    }

    function money(value) {
        const amount = Math.round(Number(value));
        return `৳ ${Number.isFinite(amount) ? amount.toLocaleString('en-US') : '0'}`;
    }

    function renderQuote(response) {
        const quote = requireFields(
            unwrapApiData(response),
            ['subtotal', 'shipping_total', 'discount_total', 'grand_total', 'amount_due_now', 'balance_due'],
            'Checkout quote response',
        );

        $('#checkout-subtotal').text(money(quote.subtotal));
        $('#checkout-shipping').text(money(quote.shipping_total));
        $('#checkout-regular-shipping').text(money(quote.regular_shipping_total || 0));
        $('#checkout-preorder-shipping').text(money(quote.preorder_shipping_total || 0));
        $('#checkout-offer-discount').text(`-${money(quote.offer_discount_total || 0)}`);
        $('#checkout-coupon-discount').text(`-${money(quote.coupon_discount_total || 0)}`);
        $('#checkout-total').text(money(quote.grand_total));
        $('#checkout-due-now').text(money(quote.amount_due_now));
        $('#checkout-balance').text(money(quote.balance_due));
        $('#preorder-payment-warning').toggleClass('hidden', !quote.requires_online_payment);

        const couponAlert = $('#coupon-alert');

        if (quote.coupon_code) {
            couponAlert
                .removeClass('hidden')
                .text(`✓ ${quote.coupon_code} কুপন প্রয়োগ হয়েছে`);
        } else {
            couponAlert.addClass('hidden').text('');
        }
    }

    function responseJson(xhr) {
        if (xhr?.responseJSON && typeof xhr.responseJSON === 'object') {
            return xhr.responseJSON;
        }

        if (typeof xhr?.responseText === 'string' && xhr.responseText.trim() !== '') {
            try {
                return JSON.parse(xhr.responseText);
            } catch {
                return {};
            }
        }

        return {};
    }

    function redirectedToHtml(xhr) {
        const contentType = xhr?.getResponseHeader?.('Content-Type') || '';
        const responseUrl = xhr?.responseURL || '';

        return contentType.includes('text/html')
            && responseUrl !== ''
            && !responseUrl.includes('/checkout/orders')
            && !responseUrl.includes('/checkout/quote');
    }

    function errorDetails(source, ajaxStatus = '') {
        if (source instanceof ApiContractError || source instanceof Error) {
            return {
                message: source.message || 'সার্ভারের উত্তর যাচাই করা যায়নি।',
                messages: [],
            };
        }

        const json = responseJson(source);
        const messages = Object.values(json.errors || {})
            .flatMap(value => Array.isArray(value) ? value : [value])
            .filter(value => typeof value === 'string' && value.trim() !== '');

        let message = json.message || 'অর্ডারটি সম্পন্ন করা যায়নি।';

        if (source?.status === 419) {
            message = 'আপনার session মেয়াদ শেষ হয়েছে। পেজটি refresh করে আবার চেষ্টা করুন।';
        } else if (source?.status === 429) {
            const retryAfter = source.getResponseHeader?.('Retry-After');
            message = retryAfter
                ? `অনেকবার চেষ্টা করা হয়েছে। ${retryAfter} সেকেন্ড পরে আবার চেষ্টা করুন।`
                : 'অনেকবার চেষ্টা করা হয়েছে। কিছুক্ষণ পরে আবার চেষ্টা করুন।';
        } else if (redirectedToHtml(source) || ajaxStatus === 'parsererror') {
            const target = source?.responseURL ? ` (${source.responseURL})` : '';
            message = `Checkout endpoint JSON-এর পরিবর্তে HTML redirect দিয়েছে${target}। নতুন backend request files এবং Vite build deploy হয়েছে কি না যাচাই করুন।`;
        } else if (source?.status >= 500) {
            message = 'সার্ভারে সাময়িক সমস্যা হয়েছে। পুনরায় অর্ডার দেওয়ার আগে অর্ডার ট্র্যাকিং পরীক্ষা করুন।';
        }

        return { message, messages };
    }

    function showErrors(source, ajaxStatus = '') {
        const box = $('#checkout-errors');
        const { message, messages } = errorDetails(source, ajaxStatus);

        const list = messages.length > 0
            ? $('<ul>').addClass('mt-2 list-disc pl-5').append(
                messages.map(item => $('<li>').text(item)),
            )
            : null;

        box
            .removeClass('hidden')
            .empty()
            .append($('<p>').addClass('font-bold').text(message), list);

        const top = box.offset()?.top;
        if (typeof top === 'number') {
            window.scrollTo({
                top: Math.max(0, top - 30),
                behavior: 'smooth',
            });
        }
    }

    function hideErrors() {
        $('#checkout-errors').addClass('hidden').empty();
    }

    function ajaxOptions(url) {
        return {
            url,
            method: 'POST',
            contentType: 'application/json; charset=UTF-8',
            dataType: 'json',
            processData: false,
            timeout: 30000,
            headers: {
                'X-CSRF-TOKEN': csrf,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            },
            data: JSON.stringify(payload()),
        };
    }

    function requestQuote() {
        if (!csrf || orderRequest) {
            return;
        }

        quoteRequest?.abort();

        quoteRequest = $.ajax(ajaxOptions(form.data('quote-url')))
            .done(response => {
                try {
                    renderQuote(response);
                    hideErrors();
                } catch (error) {
                    showErrors(error);
                }
            })
            .fail((xhr, status) => {
                if (status !== 'abort') {
                    showErrors(xhr, status);
                }
            })
            .always(() => {
                quoteRequest = null;
            });
    }

    if (!$('#idempotency-key').val()) {
        $('#idempotency-key').val(idempotencyKey());
    }

    function syncShippingAndPaymentMethods() {
        const method = $('input[name="shipping[method]"]:checked').val();
        const codOption = $('#cod-payment-option');
        const sundarbanNotice = $('#sundarban-payment-notice');
        const onlineRadio = $('input[name="payment_method"][value="bkash"]');
        const codRadio = $('input[name="payment_method"][value="cod"]');

        if (method === 'courier_sundarban') {
            sundarbanNotice.removeClass('hidden');
            codOption.addClass('opacity-40 pointer-events-none');
            codRadio.prop('disabled', true);
            if (codRadio.is(':checked') || !onlineRadio.is(':checked')) {
                onlineRadio.prop('checked', true);
            }
        } else {
            sundarbanNotice.addClass('hidden');
            codOption.removeClass('opacity-40 pointer-events-none');
            codRadio.prop('disabled', false);
        }
    }

    if (!csrf) {
        showErrors(new Error('Page layout-এ CSRF token পাওয়া যায়নি।'));
    } else {
        syncShippingAndPaymentMethods();
        requestQuote();
    }

    form.on(
        'change',
        'input[name="shipping[method]"]',
        () => {
            syncShippingAndPaymentMethods();
            clearTimeout(quoteTimer);
            quoteTimer = setTimeout(requestQuote, 50);
        }
    );

    form.on(
        'change',
        'select[name="shipping[district]"], select[name="shipping[area]"], input[name="shipping[method]"], input[name="payment_method"], input[name="shipping[area]"]',
        () => {
            clearTimeout(quoteTimer);
            quoteTimer = setTimeout(requestQuote, 150);
        },
    );

    form.on(
        'input',
        'input[name="shipping[area]"], textarea[name="shipping[address_line_1]"]',
        () => {
            clearTimeout(quoteTimer);
            quoteTimer = setTimeout(requestQuote, 400);
        },
    );

    $('#apply-coupon').on('click', requestQuote);

    form.on('submit', function (event) {
        event.preventDefault();

        if (orderRequest || navigating) {
            return;
        }

        const nativeForm = form.get(0);

        if (nativeForm && !nativeForm.checkValidity()) {
            nativeForm.reportValidity();
            return;
        }

        if (!csrf) {
            showErrors(new Error('Page layout-এ CSRF token পাওয়া যায়নি।'));
            return;
        }

        clearTimeout(quoteTimer);
        quoteRequest?.abort();
        hideErrors();

        submitButton
            .prop('disabled', true)
            .text('অর্ডার প্রসেস হচ্ছে...');

        orderRequest = $.ajax(ajaxOptions(form.data('store-url')))
            .done(response => {
                try {
                    navigating = true;
                    window.location.assign(redirectUrlFrom(response));
                } catch (error) {
                    navigating = false;
                    showErrors(error);
                }
            })
            .fail((xhr, status) => {
                showErrors(xhr, status);
            })
            .always(() => {
                orderRequest = null;

                if (!navigating) {
                    submitButton
                        .prop('disabled', false)
                        .text(submitLabel);
                }
            });
    });
}
