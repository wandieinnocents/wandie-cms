@extends('backend.layouts_backend.master2')

@section('title')
    Banner Details
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Banner Details</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @can('banner-edit')
                <a href="{{ route('cms.banners.edit', $record->id) }}" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="edit"></i>
                    Edit
                </a>
            @endcan
            @can('banner-list')
                <a href="{{ route('cms.banners.index') }}" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="eye"></i>
                    All Banners & Sliders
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
                            <th style="width:30%;">Subtitle</th>
                            <td style="white-space:normal;">{{ $record->subtitle }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Description</th>
                            <td style="white-space:normal;">{!! nl2br(e($record->description)) !!}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Image</th>
                            <td style="white-space:normal;">@if ($record->image)
                <img src="{{ $record->image }}" alt="" style="max-height:160px;max-width:100%;object-fit:cover;border-radius:4px;">
            @endif</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Button Text</th>
                            <td style="white-space:normal;">{{ $record->button_text }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Button URL</th>
                            <td style="white-space:normal;">@if ($record->button_url)
                                <a href="{{ web_link($record->button_url) }}" target="_blank" rel="noopener noreferrer">{{ $record->button_url }}</a>
                            @endif</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Placement</th>
                            <td style="white-space:normal;"><span class="badge bg-secondary">{{ $record->placement->name ?? '' }}</span></td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Starts At</th>
                            <td style="white-space:normal;">{{ optional($record->starts_at)->format('d M Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Ends At</th>
                            <td style="white-space:normal;">{{ optional($record->ends_at)->format('d M Y H:i') }}</td>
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
