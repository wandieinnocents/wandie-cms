<div class="form-group mb-3">
            <label for="name" class="form-label required">Name</label>
            <input type="text" id="name" name="name" value="{{ old('name', $record->name ?? '') }}" class="form-control">
            @error('name')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="slug" class="form-label required">Slug</label>
            <input type="text" id="slug" name="slug" value="{{ old('slug', $record->slug ?? '') }}" class="form-control" placeholder="Filled from the title if left blank">
            @error('slug')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="blog_category_id" class="form-label required">Parent Category</label>
            <select id="blog_category_id" name="blog_category_id" class="form-select select_searchable">
                <option value="">Select a category</option>
                @foreach ($blogCategories as $o)
                    <option value="{{ $o->id }}" @selected(old('blog_category_id', $record->blog_category_id ?? request('blog_category_id')) == $o->id)>{{ $o->name }}</option>
                @endforeach
            </select>
            @error('blog_category_id')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="image" class="form-label">Image</label>
            <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp,image/gif" class="form-control">
            @if (!empty($record->image))
                <div class="mt-2"><img src="{{ $record->image }}" alt="" style="max-height:80px;border-radius:4px;"></div>
            @endif
            @error('image')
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
