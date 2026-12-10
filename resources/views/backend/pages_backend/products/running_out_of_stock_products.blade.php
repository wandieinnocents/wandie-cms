@extends('backend.layouts_backend.master2')

@section('title')
    Running Out of stock
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> Running out of stock </h4>
        </div>


        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @if (Auth::user()->can('product-list'))
                <a href="{{ route('products.running_out_of_stock.print') }}" target="_blank">
                    <button type="button" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="printer"></i>
                        Print PDF
                    </button>
                </a>
                <a href="{{ route('products.index') }}">
                    <button type="button" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="eye"></i>
                        View All Products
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
                                <th>Product Code</th>
                                <th style="max-width: 200px; min-width: 200px; width: 200px;">Name</th>
                                <th>Status</th>
                                <th>Product Stock</th>
                                <th style="min-width: 120px; width: 120px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($products as $key => $product)
                                <tr>
                                    <td>{{ $key + 1 ?? 'N/A' }}</td>
                                    <td>{{ $product->product_code ?? 'N/A' }}</td>
                                    <td style="max-width: 200px; min-width: 200px; word-wrap: break-word; overflow-wrap: break-word; word-break: break-word; white-space: normal;">{{ $product->product_name ?? 'N/A' }}</td>

                                    @php
                                        $product_image_decoded = isset($product->product_image)
                                            ? json_decode($product->product_image)
                                            : null;

                                        $product_gallery_decoded = isset($product->product_image_gallery)
                                            ? json_decode($product->product_image_gallery)
                                            : null;

                                    @endphp

                                    <td>
                                        @if ($product->product_status == '1')
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">In Active</span>
                                        @endif
                                    </td>
                                    <td>{{ $product->product_stock_quantity ?? 'N/A' }}</td>
                                    <td style="white-space: nowrap;">
                                        <div class="d-flex align-items-center flex-nowrap gap-1">
                                            @if (Auth::user()->can('product-show'))
                                                <a href="{{ route('products.show', $product->id) }}" class="btn btn-success btn-icon" title="View details" aria-label="View details">
                                                    <i class="btn-icon-prepend" data-feather="eye"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </td>

                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>





            </div>
        </div>
    </div>
@endsection
