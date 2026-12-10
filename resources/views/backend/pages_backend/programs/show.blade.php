@extends('backend.layouts_backend.master2')

@section('title')
    Program Details
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Program Details</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @can('program-edit')
                <a href="{{ route('cms.programs.edit', $record->id) }}" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="edit"></i>
                    Edit
                </a>
            @endcan
            @can('program-list')
                <a href="{{ route('cms.programs.index') }}" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="eye"></i>
                    All Programs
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
                            <th style="width:30%;">Title</th>
                            <td style="white-space:normal;">{{ $record->title }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Program Sub Title</th>
                            <td style="white-space:normal;">{!! nl2br(e($record->subtitle)) !!}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Slug</th>
                            <td style="white-space:normal;">{{ $record->slug }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Category</th>
                            <td style="white-space:normal;">{{ $record->category->name ?? '' }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Program Summary</th>
                            <td style="white-space:normal;">{!! nl2br(e($record->summary)) !!}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Objective</th>
                            <td style="white-space:normal;">{!! nl2br(e($record->objective)) !!}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Areas of Focus</th>
                            <td style="white-space:normal;">
                                @forelse ($record->areasOfFocus as $area)
                                    @if ($loop->first)<ol class="mb-0 ps-3">@endif
                                    <li>{{ $area->title }}</li>
                                    @if ($loop->last)</ol>@endif
                                @empty
                                    <span class="text-muted">None added</span>
                                @endforelse
                            </td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Expected Outcomes</th>
                            <td style="white-space:normal;">
                                @forelse ($record->expectedOutcomes as $outcome)
                                    @if ($loop->first)<ol class="mb-0 ps-3">@endif
                                    <li>{{ $outcome->title }}</li>
                                    @if ($loop->last)</ol>@endif
                                @empty
                                    <span class="text-muted">None added</span>
                                @endforelse
                            </td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Program Description</th>
                            <td style="white-space:normal;">@if ($record->description)
                                @include('partials.cms.rich_text_preview', ['html' => $record->description])
                            @endif</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Image</th>
                            <td style="white-space:normal;">@if ($record->image)
                <img src="{{ $record->image }}" alt="" style="max-height:160px;max-width:100%;object-fit:cover;border-radius:4px;">
            @endif</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">Start Date</th>
                            <td style="white-space:normal;">{{ optional($record->start_date)->format('d M Y') }}</td>
                        </tr>
                        <tr>
                            <th style="width:30%;">End Date</th>
                            <td style="white-space:normal;">{{ optional($record->end_date)->format('d M Y') }}</td>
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
