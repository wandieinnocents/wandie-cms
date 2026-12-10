@extends('backend.layouts_backend.master2')

@section('title')
    Searched Purchases
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">{{ $searched_data_string ?? 'Searched Purchases' }}</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @if (Auth::user()->can('purchase-create'))
                <a href="{{ route('purchases.create') }}">
                    <button type="button" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                        Add Purchase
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

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <p class="text-muted">Found {{ $count_searched_purchases ?? 0 }} purchase(s)</p>
                    <div class="table-responsive">
                        <table id="dataTableExample" class="table">
                            <thead>
                                <tr>
                                    <th>#Id</th>
                                    <th>Purchase Date</th>
                                    <th>Branch</th>
                                    <th>Paid Amount</th>
                                    <th>Balance</th>
                                    <th>Payment Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($purchases as $key => $purchase)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ short_date($purchase->purchase_date ?? '') }}</td>
                                        <td>{{ $purchase->branch->branch_name ?? 'N/A' }}</td>
                                        <td>{{ number_format($purchase->paid_amount ?? 0, 2) }}</td>
                                        <td>{{ number_format($purchase->balance ?? 0, 2) }}</td>
                                        <td>
                                            @php
                                                $status = $purchase->payment_status ?? 0;
                                            @endphp
                                            @if ($status == 2)
                                                <span class="badge bg-success">Paid</span>
                                            @elseif ($status == 1)
                                                <span class="badge bg-warning">Partial</span>
                                            @else
                                                <span class="badge bg-danger">Unpaid</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center flex-wrap text-nowrap">
                                                @if (Auth::user()->can('purchase-view'))
                                                    <a href="{{ route('purchases.show', $purchase->id) }}">
                                                        <button type="button" class="btn btn-success btn-icon me-2 mb-2 mb-md-0">
                                                            <i class="btn-icon-prepend" data-feather="eye"></i>
                                                        </button>
                                                    </a>
                                                @endif
                                                @if (Auth::user()->can('purchase-edit'))
                                                    <a href="{{ route('purchases.edit', $purchase->id) }}">
                                                        <button type="button" class="btn btn-primary btn-icon me-2 mb-2 mb-md-0">
                                                            <i class="btn-icon-prepend" data-feather="edit"></i>
                                                        </button>
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="row justify-content-center mt-3">
                        <div class="col-md-8 d-flex justify-content-center">
                            {{ $purchases->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('extra_scripts')
<script>
    $(document).ready(function() {
        $('#dataTableExample').DataTable({
            "order": [[0, "desc"]],
            "pageLength": 25
        });
    });
</script>
@endsection
