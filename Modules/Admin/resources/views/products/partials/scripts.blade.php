<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.jQuery && $.fn.select2) {
            $('.select2').each(function () {
                const isMultiple = $(this).prop('multiple');
                $(this).select2({
                    theme: 'bootstrap4',
                    width: '100%',
                    placeholder: $(this).data('placeholder') || 'Select an option',
                    allowClear: !isMultiple,
                    closeOnSelect: !isMultiple,
                    templateSelection: function (item) {
                        if (!item.id || item.text.trim().startsWith('—') || item.text.trim() === '' || item.id === '') {
                            return item.text;
                        }
                        if (!isMultiple) {
                            return $('<span class="select2-single-badge"><span class="select2-single-badge-remove" title="Remove">×</span>' + item.text + '</span>');
                        }
                        return item.text;
                    }
                });
            });

            // Delegate click on single badge remove button to clear select
            $(document).on('click', '.select2-single-badge-remove', function (e) {
                e.stopPropagation();
                e.preventDefault();
                const container = $(this).closest('.select2-container');
                const selectElement = container.prev('select.select2');
                if (selectElement.length) {
                    selectElement.val(null).trigger('change');
                }
            });
        }

        const trackInventory = document.getElementById('track_inventory');
        const trackInventoryWrapper = document.getElementById('track_inventory_wrapper');
        const inventoryFields = document.getElementById('inventory_fields');
        const allowBackorder = document.getElementById('allow_backorder');
        const stockQuantityInput = document.getElementById('stock_quantity');
        const lowStockThresholdInput = document.getElementById('low_stock_threshold');
        const weightGramsInput = document.getElementById('weight_grams');
        const preorderInventoryNotice = document.getElementById('preorder_inventory_notice');

        const preOrderEnabled = document.getElementById('pre_order_enabled');
        const preOrderFields = document.getElementById('preorder-fields');
        const preOrderPaymentRule = document.getElementById('pre_order_payment_rule');

        function syncInventoryFields() {
            const isPreOrder = preOrderEnabled && preOrderEnabled.checked;
            const enabled = trackInventory && trackInventory.checked && !isPreOrder;

            if (preorderInventoryNotice) {
                preorderInventoryNotice.classList.toggle('d-none', !isPreOrder);
            }

            if (trackInventoryWrapper) {
                trackInventoryWrapper.classList.toggle('d-none', isPreOrder);
            }

            if (stockQuantityInput) {
                if (isPreOrder) {
                    stockQuantityInput.disabled = true;
                    stockQuantityInput.placeholder = 'সীমাহীন (Unlimited)';
                    stockQuantityInput.dataset.previousValue = stockQuantityInput.value;
                    stockQuantityInput.value = '';
                } else {
                    stockQuantityInput.disabled = !enabled;
                    stockQuantityInput.placeholder = 'e.g. 100';
                    if (stockQuantityInput.dataset.previousValue !== undefined && stockQuantityInput.value === '') {
                        stockQuantityInput.value = stockQuantityInput.dataset.previousValue;
                    }
                }
            }

            if (lowStockThresholdInput) {
                if (isPreOrder) {
                    lowStockThresholdInput.disabled = true;
                    lowStockThresholdInput.placeholder = 'প্রযোজ্য নয় (N/A)';
                    lowStockThresholdInput.dataset.previousValue = lowStockThresholdInput.value;
                    lowStockThresholdInput.value = '';
                } else {
                    lowStockThresholdInput.disabled = !enabled;
                    lowStockThresholdInput.placeholder = 'e.g. 5';
                    if (lowStockThresholdInput.dataset.previousValue !== undefined && lowStockThresholdInput.value === '') {
                        lowStockThresholdInput.value = lowStockThresholdInput.dataset.previousValue;
                    }
                }
            }

            // Weight is ALWAYS enabled for delivery calculation
            if (weightGramsInput) {
                weightGramsInput.disabled = false;
            }

            if (allowBackorder) {
                const allowBackorderWrapper = allowBackorder.closest('.custom-control');
                if (allowBackorderWrapper) {
                    allowBackorderWrapper.classList.toggle('d-none', isPreOrder);
                }
                allowBackorder.disabled = isPreOrder || !enabled;
            }
        }

        if (trackInventory) {
            trackInventory.addEventListener('change', syncInventoryFields);
        }

        function syncPreOrderFields() {
            if (!preOrderEnabled || !preOrderFields) return;
            const enabled = preOrderEnabled.checked;
            preOrderFields.classList.toggle('d-none', !enabled);
            preOrderFields.querySelectorAll('input, select, textarea').forEach(function (field) {
                field.disabled = !enabled;
            });
            if (enabled) syncPreOrderRuleFields();
            syncInventoryFields();
        }

        function syncPreOrderRuleFields() {
            const rule = preOrderPaymentRule ? preOrderPaymentRule.value : '';
            document.querySelectorAll('[data-preorder-rule]').forEach(function (wrapper) {
                const active = wrapper.dataset.preorderRule === rule;
                wrapper.classList.toggle('d-none', !active);
                wrapper.querySelectorAll('input').forEach(function (field) {
                    field.disabled = !active || !(preOrderEnabled && preOrderEnabled.checked);
                });
            });
        }

        preOrderEnabled?.addEventListener('change', syncPreOrderFields);
        preOrderPaymentRule?.addEventListener('change', syncPreOrderRuleFields);
        syncPreOrderFields();

        document.querySelectorAll('.custom-file-input').forEach(function (input) {
            input.addEventListener('change', function () {
                const count = input.files ? input.files.length : 0;
                const label = input.nextElementSibling;

                if (!label) {
                    return;
                }

                label.textContent = count > 1
                    ? count + ' files selected'
                    : (count === 1 ? input.files[0].name : 'Choose file');
            });
        });

        // WordPress-style Quick Add Category handler
        const btnToggleQuickCat = document.getElementById('btn-toggle-quick-category');
        const quickCatBox = document.getElementById('quick-category-box');
        const btnCancelQuickCat = document.getElementById('btn-cancel-quick-category');
        const btnSubmitQuickCat = document.getElementById('btn-submit-quick-category');
        const inputQuickCatName = document.getElementById('quick_category_name');
        const selectQuickCatParent = document.getElementById('quick_category_parent');
        const errorQuickCat = document.getElementById('quick_category_error');

        function toggleQuickCategoryBox(show) {
            if (!quickCatBox) return;
            const isHidden = quickCatBox.classList.contains('d-none');
            const shouldShow = typeof show === 'boolean' ? show : isHidden;

            quickCatBox.classList.toggle('d-none', !shouldShow);
            if (shouldShow) {
                inputQuickCatName?.focus();
            } else {
                if (errorQuickCat) {
                    errorQuickCat.classList.add('d-none');
                    errorQuickCat.textContent = '';
                }
            }
        }

        btnToggleQuickCat?.addEventListener('click', function (e) {
            e.preventDefault();
            toggleQuickCategoryBox();
        });

        btnCancelQuickCat?.addEventListener('click', function (e) {
            e.preventDefault();
            toggleQuickCategoryBox(false);
        });

        inputQuickCatName?.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                btnSubmitQuickCat?.click();
            }
        });

        btnSubmitQuickCat?.addEventListener('click', function () {
            const name = inputQuickCatName ? inputQuickCatName.value.trim() : '';
            const parentId = selectQuickCatParent ? selectQuickCatParent.value : '';

            if (!name) {
                if (errorQuickCat) {
                    errorQuickCat.textContent = 'Category name is required.';
                    errorQuickCat.classList.remove('d-none');
                }
                inputQuickCatName?.focus();
                return;
            }

            if (errorQuickCat) {
                errorQuickCat.classList.add('d-none');
                errorQuickCat.textContent = '';
            }

            const originalBtnHtml = btnSubmitQuickCat.innerHTML;
            btnSubmitQuickCat.disabled = true;
            btnSubmitQuickCat.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Adding...';

            const csrfToken = document.querySelector('input[name="_token"]')?.value
                || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            fetch("{{ route('admin.categories.quick-store') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    name: name,
                    parent_id: parentId ? parseInt(parentId, 10) : null
                })
            })
            .then(function (response) {
                return response.json().then(function (data) {
                    return { status: response.status, ok: response.ok, data: data };
                }).catch(function () {
                    return { status: response.status, ok: response.ok, data: {} };
                });
            })
            .then(function (result) {
                btnSubmitQuickCat.disabled = false;
                btnSubmitQuickCat.innerHTML = originalBtnHtml;

                if (!result.ok) {
                    let message = result.data?.message || (result.data?.errors ? Object.values(result.data.errors).flat().join(' ') : 'Failed to create category.');
                    if (result.status === 401 || message === 'Unauthenticated.') {
                        message = 'আপনার অ্যাডমিন সেশন শেষ হয়ে গেছে। দয়া করে পেজটি রিফ্রেশ করে আবার লগইন করুন। (Session expired. Please refresh and log in again.)';
                    } else if (result.status === 403) {
                        message = 'আপনার এই কাজটি করার অনুমতি নেই। (Unauthorized)';
                    }
                    if (errorQuickCat) {
                        errorQuickCat.textContent = message;
                        errorQuickCat.classList.remove('d-none');
                    }
                    return;
                }

                const cat = result.data.category;
                if (cat) {
                    // Append and select in Select2 #category_ids
                    if (window.jQuery && $.fn.select2) {
                        const categorySelect = $('#category_ids');
                        if (categorySelect.length) {
                            const newOption = new Option(cat.name, cat.id, true, true);
                            categorySelect.append(newOption).trigger('change');
                        }
                    }

                    // Also add to the parent dropdown for future additions
                    if (selectQuickCatParent) {
                        const parentOption = new Option(cat.name, cat.id);
                        selectQuickCatParent.add(parentOption);
                    }

                    // Reset form fields
                    if (inputQuickCatName) inputQuickCatName.value = '';
                    if (selectQuickCatParent) selectQuickCatParent.value = '';
                    toggleQuickCategoryBox(false);
                }
            })
            .catch(function (error) {
                btnSubmitQuickCat.disabled = false;
                btnSubmitQuickCat.innerHTML = originalBtnHtml;
                if (errorQuickCat) {
                    errorQuickCat.textContent = 'A network error occurred. Please try again.';
                    errorQuickCat.classList.remove('d-none');
                }
            });
        });

        inputQuickCatName?.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                btnSubmitQuickCat?.click();
            }
        });

        // Helper to sync newly added author/translator/editor across all 3 select dropdowns
        function syncContributorSelects(targetSelectId, person) {
            if (!person || !person.id || !window.jQuery || !$.fn.select2) return;
            const label = person.name + (person.name_bn && person.name_bn !== person.name ? ' (' + person.name_bn + ')' : '');
            const allSelectIds = ['author_ids', 'translator_ids', 'editor_ids'];

            allSelectIds.forEach(function (selectId) {
                const select = $('#' + selectId);
                if (!select.length) return;

                const isTarget = (selectId === targetSelectId);
                const existingOption = select.find("option[value='" + person.id + "']");

                if (existingOption.length) {
                    if (isTarget) {
                        const currentVals = (select.val() || []).map(String);
                        if (!currentVals.includes(String(person.id))) {
                            currentVals.push(String(person.id));
                            select.val(currentVals).trigger('change');
                        }
                    }
                } else {
                    if (isTarget) {
                        const newOption = new Option(label, person.id, true, true);
                        select.append(newOption);
                        const currentVals = (select.val() || []).map(String);
                        if (!currentVals.includes(String(person.id))) {
                            currentVals.push(String(person.id));
                            select.val(currentVals);
                        }
                        select.trigger('change');
                    } else {
                        // For peer dropdowns: only add as an unselected available option in the list
                        const peerOption = new Option(label, person.id, false, false);
                        peerOption.selected = false;
                        select.append(peerOption);
                    }
                }
            });
        }

        // Quick Add Author handler
        const btnToggleQuickAuthor = document.getElementById('btn-toggle-quick-author');
        const quickAuthorBox = document.getElementById('quick-author-box');
        const btnCancelQuickAuthor = document.getElementById('btn-cancel-quick-author');
        const btnSubmitQuickAuthor = document.getElementById('btn-submit-quick-author');
        const inputQuickAuthorName = document.getElementById('quick_author_name');
        const inputQuickAuthorNameBn = document.getElementById('quick_author_name_bn');
        const errorQuickAuthor = document.getElementById('quick_author_error');

        function toggleQuickAuthorBox(show) {
            if (!quickAuthorBox) return;
            const isHidden = quickAuthorBox.classList.contains('d-none');
            const shouldShow = typeof show === 'boolean' ? show : isHidden;
            quickAuthorBox.classList.toggle('d-none', !shouldShow);
            if (shouldShow) {
                inputQuickAuthorName?.focus();
            } else if (errorQuickAuthor) {
                errorQuickAuthor.classList.add('d-none');
                errorQuickAuthor.textContent = '';
            }
        }

        btnToggleQuickAuthor?.addEventListener('click', function (e) {
            e.preventDefault();
            toggleQuickAuthorBox();
        });

        btnCancelQuickAuthor?.addEventListener('click', function (e) {
            e.preventDefault();
            toggleQuickAuthorBox(false);
        });

        // Submit Quick Author
        btnSubmitQuickAuthor?.addEventListener('click', function () {
            const rawName = inputQuickAuthorName ? inputQuickAuthorName.value.trim() : '';
            const rawNameBn = inputQuickAuthorNameBn ? inputQuickAuthorNameBn.value.trim() : '';
            const name = rawName || rawNameBn;
            const nameBn = rawNameBn || (rawName !== name ? rawName : '');

            if (!name) {
                if (errorQuickAuthor) {
                    errorQuickAuthor.textContent = 'Author name is required (লেখকের নাম আবশ্যক)।';
                    errorQuickAuthor.classList.remove('d-none');
                }
                inputQuickAuthorName?.focus();
                return;
            }

            if (errorQuickAuthor) {
                errorQuickAuthor.classList.add('d-none');
                errorQuickAuthor.textContent = '';
            }

            const originalBtnHtml = btnSubmitQuickAuthor.innerHTML;
            btnSubmitQuickAuthor.disabled = true;
            btnSubmitQuickAuthor.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Adding...';

            const csrfToken = document.querySelector('input[name="_token"]')?.value
                || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            fetch("{{ route('admin.authors.quick-store') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ name: name, name_bn: nameBn })
            })
            .then(function (response) {
                return response.json().then(function (data) {
                    return { status: response.status, ok: response.ok, data: data };
                }).catch(function () {
                    return { status: response.status, ok: response.ok, data: {} };
                });
            })
            .then(function (result) {
                btnSubmitQuickAuthor.disabled = false;
                btnSubmitQuickAuthor.innerHTML = originalBtnHtml;

                if (!result.ok) {
                    let message = result.data?.message || (result.data?.errors ? Object.values(result.data.errors).flat().join(' ') : 'Failed to create author.');
                    if (result.status === 401 || message === 'Unauthenticated.') {
                        message = 'আপনার অ্যাডমিন সেশন শেষ হয়ে গেছে। দয়া করে পেজটি রিফ্রেশ করে আবার লগইন করুন। (Session expired. Please refresh and log in again.)';
                    } else if (result.status === 403) {
                        message = 'আপনার এই কাজটি করার অনুমতি নেই। (Unauthorized)';
                    }
                    if (errorQuickAuthor) {
                        errorQuickAuthor.textContent = message;
                        errorQuickAuthor.classList.remove('d-none');
                    }
                    return;
                }

                const author = result.data.author || result.data.data;
                if (author) {
                    syncContributorSelects('author_ids', author);
                    if (inputQuickAuthorName) inputQuickAuthorName.value = '';
                    if (inputQuickAuthorNameBn) inputQuickAuthorNameBn.value = '';
                    toggleQuickAuthorBox(false);
                }
            })
            .catch(function () {
                btnSubmitQuickAuthor.disabled = false;
                btnSubmitQuickAuthor.innerHTML = originalBtnHtml;
                if (errorQuickAuthor) {
                    errorQuickAuthor.textContent = 'A network error occurred. Please try again.';
                    errorQuickAuthor.classList.remove('d-none');
                }
            });
        });

        [inputQuickAuthorName, inputQuickAuthorNameBn].forEach(function (inp) {
            inp?.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    btnSubmitQuickAuthor?.click();
                }
            });
        });

        // Quick Add Translator handler
        const btnToggleQuickTranslator = document.getElementById('btn-toggle-quick-translator');
        const quickTranslatorBox = document.getElementById('quick-translator-box');
        const btnCancelQuickTranslator = document.getElementById('btn-cancel-quick-translator');
        const btnSubmitQuickTranslator = document.getElementById('btn-submit-quick-translator');
        const inputQuickTranslatorName = document.getElementById('quick_translator_name');
        const inputQuickTranslatorNameBn = document.getElementById('quick_translator_name_bn');
        const errorQuickTranslator = document.getElementById('quick_translator_error');

        function toggleQuickTranslatorBox(show) {
            if (!quickTranslatorBox) return;
            const isHidden = quickTranslatorBox.classList.contains('d-none');
            const shouldShow = typeof show === 'boolean' ? show : isHidden;
            quickTranslatorBox.classList.toggle('d-none', !shouldShow);
            if (shouldShow) {
                inputQuickTranslatorName?.focus();
            } else if (errorQuickTranslator) {
                errorQuickTranslator.classList.add('d-none');
                errorQuickTranslator.textContent = '';
            }
        }

        btnToggleQuickTranslator?.addEventListener('click', function (e) {
            e.preventDefault();
            toggleQuickTranslatorBox();
        });

        btnCancelQuickTranslator?.addEventListener('click', function (e) {
            e.preventDefault();
            toggleQuickTranslatorBox(false);
        });

        btnSubmitQuickTranslator?.addEventListener('click', function () {
            const rawName = inputQuickTranslatorName ? inputQuickTranslatorName.value.trim() : '';
            const rawNameBn = inputQuickTranslatorNameBn ? inputQuickTranslatorNameBn.value.trim() : '';
            const name = rawName || rawNameBn;
            const nameBn = rawNameBn || (rawName !== name ? rawName : '');

            if (!name) {
                if (errorQuickTranslator) {
                    errorQuickTranslator.textContent = 'Translator name is required (অনুবাদকের নাম আবশ্যক)।';
                    errorQuickTranslator.classList.remove('d-none');
                }
                inputQuickTranslatorName?.focus();
                return;
            }

            if (errorQuickTranslator) {
                errorQuickTranslator.classList.add('d-none');
                errorQuickTranslator.textContent = '';
            }

            const originalBtnHtml = btnSubmitQuickTranslator.innerHTML;
            btnSubmitQuickTranslator.disabled = true;
            btnSubmitQuickTranslator.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Adding...';

            const csrfToken = document.querySelector('input[name="_token"]')?.value
                || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            fetch("{{ route('admin.translators.quick-store') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ name: name, name_bn: nameBn })
            })
            .then(function (response) {
                return response.json().then(function (data) {
                    return { status: response.status, ok: response.ok, data: data };
                }).catch(function () {
                    return { status: response.status, ok: response.ok, data: {} };
                });
            })
            .then(function (result) {
                btnSubmitQuickTranslator.disabled = false;
                btnSubmitQuickTranslator.innerHTML = originalBtnHtml;

                if (!result.ok) {
                    let message = result.data?.message || (result.data?.errors ? Object.values(result.data.errors).flat().join(' ') : 'Failed to create translator.');
                    if (result.status === 401 || message === 'Unauthenticated.') {
                        message = 'আপনার অ্যাডমিন সেশন শেষ হয়ে গেছে। দয়া করে পেজটি রিফ্রেশ করে আবার লগইন করুন। (Session expired. Please refresh and log in again.)';
                    } else if (result.status === 403) {
                        message = 'আপনার এই কাজটি করার অনুমতি নেই। (Unauthorized)';
                    }
                    if (errorQuickTranslator) {
                        errorQuickTranslator.textContent = message;
                        errorQuickTranslator.classList.remove('d-none');
                    }
                    return;
                }

                const translator = result.data.translator || result.data.author || result.data.data;
                if (translator) {
                    syncContributorSelects('translator_ids', translator);
                    if (inputQuickTranslatorName) inputQuickTranslatorName.value = '';
                    if (inputQuickTranslatorNameBn) inputQuickTranslatorNameBn.value = '';
                    toggleQuickTranslatorBox(false);
                }
            })
            .catch(function () {
                btnSubmitQuickTranslator.disabled = false;
                btnSubmitQuickTranslator.innerHTML = originalBtnHtml;
                if (errorQuickTranslator) {
                    errorQuickTranslator.textContent = 'A network error occurred. Please try again.';
                    errorQuickTranslator.classList.remove('d-none');
                }
            });
        });

        [inputQuickTranslatorName, inputQuickTranslatorNameBn].forEach(function (inp) {
            inp?.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    btnSubmitQuickTranslator?.click();
                }
            });
        });

        // Quick Add Editor handler
        const btnToggleQuickEditor = document.getElementById('btn-toggle-quick-editor');
        const quickEditorBox = document.getElementById('quick-editor-box');
        const btnCancelQuickEditor = document.getElementById('btn-cancel-quick-editor');
        const btnSubmitQuickEditor = document.getElementById('btn-submit-quick-editor');
        const inputQuickEditorName = document.getElementById('quick_editor_name');
        const inputQuickEditorNameBn = document.getElementById('quick_editor_name_bn');
        const errorQuickEditor = document.getElementById('quick_editor_error');

        function toggleQuickEditorBox(show) {
            if (!quickEditorBox) return;
            const isHidden = quickEditorBox.classList.contains('d-none');
            const shouldShow = typeof show === 'boolean' ? show : isHidden;
            quickEditorBox.classList.toggle('d-none', !shouldShow);
            if (shouldShow) {
                inputQuickEditorName?.focus();
            } else if (errorQuickEditor) {
                errorQuickEditor.classList.add('d-none');
                errorQuickEditor.textContent = '';
            }
        }

        btnToggleQuickEditor?.addEventListener('click', function (e) {
            e.preventDefault();
            toggleQuickEditorBox();
        });

        btnCancelQuickEditor?.addEventListener('click', function (e) {
            e.preventDefault();
            toggleQuickEditorBox(false);
        });

        // Submit Quick Editor
        btnSubmitQuickEditor?.addEventListener('click', function () {
            const rawName = inputQuickEditorName ? inputQuickEditorName.value.trim() : '';
            const rawNameBn = inputQuickEditorNameBn ? inputQuickEditorNameBn.value.trim() : '';
            const name = rawName || rawNameBn;
            const nameBn = rawNameBn || (rawName !== name ? rawName : '');

            if (!name) {
                if (errorQuickEditor) {
                    errorQuickEditor.textContent = 'Editor name is required (সম্পাদকের নাম আবশ্যক)।';
                    errorQuickEditor.classList.remove('d-none');
                }
                inputQuickEditorName?.focus();
                return;
            }

            if (errorQuickEditor) {
                errorQuickEditor.classList.add('d-none');
                errorQuickEditor.textContent = '';
            }

            const originalBtnHtml = btnSubmitQuickEditor.innerHTML;
            btnSubmitQuickEditor.disabled = true;
            btnSubmitQuickEditor.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Adding...';

            const csrfToken = document.querySelector('input[name="_token"]')?.value
                || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            fetch("{{ route('admin.authors.quick-store') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ name: name, name_bn: nameBn })
            })
            .then(function (response) {
                return response.json().then(function (data) {
                    return { status: response.status, ok: response.ok, data: data };
                }).catch(function () {
                    return { status: response.status, ok: response.ok, data: {} };
                });
            })
            .then(function (result) {
                btnSubmitQuickEditor.disabled = false;
                btnSubmitQuickEditor.innerHTML = originalBtnHtml;

                if (!result.ok) {
                    let message = result.data?.message || (result.data?.errors ? Object.values(result.data.errors).flat().join(' ') : 'Failed to create editor.');
                    if (result.status === 401 || message === 'Unauthenticated.') {
                        message = 'আপনার অ্যাডমিন সেশন শেষ হয়ে গেছে। দয়া করে পেজটি রিফ্রেশ করে আবার লগইন করুন। (Session expired. Please refresh and log in again.)';
                    } else if (result.status === 403) {
                        message = 'আপনার এই কাজটি করার অনুমতি নেই। (Unauthorized)';
                    }
                    if (errorQuickEditor) {
                        errorQuickEditor.textContent = message;
                        errorQuickEditor.classList.remove('d-none');
                    }
                    return;
                }

                const editor = result.data.editor || result.data.author || result.data.data;
                if (editor) {
                    syncContributorSelects('editor_ids', editor);
                    if (inputQuickEditorName) inputQuickEditorName.value = '';
                    if (inputQuickEditorNameBn) inputQuickEditorNameBn.value = '';
                    toggleQuickEditorBox(false);
                }
            })
            .catch(function () {
                btnSubmitQuickEditor.disabled = false;
                btnSubmitQuickEditor.innerHTML = originalBtnHtml;
                if (errorQuickEditor) {
                    errorQuickEditor.textContent = 'A network error occurred. Please try again.';
                    errorQuickEditor.classList.remove('d-none');
                }
            });
        });

        [inputQuickEditorName, inputQuickEditorNameBn].forEach(function (inp) {
            inp?.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    btnSubmitQuickEditor?.click();
                }
            });
        });


        // Quick Add Publisher handler
        const btnToggleQuickPublisher = document.getElementById('btn-toggle-quick-publisher');
        const quickPublisherBox = document.getElementById('quick-publisher-box');
        const btnCancelQuickPublisher = document.getElementById('btn-cancel-quick-publisher');
        const btnSubmitQuickPublisher = document.getElementById('btn-submit-quick-publisher');
        const inputQuickPublisherName = document.getElementById('quick_publisher_name');
        const errorQuickPublisher = document.getElementById('quick_publisher_error');

        function toggleQuickPublisherBox(show) {
            if (!quickPublisherBox) return;
            const isHidden = quickPublisherBox.classList.contains('d-none');
            const shouldShow = typeof show === 'boolean' ? show : isHidden;
            quickPublisherBox.classList.toggle('d-none', !shouldShow);
            if (shouldShow) {
                inputQuickPublisherName?.focus();
            } else if (errorQuickPublisher) {
                errorQuickPublisher.classList.add('d-none');
                errorQuickPublisher.textContent = '';
            }
        }

        btnToggleQuickPublisher?.addEventListener('click', function (e) {
            e.preventDefault();
            toggleQuickPublisherBox();
        });

        btnCancelQuickPublisher?.addEventListener('click', function (e) {
            e.preventDefault();
            toggleQuickPublisherBox(false);
        });

        btnSubmitQuickPublisher?.addEventListener('click', function () {
            const name = inputQuickPublisherName ? inputQuickPublisherName.value.trim() : '';

            if (!name) {
                if (errorQuickPublisher) {
                    errorQuickPublisher.textContent = 'Publisher name is required.';
                    errorQuickPublisher.classList.remove('d-none');
                }
                inputQuickPublisherName?.focus();
                return;
            }

            if (errorQuickPublisher) {
                errorQuickPublisher.classList.add('d-none');
                errorQuickPublisher.textContent = '';
            }

            const originalBtnHtml = btnSubmitQuickPublisher.innerHTML;
            btnSubmitQuickPublisher.disabled = true;
            btnSubmitQuickPublisher.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Adding...';

            const csrfToken = document.querySelector('input[name="_token"]')?.value
                || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            fetch("{{ route('admin.publishers.quick-store') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ name: name })
            })
            .then(function (response) {
                return response.json().then(function (data) {
                    return { status: response.status, ok: response.ok, data: data };
                }).catch(function () {
                    return { status: response.status, ok: response.ok, data: {} };
                });
            })
            .then(function (result) {
                btnSubmitQuickPublisher.disabled = false;
                btnSubmitQuickPublisher.innerHTML = originalBtnHtml;

                if (!result.ok) {
                    let message = result.data?.message || (result.data?.errors ? Object.values(result.data.errors).flat().join(' ') : 'Failed to create publisher.');
                    if (result.status === 401 || message === 'Unauthenticated.') {
                        message = 'আপনার অ্যাডমিন সেশন শেষ হয়ে গেছে। দয়া করে পেজটি রিফ্রেশ করে আবার লগইন করুন। (Session expired. Please refresh and log in again.)';
                    } else if (result.status === 403) {
                        message = 'আপনার এই কাজটি করার অনুমতি নেই। (Unauthorized)';
                    }
                    if (errorQuickPublisher) {
                        errorQuickPublisher.textContent = message;
                        errorQuickPublisher.classList.remove('d-none');
                    }
                    return;
                }

                const publisher = result.data.publisher;
                if (publisher) {
                    if (window.jQuery && $.fn.select2) {
                        const publisherSelect = $('#publisher_id');
                        if (publisherSelect.length) {
                            const newOption = new Option(publisher.name, publisher.id, true, true);
                            publisherSelect.append(newOption).trigger('change');
                        }
                    }
                    if (inputQuickPublisherName) inputQuickPublisherName.value = '';
                    toggleQuickPublisherBox(false);
                }
            })
            .catch(function () {
                btnSubmitQuickPublisher.disabled = false;
                btnSubmitQuickPublisher.innerHTML = originalBtnHtml;
                if (errorQuickPublisher) {
                    errorQuickPublisher.textContent = 'A network error occurred. Please try again.';
                    errorQuickPublisher.classList.remove('d-none');
                }
            });
        });

        inputQuickPublisherName?.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                btnSubmitQuickPublisher?.click();
            }
        });

        // WordPress Media Picker & 1-Click Interactive Handlers for Primary Cover Image
        const primaryCoverWrapper = document.getElementById('primary-cover-preview-wrapper');
        const primaryCoverImg = document.getElementById('primary-cover-preview-img');
        const primaryCoverControls = document.getElementById('primary-cover-controls');
        const btnRemoveActiveCover = document.getElementById('btn-remove-active-cover');
        const btnOpenPrimaryPicker = document.getElementById('btn-open-primary-media-picker');
        const mediaPrimaryIdInput = document.getElementById('media_primary_id');
        const primaryFileInput = document.getElementById('primary_image');
        const removedTracker = document.getElementById('removed-images-tracker');

        // 1-Click Remove Cover Button
        btnRemoveActiveCover?.addEventListener('click', function () {
            const existingId = this.dataset.existingId;
            if (existingId && removedTracker) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'remove_image_ids[]';
                input.value = existingId;
                removedTracker.appendChild(input);
                this.dataset.existingId = '';
            }

            if (mediaPrimaryIdInput) mediaPrimaryIdInput.value = '';
            if (primaryFileInput) {
                primaryFileInput.value = '';
                const label = primaryFileInput.nextElementSibling;
                if (label) label.textContent = 'or upload from computer';
            }
            if (primaryCoverImg) primaryCoverImg.src = '';
            primaryCoverWrapper?.classList.add('d-none');
            primaryCoverControls?.classList.remove('d-none');
        });

        // Select Cover from Media Library
        btnOpenPrimaryPicker?.addEventListener('click', function () {
            if (window.wpMediaPicker) {
                window.wpMediaPicker.open({
                    mode: 'single',
                    title: 'Select Primary Product Image',
                    buttonText: 'Set Primary Image',
                    onSelect: function (selectedItem) {
                        if (selectedItem) {
                            if (mediaPrimaryIdInput) mediaPrimaryIdInput.value = selectedItem.id;
                            if (primaryCoverImg) primaryCoverImg.src = selectedItem.url;
                            if (primaryFileInput) {
                                primaryFileInput.value = '';
                                const label = primaryFileInput.nextElementSibling;
                                if (label) label.textContent = 'or upload from computer';
                            }
                            primaryCoverWrapper?.classList.remove('d-none');
                            primaryCoverControls?.classList.add('d-none');
                        }
                    }
                });
            }
        });

        // Upload Cover from Computer with Live Instant Preview
        primaryFileInput?.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    if (primaryCoverImg) primaryCoverImg.src = e.target.result;
                    if (mediaPrimaryIdInput) mediaPrimaryIdInput.value = '';
                    primaryCoverWrapper?.classList.remove('d-none');
                    primaryCoverControls?.classList.add('d-none');
                };
                reader.readAsDataURL(this.files[0]);
            }
        });

        // 1-Click Remove Existing Gallery Images
        document.querySelectorAll('.js-remove-existing-gallery').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const imgId = this.dataset.imageId;
                if (imgId && removedTracker) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'remove_image_ids[]';
                    input.value = imgId;
                    removedTracker.appendChild(input);
                }
                const card = this.closest('.gallery-item');
                if (card) {
                    card.style.transition = 'all 0.25s ease';
                    card.style.opacity = '0';
                    card.style.transform = 'scale(0.8)';
                    setTimeout(() => card.remove(), 250);
                }
            });
        });

        // WordPress Media Picker Integration for Gallery Images
        const btnOpenGalleryPicker = document.getElementById('btn-open-gallery-media-picker');
        const unifiedGalleryGrid = document.getElementById('unified-gallery-grid');

        btnOpenGalleryPicker?.addEventListener('click', function () {
            if (window.wpMediaPicker) {
                window.wpMediaPicker.open({
                    mode: 'multiple',
                    title: 'Select Product Gallery Images',
                    buttonText: 'Add to Gallery',
                    onSelect: function (selectedItems) {
                        if (selectedItems && selectedItems.length && unifiedGalleryGrid) {
                            selectedItems.forEach(item => {
                                if (document.querySelector(`input[name="media_gallery_ids[]"][value="${item.id}"]`)) {
                                    return;
                                }

                                const col = document.createElement('div');
                                col.className = 'col mb-2 gallery-item';
                                col.innerHTML = `
                                    <div class="border rounded p-1 position-relative bg-white text-center shadow-sm">
                                        <input type="hidden" name="media_gallery_ids[]" value="${item.id}">
                                        <img src="${item.url}" alt="${item.title || item.file_name}" class="img-fluid rounded" style="height: 75px; width: 100%; object-fit: cover;">
                                        <button type="button" class="btn btn-danger btn-xs position-absolute btn-remove-gallery-media" style="top: 3px; right: 3px; border-radius: 50%; width: 22px; height: 22px; padding: 0; display: flex; align-items: center; justify-content: center; box-shadow: 0 1px 4px rgba(0,0,0,0.3);" title="Remove">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                `;

                                col.querySelector('.btn-remove-gallery-media').addEventListener('click', function () {
                                    col.style.transition = 'all 0.2s ease';
                                    col.style.opacity = '0';
                                    setTimeout(() => col.remove(), 200);
                                });

                                unifiedGalleryGrid.appendChild(col);
                            });
                        }
                    }
                });
            }
        });

        // Direct Multi-File Upload from Computer with Instant Previews
        const galleryFileInput = document.getElementById('gallery_images');
        const galleryFileLabel = galleryFileInput ? galleryFileInput.nextElementSibling : null;

        galleryFileInput?.addEventListener('change', function () {
            // Remove previous local file previews (keep DB and Media Library items)
            unifiedGalleryGrid?.querySelectorAll('.local-file-preview').forEach(el => el.remove());

            if (this.files && this.files.length) {
                const count = this.files.length;
                if (galleryFileLabel) {
                    galleryFileLabel.textContent = `${count} file${count > 1 ? 's' : ''} selected (${count}টি ফাইল নির্বাচিত)`;
                }

                Array.from(this.files).forEach((file, index) => {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        const col = document.createElement('div');
                        col.className = 'col mb-2 gallery-item local-file-preview';
                        col.innerHTML = `
                            <div class="border border-success rounded p-1 position-relative bg-white text-center shadow-sm" style="border-width: 1.5px !important;">
                                <span class="badge badge-success position-absolute" style="top: 3px; left: 3px; font-size: 9px; z-index: 2;">New (${index + 1})</span>
                                <img src="${e.target.result}" alt="${file.name}" class="img-fluid rounded" style="height: 75px; width: 100%; object-fit: cover;">
                            </div>
                        `;
                        unifiedGalleryGrid?.appendChild(col);
                    };
                    reader.readAsDataURL(file);
                });
            } else {
                if (galleryFileLabel) {
                    galleryFileLabel.textContent = 'or upload files from computer';
                }
            }
        });
    });
</script>
