{{--
    Shows a "Saving…" label with a spinner on the clicked submit button while a
    plain server-rendered form posts, so a slow save doesn't look like nothing
    is happening. This is a real,
    unintercepted browser submission — the button's label simply
    stays until the response page (success redirect or a validation-error
    re-render) replaces the DOM, so there is nothing to restore it to.

    The clicked button keeps its `disabled` property false: some forms
    (point_of_sale) use a named submit button (submit_btn=complete vs
    complete_and_print) to decide server-side behaviour, and a disabled
    button contributes no name/value pair to the POST. It gets the
    `.btn-saving` class instead, which blocks clicks via pointer-events so it
    still looks and behaves disabled. Sibling submit buttons are genuinely
    disabled, so a second click can't fire a different action mid-save.

    Usage:
        @include('partials.form_saving_state', ['formSelector' => '#my-form'])
--}}
<style>
    .btn-saving-spinner {
        display: inline-block;
        width: 13px;
        height: 13px;
        margin-right: 6px;
        vertical-align: -2px;
        border: 2px solid rgba(255, 255, 255, 0.55);
        border-top-color: #fff;
        border-radius: 50%;
        animation: btn-saving-spin 0.7s linear infinite;
    }

    @keyframes btn-saving-spin {
        to {
            transform: rotate(360deg);
        }
    }

    .btn-saving {
        pointer-events: none;
        opacity: 0.75;
        cursor: not-allowed;
    }
</style>
<script>
    (function () {
        var form = document.querySelector(@json($formSelector));
        if (!form || form.dataset.savingStateBound === 'true') {
            return;
        }
        form.dataset.savingStateBound = 'true';

        form.addEventListener('submit', function (event) {
            if (form.dataset.saving === 'true') {
                event.preventDefault();
                return;
            }

            var submitter = event.submitter || form.querySelector('button[type="submit"]');
            if (!submitter) {
                return;
            }

            form.dataset.saving = 'true';

            form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach(function (button) {
                if (button !== submitter) {
                    button.disabled = true;
                }
            });

            if (submitter.tagName === 'BUTTON') {
                submitter.classList.add('btn-saving');
                submitter.innerHTML = '<span class="btn-saving-spinner" aria-hidden="true"></span>Saving…';
            }
        });
    })();
</script>
