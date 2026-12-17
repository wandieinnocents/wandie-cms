{{-- One endpoint. $endpoint: ApiDocs endpoint + response, errors, curl, javascript; $open: shown open --}}
@php
    $docs = \App\Services\Api\Docs\ApiDocs::class;
    $response = $endpoint['response'];
    $responseText = is_string($response['body']) ? $response['body'] : ($response['body'] === null ? null : $docs::json($response['body']));
@endphp
<details class="apd-ep" id="{{ $endpoint['id'] }}" @if ($open) open @endif>
    <summary>
        <span class="apd-m {{ $endpoint['method'] }}">{{ $endpoint['method'] }}</span>
        <code>{{ $docs::displayPath($endpoint) }}</code>
        <span class="name">{{ $endpoint['name'] }}</span>
        <span class="apd-access {{ $endpoint['public'] ? 'open' : 'token' }}">{{ $endpoint['public'] ? 'Open' : 'Token' }}</span>
    </summary>
    <div class="apd-body">
        <div>
            @if ($endpoint['description'] !== '')
                {!! \Illuminate\Support\Str::markdown($endpoint['description'], ['html_input' => 'escape']) !!}
            @endif

            @if ($endpoint['params'])
                <h6>In the address</h6>
                <table class="apd-table">
                    <tbody>
                    @foreach ($endpoint['params'] as $name => [$example, $help])
                        <tr><td><code>{{ $name }}</code></td><td>{{ $help }}</td></tr>
                    @endforeach
                    </tbody>
                </table>
            @endif

            @if ($endpoint['query'])
                <h6>After the ? (optional unless marked)</h6>
                <table class="apd-table">
                    <tbody>
                    @foreach ($endpoint['query'] as $query)
                        <tr>
                            <td><code>{{ $query['name'] }}</code>@if ($query['sent'] && $query['name'] === 'key')<span class="apd-req">Required</span>@endif</td>
                            <td>{{ $query['description'] }}@if ($query['example'] !== '') <small>e.g. {{ $query['example'] }}</small>@endif</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @endif

            @if ($endpoint['fields'])
                <h6>Fields to send {{ $endpoint['form'] ? '(multipart/form-data)' : '(JSON)' }}</h6>
                <table class="apd-table">
                    <thead><tr><th>Field</th><th>Type</th><th>Rules</th></tr></thead>
                    <tbody>
                    @foreach ($endpoint['fields'] as $field)
                        <tr>
                            <td><code>{{ $field['name'] }}</code>@if ($field['required'])<span class="apd-req">Required</span>@endif</td>
                            <td>{{ $field['type'] }}</td>
                            <td><small>{{ $field['rules'] }}</small></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        <div>
            <h6>Request</h6>
            <div class="apd-tabs">
                <button type="button" data-language="javascript" aria-pressed="true">JavaScript</button>
                <button type="button" data-language="curl" aria-pressed="false">cURL</button>
            </div>
            @foreach (['javascript', 'curl'] as $language)
                <div class="apd-code" data-sample="{{ $language }}" @if ($language !== 'javascript') hidden @endif>
                    <pre tabindex="0"><code id="{{ $endpoint['id'] }}-{{ $language }}">{{ $endpoint[$language] }}</code></pre>
                    <button type="button" data-copy-from="#{{ $endpoint['id'] }}-{{ $language }}">Copy</button>
                </div>
            @endforeach

            <h6>Response <span class="apd-status ok">{{ $response['status'] }}</span></h6>
            @if ($responseText !== null)
                <div class="apd-code">
                    <pre tabindex="0"><code id="{{ $endpoint['id'] }}-response">{{ $responseText }}</code></pre>
                    <button type="button" data-copy-from="#{{ $endpoint['id'] }}-response">Copy</button>
                </div>
                @if ($response['from_site'])
                    <small class="text-muted d-block">Taken from your site now. Lists are cut to two items and long texts shortened.</small>
                @endif
            @else
                <p class="text-muted">No example: this endpoint has nothing to return on your site yet, or its module is switched off.</p>
            @endif

            @if ($endpoint['errors'])
                <h6>If it fails</h6>
                <table class="apd-table">
                    <tbody>
                    @foreach ($endpoint['errors'] as $status => $when)
                        <tr><td><span class="apd-status bad">{{ $status }}</span></td><td>{{ $when }}</td></tr>
                    @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</details>
