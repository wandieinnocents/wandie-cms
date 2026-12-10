@extends('backend.layouts_backend.master2')

@section('title')
    Testimonial Details
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Testimonial Details</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @can('testimonial-edit')
                <a href="{{ route('cms.testimonials.edit', $record->id) }}" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="edit"></i>
                    Edit
                </a>
            @endcan
            @can('testimonial-list')
                <a href="{{ route('cms.testimonials.index') }}" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="eye"></i>
                    All Testimonials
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
                            <th style="width:30%;">Author Name</th>
                            <td style="white-space:normal;">{{ $record->author_name }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Author Title</th>
                            <td style="white-space:normal;">{{ $record->author_title }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Organization</th>
                            <td style="white-space:normal;">{{ $record->organization }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Quote</th>
                            <td style="white-space:normal;">{!! nl2br(e($record->quote)) !!}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Photo</th>
                            <td style="white-space:normal;">@if ($record->photo)
                <img src="{{ $record->photo }}" alt="" style="max-height:160px;max-width:100%;object-fit:cover;border-radius:4px;">
            @endif</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Rating</th>
                            <td style="white-space:normal;">{{ $record->rating }}</td>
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
