@php
    $forModal = $forModal ?? false;
    $supplier = $forModal ? null : ($supplier ?? null);
    $errors = $errors ?? new \Illuminate\Support\MessageBag();
    $fieldValue = function (string $field, $default = '') use ($supplier, $forModal) {
        if ($supplier) {
            return $supplier->{$field} ?? $default;
        }
        return $forModal ? $default : old($field, $default);
    };
@endphp

@if ($supplier)
    <input type="hidden" name="created_by" value="{{ $supplier->created_by ?? '' }}">
@endif

<div class="row">
    <div class="col-md-12">
        <div class="form-group">
            <label for="" class="form-label required"> Supplier Name</label>
            <input type="text" name="supplier_name" value="{{ $fieldValue('supplier_name') }}"
                placeholder="Enter supplier name" class="form-control">
        </div><br>

        @if ($errors->has('supplier_name'))
            <div class="alert alert-danger" role="alert">{{ $errors->first('supplier_name') }}</div>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="form-group">
            <label for="" class="form-label">Email </label>
            <input type="email" name="supplier_email" value="{{ $fieldValue('supplier_email') }}"
                placeholder="Enter supplier email" class="form-control">
        </div><br>

        @if ($errors->has('supplier_email'))
            <div class="alert alert-danger" role="alert">{{ $errors->first('supplier_email') }}</div>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="form-group">
            <label for="" class="form-label">Phone </label>
            <input type="text" name="supplier_phone" value="{{ $fieldValue('supplier_phone') }}"
                placeholder="Enter phone" class="form-control">
        </div><br>

        @if ($errors->has('supplier_phone'))
            <div class="alert alert-danger" role="alert">{{ $errors->first('supplier_phone') }}</div>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="form-group">
            <label for="" class="form-label">Address </label>
            <input type="text" name="supplier_address" value="{{ $fieldValue('supplier_address') }}"
                placeholder="Enter address" class="form-control">
        </div><br>

        @if ($errors->has('supplier_address'))
            <div class="alert alert-danger" role="alert">{{ $errors->first('supplier_address') }}</div>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="form-group">
            <label for="" class="form-label">City </label>
            <input type="text" name="supplier_city" value="{{ $fieldValue('supplier_city') }}"
                placeholder="Enter city" class="form-control">
        </div><br>

        @if ($errors->has('supplier_city'))
            <div class="alert alert-danger" role="alert">{{ $errors->first('supplier_city') }}</div>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="form-group">
            <label for="" class="form-label"> Country </label>
            <select name="supplier_country" class="form-select select_district">
                <option value=""> -- Select --</option>
                @foreach ($countries as $country)
                    <option value="{{ $country->id }}" @selected($fieldValue('supplier_country') == $country->id)>
                        {{ $country->country_name }}</option>
                @endforeach
            </select>
        </div><br>

        @if ($errors->has('supplier_country'))
            <div class="alert alert-danger" role="alert">{{ $errors->first('supplier_country') }}</div>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="form-group">
            <label for="" class="form-label">Organization </label>
            <input type="text" name="supplier_organization" value="{{ $fieldValue('supplier_organization') }}"
                placeholder="Enter organization" class="form-control">
        </div><br>

        @if ($errors->has('supplier_organization'))
            <div class="alert alert-danger" role="alert">{{ $errors->first('supplier_organization') }}</div>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="form-group">
            <label for="" class="form-label">Website Link </label>
            <input type="text" name="supplier_website_url" value="{{ $fieldValue('supplier_website_url') }}"
                placeholder="Enter website_url" class="form-control">
        </div><br>

        @if ($errors->has('supplier_website_url'))
            <div class="alert alert-danger" role="alert">{{ $errors->first('supplier_website_url') }}</div>
        @endif
    </div>
</div>

<div class="form-group">
    <label for="" class="form-label"> Status </label>
    <select name="supplier_status" class="form-select select_district">
        <option value=""> -- Select --</option>
        <option value="1" @selected($fieldValue('supplier_status', 1) == 1)> Active </option>
        <option value="2" @selected($fieldValue('supplier_status') == 2)> In Active </option>
    </select>
</div><br>

<div class="form-group">
    <label for="" class="form-label"> Supplier Image </label>
    <input type="file" name="supplier_image" id="">

    @if ($supplier && $supplier->supplier_image)
        <a href="javascript::void(0)">
            <img onerror="if (this.src != '{{ asset('assets/backend_assets/assets/images/nodata/missing.png') }}')
                this.src = '{{ asset('assets/backend_assets/assets/images/nodata/missing.png') }}';"
                src="{{ asset($supplier->supplier_image) }}" alt="preview"
                style=" width:20% !important; object-fit:cover; border:2px solid black; border-radius:30px;">
        </a>
    @endif

    @if ($errors->has('supplier_image'))
        <div class="alert alert-danger" role="alert">{{ $errors->first('supplier_image') }}</div>
    @endif
</div><br>

<div class="col-md-12">
    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea class="form-control" name="supplier_description" placeholder="Enter supplier description"
            rows="3">{{ $fieldValue('supplier_description') }}</textarea>
    </div>
</div>
