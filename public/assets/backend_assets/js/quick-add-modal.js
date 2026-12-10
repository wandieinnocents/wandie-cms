/**
 * Generic "quick add" AJAX modal wiring, shared by every reference-data
 * dropdown (branch, category, brand, unit, supplier, ...) that needs an
 * inline "Add X" flow: open modal -> submit via AJAX -> append + select the
 * new option in the target dropdown -> close modal. Modeled on the Add
 * Client modal already used on POS/Invoices/Quotations/Asset Hires.
 *
 * options:
 *   modalId        - id of the .modal element (without #)
 *   formId         - id of the <form> inside the modal
 *   errorsId       - id of the errors <div> inside the modal
 *   url            - the store-ajax endpoint to POST to
 *   targetSelectId - id of the <select> to append the new option into
 *   buildOption    - function(response) => { value, text }
 *   onSuccess      - optional function(response) called after the option is selected
 */
function initQuickAddModal(options) {
    var $modal = $('#' + options.modalId);
    if (!$modal.length) {
        return;
    }
    var $form = $('#' + options.formId);
    var $errors = $('#' + options.errorsId);

    function resetForm() {
        var form = document.getElementById(options.formId);
        if (!form) return;
        form.reset();
        $errors.addClass('d-none').empty();
    }

    $modal.on('shown.bs.modal', function () {
        $modal.find('.select_district').each(function () {
            if ($(this).data('select2')) {
                $(this).select2('destroy');
            }
            $(this).select2({ width: '100%', dropdownParent: $modal });
        });
    });

    $modal.on('hidden.bs.modal', function () {
        $modal.find('.select_district').each(function () {
            if ($(this).data('select2')) {
                $(this).select2('destroy');
            }
        });
        resetForm();
    });

    $form.on('submit', function (e) {
        e.preventDefault();
        var formData = new FormData($form[0]);
        $errors.addClass('d-none').empty();

        $.ajax({
            url: options.url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            success: function (response) {
                if (!response.success) {
                    return;
                }
                var option = options.buildOption(response);
                var newOption = new Option(option.text, option.value, true, true);
                $('#' + options.targetSelectId).append(newOption).val(option.value).trigger('change');

                $modal.modal('hide');
                $form[0].reset();

                if (typeof options.onSuccess === 'function') {
                    options.onSuccess(response);
                }
            },
            error: function (xhr) {
                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    var html = '<ul class="mb-0">';
                    $.each(xhr.responseJSON.errors, function (field, messages) {
                        $.each(messages, function (i, msg) {
                            html += '<li>' + msg + '</li>';
                        });
                    });
                    html += '</ul>';
                    $errors.html(html).removeClass('d-none');
                } else {
                    $errors.html('An error occurred. Please try again.').removeClass('d-none');
                }
            }
        });
    });
}
