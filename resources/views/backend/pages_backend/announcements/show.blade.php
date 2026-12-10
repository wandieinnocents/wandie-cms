@extends('backend.layouts_backend.master2')

@section('title')
    Announcement Details
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Announcement Details</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @can('announcement-edit')
                <a href="{{ route('cms.announcements.edit', $record->id) }}" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="edit"></i>
                    Edit
                </a>
            @endcan
            @can('announcement-list')
                <a href="{{ route('cms.announcements.index') }}" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="eye"></i>
                    All Announcements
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
                            <th style="width:30%;">Content</th>
                            <td style="white-space:normal;">@if ($record->content)
                                @include('partials.cms.rich_text_preview', ['html' => $record->content])
                            @endif</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Attachment</th>
                            <td style="white-space:normal;">@if ($record->attachment)
                <a href="{{ $record->attachment }}" target="_blank" rel="noopener">Open</a>
            @endif</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Publish At</th>
                            <td style="white-space:normal;">{{ optional($record->publish_at)->format('d M Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Expires At</th>
                            <td style="white-space:normal;">{{ optional($record->expires_at)->format('d M Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Is Pinned</th>
                            <td style="white-space:normal;"><span class="badge {{ $record->is_pinned ? 'bg-success' : 'bg-secondary' }}">{{ $record->is_pinned ? 'Yes' : 'No' }}</span></td>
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
