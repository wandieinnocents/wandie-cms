function formatInvoiceClientLabel(client) {
    var name = client.display_name || [client.first_name, client.last_name].filter(Boolean).join(' ').trim() || 'Client';
    var parts = [name];
    if (client.display_meta) {
        parts.push(client.display_meta);
    } else {
        if (client.phone) {
            parts.push(client.phone);
        }
        if (client.email) {
            parts.push(client.email);
        }
    }
    return parts.join(' — ');
}

$(document).ready(function () {
    $('.select_searchable, .search_data').select2({ width: '100%' });

    $('#currency_id').select2({
        width: '100%',
        minimumResultsForSearch: 5,
        templateResult: function (state) {
            if (!state.id) {
                return state.text;
            }
            var $el = $(state.element);
            return $el.data('symbol') || state.text;
        },
        templateSelection: function (state) {
            if (!state.id) {
                return state.text;
            }
            var $el = $(state.element);
            return $el.data('symbol') || state.text;
        },
        matcher: function (params, data) {
            if ($.trim(params.term) === '') {
                return data;
            }
            if (!data.element) {
                return null;
            }
            var term = params.term.toLowerCase();
            var symbol = String($(data.element).data('symbol') || '').toLowerCase();
            var name = String($(data.element).data('name') || '').toLowerCase();
            if (symbol.indexOf(term) > -1 || name.indexOf(term) > -1) {
                return data;
            }
            return null;
        }
    });

    function getCurrencySymbol() {
        var sym = $('#currency_id option:selected').data('symbol') || '';
        $('#currency-symbol-display').text(sym ? '(' + sym + ')' : '');
        return sym;
    }

    function calculateRow($row) {
        var qty = parseFloat($row.find('.quantity-input').val()) || 0;
        var price = parseFloat($row.find('.unit-price-input').val()) || 0;
        var taxRate = parseFloat($row.find('.tax-rate-input').val()) || 0;
        var lineBase = qty * price;
        var taxAmount = (lineBase * taxRate) / 100;
        var lineTotal = lineBase + taxAmount;
        $row.find('.tax-amount-display').val(taxAmount.toFixed(2));
        $row.find('.line-total-display').val(lineTotal.toFixed(2));
        return { lineBase: lineBase, taxAmount: taxAmount };
    }

    function calculateTotals() {
        var subtotal = 0;
        var taxAmount = 0;
        $('.product-row').each(function () {
            var r = calculateRow($(this));
            subtotal += r.lineBase;
            taxAmount += r.taxAmount;
        });
        var discountType = $('#discount_type').val();
        var discountValue = parseFloat($('#discount_value').val()) || 0;
        var discountAmount = 0;
        if (discountType === 'percentage') {
            discountAmount = (subtotal * discountValue) / 100;
        } else {
            discountAmount = discountValue;
        }
        discountAmount = Math.min(discountAmount, subtotal);
        var grandTotal = subtotal - discountAmount + taxAmount;
        // amount_paid is owned by the payment ledger (Receive Payment), never
        // typed on this form — read the fixed value the page rendered it with.
        var amountPaid = parseFloat($('#balance_display').data('amount-paid')) || 0;
        var balance = grandTotal - amountPaid;
        $('#subtotal_display').val(subtotal.toFixed(2));
        $('#tax_amount_display').val(taxAmount.toFixed(2));
        $('#grand_total_display').val(grandTotal.toFixed(2));
        $('#balance_display').val(balance.toFixed(2));
    }

    $(document).on('change', '.product-select', function () {
        var $row = $(this).closest('.product-row');
        var $opt = $(this).find('option:selected');
        var priceTypes = $opt.data('price-types') || [];
        var $priceTypeSelect = $row.find('.price-type-select');

        if ($priceTypeSelect.length) {
            if (priceTypes.length > 0) {
                $priceTypeSelect.show().html('<option value="">Select Price Type</option>');
                priceTypes.forEach(function (pt) {
                    $priceTypeSelect.append('<option value="' + pt.id + '" data-price="' + pt.price + '">' + pt.name + '</option>');
                });
                var retail = priceTypes.find(function (pt) { return (pt.name || '').toLowerCase() === 'retail'; }) || priceTypes[0];
                $priceTypeSelect.val(retail.id);
                $row.find('.unit-price-input').val(retail.price);
            } else {
                $priceTypeSelect.hide().html('<option value="">Select Price Type</option>');
                $row.find('.unit-price-input').val($opt.data('price') || 0);
            }
        } else {
            $row.find('.unit-price-input').val($opt.data('price') || 0);
        }

        $row.find('.tax-rate-input').val($opt.data('tax-rate') || 0);
        var desc = $opt.data('description');
        if (desc) $row.find('input[name="description[]"]').val(desc);
        calculateTotals();
    });

    $(document).on('change', '.price-type-select', function () {
        var $row = $(this).closest('.product-row');
        var price = $(this).find('option:selected').data('price');
        if (price !== undefined && price !== '') {
            $row.find('.unit-price-input').val(price);
        }
        calculateTotals();
    });

    $(document).on('input', '.quantity-input, .unit-price-input, .tax-rate-input, #discount_value', calculateTotals);
    $(document).on('change', '#discount_type, #currency_id', function () {
        getCurrencySymbol();
        calculateTotals();
    });

    $('#add-product').on('click', function () {
        var $container = $('#products-container');
        var $first = $container.find('.product-row').first();
        $first.find('.select_searchable').select2('destroy');
        var $clone = $first.clone();
        $clone.find('input').val('');
        $clone.find('select').val('');
        $clone.find('.price-type-select').empty().append('<option value="">Select Price Type</option>').hide();
        $clone.find('.tax-amount-display, .line-total-display').val('0.00');
        $clone.find('.quantity-input').val(1);
        $clone.find('input[name="item_id[]"]').val('');
        $clone.find('.remove-product').show();
        $container.append($clone);
        $container.find('.select_searchable').select2({ width: '100%' });
        if (typeof feather !== 'undefined') {
            feather.replace();
        }
        calculateTotals();
        var $newRow = $container.find('.product-row').last();
        $('html, body').animate({
            scrollTop: $newRow.offset().top - 120
        }, 300);
        $newRow.find('.product-select').focus();
    });

    $(document).on('click', '.remove-product', function () {
        if ($('#products-container .product-row').length > 1) {
            $(this).closest('.product-row').remove();
            calculateTotals();
        }
    });

    $('.btn-save-draft').on('click', function () {
        $('#save_action').val('draft');
    });
    $('.btn-save-complete').on('click', function () {
        $('#save_action').val($(this).data('save-action') || 'complete');
    });

    function resetAddClientModalForm() {
        var form = document.getElementById('add-client-form');
        if (!form) {
            return;
        }
        form.reset();
        $('#add-client-modal-errors').addClass('d-none').empty();
        var modal = $('#addClientModal');
        // Excludes radio/checkbox: jQuery's .val('') on those sets the DOM
        // .value property itself (not the checked state) since its valHook
        // only special-cases array values — this was silently corrupting the
        // client_type radios' values to '', so the Customer Type toggle read
        // an empty string on change and never detected "organization".
        // form.reset() above already restores radios/checkboxes correctly.
        modal.find('input:not([type="hidden"]):not([type="file"]):not([type="radio"]):not([type="checkbox"]), textarea').val('');
        modal.find('select').each(function () {
            var $sel = $(this);
            $sel.val('');
            if ($sel.data('select2')) {
                $sel.select2('destroy');
            }
        });
        modal.find('input[type="file"]').val('');
        // Force Individual checked explicitly rather than trusting form.reset()
        // to have restored it — this is the field a blank submission actually
        // needs, and relying on the browser's default-checked restoration was
        // the reported cause of "The client type field is required" even when
        // every visible field looked filled in correctly.
        var defaultType = modal.find('#client_type_individual')[0];
        if (defaultType) {
            defaultType.checked = true;
            defaultType.dispatchEvent(new Event('change', { bubbles: true }));
        }
    }

    $('#addClientModal').on('show.bs.modal', resetAddClientModalForm);

    $('#addClientModal').on('shown.bs.modal', function () {
        var modal = $(this);
        modal.find('.select_district').each(function () {
            if ($(this).data('select2')) {
                $(this).select2('destroy');
            }
            $(this).select2({ width: '100%', dropdownParent: modal });
        });
    });

    $('#addClientModal').on('hidden.bs.modal', function () {
        resetAddClientModalForm();
    });

    $('#add-client-form').on('submit', function (e) {
        e.preventDefault();
        var formData = new FormData(this);
        var errorsDiv = $('#add-client-modal-errors');
        errorsDiv.addClass('d-none').empty();
        $.ajax({
            url: '/clients/store-ajax',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
            success: function (response) {
                if (response.success && response.client) {
                    var c = response.client;
                    var text = formatInvoiceClientLabel(c);
                    var opt = new Option(text, c.id, true, true);
                    $(opt).attr('data-email', c.email || '').attr('data-phone', c.phone || '');
                    $('#client-select').append(opt).trigger('change');
                    $('#addClientModal').modal('hide');
                    resetAddClientModalForm();
                }
            },
            error: function (xhr) {
                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    var html = '<ul class="mb-0">';
                    $.each(xhr.responseJSON.errors, function (f, msgs) {
                        $.each(msgs, function (i, m) { html += '<li>' + m + '</li>'; });
                    });
                    html += '</ul>';
                    errorsDiv.html(html).removeClass('d-none');
                } else {
                    errorsDiv.html('An error occurred.').removeClass('d-none');
                }
            }
        });
    });

    getCurrencySymbol();
    calculateTotals();

    if (typeof feather !== 'undefined') {
        feather.replace();
    }
});
