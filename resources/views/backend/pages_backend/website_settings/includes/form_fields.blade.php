@php
    $textField = function (string $name, string $label, string $type = 'text', ?string $hint = null) use ($settings) {
        return compact('name', 'label', 'type', 'hint') + ['value' => old($name, $settings[$name] ?? '')];
    };
    $sections = [
        'Organisation' => [
            'hint' => 'Shown on the website, the admin header and printed reports.',
            'fields' => [
                ['text', $textField('site_name', 'Organisation Name')],
                ['text', $textField('tagline', 'Tagline')],
                ['image', ['name' => 'logo', 'label' => 'Logo', 'hint' => 'Shown in the website header. A wide logo works best.']],
                ['image', ['name' => 'footer_logo', 'label' => 'Footer Logo', 'hint' => 'A light version for the dark website footer. The logo is used when this is empty.']],
                ['image', ['name' => 'favicon', 'label' => 'Favicon', 'hint' => 'The small icon shown in browser tabs.']],
            ],
        ],
    ];
@endphp

@foreach ($sections as $title => $section)
    <fieldset class="border rounded p-3 mb-4">
        <legend class="float-none w-auto px-2 fs-6 fw-semibold mb-0">{{ $title }}</legend>
        <p class="text-muted small mb-3">{{ $section['hint'] }}</p>

        @foreach ($section['fields'] as [$kind, $field])
            <div class="form-group mb-3">
                <label for="{{ $field['name'] }}" class="form-label">{{ $field['label'] }}</label>

                @if ($kind === 'image')
                    <input type="file" id="{{ $field['name'] }}" name="{{ $field['name'] }}" accept="image/jpeg,image/png,image/webp,image/gif" class="form-control">
                    @if (!empty($settings[$field['name']]))
                        <div class="mt-2 d-flex align-items-center gap-3 flex-wrap">
                            <img src="{{ $settings[$field['name']] }}" alt="" style="max-height:80px;max-width:240px;border-radius:4px;">
                            <div class="form-check mb-0">
                                <input type="checkbox" id="remove_{{ $field['name'] }}" name="remove_{{ $field['name'] }}" value="1" class="form-check-input">
                                <label for="remove_{{ $field['name'] }}" class="form-check-label small">Remove</label>
                            </div>
                        </div>
                    @endif
                @elseif ($kind === 'textarea')
                    <textarea id="{{ $field['name'] }}" name="{{ $field['name'] }}" rows="3" class="form-control">{{ $field['value'] }}</textarea>
                @else
                    <input type="{{ $field['type'] }}" id="{{ $field['name'] }}" name="{{ $field['name'] }}" value="{{ $field['value'] }}" class="form-control">
                @endif

                @if (!empty($field['hint']))
                    <div class="form-text">{{ $field['hint'] }}</div>
                @endif
                @error($field['name'])
                    <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
                @enderror
            </div>
        @endforeach
    </fieldset>
@endforeach

<fieldset class="border rounded p-3 mb-4">
    <legend class="float-none w-auto px-2 fs-6 fw-semibold mb-0">Appearance &amp; other</legend>

    <div class="row">
        <div class="col-sm-6 form-group mb-3">
            <label for="primary_color" class="form-label">Primary Color</label>
            <input type="color" id="primary_color" name="primary_color" value="{{ old('primary_color', $settings['primary_color'] ?? '#1a4f7a') }}" class="form-control form-control-color">
            @error('primary_color')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-sm-6 form-group mb-3">
            <label for="secondary_color" class="form-label">Secondary Color</label>
            <input type="color" id="secondary_color" name="secondary_color" value="{{ old('secondary_color', $settings['secondary_color'] ?? '#1a4f7a') }}" class="form-control form-control-color">
            @error('secondary_color')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="form-group mb-3">
        <label for="default_language" class="form-label">Default Language</label>
        <input type="text" id="default_language" name="default_language" value="{{ old('default_language', $settings['default_language'] ?? '') }}" class="form-control">
        @error('default_language')
            <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group mb-0">
        <label for="maintenance_message" class="form-label">Maintenance Message</label>
        <textarea id="maintenance_message" name="maintenance_message" rows="4" class="form-control">{{ old('maintenance_message', $settings['maintenance_message'] ?? '') }}</textarea>
        @error('maintenance_message')
            <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
        @enderror
    </div>
</fieldset>
