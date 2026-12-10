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
            <label for="website_project_category_id" class="form-label required">Category</label>
            <select id="website_project_category_id" name="website_project_category_id" class="form-select select_searchable">
                <option value="">Select a category</option>
                @foreach ($projectCategories as $o)
                    <option value="{{ $o->id }}" @selected(old('website_project_category_id', $record->website_project_category_id ?? '') == $o->id)>{{ $o->name }}</option>
                @endforeach
            </select>
            @if ($projectCategories->isEmpty())
                <small class="text-muted">No categories yet.
                    @can('website-project-category-create')
                        <a href="{{ route('cms.project_categories.create') }}">Add a project category</a> first.
                    @endcan
                </small>
            @endif
            @error('website_project_category_id')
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
            <label for="image" class="form-label">Featured Image</label>
            <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp,image/gif" class="form-control">
            @if (!empty($record->image))
                <div class="mt-2"><img src="{{ $record->image }}" alt="" style="max-height:80px;border-radius:4px;"></div>
            @endif
            @error('image')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="gallery" class="form-label">Project Gallery</label>
            <input type="file" id="gallery" name="gallery[]" accept="image/jpeg,image/png,image/webp,image/gif" multiple class="form-control">
            <small class="text-muted">You can select several images at once, up to 30 at a time. Each can be up to 4 MB.</small>
            @error('gallery')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
            @error('gallery.*')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror

            @if (!empty($record) && $record->images->isNotEmpty())
                <p class="mt-3 mb-2">Current images. Tick any you want to remove, then save.</p>
                <div class="row">
                    @foreach ($record->images as $image)
                        <div class="col-md-3 col-6 mb-3">
                            <img src="{{ $image->file }}" alt="Gallery image {{ $loop->iteration }}" style="width:100%;height:90px;object-fit:cover;border-radius:4px;">
                            <div class="form-check mt-1">
                                <input type="checkbox" id="remove_gallery_{{ $image->id }}" name="remove_gallery[]" value="{{ $image->id }}" class="form-check-input" @checked(in_array($image->id, old('remove_gallery', [])))>
                                <label for="remove_gallery_{{ $image->id }}" class="form-check-label">Remove</label>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="form-group mb-3">
            <label for="location" class="form-label">Location</label>
            <input type="text" id="location" name="location" value="{{ old('location', $record->location ?? '') }}" class="form-control">
            @error('location')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="progress" class="form-label required">Progress</label>
            <select id="progress" name="progress" class="form-select">
                @foreach (['planned' => 'Planned', 'ongoing' => 'Ongoing', 'completed' => 'Completed'] as $value => $text)
                    <option value="{{ $value }}" @selected(old('progress', $record->progress ?? 'ongoing') === $value)>{{ $text }}</option>
                @endforeach
            </select>
            @error('progress')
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

        @include('backend.pages_backend.website_projects.includes.activities_field')

        <div class="form-group mb-3">
            <label for="icon" class="form-label">Icon</label>
            @include('partials.cms.icon_picker', ['value' => old('icon', $record->icon ?? '')])
            @error('icon')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="is_featured" class="form-label">Featured</label>
            <div class="form-check form-switch">
                <input type="hidden" name="is_featured" value="0">
                <input type="checkbox" id="is_featured" name="is_featured" value="1" class="form-check-input" @checked(old('is_featured', $record->is_featured ?? false))>
            </div>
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
