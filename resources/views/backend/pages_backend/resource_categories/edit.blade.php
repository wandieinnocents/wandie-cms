@extends('backend.layouts_backend.master2')

@section('title')
    Edit Resource Category
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Edit Resource Category</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @can('resource-category-list')
                <a href="{{ route('cms.resource_categories.index') }}" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="eye"></i>
                    All Resource Categories
                </a>
            @endcan
            @if (is_module_active_or_super_admin(config('website_modules.modules.resources.id')) && Auth::user()->can('resource-list'))
                <a href="{{ route('cms.resources.index') }}" class="btn btn-outline-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="download"></i>
                    View Resources
                </a>
            @endif
        </div>
    </div>
    <hr>

    @include('partials.cms.alerts')

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <form id="cms-form" action="{{ route('cms.resource_categories.update', $record->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        @include('backend.pages_backend.resource_categories.includes.form_fields')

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
