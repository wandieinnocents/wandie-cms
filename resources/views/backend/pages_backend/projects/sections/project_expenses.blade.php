{{-- add new expense form --}}
<div class="card border-0 shadow-sm mb-4" style="border-left: 4px solid #1d6b45 !important;">
    <div class="card-body">
        <h6 class="mb-3"><i data-feather="plus-circle" style="width:16px;height:16px;" class="me-1"></i> Add New Expense</h6>

        <form action="{{ route('project_expenses.store') }}" method="POST">
            @csrf
            <div class="row row-cols-1 row-cols-md-3 row-cols-lg-3 g-3">

                {{-- $all_projects --}}
                <div class="col">
                    <div class="form-group">
                        <label for="" class="form-label"> Select Project </label>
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
                        <label for="" class="form-label"> Select Project Expense Category
                        </label>
                        <select name="project_expense_category_id" id=""
                            class="form-select select_searchable" required>
                            <option value=""> -- Select --</option>
                            @foreach ($project_expense_categories as $key => $project_expense_category)
                                <option value="{{ $project_expense_category->id }}">
                                    {{ $project_expense_category->project_expense_category_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col">
                    <div class="form-group">
                        <label for="" class="form-label required"> Project Expense
                            </label>
                        <input type="text" name="project_expense_name"
                            placeholder="Enter project expense name" class="form-control" required>
                    </div>
                </div>

                <div class="col">
                    <div class="form-group">
                        <label for="" class="form-label"> Expense Amount </label>
                        <input type="number" name="expense_amount" id="" value=""
                            class="form-control">
                    </div>
                </div>

                <div class="col">
                    <div class="form-group">
                        <label for="" class="form-label"> Expense Date </label>
                        <input type="date" name="expense_date" id="" value="{{ $now ?? '' }}"
                            class="form-control">
                    </div>
                </div>

                <div class="col">
                    <div class="form-group">
                        <label for="" class="form-label"> Description </label>
                        <textarea name="description" id="" class="form-control" placeholder="Enter description"></textarea>
                    </div>
                </div>

            </div>
            <br>

            <button type="submit" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                Save Project Expense
            </button>

        </form>
    </div>
</div>
{{-- end of add new expense form --}}

{{-- expenses list --}}
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h6 class="mb-3"><i data-feather="list" style="width:16px;height:16px;" class="me-1"></i> All Project Expenses</h6>

        @if (count($all_project_expenses) > 0)
            <div class="table-responsive">
                <table id="dataTableExample" class="table">
                    <thead>
                        <tr>
                            <th>#Id</th>
                            <th>Expense Category</th>
                            <th>Expense Name</th>
                            <th>Expense Amount</th>
                            <th>Expense Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    @foreach ($all_project_expenses as $key => $project_expense)
                        <tbody>
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $project_expense->project_expense_category->project_expense_category_name ?? '' }}
                                </td>
                                <td> {{ $project_expense->project_expense_name ?? '' }} </td>
                                <td> {{ $project_expense->expense_amount ?? '' }} </td>
                                <td>{{ short_date_time($project_expense->expense_date) ?? '' }}</td>
                                <td>
                                    <div class="d-flex align-items-center flex-wrap text-nowrap">
                                        @if (Auth::user()->can('project-expense-show'))
                                            <a>
                                                <button type="button"
                                                    class="btn btn-success btn-icon me-2 mb-2 mb-md-0"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#viewProjectExpenseModal{{ $project_expense->id }}">
                                                    <i class="btn-icon-prepend" data-feather="eye"></i>
                                                </button>
                                            </a>
                                        @endif

                                        @if (Auth::user()->can('project-expense-edit'))
                                            <a>
                                                <button type="button"
                                                    class="btn btn-primary btn-icon me-2 mb-2 mb-md-0"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editProjectExpenseModal{{ $project_expense->id }}">
                                                    <i class="btn-icon-prepend" data-feather="edit"></i>
                                                </button> </a>
                                        @endif

                                        @if (Auth::user()->can('project-expense-delete'))
                                            <form
                                                action="{{ route('project_expenses.destroy', $project_expense->id) }}"
                                                method="post" class="js-swal-confirm"
                                                data-swal-title="Delete this expense?">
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
                                </td>
                            </tr>

                            @if ($loop->last)
                                <tfoot>
                                    <tr style="background-color: #f0f0f0;">
                                        <td colspan="6" style="text-align: left;">
                                            <h5>Total Expenses :
                                                {{ $total_project_expenses_amount . ' UGX ' ?? '0' }} </h5>
                                        </td>
                                    </tr>
                                </tfoot>
                             @endif
                    </tbody>

                    {{-- view project  expenses modal  --}}
                    <div class="modal fade " id="viewProjectExpenseModal{{ $project_expense->id }}"
                        tabindex="-1" aria-labelledby="viewProjectExpenseModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-scrollable">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="productModalLabel">Project
                                        Expense Details</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="btn-close"></button>
                                </div>
                                <div class="modal-body">
                                    <ul class="list-group">

                                        <li class="list-group-item">Project Expense Category :
                                            {{ $project_expense->project_expense_category->project_expense_category_name ?? '' }}
                                        </li>
                                        <li class="list-group-item"> Name :
                                            {{ $project_expense->project_expense_name ?? '' }}
                                        </li>
                                        <li class="list-group-item"> Date :
                                            {{ short_date_time($project_expense->expense_date) ?? '' }}
                                        </li>
                                        <li class="list-group-item">Amount :
                                            {{ $project_expense->expense_amount ?? '' }} UGX
                                        </li>
                                        <li class="list-group-item">Description :
                                            {{ $project_expense->description ?? '' }}
                                        </li>
                                        <li class="list-group-item">Created By :
                                            {{ $users_array[$project_expense->created_by]->first_name ?? '' }}
                                            {{ $users_array[$project_expense->created_by]->last_name ?? '' }}
                                        </li>
                                        <li class="list-group-item">Updated By :
                                            {{ $users_array[$project_expense->updated_by]->first_name ?? '' }}
                                            {{ $users_array[$project_expense->updated_by]->last_name ?? '' }}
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
                    {{-- end of view project  expenses modal  --}}


                    {{-- update project  expenses modal  --}}
                    <div class="modal fade " id="editProjectExpenseModal{{ $project_expense->id }}"
                        tabindex="-1" aria-labelledby="editProjectExpenseModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-scrollable">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="editProjectExpenseModalLabel">Edit
                                        Project Expense</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="btn-close"></button>
                                </div>
                                <div class="modal-body">

                                    {{-- update expense form     --}}
                                    <form action="{{ route('project_expenses.update', $project_expense->id) }}"
                                        method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-2">

                                            {{-- $all_projects --}}
                                            <div class="col">
                                                <div class="form-group">
                                                    <label for="" class="form-label"> Select
                                                        Project </label>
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
                                                    <label for="" class="form-label"> Select
                                                        Project Expense Category
                                                    </label>
                                                    <select name="project_expense_category_id" id=""
                                                        class="form-select select_searchable" required>
                                                        <option value=""> -- Select --</option>
                                                        @foreach ($project_expense_categories as $key => $project_expense_category)
                                                            <option
                                                                value="{{ $project_expense_category->id }}"
                                                                @selected($project_expense_category->id == $project_expense->project_expense_category_id ?? '')>
                                                                {{ $project_expense_category->project_expense_category_name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col">
                                                <div class="form-group">
                                                    <label for="" class="form-label required">
                                                        Project Expense Category
                                                        Name</label>
                                                    <input type="text" name="project_expense_name"
                                                        placeholder="Enter project expense name"
                                                        value="{{ $project_expense->project_expense_name ?? '' }}"
                                                        class="form-control" required>
                                                </div>
                                                <br>
                                            </div>

                                            <div class="col">
                                                <div class="form-group">
                                                    <label for="" class="form-label"> Expense
                                                        Amount </label>
                                                    <input type="number" name="expense_amount"
                                                        id=""
                                                        value="{{ $project_expense->expense_amount ?? '' }}"
                                                        class="form-control">
                                                </div>
                                            </div>

                                            <div class="col">
                                                <div class="form-group">
                                                    <label for="" class="form-label"> Expense
                                                        Date </label>
                                                    <input type="date" name="expense_date" id=""
                                                        value="{{ $project_expense->expense_date ? \Carbon\Carbon::parse($project_expense->expense_date)->format('Y-m-d') : '' }}"
                                                        class="form-control">
                                                </div>
                                            </div>

                                            <div class="col">
                                                <div class="form-group">
                                                    <label for="" class="form-label">
                                                        Description </label>
                                                    <textarea name="description" id="" class="form-control" placeholder="Enter description">{{ $project_expense->description ?? '' }}</textarea>
                                                </div>
                                            </div>



                                        </div>
                                        <br>

                                        <div class="modal-footer">
                                            <button type="submit"
                                                class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                                                <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                                                Update Project Expense
                                            </button>

                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Close</button>
                                        </div>



                                    </form>

                                    {{-- end of update expense form --}}
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- end of update  project  expenses modal  --}}
                @endforeach

                </table>
            </div>
        @else
            <div class="alert alert-secondary mb-0" role="alert">
                No Project Expenses Found
            </div>
        @endif
    </div>
</div>
{{-- end of expenses list --}}
