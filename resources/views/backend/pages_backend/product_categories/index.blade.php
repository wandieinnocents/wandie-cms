@extends('backend.layouts_backend.master2')

@section('title')
    All Categories
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> All Categories</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">

            @if (Auth::user()->can('product-category-create'))
                <a href="/admin/product_categories/create"><button type="button"
                        class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                        Add
                    </button>
                </a>
            @endif

            @if (Auth::user()->can('view-inactive-product-categories'))
                <a href="{{ route('pcategory.inactive_product_categories') }}"><button type="button"
                        class="btn btn-danger btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="eye"></i>
                        InActive
                    </button>
                </a>
            @endif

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
                                <th>Code</th>
                                <th>Image</th>
                                <th>Parent Category Name</th>
                                <th> Category Name</th>
                                <th>Status</th>
                                <th>Use Status</th>
                                <th>Registered On</th>
                                <th>Created By</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($product_categories as $key => $product_category)
                                <tr>
                                    <td>{{ $key + 1 ?? 'N/A' }}</td>
                                    <td>{{ $product_category->product_category_code ?? 'N/A' }}</td>
                                    <td>@include('backend.pages_backend.includes._table_thumb', ['src' => $product_category->product_category_image, 'alt' => $product_category->product_category_name])</td>
                                    <td>{{ $product_category->parent_product_category->parent_product_category_name ?? 'N/A' }}
                                    </td>
                                    <td>{{ $product_category->product_category_name ?? 'N/A' }}</td>
                                    <td>
                                        @if ($product_category->product_category_status == 1)
                                            <span
                                                class="badge bg-success">{{ get_status_message($product_category->product_category_status) ?? '' }}
                                            </span>
                                        @elseif($product_category->product_category_status == 2)
                                            <span
                                                class="badge bg-danger">{{ get_status_message($product_category->product_category_status) ?? '' }}</span>
                                        @else
                                            <span class="badge bg-warning">No Status</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $checkProductCategoryInUse = $product_category->products()->withTrashed()->exists() || $product_category->product_sub_categories()->withTrashed()->exists();
                                        @endphp

                                        @if ($checkProductCategoryInUse)
                                            <span class="badge bg-success">In Use
                                            </span>
                                        @else
                                            <span class="badge bg-danger">Not In Use</span>
                                        @endif

                                    </td>
                                    <td>{{ short_date($product_category->created_at) ?? 'N/A' }}</td>

                                    <td>
                                        {{ get_user_fullname_temporary($product_category->created_by) ?? 'N/A' }}
                                    </td>

                                    <td>

                                        <div class="d-flex align-items-center flex-wrap text-nowrap">
                                            @if (Auth::user()->can('product-category-edit'))
                                                <a href="{{ route('product_categories.edit', $product_category->id) }}">
                                                    <button type="button"
                                                        class="btn btn-primary btn-icon me-2 mb-2 mb-md-0">
                                                        <i class="btn-icon-prepend" data-feather="edit"></i>
                                                    </button>
                                                </a>
                                            @endif

                                            @if (Auth::user()->can('product-category-delete'))
                                                @if (!$checkProductCategoryInUse)
                                                    <form
                                                        action="{{ route('product_categories.destroy', $product_category->id) }}"
                                                        method="post">
                                                        @csrf
                                                        @method('DELETE')
                                                        <a>
                                                            <button type="submit"
                                                                class="btn btn-danger btn-icon me-2 mb-2 mb-md-0">
                                                                <i class="btn-icon-prepend" data-feather="trash-2"></i>

                                                            </button> </a>
                                                    </form>
                                                @else
                                                    @include('backend.includes_backend.delete_in_use', ['usedBy' => 'products or sub categories'])
                                                @endif
                                            @endif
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
