@extends('backend.layouts_backend.master2')

@section('title')
    SEO Details
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">SEO Details</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @can('seo-edit')
                <a href="{{ route('cms.seo.edit', $record->id) }}" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="edit"></i>
                    Edit
                </a>
            @endcan
            @can('seo-list')
                <a href="{{ route('cms.seo.index') }}" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="eye"></i>
                    All SEO Records
                </a>
            @endcan
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <tbody>
                        <tr><th style="width:30%;">Content</th><td style="white-space:normal;">{{ $record->targetLabel() }}</td></tr>
                        <tr><th>Meta Title</th><td style="white-space:normal;">{{ $record->meta_title }}</td></tr>
                        <tr><th>Meta Description</th><td style="white-space:normal;">{{ $record->meta_description }}</td></tr>
                        <tr><th>Meta Keywords</th><td style="white-space:normal;">{{ $record->meta_keywords }}</td></tr>
                        <tr><th>Canonical URL</th><td style="white-space:normal;">@if ($record->canonical_url)<a href="{{ web_link($record->canonical_url) }}" target="_blank" rel="noopener noreferrer">{{ $record->canonical_url }}</a>@endif</td></tr>
                        <tr><th>Indexing</th><td>{{ $record->robots ? str_replace('-', ', ', $record->robots) : 'Default' }}</td></tr>
                        <tr><th>Social Share Image</th><td>@if ($record->og_image)<img src="{{ $record->og_image }}" alt="" style="max-height:160px;max-width:100%;">@endif</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
