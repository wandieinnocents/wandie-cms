<div class="form-group mb-3">
            <label for="title" class="form-label required">Title</label>
            <input type="text" id="title" name="title" value="{{ old('title', $record->title ?? '') }}" class="form-control">
            @error('title')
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
            <label for="event_category_id" class="form-label required">Category</label>
            <select id="event_category_id" name="event_category_id" class="form-select select_searchable">
                <option value="">Select a category</option>
                @foreach ($eventCategories as $o)
                    <option value="{{ $o->id }}" @selected(old('event_category_id', $record->event_category_id ?? '') == $o->id)>{{ $o->name }}</option>
                @endforeach
            </select>
            @if ($eventCategories->isEmpty())
                <small class="text-muted">No categories yet.
                    @can('event-category-create')
                        <a href="{{ route('cms.event_categories.create') }}">Add a event category</a> first.
                    @endcan
                </small>
            @endif
            @error('event_category_id')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="summary" class="form-label">Summary</label>
            <textarea id="summary" name="summary" rows="4" class="form-control">{{ old('summary', $record->summary ?? '') }}</textarea>
            @error('summary')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea id="description" name="description" rows="8" class="form-control rich-text">{{ old('description', $record->description ?? '') }}</textarea>
            @error('description')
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
            <label for="venue" class="form-label">Venue</label>
            <input type="text" id="venue" name="venue" value="{{ old('venue', $record->venue ?? '') }}" class="form-control">
            @error('venue')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="start_at" class="form-label required">Starts At</label>
            <input type="datetime-local" id="start_at" name="start_at" value="{{ old('start_at', optional($record->start_at ?? null)->format('Y-m-d\TH:i')) }}" class="form-control">
            @error('start_at')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="end_at" class="form-label">Ends At</label>
            <input type="datetime-local" id="end_at" name="end_at" value="{{ old('end_at', optional($record->end_at ?? null)->format('Y-m-d\TH:i')) }}" class="form-control">
            @error('end_at')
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
