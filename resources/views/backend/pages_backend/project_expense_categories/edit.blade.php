@extends('backend.layouts_backend.master2')

@section('title')
    Edit Project Expense Category
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> Edit Project Expense Category</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">

            @if (Auth::user()->can('project-expense-category-list'))
                <a href="/admin/project_expense_categories"><button type="button"
                        class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="eye"></i>
                        View Project Expense Categories
                    </button>
                </a>
            @endif


        </div>
    </div>
    <hr>

    {{-- end header --}}




    <div class="row">
        <div class="col-md-3">

        </div>
        <div class="col-md-6">

            <div class="card" style="margin-top:60px;">
                <div class="card-body" style="padding-top:60px;padding-bottom:60px;">

                    <form action="{{ route('project_expense_categories.update', $project_expense_category->id) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <input type="hidden" name="created_by" value="{{ $project_expense_category->created_by }}">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="" class="form-label required"> Project Expense Category Name</label>
                                    <input type="text" name="project_expense_category_name"
                                        placeholder="Enter project expense category name" class="form-control" required value="{{ $project_expense_category->project_expense_category_name }}">
                                </div><br>

                                {{--  validation --}}
                                @if ($errors->has('project_expense_category_name'))
                                    <div class="alert alert-danger" role="alert">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="feather feather-alert-circle">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <line x1="12" y1="8" x2="12" y2="12"></line>
                                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                        </svg>
                                        {{ $errors->first('project_expense_category_name') }}
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="" class="form-label"> Status </label>
                            <select name="status" id="" class="form-select searchable_select">
                                <option value=""> -- Select --</option>
                                <option value="1" {{ $project_expense_category->status == 1 ? 'selected' : '' }}> Active </option>
                                <option value="2" {{ $project_expense_category->status == 2 ? 'selected' : '' }}> In Active </option>
                            </select>

                        </div><br>

                        <button type="submit" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                            <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                            Save
                        </button>

                    </form>
                </div>

            </div>

        </div>
        <div class="col-md-3">

        </div>
    </div>
@endsection




@section('extra_scripts')
    {{-- handline select2  --}}
    <script>
        // all select2 ids
        $('.searchable_select,.add_more_select_ids').select2({
            width: '100%',
        });

        // make select2 better display in input fields //avoid overlap
        $('.select2-selection.select2-selection--single').css('height', 'calc(2.85rem)');
        $('.select2-selection.select2-selection--single').css('padding-top', '3px');
        $('.select2-selection__arrow').css('top', '10px');
    </script>
@endsection
