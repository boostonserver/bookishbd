import $ from 'jquery';

const form = $('#tracking-form');

if (form.length > 0) {
    const submitButton = form.find('[data-tracking-submit]');
    const submitLabel = submitButton.text().trim();
    const errorBox = $('#tracking-error');
    const results = $('#tracking-results');

    let activeRequest = null;

    function formatDate(value) {
        if (!value) {
            return '';
        }

        const date = new Date(value);

        if (Number.isNaN(date.getTime())) {
            return '';
        }

        return new Intl.DateTimeFormat('bn-BD', {
            dateStyle: 'medium',
            timeStyle: 'short',
        }).format(date);
    }

    function render(order) {
        results.empty();

        const card = $('<div>')
            .addClass('bg-white p-6 sm:p-7 rounded-2xl border border-[#EBE1CF] shadow-xs space-y-6 text-xs text-[#181512]')
            .attr('style', "font-family: 'Hind Siliguri', sans-serif;");

        const header = $('<div>')
            .addClass('flex flex-col gap-3 border-b border-[#EBE1CF] pb-5 sm:flex-row sm:items-center sm:justify-between')
            .append(
                $('<div>').append(
                    $('<div>').addClass('flex items-center gap-2 flex-wrap').append(
                        $('<span>').addClass('text-xs text-[#8C7E6D] font-medium').text('অর্ডার নম্বর:'),
                        $('<span>')
                            .addClass('font-mono font-bold text-[#181512] text-sm sm:text-base')
                            .text(order.order_number || ''),
                    ),
                    $('<p>')
                        .addClass('text-xs text-[#6C5E4E] mt-1')
                        .html(`গ্রাহক: <strong class="text-[#181512]">${order.customer_name || ''}</strong>`),
                ),
                $('<span>')
                    .addClass('self-start sm:self-center inline-flex items-center gap-1.5 rounded-full border border-[#A7F3D0] bg-[#ECFDF5] px-3.5 py-1 text-xs font-bold text-[#065F46] shadow-2xs')
                    .append(
                        $('<span>').addClass('inline-block w-1.5 h-1.5 rounded-full bg-[#10B981]'),
                        $('<span>').text(order.status_label || order.status || ''),
                    ),
            );

        const courier = $('<div>')
            .addClass('grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4')
            .append(
                $('<div>')
                    .addClass('p-4 rounded-xl border border-[#EBE1CF] bg-[#FAF7F0] space-y-1')
                    .append(
                        $('<span>').addClass('text-xs text-[#8C7E6D] font-medium block').text('পেমেন্ট মাধ্যম:'),
                        $('<strong>').addClass('text-xs sm:text-sm text-[#181512] font-bold block').text(order.payment_method_label || order.payment_method || ''),
                        order.transaction_id
                            ? $('<span>').addClass('text-[11px] font-mono text-[#8C6314] block mt-0.5').text(`TrxID: ${order.transaction_id}`)
                            : null,
                    ),
                $('<div>')
                    .addClass('p-4 rounded-xl border border-[#EBE1CF] bg-[#FAF7F0] space-y-1')
                    .append(
                        $('<span>').addClass('text-xs text-[#8C7E6D] font-medium block').text('পেমেন্ট অবস্থা:'),
                        $('<strong>').addClass('text-xs sm:text-sm text-[#8C6314] font-bold block').text(order.payment_status_label || order.payment_status || ''),
                    ),
                $('<div>')
                    .addClass('p-4 rounded-xl border border-[#EBE1CF] bg-[#FAF7F0] space-y-1')
                    .append(
                        $('<span>').addClass('text-xs text-[#8C7E6D] font-medium block').text('কুরিয়ার সংস্থা:'),
                        $('<strong>').addClass('text-xs sm:text-sm text-[#181512] font-bold block').text(order.courier_name || 'এখনও নির্ধারিত হয়নি'),
                    ),
                $('<div>')
                    .addClass('p-4 rounded-xl border border-[#EBE1CF] bg-[#FAF7F0] space-y-1')
                    .append(
                        $('<span>').addClass('text-xs text-[#8C7E6D] font-medium block').text('ট্র্যাকিং কোড:'),
                        $('<strong>')
                            .addClass('text-xs sm:text-sm text-[#9A7318] font-mono font-bold block')
                            .text(order.tracking_code || 'এখনও নির্ধারিত হয়নি'),
                    ),
            );

        const timeline = $('<div>')
            .addClass('pt-5 border-t border-[#EBE1CF] space-y-4')
            .append(
                $('<h4>')
                    .addClass('text-sm font-bold text-[#181512] flex items-center gap-2')
                    .append(
                        $('<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#9A7318" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>'),
                        $('<span>').text('অর্ডার টাইমলাইন ও অগ্রগতি:'),
                    ),
            );

        const histories = Array.isArray(order.histories)
            ? order.histories
            : [];

        if (histories.length === 0) {
            timeline.append(
                $('<p>')
                    .addClass('rounded-xl border border-[#EBE1CF] bg-[#FAF7F0] p-4 text-xs text-[#6C5E4E]')
                    .text('অর্ডারটি সফলভাবে গ্রহণ করা হয়েছে। কুরিয়ারে হস্তান্তরের সাথে সাথে টাইমলাইন আপডেট এখানে দেখতে পাবেন।'),
            );
        } else {
            const steps = $('<div>')
                .addClass('relative pl-7 border-l-2 border-[#E5D5B8] space-y-6 ml-3');

            histories.forEach(history => {
                steps.append(
                    $('<div>')
                        .addClass('relative')
                        .append(
                            $('<span>')
                                .addClass('absolute -left-[39px] top-0 w-5 h-5 rounded-full bg-[#FAF5EA] border-2 border-[#C9A84C] text-[#9A7318] flex items-center justify-center')
                                .html('<svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>'),
                            $('<div>').append(
                                $('<strong>')
                                    .addClass('text-[#181512] block text-xs sm:text-sm font-bold')
                                    .text(
                                        `${history.label || history.status || ''} — ${formatDate(history.created_at)}`
                                    ),
                                $('<p>')
                                    .addClass('text-xs text-[#6C5E4E] mt-0.5')
                                    .text(history.note || ''),
                            ),
                        ),
                );
            });

            timeline.append(steps);
        }

        card.append(header, courier, timeline);
        results.append(card);
    }

    function flattenErrors(errors) {
        return Object.values(errors || {})
            .flatMap(value => Array.isArray(value) ? value : [value])
            .filter(value => typeof value === 'string' && value.trim() !== '');
    }

    function showError(xhr) {
        const response = xhr.responseJSON || {};
        const messages = flattenErrors(response.errors);
        const message = response.message || 'অর্ডার ট্র্যাক করা যায়নি।';

        errorBox
            .removeClass('hidden')
            .empty()
            .append(
                $('<p>').addClass('font-bold').text(message),
                messages.length > 0
                    ? $('<ul>')
                        .addClass('mt-2 list-disc pl-5')
                        .append(messages.map(item => $('<li>').text(item)))
                    : null,
            );

        results.empty();
    }

    function hideError() {
        errorBox.addClass('hidden').empty();
    }

    function lookup() {
        const nativeForm = form.get(0);

        if (nativeForm && !nativeForm.checkValidity()) {
            nativeForm.reportValidity();
            return;
        }

        activeRequest?.abort();
        hideError();

        submitButton
            .prop('disabled', true)
            .text('খোঁজা হচ্ছে...');

        activeRequest = $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            dataType: 'json',
            timeout: 15000,
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        })
            .done(response => {
                if (!response?.data) {
                    showError({
                        responseJSON: {
                            message: 'Tracking response সঠিক নয়।',
                        },
                    });
                    return;
                }

                render(response.data);
            })
            .fail((xhr, status) => {
                if (status !== 'abort') {
                    showError(xhr);
                }
            })
            .always(() => {
                activeRequest = null;
                submitButton
                    .prop('disabled', false)
                    .text(submitLabel);
            });
    }

    form.on('submit', function (event) {
        event.preventDefault();
        lookup();
    });

    const shouldAutoLookup =
        form.attr('data-auto-lookup') === 'true'
        && form.find('[name="order_number"]').val()
        && form.find('[name="phone"]').val();

    if (shouldAutoLookup) {
        lookup();
    }
}
