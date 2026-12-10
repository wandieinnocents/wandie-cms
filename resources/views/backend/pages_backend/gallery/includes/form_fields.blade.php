        <div class="form-group mb-3">
            <label for="cover_image" class="form-label {{ empty($record->cover_image) ? 'required' : '' }}">Photo</label>
            <input type="file" id="cover_image" name="cover_image" accept="image/jpeg,image/png,image/webp,image/gif" class="form-control">
            @if (!empty($record->cover_image))
                <div class="form-text">Choose a new file only to replace the current photo.</div>
            @endif
            <div class="mt-2">
                <img id="cover_image_preview" src="{{ $record->cover_image ?? '' }}" alt="" style="max-height:180px;max-width:100%;border-radius:6px;{{ empty($record->cover_image) ? 'display:none;' : '' }}">
            </div>
            @error('cover_image')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="title" class="form-label required">Caption</label>
            <input type="text" id="title" name="title" value="{{ old('title', $record->title ?? '') }}" class="form-control" placeholder="e.g. Two-Storey Residence, Finishing Stage">
            @error('title')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <div class="d-flex justify-content-between align-items-center">
                <label for="gallery_category_id" class="form-label required">Album</label>
                @if (is_module_active_or_super_admin(config('website_modules.modules.gallery_categories.id')) && Auth::user()->can('gallery-category-create'))
                    <a href="{{ route('cms.gallery_categories.create') }}" target="_blank" rel="noopener" class="small">+ Add Album</a>
                @endif
            </div>
            <select id="gallery_category_id" name="gallery_category_id" class="form-select select_searchable">
                <option value="">Select album</option>
                @foreach ($galleryCategories as $o)
                    <option value="{{ $o->id }}" @selected(old('gallery_category_id', $record->gallery_category_id ?? request('category')) == $o->id)>{{ $o->name }}</option>
                @endforeach
            </select>
            @error('gallery_category_id')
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

        <script>
            document.getElementById('cover_image').addEventListener('change', function () {
                var preview = document.getElementById('cover_image_preview');
                if (this.files && this.files[0]) { preview.src = URL.createObjectURL(this.files[0]); preview.style.display = ''; }
            });
        </script>
