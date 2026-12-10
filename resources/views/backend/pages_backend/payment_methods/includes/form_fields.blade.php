@php
    $forModal = $forModal ?? false;
    $payment_method = $forModal ? null : ($payment_method ?? null);
    $errors = $errors ?? new \Illuminate\Support\MessageBag();
    $fieldValue = function (string $field, $default = '') use ($payment_method, $forModal) {
        if ($payment_method) {
            return $payment_method->{$field} ?? $default;
        }
        return $forModal ? $default : old($field, $default);
    };
@endphp

@if ($payment_method)
    <input type="hidden" name="created_by" value="{{ $payment_method->created_by }}">
@endif

<div class="row">
    <div class="col-md-12">
        <div class="form-group">
            <label for="" class="form-label required"> Payment Method Name</label>
            <input type="text" name="name" value="{{ $fieldValue('name') }}"
                placeholder="Enter payment method name" class="form-control">
        </div><br>

        @if ($errors->has('name'))
            <div class="alert alert-danger" role="alert">{{ $errors->first('name') }}</div>
        @endif
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label for="" class="form-label"> Slug</label>
            <input type="text" name="slug" value="{{ $fieldValue('slug') }}"
                placeholder="Made from the name when left empty" class="form-control">
            <small class="text-muted">The key the website uses: <code>cash</code> is Cash on Delivery / Pickup and <code>bank</code> is Bank Transfer, which shows the accounts in General Settings &gt; Bank Information. <code>pesapal</code> is paid online through Pesapal: enter its keys in General Settings &gt; Payment Service Providers.</small>
        </div><br>

        @if ($errors->has('slug'))
            <div class="alert alert-danger" role="alert">{{ $errors->first('slug') }}</div>
        @endif
    </div>
</div>

<div class="form-group">
    <label for="" class="form-label"> Status </label>
    <select name="status" class="form-select select_district">
        <option value=""> -- Select --</option>
        <option value="1" @selected($fieldValue('status', 1) == 1)> Active </option>
        <option value="2" @selected($fieldValue('status') == 2)> In Active </option>
    </select>
</div><br>
