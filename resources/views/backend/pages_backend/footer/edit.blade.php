@extends('backend.layouts_backend.master2')

@section('title')
    Footer Management
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Footer Management</h4>
        </div>
    </div>
    <hr>

    @include('partials.cms.alerts')

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <form id="cms-form" action="{{ route('cms.footer.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        @include('backend.pages_backend.footer.includes.form_fields')

                        @can('footer-edit')
                            <button type="submit" class="btn btn-primary btn-icon-text">
                                <i class="btn-icon-prepend" data-feather="save"></i>
                                Save
                            </button>
                        @endcan
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('extra_scripts')
    @include('partials.form_saving_state', ['formSelector' => '#cms-form'])
@endsection
