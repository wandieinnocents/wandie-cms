<div class="form-group mb-3">
            <label for="status" class="form-label required">Status</label>
            <select id="status" name="status" class="form-select">
                <option value="new" @selected(old('status', $record->status ?? 'new') == 'new')>New</option>
                <option value="reviewing" @selected(old('status', $record->status ?? 'new') == 'reviewing')>Reviewing</option>
                <option value="accepted" @selected(old('status', $record->status ?? 'new') == 'accepted')>Accepted</option>
                <option value="declined" @selected(old('status', $record->status ?? 'new') == 'declined')>Declined</option>
            </select>
            @error('status')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="notes" class="form-label">Notes</label>
            <textarea id="notes" name="notes" rows="4" class="form-control">{{ old('notes', $record->notes ?? '') }}</textarea>
            @error('notes')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>
