<div class="form-group mb-3">
            <label for="question" class="form-label required">Question</label>
            <input type="text" id="question" name="question" value="{{ old('question', $record->question ?? '') }}" class="form-control">
            @error('question')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="faq_category_id" class="form-label required">Category</label>
            <select id="faq_category_id" name="faq_category_id" class="form-select select_searchable">
                <option value="">Select a category</option>
                @foreach ($faqCategories as $o)
                    <option value="{{ $o->id }}" @selected(old('faq_category_id', $record->faq_category_id ?? '') == $o->id)>{{ $o->name }}</option>
                @endforeach
            </select>
            @if ($faqCategories->isEmpty())
                <small class="text-muted">No categories yet.
                    @can('faq-category-create')
                        <a href="{{ route('cms.faq_categories.create') }}">Add a FAQ category</a> first.
                    @endcan
                </small>
            @endif
            @error('faq_category_id')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="answer" class="form-label required">Answer</label>
            <textarea id="answer" name="answer" rows="4" class="form-control">{{ old('answer', $record->answer ?? '') }}</textarea>
            @error('answer')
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
