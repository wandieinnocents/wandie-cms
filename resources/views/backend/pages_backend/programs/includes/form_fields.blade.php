<div class="form-group mb-3">
            <label for="title" class="form-label required">Title</label>
            <input type="text" id="title" name="title" value="{{ old('title', $record->title ?? '') }}" class="form-control">
            @error('title')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="subtitle" class="form-label">Program Sub Title</label>
            <textarea id="subtitle" name="subtitle" rows="2" class="form-control" placeholder="A short line shown under the title">{{ old('subtitle', $record->subtitle ?? '') }}</textarea>
            @error('subtitle')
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
            <label for="program_category_id" class="form-label required">Category</label>
            <select id="program_category_id" name="program_category_id" class="form-select select_searchable">
                <option value="">Select a category</option>
                @foreach ($programCategories as $o)
                    <option value="{{ $o->id }}" @selected(old('program_category_id', $record->program_category_id ?? '') == $o->id)>{{ $o->name }}</option>
                @endforeach
            </select>
            @if ($programCategories->isEmpty())
                <small class="text-muted">No categories yet.
                    @can('program-category-create')
                        <a href="{{ route('cms.program_categories.create') }}">Add a program category</a> first.
                    @endcan
                </small>
            @endif
            @error('program_category_id')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="summary" class="form-label">Program Summary</label>
            <textarea id="summary" name="summary" rows="4" class="form-control">{{ old('summary', $record->summary ?? '') }}</textarea>
            @error('summary')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        {{-- Program details: objective, areas of focus, expected outcomes --}}
        @php
            $areaItems = old('areas_of_focus', $record ? $record->areasOfFocus->pluck('title')->all() : []);
            $outcomeItems = old('expected_outcomes', $record ? $record->expectedOutcomes->pluck('title')->all() : []);
            $countOf = fn ($items) => count(array_filter((array) $items, fn ($v) => trim((string) $v) !== ''));
        @endphp
        <div class="accordion mb-3" id="programDetails">
            <div class="accordion-item">
                <h2 class="accordion-header" id="programObjectiveHeading">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#programObjective" aria-expanded="true" aria-controls="programObjective">
                        Program Objective
                    </button>
                </h2>
                <div id="programObjective" class="accordion-collapse collapse show" aria-labelledby="programObjectiveHeading">
                    <div class="accordion-body">
                        <label for="objective" class="form-label">Objective</label>
                        <textarea id="objective" name="objective" rows="4" class="form-control" placeholder="What this program sets out to achieve">{{ old('objective', $record->objective ?? '') }}</textarea>
                        @error('objective')
                            <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="programAreasHeading">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#programAreas" aria-expanded="true" aria-controls="programAreas">
                        Areas of Focus
                        <span class="badge bg-light text-dark ms-2" data-list-count>{{ $countOf($areaItems) }}</span>
                    </button>
                </h2>
                <div id="programAreas" class="accordion-collapse collapse show" aria-labelledby="programAreasHeading">
                    <div class="accordion-body">
                        <p class="text-muted small mb-2">The main things this program works on, one per row. Empty rows are not saved.</p>
                        @include('partials.cms.text_list_field', [
                            'name' => 'areas_of_focus',
                            'items' => $areaItems,
                            'itemLabel' => 'Area of focus',
                            'placeholder' => 'e.g. Safe water access',
                        ])
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="programOutcomesHeading">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#programOutcomes" aria-expanded="true" aria-controls="programOutcomes">
                        Expected Outcomes
                        <span class="badge bg-light text-dark ms-2" data-list-count>{{ $countOf($outcomeItems) }}</span>
                    </button>
                </h2>
                <div id="programOutcomes" class="accordion-collapse collapse show" aria-labelledby="programOutcomesHeading">
                    <div class="accordion-body">
                        <p class="text-muted small mb-2">What the program aims to achieve, one per row. Empty rows are not saved.</p>
                        @include('partials.cms.text_list_field', [
                            'name' => 'expected_outcomes',
                            'items' => $outcomeItems,
                            'itemLabel' => 'Expected outcome',
                            'placeholder' => 'e.g. Improved hygiene practices',
                        ])
                    </div>
                </div>
            </div>
        </div>
        <script>
            // Keep each section's badge in step with its filled-in rows.
            document.addEventListener('DOMContentLoaded', function () {
                document.querySelectorAll('#programDetails .accordion-item').forEach(function (item) {
                    var badge = item.querySelector('[data-list-count]');
                    if (!badge) return;
                    var update = function () {
                        badge.textContent = [].filter.call(item.querySelectorAll('[data-text-list] input[type="text"]'), function (i) { return i.value.trim() !== ''; }).length;
                    };
                    item.addEventListener('input', update);
                    item.addEventListener('text-list:change', update);
                });
            });
        </script>

        <div class="form-group mb-3">
            <label for="description" class="form-label">Program Description</label>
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
            <label for="start_date" class="form-label">Start Date</label>
            <input type="date" id="start_date" name="start_date" value="{{ old('start_date', optional($record->start_date ?? null)->format('Y-m-d')) }}" class="form-control">
            @error('start_date')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="end_date" class="form-label">End Date</label>
            <input type="date" id="end_date" name="end_date" value="{{ old('end_date', optional($record->end_date ?? null)->format('Y-m-d')) }}" class="form-control">
            @error('end_date')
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
            @error('sort_order')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="is_active" class="form-label">Active</label>
            <div class="form-check form-switch">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" id="is_active" name="is_active" value="1" class="form-check-input" @checked(old('is_active', $record->is_active ?? true))>
            </div>
        </div>
