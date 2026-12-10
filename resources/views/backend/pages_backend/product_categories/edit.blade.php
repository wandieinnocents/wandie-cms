@extends('backend.layouts_backend.master2')

@section('title')
    Edit Category
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> Edit Category</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">

            <a href="/admin/product_categories/create"><button type="button"
                    class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                    Add Category
                </button> </a>
            <a href="/admin/product_categories"><button type="button"
                    class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="eye"></i>
                    View Categories
                </button> </a>

            @include('backend.pages_backend.menu.partials.product_navigation')

        </div>
    </div>
    <hr>

    {{-- end header --}}




    <div class="row">
        <div class="col-md-3">

        </div>
        <div class="col-md-6">

            <div class="card" style="margin-top:60px;">
                <div class="card-body" style="padding-top:60px;padding-bottom:60px;">

                    <form action="{{ route('product_categories.update', $product_category->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')

                        @include('backend.pages_backend.product_categories.includes.form_fields', [
                            'product_category' => $product_category,
                            'parent_product_categories' => $parent_product_categories,
                        ])

                        <button type="submit" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                            <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                            Update
                        </button>

                    </form>
                </div>

            </div>

        </div>
        <div class="col-md-3">

        </div>
    </div>

    {{-- This category's sub categories (Parent Category > Category > Sub Category). --}}
    @can('product-sub-category-list')
        @php $subCategories = $product_category->product_sub_categories()->withCount('products')->orderBy('product_sub_category_name')->get(); @endphp
        <div class="row justify-content-center mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                            <h5 class="mb-0">Sub Categories <span class="badge bg-secondary">{{ $subCategories->count() }}</span></h5>
                            @can('product-sub-category-create')
                                <a href="{{ route('product_sub_categories.create', ['product_category_id' => $product_category->id]) }}" class="btn btn-sm btn-primary btn-icon-text">
                                    <i class="btn-icon-prepend" data-feather="plus-circle"></i> Add Sub Category
                                </a>
                            @endcan
                        </div>
                        @forelse ($subCategories as $sub)
                            <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                                <span>
                                    {{ $sub->product_sub_category_name }}
                                    @if ($sub->product_sub_category_status == 2)<span class="badge bg-danger ms-1">In Active</span>@endif
                                    <small class="text-muted ms-1">{{ $sub->products_count }} {{ \Illuminate\Support\Str::plural('product', $sub->products_count) }}</small>
                                </span>
                                @can('product-sub-category-edit')
                                    <a href="{{ route('product_sub_categories.edit', $sub->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                @endcan
                            </div>
                        @empty
                            <p class="text-muted mb-0">No sub categories yet. Sub categories are optional finer groups inside this category.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    @endcan

    @if (Auth::user()->can('parent-product-category-create'))
        @include('backend.pages_backend.includes._quick_add_modal', [
            'id' => 'addParentProductCategoryModal',
            'title' => 'Add Parent Category',
            'include' => 'backend.pages_backend.parent_product_categories.includes.form_fields',
            'includeData' => ['parent_product_category' => null, 'forModal' => true],
            'submitLabel' => 'Save Parent Category',
        ])
    @endif
@endsection




@section('extra_scripts')
    {{-- handline select2  --}}
    <script>
        // all select2 ids
        $('.select_district,.add_more_select_ids').select2({
            width: '100%',
        });

        // make select2 better display in input fields //avoid overlap
        $('.select2-selection.select2-selection--single').css('height', 'calc(2.85rem)');
        $('.select2-selection.select2-selection--single').css('padding-top', '3px');
        $('.select2-selection__arrow').css('top', '10px');
    </script>

    <script src="{{ asset('assets/backend_assets/js/quick-add-modal.js') }}"></script>
    <script>
        $(document).ready(function() {
            initQuickAddModal({
                modalId: 'addParentProductCategoryModal',
                formId: 'addParentProductCategoryModal-form',
                errorsId: 'addParentProductCategoryModal-errors',
                url: "{{ route('parent_product_categories.store-ajax') }}",
                targetSelectId: 'parent_product_category_id',
                buildOption: function(response) {
                    return { value: response.parent_product_category.id, text: response.parent_product_category.name };
                }
            });
        });
    </script>
@endsection
