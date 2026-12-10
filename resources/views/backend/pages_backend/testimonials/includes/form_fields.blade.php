<div class="form-group mb-3">
            <label for="author_name" class="form-label required">Author Name</label>
            <input type="text" id="author_name" name="author_name" value="{{ old('author_name', $record->author_name ?? '') }}" class="form-control">
            @error('author_name')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="author_title" class="form-label">Author Title</label>
            <input type="text" id="author_title" name="author_title" value="{{ old('author_title', $record->author_title ?? '') }}" class="form-control">
            @error('author_title')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="organization" class="form-label">Organization</label>
            <input type="text" id="organization" name="organization" value="{{ old('organization', $record->organization ?? '') }}" class="form-control">
            @error('organization')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="quote" class="form-label required">Quote</label>
            <textarea id="quote" name="quote" rows="4" class="form-control">{{ old('quote', $record->quote ?? '') }}</textarea>
            @error('quote')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="photo" class="form-label">Photo</label>
            <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp,image/gif" class="form-control">
            @if (!empty($record->photo))
                <div class="mt-2"><img src="{{ $record->photo }}" alt="" style="max-height:80px;border-radius:4px;"></div>
            @endif
            @error('photo')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="rating" class="form-label">Rating</label>
            <span tabindex="0" role="button" class="text-muted ms-1" data-bs-toggle="tooltip" data-bs-placement="top" title="Rate from 1 to 5, where 5 is the highest" aria-label="Rate from 1 to 5, where 5 is the highest"><i data-feather="info" style="width:15px;height:15px;"></i></span>
            <input type="number" id="rating" name="rating" value="{{ old('rating', $record->rating ?? '') }}" min="1" max="5" class="form-control">
            @error('rating')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="is_featured" class="form-label">Is Featured</label>
            <div class="form-check form-switch">
                <input type="hidden" name="is_featured" value="0">
                <input type="checkbox" id="is_featured" name="is_featured" value="1" class="form-check-input" @checked(old('is_featured', $record->is_featured ?? false))>
            </div>
            @error('is_featured')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="sort_order" class="form-label">Display Order</label>
            <input type="number" min="0" id="sort_order" name="sort_order" value="{{ old('sort_order', $record->sort_order ?? 0) }}" class="form-control">
        </div>

        <div class="form-group mb-3">
            <label for="is_active" class="form-label">Active</label>
            <div class="form-check form-switch">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" id="is_active" name="is_active" value="1" class="form-check-input" @checked(old('is_active', $record->is_active ?? true))>
            </div>
        </div>
