<div class="form-group mb-3">
            <label for="title" class="form-label required">Title</label>
            <input type="text" id="title" name="title" value="{{ old('title', $record->title ?? '') }}" class="form-control">
            @error('title')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="subtitle" class="form-label">Subtitle</label>
            <input type="text" id="subtitle" name="subtitle" value="{{ old('subtitle', $record->subtitle ?? '') }}" class="form-control">
            @error('subtitle')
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
            <label for="image" class="form-label required">Image</label>
            <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp,image/gif" class="form-control">
            @if (!empty($record->image))
                <div class="mt-2"><img src="{{ $record->image }}" alt="" style="max-height:80px;border-radius:4px;"></div>
            @endif
            @error('image')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="button_text" class="form-label">Button Text</label>
            <input type="text" id="button_text" name="button_text" value="{{ old('button_text', $record->button_text ?? '') }}" class="form-control">
            @error('button_text')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="button_url" class="form-label">Button URL</label>
            <input type="text" inputmode="url" id="button_url" name="button_url" value="{{ old('button_url', $record->button_url ?? '') }}" class="form-control" placeholder="www.example.com">
            @error('button_url')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="banner_placement_id" class="form-label required">Placement</label>
            <select id="banner_placement_id" name="banner_placement_id" class="form-select select_searchable">
                <option value="">Select a placement</option>
                @foreach ($placements as $o)
                    <option value="{{ $o->id }}" @selected(old('banner_placement_id', $record->banner_placement_id ?? '') == $o->id)>{{ $o->name }}</option>
                @endforeach
            </select>
            @if ($placements->isEmpty())
                <small class="text-muted">No placements yet.
                    @can('banner-placement-create')
                        <a href="{{ route('cms.banner_placements.create') }}">Add a banner placement</a> first.
                    @endcan
                </small>
            @endif
            @error('banner_placement_id')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="starts_at" class="form-label">Starts At</label>
            <input type="datetime-local" id="starts_at" name="starts_at" value="{{ old('starts_at', optional($record->starts_at ?? null)->format('Y-m-d\TH:i')) }}" class="form-control">
            @error('starts_at')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="ends_at" class="form-label">Ends At</label>
            <input type="datetime-local" id="ends_at" name="ends_at" value="{{ old('ends_at', optional($record->ends_at ?? null)->format('Y-m-d\TH:i')) }}" class="form-control">
            @error('ends_at')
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
