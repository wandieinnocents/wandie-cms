/**
 * Reusable invoice email send UX (SweetAlert confirmations + progress).
 * Usage: InvoiceEmailSend.bindForm('.invoice-send-email-form');
 */
(function (global) {
    'use strict';

    function hasValidEmail(email) {
        return typeof email === 'string' && email.trim().length > 0;
    }

    function progressHtml(label, hint) {
        return (
            '<div class="inv-email-progress">' +
            '<p class="inv-email-progress__label">' + (label || 'Sending email…') + '</p>' +
            '<div class="inv-email-progress__track" role="progressbar" aria-valuemin="0" aria-valuemax="100">' +
            '<div class="inv-email-progress__bar"></div>' +
            '</div>' +
            '<p class="inv-email-progress__hint">' + (hint || 'Please wait while we deliver your message.') + '</p>' +
            '</div>'
        );
    }

    function showMissingEmailAlert(options) {
        var clientName = options.clientName || 'This client';
        var editUrl = options.editUrl || '#';
        var invoiceLabel = options.invoiceLabel ? ' for <strong>' + options.invoiceLabel + '</strong>' : '';

        if (typeof Swal === 'undefined') {
            if (global.confirm(clientName + ' has no email on file. Open the client profile to add one?')) {
                global.location.href = editUrl;
            }
            return Promise.resolve({ isConfirmed: false });
        }

        return Swal.fire({
            title: 'Email address required',
            icon: 'warning',
            html:
                '<div class="text-center">' +
                '<p class="mb-2" style="font-size:0.9375rem;color:#334155;">' +
                'We cannot send this invoice' + invoiceLabel + ' because <strong>' + clientName + '</strong> does not have an email address on file.</p>' +
                '<p class="mb-0" style="font-size:0.875rem;color:#64748b;">Add a valid email to the client record, then return here to send the invoice.</p>' +
                '</div>',
            showCancelButton: true,
            confirmButtonText: 'Update client',
            cancelButtonText: 'Not now',
            confirmButtonColor: '#1e40af',
            cancelButtonColor: '#94a3b8',
            reverseButtons: true,
            focusCancel: true
        }).then(function (result) {
            if (result.isConfirmed && editUrl && editUrl !== '#') {
                global.location.href = editUrl;
            }
            return result;
        });
    }

    function showSendingProgress(options) {
        options = options || {};
        if (typeof Swal === 'undefined') {
            return null;
        }

        Swal.fire({
            title: options.title || 'Sending invoice',
            html: progressHtml(options.label, options.hint),
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false
        });

        return Swal;
    }

    function confirmSend(options) {
        if (typeof Swal === 'undefined') {
            return Promise.resolve({ isConfirmed: true });
        }

        var recipient = options.recipientEmail || 'the client';

        return Swal.fire({
            title: 'Send invoice by email?',
            icon: 'question',
            html:
                '<div class="text-center">' +
                '<p class="mb-2" style="font-size:0.9375rem;color:#334155;">' +
                'The invoice will be sent as a PDF attachment to:</p>' +
                '<p class="mb-0"><strong style="color:#1e40af;">' + recipient + '</strong></p>' +
                '</div>',
            showCancelButton: true,
            confirmButtonText: 'Yes, send now',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#059669',
            cancelButtonColor: '#94a3b8',
            reverseButtons: true
        });
    }

    function bindBlockedButtons(selector) {
        document.querySelectorAll(selector).forEach(function (btn) {
            if (btn.dataset.invoiceEmailBlockedBound === '1') {
                return;
            }
            btn.dataset.invoiceEmailBlockedBound = '1';

            btn.addEventListener('click', function () {
                showMissingEmailAlert({
                    clientName: btn.dataset.clientName || 'Client',
                    editUrl: btn.dataset.clientEditUrl || '#',
                    invoiceLabel: btn.dataset.invoiceNumber || ''
                });
            });
        });
    }

    function bindForm(selector) {
        document.querySelectorAll(selector).forEach(function (form) {
            if (form.dataset.invoiceEmailBound === '1') {
                return;
            }
            form.dataset.invoiceEmailBound = '1';

            form.addEventListener('submit', function (event) {
                event.preventDefault();

                var email = (form.dataset.clientEmail || '').trim();
                var editUrl = form.dataset.clientEditUrl || '#';
                var clientName = form.dataset.clientName || 'Client';
                var invoiceLabel = form.dataset.invoiceNumber || '';

                if (!hasValidEmail(email)) {
                    showMissingEmailAlert({
                        clientName: clientName,
                        editUrl: editUrl,
                        invoiceLabel: invoiceLabel
                    });
                    return;
                }

                confirmSend({ recipientEmail: email }).then(function (result) {
                    if (!result.isConfirmed) {
                        return;
                    }

                    showSendingProgress({
                        title: 'Sending invoice',
                        label: 'Delivering email to ' + email + '…',
                        hint: 'Generating PDF and sending. Do not close this window.'
                    });

                    form.submit();
                });
            });
        });
    }

    global.InvoiceEmailSend = {
        hasValidEmail: hasValidEmail,
        progressHtml: progressHtml,
        showMissingEmailAlert: showMissingEmailAlert,
        showSendingProgress: showSendingProgress,
        confirmSend: confirmSend,
        bindForm: bindForm,
        bindBlockedButtons: bindBlockedButtons
    };
})(typeof window !== 'undefined' ? window : this);
