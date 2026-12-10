@extends('backend.layouts_backend.master2')

@section('title')
    Background
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Background</h4>
        </div>
    </div>
    <hr>

    @include('partials.cms.alerts')

    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-body">
                    <form id="cms-form" action="{{ route('cms.background.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" id="title" name="title" value="{{ old('title', $settings['title'] ?? '') }}" class="form-control" placeholder="e.g. About Our Organization">
                            @error('title')
                                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="subtitle" class="form-label">Sub Title</label>
                            <input type="text" id="subtitle" name="subtitle" value="{{ old('subtitle', $settings['subtitle'] ?? '') }}" class="form-control">
                            @error('subtitle')
                                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="background" class="form-label">Background</label>
                            <textarea id="background" name="background" rows="10" class="form-control rich-text">{{ old('background', $settings['background'] ?? '') }}</textarea>
                            @error('background')
                                <div class="alert alert-danger mt-2" role="alert">{{ $message }}</div>
                            @enderror
                        </div>

                        @can('background-edit')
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
    @include('partials.cms.rich_text')
    @include('partials.form_saving_state', ['formSelector' => '#cms-form'])
@endsection
