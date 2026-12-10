{{-- Featured image with a live preview. Pass $currentImage (url or null) on edit. --}}
@php $currentImage = $currentImage ?? null; @endphp
<div class="col">
    <label for="product_image" class="form-label">Featured Image</label>

    <div class="photo-picker" data-photo-single>
        <label class="photo-drop" for="product_image">
            <i data-feather="image"></i>
            <span><strong>Choose an image</strong> or drag it here</span>
            <small class="text-muted">JPG, PNG, WEBP or GIF</small>
        </label>
        <input type="file" name="product_image" id="product_image" accept="image/jpeg,image/png,image/webp,image/gif" class="d-none">

        <div class="photo-grid mt-2">
            @if ($currentImage)
                <div class="photo-tile" data-current>
                    <img src="{{ asset($currentImage) }}" alt="Current featured image"
                         onerror="this.src='{{ asset('assets/backend_assets/assets/images/nodata/missing.png') }}'">
                    <span class="photo-badge">Current</span>
                </div>
            @endif
            <div class="photo-tile d-none" data-new-preview>
                <img src="" alt="New featured image">
                <span class="photo-badge photo-badge-new">New</span>
                <button type="button" class="photo-remove" data-clear-single title="Remove this image" aria-label="Remove this image">&times;</button>
            </div>
        </div>
        @if ($currentImage)
            <small class="text-muted d-block mt-1">Choosing a new image replaces the current one when you save.</small>
        @endif
    </div>

    @error('product_image')
        <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
    @enderror
</div>
