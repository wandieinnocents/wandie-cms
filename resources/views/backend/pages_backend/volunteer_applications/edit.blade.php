@extends('backend.layouts_backend.master2')

@section('title')
    Edit Volunteer Application
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Edit Volunteer Application</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @can('volunteer-application-list')
                <a href="{{ route('cms.volunteer_applications.index') }}" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="eye"></i>
                    All Volunteer Applications
                </a>
            @endcan
        </div>
    </div>
    <hr>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <form id="cms-form" action="{{ route('cms.volunteer_applications.update', $record->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        @include('backend.pages_backend.volunteer_applications.includes.form_fields')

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
