@extends('platform.layout')

@section('title', 'Geography')
@section('subtitle', $config['label'])

@section('content')
    <div class="pf-page-head">
        <div>
            <h1>Geography</h1>
            <p>Shared by every client site. Changes apply to all sites immediately.</p>
        </div>
        <a href="{{ route('platform.geography.create', ['type' => $type] + ($parentRecord ? ['parent' => $parentRecord->id] : [])) }}" class="btn btn-pf"><i data-feather="plus"></i> Add {{ strtolower($config['singular']) }}</a>
    </div>

    @include('platform.geography._tabs')

    <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
        <form method="GET" class="pf-search">
            @if ($parentRecord)
                <input type="hidden" name="parent" value="{{ $parentRecord->id }}">
            @endif
            <i data-feather="search"></i>
            <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search {{ strtolower($config['label']) }}">
        </form>
        @if ($parentRecord)
            @php($parentConfig = $types[$config['parent']['type']])
            <span class="pf-chip">
                {{ $parentConfig['singular'] }}: {{ $parentRecord->{$parentConfig['name']} }}
                <a href="{{ route('platform.geography.index', $type) }}" class="ms-1 text-decoration-none" aria-label="Clear filter">&times;</a>
            </span>
        @endif
    </div>

    <div class="card pf-card">
        <div class="table-responsive">
            <table class="table pf-table">
                <thead>
                <tr>
                    <th style="width:5rem">Id</th>
                    <th>Name</th>
                    @foreach ($config['extra'] as $label)
                        <th>{{ $label }}</th>
                    @endforeach
                    @if ($config['parent'])
                        <th>{{ $types[$config['parent']['type']]['singular'] }}</th>
                    @endif
                    <th class="text-end">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($rows as $row)
                    <tr>
                        <td class="text-muted">{{ $row->id }}</td>
                        <td>{{ $row->{$config['name']} }}</td>
                        @foreach (array_keys($config['extra']) as $column)
                            <td>{{ $row->{$column} }}</td>
                        @endforeach
                        @if ($config['parent'])
                            <td>{{ $parentNames[$row->{$config['parent']['column']}] ?? '—' }}</td>
                        @endif
                        <td class="text-end text-nowrap">
                            @if ($config['child'])
                                <a href="{{ route('platform.geography.index', [$config['child'], 'parent' => $row->id]) }}" class="btn btn-sm btn-outline-secondary">{{ $types[$config['child']]['label'] }}</a>
                            @endif
                            <a href="{{ route('platform.geography.edit', [$type, $row->id]) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <form method="POST" action="{{ route('platform.geography.destroy', [$type, $row->id]) }}" class="d-inline"
                                  data-confirm="Delete this {{ strtolower($config['singular']) }}? Client records that use it will show it as missing.">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Nothing here yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($rows->hasPages())
        <div class="mt-3">{{ $rows->links() }}</div>
    @endif
@endsection
