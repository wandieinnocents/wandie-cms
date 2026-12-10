@extends('backend.layouts_backend.master2')

@section('title')
    Add Purchase
@endsection

@section('extra_styles')
<style>
    .product-row {
        margin-bottom: 10px;
    }
</style>
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Add Purchase</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @if (Auth::user()->can('purchase-list'))
                <a href="{{ route('purchases.index') }}">
                    <button type="button" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="eye"></i>
                        View Purchases
                    </button>
                </a>
            @endif

            @include('backend.pages_backend.menu.partials.purchases_navigation')
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            {{-- Flash Messages --}}
            @if (session('messagedelete'))
                <div class="alert alert-danger alert-dismissible alert-label-icon label-arrow fade show mb-3" role="alert">
                    <i class="mdi mdi-block-helper label-icon"></i>
                    {{ session('messagedelete') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <form action="{{ route('purchases.store') }}" method="POST" id="purchaseForm">
                        @csrf

                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show">
                                <strong>Please fix the following errors:</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Supplier <span class="text-danger">*</span></label>
                                <select class="form-control select_searchable" name="supplier_id" required>
                                    <option value="">Select Supplier</option>
                                    @foreach ($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}">{{ $supplier->supplier_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Branch <span class="text-danger">*</span></label>
                                <select class="form-control select_searchable" name="branch_id" required>
                                    <option value="">Select Branch</option>
                                    @foreach ($branches as $branch)
                                        <option value="{{ $branch->id }}">{{ $branch->branch_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Purchase Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" name="purchase_date" value="{{ $now }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Purchase Status</label>
                                <select class="form-control" name="purchase_status">
                                    <option value="0">Ordered</option>
                                    <option value="1" selected>Received</option>
                                    <option value="2">Cancelled</option>
                                </select>
                            </div>
                        </div>

                        <hr>
                        <h5>Items</h5>
                        <div id="products-container">
                            <div class="product-row row mb-2">
                                <div class="col-md-4">
                                    <label class="form-label">Item</label>
                                    <select class="form-control product-select select_searchable" name="product_id[]" required>
                                        <option value="">Select Item</option>
                                        @foreach ($products as $product)
                                            <option value="{{ $product->id }}"
                                                data-price="{{ $product->product_cost_price ?? $product->product_selling_price ?? 0 }}"
                                                data-has-variants="{{ $product->hasVariants() ? '1' : '0' }}"
                                                data-variants="{{ $product->hasVariants() ? json_encode($product->product_variants->map(function($v) { return ['id' => $v->id, 'size' => $v->size ? $v->size->size_name : '', 'color' => $v->color ? $v->color->color_name : '', 'price' => $v->cost_price ?? $v->selling_price, 'stock' => $v->stock_quantity]; })) : '[]' }}"
                                                @if($priceTypeEnabled) data-price-types="{{ $product->product_prices->isNotEmpty() ? $product->product_prices->map(fn($pp) => ['id' => $pp->price_type_id, 'name' => $pp->priceType->name, 'price' => (float) $pp->price])->toJson() : '[]' }}" @endif>
                                                {{ $product->product_name }}{{ $product->hasVariants() ? ' (Has Variants)' : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <select class="form-control variant-select mt-2" name="variant_id[]" style="display: none;">
                                        <option value="">Select Variant</option>
                                    </select>
                                    @if($priceTypeEnabled)
                                    <select class="form-control price-type-select mt-2" name="price_type_id[]" style="display: none;">
                                        <option value="">Select Price Type</option>
                                    </select>
                                    @endif
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Price</label>
                                    <input type="number" class="form-control price-input" name="price[]" step="0.01" min="0" required>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Quantity</label>
                                    <input type="number" class="form-control quantity-input" name="quantity[]" min="1" required>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Subtotal</label>
                                    <input type="text" class="form-control subtotal-input" readonly>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">&nbsp;</label>
                                    <button type="button" class="btn btn-danger btn-sm remove-product" style="display: none;">Remove</button>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <button type="button" class="btn btn-primary btn-sm" id="add-product">Add Item</button>
                        </div>

                        <hr>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Total Amount</label>
                                <input type="text" class="form-control" id="total_amount" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Discount Type</label>
                                <select class="form-control" name="discount_type" id="discount_type">
                                    <option value="fixed" selected>Fixed Amount</option>
                                    <option value="percentage">Percentage</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Discount</label>
                                <input type="number" class="form-control" name="purchase_discount" id="discount" value="0" step="0.01" min="0">
                                <small class="text-muted" id="discount_hint">Enter discount amount</small>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Final Total</label>
                                <input type="text" class="form-control" id="final_total" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Paid Amount</label>
                                <input type="number" class="form-control" name="paid_amount" id="paid_amount" value="0" step="0.01" min="0">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Balance</label>
                                <input type="text" class="form-control" id="balance" readonly>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Notes</label>
                            <textarea class="form-control" name="notes" rows="3"></textarea>
                        </div>

                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary">Save Purchase</button>
                            <a href="{{ route('purchases.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('extra_scripts')
<script>
$(document).ready(function() {
    // Initialize select2
    $('.select_searchable').select2({
        width: '100%',
    });

    // Handle product selection
    $(document).on('change', '.product-select', function() {
        const $row = $(this).closest('.product-row');
        const $option = $(this).find('option:selected');
        const price = parseFloat($option.data('price')) || 0;
        const hasVariants = $option.data('has-variants') == '1';
        const variants = $option.data('variants') || [];
        const priceTypes = $option.data('price-types') || [];
        const $priceTypeSelect = $row.find('.price-type-select');

        if ($priceTypeSelect.length) {
            if (priceTypes.length > 0) {
                $priceTypeSelect.show().html('<option value="">Select Price Type</option>');
                priceTypes.forEach(function(pt) {
                    $priceTypeSelect.append(`<option value="${pt.id}" data-price="${pt.price}">${pt.name}</option>`);
                });
                let retail = priceTypes.find(pt => (pt.name || '').toLowerCase() === 'retail') || priceTypes[0];
                $priceTypeSelect.val(retail.id);
                $row.find('.price-input').val(retail.price);
            } else {
                $priceTypeSelect.hide().html('<option value="">Select Price Type</option>');
            }
        }

        // Handle variants
        const $variantSelect = $row.find('.variant-select');
        if (hasVariants && variants.length > 0) {
            $variantSelect.show().empty().append('<option value="">Select Variant</option>');
            variants.forEach(function(variant) {
                const variantText = (variant.size ? 'Size: ' + variant.size : '') +
                                  (variant.color ? (variant.size ? ', ' : '') + 'Color: ' + variant.color : '');
                $variantSelect.append(`<option value="${variant.id}" data-price="${variant.price}">${variantText} - ${variant.price}</option>`);
            });
        } else {
            $variantSelect.hide();
            if (priceTypes.length === 0) {
                $row.find('.price-input').val(price);
            }
        }

        calculateSubtotal($row);
    });

    // Handle variant selection
    $(document).on('change', '.variant-select', function() {
        const $row = $(this).closest('.product-row');
        const $option = $(this).find('option:selected');
        const price = parseFloat($option.data('price')) || 0;
        $row.find('.price-input').val(price);
        calculateSubtotal($row);
    });

    // Handle price type selection
    $(document).on('change', '.price-type-select', function() {
        const $row = $(this).closest('.product-row');
        const $option = $(this).find('option:selected');
        const price = $option.data('price');
        if (price !== undefined && price !== '') {
            $row.find('.price-input').val(price);
        }
        calculateSubtotal($row);
    });

    // Calculate subtotal
    function calculateSubtotal($row) {
        const price = parseFloat($row.find('.price-input').val()) || 0;
        const quantity = parseFloat($row.find('.quantity-input').val()) || 0;
        const subtotal = price * quantity;
        $row.find('.subtotal-input').val(subtotal.toFixed(2));
        calculateTotals();
    }

    // Calculate totals
    function calculateTotals() {
        let total = 0;
        $('.subtotal-input').each(function() {
            total += parseFloat($(this).val()) || 0;
        });

        const discountType = $('#discount_type').val();
        const discount = parseFloat($('#discount').val()) || 0;
        let discountAmount = 0;
        
        if (discountType === 'percentage') {
            discountAmount = (total * discount) / 100;
            $('#discount_hint').text('Enter discount percentage (0-100)');
        } else {
            discountAmount = discount;
            $('#discount_hint').text('Enter discount amount');
        }
        
        const finalTotal = total - discountAmount;
        const paidAmount = parseFloat($('#paid_amount').val()) || 0;
        const balance = finalTotal - paidAmount;

        $('#total_amount').val(total.toFixed(2));
        $('#final_total').val(finalTotal.toFixed(2));
        $('#balance').val(balance.toFixed(2));
    }

    // Handle quantity and price changes
    $(document).on('input', '.quantity-input, .price-input', function() {
        const $row = $(this).closest('.product-row');
        calculateSubtotal($row);
    });

    // Handle discount type, discount and paid amount changes
    $('#discount_type, #discount, #paid_amount').on('change input', function() {
        calculateTotals();
    });

    // Add product row
    $('#add-product').on('click', function() {
        const $firstRow = $('.product-row').first();
        
        // Destroy select2 on the original row's selects before cloning
        $firstRow.find('.select_searchable').select2('destroy');
        
        // Clone the row
        const $newRow = $firstRow.clone();
        
        // Reset all values
        $newRow.find('.product-select').val('').trigger('change');
        $newRow.find('.variant-select').val('').empty().append('<option value="">Select Variant</option>').hide();
        $newRow.find('.price-type-select').val('').empty().append('<option value="">Select Price Type</option>').hide();
        $newRow.find('.price-input').val('');
        $newRow.find('.quantity-input').val('');
        $newRow.find('.subtotal-input').val('');
        
        // Show remove button
        $newRow.find('.remove-product').show();
        
        // Reinitialize select2 on the original row
        $firstRow.find('.select_searchable').select2({ width: '100%' });
        
        // Append new row
        $('#products-container').append($newRow);
        
        // Initialize select2 on the new row
        $newRow.find('.select_searchable').select2({ width: '100%' });
        
        // Make sure variant select is hidden
        $newRow.find('.variant-select').hide();
    });

    // Remove product row
    $(document).on('click', '.remove-product', function() {
        if ($('.product-row').length > 1) {
            $(this).closest('.product-row').remove();
            calculateTotals();
        }
    });

    // Initial calculation
    calculateTotals();
});
</script>
@endsection
