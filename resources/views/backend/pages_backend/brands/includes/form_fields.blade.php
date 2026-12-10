@php
    $forModal = $forModal ?? false;
    $brand = $forModal ? null : ($brand ?? null);
    $errors = $errors ?? new \Illuminate\Support\MessageBag();
    $fieldValue = function (string $field, $default = '') use ($brand, $forModal) {
        if ($brand) {
            return $brand->{$field} ?? $default;
        }
        return $forModal ? $default : old($field, $default);
    };
@endphp

<div class="row">
    <div class="col-md-12">
        <div class="form-group ">
            <label for="" class="form-label required"> Brand Name</label>
            <input type="text" name="brand_name" value="{{ $fieldValue('brand_name') }}" placeholder="Enter brand name"
                class="form-control">
        </div><br>

        @if ($errors->has('brand_name'))
            <div class="alert alert-danger" role="alert">{{ $errors->first('brand_name') }}</div>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="form-group">
            <label for="" class="form-label"> Brand Register Date</label>
            <input type="date" name="brand_register_date" value="{{ $fieldValue('brand_register_date', date('Y-m-d')) }}"
                class="form-control">
        </div><br>

        @if ($errors->has('brand_register_date'))
            <div class="alert alert-danger" role="alert">{{ $errors->first('brand_register_date') }}</div>
        @endif
    </div>
</div>

<div class="form-group">
    <label for="" class="form-label"> Status </label>
    <select name="brand_status" class="form-select select_district">
        <option value=""> -- Select --</option>
        <option value="1" @selected($fieldValue('brand_status', 1) == 1)> Active </option>
        <option value="2" @selected($fieldValue('brand_status') == 2)> In Active </option>
    </select>
</div><br>

<div class="form-group">
    <label for="" class="form-label"> Brand Image </label>
    <input type="file" name="brand_image" id="">

    @if ($brand && $brand->brand_image)
        <a href="javascript::void(0)">
            <img onerror="if (this.src != '{{ asset('assets/backend_assets/assets/images/nodata/missing.png') }}')
                this.src = '{{ asset('assets/backend_assets/assets/images/nodata/missing.png') }}';"
                src="{{ asset($brand->brand_image) }}" alt="preview"
                style=" width:20% !important; object-fit:cover; border:2px solid black; border-radius:30px;">
        </a>
    @endif

    @if ($errors->has('brand_image'))
        <div class="alert alert-danger" role="alert">{{ $errors->first('brand_image') }}</div>
    @endif
</div><br>

<div class="col-md-12">
    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea class="form-control" name="brand_description" placeholder="Enter brand description"
            rows="3">{{ $fieldValue('brand_description') }}</textarea>
    </div>
</div>
