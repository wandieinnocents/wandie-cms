@extends('backend.layouts_backend.master2')

@section('title')
    Add Category
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> Add Category</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">

            @if (Auth::user()->can('product-category-list'))
                <a href="/admin/product_categories"><button type="button"
                        class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="eye"></i>
                        View All
                    </button>
                </a>
            @endif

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

                    <form action="{{ route('product_categories.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        @include('backend.pages_backend.product_categories.includes.form_fields', [
                            'product_category' => null,
                            'parent_product_categories' => $parent_product_categories,
                        ])

                        <button type="submit" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                            <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                            Save
                        </button>

                    </form>
                </div>

            </div>

        </div>
        <div class="col-md-3">

        </div>
    </div>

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
