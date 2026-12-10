{{--
    One form field in the template's markup. The name is the database column it is saved to.

    @include('frontend.includes_frontend.form_field', ['name' => 'email', 'label' => 'Email address', 'type' => 'email', 'required' => true])

    Options: id, type (text|email|tel|textarea|file), required, full (spans both columns),
    placeholder, autocomplete, accept (file types), error (message shown when the browser check fails).
--}}
@php
    $id = $id ?? 'f-'.str_replace('_', '-', $name);
    $type = $type ?? 'text';
    $required = ! empty($required);
    $defaultError = match ($type) {
        'email' => 'Enter a valid email address.',
        'tel' => 'Enter a valid phone number.',
        'file' => 'Choose a PDF or Word document up to 5 MB.',
        default => 'This field is required.',
    };
@endphp
<div class="field{{ ! empty($full) ? ' full' : '' }}{{ $errors->has($name) ? ' invalid' : '' }}">
    <label for="{{ $id }}">{{ $label }}@if ($required) <span class="req" aria-hidden="true">*</span>@endif</label>
    @if ($type === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}" @required($required) placeholder="{{ $placeholder ?? '' }}" aria-describedby="{{ $id }}-err" @if ($errors->has($name)) aria-invalid="true" @endif>{{ old($name) }}</textarea>
    @elseif ($type === 'file')
        <input id="{{ $id }}" name="{{ $name }}" type="file" @required($required) accept="{{ $accept ?? '' }}" aria-describedby="{{ $id }}-err" @if ($errors->has($name)) aria-invalid="true" @endif>
    @else
        <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name) }}" @required($required) placeholder="{{ $placeholder ?? '' }}" autocomplete="{{ $autocomplete ?? 'on' }}" aria-describedby="{{ $id }}-err" @if ($errors->has($name)) aria-invalid="true" @endif>
    @endif
    <span class="err" id="{{ $id }}-err">{{ $errors->first($name) ?: ($error ?? $defaultError) }}</span>
</div>
