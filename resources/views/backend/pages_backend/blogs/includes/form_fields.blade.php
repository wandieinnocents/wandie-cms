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
            <label for="author_id" class="form-label required">Author</label>
            <select id="author_id" name="author_id" class="form-select select_searchable">
                <option value=""> -- Select -- </option>
                @foreach ($authors as $o)
                    <option value="{{ $o->id }}" @selected(old('author_id', $record->author_id ?? '') == $o->id)>{{ trim(($o->first_name ?? '').' '.($o->last_name ?? '')) }}</option>
                @endforeach
            </select>
            @error('author_id')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="blog_category_id" class="form-label required">Category</label>
            <select id="blog_category_id" name="blog_category_id" class="form-select select_searchable">
                <option value=""> -- Select -- </option>
                @foreach ($blogCategories as $o)
                    <option value="{{ $o->id }}" @selected(old('blog_category_id', $record->blog_category_id ?? '') == $o->id)>{{ $o->name }}</option>
                @endforeach
            </select>
            @error('blog_category_id')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="blog_sub_category_id" class="form-label">Sub Category</label>
            <select id="blog_sub_category_id" name="blog_sub_category_id" class="form-select select_searchable">
                <option value=""> -- Select -- </option>
                @foreach ($blogSubCategories as $o)
                    <option value="{{ $o->id }}" data-category="{{ $o->blog_category_id }}" @selected(old('blog_sub_category_id', $record->blog_sub_category_id ?? '') == $o->id)>{{ $o->name }}</option>
                @endforeach
            </select>
            <small class="text-muted" id="blog_sub_category_hint"></small>
            @error('blog_sub_category_id')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <script>
            // Only list the sub categories of the chosen category; one is required when the category has any.
            document.addEventListener('DOMContentLoaded', function () {
                var $category = $('#blog_category_id');
                var $sub = $('#blog_sub_category_id');
                var $label = $('label[for="blog_sub_category_id"]');
                var $hint = $('#blog_sub_category_hint');
                var $all = $sub.find('option[data-category]').clone();

                function refresh() {
                    var categoryId = String($category.val() || '');
                    var current = String($sub.val() || '');
                    var $matches = $all.filter(function () { return String($(this).data('category')) === categoryId; }).clone();

                    $sub.find('option[data-category]').remove();
                    $sub.append($matches);
                    $sub.val($matches.filter('[value="' + current + '"]').length ? current : '').trigger('change.select2');
                    $sub.prop('disabled', $matches.length === 0);
                    $label.toggleClass('required', $matches.length > 0);
                    $hint.text(categoryId === '' ? 'Choose a category first.' : ($matches.length === 0 ? 'This category has no sub categories.' : ''));
                }

                $category.on('change', refresh);
                refresh();
            });
        </script>

        <div class="form-group mb-3">
            <label for="excerpt" class="form-label">Excerpt</label>
            <textarea id="excerpt" name="excerpt" rows="4" class="form-control">{{ old('excerpt', $record->excerpt ?? '') }}</textarea>
            @error('excerpt')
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
            <label for="featured_image" class="form-label">Featured Image</label>
            <input type="file" id="featured_image" name="featured_image" accept="image/jpeg,image/png,image/webp,image/gif" class="form-control">
            @if (!empty($record->featured_image))
                <div class="mt-2"><img src="{{ $record->featured_image }}" alt="" style="max-height:80px;border-radius:4px;"></div>
            @endif
            @error('featured_image')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="status" class="form-label required">Publish Status</label>
            <select id="status" name="status" class="form-select">
                <option value="draft" @selected(old('status', $record->status ?? '') == 'draft')>Draft</option>
                <option value="published" @selected(old('status', $record->status ?? '') == 'published')>Published</option>
            </select>
            @error('status')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="published_at" class="form-label">Published At</label>
            <input type="datetime-local" id="published_at" name="published_at" value="{{ old('published_at', optional($record->published_at ?? null)->format('Y-m-d\TH:i')) }}" class="form-control">
            @error('published_at')
                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="is_featured" class="form-label">Is Featured</label>
            <div class="form-check form-switch">
                <input type="hidden" name="is_featured" value="0">
                <input type="checkbox" id="is_featured" name="is_featured" value="1" class="form-check-input" @checked(old('is_featured', $record->is_featured ?? false))>
            </div>
            @error('is_featured')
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
