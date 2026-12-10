@extends('backend.layouts_backend.master2')

@section('title')
    Edit Project
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> Edit Project</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @if (Auth::user()->can('project-create'))
                <a href="{{ route('projects.create') }}">
                    <button type="button" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                        Add Project
                    </button>
                </a>
            @endif

            @if (Auth::user()->can('project-list'))
                <a href="{{ route('projects.index') }}">
                    <button type="button" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="eye"></i>
                        All Projects
                    </button>
                </a>
            @endif

        </div>



    </div>
    <hr>

    {{-- end header --}}

    <div class="card" style="margin-top:60px;">
        <div class="card-body" style="padding-top:60px;padding-bottom:60px;">

            <form action="{{ route('projects.update', $project->id) }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="row row-cols-1 row-cols-md-3">
                    <div class="col">
                        <label for="" class="form-label required"> Project Name </label>
                        <input type="text" name="project_name" value="{{ $project->project_name }}"
                            placeholder="Enter project name" class="form-control">
                        <br>

                        {{--  validation --}}
                        @if ($errors->has('project_name'))
                            <div class="alert alert-danger" role="alert">
                                {{ $errors->first('project_name') }}
                            </div>
                        @endif

                    </div>

                    <div class="col">
                        <div class="form-group">
                            <label for="" class="form-label required"> Project Category </label>
                            <select name="project_category_id" id="" class="form-select searchable">
                                <option value=""> -- Select --</option>
                                @foreach ($project_categories as $project_category)
                                    <option value="{{ $project_category->id }}" @selected($project->project_category_id == $project_category->id)>
                                        {{ $project_category->name }} </option>
                                @endforeach

                            </select> <br>

                            {{--  validation --}}
                            @if ($errors->has('project_category_id'))
                                <div class="alert alert-danger" role="alert">
                                    {{ $errors->first('project_category_id') }}
                                </div>
                            @endif
                        </div><br>
                    </div>

                    <div class="col">
                        <div class="form-group">
                            <label for="" class="form-label required"> Branch </label>
                            <select name="branch_id" id="" class="form-select searchable">
                                <option value=""> -- Select --</option>
                                @foreach ($branches as $branch)
                                    <option value="{{ $branch->id }}" @selected($project->branch_id == $branch->id ?? '')>
                                        {{ $branch->branch_name }} </option>
                                @endforeach

                            </select> <br>

                            {{--  validation --}}
                            @if ($errors->has('branch_id'))
                                <div class="alert alert-danger" role="alert">
                                    {{ $errors->first('branch_id') }}
                                </div>
                            @endif

                        </div><br>
                    </div>


                    @if (is_project_client_enabled())
                        <div class="col">
                            <div class="form-group">
                                <label for="" class="form-label"> Client </label>
                                <select name="client_id" id="" class="form-select searchable">
                                    <option value=""> -- Select --</option>
                                    @foreach ($clients as $client)
                                        <option value="{{ $client->id }}" @selected($project->client_id == $client->id)>
                                            {{ $client->picker_label }}</option>
                                    @endforeach
                                </select> <br>

                                {{--  validation --}}
                                @if ($errors->has('client_id'))
                                    <div class="alert alert-danger" role="alert">
                                        {{ $errors->first('client_id') }}
                                    </div>
                                @endif

                            </div><br>
                        </div>
                    @endif

                    <div class="col">
                        <div class="form-group">
                            <label for="" class="form-label required"> Project Manager </label>
                            <select name="project_manager_id" id="" class="form-select searchable">
                                <option value=""> -- Select --</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}" @selected($project->project_manager_id == $user->id)>
                                        {{ $user->first_name ?? '' }} {{ $user->last_name ?? '' }} </option>
                                @endforeach

                            </select> <br>

                            {{--  validation --}}
                            @if ($errors->has('project_manager_id'))
                                <div class="alert alert-danger" role="alert">
                                    {{ $errors->first('project_manager_id') }}
                                </div>
                            @endif

                        </div><br>
                    </div>

                    <div class="col">
                        <div class="form-group">
                            <label for="" class="form-label"> Team Members </label>
                            <div class="form-check mb-1">
                                <input type="checkbox" class="form-check-input" id="select_all_team_members">
                                <label class="form-check-label" for="select_all_team_members">All</label>
                            </div>
                            <select name="project_staff_members[]" id="team_members_select" class="form-select searchable"
                                multiple>
                                <option value=""> -- Select --</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}" @selected(in_array($user->id, $project_staff_members))>
                                        {{ $user->first_name ?? '' }} {{ $user->last_name ?? '' }} </option>
                                @endforeach
                            </select> <br>

                            {{--  validation --}}
                            @if ($errors->has('project_staff_members'))
                                <div class="alert alert-danger" role="alert">
                                    {{ $errors->first('project_staff_members') }}
                                </div>
                            @endif

                        </div><br>
                    </div>

                    <div class="col">
                        <div class="form-group">
                            <label for="" class="form-label"> Start Date </label>
                            <input type="date" name="start_date"
                                value="{{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('Y-m-d') : '' }}"
                                class="form-control">
                        </div><br>
                    </div>

                    <div class="col">
                        <div class="form-group">
                            <label for="" class="form-label"> End Date </label>
                            <input type="date" name="end_date"
                                value="{{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('Y-m-d') : '' }}"
                                class="form-control">
                        </div><br>

                        {{--  validation --}}
                        @if ($errors->has('end_date'))
                            <div class="alert alert-danger" role="alert">
                                {{ $errors->first('end_date') }}
                            </div>
                        @endif
                    </div>

                    <div class="col">
                        <div class="form-group">
                            <label for="" class="form-label"> Completed Date </label>
                            <input type="date" name="completed_date"
                                value="{{ $project->completed_date ? \Carbon\Carbon::parse($project->completed_date)->format('Y-m-d') : '' }}"
                                class="form-control">
                            <small class="form-text text-muted">Auto-filled when status is set to Completed; you can correct it manually.</small>
                        </div><br>
                    </div>

                    <div class="col">
                        <label for="" class="form-label"> Status </label>
                        <select name="status_id" id="" class="form-select searchable">
                            <option value=""> -- Select --</option>
                            @foreach ($statuses as $status)
                                <option value="{{ $status->id }}" @selected($project->status_id == $status->id)>
                                    {{ $status->name }} </option>
                            @endforeach
                        </select>

                        {{--  validation --}}
                        @if ($errors->has('status_id'))
                            <div class="alert alert-danger" role="alert">
                                {{ $errors->first('status_id') }}
                            </div>
                        @endif

                    </div>

                </div><br><br>



                <div class="row">
                    <div class="col">
                        <label for="" class="form-label"> Description </label>
                        <textarea name="description" id="" class="form-control" rows="6">{{ $project->description }}</textarea>
                    </div>
                </div> <br>

                <button type="submit" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                    Update
                </button>


            </form>

        </div>
    </div>
@endsection




@section('extra_scripts')
    {{-- handline select2  --}}
    <script>
        // all select2 ids
        $('.searchable,.add_more_select_ids').select2({
            width: '100%',
        });

        // make select2 better display in input fields //avoid overlap
        $('.select2-selection.select2-selection--single').css('height', 'calc(2.85rem)');
        $('.select2-selection.select2-selection--single').css('padding-top', '3px');
        $('.select2-selection__arrow').css('top', '10px');

        // select/deselect all team members
        $('#select_all_team_members').on('change', function() {
            $('#team_members_select option[value!=""]').prop('selected', this.checked);
            $('#team_members_select').trigger('change');
        });
    </script>
@endsection
