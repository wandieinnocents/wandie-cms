@extends('backend.layouts_backend.master2')

@section('title')
    Order {{ $order->order_number }}
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-1 mb-md-0">Order {{ $order->order_number }}</h4>
            <p class="text-muted mb-0">Placed {{ $order->created_at->format('d M Y, H:i') }} · <span class="badge {{ \App\Models\Order::STATUS_BADGES[$order->status] ?? 'bg-secondary' }}">{{ $order->status_label }}</span></p>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            <button type="button" class="btn btn-outline-secondary btn-icon-text me-2 mb-2 mb-md-0" onclick="window.print()">
                <i class="btn-icon-prepend" data-feather="printer"></i> Print
            </button>
            @can('order-list')
                <a href="{{ route('orders.index') }}" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="list"></i> All Orders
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
                    <h6 class="card-title">Items</h6>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr><th>Product</th><th>Unit</th><th class="text-end">Price</th><th class="text-end">Qty</th><th class="text-end">Total</th></tr>
                            </thead>
                            <tbody>
                                @foreach ($order->items as $item)
                                    <tr>
                                        <td style="white-space:normal;">
                                            <strong>{{ $item->product_name }}</strong>
                                            @if ($item->product_code)<br><small class="text-muted">{{ $item->product_code }}</small>@endif
                                            @if ($item->product && auth()->user()->can('product-edit'))
                                                <br><a href="{{ route('products.edit', $item->product_id) }}" class="small">Open product</a>
                                            @endif
                                        </td>
                                        <td>{{ $item->unit }}</td>
                                        <td class="text-end">
                                            {{ number_format($item->unit_price) }}
                                            @if ($item->original_price > $item->unit_price)<br><small class="text-muted text-decoration-line-through">{{ number_format($item->original_price) }}</small>@endif
                                        </td>
                                        <td class="text-end">{{ number_format($item->quantity) }}</td>
                                        <td class="text-end">{{ number_format($item->line_total) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr><th colspan="4" class="text-end">Subtotal</th><td class="text-end">{{ number_format($order->subtotal) }}</td></tr>
                                @if ($order->delivery_fee)
                                    <tr><th colspan="4" class="text-end">Delivery</th><td class="text-end">{{ number_format($order->delivery_fee) }}</td></tr>
                                @endif
                                <tr><th colspan="4" class="text-end">Total (UGX)</th><td class="text-end fw-bold">{{ number_format($order->total) }}</td></tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            @if ($order->notes)
                <div class="card mb-3">
                    <div class="card-body">
                        <h6 class="card-title">Customer's notes</h6>
                        <p class="mb-0">{!! nl2br(e($order->notes)) !!}</p>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-body">
                    <h6 class="card-title">Customer</h6>
                    <p class="mb-1"><strong>{{ $order->customer_name }}</strong>@if ($order->company)<br>{{ $order->company }}@endif</p>
                    <p class="mb-1"><a href="tel:{{ preg_replace('/\s+/', '', $order->phone) }}">{{ $order->phone }}</a></p>
                    @if ($order->email)<p class="mb-0"><a href="mailto:{{ $order->email }}">{{ $order->email }}</a></p>@endif
                </div>
            </div>
            <div class="card mb-3">
                <div class="card-body">
                    <h6 class="card-title">Delivery and payment</h6>
                    <p class="mb-1">{{ $order->delivery_method === 'pickup' ? 'Pickup at our yard' : 'Delivery to site' }}</p>
                    @if ($order->delivery_method !== 'pickup')
                        <p class="mb-1 text-muted">{{ $order->address }}@if ($order->city), {{ $order->city }}@endif</p>
                    @endif
                    <p class="mb-1">Payment: {{ $order->payment_label }} <span class="badge {{ $order->payment_status_badge }}">{{ $order->payment_status_label }}</span></p>
                    @if ($order->paid_at)<p class="mb-1 text-muted small">Paid {{ $order->paid_at->format('d M Y, H:i') }}</p>@endif
                    @if ($order->payment_reference)<p class="mb-1 text-muted small">Reference: <code>{{ $order->payment_reference }}</code></p>@endif
                    @foreach (['method' => 'Paid with', 'confirmation_code' => 'Confirmation code', 'account' => 'Account', 'status' => 'Provider status', 'message' => 'Message'] as $key => $label)
                        @if (! empty($order->payment_details[$key]))<p class="mb-1 text-muted small">{{ $label }}: {{ $order->payment_details[$key] }}</p>@endif
                    @endforeach
                </div>
            </div>

            @can('order-edit')
                <div class="card mb-3">
                    <div class="card-body">
                        <h6 class="card-title">Update order</h6>
                        <form action="{{ route('orders.update', $order) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select name="status" id="status" class="form-select">
                                    @foreach (\App\Models\Order::STATUSES as $key => $label)
                                        <option value="{{ $key }}" @selected($order->status === $key)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="admin_notes" class="form-label">Internal notes</label>
                                <textarea name="admin_notes" id="admin_notes" rows="4" class="form-control" placeholder="Only staff see these notes">{{ old('admin_notes', $order->admin_notes) }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Save</button>
                        </form>
                        @if ($order->updatedBy)
                            <p class="small text-muted mt-2 mb-0">Last updated by {{ trim($order->updatedBy->first_name.' '.$order->updatedBy->last_name) }}, {{ $order->updated_at->diffForHumans() }}</p>
                        @endif
                    </div>
                </div>
            @endcan
        </div>
    </div>
@endsection
