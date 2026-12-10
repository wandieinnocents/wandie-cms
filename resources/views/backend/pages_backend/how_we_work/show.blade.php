@extends('backend.layouts_backend.master2')

@section('title')
    How We Work Step
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">How We Work Step</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @can('how-we-work-edit')
                <a href="{{ route('cms.how_we_work.edit', $record->id) }}" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="edit"></i> Edit
                </a>
            @endcan
            @can('how-we-work-list')
                <a href="{{ route('cms.how_we_work.index') }}" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="eye"></i> All Steps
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
                        <tr><th style="width:30%;">Title</th><td style="white-space:normal;">{{ $record->title }}</td></tr>
                        <tr><th>Subtitle</th><td style="white-space:normal;">{!! nl2br(e($record->subtitle)) !!}</td></tr>
                        <tr><th>Icon</th><td>@include('partials.cms.icon_preview', ['name' => $record->icon])</td></tr>
                        <tr><th>Image</th><td>@if ($record->image)<img src="{{ $record->image }}" alt="" style="max-height:160px;max-width:100%;border-radius:4px;">@endif</td></tr>
                        <tr><th>Display Order</th><td>{{ $record->sort_order }}</td></tr>
                        <tr><th>Status</th><td><span class="badge {{ $record->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $record->is_active ? 'Active' : 'Inactive' }}</span></td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
