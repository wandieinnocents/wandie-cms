{{-- Call to action fields. $for pre-selects the page when the form is opened from a page's menu. --}}
@php $pages = \App\Models\CallToAction::activePages(); @endphp
<input type="hidden" name="for" value="{{ $for }}">

<div class="form-group mb-3">
    <label for="page" class="form-label required">Page</label>
    <select id="page" name="page" class="form-select select_searchable">
        <option value="">Select the page it shows on</option>
        @foreach ($pages as $key => $label)
            <option value="{{ $key }}" @selected(old('page', $record->page ?? $for) === $key)>{{ $label }}</option>
        @endforeach
    </select>
    @error('page')
        <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
    @enderror
</div>

<div class="form-group mb-3">
    <label for="title" class="form-label required">Title</label>
    <input type="text" id="title" name="title" value="{{ old('title', $record->title ?? '') }}" class="form-control">
    @error('title')
        <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
    @enderror
</div>

<div class="form-group mb-3">
    <label for="subtitle" class="form-label">Subtitle</label>
    <input type="text" id="subtitle" name="subtitle" value="{{ old('subtitle', $record->subtitle ?? '') }}" class="form-control">
    <small class="text-muted">Shown on the line under the title.</small>
    @error('subtitle')
        <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
    @enderror
</div>

<div class="form-group mb-3">
    <label for="description" class="form-label">Description</label>
    <textarea id="description" name="description" rows="3" class="form-control">{{ old('description', $record->description ?? '') }}</textarea>
    @error('description')
        <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
    @enderror
</div>

@foreach ([1, 2] as $n)
    <fieldset class="border rounded p-3 mb-3">
        <legend class="float-none w-auto px-2 fs-6 mb-0">Button {{ $n }}</legend>
        <div class="row g-3">
            <div class="col-md-6">
                <label for="button{{ $n }}_text" class="form-label">Text</label>
                <input type="text" id="button{{ $n }}_text" name="button{{ $n }}_text" value="{{ old('button'.$n.'_text', $record->{'button'.$n.'_text'} ?? '') }}" class="form-control">
                @error('button'.$n.'_text')
                    <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <label for="button{{ $n }}_url" class="form-label">Link</label>
                <input type="text" id="button{{ $n }}_url" name="button{{ $n }}_url" value="{{ old('button'.$n.'_url', $record->{'button'.$n.'_url'} ?? '') }}" class="form-control">
                <small class="text-muted">A page on this site (starting with /), a full link, tel: or mailto:</small>
                @error('button'.$n.'_url')
                    <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-12">
                <label for="button{{ $n }}_icon" class="form-label d-block">Icon</label>
                @include('partials.cms.icon_picker', ['name' => 'button'.$n.'_icon', 'value' => old('button'.$n.'_icon', $record->{'button'.$n.'_icon'} ?? '')])
                @error('button'.$n.'_icon')
                    <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </fieldset>
@endforeach

<div class="form-group mb-3">
    <label for="background_image" class="form-label">Background Image</label>
    <input type="file" id="background_image" name="background_image" accept="image/jpeg,image/png,image/webp" class="form-control">
    <small class="text-muted">A wide photo works best (about 1600 × 700). Left empty, the default project photo is used.</small>
    @if (!empty($record->background_image))
        <div class="mt-2 d-flex align-items-center gap-3">
            <img src="{{ $record->background_image }}" alt="" style="max-height:80px;border-radius:4px;">
            <div class="form-check">
                <input type="checkbox" id="remove_background_image" name="remove_background_image" value="1" class="form-check-input">
                <label for="remove_background_image" class="form-check-label small">Remove (use the default photo)</label>
            </div>
        </div>
    @endif
    @error('background_image')
        <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6 form-group mb-3">
        <label for="sort_order" class="form-label">Display Order</label>
        <input type="number" min="0" id="sort_order" name="sort_order" value="{{ old('sort_order', $record->sort_order ?? 0) }}" class="form-control">
        <small class="text-muted">When a page has more than one, lower numbers show first.</small>
    </div>
    <div class="col-md-6 form-group mb-3">
        <label for="is_active" class="form-label">Active</label>
        <div class="form-check form-switch">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" id="is_active" name="is_active" value="1" class="form-check-input" @checked(old('is_active', $record->is_active ?? true))>
        </div>
    </div>
</div>
