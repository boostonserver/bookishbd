import $ from 'jquery';

const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

if (window.OrderAdminIndex) {
    const form = $('#order-filter-form');
    const container = $('#orders-table-container');
    const loading = $('#orders-loading');
    let timer = null;
    let currentRequest = null;

    function load(url = window.OrderAdminIndex.url) {
        currentRequest?.abort();
        loading.removeClass('d-none').addClass('d-flex');
        currentRequest = $.get(url, form.serialize())
            .done(html => container.html(html))
            .always(() => loading.addClass('d-none').removeClass('d-flex'));
    }

    form.on('input change', 'input,select', () => {
        clearTimeout(timer);
        timer = setTimeout(() => load(), 350);
    });

    container.on('click', '.pagination a', function (event) {
        event.preventDefault();
        load($(this).attr('href'));
    });
}

$('#order-status-form').on('submit', function (event) {
    event.preventDefault();
    const form = $(this);
    const button = form.find('button[type="submit"]');
    button.prop('disabled', true);

    $.ajax({
        url: form.attr('action'), method: 'PATCH', data: form.serialize(),
        headers: {'X-CSRF-TOKEN': csrf, 'Accept': 'application/json'},
    }).done(response => {
        window.toastr ? window.toastr.success(response.message) : window.alert(response.message);
        if (window.OrderAdminShow?.reloadAfterUpdate) window.location.reload();
    }).fail(xhr => {
        window.toastr ? window.toastr.error(xhr.responseJSON?.message || 'Status update failed.') : window.alert(xhr.responseJSON?.message || 'Status update failed.');
    }).always(() => button.prop('disabled', false));
});
