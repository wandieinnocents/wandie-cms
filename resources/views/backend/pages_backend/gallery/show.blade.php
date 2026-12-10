@extends('backend.layouts_backend.master2')

@section('title')
    Photo Details
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Photo Details</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @can('gallery-edit')
                <a href="{{ route('cms.gallery.edit', $record->id) }}" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="edit"></i>
                    Edit
                </a>
            @endcan
            @can('gallery-list')
                <a href="{{ route('cms.gallery.index') }}" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="eye"></i>
                    Photos
                </a>
            @endcan
            @if (is_module_active_or_super_admin(config('website_modules.modules.gallery_categories.id')) && Auth::user()->can('gallery-category-list'))
                <a href="{{ route('cms.gallery_categories.index') }}" class="btn btn-outline-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="folder"></i>
                    View Albums
                </a>
            @endif
        </div>
    </div>

    @include('partials.cms.alerts')

    <div class="card mb-3">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <tbody>
                        <tr>
                            <th style="width:30%;">Photo</th>
                            <td style="white-space:normal;">@if ($record->cover_image)
                <img src="{{ $record->cover_image }}" alt="" style="max-height:320px;max-width:100%;object-fit:cover;border-radius:6px;">
            @endif</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Caption</th>
                            <td style="white-space:normal;">{{ $record->title }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Album</th>
                            <td style="white-space:normal;">
                                @if ($record->galleryCategory)
                                    @if (is_module_active_or_super_admin(config('website_modules.modules.gallery_categories.id')) && Auth::user()->can('gallery-category-show'))
                                        <a href="{{ route('cms.gallery_categories.show', $record->galleryCategory->id) }}">{{ $record->galleryCategory->name }}</a>
                                    @else
                                        {{ $record->galleryCategory->name }}
                                    @endif
                                @else
                                    <span class="text-muted">None yet. Edit the photo to choose one.</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td><span class="badge {{ $record->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $record->is_active ? 'Active' : 'Inactive' }}</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
