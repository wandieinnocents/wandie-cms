@extends('backend.layouts_backend.master2')

@section('title')
    FAQ Details
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">FAQ Details</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @can('faq-edit')
                <a href="{{ route('cms.faqs.edit', $record->id) }}" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="edit"></i>
                    Edit
                </a>
            @endcan
            @can('faq-list')
                <a href="{{ route('cms.faqs.index') }}" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="eye"></i>
                    All FAQs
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
                            <th style="width:30%;">Question</th>
                            <td style="white-space:normal;">{{ $record->question }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Category</th>
                            <td style="white-space:normal;">{{ $record->category->name ?? '' }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Answer</th>
                            <td style="white-space:normal;">{!! nl2br(e($record->answer)) !!}</td>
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
