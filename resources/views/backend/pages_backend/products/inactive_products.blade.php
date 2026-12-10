@extends('backend.layouts_backend.master2')

@section('title')
    InActive Products
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> InActive Products</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">


            <a href="{{ route('products.index') }}"><button type="button"
                    class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="eye"></i>
                    View Products
                </button> </a>

            @include('backend.pages_backend.menu.partials.product_navigation')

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
                                {{-- <th>Category</th> --}}
                                <th>Status</th>
                                @if (is_array($product_create_form_fields_values))
                                    @if (in_array(2, $product_create_form_fields_values ?? ''))
                                        <th>Product Stock</th>
                                    @endif
                                @endif

                                <th style="min-width: 200px; width: 200px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($products as $key => $product)
                                <tr>
                                    <td>{{ $key + 1 ?? 'N/A' }}</td>
                                    <td>{{ $product->product_code ?? 'N/A' }}</td>
                                    <td style="max-width: 200px; min-width: 200px; word-wrap: break-word; overflow-wrap: break-word; word-break: break-word; white-space: normal;">{{ $product->product_name ?? 'N/A' }}</td>
                                    {{-- <td>{{ $product->product_category->product_category_name ?? 'N/A' }}</td> --}}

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
                                    @if (is_array($product_create_form_fields_values))
                                        @if (in_array(2, $product_create_form_fields_values ?? ''))
                                            <td>{{ $product->product_stock_quantity ?? 'N/A' }}</td>
                                        @endif
                                    @endif

                                    <td style="white-space: nowrap;">
                                        <div class="d-flex align-items-center flex-nowrap gap-1">
                                            @if (Auth::user()->can('product-show'))
                                                <a href="{{ route('products.show', $product->id) }}" class="btn btn-success btn-icon" title="View details" aria-label="View details">
                                                    <i class="btn-icon-prepend" data-feather="eye"></i>
                                                </a>
                                            @endif

                                            @if (Auth::user()->can('product-delete'))
                                                <form action="{{ route('products.force_delete_product', $product->id) }}"
                                                    method="post" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="btn btn-danger btn-icon">
                                                        <i class="btn-icon-prepend" data-feather="trash-2"></i>
                                                    </button>
                                                </form>
                                            @endif

                                            @if (Auth::user()->can('restore-inactive-products'))
                                                <form
                                                    action="{{ route('products.restore_inactive_product', $product->id) }}"
                                                    method="post" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                        class="btn btn-info btn-icon">
                                                        <i class="btn-icon-prepend" data-feather="arrow-left"></i>
                                                    </button>
                                                </form>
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
