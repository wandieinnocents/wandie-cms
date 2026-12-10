<div class="form-group mb-3">
            <label for="name" class="form-label required">Name</label>
            <input type="text" id="name" name="name" value="{{ old('name', $record->name ?? '') }}" class="form-control">
            @error('name')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="country_id" class="form-label">Country</label>
            <select id="country_id" name="country_id" class="form-select select_searchable">
                <option value=""> -- Select -- </option>
                @foreach ($countries as $o)
                    <option value="{{ $o->id }}" @selected(old('country_id', $record->country_id ?? '') == $o->id)>{{ $o->country_name }}</option>
                @endforeach
            </select>
            @error('country_id')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="district_id" class="form-label">District</label>
            <select id="district_id" name="district_id" class="form-select select_searchable">
                <option value=""> -- Select -- </option>
                @foreach ($districts as $o)
                    <option value="{{ $o->id }}" @selected(old('district_id', $record->district_id ?? '') == $o->id)>{{ $o->name }}</option>
                @endforeach
            </select>
            @error('district_id')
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
            <label for="map_url" class="form-label">Map URL</label>
            <input type="text" inputmode="url" id="map_url" name="map_url" value="{{ old('map_url', $record->map_url ?? '') }}" class="form-control" placeholder="www.example.com">
            @error('map_url')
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
