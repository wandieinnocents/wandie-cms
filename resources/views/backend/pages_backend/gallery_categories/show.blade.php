@extends('backend.layouts_backend.master2')

@section('title')
    Album Details
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Album Details</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @can('gallery-category-edit')
                <a href="{{ route('cms.gallery_categories.edit', $record->id) }}" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="edit"></i>
                    Edit
                </a>
            @endcan
            @if (is_module_active_or_super_admin(config('website_modules.modules.gallery.id')) && Auth::user()->can('gallery-create'))
                <a href="{{ route('cms.gallery.create', ['category' => $record->id]) }}" class="btn btn-outline-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                    Add Photo
                </a>
            @endif
            @can('gallery-category-list')
                <a href="{{ route('cms.gallery_categories.index') }}" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="eye"></i>
                    All Albums
                </a>
            @endcan
        </div>
    </div>

    @include('partials.cms.alerts')

    <div class="card mb-3">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <tbody>
                        <tr>
                            <th style="width:30%;">Name</th>
                            <td style="white-space:normal;">{{ $record->name }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Slug</th>
                            <td style="white-space:normal;">{{ $record->slug }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Image</th>
                            <td style="white-space:normal;">@if ($record->image)<img src="{{ $record->image }}" alt="" style="max-height:160px;max-width:100%;">@endif</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Description</th>
                            <td style="white-space:normal;">{!! nl2br(e($record->description)) !!}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Photos</th>
                            <td style="white-space:normal;">
                                @if (is_module_active_or_super_admin(config('website_modules.modules.gallery.id')) && Auth::user()->can('gallery-list'))
                                    <a href="{{ route('cms.gallery.index', ['category' => $record->id]) }}">{{ $record->albums_count }}</a>
                                @else
                                    {{ $record->albums_count }}
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Icon</th>
                            <td style="white-space:normal;">@include('partials.cms.icon_preview', ['name' => $record->icon])</td>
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
