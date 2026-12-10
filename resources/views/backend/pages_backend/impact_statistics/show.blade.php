@extends('backend.layouts_backend.master2')

@section('title')
    Impact Statistic Details
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Impact Statistic Details</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @can('impact-statistic-edit')
                <a href="{{ route('cms.impact_statistics.edit', $record->id) }}" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="edit"></i>
                    Edit
                </a>
            @endcan
            @can('impact-statistic-list')
                <a href="{{ route('cms.impact_statistics.index') }}" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="eye"></i>
                    All Impact Statistics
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
                            <th style="width:30%;">Label</th>
                            <td style="white-space:normal;">{{ $record->label }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Value</th>
                            <td style="white-space:normal;">{{ $record->value }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Suffix</th>
                            <td style="white-space:normal;">{{ $record->suffix }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Icon</th>
                            <td style="white-space:normal;">@include('partials.cms.icon_preview', ['name' => $record->icon])</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Description</th>
                            <td style="white-space:normal;">{!! nl2br(e($record->description)) !!}</td>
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
