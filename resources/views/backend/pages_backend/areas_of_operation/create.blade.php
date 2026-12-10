@extends('backend.layouts_backend.master2')

@section('title')
    Add Area of Operation
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Add Area of Operation</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @can('area-of-operation-list')
                <a href="{{ route('cms.areas_of_operation.index') }}" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="eye"></i>
                    All Areas of Operation
                </a>
            @endcan
        </div>
    </div>
    <hr>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <form id="cms-form" action="{{ route('cms.areas_of_operation.store') }}" method="POST">
                        @csrf

                        @include('backend.pages_backend.areas_of_operation.includes.form_fields')

                        <button type="submit" class="btn btn-primary btn-icon-text">
                            <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                            Save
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
