@extends('backend.layouts_backend.master2')

@section('title')
    Resource Details
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Resource Details</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @can('resource-edit')
                <a href="{{ route('cms.resources.edit', $record->id) }}" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="edit"></i>
                    Edit
                </a>
            @endcan
            @can('resource-list')
                <a href="{{ route('cms.resources.index') }}" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="eye"></i>
                    All Resources
                </a>
            @endcan
            @if (is_module_active_or_super_admin(config('website_modules.modules.resource_categories.id')) && Auth::user()->can('resource-category-list'))
                <a href="{{ route('cms.resource_categories.index') }}" class="btn btn-outline-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="folder"></i>
                    View Categories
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
                            <th style="width:30%;">Title</th>
                            <td style="white-space:normal;">{{ $record->title }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Description</th>
                            <td style="white-space:normal;">{!! nl2br(e($record->description)) !!}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Category</th>
                            <td style="white-space:normal;">{{ optional($record->resourceCategory)->name }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Featured Image</th>
                            <td style="white-space:normal;">@if ($record->featured_image)<img src="{{ $record->featured_image }}" alt="" style="max-height:160px;max-width:100%;">@endif</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">File</th>
                            <td style="white-space:normal;">@include('backend.pages_backend.resources.includes.file_actions')</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">File Type</th>
                            <td style="white-space:normal;">{{ $record->file_type }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">File Size</th>
                            <td style="white-space:normal;">{{ $record->file_size }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Download Count</th>
                            <td style="white-space:normal;">{{ $record->download_count }}</td>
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
