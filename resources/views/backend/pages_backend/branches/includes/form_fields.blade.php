@php
    $forModal = $forModal ?? false;
    $branch = $forModal ? null : ($branch ?? null);
    $errors = $errors ?? new \Illuminate\Support\MessageBag();
    $fieldValue = function (string $field, $default = '') use ($branch, $forModal) {
        if ($branch) {
            return $branch->{$field} ?? $default;
        }
        return $forModal ? $default : old($field, $default);
    };
@endphp

<div class="row">
    <div class="col-md-12">
        <div class="form-group">
            <label for="" class="form-label required"> Branch Name</label>
            <input type="text" name="branch_name" value="{{ $fieldValue('branch_name') }}"
                placeholder="Enter branch name" class="form-control">
        </div><br>

        @if ($errors->has('branch_name'))
            <div class="alert alert-danger" role="alert">{{ $errors->first('branch_name') }}</div>
        @endif
    </div>
</div>

<div class="form-group">
    <label for="" class="form-label"> Status </label>
    <select name="branch_status" class="form-select select_district">
        <option value=""> -- Select --</option>
        <option value="1" @selected($fieldValue('branch_status', 1) == 1)> Active </option>
        <option value="2" @selected($fieldValue('branch_status') == 2)> In Active </option>
    </select>
</div><br>

<div class="col-md-12">
    <div class="mb-3">
        <label class="form-label">Branch Address</label>
        <textarea class="form-control" name="branch_address" rows="3"
            placeholder="Enter Branch Address">{{ $fieldValue('branch_address') }}</textarea>

        @if ($errors->has('branch_address'))
            <div class="alert alert-danger" role="alert">{{ $errors->first('branch_address') }}</div>
        @endif
    </div>
</div>
