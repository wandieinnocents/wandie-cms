{{--
    Not yet included anywhere (Stage 2 will @include this behind a Project Settings "Enable Project Budget"
    toggle + permission check, in create.blade.php / edit.blade.php).

    Amount Paid and Balance are derived from summed Payment Deposits (Project::getAmountPaidAttribute() /
    getBalanceAttribute()) rather than manually typed - they are shown read-only here, not as form inputs.
    Expects an optional $project variable (present on edit, absent on create).
--}}

<div class="col">
    <label for="" class="form-label"> Project Budget </label>
    <input type="number" id="project_full_amount" name="project_full_amount"
        value="{{ old('project_full_amount', $project->project_full_amount ?? '') }}"
        placeholder="Enter the planned/contracted project value" class="form-control">
    <br>

    @if ($errors->has('project_full_amount'))
        <div class="alert alert-danger" role="alert">
            {{ $errors->first('project_full_amount') }}
        </div>
    @endif
</div>

<div class="col">
    <label for="" class="form-label"> Amount Paid </label>
    <input type="text" value="{{ isset($project) ? number_format($project->amount_paid, 2) : '0.00' }}"
        class="form-control" readonly disabled>
    <small class="form-text text-muted">Calculated automatically from Payment Deposits.</small>
</div>

<div class="col">
    <label for="" class="form-label"> Balance </label>
    <input type="text" value="{{ isset($project) ? number_format($project->balance, 2) : '0.00' }}"
        class="form-control" readonly disabled>
    <small class="form-text text-muted">Project Budget minus Amount Paid.</small>
</div>
