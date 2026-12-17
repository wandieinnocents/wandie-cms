@extends('backend.pages_backend.api_docs.layout')

@section('docs')
    <div class="apd-head">
        <h4>{{ $page['title'] }}</h4>
        <div>{!! \Illuminate\Support\Str::markdown($page['note'], ['html_input' => 'escape']) !!}</div>
        <div class="apd-base"><code>{{ $base }}</code> <button type="button" class="btn btn-sm btn-light" data-copy-text="{{ $base }}">Copy</button></div>
    </div>

    @if ($switchedOff)
        <div class="alert alert-warning">This module is switched off on your site, so these endpoints answer 404. Switch it on under Settings &gt; Activate Modules.</div>
    @endif

    @if (in_array($page['slug'], ['products', 'cart', 'checkout-and-orders'], true))
        @include('backend.pages_backend.api_docs.partials.shop_flow')
    @endif

    <div class="apd-card">
        <h5>Endpoints on this page</h5>
        <div class="table-responsive">
            <table class="apd-table">
                <thead><tr><th>Method</th><th>Address</th><th>What it does</th><th>Access</th></tr></thead>
                <tbody>
                @foreach ($page['endpoints'] as $endpoint)
                    <tr>
                        <td><span class="apd-m {{ $endpoint['method'] }}">{{ $endpoint['method'] }}</span></td>
                        <td><a href="#{{ $endpoint['id'] }}"><code>{{ \App\Services\Api\Docs\ApiDocs::displayPath($endpoint) }}</code></a></td>
                        <td>{{ $endpoint['name'] }}</td>
                        <td><span class="apd-access {{ $endpoint['public'] ? 'open' : 'token' }}">{{ $endpoint['public'] ? 'Open' : 'Token' }}</span></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @foreach ([
        ['reading', 'Reading data', 'What your front-end shows', $reading],
        ['submitting', 'Submitting data', 'Create, change and delete', $submitting],
    ] as [$id, $heading, $hint, $endpoints])
        @if ($endpoints)
            <section id="{{ $id }}">
                <div class="apd-title">
                    <h5>{{ $heading }} <small class="fw-normal">{{ $hint }}</small></h5>
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-open-all="#{{ $id }}">Open / close all</button>
                </div>
                @foreach ($endpoints as $endpoint)
                    @include('backend.pages_backend.api_docs.partials.endpoint', ['endpoint' => $endpoint, 'open' => $loop->first && $id === (($reading) ? 'reading' : 'submitting')])
                @endforeach
            </section>
        @endif
    @endforeach

    @if ($recordFields)
        <div class="apd-card mt-4" id="record">
            <h5>Fields of a record</h5>
            <p class="text-muted small">What <code>data</code> holds for one record. Any field can be null when it was left empty. Lists leave out some of the linked records.</p>
            <div class="table-responsive">
                <table class="apd-table">
                    <thead><tr><th>Field</th><th>Type</th><th>Example</th></tr></thead>
                    <tbody>
                    @foreach ($recordFields as $field)
                        <tr><td><code>{{ $field['name'] }}</code></td><td>{{ $field['type'] }}</td><td><small>{{ $field['example'] }}</small></td></tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
