{{-- Page loader: a top progress bar plus a centred spinner card, shown system
     wide whenever a link or form takes the user to another page in the app
     (sidebars, menu hub pages, tables, buttons, form submits). Downloads, new
     tabs, modals/dropdowns and anything a script handles itself are skipped.
     Add data-no-loader to a link, form or container to opt it out. --}}
<style>
    #page-loader-bar {
        position: fixed;
        top: 0;
        left: 0;
        height: 3px;
        width: 0;
        z-index: 100000;
        background: linear-gradient(90deg, #1a4f7a, #2f86c9, #5cc0ff);
        box-shadow: 0 0 10px rgba(47, 134, 201, .7), 0 0 4px rgba(47, 134, 201, .5);
        opacity: 0;
        transition: width .25s ease, opacity .3s ease;
        pointer-events: none;
    }

    #page-loader-bar.is-active {
        opacity: 1;
    }

    #page-loader-overlay {
        position: fixed;
        inset: 0;
        z-index: 99999;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(245, 247, 250, .55);
        -webkit-backdrop-filter: blur(2px);
        backdrop-filter: blur(2px);
        opacity: 0;
        visibility: hidden;
        transition: opacity .2s ease, visibility .2s ease;
    }

    #page-loader-overlay.is-active {
        opacity: 1;
        visibility: visible;
    }

    .page-loader-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 14px;
        min-width: 180px;
        padding: 26px 32px 22px;
        border-radius: 14px;
        background: #ffffff;
        box-shadow: 0 12px 40px rgba(16, 38, 61, .18);
        transform: translateY(6px) scale(.98);
        transition: transform .2s ease;
    }

    #page-loader-overlay.is-active .page-loader-card {
        transform: none;
    }

    .page-loader-spinner {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        border: 4px solid rgba(26, 79, 122, .15);
        border-top-color: #1a4f7a;
        border-right-color: #2f86c9;
        animation: page-loader-spin .75s linear infinite;
    }

    .page-loader-text {
        margin: 0;
        font-size: 14px;
        font-weight: 600;
        color: #1a4f7a;
        letter-spacing: .2px;
        text-align: center;
    }

    .page-loader-subtext {
        margin: -8px 0 0;
        font-size: 12px;
        color: #74788d;
        text-align: center;
        max-width: 220px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    /* Highlight the link the user just clicked. */
    a.page-loader-clicked {
        opacity: .75;
        position: relative;
    }

    @keyframes page-loader-spin {
        to { transform: rotate(360deg); }
    }

    @media (prefers-reduced-motion: reduce) {
        .page-loader-spinner { animation-duration: 1.6s; }
        #page-loader-bar, #page-loader-overlay, .page-loader-card { transition: none; }
    }
</style>

<div id="page-loader-bar" aria-hidden="true"></div>
<div id="page-loader-overlay" role="status" aria-live="polite" aria-hidden="true">
    <div class="page-loader-card">
        <div class="page-loader-spinner"></div>
        <p class="page-loader-text">Loading&hellip;</p>
        <p class="page-loader-subtext" id="page-loader-target"></p>
    </div>
</div>

<script>
    (function () {
        var bar = document.getElementById('page-loader-bar');
        var overlay = document.getElementById('page-loader-overlay');
        var targetLabel = document.getElementById('page-loader-target');

        var statusText = document.querySelector('#page-loader-overlay .page-loader-text');

        var OVERLAY_DELAY = 150;   // skip the overlay on very fast loads
        var FAILSAFE = 12000;      // hide if the page never unloads (e.g. a download)

        // URLs that return a file instead of a page: the browser stays put, so
        // a loader would just hang until the failsafe.
        var FILE_URL = /(download|export|excel|\.(pdf|csv|xlsx?|zip|docx?)(\?|$)|\/pdf(\/|\?|$)|[-_]csv(\/|\?|$))/i;

        // Bootstrap toggles open something on the same page (tooltip is fine,
        // it's just decoration on real links).
        var TOGGLE = /^(modal|dropdown|tab|pill|collapse|offcanvas|popover)$/;

        var trickleTimer, overlayTimer, failsafeTimer, clickedLink;
        var progress = 0;
        var active = false;

        function setProgress(value) {
            progress = value;
            bar.style.width = value + '%';
        }

        function labelFor(el) {
            if (!el) return '';
            var text = el.getAttribute('data-loader-label') || el.textContent || el.value || '';
            text = text.replace(/\s+/g, ' ').trim();
            return text.length > 60 ? '' : text; // long text = a card/row, not a label
        }

        function start(el, message) {
            stop(true);
            active = true;
            clickedLink = el && el.tagName === 'A' ? el : null;
            if (clickedLink) clickedLink.classList.add('page-loader-clicked');

            statusText.textContent = message || 'Loading…';
            var label = labelFor(el);
            targetLabel.textContent = label;
            targetLabel.style.display = label ? '' : 'none';

            bar.classList.add('is-active');
            setProgress(8);
            trickleTimer = setInterval(function () {
                // Ease towards 90% but never reach it until the page unloads.
                if (progress < 90) setProgress(progress + (90 - progress) * 0.08);
            }, 200);

            overlayTimer = setTimeout(function () {
                overlay.classList.add('is-active');
                overlay.setAttribute('aria-hidden', 'false');
            }, OVERLAY_DELAY);

            failsafeTimer = setTimeout(stop, FAILSAFE);
        }

        function stop(immediate) {
            active = false;
            clearInterval(trickleTimer);
            clearTimeout(overlayTimer);
            clearTimeout(failsafeTimer);
            overlay.classList.remove('is-active');
            overlay.setAttribute('aria-hidden', 'true');
            if (clickedLink) clickedLink.classList.remove('page-loader-clicked');
            clickedLink = null;

            if (immediate === true) {
                bar.classList.remove('is-active');
                setProgress(0);
                return;
            }
            setProgress(100);
            setTimeout(function () {
                bar.classList.remove('is-active');
                setTimeout(function () { setProgress(0); }, 300);
            }, 200);
        }

        // True when navigating to this URL loads a new page in this tab.
        function isPageUrl(raw) {
            var url;
            try { url = new URL(raw, window.location.href); } catch (e) { return false; }
            if (url.origin !== window.location.origin) return false;
            if (!/^https?:$/.test(url.protocol)) return false;
            if (FILE_URL.test(url.pathname + url.search)) return false;
            // Same page, only the hash differs: no navigation happens.
            if (url.hash && url.pathname === window.location.pathname && url.search === window.location.search) return false;
            return true;
        }

        function optedOut(el) {
            return !!(el.closest && el.closest('[data-no-loader]'));
        }

        function shouldHandleLink(event, link) {
            if (event.defaultPrevented) return false;   // AJAX / confirm() handlers
            if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return false;
            if (optedOut(link) || link.hasAttribute('download')) return false;
            if (link.target && link.target.toLowerCase() !== '_self') return false;

            var href = link.getAttribute('href');
            if (!href || href.charAt(0) === '#' || /^\s*(javascript|mailto|tel|sms|whatsapp|data|blob):/i.test(href)) return false;
            if (link.classList.contains('has-arrow')) return false;  // sidebar submenu toggles

            var toggle = link.getAttribute('data-bs-toggle') || link.getAttribute('data-toggle');
            if (toggle && TOGGLE.test(toggle)) return false;

            if (link.getAttribute('role') === 'button' || link.getAttribute('role') === 'tab') return false;
            if (link.closest('.dataTables_paginate, .dt-buttons, .pagination-ajax')) return false;

            return isPageUrl(link.href);
        }

        function shouldHandleForm(event, form, submitter) {
            if (event.defaultPrevented) return false;   // AJAX / validation
            if (optedOut(form) || (submitter && optedOut(submitter))) return false;

            var target = (submitter && submitter.getAttribute('formtarget')) || form.getAttribute('target');
            if (target && target.toLowerCase() !== '_self') return false;

            var action = (submitter && submitter.getAttribute('formaction')) || form.getAttribute('action') || window.location.href;
            if (/^\s*javascript:/i.test(action)) return false;
            return isPageUrl(action);
        }

        // Bubble phase, so page scripts (metisMenu, DataTables, SweetAlert,
        // AJAX forms...) get the chance to preventDefault first. A listener
        // on document still runs after all of those.
        document.addEventListener('click', function (event) {
            var link = event.target.closest ? event.target.closest('a[href]') : null;
            if (link && shouldHandleLink(event, link)) start(link);
        });

        document.addEventListener('submit', function (event) {
            var form = event.target;
            var submitter = event.submitter || null;
            if (!shouldHandleForm(event, form, submitter)) return;

            var method = ((submitter && submitter.getAttribute('formmethod')) || form.getAttribute('method') || 'get').toLowerCase();
            var spoofed = form.querySelector('input[name="_method"]');
            if (spoofed) method = spoofed.value.toLowerCase();

            var message = method === 'get' ? 'Loading…'
                : method === 'delete' ? 'Deleting…'
                : 'Saving…';
            start(submitter, message);
        });

        // Anything else leaving the page (window.location = ..., select
        // onchange redirects) still gets the top bar, just not the overlay.
        window.addEventListener('beforeunload', function () {
            if (active) return;
            bar.classList.add('is-active');
            setProgress(30);
            clearTimeout(failsafeTimer);
            failsafeTimer = setTimeout(function () { stop(true); }, FAILSAFE);
        });

        // Coming back via the browser back/forward cache: clear any leftover loader.
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) stop(true);
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && active) stop();
        });

        // Allow other scripts to drive it, e.g. window.PageLoader.start(el).
        window.PageLoader = { start: start, stop: stop };
    })();
</script>
