{{--
  Reusable SweetAlert2 helper.

  Include once in a layout:
    @include('partials.sweetalert')

  Form confirm (auto-bound) — defaults are general delete copy:
    <form class="js-swal-confirm" method="POST" action="...">
        @csrf
        <button type="submit">Delete</button>
    </form>

  Optional overrides:
    data-swal-title, data-swal-text, data-swal-icon, data-swal-confirm,
    data-swal-cancel, data-swal-tone, data-swal-meta-title, data-swal-meta-text,
    data-swal-meta-warn

  Programmatic:
    AppSwal.confirm({ title, text, icon, confirmText, cancelText, tone })
    AppSwal.success({ title, text })
    AppSwal.error({ title, text })
    AppSwal.toast({ title, icon })
    AppSwal.fire(options)
--}}
@once
<style>
    .swal2-popup.app-swal {
        font-family: inherit;
        border-radius: 16px;
        padding: 1.75rem 1.5rem 1.5rem;
        box-shadow: 0 24px 60px rgba(15, 26, 40, 0.18);
        border: 1px solid rgba(15, 26, 40, 0.08);
        color: #0f1a28;
    }
    .swal2-popup.app-swal .swal2-title {
        font-size: 1.45rem;
        font-weight: 650;
        color: #0f1a28;
    }
    .swal2-popup.app-swal .swal2-html-container {
        color: #243448;
        font-size: 0.95rem;
        line-height: 1.55;
        margin: 0.35rem 0 0;
    }
    .swal2-popup.app-swal .swal2-icon {
        margin-top: 0.35rem;
        margin-bottom: 0.65rem;
    }
    .app-swal-meta {
        margin-top: 0.9rem;
        padding: 0.75rem 0.9rem;
        border-radius: 10px;
        background: #e8f1f8;
        border: 1px solid rgba(15, 26, 40, 0.1);
        text-align: left;
        font-size: 0.88rem;
    }
    .app-swal-meta.is-danger {
        background: #f8e9eb;
        border-color: rgba(143, 45, 45, 0.18);
    }
    .app-swal-meta strong {
        display: block;
        color: #0f1a28;
        margin-bottom: 0.15rem;
    }
    .app-swal-meta span {
        display: block;
        color: #5b6f82;
    }
    .app-swal-meta .warn {
        margin-top: 0.55rem;
        color: #8f2d2d;
        font-weight: 600;
    }
    .swal2-popup.app-swal .swal2-actions {
        gap: 0.55rem;
        margin-top: 1.35rem;
    }
    .swal2-popup.app-swal .swal2-styled {
        border-radius: 10px !important;
        font-weight: 600 !important;
        padding: 0.65rem 1.15rem !important;
        box-shadow: none !important;
    }
    .swal2-popup.app-swal .swal2-cancel {
        background: #e8eef4 !important;
        color: #243448 !important;
    }
    .swal2-popup.app-swal.tone-danger .swal2-confirm { background: #8f2d2d !important; }
    .swal2-popup.app-swal.tone-warning .swal2-confirm { background: #8a6a12 !important; }
    .swal2-popup.app-swal.tone-ok .swal2-confirm { background: #1d6b45 !important; }
    .swal2-popup.app-swal.tone-accent .swal2-confirm { background: #1a4f7a !important; }
</style>

<script src="{{ asset('assets/backend_assets/assets/js/sweetalert.js') }}"></script>
<script>
(function () {
    if (window.AppSwal) return;

    function escapeHtml(value) {
        return String(value == null ? '' : value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function buildHtml(options) {
        var parts = [];
        if (options.html) {
            parts.push(options.html);
        } else if (options.text) {
            parts.push('<p>' + escapeHtml(options.text) + '</p>');
        }

        if (options.metaTitle || options.metaText || options.metaWarn) {
            var toneClass = options.tone === 'danger' ? ' is-danger' : '';
            parts.push('<div class="app-swal-meta' + toneClass + '">');
            if (options.metaTitle) {
                parts.push('<strong>' + escapeHtml(options.metaTitle) + '</strong>');
            }
            if (options.metaText) {
                parts.push('<span>' + escapeHtml(options.metaText) + '</span>');
            }
            if (options.metaWarn) {
                parts.push('<span class="warn">' + escapeHtml(options.metaWarn) + '</span>');
            }
            parts.push('</div>');
        }

        return parts.join('') || undefined;
    }

    function fire(options) {
        options = options || {};
        var tone = options.tone || 'danger';
        var html = buildHtml(options);

        return Swal.fire(Object.assign({
            customClass: {
                popup: 'app-swal tone-' + tone,
            },
            icon: options.icon || 'warning',
            title: options.title || 'Delete?',
            html: html,
            text: html ? undefined : (options.text || "You won't be able to revert this!"),
            showCancelButton: options.showCancelButton !== false,
            focusCancel: options.focusCancel !== false,
            confirmButtonText: options.confirmText || options.confirmButtonText || 'Yes, delete',
            cancelButtonText: options.cancelText || options.cancelButtonText || 'Cancel',
            reverseButtons: options.reverseButtons !== false,
            buttonsStyling: true,
        }, options.swal || {}));
    }

    function confirm(options) {
        return fire(options).then(function (result) {
            return !!(result && result.isConfirmed);
        });
    }

    function optionsFromForm(form) {
        var text = form.getAttribute('data-swal-text');
        var title = form.getAttribute('data-swal-title');
        var confirmText = form.getAttribute('data-swal-confirm');
        var cancelText = form.getAttribute('data-swal-cancel');
        var icon = form.getAttribute('data-swal-icon');
        var tone = form.getAttribute('data-swal-tone');

        return {
            title: title || 'Delete?',
            text: text === null ? "You won't be able to revert this!" : text,
            html: form.getAttribute('data-swal-html') || '',
            icon: icon || 'warning',
            confirmText: confirmText || 'Yes, delete',
            cancelText: cancelText || 'Cancel',
            tone: tone || 'danger',
            metaTitle: form.getAttribute('data-swal-meta-title') || '',
            metaText: form.getAttribute('data-swal-meta-text') || '',
            metaWarn: form.getAttribute('data-swal-meta-warn') || '',
        };
    }

    function bindConfirmForms(root) {
        (root || document).querySelectorAll('form.js-swal-confirm').forEach(function (form) {
            if (form.dataset.swalBound === '1') return;
            form.dataset.swalBound = '1';

            form.addEventListener('submit', function (event) {
                if (form.dataset.swalConfirmed === '1') {
                    delete form.dataset.swalConfirmed;
                    return;
                }

                event.preventDefault();
                confirm(optionsFromForm(form)).then(function (ok) {
                    if (!ok) return;
                    form.dataset.swalConfirmed = '1';
                    form.submit();
                });
            });
        });
    }

    window.AppSwal = {
        fire: fire,
        confirm: confirm,
        success: function (options) {
            options = options || {};
            return fire(Object.assign({
                icon: 'success',
                tone: 'ok',
                showCancelButton: false,
                confirmText: options.confirmText || 'OK',
                focusCancel: false,
            }, options));
        },
        error: function (options) {
            options = options || {};
            return fire(Object.assign({
                icon: 'error',
                tone: 'danger',
                showCancelButton: false,
                confirmText: options.confirmText || 'OK',
                focusCancel: false,
            }, options));
        },
        toast: function (options) {
            options = options || {};
            return Swal.fire({
                toast: true,
                position: options.position || 'top-end',
                icon: options.icon || 'success',
                title: options.title || '',
                showConfirmButton: false,
                timer: options.timer || 2800,
                timerProgressBar: true,
            });
        },
        bind: bindConfirmForms,
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            bindConfirmForms(document);
        });
    } else {
        bindConfirmForms(document);
    }
})();
</script>
@endonce
