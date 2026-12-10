<div class="form-group mb-3">
            <label for="status" class="form-label required">Status</label>
            <select id="status" name="status" class="form-select">
                <option value="new" @selected(old('status', $record->status ?? 'new') == 'new')>New</option>
                <option value="read" @selected(old('status', $record->status ?? 'new') == 'read')>Read</option>
                <option value="replied" @selected(old('status', $record->status ?? 'new') == 'replied')>Replied</option>
                <option value="closed" @selected(old('status', $record->status ?? 'new') == 'closed')>Closed</option>
            </select>
            @error('status')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="internal_notes" class="form-label">Internal Notes</label>
            <textarea id="internal_notes" name="internal_notes" rows="4" class="form-control">{{ old('internal_notes', $record->internal_notes ?? '') }}</textarea>
            @error('internal_notes')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>
