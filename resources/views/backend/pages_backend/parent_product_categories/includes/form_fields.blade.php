@php
    $forModal = $forModal ?? false;
    $parent_product_category = $forModal ? null : ($parent_product_category ?? null);
    $errors = $errors ?? new \Illuminate\Support\MessageBag();
    $fieldValue = function (string $field, $default = '') use ($parent_product_category, $forModal) {
        if ($parent_product_category) {
            return $parent_product_category->{$field} ?? $default;
        }
        return $forModal ? $default : old($field, $default);
    };
@endphp

<div class="row">
    <div class="col-md-12">
        <div class="form-group">
            <label for="" class="form-label required"> Parent Category Name</label>
            <input type="text" name="parent_product_category_name" value="{{ $fieldValue('parent_product_category_name') }}"
                placeholder="Enter parent category name" class="form-control">
        </div><br>

        @if ($errors->has('parent_product_category_name'))
            <div class="alert alert-danger" role="alert">{{ $errors->first('parent_product_category_name') }}</div>
        @endif
    </div>
</div>

<div class="form-group">
    <label for="" class="form-label"> Status </label>
    <select name="parent_product_category_status" class="form-select select_district">
        <option value=""> -- Select --</option>
        <option value="1" @selected($fieldValue('parent_product_category_status', 1) == 1)> Active </option>
        <option value="2" @selected($fieldValue('parent_product_category_status') == 2)> In Active </option>
    </select>
</div><br>

<div class="form-group">
    <label class="form-label"> Parent Category Image </label>
    <input type="file" name="parent_product_category_image" accept="image/*" class="form-control">
    <small class="text-muted">JPG, PNG, WEBP or SVG, up to 4 MB.</small>

    @if ($parent_product_category && $parent_product_category->parent_product_category_image)
        <div class="d-flex align-items-center gap-3 mt-2">
            <img src="{{ asset($parent_product_category->parent_product_category_image) }}" alt="Current parent category image"
                onerror="this.src='{{ asset('assets/backend_assets/assets/images/nodata/missing.png') }}';"
                style="width:90px;height:90px;object-fit:cover;border-radius:8px;border:1px solid #ddd;">
            <label class="form-check-label">
                <input type="checkbox" name="remove_parent_product_category_image" value="1" class="form-check-input">
                Remove image
            </label>
        </div>
    @endif

    @if ($errors->has('parent_product_category_image'))
        <div class="alert alert-danger mt-2" role="alert">{{ $errors->first('parent_product_category_image') }}</div>
    @endif
</div><br>
