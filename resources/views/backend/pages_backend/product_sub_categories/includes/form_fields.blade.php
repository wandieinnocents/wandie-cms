@php
    $forModal = $forModal ?? false;
    $product_sub_category = $forModal ? null : ($product_sub_category ?? null);
    $selected_category_id = $selected_category_id ?? null;
    $errors = $errors ?? new \Illuminate\Support\MessageBag();
    $fieldValue = function (string $field, $default = '') use ($product_sub_category, $forModal) {
        if ($product_sub_category) {
            return old($field, $product_sub_category->{$field} ?? $default);
        }
        return $forModal ? $default : old($field, $default);
    };
    // Categories grouped under their parent category.
    $categoriesByParent = collect($product_categories)->groupBy(fn ($c) => $c->parent_product_category->parent_product_category_name ?? 'No parent category');
    $currentCategory = $fieldValue('product_category_id', $selected_category_id);
@endphp

<div class="form-group mb-3">
    <label for="{{ $forModal ? 'modal_sub_product_category_id' : 'sub_product_category_id' }}" class="form-label required"> Category </label>
    <select name="product_category_id" id="{{ $forModal ? 'modal_sub_product_category_id' : 'sub_product_category_id' }}" class="form-select select_district">
        <option value=""> -- Select --</option>
        @foreach ($categoriesByParent as $parentName => $categories)
            <optgroup label="{{ $parentName }}">
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) $currentCategory === (string) $category->id)>{{ $category->product_category_name }}</option>
                @endforeach
            </optgroup>
        @endforeach
    </select>
    @if ($errors->has('product_category_id'))
        <div class="alert alert-danger mt-2" role="alert">{{ $errors->first('product_category_id') }}</div>
    @endif
</div>

<div class="form-group mb-3">
    <label class="form-label required"> Sub Category Name</label>
    <input type="text" name="product_sub_category_name" value="{{ $fieldValue('product_sub_category_name') }}"
        placeholder="e.g. Roofing Nails" class="form-control" maxlength="255">
    @if ($errors->has('product_sub_category_name'))
        <div class="alert alert-danger mt-2" role="alert">{{ $errors->first('product_sub_category_name') }}</div>
    @endif
</div>

<div class="form-group mb-3">
    <label class="form-label"> Status </label>
    <select name="product_sub_category_status" class="form-select">
        <option value="1" @selected($fieldValue('product_sub_category_status', 1) == 1)> Active </option>
        <option value="2" @selected($fieldValue('product_sub_category_status') == 2)> In Active </option>
    </select>
</div>

@unless ($forModal)
    <div class="form-group mb-3">
        <label class="form-label"> Image </label>
        <input type="file" name="product_sub_category_image" accept="image/*" class="form-control">
        <small class="text-muted">Optional. JPG, PNG, WEBP or SVG, up to 4 MB.</small>

        @if ($product_sub_category && $product_sub_category->product_sub_category_image)
            <div class="d-flex align-items-center gap-3 mt-2">
                <img src="{{ asset($product_sub_category->product_sub_category_image) }}" alt="Current image"
                    style="width:90px;height:90px;object-fit:cover;border-radius:8px;border:1px solid #ddd;">
                <label class="form-check-label">
                    <input type="checkbox" name="remove_product_sub_category_image" value="1" class="form-check-input">
                    Remove image
                </label>
            </div>
        @endif

        @if ($errors->has('product_sub_category_image'))
            <div class="alert alert-danger mt-2" role="alert">{{ $errors->first('product_sub_category_image') }}</div>
        @endif
    </div>
@endunless
