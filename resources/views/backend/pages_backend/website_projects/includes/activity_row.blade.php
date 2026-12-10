{{-- One Project Activities row. $index is the row key, and $row holds its values. --}}
<div class="activity-row" data-activity-row>
    <input type="hidden" name="activities[{{ $index }}][id]" value="{{ $row['id'] ?? '' }}">

    <span class="activity-row-number" data-activity-number aria-hidden="true">{{ is_numeric($index) ? $index + 1 : '' }}</span>

    <div class="activity-row-fields">
        <div class="row">
            <div class="col-md-8 mb-3">
                <label for="activity_title_{{ $index }}" class="form-label required">Activity</label>
                <input type="text" id="activity_title_{{ $index }}" name="activities[{{ $index }}][title]" value="{{ $row['title'] ?? '' }}" placeholder="What was done, for example Community training" class="form-control">
                @error("activities.$index.title")
                    <div class="alert alert-danger mt-2 mb-0" role="alert">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-4 mb-3">
                <label for="activity_date_{{ $index }}" class="form-label">Date</label>
                <input type="date" id="activity_date_{{ $index }}" name="activities[{{ $index }}][activity_date]" value="{{ $row['activity_date'] ?? '' }}" class="form-control">
                @error("activities.$index.activity_date")
                    <div class="alert alert-danger mt-2 mb-0" role="alert">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <label for="activity_description_{{ $index }}" class="form-label">Description</label>
        <textarea id="activity_description_{{ $index }}" name="activities[{{ $index }}][description]" rows="2" placeholder="Add any useful details" class="form-control">{{ $row['description'] ?? '' }}</textarea>
        @error("activities.$index.description")
            <div class="alert alert-danger mt-2 mb-0" role="alert">{{ $message }}</div>
        @enderror
    </div>

    <button type="button" class="activity-row-remove" title="Remove activity" aria-label="Remove activity" data-activity-remove>
        <i data-feather="trash-2"></i>
    </button>
</div>
