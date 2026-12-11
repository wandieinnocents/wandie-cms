<script>
    // data-copy="#input" copies a field, data-copy-from="#el" an element's text,
    // data-copy-text="..." a fixed text; data-reveal="#input" shows/hides a password field.
    document.addEventListener('click', function (event) {
        var button = event.target.closest('[data-copy], [data-copy-from], [data-copy-text]');
        if (button) {
            var text;
            if (button.hasAttribute('data-copy-text')) {
                text = button.getAttribute('data-copy-text');
            } else if (button.hasAttribute('data-copy-from')) {
                var source = document.querySelector(button.dataset.copyFrom);
                text = source ? source.textContent : '';
            } else {
                var field = document.querySelector(button.dataset.copy);
                text = field ? field.value : '';
            }
            if (!text) return;

            var done = function () {
                var label = button.innerHTML;
                button.textContent = 'Copied';
                setTimeout(function () { button.innerHTML = label; }, 1500);
            };
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(text).then(done);
            } else {
                var area = document.createElement('textarea');
                area.value = text;
                area.setAttribute('readonly', '');
                area.style.position = 'fixed';
                area.style.opacity = '0';
                document.body.appendChild(area);
                area.select();
                document.execCommand('copy');
                document.body.removeChild(area);
                done();
            }
            return;
        }

        var reveal = event.target.closest('[data-reveal]');
        if (reveal) {
            var input = document.querySelector(reveal.dataset.reveal);
            if (!input) return;
            var hidden = input.type === 'password';
            input.type = hidden ? 'text' : 'password';
            reveal.textContent = hidden ? 'Hide' : 'Show';
        }
    });
</script>
