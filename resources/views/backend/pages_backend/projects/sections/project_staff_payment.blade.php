{{-- add new project staff payment --}}
<div class="card border-0 shadow-sm mb-4" style="border-left: 4px solid #b5590f !important;">
    <div class="card-body">
        <h6 class="mb-3"><i data-feather="plus-circle" style="width:16px;height:16px;" class="me-1"></i> Add New Staff Payment</h6>

        <form action="{{ route('project_staff_payments.store') }}" method="POST">
            @csrf

            <div class="row row-cols-1 row-cols-md-3 row-cols-lg-3 g-3">

                {{-- $all_projects --}}
                <div class="col">
                    <div class="form-group">
                        <label for="" class="form-label required"> Select Project </label>
                        <select name="project_id" id="" class="form-select select_searchable">
                            <option value=""> -- Select --</option>
                            @foreach ($all_projects as $key => $record)
                                <option value="{{ $record->id }}" @selected($record->id == $project['id'] ?? '')
                                    @disabled($record->id != $project['id'])>
                                    {{ $record->project_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col">
                    <div class="form-group">
                        <label for="" class="form-label"> Staff Member</label>
                        <select name="staff_id" id="" class="form-select select_searchable">
                            <option value=""> -- Select --</option>
                            @foreach ($users_array as $key => $user)
                                <option value="{{ $user->id }}">{{ $user->first_name }}
                                    {{ $user->last_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col">
                    <div class="form-group">
                        <label for="" class="form-label required"> Amount Paid
                        </label>
                        <input type="number" name="amount_paid" placeholder="Enter amount paid"
                            class="form-control" required>
                    </div>
                </div>

                <div class="col">
                    <div class="form-group">
                        <label for="" class="form-label"> Payment Date
                        </label>
                        <input type="date" name="payment_date" value={{ $now ?? '' }}
                            placeholder="Enter payment date" class="form-control">
                    </div>
                </div>

                <div class="col">
                    <div class="form-group">
                        <label for="" class="form-label"> Notes
                        </label>
                        <textarea name="notes" placeholder="Enter notes" class="form-control"></textarea>
                    </div>
                </div>

            </div>
            <br>

            <button type="submit" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                Save Staff Payment
            </button>

        </form>
    </div>
</div>
{{-- end of add new project staff payment --}}

{{-- staff payment history --}}
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h6 class="mb-3"><i data-feather="list" style="width:16px;height:16px;" class="me-1"></i> Project Staff Payment History/Transactions</h6>

        @if (count($all_staff_payments) > 0)
            @foreach ($all_staff_payments as $staff_payment)
                <div class="card mb-3 border">
                    <div class="card-header bg-light">
                        <strong>{{ strtoupper($staff_payment['staff']->first_name ?? '') }}
                            {{ strtoupper($staff_payment['staff']->last_name ?? '') }}</strong>
                    </div>
                    <div class="card-body">
                        <h6>Payment Budget/Allocation:</h6>
                        <hr>
                        <div class="table-responsive ">
                            <table id="dataTableExample" class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Allocated</th>
                                        <th>Amount Paid </th>
                                        <th>Balance</th>
                                        <th>Created At</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ number_format($staff_payment['allocated'], 2) }} </td>
                                        <td>{{ number_format($staff_payment['paid'], 2) }}</td>
                                        <td>{{ number_format($staff_payment['balance'], 2) }}</td>
                                        <td>{{ short_date_time($staff_payment['created_at']) }}</td>
                                </tbody>
                            </table>
                        </div>

                        <br>

                        <h6>Payment History/Transactions:</h6>
                        <hr>
                        <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Date</th>
                                    <th>Amount Paid</th>
                                    <th>Notes</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($staff_payment['individual_payments'] as $index => $payment)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ short_date($payment->payment_date) }}</td>
                                        <td>{{ number_format($payment->amount_paid, 2) }}</td>
                                        <td>{{ $payment->notes }}</td>
                                        <td>{{ short_date_time($payment->created_at) }}</td>
                                        <td>
                                            <div class="d-flex align-items-center flex-wrap text-nowrap">
                                                @if (Auth::user()->can('project-staff-payment-edit'))
                                                    <a>
                                                        <button type="button"
                                                            class="btn btn-primary btn-icon me-2 mb-2 mb-md-0"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#editProjectStaffPaymentModal{{ $payment->id }}">
                                                            <i class="btn-icon-prepend" data-feather="edit"></i>
                                                        </button> </a>
                                                @endif

                                                @if (Auth::user()->can('project-staff-payment-delete'))
                                                    <form
                                                        action="{{ route('project_staff_payments.destroy', $payment->id) }}"
                                                        method="post" class="js-swal-confirm"
                                                        data-swal-title="Delete this payment?">
                                                        @csrf
                                                        @method('DELETE')
                                                        <a>
                                                            <button type="submit"
                                                                class="btn btn-danger btn-icon me-2 mb-2 mb-md-0">
                                                                <i class="btn-icon-prepend"
                                                                    data-feather="trash-2"></i>

                                                            </button> </a>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>


                                    {{-- update   project staff payment modal --}}

                                    <div class="modal fade "
                                        id="editProjectStaffPaymentModal{{ $payment->id }}" tabindex="-1"
                                        aria-labelledby="editProjectStaffPaymentModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-scrollable">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title"
                                                        id="editProjectStaffPaymentModalLabel">
                                                        Edit Project Staff Payment
                                                    </h5>
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal" aria-label="btn-close"></button>
                                                </div>

                                                <form
                                                    action="{{ route('project_staff_payments.update', $payment->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="id"
                                                        value="{{ $payment->id }}">
                                                    <input type="hidden" name="project_id"
                                                        value="{{ $project['id'] }}">
                                                    <div class="modal-body">
                                                        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-2">

                                                            {{-- $all_projects --}}
                                                            <div class="col">
                                                                <div class="form-group">
                                                                    <label for=""
                                                                        class="form-label required"> Select
                                                                        Project </label>
                                                                    <select name="project_id" id=""
                                                                        class="form-select select_searchable">
                                                                        <option value=""> -- Select --
                                                                        </option>
                                                                        @foreach ($all_projects as $key => $record)
                                                                            <option value="{{ $record->id }}"
                                                                                @selected($record->id == $project['id'] ?? '')
                                                                                @disabled($record->id != $project['id'])>
                                                                                {{ $record->project_name }}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            <div class="col">
                                                                <div class="form-group">
                                                                    <label for="" class="form-label">
                                                                        Staff Member</label>
                                                                    <select name="staff_id" id=""
                                                                        class="form-select select_searchable">
                                                                        <option value=""> -- Select --
                                                                        </option>
                                                                        @foreach ($users_array as $key => $user)
                                                                            <option value="{{ $user->id }}"
                                                                                @selected($user->id == $staff_payment['staff']->id)>
                                                                                {{ $user->first_name }}
                                                                                {{ $user->last_name }}
                                                                            </option>
                                                                        @endforeach
                                                                    </select> <br>
                                                                </div>
                                                            </div>




                                                            <div class="col">
                                                                <div class="form-group">
                                                                    <label for=""
                                                                        class="form-label required"> Amount Paid
                                                                    </label>
                                                                    <input type="number" name="amount_paid"
                                                                        placeholder="Enter amount paid"
                                                                        value="{{ $payment->amount_paid }}"
                                                                        class="form-control" required>
                                                                </div>
                                                                <br>
                                                            </div>

                                                            <div class="col">
                                                                <div class="form-group">
                                                                    <label for="" class="form-label">
                                                                        Payment Date
                                                                    </label>
                                                                    <input type="date" name="payment_date"
                                                                        value="{{ carbon_date_format($payment->payment_date) }}"
                                                                        placeholder="Enter payment date"
                                                                        class="form-control">
                                                                </div>
                                                                <br>
                                                            </div>

                                                            <div class="col">
                                                                <div class="form-group">
                                                                    <label for="" class="form-label">
                                                                        Notes
                                                                    </label>
                                                                    <textarea name="notes" placeholder="Enter notes" class="form-control"> {{ $payment->notes ?? '' }} </textarea>
                                                                </div>
                                                            </div>



                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Close</button>
                                                        <button type="submit" class="btn btn-primary">Save
                                                            changes</button>
                                                    </div>

                                                </form>
                                            </div>
                                        </div>
                                    </div>


                                    {{-- end of update   project staff payment modal --}}
                                @endforeach
                                @if (count($staff_payment['individual_payments']) === 0)
                                    <tr>
                                        <td colspan="4" class="text-muted">No payments yet</td>
                                    </tr>
                                @endif
                            </tbody>
                            @if (count($staff_payment['individual_payments']) > 0)
                                <tfoot>
                                    <tr style="background-color: #f0f0f0;">
                                        <td colspan="6" style="text-align: left;">
                                            <strong>Total Paid to {{ $staff_payment['staff']->first_name ?? '' }}:
                                                {{ number_format($staff_payment['individual_payments']->sum('amount_paid'), 2) }} UGX</strong>
                                        </td>
                                    </tr>
                                </tfoot>
                            @endif
                        </table>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="alert alert-secondary mb-0" role="alert">
                No Project Staff Payments Found
            </div>
        @endif
    </div>
</div>
{{-- end of staff payment history --}}
