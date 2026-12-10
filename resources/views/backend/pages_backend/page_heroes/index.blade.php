@extends('backend.layouts_backend.master2')

@section('title')
    Hero Sections
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-1 mb-md-0">Hero Sections</h4>
            <p class="text-muted mb-0">The banner at the top of each website page</p>
        </div>
    </div>

    @include('partials.cms.alerts')

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Page</th>
                            <th>Title</th>
                            <th>Image</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pages as $key => $label)
                            @php $hero = $heroes[$key] ?? null; @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><strong>{{ $label }}</strong></td>
                                <td style="white-space:normal;">{{ $hero->title ?? '' }}@if ($hero && $hero->subtitle)<br><small class="text-muted">{{ \Illuminate\Support\Str::limit($hero->subtitle, 80) }}</small>@endif</td>
                                <td>@if ($hero && $hero->image)<img src="{{ $hero->image }}" alt="" style="height:40px;width:70px;object-fit:cover;border-radius:4px;">@endif</td>
                                <td>
                                    @if (! $hero)
                                        <span class="badge bg-light text-dark">Not set</span>
                                    @else
                                        <span class="badge {{ $hero->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $hero->is_active ? 'Active' : 'Inactive' }}</span>
                                    @endif
                                </td>
                                <td>
                                    @can('page-hero-edit')
                                    <a href="{{ route('cms.page_heroes.index', ['for' => $key]) }}" class="btn btn-primary btn-icon" title="Edit" aria-label="Edit {{ $label }} hero">
                                        <i class="btn-icon-prepend" data-feather="edit"></i>
                                    </a>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
