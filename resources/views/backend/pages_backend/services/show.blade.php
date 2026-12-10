@extends('backend.layouts_backend.master2')

@section('title')
    Service Details
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Service Details</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @can('service-edit')
                <a href="{{ route('cms.services.edit', $record->id) }}" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="edit"></i>
                    Edit
                </a>
            @endcan
            @can('service-list')
                <a href="{{ route('cms.services.index') }}" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="eye"></i>
                    All Services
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
                            <th style="width:30%;">Title</th>
                            <td style="white-space:normal;">{{ $record->title }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Slug</th>
                            <td style="white-space:normal;">{{ $record->slug }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Category</th>
                            <td style="white-space:normal;">{{ $record->category->name ?? '' }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Icon</th>
                            <td style="white-space:normal;">@include('partials.cms.icon_preview', ['name' => $record->icon])</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Summary</th>
                            <td style="white-space:normal;">{!! nl2br(e($record->summary)) !!}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Description</th>
                            <td style="white-space:normal;">@if ($record->description)
                                @include('partials.cms.rich_text_preview', ['html' => $record->description])
                            @endif</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Image</th>
                            <td style="white-space:normal;">@if ($record->image)
                <img src="{{ $record->image }}" alt="" style="max-height:160px;max-width:100%;object-fit:cover;border-radius:4px;">
            @endif</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Is Featured</th>
                            <td style="white-space:normal;"><span class="badge {{ $record->is_featured ? 'bg-success' : 'bg-secondary' }}">{{ $record->is_featured ? 'Yes' : 'No' }}</span></td>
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
