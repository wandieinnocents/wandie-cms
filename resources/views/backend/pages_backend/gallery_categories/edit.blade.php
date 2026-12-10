@extends('backend.layouts_backend.master2')

@section('title')
    Edit Album
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Edit Album</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @can('gallery-category-list')
                <a href="{{ route('cms.gallery_categories.index') }}" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="eye"></i>
                    All Albums
                </a>
            @endcan
            @if (is_module_active_or_super_admin(config('website_modules.modules.gallery.id')) && Auth::user()->can('gallery-list'))
                <a href="{{ route('cms.gallery.index') }}" class="btn btn-outline-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="camera"></i>
                    View Photos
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
                    <form id="cms-form" action="{{ route('cms.gallery_categories.update', $record->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        @include('backend.pages_backend.gallery_categories.includes.form_fields')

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
