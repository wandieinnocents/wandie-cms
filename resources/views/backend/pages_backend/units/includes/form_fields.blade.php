@php
    $forModal = $forModal ?? false;
    $unit = $forModal ? null : ($unit ?? null);
    $errors = $errors ?? new \Illuminate\Support\MessageBag();
    $fieldValue = function (string $field, $default = '') use ($unit, $forModal) {
        if ($unit) {
            return $unit->{$field} ?? $default;
        }
        return $forModal ? $default : old($field, $default);
    };
@endphp

<div class="row">
    <div class="col-md-12">
        <div class="form-group">
            <label for="" class="form-label required"> Unit Name</label>
            <input type="text" name="unit_name" value="{{ $fieldValue('unit_name') }}" placeholder="Enter unit name"
                class="form-control">
        </div><br>

        @if ($errors->has('unit_name'))
            <div class="alert alert-danger" role="alert">{{ $errors->first('unit_name') }}</div>
        @endif
    </div>
</div>

<div class="form-group">
    <label for="" class="form-label"> Status </label>
    <select name="unit_status" class="form-select select_district">
        <option value=""> -- Select --</option>
        <option value="1" @selected($fieldValue('unit_status', 1) == 1)> Active </option>
        <option value="2" @selected($fieldValue('unit_status') == 2)> In Active </option>
    </select>
</div><br>
