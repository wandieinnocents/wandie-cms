@extends('backend.layouts_backend.master2')

@section('title')
    Edit Product
@endsection

@section('extra_styles')
<style>
    .price-types-scroll { overflow-x: auto; padding-bottom: 0.25rem; }
    .price-type-item { flex: 0 0 260px; min-width: 260px; }
    .price-type-input { font-size: 1.15rem; padding: 0.6rem 0.9rem; }
</style>
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> Edit Product </h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @if (Auth::user()->can('product-create'))
                <a href="{{ route('products.create') }}"><button type="button"
                        class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                        Add Product
                    </button>
                </a>
            @endif

            @if (Auth::user()->can('product-list'))
                <a href="{{ route('products.index') }}"><button type="button"
                        class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="eye"></i>
                        View Products
                    </button>
                </a>
            @endif

            @include('backend.pages_backend.menu.partials.product_navigation')
        </div>
    </div>
    <hr>

    {{-- end header --}}


    <div class="row">
        <div class="col-md-12">
            <div class="card" style="margin-top:60px;">
                <div class="card-body" style="padding-top:60px;padding-bottom:60px;">

                    <form action="{{ route('products.update', $product->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')

                        {{-- General Validation Errors --}}
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                                <strong>Please fix the following errors:</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        {{-- Product/Service Type Selector --}}
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <label class="form-label required">Type</label>
                                <div class="d-flex gap-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="product_type" id="product_type_product" value="product" {{ old('product_type', $product->product_type ?? 'product') == 'product' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="product_type_product">
                                            Product
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="product_type" id="product_type_service" value="service" {{ old('product_type', $product->product_type ?? 'product') == 'service' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="product_type_service">
                                            Service
                                        </label>
                                    </div>
                                </div>
                                <br>
                                @if ($errors->has('product_type'))
                                    <div class="alert alert-danger" role="alert">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="feather feather-alert-circle">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <line x1="12" y1="8" x2="12" y2="12"></line>
                                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                        </svg>
                                        {{ $errors->first('product_type') }}
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="row row-cols-1 row-cols-md-3">

                            {{-- <div class="row"> --}}
                            <div class="col">
                                <label for="" class="form-label required"> Name </label>
                                <input type="text" name="product_name" value="{{ $product->product_name ?? '' }}"
                                    placeholder="Enter name" class="form-control">
                                <br>

                                {{--  validation --}}
                                @if ($errors->has('product_name'))
                                    <div class="alert alert-danger" role="alert">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="feather feather-alert-circle">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <line x1="12" y1="8" x2="12" y2="12"></line>
                                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                        </svg>
                                        {{ $errors->first('product_name') }}
                                    </div>
                                @endif

                            </div>

                            <div class="col">
                                <label for="" class="form-label required"> Parent Category </label>
                                <select name="parent_product_category_id" id="parent_product_category_id"
                                    class="form-select searchable_select">
                                    <option value=""> -- Select --</option>
                                    @foreach ($parent_product_categories as $key => $parent_product_category)
                                        <option value="{{ $parent_product_category->id }}" @selected($product->parent_product_category_id == $parent_product_category->id ?? '')>
                                            {{ $parent_product_category->parent_product_category_name }} </option>
                                    @endforeach
                                </select>
                                @if (Auth::user()->can('parent-product-category-create'))
                                    @include('backend.pages_backend.includes._quick_add_link', [
                                        'modalId' => 'addParentProductCategoryModal',
                                        'label' => 'Add Parent Category',
                                    ])
                                @endif
                                <br>

                                {{--  validation --}}
                                @if ($errors->has('parent_product_category_id'))
                                    <div class="alert alert-danger" role="alert">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="feather feather-alert-circle">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <line x1="12" y1="8" x2="12" y2="12"></line>
                                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                        </svg>
                                        {{ $errors->first('parent_product_category_id') }}
                                    </div>
                                @endif

                            </div>

                            <div class="col">
                                <label for="" class="form-label required"> Category </label>
                                <select name="product_category_id" id="product_category_id" class="form-select searchable_select">
                                    <option value=""> -- Select --</option>
                                    @foreach ($product_categories as $key => $product_category)
                                        <option value="{{ $product_category->id }}" @selected($product->product_category_id == $product_category->id ?? '')>
                                            {{ $product_category->product_category_name }} </option>
                                    @endforeach
                                </select>
                                @if (Auth::user()->can('product-category-create'))
                                    @include('backend.pages_backend.includes._quick_add_link', [
                                        'modalId' => 'addProductCategoryModal',
                                        'label' => 'Add Category',
                                    ])
                                @endif
                                <br>

                                {{--  validation --}}
                                @if ($errors->has('product_category_id'))
                                    <div class="alert alert-danger" role="alert">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="feather feather-alert-circle">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <line x1="12" y1="8" x2="12" y2="12"></line>
                                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                        </svg>
                                        {{ $errors->first('product_category_id') }}
                                    </div>
                                @endif

                            </div>

                            <div class="col">
                                <label for="product_sub_category_id" class="form-label"> Sub Category <small class="text-muted">(optional)</small></label>
                                <select name="product_sub_category_id" id="product_sub_category_id" class="form-select searchable_select">
                                    <option value=""> -- None (optional) --</option>
                                    @foreach ($product_sub_categories as $product_sub_category)
                                        <option value="{{ $product_sub_category->id }}" @selected((string) old('product_sub_category_id', $product->product_sub_category_id) === (string) $product_sub_category->id)>
                                            {{ $product_sub_category->product_sub_category_name }}</option>
                                    @endforeach
                                </select>
                                @if (Auth::user()->can('product-sub-category-create'))
                                    @include('backend.pages_backend.includes._quick_add_link', [
                                        'modalId' => 'addProductSubCategoryModal',
                                        'label' => 'Add Sub Category',
                                    ])
                                @endif
                                <br>
                                @if ($errors->has('product_sub_category_id'))
                                    <div class="alert alert-danger" role="alert">{{ $errors->first('product_sub_category_id') }}</div>
                                @endif
                            </div>


                            {{-- </div><br> --}}

                            {{-- <div class="row"> --}}
                            <div class="col">
                                <label for="" class="form-label required"> Brand </label>
                                <select name="brand_id" id="brand_id" class="form-select searchable_select">
                                    <option value=""> -- Select --</option>
                                    @foreach ($brands as $key => $brand)
                                        <option value="{{ $brand->id }}" @selected($product->brand_id == $brand->id ?? '')>
                                            {{ $brand->brand_name }} </option>
                                    @endforeach
                                </select>
                                @if (Auth::user()->can('brand-create'))
                                    @include('backend.pages_backend.includes._quick_add_link', [
                                        'modalId' => 'addBrandModal',
                                        'label' => 'Add Brand',
                                    ])
                                @endif
                                <br>

                                {{--  validation --}}
                                @if ($errors->has('brand_id'))
                                    <div class="alert alert-danger" role="alert">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="feather feather-alert-circle">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <line x1="12" y1="8" x2="12" y2="12"></line>
                                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                        </svg>
                                        {{ $errors->first('brand_id') }}
                                    </div>
                                @endif

                            </div>

                            <div class="col">
                                <label for="" class="form-label required"> Supplier </label>
                                <select name="supplier_id" id="supplier_id" class="form-select searchable_select">
                                    <option value=""> -- Select --</option>
                                    @foreach ($suppliers as $key => $supplier)
                                        <option value="{{ $supplier->id }}" @selected($product->supplier_id == $supplier->id ?? '')>
                                            {{ $supplier->supplier_name }} </option>
                                    @endforeach
                                </select>
                                @if (Auth::user()->can('supplier-create'))
                                    @include('backend.pages_backend.includes._quick_add_link', [
                                        'modalId' => 'addSupplierModal',
                                        'label' => 'Add Supplier',
                                    ])
                                @endif
                                <br>

                                {{--  validation --}}
                                @if ($errors->has('supplier_id'))
                                    <div class="alert alert-danger" role="alert">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="feather feather-alert-circle">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <line x1="12" y1="8" x2="12" y2="12"></line>
                                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                        </svg>
                                        {{ $errors->first('supplier_id') }}
                                    </div>
                                @endif

                            </div>

                            <div class="col">
                                <label for="" class="form-label required"> Unit </label>
                                <select name="unit_id" id="unit_id" class="form-select searchable_select">
                                    <option value=""> -- Select --</option>
                                    @foreach ($units as $key => $unit)
                                        <option value="{{ $unit->id }}" @selected($product->unit_id == $unit->id ?? '')>
                                            {{ $unit->unit_name }} </option>
                                    @endforeach
                                </select>
                                @if (Auth::user()->can('unit-create'))
                                    @include('backend.pages_backend.includes._quick_add_link', [
                                        'modalId' => 'addUnitModal',
                                        'label' => 'Add Unit',
                                    ])
                                @endif
                                <br>

                                {{--  validation --}}
                                @if ($errors->has('unit_id'))
                                    <div class="alert alert-danger" role="alert">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="feather feather-alert-circle">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <line x1="12" y1="8" x2="12" y2="12"></line>
                                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                        </svg>
                                        {{ $errors->first('unit_id') }}
                                    </div>
                                @endif

                            </div>


                            {{-- </div> <br> --}}

                            {{-- <div class="row"> --}}
{{-- Branches are out of the product/stock workflow for now.
                            <div class="col">
                                <label for="" class="form-label required"> Branch </label>
                                <select name="branch_id" id="branch_id" class="form-select searchable_select">
                                    <option value=""> -- Select --</option>
                                    @foreach ($branches as $key => $branch)
                                        <option value="{{ $branch->id }}" @selected($product->branch_id == $branch->id ?? '')>
                                            {{ $branch->branch_name }} </option>
                                    @endforeach
                                </select>
                                @if (Auth::user()->can('branch-create'))
                                    @include('backend.pages_backend.includes._quick_add_link', [
                                        'modalId' => 'addBranchModal',
                                        'label' => 'Add Branch',
                                    ])
                                @endif
                                <br>

                                
                                @if ($errors->has('branch_id'))
                                    <div class="alert alert-danger" role="alert">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="feather feather-alert-circle">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <line x1="12" y1="8" x2="12" y2="12"></line>
                                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                        </svg>
                                        {{ $errors->first('branch_id') }}
                                    </div>
                                @endif

                            </div>
--}}

                            <div class="col">
                                <label for="" class="form-label required"> Register Date </label>
                                <input type="date" name="product_created_date"
                                    value="{{ $product->product_created_date ?? '' }}" class="form-control">
                                <br>

                                {{--  validation --}}
                                @if ($errors->has('product_created_date'))
                                    <div class="alert alert-danger" role="alert">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="feather feather-alert-circle">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <line x1="12" y1="8" x2="12" y2="12"></line>
                                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                        </svg>
                                        {{ $errors->first('product_created_date') }}
                                    </div>
                                @endif

                            </div>

                            @if (is_array($product_create_form_fields_values))
                                @if (in_array(1, $product_create_form_fields_values ?? ''))
                                    <div class="col product-expiry-date-field">
                                        <label for="" class="form-label">Expiry Date </label>
                                        <input type="date" name="product_expiry_date"
                                            value="{{ $product->product_expiry_date ?? '' }}" class="form-control">
                                        <br>

                                        {{--  validation --}}
                                        @if ($errors->has('product_expiry_date'))
                                            <div class="alert alert-danger" role="alert">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="feather feather-alert-circle">
                                                    <circle cx="12" cy="12" r="10"></circle>
                                                    <line x1="12" y1="8" x2="12" y2="12">
                                                    </line>
                                                    <line x1="12" y1="16" x2="12.01" y2="16">
                                                    </line>
                                                </svg>
                                                {{ $errors->first('product_expiry_date') }}
                                            </div>
                                        @endif

                                    </div>
                                @endif
                            @endif
                            {{-- </div> <br> --}}

                            {{-- <div class="row"> --}}
                            <div class="col">
                                <label for="" class="form-label "> Status </label>
                                <select name="product_status" id="" class="form-select searchable_select">
                                    <option value=""> -- Select --</option>
                                    <option value="1" {{ $product->product_status == 1 ? 'selected' : '' }}> Active
                                    </option>
                                    <option value="2" {{ $product->product_status == 2 ? 'selected' : '' }}> In
                                        Active </option>
                                </select>

                                {{--  validation --}}
                                @if ($errors->has('product_status'))
                                    <div class="alert alert-danger" role="alert">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="feather feather-alert-circle">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <line x1="12" y1="8" x2="12" y2="12"></line>
                                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                        </svg>
                                        {{ $errors->first('product_status') }}
                                    </div>
                                @endif

                            </div>

                            {{-- Shown when variants are switched on, or when this product already has some (so they are not lost). --}}
                            {{-- Product variants (size & colour) are switched off for now: not required in this project.
                                 To bring them back, remove this comment wrapper and restore is_product_variants_enabled()
                                 in app/Helpers/Functions.php (and the variant code commented out in ProductService).
                            @if (is_product_variants_enabled() || $product->hasVariants())
                            [Product Variants Section]
                            <div class="col-md-12 mt-3 mb-3 product-variants-section">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Variants (Optional)</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-check mb-3">
                                            <input class="form-check-input" type="checkbox" name="enable_variants" id="enable_variants" value="1" {{ $product->hasVariants() ? 'checked' : '' }}>
                                            <label class="form-check-label" for="enable_variants">
                                                Enable Variants (Size & Color)
                                            </label>
                                        </div>

                                        <div id="variants-section" style="display: {{ $product->hasVariants() ? 'block' : 'none' }};">
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <label class="form-label">Available Sizes</label>
                                                    <select class="form-select searchable_select" id="available-sizes" multiple>
                                                        @foreach($sizes as $size)
                                                            <option value="{{ $size->id }}">{{ $size->size_name }}</option>
                                                        @endforeach
                                                    </select>
                                                    <small class="text-muted">Hold Ctrl/Cmd to select multiple sizes</small>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Available Colors</label>
                                                    <select class="form-select searchable_select" id="available-colors" multiple>
                                                        @foreach($colors as $color)
                                                            <option value="{{ $color->id }}">{{ $color->color_name }}</option>
                                                        @endforeach
                                                    </select>
                                                    <small class="text-muted">Hold Ctrl/Cmd to select multiple colors</small>
                                                </div>
                                            </div>

                                            <button type="button" class="btn btn-sm btn-secondary mb-3" id="generate-variants">
                                                Generate All Combinations
                                            </button>
                                            <button type="button" class="btn btn-sm btn-primary mb-3" id="add-variant-row">
                                                Add Manual Variant
                                            </button>

                                            <div class="table-responsive" style="overflow-x: auto;">
                                                <table class="table table-bordered" id="variants-table" style="min-width: 1000px;">
                                                    <thead>
                                                        <tr>
                                                            <th style="min-width: 200px;">Size</th>
                                                            <th style="min-width: 200px;">Color</th>
                                                            <th>Stock Quantity</th>
                                                            <th>Cost Price</th>
                                                            <th>Selling Price</th>
                                                            <th>Stock Alert</th>
                                                            <th>SKU</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="variants-tbody">
                                                        @foreach($product_variants as $index => $variant)
                                                            <tr data-index="{{ $index }}">
                                                                <td>
                                                                    <select name="variants[{{ $index }}][size_id]" class="form-select searchable_select variant-size">
                                                                        <option value="">-- None --</option>
                                                                        @foreach($sizes as $size)
                                                                            <option value="{{ $size->id }}" {{ $variant->size_id == $size->id ? 'selected' : '' }}>{{ $size->size_name }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                    <input type="hidden" name="variants[{{ $index }}][id]" value="{{ $variant->id }}">
                                                                </td>
                                                                <td>
                                                                    <select name="variants[{{ $index }}][color_id]" class="form-select searchable_select variant-color">
                                                                        <option value="">-- None --</option>
                                                                        @foreach($colors as $color)
                                                                            <option value="{{ $color->id }}" {{ $variant->color_id == $color->id ? 'selected' : '' }}>{{ $color->color_name }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <input type="number" name="variants[{{ $index }}][stock_quantity]" class="form-control" value="{{ $variant->stock_quantity }}" min="0">
                                                                </td>
                                                                <td>
                                                                    <input type="number" name="variants[{{ $index }}][cost_price]" class="form-control" value="{{ $variant->cost_price }}" step="0.01" min="0">
                                                                </td>
                                                                <td>
                                                                    <input type="number" name="variants[{{ $index }}][selling_price]" class="form-control" value="{{ $variant->selling_price }}" step="0.01" min="0">
                                                                </td>
                                                                <td>
                                                                    <input type="number" name="variants[{{ $index }}][stock_alert]" class="form-control" value="{{ $variant->stock_alert }}" min="0">
                                                                </td>
                                                                <td>
                                                                    <input type="text" name="variants[{{ $index }}][variant_sku]" class="form-control" value="{{ $variant->variant_sku }}" placeholder="Auto-generated">
                                                                </td>
                                                                <td>
                                                                    <button type="button" class="btn btn-sm btn-danger remove-variant-row">Remove</button>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                            --}}

                            @if (is_array($product_create_form_fields_values))
                                @if (in_array(2, $product_create_form_fields_values ?? ''))
                                    <div class="col product-no-variant-field product-stock-quantity-field" id="product-stock-quantity-field">
                                        <label for="" class="form-label required"> Stock Quantity </label>
                                        <input type="number" name="product_stock_quantity"
                                            value="{{ $product->product_stock_quantity ?? '' }}"
                                            placeholder="Enter stock quantity" class="form-control">
                                        <br>

                                        {{--  validation --}}
                                        @if ($errors->has('product_stock_quantity'))
                                            <div class="alert alert-danger" role="alert">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="feather feather-alert-circle">
                                                    <circle cx="12" cy="12" r="10"></circle>
                                                    <line x1="12" y1="8" x2="12" y2="12">
                                                    </line>
                                                    <line x1="12" y1="16" x2="12.01" y2="16">
                                                    </line>
                                                </svg>
                                                {{ $errors->first('product_stock_quantity') }}
                                            </div>
                                        @endif

                                    </div>
                                @endif
                            @endif

                            @if (is_array($product_create_form_fields_values))
                                @if (in_array(3, $product_create_form_fields_values ?? ''))
                                    <div class="col product-no-variant-field" id="product-cost-price-field">
                                        <label for="" class="form-label required"> Cost Price </label>
                                        <input type="number" name="product_cost_price"
                                            value="{{ $product->product_cost_price ?? '' }}"
                                            placeholder="Enter cost price" class="form-control">
                                        <br>

                                        {{--  validation --}}
                                        @if ($errors->has('product_cost_price'))
                                            <div class="alert alert-danger" role="alert">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="feather feather-alert-circle">
                                                    <circle cx="12" cy="12" r="10"></circle>
                                                    <line x1="12" y1="8" x2="12" y2="12">
                                                    </line>
                                                    <line x1="12" y1="16" x2="12.01" y2="16">
                                                    </line>
                                                </svg>
                                                {{ $errors->first('product_cost_price') }}
                                            </div>
                                        @endif

                                    </div>
                                @endif
                            @endif

                            {{-- </div> <br> --}}

                            {{-- <div class="row"> --}}
                            <div class="col product-no-variant-field product-selling-price-only" id="product-selling-price-field"
                                @if($priceTypeEnabled ?? false) style="display:none" @endif>
                                <label for="" class="form-label required"> Selling Price </label>
                                <input type="number" name="product_selling_price"
                                    value="{{ $product->product_selling_price ?? '' }}" placeholder="Enter selling price"
                                    class="form-control">
                                <br>

                                {{--  validation --}}
                                @if ($errors->has('product_selling_price'))
                                    <div class="alert alert-danger" role="alert">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="feather feather-alert-circle">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <line x1="12" y1="8" x2="12" y2="12"></line>
                                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                        </svg>
                                        {{ $errors->first('product_selling_price') }}
                                    </div>
                                @endif

                            </div>

                            @include('backend.pages_backend.products.includes.discount_fields', ['product' => $product])

                            @if ($priceTypeEnabled ?? false)
                                <div class="col-12 product-no-variant-field product-price-types-only" id="product-price-types-field">
                                    <div class="card border price-types-card mb-3">
                                        <div class="card-body">
                                            <label class="form-label required fw-semibold mb-1">Price Types</label>
                                            <p class="text-muted small mb-3">Set a selling price per price type. Retail is required; the rest are optional and only apply if filled in.</p>
                                            <div class="price-types-scroll">
                                            <div class="d-flex flex-wrap gap-4">
                                                @foreach ($priceTypes as $priceType)
                                                    @php
                                                        $isRetail = strtolower($priceType->name) === 'retail';
                                                        $existingPrice = $product->product_prices->firstWhere('price_type_id', $priceType->id);
                                                    @endphp
                                                    <div class="price-type-item">
                                                        <label class="form-label mb-1">
                                                            {{ $priceType->name }}
                                                            @if ($isRetail) <span class="text-danger">*</span> @endif
                                                        </label>
                                                        <input type="number" step="0.01" min="0"
                                                            name="prices[{{ $priceType->id }}]" class="form-control form-control-lg price-type-input"
                                                            placeholder="Enter {{ $priceType->name }} price"
                                                            value="{{ old('prices.' . $priceType->id, $existingPrice->price ?? '') }}"
                                                            @if ($isRetail) required @endif>
                                                    </div>
                                                @endforeach
                                            </div>
                                            </div>
                                            @if ($errors->has('prices'))
                                                <div class="alert alert-danger mt-3 mb-0" role="alert">
                                                    {{ $errors->first('prices') }}
                                                </div>
                                            @endif
                                            @foreach ($priceTypes as $priceType)
                                                @if ($errors->has('prices.' . $priceType->id))
                                                    <div class="alert alert-danger mt-3 mb-0" role="alert">
                                                        {{ $errors->first('prices.' . $priceType->id) }}
                                                    </div>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if (is_array($product_create_form_fields_values))
                                @if (in_array(4, $product_create_form_fields_values ?? ''))
                                    @include('backend.pages_backend.products.includes.featured_image_field', ['currentImage' => $product_image_decoded])
                                @endif
                            @endif

                            @if (is_array($product_create_form_fields_values))
                                @if (in_array(5, $product_create_form_fields_values ?? ''))
                                    @include('backend.pages_backend.products.includes.gallery_field', ['existingPhotos' => $product_gallery_decoded])
                                @endif
                            @endif


                            @if (is_array($product_create_form_fields_values))
                                @if (in_array(6, $product_create_form_fields_values ?? ''))
                                    <div class="col product-no-variant-field product-stock-alert-field" id="product-stock-alert-field">
                                        <label for="" class="form-label required"> Stock Alert </label>
                                        <input type="number" name="product_stock_alert"
                                            value="{{ $product->product_stock_alert ?? '' }}"
                                            placeholder="Enter stock alert value" class="form-control">
                                        <br>

                                        {{--  validation --}}
                                        @if ($errors->has('product_stock_alert'))
                                            <div class="alert alert-danger" role="alert">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="feather feather-alert-circle">
                                                    <circle cx="12" cy="12" r="10"></circle>
                                                    <line x1="12" y1="8" x2="12" y2="12">
                                                    </line>
                                                    <line x1="12" y1="16" x2="12.01" y2="16">
                                                    </line>
                                                </svg>
                                                {{ $errors->first('product_stock_alert') }}
                                            </div>
                                        @endif

                                    </div>
                                @endif
                            @endif

                        </div><br>


                        @if (is_array($product_create_form_fields_values))
                            @if (in_array(7, $product_create_form_fields_values ?? ''))
                                <div class="row">
                                    <div class="col-md-12">
                                        <label for="" class="form-label"> Description </label>
                                        <textarea name="product_description" rows="8" placeholder="Enter description" class="form-control">
                                    {{ $product->product_description ?? '' }}
                                </textarea>
                                        <br>

                                        @if ($errors->has('product_description'))
                                            <div class="alert alert-danger" role="alert">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="feather feather-alert-circle">
                                                    <circle cx="12" cy="12" r="10"></circle>
                                                    <line x1="12" y1="8" x2="12" y2="12">
                                                    </line>
                                                    <line x1="12" y1="16" x2="12.01" y2="16">
                                                    </line>
                                                </svg>
                                                {{ $errors->first('product_description') }}
                                            </div>
                                        @endif
                                    </div>

                                </div> <br>
                            @endif
                        @endif

                        <button type="submit" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                            <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                            Update
                        </button>

                    </form>
                </div>

            </div>

        </div>

    </div>

    @include('backend.pages_backend.includes._quick_add_modal', [
        'id' => 'addParentProductCategoryModal',
        'title' => 'Add Parent Category',
        'include' => 'backend.pages_backend.parent_product_categories.includes.form_fields',
        'includeData' => ['parent_product_category' => null, 'forModal' => true],
        'submitLabel' => 'Save Parent Category',
    ])

    @include('backend.pages_backend.includes._quick_add_modal', [
        'id' => 'addProductCategoryModal',
        'title' => 'Add Category',
        'include' => 'backend.pages_backend.product_categories.includes.form_fields',
        'includeData' => [
            'product_category' => null,
            'forModal' => true,
            'allowNestedAdd' => false,
            'parent_product_categories' => $parent_product_categories,
        ],
        'submitLabel' => 'Save Category',
    ])

    @if (Auth::user()->can('product-sub-category-create'))
        @include('backend.pages_backend.includes._quick_add_modal', [
            'id' => 'addProductSubCategoryModal',
            'title' => 'Add Sub Category',
            'include' => 'backend.pages_backend.product_sub_categories.includes.form_fields',
            'includeData' => [
                'product_sub_category' => null,
                'forModal' => true,
                'product_categories' => \App\Models\ProductCategory::with('parent_product_category')->orderBy('product_category_name')->get(),
            ],
            'submitLabel' => 'Save Sub Category',
        ])
    @endif

    @include('backend.pages_backend.includes._quick_add_modal', [
        'id' => 'addBrandModal',
        'title' => 'Add Brand',
        'include' => 'backend.pages_backend.brands.includes.form_fields',
        'includeData' => ['brand' => null, 'forModal' => true],
        'submitLabel' => 'Save Brand',
    ])

    @include('backend.pages_backend.includes._quick_add_modal', [
        'id' => 'addSupplierModal',
        'title' => 'Add Supplier',
        'include' => 'backend.pages_backend.suppliers.includes.form_fields',
        'includeData' => ['supplier' => null, 'forModal' => true, 'countries' => $countries],
        'submitLabel' => 'Save Supplier',
    ])

    @include('backend.pages_backend.includes._quick_add_modal', [
        'id' => 'addUnitModal',
        'title' => 'Add Unit',
        'include' => 'backend.pages_backend.units.includes.form_fields',
        'includeData' => ['unit' => null, 'forModal' => true],
        'submitLabel' => 'Save Unit',
    ])

{{-- Branches are out of the product/stock workflow for now.
    @include('backend.pages_backend.includes._quick_add_modal', [
        'id' => 'addBranchModal',
        'title' => 'Add Branch',
        'include' => 'backend.pages_backend.branches.includes.form_fields',
        'includeData' => ['branch' => null, 'forModal' => true],
        'submitLabel' => 'Save Branch',
    ])
--}}
@endsection




@section('extra_scripts')
    @include('backend.pages_backend.products.includes.photo_fields_script')
    {{-- handline select2  --}}
    <script>
        // Initialize all searchable selects with one call
        $('.searchable_select').select2({
            width: '100%',
            placeholder: 'Search',
            allowClear: true
        });

        // make select2 better display in input fields //avoid overlap
        $('.select2-selection.select2-selection--single').css('height', 'calc(2.85rem)');
        $('.select2-selection.select2-selection--single').css('padding-top', '3px');
        $('.select2-selection__arrow').css('top', '10px');
    </script>



    <script>

        // Product/Service Type Toggle
        function toggleProductServiceFields() {
            const productType = $('input[name="product_type"]:checked').val();
            if (productType === 'service') {
                // Hide product-specific fields for services
                $('.product-expiry-date-field').hide();
                $('.product-stock-quantity-field').hide();
                $('.product-stock-alert-field').hide();
                $('.product-variants-section').hide();
                $('.product-no-variant-field').hide();
                // Services still need a selling price
                $('#product-selling-price-field').show();
                $('#enable_variants').prop('checked', false).prop('disabled', true);
                $('#variants-section').slideUp();
                $('#variants-tbody').empty();
                // Disable variant inputs to prevent them from being submitted
                $('.product-variants-section input, .product-variants-section select').prop('disabled', true);
            } else {
                // Show product-specific fields for products
                $('.product-expiry-date-field').show();
                $('.product-stock-quantity-field').show();
                $('.product-stock-alert-field').show();
                $('.product-variants-section').show();
                $('#enable_variants').prop('disabled', false);
                // Re-enable variant inputs
                $('.product-variants-section input, .product-variants-section select').prop('disabled', false);
                // Re-evaluate variant fields visibility
                toggleProductFields();
            }
        }

        // Initialize on page load
        toggleProductServiceFields();

        // Toggle on change
        $('input[name="product_type"]').on('change', function() {
            toggleProductServiceFields();
        });

        // Product Variants Management
        let variantRowIndex = {{ count($product_variants) }};
        const sizes = @json($sizes);
        const colors = @json($colors);
        const defaultSellingPrice = parseFloat($('input[name="product_selling_price"]').val()) || 0;
        const priceTypeEnabled = @json($priceTypeEnabled ?? false);

        // Function to toggle product fields visibility based on variants
        function toggleProductFields() {
            const productType = $('input[name="product_type"]:checked').val();
            // Services keep selling price visible; hide other stock/variant fields
            if (productType === 'service') {
                $('.product-no-variant-field').hide();
                $('#product-selling-price-field').show();
                return;
            }

            if ($('#enable_variants').is(':checked')) {
                // Hide product-level fields when variants are enabled
                $('.product-no-variant-field').hide();
            } else if (priceTypeEnabled) {
                // Price Types replace the flat selling price when enabled
                $('.product-selling-price-only').hide();
                $('.product-price-types-only').show();
            } else {
                // Show product-level fields when variants are disabled
                $('.product-no-variant-field').show();
            }
        }

/* Variants switched off (not required for now): enable/disable the variants section.
        // Toggle variants section
        $('#enable_variants').on('change', function() {
            if ($(this).is(':checked')) {
                $('#variants-section').slideDown();
            } else {
                $('#variants-section').slideUp();
                $('#variants-tbody').empty();
                variantRowIndex = 0;
            }
            // Toggle product fields visibility
            toggleProductFields();
        });


        */        // Initialize product fields visibility on page load
        toggleProductFields();

/* Variants switched off (not required for now): variant rows, generation and submit checks.
        // Generate all combinations
        $('#generate-variants').on('click', function() {
            const selectedSizes = $('#available-sizes').val() || [];
            const selectedColors = $('#available-colors').val() || [];

            if (selectedSizes.length === 0 && selectedColors.length === 0) {
                alert('Please select at least one size or color');
                return;
            }

            const sizesToUse = selectedSizes.length > 0 ? selectedSizes : [null];
            const colorsToUse = selectedColors.length > 0 ? selectedColors : [null];

            sizesToUse.forEach(sizeId => {
                colorsToUse.forEach(colorId => {
                    if (!variantExists(sizeId, colorId)) {
                        addVariantRow(sizeId, colorId);
                    }
                });
            });
        });

        // Add manual variant row
        $('#add-variant-row').on('click', function() {
            addVariantRow(null, null);
        });

        // Check if variant already exists
        function variantExists(sizeId, colorId) {
            let exists = false;
            $('#variants-tbody tr').each(function() {
                const rowSizeId = $(this).find('select.variant-size').val();
                const rowColorId = $(this).find('select.variant-color').val();
                if (rowSizeId == sizeId && rowColorId == colorId) {
                    exists = true;
                    return false;
                }
            });
            return exists;
        }

        // Add variant row
        function addVariantRow(sizeId, colorId) {
            const index = variantRowIndex++;
            let sizeOptions = '<option value="">-- None --</option>';
            sizes.forEach(size => {
                sizeOptions += `<option value="${size.id}" ${sizeId == size.id ? 'selected' : ''}>${size.size_name}</option>`;
            });

            let colorOptions = '<option value="">-- None --</option>';
            colors.forEach(color => {
                colorOptions += `<option value="${color.id}" ${colorId == color.id ? 'selected' : ''}>${color.color_name}</option>`;
            });

            const row = `
                <tr data-index="${index}">
                    <td>
                        <select name="variants[${index}][size_id]" class="form-select searchable_select variant-size">
                            ${sizeOptions}
                        </select>
                    </td>
                    <td>
                        <select name="variants[${index}][color_id]" class="form-select searchable_select variant-color">
                            ${colorOptions}
                        </select>
                    </td>
                    <td>
                        <input type="number" name="variants[${index}][stock_quantity]" class="form-control" value="0" min="0">
                    </td>
                    <td>
                        <input type="number" name="variants[${index}][cost_price]" class="form-control" step="0.01" min="0">
                    </td>
                    <td>
                        <input type="number" name="variants[${index}][selling_price]" class="form-control" value="${defaultSellingPrice}" step="0.01" min="0">
                    </td>
                    <td>
                        <input type="number" name="variants[${index}][stock_alert]" class="form-control" min="0">
                    </td>
                    <td>
                        <input type="text" name="variants[${index}][variant_sku]" class="form-control" placeholder="Auto-generated">
                    </td>
                    <td>
                        <button type="button" class="btn btn-sm btn-danger remove-variant-row">Remove</button>
                    </td>
                </tr>
            `;
            $('#variants-tbody').append(row);

            // Initialize Select2 on the newly added variant row selects
            var $newRow = $('#variants-tbody tr[data-index="' + index + '"]');
            $newRow.find('.searchable_select').select2({
                width: '100%',
                placeholder: 'Search',
                allowClear: true
            });
        }

        // Remove variant row
        $(document).on('click', '.remove-variant-row', function() {
            // Destroy Select2 before removing the row
            var $row = $(this).closest('tr');
            $row.find('select').each(function() {
                if ($(this).hasClass('select2-hidden-accessible')) {
                    $(this).select2('destroy');
                }
            });
            $row.remove();
        });

        // Before form submit, collect variant data and validate
        $('form').on('submit', function(e) {
            // Skip variant validation if product type is service
            const productType = $('input[name="product_type"]:checked').val();
            if (productType === 'service') {
                // Disable all variant inputs before submission
                $('.product-variants-section input, .product-variants-section select').prop('disabled', true);
                return true; // Allow form to submit
            }
            
            if ($('#enable_variants').is(':checked')) {
                // Check if at least one variant row exists
                const variantRows = $('#variants-tbody tr');
                if (variantRows.length === 0) {
                    e.preventDefault();
                    alert('Please add at least one variant when variants are enabled.');
                    return false;
                }
                
                // Ensure variants are properly indexed
                let index = 0;
                let hasValidVariant = false;
                
                variantRows.each(function() {
                    const $row = $(this);
                    const sizeId = $row.find('select.variant-size').val();
                    const colorId = $row.find('select.variant-color').val();
                    const sellingPrice = $row.find('input[name*="[selling_price]"]').val();
                    
                    // Check if this variant has at least selling price
                    if (sellingPrice && sellingPrice > 0) {
                        hasValidVariant = true;
                    }
                    
                    // Re-index all inputs and selects in this row
                    $row.find('input, select').each(function() {
                        const name = $(this).attr('name');
                        if (name) {
                            $(this).attr('name', name.replace(/variants\[\d+\]/, `variants[${index}]`));
                        }
                    });
                    index++;
                });
                
                if (!hasValidVariant) {
                    e.preventDefault();
                    alert('Please ensure at least one variant has a selling price.');
                    return false;
                }
            }
        });
        */
    </script>

    <script src="{{ asset('assets/backend_assets/js/product-category-cascade.js') }}?v={{ @filemtime(public_path('assets/backend_assets/js/product-category-cascade.js')) }}"></script>
    <script>
        // Parent Category > Category > Sub Category: each list shows only the chosen level's items.
        var categoryCascade = initProductCategoryCascade({
            parent: '#parent_product_category_id',
            category: '#product_category_id',
            sub: '#product_sub_category_id',
            selectedCategory: @json(old('product_category_id', $product->product_category_id)),
            selectedSub: @json(old('product_sub_category_id', $product->product_sub_category_id)),
            categories: @json($product_categories->map(fn ($c) => ['id' => $c->id, 'name' => $c->product_category_name, 'parent' => $c->parent_product_category_id])->values()),
            subCategories: @json($product_sub_categories->map(fn ($s) => ['id' => $s->id, 'name' => $s->product_sub_category_name, 'category' => $s->product_category_id])->values())
        });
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

            initQuickAddModal({
                modalId: 'addProductCategoryModal',
                formId: 'addProductCategoryModal-form',
                errorsId: 'addProductCategoryModal-errors',
                url: "{{ route('product_categories.store-ajax') }}",
                targetSelectId: 'product_category_id',
                buildOption: function(response) {
                    return { value: response.product_category.id, text: response.product_category.name };
                },
                onSuccess: function(response) { categoryCascade.addCategory(response.product_category); }
            });

            initQuickAddModal({
                modalId: 'addProductSubCategoryModal',
                formId: 'addProductSubCategoryModal-form',
                errorsId: 'addProductSubCategoryModal-errors',
                url: "{{ route('product_sub_categories.store-ajax') }}",
                targetSelectId: 'product_sub_category_id',
                buildOption: function(response) {
                    return { value: response.product_sub_category.id, text: response.product_sub_category.name };
                },
                onSuccess: function(response) { categoryCascade.addSubCategory(response.product_sub_category); }
            });
            // The sub category modal starts on the category chosen in the form.
            $('#addProductSubCategoryModal').on('show.bs.modal', function() {
                $('#modal_sub_product_category_id').val(categoryCascade.currentCategory() || '').trigger('change');
            });

            initQuickAddModal({
                modalId: 'addBrandModal',
                formId: 'addBrandModal-form',
                errorsId: 'addBrandModal-errors',
                url: "{{ route('brands.store-ajax') }}",
                targetSelectId: 'brand_id',
                buildOption: function(response) {
                    return { value: response.brand.id, text: response.brand.brand_name };
                }
            });

            initQuickAddModal({
                modalId: 'addSupplierModal',
                formId: 'addSupplierModal-form',
                errorsId: 'addSupplierModal-errors',
                url: "{{ route('suppliers.store-ajax') }}",
                targetSelectId: 'supplier_id',
                buildOption: function(response) {
                    return { value: response.supplier.id, text: response.supplier.supplier_name };
                }
            });

            initQuickAddModal({
                modalId: 'addUnitModal',
                formId: 'addUnitModal-form',
                errorsId: 'addUnitModal-errors',
                url: "{{ route('units.store-ajax') }}",
                targetSelectId: 'unit_id',
                buildOption: function(response) {
                    return { value: response.unit.id, text: response.unit.unit_name };
                }
            });

            /* Branches are out of the product/stock workflow for now.
            initQuickAddModal({
                modalId: 'addBranchModal',
                formId: 'addBranchModal-form',
                errorsId: 'addBranchModal-errors',
                url: "{{ route('branches.store-ajax') }}",
                targetSelectId: 'branch_id',
                buildOption: function(response) {
                    return { value: response.branch.id, text: response.branch.branch_name };
                }
            }); */
        });
    </script>
@endsection
