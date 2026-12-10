@php
    $fields = [
        ['company_email', 'Email', 'email', null],
        ['company_phones', 'Phone Numbers', 'text', 'Separate several numbers with commas.'],
        ['whatsapp_number', 'WhatsApp Number', 'text', 'Orders, product inquiries and the chat buttons on the website go to this number. Include the country code, e.g. +256706382817.'],
        ['company_address', 'Address', 'textarea', null],
        ['company_website_url', 'Website Address', 'text', 'For example www.example.org'],
        ['map_embed', 'Map Link', 'url', null],
        ['office_hours', 'Office Hours', 'textarea', null],
    ];
@endphp
<p class="text-muted small mb-3">Shown on the website (top bar, footer, contact page) and on printed reports.</p>

@foreach ($fields as [$name, $label, $type, $hint])
    <div class="form-group mb-3">
        <label for="{{ $name }}" class="form-label">{{ $label }}</label>
        @if ($type === 'textarea')
            <textarea id="{{ $name }}" name="{{ $name }}" rows="3" class="form-control">{{ old($name, $settings[$name] ?? '') }}</textarea>
        @elseif ($type === 'url')
            <input type="text" inputmode="url" id="{{ $name }}" name="{{ $name }}" value="{{ old($name, $settings[$name] ?? '') }}" class="form-control" placeholder="www.example.com">
        @else
            <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" value="{{ old($name, $settings[$name] ?? '') }}" class="form-control">
        @endif
        @if ($hint)
            <div class="form-text">{{ $hint }}</div>
        @endif
        @error($name)
            <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
        @enderror
    </div>
@endforeach
