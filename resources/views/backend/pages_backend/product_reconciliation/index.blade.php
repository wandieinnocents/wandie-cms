@extends('backend.layouts_backend.master2')

@section('title')
    Stock Reconciliation
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> Stock Reconciliation </h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @if (Auth::user()->can('stock-reconciliation-create'))
                <a href="{{ route('product_stock_reconciliation.print') }}" target="_blank">
                    <button type="button" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="printer"></i>
                        Print PDF
                    </button>
                </a>
                <a href="{{ route('product_stock_reconciliation.create') }}">
                    <button type="button" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="eye"></i>
                        Add Reconciliation
                    </button>
                </a>
            @endif

            @include('backend.pages_backend.menu.partials.stores_navigation')
        </div>
    </div>

    {{-- end header --}}

    <div class="justify-content-center">

        {{-- alert add item --}}
        @if (session('messagesave'))
            {{-- <div class="alert alert-success" > {{ session('message')}} </div> --}}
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
            {{-- <div class="alert alert-danger" > {{ session('messagedelete')}} </div> --}}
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
                                {{-- <th>Product Code</th> --}}
                                <th>Name</th>
                                {{-- <th>Branch</th> --}}
                                <th>Adjustment Type</th>
                                <th>New System Stock</th>
                                {{-- <th>Pysical Stock</th> --}}
                                <th>Variance</th>
                                {{-- <th>Created By</th> --}}
                                <th>Reconciled On</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($products as $key => $product)
                                <tr>
                                    <td>{{ $key + 1 ?? 'N/A' }}</td>
                                    {{-- <td>{{ $product->product->product_code ?? 'N/A' }}</td> --}}
                                    <td>
                                        {{ $product->product->product_name ?? 'N/A' }}
                                        @if($product->variant)
                                            <br>
                                            <small class="text-muted">
                                                @if($product->variant->size)
                                                    Size: {{ $product->variant->size->size_name }}
                                                @endif
                                                @if($product->variant->color)
                                                    @if($product->variant->size), @endif
                                                    Color: {{ $product->variant->color->color_name }}
                                                @endif
                                            </small>
                                        @endif
                                    </td>
                                    {{-- Branch cell: Branches are out of the product/stock workflow for now --}}
                                    <td>
                                        @if ($product->adjustment_type == '1')
                                            <span class="badge bg-success">Addition</span>
                                        @elseif($product->adjustment_type == '2')
                                            <span class="badge bg-danger">Subtraction</span>
                                        @else
                                            <span class="badge bg-warning"></span>
                                        @endif

                                    </td>

                                    <td>
                                        @if($product->variant)
                                            {{ $product->variant->stock_quantity ?? 'N/A' }}
                                        @else
                                            {{ $product->product->product_stock_quantity ?? 'N/A' }}
                                        @endif
                                    </td>
                                    {{-- <td>{{ $product->physical_stock ?? 'N/A' }}</td> --}}
                                    <td>{{ $product->variance ?? 'N/A' }}</td>
                                    {{-- <td>{{ get_user_fullname($product->created_by) ?? 'N/A' }}</td> --}}
                                    <td>{{ short_date($product->reconciliation_date) ?? 'N/A' }}</td>
                                    <td>

                                        <div class="d-flex align-items-center flex-wrap text-nowrap">
                                            @if (Auth::user()->can('view-product-stock-reconciliation-details'))
                                                <button type="button" class="btn btn-success btn-icon me-2 mb-2 mb-md-0"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#productModal{{ $product->id }}">
                                                    <i class="btn-icon-prepend" data-feather="eye"></i>
                                                </button>
                                            @endif

                                            {{-- delete --}}
                                            @if (Auth::user()->can('delete-product-stock-reconciliation'))
                                                <form
                                                    action="{{ route('product_stock_reconciliation.destroy', $product->id) }}"
                                                    method="post">
                                                    @csrf
                                                    @method('DELETE')
                                                    <a>
                                                        <button type="submit"
                                                            class="btn btn-danger btn-icon me-2 mb-2 mb-md-0">
                                                            <i class="btn-icon-prepend" data-feather="trash-2"></i>

                                                        </button> </a>
                                                </form>
                                            @endif

                                        </div>

                                        <br>
                                    </td>

                                </tr>

                                {{-- view  details modal --}}
                                <div class="modal fade " id="productModal{{ $product->id }}" tabindex="-1"
                                    aria-labelledby="productModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-scrollable">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="productModalLabel">Product Details</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="btn-close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <ul class="list-group">

                                                    <li class="list-group-item">Code :
                                                        {{ $product->product->product_code ?? '' }} </li>
                                                    <li class="list-group-item">Name :
                                                        {{ $product->product->product_name ?? '' }} </li>
                                                    <li class="list-group-item">Type :
                                                        @if(($product->product->product_type ?? 'product') === 'service')
                                                            <span class="badge bg-info">Service</span>
                                                        @else
                                                            <span class="badge bg-primary">Product</span>
                                                        @endif
                                                    </li>
                                                    @if($product->variant)
                                                        <li class="list-group-item">Variant :
                                                            @if($product->variant->size)
                                                                Size: {{ $product->variant->size->size_name }}
                                                            @endif
                                                            @if($product->variant->color)
                                                                @if($product->variant->size), @endif
                                                                Color: {{ $product->variant->color->color_name }}
                                                            @endif
                                                            @if($product->variant->variant_sku)
                                                                <br><small class="text-muted">SKU: {{ $product->variant->variant_sku }}</small>
                                                            @endif
                                                        </li>
                                                    @endif

                                                    {{-- Branch: Branches are out of the product/stock workflow for now --}}

                                                    <li class="list-group-item">New System Stock :
                                                        @if($product->variant)
                                                            {{ $product->variant->stock_quantity ?? 'N/A' }}
                                                        @else
                                                            {{ $product->product->product_stock_quantity ?? 'N/A' }}
                                                        @endif
                                                    </li>
                                                    <li class="list-group-item">Physical Stock :
                                                        {{ $product->physical_stock ?? 'N/A' }} </li>
                                                    <li class="list-group-item">Variance :
                                                        {{ $product->variance ?? 'N/A' }}</li>
                                                    <li class="list-group-item">Adjustment Type :
                                                        @if ($product->adjustment_type == '1')
                                                            <span class="badge bg-success">Addition</span>
                                                        @elseif($product->adjustment_type == '2')
                                                            <span class="badge bg-danger">Subtraction</span>
                                                        @else
                                                            <span class="badge bg-warning"></span>
                                                        @endif

                                                    </li>
                                                    <li class="list-group-item">Reconciliation Date :
                                                        {{ short_date($product->reconciliation_date) ?? 'N/A' }} </li>
                                                    <li class="list-group-item">Adjustment Reason :
                                                        {{ $product->adjustment_reason ?? '' }} </li>
                                                    <li class="list-group-item">Reconciliation Notes :
                                                        {{ $product->reconciliation_notes ?? '' }} </li>
                                                    <li class="list-group-item">Reconciled By :
                                                        {{ get_user_fullname($product->created_by) ?? 'N/A' }} </li>

                                                </ul>

                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Close</button>
                                                {{--                                                <button type="button" class="btn btn-primary">Save changes</button> --}}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{--   end of view modal --}}
                            @endforeach

                        </tbody>
                    </table>
                </div>




            </div>
        </div>
    </div>
@endsection
