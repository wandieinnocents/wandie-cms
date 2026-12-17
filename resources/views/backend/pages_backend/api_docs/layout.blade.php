{{--
    Shell of the API Docs pages: page list and search on the left, @yield('docs') on the right.
    $navigation, $searchIndex: App\Services\Api\Docs\ApiDocs; $base: API base URL; $page: the open page or null
--}}
@extends('backend.layouts_backend.master2')

@section('title')
    {{ $page ? $page['title'].' · API Docs' : 'API Docs' }}
@endsection

@section('extra_styles')
    <style>
        .apd { display: grid; grid-template-columns: 250px minmax(0, 1fr); gap: 1.25rem; align-items: start; }
        .apd-nav { position: sticky; top: 76px; max-height: calc(100vh - 96px); overflow-y: auto; background: #fff; border: 1px solid #e8edf3; border-radius: 14px; padding: .9rem; }
        .apd-nav a { display: block; padding: .28rem .6rem; border-radius: 7px; color: #475569; font-size: .84rem; }
        .apd-nav a:hover { background: #f1f5f9; color: #0e2e50; }
        .apd-nav a.active { background: rgba(0, 193, 148, .12); color: #00755a; font-weight: 700; }
        .apd-nav summary { cursor: pointer; font-size: .72rem; font-weight: 800; letter-spacing: .06em; text-transform: uppercase; color: #0e2e50; padding: .5rem .3rem .3rem; }
        .apd-nav .section { font-size: .72rem; font-weight: 700; color: #64748b; padding: .5rem .6rem .1rem; }
        .apd code { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace !important; }
        .apd-search { position: sticky; top: -.9rem; z-index: 2; background: #fff; margin: -.9rem 0 .5rem; padding-top: .9rem; }
        .apd-results { display: none; margin-top: .4rem; border: 1px solid #e3e9f0; border-radius: 10px; max-height: 320px; overflow-y: auto; }
        .apd-results.open { display: block; }
        .apd-results a { border-bottom: 1px solid #f0f3f7; border-radius: 0; padding: .45rem .6rem; }
        .apd-results small { display: block; color: #64748b; word-break: break-all; }
        .apd-results p { margin: 0; padding: .6rem; font-size: .82rem; color: #64748b; }

        .apd-head { border-radius: 14px; padding: 1.25rem 1.4rem; color: #fff; margin-bottom: 1rem; background: linear-gradient(135deg, #0e2e50 0%, #082039 100%); }
        .apd-head h4 { color: #fff; font-weight: 800; margin: 0 0 .3rem; }
        .apd-head p { color: #c5d6e6; margin: 0; max-width: 720px; }
        .apd-head code { color: #4be3bd; background: rgba(255, 255, 255, .08); border-radius: 5px; padding: .05rem .3rem; }
        .apd-base { display: inline-flex; align-items: center; gap: .6rem; margin-top: .9rem; max-width: 100%; background: rgba(255, 255, 255, .08); border: 1px solid rgba(255, 255, 255, .16); border-radius: 10px; padding: .3rem .3rem .3rem .8rem; }
        .apd-base code { background: none; color: #fff; padding: 0; word-break: break-all; }

        .apd-card { background: #fff; border: 1px solid #e8edf3; border-radius: 14px; padding: 1.1rem 1.25rem; margin-bottom: 1rem; }
        .apd-card h5 { font-weight: 800; color: #0e2e50; font-size: 1rem; margin: 0 0 .6rem; }
        .apd-card > :last-child { margin-bottom: 0; }
        .apd h5[id], .apd-card[id], .apd-ep { scroll-margin-top: 84px; }
        .apd-title { display: flex; align-items: center; justify-content: space-between; gap: .5rem; margin: 1.5rem 0 .7rem; }
        .apd-title h5 { font-weight: 800; color: #0e2e50; margin: 0; }
        .apd-title small { color: #64748b; display: block; }

        .apd-m { display: inline-block; min-width: 58px; text-align: center; font-size: .68rem; font-weight: 800; border-radius: 6px; padding: .22rem .4rem; }
        .apd-m.GET { background: #dcf5ec; color: #00694f; } .apd-m.POST { background: #dfeaf8; color: #1a5490; }
        .apd-m.PATCH, .apd-m.PUT { background: #fdecd0; color: #7d4400; } .apd-m.DELETE { background: #fbe0e4; color: #9c2236; }
        .apd-access { font-size: .7rem; font-weight: 700; border-radius: 999px; padding: .12rem .55rem; white-space: nowrap; }
        .apd-access.open { background: #e6f8f2; color: #00694f; } .apd-access.token { background: #fff4e0; color: #7d4400; }

        .apd-ep { background: #fff; border: 1px solid #e8edf3; border-radius: 12px; margin-bottom: .6rem; }
        .apd-ep > summary { display: flex; align-items: center; gap: .7rem; padding: .7rem .95rem; cursor: pointer; list-style: none; flex-wrap: wrap; }
        .apd-ep > summary::-webkit-details-marker { display: none; }
        .apd-ep > summary code { color: #0e2e50; font-weight: 600; word-break: break-all; background: none; padding: 0; }
        .apd-ep > summary .name { color: #64748b; font-size: .85rem; margin-left: auto; }
        .apd-ep[open] { border-color: #b9c8d8; box-shadow: 0 2px 8px rgba(16, 24, 40, .05); }
        .apd-ep[open] > summary { border-bottom: 1px solid #eef2f6; }
        .apd-body { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 1.25rem; padding: 1rem .95rem; }
        .apd-body h6 { font-size: .72rem; font-weight: 800; letter-spacing: .05em; text-transform: uppercase; color: #64748b; margin: 1rem 0 .4rem; }
        .apd-body > div > h6:first-child { margin-top: 0; }
        .apd-body p { font-size: .87rem; margin-bottom: .5rem; }

        .apd-table { width: 100%; font-size: .82rem; margin: 0; }
        .apd-table th { text-align: left; color: #64748b; font-size: .72rem; padding: .35rem .5rem .35rem 0; border-bottom: 1px solid #e8edf3; }
        .apd-table td { padding: .42rem .5rem .42rem 0; border-bottom: 1px solid #f0f3f7; vertical-align: top; overflow-wrap: anywhere; }
        .apd-table td:first-child { min-width: 120px; }
        .apd-table code { color: #0e2e50; background: none; padding: 0; }
        .apd-table small { color: #64748b; }
        .apd-req { font-size: .66rem; font-weight: 800; color: #9c2236; display: block; }

        .apd-code { position: relative; margin: 0 0 .5rem; }
        .apd-code pre { background: #0b1b2e; color: #d6e4f0; border-radius: 10px; padding: 2.1rem .95rem .85rem; margin: 0; font-size: .77rem; line-height: 1.55; max-height: 420px; overflow: auto; }
        .apd-code pre code { color: inherit; background: none; padding: 0; }
        .apd-code button { position: absolute; top: .45rem; right: .45rem; font-size: .7rem; padding: .18rem .5rem; border-radius: 6px; border: 1px solid #3a5069; background: #1a2f47; color: #fff; }
        .apd-tabs { display: flex; gap: .3rem; margin-bottom: .4rem; }
        .apd-tabs button { border: 0; background: #f1f5f9; color: #475569; border-radius: 7px; font-size: .75rem; font-weight: 700; padding: .25rem .65rem; }
        .apd-tabs button[aria-pressed="true"] { background: #0e2e50; color: #fff; }
        .apd-status { font-weight: 800; } .apd-status.ok { color: #00694f; } .apd-status.bad { color: #9c2236; }
        .apd a:focus-visible, .apd button:focus-visible, .apd summary:focus-visible { outline: 3px solid rgba(0, 193, 148, .5); outline-offset: 2px; }

        @media (max-width: 1199px) { .apd-body { grid-template-columns: minmax(0, 1fr); } }
        @media (max-width: 991px) {
            .apd { grid-template-columns: minmax(0, 1fr); }
            .apd-nav { position: static; max-height: 340px; }
            .apd-ep > summary .name { margin-left: 0; width: 100%; }
        }
    </style>
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h4 class="mb-0">API Docs</h4>
        <div class="d-flex gap-2">
            <a href="{{ route('api_access.index') }}" class="btn btn-sm btn-outline-primary"><i data-feather="key" class="icon-sm"></i> API access &amp; tokens</a>
            <a href="{{ route('menu.super_admin') }}" class="btn btn-sm btn-outline-secondary"><i data-feather="arrow-left" class="icon-sm"></i> Super Admin</a>
        </div>
    </div>

    <div class="apd">
        <nav class="apd-nav" aria-label="API Docs pages">
            <div class="apd-search">
                <input type="search" class="form-control form-control-sm" id="apd-search" placeholder="Search endpoints" aria-label="Search endpoints" autocomplete="off">
                <div class="apd-results" id="apd-results" aria-live="polite"></div>
            </div>
            <a href="{{ route('api_docs.index') }}" class="{{ $page ? '' : 'active' }}" @if (! $page) aria-current="page" @endif>Read this first</a>
            @foreach ($navigation as $group => $sections)
                {{-- A group with one page of the same name is just a link. --}}
                @if (count($sections) === 1 && count($only = reset($sections)) === 1 && $only[0]['title'] === $group)
                    @php($current = ($page['slug'] ?? null) === $only[0]['slug'])
                    <a href="{{ route('api_docs.show', $only[0]['slug']) }}" class="{{ $current ? 'active' : '' }}" @if ($current) aria-current="page" @endif>{{ $group }}</a>
                    @continue
                @endif
                <details @if ($group !== 'Back office' || ($page['group'] ?? '') === $group) open @endif>
                    <summary>{{ $group }}</summary>
                    @foreach ($sections as $section => $pages)
                        @if ($section !== '')
                            <div class="section">{{ $section }}</div>
                        @endif
                        @foreach ($pages as $item)
                            @php($current = ($page['slug'] ?? null) === $item['slug'])
                            <a href="{{ route('api_docs.show', $item['slug']) }}" class="{{ $current ? 'active' : '' }}" @if ($current) aria-current="page" @endif>{{ $item['title'] }}</a>
                        @endforeach
                    @endforeach
                </details>
            @endforeach
        </nav>

        <div class="min-w-0">
            @yield('docs')
        </div>
    </div>
@endsection

@section('extra_scripts')
    @include('partials.api_access.copy_script')
    <script>
        (function () {
            var endpoints = @json($searchIndex);
            var root = @json(route('api_docs.index'));
            var input = document.getElementById('apd-search');
            var results = document.getElementById('apd-results');

            input.addEventListener('input', function () {
                var words = input.value.toLowerCase().split(/\s+/).filter(Boolean);
                results.replaceChildren();
                results.classList.toggle('open', words.length > 0);
                if (!words.length) return;

                var found = endpoints.filter(function (e) {
                    var text = (e.m + ' ' + e.p + ' ' + e.n + ' ' + e.t).toLowerCase();
                    return words.every(function (word) { return text.includes(word); });
                });
                found.slice(0, 30).forEach(function (e) {
                    var link = document.createElement('a');
                    link.href = root + '/' + e.u;
                    link.textContent = e.t + ': ' + e.n;
                    var path = document.createElement('small');
                    path.textContent = e.m + ' ' + e.p;
                    link.appendChild(path);
                    results.appendChild(link);
                });
                if (!found.length || found.length > 30) {
                    var note = document.createElement('p');
                    note.textContent = found.length ? (found.length - 30) + ' more. Type more to narrow the list.' : 'No endpoint matches.';
                    results.appendChild(note);
                }
            });

            // A link to one endpoint (search, table of endpoints) opens it.
            function openTarget() {
                var target = location.hash && document.getElementById(location.hash.slice(1));
                if (target && target.tagName === 'DETAILS') {
                    target.open = true;
                    target.scrollIntoView();
                }
            }
            window.addEventListener('hashchange', openTarget);
            openTarget();

            document.addEventListener('click', function (event) {
                var all = event.target.closest('[data-open-all]');
                if (all) {
                    var cards = document.querySelectorAll(all.dataset.openAll + ' .apd-ep');
                    var open = Array.prototype.some.call(cards, function (card) { return !card.open; });
                    cards.forEach(function (card) { card.open = open; });
                }
                // The chosen language applies to every sample on the page.
                var language = event.target.closest('[data-language]');
                if (language) {
                    document.querySelectorAll('[data-language]').forEach(function (button) {
                        button.setAttribute('aria-pressed', button.dataset.language === language.dataset.language);
                    });
                    document.querySelectorAll('[data-sample]').forEach(function (sample) {
                        sample.hidden = sample.dataset.sample !== language.dataset.language;
                    });
                }
            });

            var active = document.querySelector('.apd-nav a.active');
            var nav = document.querySelector('.apd-nav');
            if (active && nav && window.innerWidth > 991) nav.scrollTop = active.offsetTop - nav.offsetTop - 120;
        })();
    </script>
@endsection
