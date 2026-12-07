import $ from 'jquery';

function maxQuantity() {
    return Math.max(1, Number.parseInt($('#product-order-actions').data('max-quantity'), 10) || 20);
}

function quantity() {
    const input = $('#product-quantity');
    return Math.max(1, Math.min(maxQuantity(), Number.parseInt(input.val(), 10) || 1));
}

function setQuantity(value) {
    const next = Math.max(1, Math.min(maxQuantity(), value));
    $('#product-quantity').val(next);
    $('.js-buy-now-quantity').val(next);

    const wrapper = $('#product-order-actions');
    const unitPrice = Number(wrapper.data('unit-price') || 0);
    const comparePrice = Number(wrapper.data('compare-price') || 0);

    if ($('#detail-price').length) $('#detail-price').text(`৳ ${Math.round(unitPrice * next).toLocaleString('en-US')}`);
    if ($('#detail-original-price').length && comparePrice > 0) {
        $('#detail-original-price').text(`৳ ${Math.round(comparePrice * next).toLocaleString('en-US')}`);
    }
}

$(document).on('click', '.js-qty-minus', () => setQuantity(quantity() - 1));
$(document).on('click', '.js-qty-plus', () => setQuantity(quantity() + 1));
$(document).on('change', '#product-quantity', () => setQuantity(quantity()));

$(document).on('click', '.js-add-to-cart', async function () {
    const button = $(this);
    const wrapper = $('#product-order-actions');
    const message = wrapper.find('.js-cart-message');
    const productId = wrapper.data('product-id');

    button.prop('disabled', true);

    try {
        if (typeof window.addToCart !== 'function') {
            throw new Error('কার্ট সিস্টেম লোড হয়নি। পেজটি রিফ্রেশ করুন।');
        }

        const response = await window.addToCart(productId, quantity());
        message
            .removeClass('hidden text-red-700')
            .addClass('text-emerald-700')
            .text(response.message || 'পণ্যটি কার্টে যোগ হয়েছে।');
    } catch (error) {
        message
            .removeClass('hidden text-emerald-700')
            .addClass('text-red-700')
            .text(error instanceof Error ? error.message : 'কার্টে যোগ করা যায়নি।');
    } finally {
        button.prop('disabled', false);
    }
});
