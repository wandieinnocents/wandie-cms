@extends('backend.layouts_backend.master2')

@section('title')
    Call To Action Details
@endsection

@section('content')
    @php $keep = $for ? ['for' => $for] : []; @endphp
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Call To Action Details</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @can('call-to-action-edit')
                <a href="{{ route('cms.call_to_actions.edit', [$record->id] + $keep) }}" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="edit"></i>
                    Edit
                </a>
            @endcan
            @can('call-to-action-list')
                <a href="{{ route('cms.call_to_actions.index', $keep) }}" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="eye"></i>
                    All Calls To Action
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
                        <tr><th style="width:30%;">Page</th><td><span class="badge bg-secondary">{{ $record->page_label }}</span></td></tr>
                        <tr><th>Title</th><td style="white-space:normal;">{{ $record->title }}</td></tr>
                        <tr><th>Subtitle</th><td style="white-space:normal;">{{ $record->subtitle }}</td></tr>
                        <tr><th>Description</th><td style="white-space:normal;">{!! nl2br(e($record->description)) !!}</td></tr>
                        @foreach ([1, 2] as $n)
                            <tr>
                                <th>Button {{ $n }}</th>
                                <td style="white-space:normal;">
                                    @if ($record->{'button'.$n.'_text'})
                                        <strong>{{ $record->{'button'.$n.'_text'} }}</strong>
                                        <span class="text-muted">→ {{ $record->{'button'.$n.'_url'} }}</span>
                                        @if ($record->{'button'.$n.'_icon'})<span class="badge bg-light text-dark ms-1">icon: {{ $record->{'button'.$n.'_icon'} }}</span>@endif
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        <tr>
                            <th>Background Image</th>
                            <td>@if ($record->background_image)<img src="{{ $record->background_image }}" alt="" style="max-height:160px;max-width:100%;border-radius:4px;">@else<span class="text-muted">Default project photo</span>@endif</td>
                        </tr>
                        <tr><th>Display Order</th><td>{{ $record->sort_order }}</td></tr>
                        <tr><th>Status</th><td><span class="badge {{ $record->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $record->is_active ? 'Active' : 'Inactive' }}</span></td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
