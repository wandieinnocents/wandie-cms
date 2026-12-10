@extends('backend.layouts_backend.master2')

@section('title')
    Team Member Details
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Team Member Details</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @can('team-member-edit')
                <a href="{{ route('cms.team_members.edit', $record->id) }}" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="edit"></i>
                    Edit
                </a>
            @endcan
            @can('team-member-list')
                <a href="{{ route('cms.team_members.index') }}" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="eye"></i>
                    All Team Members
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
                            <th style="width:30%;">Position</th>
                            <td style="white-space:normal;">{{ $record->position }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Category</th>
                            <td style="white-space:normal;">{{ $record->category->name ?? '' }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Department</th>
                            <td style="white-space:normal;">{{ $record->department->name ?? '' }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Staff Position</th>
                            <td style="white-space:normal;">{{ $record->staffPosition->name ?? '' }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Bio</th>
                            <td style="white-space:normal;">{!! nl2br(e($record->bio)) !!}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Photo</th>
                            <td style="white-space:normal;">@if ($record->photo)
                <img src="{{ $record->photo }}" alt="" style="max-height:160px;max-width:100%;object-fit:cover;border-radius:4px;">
            @endif</td>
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
                            <th style="width:30%;">Social Links</th>
                            <td style="white-space:normal;">@foreach (($record->social_links ?? []) as $network => $url)
                                <div>{{ ucfirst($network) }}: <a href="{{ web_link($url) }}" target="_blank" rel="noopener noreferrer">{{ $url }}</a></div>
                            @endforeach</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Leadership</th>
                            <td style="white-space:normal;"><span class="badge {{ $record->is_leadership ? 'bg-success' : 'bg-secondary' }}">{{ $record->is_leadership ? 'Yes' : 'No' }}</span></td>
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
