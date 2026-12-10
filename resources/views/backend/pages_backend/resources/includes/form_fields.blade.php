<div class="form-group mb-3">
            <label for="title" class="form-label required">Title</label>
            <input type="text" id="title" name="title" value="{{ old('title', $record->title ?? '') }}" class="form-control">
            @error('title')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea id="description" name="description" rows="4" class="form-control">{{ old('description', $record->description ?? '') }}</textarea>
            @error('description')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <div class="d-flex justify-content-between align-items-center">
                <label for="resource_category_id" class="form-label required">Category</label>
                @if (is_module_active_or_super_admin(config('website_modules.modules.resource_categories.id')) && Auth::user()->can('resource-category-create'))
                    <a href="{{ route('cms.resource_categories.create') }}" target="_blank" rel="noopener" class="small">+ Add Category</a>
                @endif
            </div>
            <select id="resource_category_id" name="resource_category_id" class="form-select select_searchable">
                <option value="">Select category</option>
                @foreach ($resourceCategories as $o)
                    <option value="{{ $o->id }}" @selected(old('resource_category_id', $record->resource_category_id ?? request('category')) == $o->id)>{{ $o->name }}</option>
                @endforeach
            </select>
            @error('resource_category_id')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="featured_image" class="form-label">Featured Image</label>
            <input type="file" id="featured_image" name="featured_image" accept="image/jpeg,image/png,image/webp,image/gif" class="form-control">
            @if (!empty($record->featured_image))
                <div class="mt-2"><img src="{{ $record->featured_image }}" alt="" style="max-height:80px;border-radius:4px;"></div>
            @endif
            @error('featured_image')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="file" class="form-label required">File</label>
            <input type="file" id="file" name="file" class="form-control">
            @if (!empty($record->file))
                <div class="mt-2">
                    <span class="text-muted me-2">Current file{{ $record->file_type ? ' ('.strtoupper($record->file_type).')' : '' }}:</span>
                    @include('backend.pages_backend.resources.includes.file_actions')
                </div>
            @endif
            @error('file')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="icon" class="form-label">Icon</label>
            @include('partials.cms.icon_picker', ['value' => old('icon', $record->icon ?? '')])
            @error('icon')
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
