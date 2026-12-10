@extends('backend.layouts_backend.master2')

@section('title')
    Edit Status
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> Edit Status</h4>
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
                    <form action="{{ route('statuses.update', $status->id) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="form-group">
                            <label class="form-label"> Applies To </label>
                            <input type="text" value="{{ ucfirst($status->type) }}" class="form-control" disabled>
                        </div><br>

                        <div class="form-group">
                            <label for="" class="form-label required"> Status Name</label>
                            <input type="text" name="name" value="{{ $status->name }}" class="form-control" required>
                        </div><br>

                        @if ($errors->has('name'))
                            <div class="alert alert-danger" role="alert">{{ $errors->first('name') }}</div>
                        @endif

                        <div class="form-group">
                            <label for="" class="form-label"> Badge Color </label>
                            <select name="color" class="form-select select_searchable">
                                @foreach (['secondary' => 'Grey', 'success' => 'Green', 'warning' => 'Yellow', 'danger' => 'Red', 'info' => 'Blue', 'primary' => 'Indigo', 'dark' => 'Black'] as $value => $label)
                                    <option value="{{ $value }}" @selected($status->color == $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div><br>

                        <div class="form-group">
                            <label for="" class="form-label"> Sort Order </label>
                            <input type="number" name="sort_order" value="{{ $status->sort_order }}" class="form-control">
                        </div><br>

                        <div class="form-group">
                            <label class="form-check-label">
                                <input type="checkbox" name="is_default" value="1" class="form-check-input"
                                    @checked($status->is_default)>
                                Default status for new records of this type
                            </label>
                        </div><br>

                        <div class="form-group">
                            <label class="form-check-label">
                                <input type="checkbox" name="is_terminal" value="1" class="form-check-input"
                                    @checked($status->is_terminal)>
                                Terminal (counts as "done" - e.g. Completed, Cancelled, Closed)
                            </label>
                        </div><br>

                        <button type="submit" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                            <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                            Update
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-3"></div>
    </div>
@endsection
