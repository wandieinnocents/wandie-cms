@extends('backend.pages_backend.api_docs.layout')

@section('docs')
    @php
        $link = fn (string $slug) => route('api_docs.show', $slug);
        $samples = [
            'success' => "{\n  \"success\": true,\n  \"status_code\": 200,\n  \"message\": \"OK\",\n  \"data\": [ ... ],\n  \"meta\": {\n    \"pagination\": { \"current_page\": 1, \"per_page\": 20, \"total\": 42, \"last_page\": 3 }\n  }\n}",
            'error' => "{\n  \"success\": false,\n  \"status_code\": 422,\n  \"message\": \"The name field is required.\",\n  \"errors\": {\n    \"name\": [\"The name field is required.\"]\n  }\n}",
            'read' => "import axios from 'axios';\n\nconst { data: json } = await axios.get('{$base}/blogs', {\n  params: { per_page: 6 },\n  headers: { Accept: 'application/json' },\n});\n\njson.data;            // the blogs\njson.meta.pagination; // page, total, ...",
            'submit' => "import axios from 'axios';\n\ntry {\n  const { data: json } = await axios.post('{$base}/contact-feedback', {\n    name: 'Jane Doe',\n    phone: '+256700000000',\n    subject: 'General enquiry',\n    message: 'Hello',\n  }, {\n    headers: { Accept: 'application/json' },\n  });\n  // show json.message\n} catch (error) {\n  // axios throws for every failed answer (4xx, 5xx)\n  const json = error.response?.data;\n  // 422: show json.errors next to each field\n}",
            'webhook' => "{\n  \"event\": \"content.updated\",\n  \"tenant\": \"".tenant('id')."\",\n  \"type\": \"blogs\",\n  \"action\": \"updated\",\n  \"id\": 12,\n  \"slug\": \"hello-world\",\n  \"occurred_at\": \"2026-01-15T09:30:00+03:00\"\n}",
        ];
    @endphp

    <div class="apd-head">
        <h4>Connect a front-end to this site</h4>
        <p>Every address your website or app can read data from or submit data to, with the fields to send and the answer you get back.</p>
        <div class="apd-base"><code>{{ $base }}</code> <button type="button" class="btn btn-sm btn-light" data-copy-text="{{ $base }}">Copy</button></div>
    </div>

    <div class="apd-card">
        <h5>Where to go</h5>
        <div class="table-responsive">
            <table class="apd-table">
                <tbody>
                <tr><td><a href="{{ $link('site-and-pages') }}">Site and pages</a></td><td>Name, logo, contact details, footer, page heroes. Start here for the layout of a website.</td></tr>
                <tr><td><a href="{{ $link('blogs') }}">Website content</a></td><td>Blogs, events, services, team and the rest. Every module works the same way, so learning one is enough.</td></tr>
                <tr><td><a href="{{ $link('contact-feedback') }}">Contact feedback</a></td><td>Send the messages visitors write on your contact page.</td></tr>
                <tr><td><a href="{{ $link('volunteering') }}">Volunteering</a></td><td>Send volunteer applications, with a CV.</td></tr>
                <tr><td><a href="{{ $link('products') }}">Shop</a></td><td>Products, cart, checkout, payment, order tracking and quotations. The steps are below.</td></tr>
                <tr><td><a href="{{ $link('account-tokens') }}">Account &amp; tokens</a></td><td>Sign a user in and get a token.</td></tr>
                <tr><td><a href="{{ $link('admin-back-office-overview') }}">Back office</a></td><td>Products, sales, projects, users and settings, for a custom admin. Always needs a token.</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    @include('backend.pages_backend.api_docs.partials.shop_flow')

    <div class="apd-card" id="access">
        <h5>Open or token</h5>
        <ul>
            <li><span class="apd-access open">Open</span> Anyone can call it, even from the browser. Published content, contact feedback, volunteering and the shop are open.</li>
            <li><span class="apd-access token">Token</span> Send <code>Authorization: Bearer YOUR_TOKEN</code>. Needed for drafts, for changing content and for the back office.</li>
        </ul>
        <p>Create tokens under <a href="{{ route('api_access.index') }}">API access &amp; tokens</a>. Keep them on your server, never in browser code: anyone who sees a token can use it. Send <code>Accept: application/json</code> with every call.</p>
    </div>

    <div class="apd-card" id="read">
        <h5>Read data</h5>
        <p>The samples use axios: <code>npm install axios</code>. Axios puts the answer in its own <code>data</code>, named <code>json</code> here, so the records are in <code>json.data</code>.</p>
        <div class="apd-code"><pre tabindex="0"><code id="sample-read">{{ $samples['read'] }}</code></pre><button type="button" data-copy-from="#sample-read">Copy</button></div>
        <p>Lists accept these after the <code>?</code>. Each page names the filters and sort columns it knows.</p>
        <div class="table-responsive">
            <table class="apd-table">
                <tbody>
                <tr><td><code>page</code>, <code>per_page</code></td><td>Paging. 20 per page unless you ask for another number, up to 100</td></tr>
                <tr><td><code>search=school</code></td><td>Text to look for</td></tr>
                <tr><td><code>filter[category]=news</code></td><td>Only matching records. Categories are given by their slug</td></tr>
                <tr><td><code>sort=-published_at</code></td><td>Order by a column; <code>-</code> puts the newest or highest first</td></tr>
                <tr><td><code>status=all</code></td><td>Website content: drafts and switched-off records too. Also <code>inactive</code> and <code>trashed</code>. Needs a token</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="apd-card" id="submit">
        <h5>Submit data</h5>
        <div class="apd-code"><pre tabindex="0"><code id="sample-submit">{{ $samples['submit'] }}</code></pre><button type="button" data-copy-from="#sample-submit">Copy</button></div>
        <ul>
            <li><strong>Create</strong> with POST, <strong>change</strong> with PATCH (send only the fields that change), <strong>delete</strong> with DELETE.</li>
            <li><strong>Files:</strong> send a <code>FormData</code> body and leave <code>Content-Type</code> out; axios and the browser set it.</li>
            <li><strong>Changing a record with a file:</strong> send POST with the field <code>_method=PATCH</code>. The samples already do this.</li>
        </ul>
    </div>

    <div class="apd-card" id="responses">
        <h5>Responses</h5>
        <p>Every answer has the same shape. <code>data</code> holds the result, and lists add <code>meta.pagination</code>. Image and file addresses are complete, ready to use.</p>
        <p>Records show who saved them: <code>created_by</code> and <code>updated_by</code> hold the user's <code>id</code> and <code>name</code>. They are null when no signed-in user saved the record, such as a message sent by a visitor.</p>
        <div class="row g-3">
            <div class="col-lg-6"><p class="mb-1 small fw-bold">It worked</p><div class="apd-code"><pre tabindex="0"><code>{{ $samples['success'] }}</code></pre></div></div>
            <div class="col-lg-6"><p class="mb-1 small fw-bold">It failed</p><div class="apd-code"><pre tabindex="0"><code>{{ $samples['error'] }}</code></pre></div></div>
        </div>
        <div class="table-responsive">
            <table class="apd-table">
                <thead><tr><th>Status</th><th>Meaning</th></tr></thead>
                <tbody>
                @foreach ([
                    '200, 201' => 'It worked; 201 means something was created',
                    '401' => 'No token, or it expired, was revoked or belongs to another site',
                    '403' => 'The token or its user may not do this, your plan does not include it, or the site is suspended',
                    '404' => 'No such address or record, or the module is switched off',
                    '405' => 'The module does not offer this action',
                    '409' => 'Conflict: for example, other records still use the one you are deleting',
                    '422' => 'A field is missing or not valid; errors lists the problems per field',
                    '429' => 'Too many calls. Wait for the number of seconds in the Retry-After header',
                    '502, 503' => 'The payment provider failed (502) or the shop is switched off (503)',
                ] as $status => $meaning)
                    <tr><td><strong>{{ $status }}</strong></td><td>{{ $meaning }}</td></tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <p class="mt-3"><strong>Limits:</strong> {{ config('api.rate_limits.anonymous', 60) }} calls a minute per visitor without a token, {{ config('api.rate_limits.token', 300) }} a minute with one. Submissions and orders allow fewer; their pages say how many.</p>
    </div>

    <div class="apd-card" id="webhooks">
        <h5>Know when content changes (webhooks)</h5>
        <p>
            When content is created, changed, deleted or restored, your site can call your front-end so it refreshes.
            @if ($connection['webhook_url'])
                It calls <code>{{ $connection['webhook_url'] }}</code>.
            @else
                No webhook address is set yet: ask the platform team to add one.
            @endif
        </p>
        <div class="apd-code"><pre tabindex="0"><code>{{ $samples['webhook'] }}</code></pre></div>
        <p>Check the <code>X-Wandie-Signature</code> header before trusting a call: it is <code>sha256=</code> followed by the HMAC-SHA256 of the raw body, made with your signing secret. The secret is on the <a href="{{ route('api_access.index') }}">API access</a> page.</p>
    </div>
@endsection
