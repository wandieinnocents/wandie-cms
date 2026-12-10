{{-- add new project staff payment budget/allocation --}}
<div class="card border-0 shadow-sm mb-4" style="border-left: 4px solid #6c3fb5 !important;">
    <div class="card-body">
        <h6 class="mb-3"><i data-feather="plus-circle" style="width:16px;height:16px;" class="me-1"></i> Add New Staff Payment Budget/Allocation</h6>

        <form action="{{ route('project_staff_payment_budgets.store') }}" method="POST">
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
                        <label for="" class="form-label required"> Allocated Amount
                        </label>
                        <input type="number" name="allocated_amount" placeholder="Enter allocated amount"
                            class="form-control" required>
                    </div>
                </div>

            </div>
            <br>

            <button type="submit" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                Save Staff Payment Budget
            </button>

        </form>
    </div>
</div>
{{-- end of add new project staff payment budget/allocation --}}

{{-- staff payment budget allocations list --}}
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h6 class="mb-3"><i data-feather="list" style="width:16px;height:16px;" class="me-1"></i> Project Staff Payment Budget Allocations</h6>

        @if (count($project_staff_payment_budget_allocations) > 0)
            <div class="table-responsive">
                <table id="dataTableExample" class="table">
                    <thead>
                        <tr>
                            <th>#Id</th>
                            <th>Staff Member</th>
                            <th>Allocated Amount</th>
                            <th>Created By</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($project_staff_payment_budget_allocations as $key => $project_user_budget)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $project_user_budget->staff_member->first_name }}
                                    {{ $project_user_budget->staff_member->last_name }}</td>
                                <td>{{ $project_user_budget->allocated_amount }}</td>
                                <td>{{ $users_array[$project_user_budget->created_by]['first_name'] ?? '' }}
                                    {{ $users_array[$project_user_budget->created_by]['last_name'] ?? '' }}</td>
                                <td>
                                    <div class="d-flex align-items-center flex-wrap text-nowrap">


                                        @if (Auth::user()->can('project-staff-payment-budget-edit'))
                                            <a>
                                                <button type="button"
                                                    class="btn btn-primary btn-icon me-2 mb-2 mb-md-0"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editProjectStaffPayModal{{ $project_user_budget->id }}">
                                                    <i class="btn-icon-prepend" data-feather="edit"></i>
                                                </button> </a>
                                        @endif

                                        @if (Auth::user()->can('project-staff-payment-budget-delete'))
                                            <form
                                                action="{{ route('project_staff_payment_budgets.destroy', $project_user_budget->id) }}"
                                                method="post" class="js-swal-confirm"
                                                data-swal-title="Delete this staff payment budget?">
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


                            {{-- edit payment deposit modal --}}
                            <div class="modal fade " id="editProjectStaffPayModal{{ $project_user_budget->id }}"
                                tabindex="-1" aria-labelledby="editProjectStaffPayModalLabel"
                                aria-hidden="true">
                                <div class="modal-dialog modal-dialog-scrollable">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="editProjectStaffPayModalLabel">
                                                Edit Project Staff Payment Budget</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="btn-close"></button>
                                        </div>

                                        <form
                                            action="{{ route('project_staff_payment_budgets.update', $project_user_budget->id) }}"
                                            method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden" name="created_by"
                                                value="{{ $project_user_budget->created_by }}">
                                            <input type="hidden" name="id"
                                                value="{{ $project_user_budget->id }}">

                                            <div class="modal-body">
                                                <div class="row row-cols-1 row-cols-md-1 row-cols-lg-1">

                                                    {{-- $all_projects --}}
                                                    <div class="col">
                                                        <div class="form-group">
                                                            <label for="" class="form-label required">
                                                                Select Project </label>
                                                            <select name="project_id" id=""
                                                                class="form-select select_searchable">
                                                                <option value=""> -- Select --</option>
                                                                @foreach ($all_projects as $key => $record)
                                                                    <option value="{{ $record->id }}"
                                                                        @selected($record->id == $project['id'] ?? '')
                                                                        @disabled($record->id != $project['id'])>
                                                                        {{ $record->project_name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col">
                                                        <div class="form-group">
                                                            <label for="" class="form-label"> Staff
                                                                Member</label>
                                                            <select name="staff_id" id=""
                                                                class="form-select select_searchable">
                                                                <option value=""> -- Select --</option>
                                                                @foreach ($users_array as $key => $user)
                                                                    <option value="{{ $user->id }}"
                                                                        @selected($user->id == $project_user_budget->staff_id)>
                                                                        {{ $user->first_name }}
                                                                        {{ $user->last_name }}
                                                                    </option>
                                                                @endforeach
                                                            </select> <br>
                                                        </div>
                                                    </div>


                                                    <div class="col">
                                                        <div class="form-group">
                                                            <label for="" class="form-label required">
                                                                Allocated Amount
                                                            </label>
                                                            <input type="number" name="allocated_amount"
                                                                placeholder="Enter allocated amount"
                                                                class="form-control" required
                                                                value="{{ $project_user_budget->allocated_amount }}">
                                                        </div>
                                                        <br>
                                                    </div>

                                                </div>
                                                <br>

                                            </div>
                                            <div class="modal-footer">

                                                <button type="submit"
                                                    class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                                                    <i class="btn-icon-prepend" data-feather="save"></i>
                                                    Update Staff Payment Budget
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
                </table>
            </div>
        @else
            <div class="alert alert-secondary mb-0" role="alert">
                No Project Staff Payment Budget Allocations Found
            </div>
        @endif
    </div>
</div>
{{-- end of staff payment budget allocations list --}}
