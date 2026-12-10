@extends('backend.layouts_backend.master2')

@section('title')
    All Products Barcodes
@endsection

@section('extra_styles')
    <style>
        .table td img {
            width: 200px;
            !important;
            height: 38px !important;
            border-radius: 0px !important;


        }
    </style>
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> All Products Barcodes</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">

            @can('product-create')
            <a href="{{ route('products.create') }}"><button type="button"
                    class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                    Add Product
                </button> </a>
            @endcan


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
                                <th>Name</th>
                                <th>Barcode </th>

                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($products as $key => $product)
                                <tr>
                                    <td>{{ $key + 1 ?? 'N/A' }}</td>
                                    <td>{{ $product->product_code ?? 'N/A' }}</td>
                                    <td>{{ $product->product_name ?? 'N/A' }}</td>
                                    <td>
                                        {{ getDNS1DBarcodePNG(sprintf('%04u', $product->id)) }}
                                        <h4>{{ sprintf('%04u', $product->id) }}</h4>

                                    </td>

                                    <td>

                                        <div class="d-flex align-items-center flex-wrap text-nowrap">
                                            <button type="button" class="btn btn-secondary btn-icon me-2 mb-2 mb-md-0"
                                                data-bs-toggle="modal" data-bs-target="#productModal{{ $product->id }}">
                                                <i data-feather="printer"></i> {{-- Feather Printer Icon --}}
                                            </button>
                                        </div>
                                        <br>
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
