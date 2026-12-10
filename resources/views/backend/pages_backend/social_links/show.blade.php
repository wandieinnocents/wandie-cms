@extends('backend.layouts_backend.master2')

@section('title')
    Social Media Link Details
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Social Media Link Details</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @can('social-link-edit')
                <a href="{{ route('cms.social_links.edit', $record->id) }}" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="edit"></i>
                    Edit
                </a>
            @endcan
            @can('social-link-list')
                <a href="{{ route('cms.social_links.index') }}" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="eye"></i>
                    All Social Media Links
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
                            <th style="width:30%;">Platform</th>
                            <td style="white-space:normal;">{{ $record->platform }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">URL</th>
                            <td style="white-space:normal;">@if ($record->url)
                                <a href="{{ web_link($record->url) }}" target="_blank" rel="noopener noreferrer">{{ $record->url }}</a>
                            @endif</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Icon</th>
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
