<div class="form-group mb-3">
            <label for="title" class="form-label required">Title</label>
            <input type="text" id="title" name="title" value="{{ old('title', $record->title ?? '') }}" class="form-control">
            @error('title')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="content" class="form-label required">Content</label>
            <textarea id="content" name="content" rows="8" class="form-control rich-text">{{ old('content', $record->content ?? '') }}</textarea>
            @error('content')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="attachment" class="form-label">Attachment</label>
            <input type="file" id="attachment" name="attachment" class="form-control">
            @if (!empty($record->attachment))
                <div class="mt-2"><a href="{{ $record->attachment }}" target="_blank" rel="noopener">Current file</a></div>
            @endif
            @error('attachment')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="publish_at" class="form-label">Publish At</label>
            <input type="datetime-local" id="publish_at" name="publish_at" value="{{ old('publish_at', optional($record->publish_at ?? null)->format('Y-m-d\TH:i')) }}" class="form-control">
            @error('publish_at')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="expires_at" class="form-label">Expires At</label>
            <input type="datetime-local" id="expires_at" name="expires_at" value="{{ old('expires_at', optional($record->expires_at ?? null)->format('Y-m-d\TH:i')) }}" class="form-control">
            @error('expires_at')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="is_pinned" class="form-label">Is Pinned</label>
            <div class="form-check form-switch">
                <input type="hidden" name="is_pinned" value="0">
                <input type="checkbox" id="is_pinned" name="is_pinned" value="1" class="form-check-input" @checked(old('is_pinned', $record->is_pinned ?? false))>
            </div>
            @error('is_pinned')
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
