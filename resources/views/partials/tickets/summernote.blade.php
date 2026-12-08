@once
    @push('css')
        <link rel="stylesheet" href="{{ asset('vendor/summernote/summernote-bs4.css') }}">
        <style>
            .note-editor.note-frame {
                border: 1px solid #cbd5e1;
                border-radius: 8px;
                overflow: hidden;
                box-shadow: none;
            }
            .note-editor.note-frame .note-toolbar {
                background: #f8fafc;
                border-bottom: 1px solid #e2e8f0;
                padding: 6px 8px;
            }
            .note-editor.note-frame .note-editing-area .note-editable {
                background: #ffffff;
                color: #1e293b;
                font-size: 14px;
                line-height: 1.6;
                padding: 12px 14px;
            }
            .note-editor.note-frame .note-statusbar {
                background: #f8fafc;
                border-top: 1px solid #e2e8f0;
            }
            .ticket-rich-content {
                font-size: 14px;
                line-height: 1.65;
                color: #1e293b;
                word-break: break-word;
            }
            .ticket-rich-content p:last-child,
            .ticket-rich-content ul:last-child,
            .ticket-rich-content ol:last-child {
                margin-bottom: 0;
            }
            .ticket-rich-content img {
                max-width: 100%;
                height: auto;
                border-radius: 6px;
                border: 1px solid #e2e8f0;
                margin: 6px 0;
            }
            .ticket-rich-content blockquote {
                border-left: 3px solid #c9a84c;
                padding-left: 12px;
                color: #475569;
                margin: 8px 0;
            }
            .ticket-rich-content table {
                width: 100%;
                border-collapse: collapse;
                margin: 8px 0;
                font-size: 13px;
            }
            .ticket-rich-content th,
            .ticket-rich-content td {
                border: 1px solid #cbd5e1;
                padding: 6px 10px;
            }
        </style>
    @endpush

    @push('js')
        <script src="{{ asset('vendor/summernote/summernote-bs4.js') }}"></script>
        <script>
            (function ($) {
                if (typeof $.fn.summernote !== 'function') {
                    return;
                }

                $('.ticket-rich-editor').each(function () {
                    var $el = $(this);
                    var height = parseInt($el.data('height') || 220, 10);
                    var placeholder = $el.attr('placeholder') || 'বিস্তারিত লিখুন...';

                    $el.summernote({
                        height: height,
                        minHeight: 160,
                        placeholder: placeholder,
                        dialogsInBody: true,
                        toolbar: [
                            ['style', ['style']],
                            ['font', ['bold', 'italic', 'underline', 'clear']],
                            ['para', ['ul', 'ol', 'paragraph']],
                            ['insert', ['link', 'table', 'hr']],
                            ['view', ['fullscreen', 'codeview']]
                        ]
                    });
                });

                window.insertTicketTemplate = function (selector, html) {
                    var $target = $(selector);
                    if (!$target.length) {
                        return;
                    }
                    if (typeof $.fn.summernote === 'function' && $target.next('.note-editor').length) {
                        $target.summernote('code', html);
                        $target.summernote('focus');
                    } else {
                        $target.val(html);
                    }
                };
            })(jQuery);
        </script>
    @endpush
@endonce
