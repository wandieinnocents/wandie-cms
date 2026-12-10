{{-- Gallery: remove saved photos one by one and preview new ones before saving.
     Pass $existingPhotos (array of urls) on edit. Removals happen when the form is saved. --}}
@php $existingPhotos = array_values(array_filter((array) ($existingPhotos ?? []))); @endphp
<div class="col">
    <label for="product_image_gallery" class="form-label">Gallery</label>

    <div class="photo-picker" data-photo-gallery>
        @if ($existingPhotos)
            <div class="d-flex justify-content-between align-items-center mb-1">
                <small class="text-muted">Saved photos ({{ count($existingPhotos) }}). Click &times; on any photo you don't want.</small>
                <small class="text-danger" data-removed-count></small>
            </div>
            <div class="photo-grid mb-3">
                @foreach ($existingPhotos as $photo)
                    <div class="photo-tile" data-existing>
                        <a href="{{ asset($photo) }}" target="_blank" rel="noopener">
                            <img src="{{ asset($photo) }}" alt="Gallery photo"
                                 onerror="this.src='{{ asset('assets/backend_assets/assets/images/nodata/missing.png') }}'">
                        </a>
                        <input type="hidden" name="remove_gallery_photos[]" value="{{ $photo }}" disabled>
                        <button type="button" class="photo-remove" data-toggle-remove title="Remove this photo" aria-label="Remove this photo">&times;</button>
                        <button type="button" class="photo-undo" data-toggle-remove>Undo</button>
                    </div>
                @endforeach
            </div>
        @endif

        <label class="photo-drop" for="product_image_gallery">
            <i data-feather="upload-cloud"></i>
            <span><strong>Add photos</strong> or drag them here</span>
            <small class="text-muted">You can pick several at once, and add more later</small>
        </label>
        <input type="file" name="product_image_gallery[]" id="product_image_gallery" multiple accept="image/jpeg,image/png,image/webp,image/gif" class="d-none">

        <div class="d-flex justify-content-between align-items-center mt-2">
            <small class="text-muted" data-new-count></small>
            <button type="button" class="btn btn-link btn-sm text-danger p-0 d-none" data-clear-new>Remove all new photos</button>
        </div>
        <div class="photo-grid mt-1" data-new-grid></div>
    </div>

    @error('product_image_gallery')
        <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
    @enderror
    @error('product_image_gallery.*')
        <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
    @enderror
</div>
