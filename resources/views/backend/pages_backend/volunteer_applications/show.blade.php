@extends('backend.layouts_backend.master2')

@section('title')
    Volunteer Application Details
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Volunteer Application Details</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @can('volunteer-application-edit')
                <a href="{{ route('cms.volunteer_applications.edit', $record->id) }}" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="edit"></i>
                    Edit
                </a>
            @endcan
            @can('volunteer-application-list')
                <a href="{{ route('cms.volunteer_applications.index') }}" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="eye"></i>
                    All Volunteer Applications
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
                            <th style="width:30%;">Full Name</th>
                            <td style="white-space:normal;">{{ $record->full_name }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Email</th>
                            <td style="white-space:normal;">{{ $record->email }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Phone</th>
                            <td style="white-space:normal;">{{ $record->phone }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Location</th>
                            <td style="white-space:normal;">{{ $record->location }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Skills</th>
                            <td style="white-space:normal;">{!! nl2br(e($record->skills)) !!}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Availability</th>
                            <td style="white-space:normal;">{{ $record->availability }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Area Of Interest</th>
                            <td style="white-space:normal;">{{ $record->area_of_interest }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Motivation</th>
                            <td style="white-space:normal;">{!! nl2br(e($record->motivation)) !!}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">CV</th>
                            <td style="white-space:normal;">@if ($record->cv_file)
                                <a href="{{ route('cms.volunteer_applications.cv', $record->id) }}">Download</a>
                            @endif</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Status</th>
                            <td style="white-space:normal;"><span class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', (string) $record->status)) }}</span></td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Notes</th>
                            <td style="white-space:normal;">{!! nl2br(e($record->notes)) !!}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    
@endsection
