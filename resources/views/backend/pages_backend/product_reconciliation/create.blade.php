@extends('backend.layouts_backend.master2')

@section('title')
    Add Product Reconciliation
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> Add Product Reconciliation </h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @if (Auth::user()->can('view-product-stock-reconciliations'))
                <a href="{{ route('product_stock_reconciliation.index') }}"><button type="button"
                        class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="eye"></i>
                        View Reconciliations
                    </button>
                </a>
            @endif

            @include('backend.pages_backend.menu.partials.stores_navigation')

        </div>
    </div>
    <hr>

    {{-- end header --}}


    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body" style="padding-top:60px;padding-bottom:60px;">

                    <form action="{{ route('product_stock_reconciliation.store') }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <label for="" class="form-label"> Product </label>
                                <select name="product_id" id="select_product_id" class="form-select search_field">
                                    <option value=""> -- Select --</option>
                                    @foreach ($products as $key => $product)
                                        <option value="{{ $product->id }}"
                                            {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                            {{ $product->product_name }} </option>
                                    @endforeach
                                </select>


                                <br>

                                {{--  validation --}}
                                @if ($errors->has('product_id'))
                                    <div class="alert alert-danger" role="alert">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="feather feather-alert-circle">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <line x1="12" y1="8" x2="12" y2="12"></line>
                                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                        </svg>
                                        {{ $errors->first('product_id') }}
                                    </div>
                                @endif

                            </div>
{{-- Branches are out of the product/stock workflow for now.

                            <div class="col-md-6">
                                <label for="" class="form-label"> Branch </label>
                                <select name="branch_id" id="" class="form-select search_field">
                                    <option value=""> -- Select --</option>
                                    @foreach ($branches as $key => $branch)
                                        <option value="{{ $branch->id }}" @selected($company_info->branch_id == $branch->id ?? '')>
                                            {{ $branch->branch_name }} </option>
                                    @endforeach
                                </select>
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




                        </div><br>

                        {{-- Variant Selector (shown when product has variants) --}}
                        <div class="row" id="variant-selector-row" style="display: none;">
                            <div class="col-md-12">
                                <label for="" class="form-label"> Product Variant </label>
                                <select name="variant_id" id="select_variant_id" class="form-select search_field">
                                    <option value=""> -- Select Variant --</option>
                                </select>
                                <br>
                                <small class="text-muted">Select a variant if this product has variants. Leave empty for products without variants.</small>

                                {{--  validation --}}
                                @if ($errors->has('variant_id'))
                                    <div class="alert alert-danger" role="alert">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="feather feather-alert-circle">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <line x1="12" y1="8" x2="12" y2="12"></line>
                                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                        </svg>
                                        {{ $errors->first('variant_id') }}
                                    </div>
                                @endif

                            </div>
                        </div><br>

                        <div class="row">
                            <div class="col-md-3">
                                <label for="" class="form-label"> System Stock </label>
                                <input type="number" id="selected_product_system_stock" name="system_stock"
                                    placeholder="Enter system stock" class="form-control" readonly>
                                <br>

                                {{--  validation --}}
                                @if ($errors->has('system_stock'))
                                    <div class="alert alert-danger" role="alert">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="feather feather-alert-circle">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <line x1="12" y1="8" x2="12" y2="12"></line>
                                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                        </svg>
                                        {{ $errors->first('system_stock') }}
                                    </div>
                                @endif

                            </div>

                            <div class="col-md-3">
                                <label for="" class="form-label"> Physical Stock </label>
                                <input type="number" name="physical_stock" value="" id="physical_stock_value"
                                    placeholder="Enter system stock" class="form-control">
                                <br>

                                {{--  validation --}}
                                @if ($errors->has('physical_stock'))
                                    <div class="alert alert-danger" role="alert">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="feather feather-alert-circle">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <line x1="12" y1="8" x2="12" y2="12"></line>
                                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                        </svg>
                                        {{ $errors->first('physical_stock') }}
                                    </div>
                                @endif

                            </div>

                            <div class="col-md-3">
                                <label for="" class="form-label"> Variance </label>
                                <input type="number" name="variance" id="variance_value" value=""
                                    placeholder="Enter variance" class="form-control" readonly>
                                <br>

                                {{--  validation --}}
                                @if ($errors->has('variance'))
                                    <div class="alert alert-danger" role="alert">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="feather feather-alert-circle">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <line x1="12" y1="8" x2="12" y2="12"></line>
                                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                        </svg>
                                        {{ $errors->first('variance') }}
                                    </div>
                                @endif

                            </div>

                            <div class="col-md-3">
                                <label for="" class="form-label"> Adjustment Type </label>
                                <select name="adjustment_type" id="" class="form-select search_field">
                                    <option value=""> -- Select --</option>
                                    <option value="1" {{ old('adjustment_type') == 1 ? 'selected' : '' }}> Addition
                                    </option>
                                    <option value="2" {{ old('adjustment_type') == 2 ? 'selected' : '' }}>
                                        Subtraction
                                    </option>
                                </select>

                                {{--  validation --}}
                                @if ($errors->has('adjustment_type'))
                                    <div class="alert alert-danger" role="alert">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="feather feather-alert-circle">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <line x1="12" y1="8" x2="12" y2="12"></line>
                                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                        </svg>
                                        {{ $errors->first('adjustment_type') }}
                                    </div>
                                @endif

                            </div>


                        </div> <br>


                        <div class="row">
                            <div class="col-md-6">
                                <label for="" class="form-label"> New System Stock </label>
                                <input type="number" name="adjusted_stock" id="adjusted_stock_new_stock_value"
                                    value="{{ old('adjusted_stock') }}" placeholder="Enter adjusted stock"
                                    class="form-control" readonly>
                                <br>

                                {{--  validation --}}
                                @if ($errors->has('adjusted_stock'))
                                    <div class="alert alert-danger" role="alert">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="feather feather-alert-circle">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <line x1="12" y1="8" x2="12" y2="12"></line>
                                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                        </svg>
                                        {{ $errors->first('adjusted_stock') }}
                                    </div>
                                @endif

                            </div>

                            <div class="col-md-6">
                                <label for="" class="form-label"> Reconciliation Date </label>
                                <input type="date" name="reconciliation_date" value="{{ $now ?? '' }}"
                                    placeholder="Enter system stock" class="form-control">
                                <br>

                                {{--  validation --}}
                                @if ($errors->has('reconciliation_date'))
                                    <div class="alert alert-danger" role="alert">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="feather feather-alert-circle">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <line x1="12" y1="8" x2="12" y2="12"></line>
                                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                        </svg>
                                        {{ $errors->first('reconciliation_date') }}
                                    </div>
                                @endif

                            </div>

                        </div> <br>

                        <div class="row">
                            <div class="col-md-6">
                                <label for="" class="form-label"> Adjustment Reason </label>
                                <textarea name="adjustment_reason" rows="8" placeholder="Enter Adjustment reason" class="form-control">{{ old('adjustment_reason') }}</textarea>

                                <br>

                                {{--  validation --}}
                                @if ($errors->has('adjustment_reason'))
                                    <div class="alert alert-danger" role="alert">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="feather feather-alert-circle">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <line x1="12" y1="8" x2="12" y2="12"></line>
                                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                        </svg>
                                        {{ $errors->first('adjustment_reason') }}
                                    </div>
                                @endif

                            </div>

                            <div class="col-md-6">
                                <label for="" class="form-label"> Reconciliation Notes </label>
                                <textarea name="reconciliation_notes" rows="8" placeholder="Enter Reconciliation notes" class="form-control">{{ old('reconciliation_notes') }}</textarea>

                                <br>

                                {{--  validation --}}
                                @if ($errors->has('reconciliation_notes'))
                                    <div class="alert alert-danger" role="alert">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="feather feather-alert-circle">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <line x1="12" y1="8" x2="12" y2="12"></line>
                                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                        </svg>
                                        {{ $errors->first('reconciliation_notes') }}
                                    </div>
                                @endif

                            </div>

                        </div> <br>


                        {{-- <button type="submit" class="btn btn-primary">Add Permission</button> --}}
                        <button type="submit" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                            <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                            Reconcile Stock
                        </button>

                    </form>
                </div>

            </div>

        </div>

    </div>
@endsection




@section('extra_scripts')
    <script>
        // all select2 ids
        $('.search_field,.add_more_select_ids').select2({
            width: '100%',
        });

        // make select2 better display in input fields //avoid overlap
        $('.select2-selection.select2-selection--single').css('height', 'calc(2.85rem)');
        $('.select2-selection.select2-selection--single').css('padding-top', '3px');
        $('.select2-selection__arrow').css('top', '10px');
    </script>

    {{-- populate system stock to page via ajax --}}

    <script>
        $(document).ready(function() {
            $('#select_product_id').change(function() {
                let productId = $(this).val();

                if (productId) {
                    $.ajax({
                        url: "{{ route('products.get_product_details') }}",
                        type: "POST",
                        data: {
                            product_id: productId,
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            console.log(response);
                            
                            // Handle variants
                            if (response.has_variants && response.variants && response.variants.length > 0) {
                                // Show variant selector
                                $('#variant-selector-row').show();
                                
                                // Populate variant dropdown
                                let variantSelect = $('#select_variant_id');
                                variantSelect.empty();
                                variantSelect.append('<option value=""> -- Select Variant --</option>');
                                
                                response.variants.forEach(function(variant) {
                                    let displayText = variant.display_name || 
                                        (variant.size_name ? 'Size: ' + variant.size_name : '') + 
                                        (variant.color_name ? (variant.size_name ? ', ' : '') + 'Color: ' + variant.color_name : '');
                                    variantSelect.append('<option value="' + variant.id + '" data-stock="' + variant.stock_quantity + '">' + displayText + ' (Stock: ' + variant.stock_quantity + ')</option>');
                                });
                                
                                // Initialize select2 on variant dropdown
                                variantSelect.select2({
                                    width: '100%',
                                });
                                
                                // Reset system stock when variant changes
                                $('#select_variant_id').on('change', function() {
                                    let selectedVariant = $(this).find('option:selected');
                                    if (selectedVariant.val()) {
                                        $('#selected_product_system_stock').val(selectedVariant.data('stock') || 0);
                                    } else {
                                        $('#selected_product_system_stock').val(response.total_variant_stock || 0);
                                    }
                                    updateVariance();
                                });
                                
                                // Set default to total variant stock
                                $('#selected_product_system_stock').val(response.total_variant_stock || 0);
                            } else {
                                // Hide variant selector for products without variants
                                $('#variant-selector-row').hide();
                                $('#select_variant_id').val('').trigger('change');
                                $('#selected_product_system_stock').val(response.product_stock_quantity || 0);
                            }
                            
                            updateVariance();
                        },
                        error: function(xhr, status, error) {
                            console.error(xhr.responseText);
                        }
                    });
                }
            });


            //update variance when the physical stock is changed
            function updateVariance() {
                var system_stock = parseFloat($("#selected_product_system_stock").val()) || 0;
                var physical_stock = parseFloat($("#physical_stock_value").val()) || 0;

                if (physical_stock) {
                    $("#variance_value").val(physical_stock - system_stock);
                    $("#adjusted_stock_new_stock_value").val(physical_stock);
                }

            }

            // Detect changes in both fields
            $("#selected_product_system_stock").on("change input propertychange", updateVariance);
            $("#physical_stock_value").on("input", updateVariance);

            // Also trigger calculation when system stock value is set programmatically
            setInterval(function() {
                updateVariance();
            }, 500);




        });
    </script>

    <script>
        $(document).ready(function() {

        });
    </script>
@endsection
