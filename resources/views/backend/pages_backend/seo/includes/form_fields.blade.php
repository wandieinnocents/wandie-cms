@if (! $record)
    <div class="form-group mb-3">
        <label for="target" class="form-label required">Content Record</label>
        <select id="target" name="target" class="form-select select_searchable">
            <option value=""> -- Select -- </option>
            @foreach ($targets as $group => $options)
                <optgroup label="{{ $group }}">
                    @foreach ($options as $value => $title)
                        <option value="{{ $value }}" @selected(old('target') === $value)>{{ $title }}</option>
                    @endforeach
                </optgroup>
            @endforeach
        </select>
        @error('target')
            <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
        @enderror
    </div>
@else
    <p><strong>{{ $record->targetLabel() }}</strong></p>
@endif

<div class="form-group mb-3">
    <label for="meta_title" class="form-label">Meta Title</label>
    <input type="text" id="meta_title" name="meta_title" value="{{ old('meta_title', $record->meta_title ?? '') }}" class="form-control">
    @error('meta_title')
        <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
    @enderror
</div>

<div class="form-group mb-3">
    <label for="meta_description" class="form-label">Meta Description</label>
    <textarea id="meta_description" name="meta_description" rows="3" class="form-control">{{ old('meta_description', $record->meta_description ?? '') }}</textarea>
    @error('meta_description')
        <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
    @enderror
</div>

<div class="form-group mb-3">
    <label for="meta_keywords" class="form-label">Meta Keywords</label>
    <input type="text" id="meta_keywords" name="meta_keywords" value="{{ old('meta_keywords', $record->meta_keywords ?? '') }}" class="form-control">
    @error('meta_keywords')
        <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
    @enderror
</div>

<div class="form-group mb-3">
    <label for="og_image" class="form-label">Social Share Image</label>
    <input type="file" id="og_image" name="og_image" accept="image/jpeg,image/png,image/webp,image/gif" class="form-control">
    @if (!empty($record->og_image))
        <div class="mt-2"><img src="{{ $record->og_image }}" alt="" style="max-height:80px;border-radius:4px;"></div>
    @elseif (!empty(($copyFrom ?? null)?->og_image))
        <div class="mt-2 d-flex align-items-center gap-2">
            <img src="{{ $copyFrom->og_image }}" alt="" style="max-height:80px;border-radius:4px;">
            <small class="text-muted">Copied with the record. Choose a file to use a different image.</small>
        </div>
    @endif
    @error('og_image')
        <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
    @enderror
</div>

<div class="form-group mb-3">
    <label for="canonical_url" class="form-label">Canonical URL</label>
    <input type="text" inputmode="url" id="canonical_url" name="canonical_url" value="{{ old('canonical_url', $record->canonical_url ?? '') }}" class="form-control" placeholder="www.example.com">
    @error('canonical_url')
        <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
    @enderror
</div>

<div class="form-group mb-3">
    <label for="robots" class="form-label">Search Engine Indexing</label>
    <select id="robots" name="robots" class="form-select">
        <option value=""> -- Default -- </option>
        @foreach (['index-follow', 'noindex-follow', 'index-nofollow', 'noindex-nofollow'] as $option)
            <option value="{{ $option }}" @selected(old('robots', $record->robots ?? '') === $option)>{{ str_replace('-', ', ', $option) }}</option>
        @endforeach
    </select>
    @error('robots')
        <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
    @enderror
</div>
