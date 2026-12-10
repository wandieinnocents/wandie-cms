<div class="form-group mb-3">
    <label for="title" class="form-label required">Title</label>
    <input type="text" id="title" name="title" value="{{ old('title', $record->title ?? '') }}" class="form-control">
    @error('title')<div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>@enderror
</div>

<div class="form-group mb-3">
    <label for="subtitle" class="form-label">Subtitle</label>
    <textarea id="subtitle" name="subtitle" rows="3" class="form-control">{{ old('subtitle', $record->subtitle ?? '') }}</textarea>
    <small class="text-muted">A short summary of this step.</small>
    @error('subtitle')<div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>@enderror
</div>

<div class="form-group mb-3">
    <label for="icon" class="form-label d-block">Icon</label>
    @include('partials.cms.icon_picker', ['value' => old('icon', $record->icon ?? '')])
    @error('icon')<div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>@enderror
</div>

<div class="form-group mb-3">
    <label for="image" class="form-label">Image</label>
    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="form-control">
    @if (!empty($record->image))
        <div class="mt-2 d-flex align-items-center gap-3">
            <img src="{{ $record->image }}" alt="" style="max-height:80px;border-radius:4px;">
            <div class="form-check">
                <input type="checkbox" id="remove_image" name="remove_image" value="1" class="form-check-input">
                <label for="remove_image" class="form-check-label small">Remove image</label>
            </div>
        </div>
    @endif
    @error('image')<div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>@enderror
</div>

<div class="row">
    <div class="col-md-6 form-group mb-3">
        <label for="sort_order" class="form-label">Display Order</label>
        <input type="number" min="0" id="sort_order" name="sort_order" value="{{ old('sort_order', $record->sort_order ?? 0) }}" class="form-control">
        <small class="text-muted">Steps show in this order, lowest first.</small>
    </div>
    <div class="col-md-6 form-group mb-3">
        <label for="is_active" class="form-label">Active</label>
        <div class="form-check form-switch">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" id="is_active" name="is_active" value="1" class="form-check-input" @checked(old('is_active', $record->is_active ?? true))>
        </div>
    </div>
</div>
