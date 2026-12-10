@extends('backend.layouts_backend.master2')

@section('title')
    Add Status
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> Add Status</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            <a href="{{ route('statuses.index') }}"><button type="button"
                    class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="eye"></i>
                    All Statuses
                </button>
            </a>
        </div>
    </div>
    <hr>
    {{-- end header --}}

    <div class="row">
        <div class="col-md-3"></div>
        <div class="col-md-6">
            <div class="card" style="margin-top:60px;">
                <div class="card-body" style="padding-top:60px;padding-bottom:60px;">
                    <form action="{{ route('statuses.store') }}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label for="" class="form-label required"> Applies To </label>
                            <select name="type" class="form-select select_searchable" required>
                                <option value=""> -- Select --</option>
                                <option value="project" @selected(old('type') == 'project')>Projects</option>
                                <option value="task" @selected(old('type') == 'task')>Tasks</option>
                            </select>
                        </div><br>

                        <div class="form-group">
                            <label for="" class="form-label required"> Status Name</label>
                            <input type="text" name="name" value="{{ old('name') }}"
                                placeholder="e.g. Blocked" class="form-control" required>
                        </div><br>

                        @if ($errors->has('name'))
                            <div class="alert alert-danger" role="alert">{{ $errors->first('name') }}</div>
                        @endif

                        <div class="form-group">
                            <label for="" class="form-label"> Badge Color </label>
                            <select name="color" class="form-select select_searchable">
                                <option value="secondary">Grey</option>
                                <option value="success">Green</option>
                                <option value="warning">Yellow</option>
                                <option value="danger">Red</option>
                                <option value="info">Blue</option>
                                <option value="primary">Indigo</option>
                                <option value="dark">Black</option>
                            </select>
                        </div><br>

                        <div class="form-group">
                            <label for="" class="form-label"> Sort Order </label>
                            <input type="number" name="sort_order" value="0" class="form-control">
                            <small class="form-text text-muted">Lower numbers appear first (e.g. in Kanban columns).</small>
                        </div><br>

                        <div class="form-group">
                            <label class="form-check-label">
                                <input type="checkbox" name="is_default" value="1" class="form-check-input">
                                Default status for new records of this type
                            </label>
                        </div><br>

                        <div class="form-group">
                            <label class="form-check-label">
                                <input type="checkbox" name="is_terminal" value="1" class="form-check-input">
                                Terminal (counts as "done" - e.g. Completed, Cancelled, Closed)
                            </label>
                        </div><br>

                        <button type="submit" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                            <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                            Save
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-3"></div>
    </div>
@endsection
