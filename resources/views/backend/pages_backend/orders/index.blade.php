@extends('backend.layouts_backend.master2')

@section('title')
    Orders
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-1 mb-md-0">Orders</h4>
            <p class="text-muted mb-0">Orders placed through the website checkout</p>
        </div>
    </div>

    @include('partials.cms.alerts')

    {{-- Status tabs with counts --}}
    <ul class="nav nav-pills mb-3 flex-wrap gap-1">
        <li class="nav-item"><a class="nav-link {{ $status === '' ? 'active' : '' }}" href="{{ route('orders.index', array_filter(['q' => $search])) }}">All <span class="badge bg-light text-dark ms-1">{{ $counts->sum() }}</span></a></li>
        @foreach (\App\Models\Order::STATUSES as $key => $label)
            <li class="nav-item"><a class="nav-link {{ $status === $key ? 'active' : '' }}" href="{{ route('orders.index', array_filter(['status' => $key, 'q' => $search])) }}">{{ $label }} <span class="badge bg-light text-dark ms-1">{{ $counts[$key] ?? 0 }}</span></a></li>
        @endforeach
    </ul>

    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('orders.index') }}" class="row mb-3">
                <input type="hidden" name="status" value="{{ $status }}">
                <div class="col-md-8 mb-2">
                    <input type="search" name="q" value="{{ $search }}" placeholder="Search by order number, customer, phone or email" aria-label="Search" class="form-control">
                </div>
                <div class="col-md-2 mb-2"><button type="submit" class="btn btn-primary w-100">Search</button></div>
                <div class="col-md-2 mb-2"><a href="{{ route('orders.index') }}" class="btn btn-secondary w-100">Clear</a></div>
            </form>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Order</th>
                            <th>Customer</th>
                            <th>Items</th>
                            <th>Delivery</th>
                            <th>Payment</th>
                            <th class="text-end">Total (UGX)</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($records as $order)
                            <tr>
                                <td>{{ $records->firstItem() + $loop->index }}</td>
                                <td><strong>{{ $order->order_number }}</strong><br><small class="text-muted">{{ $order->created_at->format('d M Y, H:i') }}</small></td>
                                <td style="white-space:normal;">{{ $order->customer_name }}<br><small class="text-muted">{{ $order->phone }}</small></td>
                                <td>{{ $order->items_count }}</td>
                                <td>{{ $order->delivery_method === 'pickup' ? 'Pickup' : 'Delivery' }}@if ($order->city)<br><small class="text-muted">{{ $order->city }}</small>@endif</td>
                                <td>{{ $order->payment_label }}<br><span class="badge {{ $order->payment_status_badge }}">{{ $order->payment_status_label }}</span></td>
                                <td class="text-end fw-semibold">{{ number_format($order->total) }}</td>
                                <td><span class="badge {{ \App\Models\Order::STATUS_BADGES[$order->status] ?? 'bg-secondary' }}">{{ $order->status_label }}</span></td>
                                <td>
                                    <div class="d-flex align-items-center flex-wrap text-nowrap">
                                        @can('order-show')
                                            <a href="{{ route('orders.show', $order) }}" class="btn btn-success btn-icon me-2 mb-2 mb-md-0" title="View order" aria-label="View order"><i class="btn-icon-prepend" data-feather="eye"></i></a>
                                        @endcan
                                        @can('order-delete')
                                            <form action="{{ route('orders.destroy', $order) }}" method="POST" class="js-swal-confirm">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-icon mb-2 mb-md-0" title="Move to trash" aria-label="Move to trash"><i class="btn-icon-prepend" data-feather="trash-2"></i></button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="text-center text-muted py-4">No orders{{ $status || $search ? ' match this search' : ' yet' }}.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $records->links() }}</div>
        </div>
    </div>
@endsection
