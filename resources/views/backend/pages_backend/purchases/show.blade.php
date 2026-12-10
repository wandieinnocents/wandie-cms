@extends('backend.layouts_backend.master2')

@section('title')
    Purchase Details
@endsection

@section('extra_styles')
<style>
    .summary-card {
        transition: transform 0.2s;
    }
    .summary-card:hover {
        transform: translateY(-5px);
    }
    .info-section {
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        border-radius: 10px;
        padding: 20px;
    }
    .payment-badge {
        font-size: 0.9rem;
        padding: 8px 16px;
    }
</style>
@endsection

@section('content')
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Purchase Details</h4>
            <p class="text-muted mb-0">Reference: <strong>{{ $purchase->purchase_reference ?? 'N/A' }}</strong></p>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @if (Auth::user()->can('purchase-edit'))
                <a href="{{ route('purchases.edit', $purchase->id) }}">
                    <button type="button" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="edit"></i>
                        Edit Purchase
                    </button>
                </a>
            @endif
            <a href="{{ route('purchases.index') }}">
                <button type="button" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="eye"></i>
                    View All Purchases
                </button>
            </a>

            @include('backend.pages_backend.menu.partials.purchases_navigation')
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100 summary-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body">
                    <p class="text-white-50 text-uppercase small mb-1 fw-bold">Final Total</p>
                    <h4 class="text-white mb-0 fw-bold">{{ number_format($purchase->purchase_final_total ?? 0, 2) }} UGX</h4>
                    <p class="small text-white-50 mb-0 mt-2">Total: {{ number_format($purchase->purchase_total_amount ?? 0, 2) }} UGX</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100 summary-card" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                <div class="card-body">
                    <p class="text-white-50 text-uppercase small mb-1 fw-bold">Paid Amount</p>
                    <h4 class="text-white mb-0 fw-bold">{{ number_format($purchase->paid_amount ?? 0, 2) }} UGX</h4>
                    <p class="small text-white-50 mb-0 mt-2">
                        @if(isset($installments) && $installments->count() > 0)
                            {{ $installments->count() }} installment(s)
                        @else
                            Initial payment
                        @endif
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100 summary-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <div class="card-body">
                    <p class="text-white-50 text-uppercase small mb-1 fw-bold">Balance</p>
                    <h4 class="text-white mb-0 fw-bold">{{ number_format($purchase->balance ?? 0, 2) }} UGX</h4>
                    <p class="small text-white-50 mb-0 mt-2">
                        @php
                            $status = $purchase->payment_status ?? 0;
                        @endphp
                        @if ($status == 2)
                            Fully Paid
                        @elseif ($status == 1)
                            Partial Payment
                        @else
                            Unpaid
                        @endif
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100 summary-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <div class="card-body">
                    <p class="text-white-50 text-uppercase small mb-1 fw-bold">Payment Status</p>
                    <div class="mb-2">
                        @php
                            $status = $purchase->payment_status ?? 0;
                        @endphp
                        @if ($status == 2)
                            <span class="badge bg-white text-success payment-badge">Paid</span>
                        @elseif ($status == 1)
                            <span class="badge bg-white text-warning payment-badge">Partial</span>
                        @else
                            <span class="badge bg-white text-danger payment-badge">Unpaid</span>
                        @endif
                    </div>
                    <p class="small text-white-50 mb-0">
                        @if($purchase->purchase_final_total > 0)
                            {{ number_format((($purchase->paid_amount ?? 0) / $purchase->purchase_final_total) * 100, 1) }}% Paid
                        @else
                            0% Paid
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Content --}}
    <div class="row g-3 mb-4">
        {{-- Purchase Information --}}
        <div class="col-lg-7">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i data-feather="shopping-cart" class="me-2"></i>Purchase Information</h5>
                    <span class="badge bg-light text-dark">
                        @if ($purchase->purchase_status == 0)
                            Ordered
                        @elseif ($purchase->purchase_status == 1)
                            Received
                        @else
                            Cancelled
                        @endif
                    </span>
                </div>
                <div class="card-body info-section">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="bg-white rounded p-3 h-100 shadow-sm">
                                <p class="text-muted mb-1 small fw-bold">Purchase Reference</p>
                                <h5 class="mb-3 fw-bold text-primary">{{ $purchase->purchase_reference ?? 'N/A' }}</h5>
                                <hr class="my-3">
                                <p class="text-muted mb-1 small fw-bold">Purchase Date</p>
                                <p class="mb-3 fw-semibold">{{ short_date($purchase->purchase_date ?? '') }}</p>
                                <hr class="my-3">
                                <p class="text-muted mb-1 small fw-bold">Supplier</p>
                                <p class="mb-0 fw-semibold">
                                    {{ $purchase->supplier->supplier_name ?? 'N/A' }}
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="bg-white rounded p-3 h-100 shadow-sm">
                                <p class="text-muted mb-1 small fw-bold">Branch</p>
                                <p class="mb-3 fw-semibold">{{ $purchase->branch->branch_name ?? 'N/A' }}</p>
                                <hr class="my-3">
                                <p class="text-muted mb-1 small fw-bold">Purchase Status</p>
                                <div class="mb-3">
                                    @if ($purchase->purchase_status == 0)
                                        <span class="badge bg-info px-3 py-2">Ordered</span>
                                    @elseif ($purchase->purchase_status == 1)
                                        <span class="badge bg-success px-3 py-2">Received</span>
                                    @else
                                        <span class="badge bg-danger px-3 py-2">Cancelled</span>
                                    @endif
                                </div>
                                <hr class="my-3">
                                <p class="text-muted mb-1 small fw-bold">Created By</p>
                                <p class="mb-0 fw-semibold">
                                    @if($purchase->createdBy)
                                        {{ $purchase->createdBy->first_name ?? '' }} {{ $purchase->createdBy->last_name ?? '' }}
                                    @else
                                        N/A
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Payment Details --}}
        <div class="col-lg-5">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i data-feather="dollar-sign" class="me-2"></i>Payment Details</h5>
                </div>
                <div class="card-body info-section">
                    <div class="bg-white rounded p-3 shadow-sm">
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted small fw-bold">Total Amount</span>
                            <strong class="text-dark">{{ number_format($purchase->purchase_total_amount ?? 0, 2) }} UGX</strong>
                        </div>
                        <hr class="my-3">
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted small fw-bold">
                                Discount
                                @if($purchase->discount_type == 'percentage')
                                    <span class="badge bg-info ms-2">{{ $purchase->purchase_discount ?? 0 }}%</span>
                                @else
                                    <span class="badge bg-secondary ms-2">Fixed</span>
                                @endif
                            </span>
                            <strong class="text-danger">- {{ number_format($purchase->purchase_discount ?? 0, 2) }} UGX</strong>
                        </div>
                        <hr class="my-3">
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted small fw-bold">Final Total</span>
                            <strong class="text-primary fw-bold fs-5">{{ number_format($purchase->purchase_final_total ?? 0, 2) }} UGX</strong>
                        </div>
                        <hr class="my-3">
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted small fw-bold">Paid Amount</span>
                            <strong class="text-success fw-bold">{{ number_format($purchase->paid_amount ?? 0, 2) }} UGX</strong>
                        </div>
                        <hr class="my-3">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted small fw-bold">Balance</span>
                            <strong class="{{ $purchase->balance > 0 ? 'text-danger' : 'text-success' }} fw-bold fs-6">
                                {{ number_format($purchase->balance ?? 0, 2) }} UGX
                            </strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Installment Payments --}}
    @if (isset($installments) && $installments->count() > 0)
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i data-feather="credit-card" class="me-2"></i>Installment Payment History</h5>
                <span class="badge bg-light text-dark">{{ $installments->count() }} payment(s) | Total: {{ number_format($installments->sum('installment_amount'), 2) }} UGX</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Payment Date</th>
                                <th class="text-end">Amount (UGX)</th>
                                <th>Recorded By</th>
                                <th>Recorded At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($installments as $index => $installment)
                                <tr>
                                    <td><strong>{{ $index + 1 }}</strong></td>
                                    <td>
                                        <i data-feather="calendar" class="me-1" style="width: 14px; height: 14px;"></i>
                                        {{ short_date($installment->installment_date) }}
                                    </td>
                                    <td class="text-end">
                                        <strong class="text-success">{{ number_format($installment->installment_amount, 2) }}</strong>
                                    </td>
                                    <td>
                                        @if($installment->createdBy)
                                            <i data-feather="user" class="me-1" style="width: 14px; height: 14px;"></i>
                                            {{ $installment->createdBy->first_name ?? '' }} {{ $installment->createdBy->last_name ?? '' }}
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            <i data-feather="clock" class="me-1" style="width: 12px; height: 12px;"></i>
                                            {{ $installment->created_at->format('Y-m-d H:i') }}
                                        </small>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="2" class="text-end">Total Installments:</th>
                                <th class="text-end text-success">{{ number_format($installments->sum('installment_amount'), 2) }} UGX</th>
                                <th colspan="2"></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    @endif

    {{-- Products List --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i data-feather="package" class="me-2"></i>Items Purchased</h5>
            <span class="badge bg-light text-dark">{{ count($products) }} item(s)</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Item</th>
                            <th class="text-end">Price (UGX)</th>
                            <th class="text-center">Quantity</th>
                            <th class="text-end">Subtotal (UGX)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $index => $product)
                            <tr>
                                <td><strong>{{ $index + 1 }}</strong></td>
                                <td>
                                    @php
                                        $productModel = \App\Models\Product::find($product['product_id']);
                                    @endphp
                                    <div class="fw-semibold">{{ $productModel->product_name ?? 'N/A' }}</div>
                                    @if(isset($product['variant_id']) && $product['variant_id'])
                                        @php
                                            $variant = \App\Models\ProductVariant::with('size', 'color')->find($product['variant_id']);
                                        @endphp
                                        @if($variant)
                                            <small class="text-muted">
                                                @if($variant->size)
                                                    <span class="badge bg-info me-1">Size: {{ $variant->size->size_name }}</span>
                                                @endif
                                                @if($variant->color)
                                                    <span class="badge bg-secondary">Color: {{ $variant->color->color_name }}</span>
                                                @endif
                                            </small>
                                        @endif
                                    @endif
                                </td>
                                <td class="text-end">{{ number_format($product['price'] ?? 0, 2) }}</td>
                                <td class="text-center">
                                    <span class="badge bg-primary">{{ $product['quantity'] ?? 0 }}</span>
                                </td>
                                <td class="text-end">
                                    <strong>{{ number_format(($product['price'] ?? 0) * ($product['quantity'] ?? 0), 2) }}</strong>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <th colspan="4" class="text-end">Total Amount:</th>
                            <th class="text-end text-primary">{{ number_format($purchase->purchase_total_amount ?? 0, 2) }} UGX</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    {{-- Notes --}}
    @if ($purchase->notes)
        <div class="card shadow-sm border-0">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0"><i data-feather="file-text" class="me-2"></i>Notes</h5>
            </div>
            <div class="card-body">
                <p class="mb-0">{{ $purchase->notes }}</p>
            </div>
        </div>
    @endif
@endsection

@section('extra_scripts')
<script>
    // Initialize feather icons
    feather.replace();
</script>
@endsection
