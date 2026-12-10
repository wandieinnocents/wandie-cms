@extends('backend.layouts_backend.master2')

@section('title')
    Quotation {{ $quotation->quotation_number }}
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-1 mb-md-0">Quotation {{ $quotation->quotation_number }}</h4>
            <p class="text-muted mb-0">Requested {{ $quotation->created_at->format('d M Y, H:i') }} · <span class="badge {{ \App\Models\Quotation::STATUS_BADGES[$quotation->status] ?? 'bg-secondary' }}">{{ $quotation->status_label }}</span></p>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            <button type="button" class="btn btn-outline-secondary btn-icon-text me-2 mb-2 mb-md-0" onclick="window.print()">
                <i class="btn-icon-prepend" data-feather="printer"></i> Print
            </button>
            @can('quotation-list')
                <a href="{{ route('quotations.index') }}" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="list"></i> All Quotations
                </a>
            @endcan
        </div>
    </div>

    @include('partials.cms.alerts')
    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-body">
                    <h6 class="card-title">Request</h6>
                    <div class="table-responsive">
                        <table class="table">
                            <tbody>
                                <tr><th style="width:35%;">What they need a quote for</th><td style="white-space:normal;">{{ $quotation->request_type }}</td></tr>
                                <tr><th>Site location</th><td>{{ $quotation->location }}</td></tr>
                                <tr><th>Estimated budget</th><td>{{ $quotation->budget }}</td></tr>
                                <tr><th>Preferred start or delivery</th><td>{{ optional($quotation->preferred_date)->format('d M Y') }}</td></tr>
                                <tr><th>Valid until</th><td>{{ optional($quotation->valid_until)->format('d M Y') }}</td></tr>
                                <tr><th>Details</th><td style="white-space:normal;">{!! nl2br(e($quotation->details)) !!}</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-body">
                    <h6 class="card-title">Customer</h6>
                    <p class="mb-1"><strong>{{ $quotation->name }}</strong>@if ($quotation->company)<br>{{ $quotation->company }}@endif</p>
                    <p class="mb-1"><a href="tel:{{ preg_replace('/\s+/', '', $quotation->phone) }}">{{ $quotation->phone }}</a></p>
                    @if ($quotation->email)<p class="mb-0"><a href="mailto:{{ $quotation->email }}">{{ $quotation->email }}</a></p>@endif
                </div>
            </div>

            @can('quotation-edit')
                <div class="card mb-3">
                    <div class="card-body">
                        <h6 class="card-title">Update request</h6>
                        <form action="{{ route('quotations.update', $quotation) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select name="status" id="status" class="form-select">
                                    @foreach (\App\Models\Quotation::STATUSES as $key => $label)
                                        <option value="{{ $key }}" @selected($quotation->status === $key)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="admin_notes" class="form-label">Internal notes</label>
                                <textarea name="admin_notes" id="admin_notes" rows="4" class="form-control" placeholder="Only staff see these notes">{{ old('admin_notes', $quotation->admin_notes) }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Save</button>
                        </form>
                        @if ($quotation->updatedBy)
                            <p class="small text-muted mt-2 mb-0">Last updated by {{ trim($quotation->updatedBy->first_name.' '.$quotation->updatedBy->last_name) }}, {{ $quotation->updated_at->diffForHumans() }}</p>
                        @endif
                    </div>
                </div>
            @endcan
        </div>
    </div>
@endsection
