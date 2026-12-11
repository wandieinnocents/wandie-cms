@extends('platform.layout')

@section('title', ($row ? 'Edit ' : 'Add ').strtolower($config['singular']))

@section('content')
    <div class="pf-page-head">
        <div>
            <div class="pf-eyebrow">Geography · {{ $config['label'] }}</div>
            <h1>{{ $row ? 'Edit' : 'Add' }} {{ strtolower($config['singular']) }}</h1>
        </div>
    </div>

    @include('platform.geography._tabs')

    <div class="card pf-card">
        <div class="card-body">
            <form method="POST" action="{{ $row ? route('platform.geography.update', [$type, $row->id]) : route('platform.geography.store', $type) }}">
                @csrf
                @if ($row)
                    @method('PUT')
                @endif

                <div class="row g-3">
                    @if ($config['parent'])
                        @php($parentColumn = $config['parent']['column'])
                        @php($current = old($parentColumn, $row->{$parentColumn} ?? $selectedParent))
                        <div class="col-md-6">
                            <label class="form-label" for="{{ $parentColumn }}">{{ $types[$config['parent']['type']]['singular'] }}</label>
                            <select id="{{ $parentColumn }}" name="{{ $parentColumn }}" class="form-select" required>
                                <option value="">Choose…</option>
                                @foreach ($parentOptions as $id => $name)
                                    <option value="{{ $id }}" @selected((string) $current === (string) $id)>{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="col-md-6">
                        <label class="form-label" for="{{ $config['name'] }}">Name</label>
                        <input id="{{ $config['name'] }}" name="{{ $config['name'] }}" value="{{ old($config['name'], $row->{$config['name']} ?? '') }}" class="form-control" required maxlength="190">
                    </div>

                    @foreach ($config['extra'] as $column => $label)
                        <div class="col-md-3">
                            <label class="form-label" for="{{ $column }}">{{ $label }}</label>
                            <input id="{{ $column }}" name="{{ $column }}" value="{{ old($column, $row->{$column} ?? '') }}" class="form-control" required maxlength="20">
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button class="btn btn-pf"><i data-feather="save"></i> Save</button>
                    <a href="{{ route('platform.geography.index', $type) }}" class="btn btn-link">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
