@extends('backend.layouts_backend.master2')

@section('title')
    All Parent Categories
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> All Parent Categories</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">

            @if (Auth::user()->can('parent-product-category-create'))
                <a href="/admin/parent_product_categories/create"><button type="button"
                        class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                        Add
                    </button>
                </a>
            @endif

            @if (Auth::user()->can('view-inactive-parent-product-categories'))
                <a href="/admin/inactive_parent_product_categories"><button type="button"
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
                                <th>Status</th>
                                <th>Registered On</th>
                                <th>Use Status</th>
                                <th>Created By</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($parent_product_categories as $key => $parent_product_category)
                                <tr>
                                    <td>{{ $key + 1 ?? 'N/A' }}</td>
                                    <td>{{ $parent_product_category->parent_product_category_code ?? 'N/A' }}</td>
                                    <td>@include('backend.pages_backend.includes._table_thumb', ['src' => $parent_product_category->parent_product_category_image, 'alt' => $parent_product_category->parent_product_category_name])</td>
                                    <td>{{ $parent_product_category->parent_product_category_name ?? 'N/A' }}</td>
                                    <td>

                                        @if ($parent_product_category->parent_product_category_status == 1)
                                            <span
                                                class="badge bg-success">{{ get_status_message($parent_product_category->parent_product_category_status) ?? '' }}
                                            </span>
                                        @elseif($parent_product_category->parent_product_category_status == 2)
                                            <span
                                                class="badge bg-danger">{{ get_status_message($parent_product_category->parent_product_category_status) ?? '' }}</span>
                                        @else
                                            <span class="badge bg-warning">No Status</span>
                                        @endif


                                    </td>
                                    <td>{{ short_date($parent_product_category->created_at) ?? 'N/A' }}</td>

                                    @php
                                        $checkParentCategoryInUse =
                                            $parent_product_category->product_categories()->exists() ||
                                            $parent_product_category->products()->exists();
                                    @endphp

                                    <td>
                                        @if ($checkParentCategoryInUse)
                                            <span class="badge bg-success">In Use </span>
                                        @else
                                            <span class="badge bg-danger">Not In Use</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{ get_user_fullname_temporary($parent_product_category->created_by) ?? 'N/A' }}
                                    </td>

                                    <td>

                                        <div class="d-flex align-items-center flex-wrap text-nowrap">
                                            @if (Auth::user()->can('parent-product-category-edit'))
                                                <a
                                                    href="{{ route('parent_product_categories.edit', $parent_product_category->id) }}">
                                                    <button type="button"
                                                        class="btn btn-primary btn-icon me-2 mb-2 mb-md-0">
                                                        <i class="btn-icon-prepend" data-feather="edit"></i>

                                                    </button> </a>
                                            @endif

                                            @if (Auth::user()->can('parent-product-category-delete'))
                                                @if (!$checkParentCategoryInUse)
                                                    <form
                                                        action="{{ route('parent_product_categories.destroy', $parent_product_category->id) }}"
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
                                                    @include('backend.includes_backend.delete_in_use', ['usedBy' => 'product categories or products'])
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
