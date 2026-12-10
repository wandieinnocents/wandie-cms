@extends('backend.layouts_backend.master2')

@section('title')
    Discount Category Details
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Discount Category Details</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @can('discount-category-edit')
                <a href="{{ route('discount_categories.edit', $record->id) }}" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="edit"></i>
                    Edit
                </a>
            @endcan
            @can('discount-category-list')
                <a href="{{ route('discount_categories.index') }}" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="eye"></i>
                    All Discount Categories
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
                            <th style="width:30%;">Slug</th>
                            <td style="white-space:normal;">{{ $record->slug }}</td>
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
