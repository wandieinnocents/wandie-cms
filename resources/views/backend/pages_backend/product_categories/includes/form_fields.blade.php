@php
    $forModal = $forModal ?? false;
    $product_category = $forModal ? null : ($product_category ?? null);
    $allowNestedAdd = $allowNestedAdd ?? true;
    $errors = $errors ?? new \Illuminate\Support\MessageBag();
    $fieldValue = function (string $field, $default = '') use ($product_category, $forModal) {
        if ($product_category) {
            return $product_category->{$field} ?? $default;
        }
        return $forModal ? $default : old($field, $default);
    };
@endphp

<div class="row">
    <div class="form-group col-md-12">
        <label for="" class="form-label required"> Parent Category </label>
        <select name="parent_product_category_id" id="{{ $forModal ? 'modal_parent_product_category_id' : 'parent_product_category_id' }}"
            class="form-select select_district">
            <option value=""> -- Select --</option>
            @foreach ($parent_product_categories as $key => $parent_product_category)
                <option value="{{ $parent_product_category->id }}"
                    @selected($fieldValue('parent_product_category_id') == $parent_product_category->id)>
                    {{ $parent_product_category->parent_product_category_name }} </option>
            @endforeach
        </select>

        @if ($allowNestedAdd && Auth::user()->can('parent-product-category-create'))
            @include('backend.pages_backend.includes._quick_add_link', [
                'modalId' => 'addParentProductCategoryModal',
                'label' => 'Add Parent Category',
            ])
        @endif

        {{--  validation --}}
        @if ($errors->has('parent_product_category_id'))
            <div class="alert alert-danger" role="alert">{{ $errors->first('parent_product_category_id') }}</div>
        @endif
    </div><br>

    <div class="col-md-12">
        <div class="form-group">
            <label for="" class="form-label required"> Category Name</label>
            <input type="text" name="product_category_name" value="{{ $fieldValue('product_category_name') }}"
                placeholder="Enter category name" class="form-control">
        </div><br>

        @if ($errors->has('product_category_name'))
            <div class="alert alert-danger" role="alert">{{ $errors->first('product_category_name') }}</div>
        @endif
    </div>
</div>

<div class="form-group">
    <label for="" class="form-label"> Status </label>
    <select name="product_category_status" class="form-select select_district">
        <option value=""> -- Select --</option>
        <option value="1" @selected($fieldValue('product_category_status', 1) == 1)> Active </option>
        <option value="2" @selected($fieldValue('product_category_status') == 2)> In Active </option>
    </select>
</div><br>

<div class="form-group">
    <label class="form-label"> Category Image </label>
    <input type="file" name="product_category_image" accept="image/*" class="form-control">
    <small class="text-muted">JPG, PNG, WEBP or SVG, up to 4 MB. Shown on the shop's category cards.</small>

    @if ($product_category && $product_category->product_category_image)
        <div class="d-flex align-items-center gap-3 mt-2">
            <img src="{{ asset($product_category->product_category_image) }}" alt="Current category image"
                onerror="this.src='{{ asset('assets/backend_assets/assets/images/nodata/missing.png') }}';"
                style="width:90px;height:90px;object-fit:cover;border-radius:8px;border:1px solid #ddd;">
            <label class="form-check-label">
                <input type="checkbox" name="remove_product_category_image" value="1" class="form-check-input">
                Remove image
            </label>
        </div>
    @endif

    @if ($errors->has('product_category_image'))
        <div class="alert alert-danger mt-2" role="alert">{{ $errors->first('product_category_image') }}</div>
    @endif
</div><br>

{{--
    The quick-add modal itself is NOT included here: this partial is always
    rendered inside another page's <form> (this page's own, or the "Add
    Category" modal's), and a <form> can never be nested inside another
    <form> — the browser drops the inner form tag, so its submit button
    silently submits the OUTER form instead. Each page that includes this
    partial with $allowNestedAdd true is responsible for rendering the
    addParentProductCategoryModal itself, outside its own <form>.
--}}
