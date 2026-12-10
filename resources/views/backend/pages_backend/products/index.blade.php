@extends('backend.layouts_backend.master2')

@section('title')
    All Products ({{ $products->count() }})
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">All Products ({{ $products->count() }})</h4>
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

            @if (Auth::user()->can('view-inactive-products'))
                <a href="{{ route('products.inactive_products') }}"><button type="button"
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

    {{-- search form --}}
    @include('backend.pages_backend.products.includes.search_products_form')
    {{-- end search form --}}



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
                                @if (is_array($product_create_form_fields_values))
                                    @if (in_array(2, $product_create_form_fields_values ?? ''))
                                        <th>Product Stock</th>
                                    @endif
                                @endif

                                <th style="min-width: 180px; width: 180px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($products as $key => $product)
                                <tr>
                                    <td>{{ $key + 1 ?? '' }}</td>
                                    <td>{{ $product->product_code ?? '' }}</td>
                                    <td style="max-width: 200px; min-width: 200px; word-wrap: break-word; overflow-wrap: break-word; word-break: break-word; white-space: normal;">{{ $product->product_name ?? '' }}</td>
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
                                            <td>
                                                {{-- Variants badge: switched off for now.
@if($product->hasVariants())
                                                    <span class="badge bg-info">{{ $product->product_variants->count() }} Variants</span>
                                                    <br><small>Total: {{ $product->total_stock_quantity }}</small>
                                                @else
                                                    {{ $product->product_stock_quantity ?? 0 }}
                                                @endif --}}
                                            </td>
                                        @endif
                                    @endif

                                    <td style="white-space: nowrap;">
                                        <div class="d-flex align-items-center flex-nowrap gap-1">
                                            @if (Auth::user()->can('product-show'))
                                                <a href="{{ route('products.show', $product->id) }}" class="btn btn-success btn-icon" title="View details" aria-label="View details">
                                                    <i class="btn-icon-prepend" data-feather="eye"></i>
                                                </a>
                                            @endif

                                            @if (Auth::user()->can('product-edit'))
                                                <a href="{{ route('products.edit', $product->id) }}">
                                                    <button type="button"
                                                        class="btn btn-primary btn-icon">
                                                        <i class="btn-icon-prepend" data-feather="edit"></i>
                                                    </button> </a>
                                            @endif

                                            @if (Auth::user()->can('product-delete'))
                                                <form action="{{ route('products.destroy', $product->id) }}"
                                                    method="post" class="delete-prompt-form d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="btn btn-danger btn-icon delete-prompt-btn-class">
                                                        <i class="btn-icon-prepend" data-feather="trash-2"></i>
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



@section('extra_scripts')
    <script>
        // all select2 ids
        $('.search_data,.add_more_select_ids').select2({
            width: '100%',
        });

        // make select2 better display in input fields //avoid overlap
        $('.select2-selection.select2-selection--single').css('height', 'calc(2.7rem)');
        $('.select2-selection.select2-selection--single').css('padding-top', '3px');
        $('.select2-selection__arrow').css('top', '10px');
    </script>

    {{-- search dynamic javascript --}}
    <script>
        $(document).ready(function() {
            function updateForm() {
                var selectedDate = $('#dates').val();
                $('#custom_date_group').hide();
                $('#start_date_group').hide();
                $('#end_date_group').hide();

                if (selectedDate === 'custom_date') {
                    $('#custom_date_group').show();
                } else if (selectedDate === 'custom_date_range') {
                    $('#start_date_group').show();
                    $('#end_date_group').show();
                }
            }

            $('#dates').change(updateForm);
            updateForm(); // Initial call to set the correct fields on page load
        });
    </script>

    {{-- end of dynamic search javascript --}}

    {{-- Product live search javascript --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const productSearchInput = document.getElementById('product_search');
            const productSearchResults = document.getElementById('product_search_results');
            const selectedProductId = document.getElementById('selected_product_id');
            let searchTimeout;

            // Product data from Laravel
            const products = @json($products);

            // If no products data, show a test message
            if (!products || products.length === 0) {
                productSearchResults.innerHTML = '<div class="p-2 text-muted">No products data available</div>';
            }

            // Function to format product name
            function formatProductName(product) {
                const productName = product.product_name || '';
                const productCode = product.product_code || '';
                const branchName = product.branch ? product.branch.branch_name : '';

                let displayName = productName;
                if (productCode) {
                    displayName += ` (${productCode})`;
                }
                if (branchName) {
                    displayName += ` - ${branchName}`;
                }

                return displayName;
            }

            // Function to search products
            function searchProducts(query) {
                if (!query || query.length < 2) {
                    productSearchResults.style.display = 'none';
                    return;
                }

                const filteredProducts = products.filter(product => {
                    const productName = (product.product_name || '').toLowerCase();
                    const productCode = (product.product_code || '').toLowerCase();
                    const searchQuery = query.toLowerCase();

                    return productName.includes(searchQuery) ||
                        productCode.includes(searchQuery);
                });

                displaySearchResults(filteredProducts);
            }

            // Function to display search results
            function displaySearchResults(products) {
                if (products.length === 0) {
                    productSearchResults.innerHTML = '<div class="p-2 text-muted">No products found</div>';
                } else {
                    const htmlContent = products.map(product => {
                        const formattedName = formatProductName(product);
                        return `<div class="product-result-item p-2 border-bottom" 
                        data-id="${product.id || ''}" 
                        data-name="${formattedName}"
                        style="cursor: pointer; transition: background-color 0.2s; color: #333; font-size: 14px;"
                        onmouseover="this.style.backgroundColor='#f8f9fa'"
                        onmouseout="this.style.backgroundColor='white'">
                       ${formattedName}
                   </div>`;
                    }).join('');

                    productSearchResults.innerHTML = htmlContent;
                }
                productSearchResults.style.display = 'block';
            }

            // Event listener for input
            productSearchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    searchProducts(this.value);
                }, 300); // Debounce search
            });

            // Event listener for clicking on search results
            productSearchResults.addEventListener('click', function(e) {
                if (e.target.classList.contains('product-result-item')) {
                    const id = e.target.getAttribute('data-id');
                    const name = e.target.getAttribute('data-name');

                    productSearchInput.value = name;
                    selectedProductId.value = id;
                    productSearchResults.style.display = 'none';
                }
            });

            // Hide results when clicking outside
            document.addEventListener('click', function(e) {
                if (!productSearchInput.contains(e.target) && !productSearchResults.contains(e.target)) {
                    productSearchResults.style.display = 'none';
                }
            });

            // Handle form submission - ensure we have the product ID value
            const searchForm = document.querySelector('form[action="{{ route('products.search') }}"]');
            if (searchForm) {
                searchForm.addEventListener('submit', function(e) {
                    // If product search has a value but no ID is selected, try to extract ID from the search
                    if (productSearchInput.value && !selectedProductId.value) {
                        // Try to find the product by name match
                        const searchValue = productSearchInput.value.toLowerCase();
                        const matchingProduct = products.find(product => {
                            const formattedName = formatProductName(product).toLowerCase();
                            return formattedName === searchValue;
                        });

                        if (matchingProduct) {
                            selectedProductId.value = matchingProduct.id;
                        }
                    }
                });
            }
        });
    </script>
    {{-- end of product live search javascript --}}
@endsection
