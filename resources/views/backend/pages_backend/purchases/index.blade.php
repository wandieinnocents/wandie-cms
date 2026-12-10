@extends('backend.layouts_backend.master2')

@section('title')
    All Purchases
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">All Purchase Records</h4>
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

            @include('backend.pages_backend.menu.partials.purchases_navigation')
        </div>
    </div>
    {{-- end header --}}

    {{-- Payment Status Filters --}}
    <div class="row mb-3">
        <div class="col-md-12">
            <div class="btn-group" role="group">
                <a href="{{ route('purchases.index') }}" class="btn btn-outline-primary {{ !isset($payment_status) ? 'active' : '' }}">
                    All Purchases
                </a>
                <a href="{{ route('purchases.paid') }}" class="btn btn-outline-success {{ (isset($payment_status) && $payment_status == 'paid') ? 'active' : '' }}">
                    Paid
                </a>
                <a href="{{ route('purchases.partial') }}" class="btn btn-outline-warning {{ (isset($payment_status) && $payment_status == 'partial') ? 'active' : '' }}">
                    Partial
                </a>
                <a href="{{ route('purchases.unpaid') }}" class="btn btn-outline-danger {{ (isset($payment_status) && $payment_status == 'unpaid') ? 'active' : '' }}">
                    Unpaid
                </a>
            </div>
        </div>
    </div>

    <div class="justify-content-center">
        {{-- alert add item --}}
        @if (session('messagesave'))
            <div class="alert alert-success alert-dismissible alert-label-icon label-arrow fade show mb-3" role="alert">
                <i class="mdi mdi-check-all label-icon"></i>
                {{ session('messagesave') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- alert delete item --}}
        @if (session('messagedelete'))
            <div class="alert alert-danger alert-dismissible alert-label-icon label-arrow fade show mb-3" role="alert">
                <i class="mdi mdi-block-helper label-icon"></i>
                {{ session('messagedelete') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- alert update item --}}
        @if (session('messageupdate'))
            <div class="alert alert-info alert-dismissible alert-label-icon label-arrow fade show mb-3" role="alert">
                <i class="mdi mdi-check-all label-icon"></i>
                {{ session('messageupdate') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card">
            <div class="card-body">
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

                                            @if (Auth::user()->can('purchase-delete'))
                                                <form action="{{ route('purchases.destroy', $purchase->id) }}" method="post" class="delete-prompt-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-icon me-2 mb-2 mb-md-0 delete-prompt-btn-class">
                                                        <i class="btn-icon-prepend" data-feather="trash-2"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        @if ($purchases->count() > 0)
                            <tfoot>
                                <tr>
                                    <td colspan="7">
                                        <p><strong>Total Purchases Amount:</strong> {{ number_format($all_purchases->sum('purchase_final_total') ?? 0, 2) }} UGX</p>
                                        <p><strong>Total Paid Amount:</strong> {{ number_format($all_purchases->sum('paid_amount') ?? 0, 2) }} UGX</p>
                                        <p><strong>Total Balance:</strong> {{ number_format($all_purchases->sum('balance') ?? 0, 2) }} UGX</p>
                                    </td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>

                    {{-- paginate --}}
                    <div class="row justify-content-center">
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
            // Wait a bit to ensure global data-table.js script has finished initializing
            setTimeout(function() {
                // Destroy existing DataTable if it exists (from global data-table.js)
                if ($.fn.DataTable.isDataTable('#dataTableExample')) {
                    $('#dataTableExample').DataTable().destroy();
                }
                
                // Initialize DataTable with custom settings
                // Note: Disable DataTables pagination since we're using Laravel pagination
                // Note: Disable sorting on ID column to maintain sequential numbering
                $('#dataTableExample').DataTable({
                    "order": [], // No default sorting - use Laravel's order (latest first)
                    "paging": false, // Disable DataTables pagination (using Laravel pagination)
                    "searching": true,
                    "info": false, // Hide "Showing X to Y of Z entries" since we have Laravel pagination
                    "lengthChange": false, // Hide page length selector
                    "columnDefs": [
                        { "orderable": false, "targets": [0, 6] } // Disable sorting on #Id and Action columns
                    ],
                    "language": {
                        search: ""
                    }
                });
                
                // Customize search input placeholder
                var search_input = $('#dataTableExample').closest('.dataTables_wrapper').find('div[id$=_filter] input');
                search_input.attr('placeholder', 'Search purchases...');
                search_input.removeClass('form-control-sm');
            }, 200);
        });
    </script>
@endsection
