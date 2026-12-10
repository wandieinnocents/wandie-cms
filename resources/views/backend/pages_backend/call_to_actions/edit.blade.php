@extends('backend.layouts_backend.master2')

@section('title')
    Edit Call To Action
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Edit Call To Action</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @can('call-to-action-list')
                <a href="{{ route('cms.call_to_actions.index', $for ? ['for' => $for] : []) }}" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="eye"></i>
                    All Calls To Action
                </a>
            @endcan
        </div>
    </div>
    <hr>

    @include('partials.cms.alerts')

    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card">
                <div class="card-body">
                    <form id="cms-form" action="{{ route('cms.call_to_actions.update', $record->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        @include('backend.pages_backend.call_to_actions.includes.form_fields')

                        <button type="submit" class="btn btn-primary btn-icon-text">
                            <i class="btn-icon-prepend" data-feather="save"></i>
                            Update
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('extra_scripts')
    @include('partials.form_saving_state', ['formSelector' => '#cms-form'])
@endsection
