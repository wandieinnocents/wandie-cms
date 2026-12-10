<div class="form-group mb-3">
            <label for="name" class="form-label required">Name</label>
            <input type="text" id="name" name="name" value="{{ old('name', $record->name ?? '') }}" class="form-control">
            @error('name')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="partner_category_id" class="form-label required">Category</label>
            <select id="partner_category_id" name="partner_category_id" class="form-select select_searchable">
                <option value="">Select a category</option>
                @foreach ($partnerCategories as $o)
                    <option value="{{ $o->id }}" @selected(old('partner_category_id', $record->partner_category_id ?? '') == $o->id)>{{ $o->name }}</option>
                @endforeach
            </select>
            @if ($partnerCategories->isEmpty())
                <small class="text-muted">No categories yet.
                    @can('partner-category-create')
                        <a href="{{ route('cms.partner_categories.create') }}">Add a partner category</a> first.
                    @endcan
                </small>
            @endif
            @error('partner_category_id')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="logo" class="form-label">Logo</label>
            <input type="file" id="logo" name="logo" accept="image/jpeg,image/png,image/webp,image/gif" class="form-control">
            @if (!empty($record->logo))
                <div class="mt-2"><img src="{{ $record->logo }}" alt="" style="max-height:80px;border-radius:4px;"></div>
            @endif
            @error('logo')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="website_url" class="form-label">Website Url</label>
            <input type="text" inputmode="url" id="website_url" name="website_url" value="{{ old('website_url', $record->website_url ?? '') }}" class="form-control" placeholder="www.example.com">
            @error('website_url')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="partner_type" class="form-label">Partner Type</label>
            <input type="text" id="partner_type" name="partner_type" value="{{ old('partner_type', $record->partner_type ?? '') }}" class="form-control">
            @error('partner_type')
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
