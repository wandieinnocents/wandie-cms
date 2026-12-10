{{-- add new payment deposit form --}}
<div class="card border-0 shadow-sm mb-4" style="border-left: 4px solid #0d7a72 !important;">
    <div class="card-body">
        <h6 class="mb-3"><i data-feather="plus-circle" style="width:16px;height:16px;" class="me-1"></i> Add New Payment Deposit</h6>

        <form action="{{ route('project_payment_deposits.store') }}" method="POST">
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
                        <label for="" class="form-label"> Payment Method</label>
                        <select name="payment_method" id="" class="form-select select_searchable">
                            <option value=""> -- Select --</option>
                            @foreach ($payment_methods as $key => $payment_method)
                                <option value="{{ $payment_method->id }}">{{ $payment_method->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col">
                    <div class="form-group">
                        <label for="" class="form-label"> Recieved By</label>
                        <select name="received_by" id="" class="form-select select_searchable">
                            <option value=""> -- Select --</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" @selected($user->id == $logged_in_user_id ?? '')>
                                    {{ $user->first_name ?? '' }} {{ $user->last_name ?? '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col">
                    <div class="form-group">
                        <label for="" class="form-label required"> Deposit Amount
                        </label>
                        <input type="number" name="deposit_amount" placeholder="Enter deposit amount"
                            class="form-control" required>
                    </div>
                </div>

                <div class="col">
                    <div class="form-group">
                        <label for="" class="form-label"> Payment Date </label>
                        <input type="date" name="payment_date" id="" value="{{ $now ?? '' }}"
                            class="form-control">
                    </div>
                </div>

            </div>
            <br>

            <button type="submit" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                Save Payment Deposit
            </button>

        </form>
    </div>
</div>
{{-- end of add new payment deposit form --}}

{{-- payment deposits list --}}
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h6 class="mb-3"><i data-feather="list" style="width:16px;height:16px;" class="me-1"></i> Project Payment Deposits</h6>

        @if (count($project_payment_deposits) > 0)
            <div class="table-responsive">
                <table id="dataTableExample" class="table">
                    <thead>
                        <tr>
                            <th>#Id</th>
                            <th>Reference Code</th>
                            <th>Payment Method</th>
                            <th>Deposit Amount</th>
                            <th>Payment Date</th>
                            <th>Received By</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($project_payment_deposits as $key => $project_payment_deposit)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $project_payment_deposit->reference_code }}</td>
                                <td>{{ $payment_methods_array[$project_payment_deposit->payment_method]['name'] ?? '' }}
                                </td>
                                <td>{{ $project_payment_deposit->deposit_amount }}</td>
                                <td>{{ $project_payment_deposit->payment_date }}</td>
                                <td>{{ $users_array[$project_payment_deposit->received_by]['first_name'] ?? '' }}
                                    {{ $users_array[$project_payment_deposit->received_by]['last_name'] ?? '' }}
                                </td>
                                <td>
                                    <div class="d-flex align-items-center flex-wrap text-nowrap">
                                        @if (Auth::user()->can('project-payment-deposit-show'))
                                            <a>
                                                <button type="button"
                                                    class="btn btn-success btn-icon me-2 mb-2 mb-md-0"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#paymentDepositsModalDetails{{ $project_payment_deposit->id }}">
                                                    <i class="btn-icon-prepend" data-feather="eye"></i>
                                                </button>
                                            </a>
                                        @endif

                                        @if (Auth::user()->can('project-payment-deposit-edit'))
                                            <a>
                                                <button type="button"
                                                    class="btn btn-primary btn-icon me-2 mb-2 mb-md-0"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editPaymentDepositModal{{ $project_payment_deposit->id }}">
                                                    <i class="btn-icon-prepend" data-feather="edit"></i>
                                                </button> </a>
                                        @endif

                                        @if (Auth::user()->can('project-payment-deposit-delete'))
                                            <form
                                                action="{{ route('project_payment_deposits.destroy', $project_payment_deposit->id) }}"
                                                method="post" class="js-swal-confirm"
                                                data-swal-title="Delete this payment deposit?">
                                                @csrf
                                                @method('DELETE')
                                                <a>
                                                    <button type="submit"
                                                        class="btn btn-danger btn-icon me-2 mb-2 mb-md-0">
                                                        <i class="btn-icon-prepend" data-feather="trash-2"></i>

                                                    </button> </a>
                                            </form>
                                        @endif
                                    </div>

                                    <br>
                                </td>
                            </tr>




                            {{-- view payment deposit details modal --}}
                            <div class="modal fade "
                                id="paymentDepositsModalDetails{{ $project_payment_deposit->id }}"
                                tabindex="-1" aria-labelledby="paymentDepositsModalDetailsLabel"
                                aria-hidden="true">
                                <div class="modal-dialog modal-dialog-scrollable">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="paymentDepositsModalDetailsLabel">
                                                Project
                                                Payment Deposit Details</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="btn-close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <ul class="list-group">

                                                <li class="list-group-item">Payment Method :
                                                    {{ $payment_methods_array[$project_payment_deposit->payment_method]['name'] ?? '' }}
                                                </li>

                                                <li class="list-group-item">Reference Code :
                                                    {{ $project_payment_deposit->reference_code ?? '' }}
                                                </li>

                                                <li class="list-group-item">Deposit Amount :
                                                    {{ $project_payment_deposit->deposit_amount ?? '' }}
                                                </li>

                                                <li class="list-group-item">Payment Date :
                                                    {{ short_date_time($project_payment_deposit->payment_date) ?? '' }}
                                                </li>

                                                <li class="list-group-item">Received By :
                                                    {{ $users_array[$project_payment_deposit->received_by]['first_name'] ?? '' }}
                                                    {{ $users_array[$project_payment_deposit->received_by]['last_name'] ?? '' }}
                                                </li>

                                                <li class="list-group-item">Created By :
                                                    {{ $users_array[$project_payment_deposit->created_by]['first_name'] ?? '' }}
                                                    {{ $users_array[$project_payment_deposit->created_by]['last_name'] ?? '' }}
                                                </li>

                                                <li class="list-group-item">Updated By :
                                                    {{ $users_array[$project_payment_deposit->updated_by]['first_name'] ?? '' }}
                                                    {{ $users_array[$project_payment_deposit->updated_by]['last_name'] ?? '' }}
                                                </li>



                                            </ul>
                                            <br>

                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- end of view payment deposit details modal --}}

                            {{-- edit payment deposit modal --}}
                            <div class="modal fade "
                                id="editPaymentDepositModal{{ $project_payment_deposit->id }}" tabindex="-1"
                                aria-labelledby="editPaymentDepositModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-scrollable">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="editPaymentDepositModalLabel">
                                                Project
                                                Payment Deposit Details</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="btn-close"></button>
                                        </div>

                                        <form
                                            action="{{ route('project_payment_deposits.update', $project_payment_deposit->id) }}"
                                            method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <div class="modal-body">
                                                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-2">

                                                    {{-- $all_projects --}}
                                                    <div class="col">
                                                        <div class="form-group">
                                                            <label for="" class="form-label required">
                                                                Select
                                                                Project
                                                            </label>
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
                                                                Payment Method</label>
                                                            <select name="payment_method" id=""
                                                                class="form-select select_searchable">
                                                                <option value=""> -- Select --
                                                                </option>
                                                                @foreach ($payment_methods as $key => $payment_method)
                                                                    <option value="{{ $payment_method->id }}"
                                                                        @selected($payment_method->id == $project_payment_deposit->payment_method ?? '')>
                                                                        {{ $payment_method->name }}
                                                                    </option>
                                                                @endforeach
                                                            </select> <br>
                                                        </div>
                                                    </div>


                                                    <div class="col">
                                                        <div class="form-group">
                                                            <label for="" class="form-label">
                                                                Recieved By</label>
                                                            <select name="received_by" id=""
                                                                class="form-select select_searchable">
                                                                <option value=""> -- Select --
                                                                </option>
                                                                @foreach ($users as $user)
                                                                    <option value="{{ $user->id }}"
                                                                        @selected($user->id == $project_payment_deposit->received_by ?? '')>
                                                                        {{ $user->first_name ?? '' }}
                                                                        {{ $user->last_name ?? '' }}
                                                                    </option>
                                                                @endforeach
                                                            </select> <br>
                                                        </div>
                                                    </div>


                                                    <div class="col">
                                                        <div class="form-group">
                                                            <label for="" class="form-label required">
                                                                Deposit
                                                                Amount
                                                            </label>
                                                            <input type="number" name="deposit_amount"
                                                                placeholder="Enter deposit amount"
                                                                class="form-control" required
                                                                value="{{ $project_payment_deposit->deposit_amount ?? '' }}">
                                                        </div>
                                                        <br>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-group">
                                                            <label for="" class="form-label">
                                                                Payment Date </label>
                                                            <input type="date" name="payment_date"
                                                                id=""
                                                                value="{{ carbon_date_format($project_payment_deposit->payment_date) ?? '' }}"
                                                                class="form-control">
                                                        </div>
                                                    </div>



                                                </div>
                                                <br>
                                            </div>
                                            <div class="modal-footer">

                                                <button type="submit"
                                                    class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                                                    <i class="btn-icon-prepend" data-feather="save"></i>
                                                    Update Payment Deposit
                                                </button>

                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Close</button>
                                            </div>
                                        </form>

                                    </div>
                                </div>
                            </div>

                            {{-- end of edit payment deposit modal  --}}
                        @endforeach
                    </tbody>
                    @if (count($project_payment_deposits) > 0)
                        <tfoot>
                            <tr style="background-color: #f0f0f0;">
                                <td colspan="7" style="text-align: left;">
                                    <h5>Total Project Payment Deposits :
                                        {{ $total_project_payment_deposits_amount . ' UGX ' ?? '0' }}
                                    </h5>
                                </td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        @else
            <div class="alert alert-secondary mb-0" role="alert">
                No Project Payment Deposits Found
            </div>
        @endif
    </div>
</div>
{{-- end of payment deposits list --}}
