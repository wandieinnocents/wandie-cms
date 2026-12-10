@extends('backend.layouts_backend.master2')

@section('title')
    Contact Inquiry Details
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Contact Inquiry Details</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @can('contact-inquiry-edit')
                <a href="{{ route('cms.contact_inquiries.edit', $record->id) }}" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="edit"></i>
                    Edit
                </a>
            @endcan
            @can('contact-inquiry-list')
                <a href="{{ route('cms.contact_inquiries.index') }}" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="eye"></i>
                    All Contact Inquiries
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
                            <th style="width:30%;">Email</th>
                            <td style="white-space:normal;">{{ $record->email }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Phone</th>
                            <td style="white-space:normal;">{{ $record->phone }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Subject</th>
                            <td style="white-space:normal;">{{ $record->subject }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Message</th>
                            <td style="white-space:normal;">{!! nl2br(e($record->message)) !!}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Status</th>
                            <td style="white-space:normal;"><span class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', (string) $record->status)) }}</span></td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Internal Notes</th>
                            <td style="white-space:normal;">{!! nl2br(e($record->internal_notes)) !!}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Replied At</th>
                            <td style="white-space:normal;">{{ optional($record->replied_at)->format('d M Y H:i') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    
@endsection
