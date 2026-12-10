@extends('backend.layouts_backend.master2')

@section('title')
    Area of Operation Details
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Area of Operation Details</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @can('area-of-operation-edit')
                <a href="{{ route('cms.areas_of_operation.edit', $record->id) }}" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="edit"></i>
                    Edit
                </a>
            @endcan
            @can('area-of-operation-list')
                <a href="{{ route('cms.areas_of_operation.index') }}" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="eye"></i>
                    All Areas of Operation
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
                            <th style="width:30%;">Country</th>
                            <td style="white-space:normal;">{{ $record->country->country_name ?? '' }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">District</th>
                            <td style="white-space:normal;">{{ $record->district->name ?? '' }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Description</th>
                            <td style="white-space:normal;">{!! nl2br(e($record->description)) !!}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Map URL</th>
                            <td style="white-space:normal;">@if ($record->map_url)
                                <a href="{{ web_link($record->map_url) }}" target="_blank" rel="noopener noreferrer">{{ $record->map_url }}</a>
                            @endif</td>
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
