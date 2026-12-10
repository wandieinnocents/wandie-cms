@extends('backend.layouts_backend.master2')

@section('title')
    Edit Purchase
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
            <h4 class="mb-3 mb-md-0">Edit Purchase</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            <a href="{{ route('purchases.index') }}">
                <button type="button" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="eye"></i>
                    View Purchases
                </button>
            </a>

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
                    <form action="{{ route('purchases.update', $purchase->id) }}" method="POST" id="purchaseForm">
                        @csrf
                        @method('PUT')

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
                                        <option value="{{ $supplier->id }}" {{ $purchase->supplier_id == $supplier->id ? 'selected' : '' }}>
                                            {{ $supplier->supplier_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Branch <span class="text-danger">*</span></label>
                                <select class="form-control select_searchable" name="branch_id" required>
                                    <option value="">Select Branch</option>
                                    @foreach ($branches as $branch)
                                        <option value="{{ $branch->id }}" {{ $purchase->branch_id == $branch->id ? 'selected' : '' }}>
                                            {{ $branch->branch_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Purchase Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" name="purchase_date" value="{{ $purchase->purchase_date ? $purchase->purchase_date->format('Y-m-d') : $now }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Purchase Status</label>
                                <select class="form-control" name="purchase_status">
                                    <option value="0" {{ $purchase->purchase_status == 0 ? 'selected' : '' }}>Ordered</option>
                                    <option value="1" {{ $purchase->purchase_status == 1 ? 'selected' : '' }}>Received</option>
                                    <option value="2" {{ $purchase->purchase_status == 2 ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </div>
                        </div>

                        <hr>
                        <h5>Items</h5>
                        <div id="products-container">
                            @foreach ($existing_products as $index => $product)
                                <div class="product-row row mb-2">
                                    <div class="col-md-4">
                                        <label class="form-label">Item</label>
                                        <select class="form-control product-select select_searchable" name="product_id[]" required>
                                            <option value="">Select Item</option>
                                            @foreach ($products as $prod)
                                                <option value="{{ $prod->id }}"
                                                    {{ $product['product_id'] == $prod->id ? 'selected' : '' }}
                                                    data-price="{{ $prod->product_cost_price ?? $prod->product_selling_price ?? 0 }}"
                                                    data-has-variants="{{ $prod->hasVariants() ? '1' : '0' }}"
                                                    data-variants="{{ $prod->hasVariants() ? json_encode($prod->product_variants->map(function($v) { return ['id' => $v->id, 'size' => $v->size ? $v->size->size_name : '', 'color' => $v->color ? $v->color->color_name : '', 'price' => $v->cost_price ?? $v->selling_price, 'stock' => $v->stock_quantity]; })) : '[]' }}"
                                                    @if($priceTypeEnabled) data-price-types="{{ $prod->product_prices->isNotEmpty() ? $prod->product_prices->map(fn($pp) => ['id' => $pp->price_type_id, 'name' => $pp->priceType->name, 'price' => (float) $pp->price])->toJson() : '[]' }}" @endif>
                                                    {{ $prod->product_name }}{{ $prod->hasVariants() ? ' (Has Variants)' : '' }}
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
                                        <input type="number" class="form-control price-input" name="price[]" value="{{ $product['price'] ?? 0 }}" step="0.01" min="0" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Quantity</label>
                                        <input type="number" class="form-control quantity-input" name="quantity[]" value="{{ $product['quantity'] ?? 1 }}" min="1" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Subtotal</label>
                                        <input type="text" class="form-control subtotal-input" value="{{ ($product['price'] ?? 0) * ($product['quantity'] ?? 1) }}" readonly>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">&nbsp;</label>
                                        <button type="button" class="btn btn-danger btn-sm remove-product" {{ count($existing_products) == 1 ? 'style="display:none;"' : '' }}>Remove</button>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mb-3">
                            <button type="button" class="btn btn-primary btn-sm" id="add-product">Add Item</button>
                        </div>

                        <hr>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Total Amount</label>
                                <input type="text" class="form-control" id="total_amount" value="{{ $purchase->purchase_total_amount ?? 0 }}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Discount Type</label>
                                <select class="form-control" name="discount_type" id="discount_type">
                                    <option value="fixed" {{ ($purchase->discount_type ?? 'fixed') == 'fixed' ? 'selected' : '' }}>Fixed Amount</option>
                                    <option value="percentage" {{ ($purchase->discount_type ?? 'fixed') == 'percentage' ? 'selected' : '' }}>Percentage</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Discount</label>
                                <input type="number" class="form-control" name="purchase_discount" id="discount" value="{{ $purchase->purchase_discount ?? 0 }}" step="0.01" min="0">
                                <small class="text-muted" id="discount_hint">Enter discount amount</small>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Final Total</label>
                                <input type="text" class="form-control" id="final_total" value="{{ $purchase->purchase_final_total ?? 0 }}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Paid Amount</label>
                                <input type="number" class="form-control" name="paid_amount" id="paid_amount" value="{{ $purchase->paid_amount ?? 0 }}" step="0.01" min="0" readonly style="background-color:#f0f4fa;">
                                <small class="text-muted">This amount is automatically updated when you add installment payments</small>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Balance</label>
                                <input type="text" class="form-control" id="balance" value="{{ $purchase->balance ?? 0 }}" readonly>
                            </div>
                        </div>

                        {{-- Installment Payment Tracking --}}
                        @if (isset($installments) && $installments->count() > 0)
                            <div class="mb-3">
                                <div class="accordion" id="installmentsAccordion">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="headingInstallments">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapseInstallments"
                                                aria-expanded="false" aria-controls="collapseInstallments"
                                                style="background-color:#071d3e; color:#ffffff;">
                                                Previous Installment Payments ({{ $installments->count() }})
                                            </button>
                                        </h2>
                                        <div id="collapseInstallments" class="accordion-collapse collapse"
                                            aria-labelledby="headingInstallments" data-bs-parent="#installmentsAccordion">
                                            <div class="accordion-body p-0">
                                                <ul class="list-group list-group-flush">
                                                    @foreach ($installments as $installment)
                                                        @php $installmentIndex = $loop->iteration; @endphp
                                                        <li class="list-group-item">
                                                            <small>
                                                                <strong>{{ $installmentIndex }}.</strong>
                                                                {{ short_date($installment->installment_date) }} -
                                                                <strong>UGX {{ number_format($installment->installment_amount, 2) }}</strong>
                                                                @if($installment->createdBy)
                                                                    <br><span class="text-muted">Recorded by: {{ $installment->createdBy->first_name ?? '' }} {{ $installment->createdBy->last_name ?? '' }}</span>
                                                                @endif
                                                            </small>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if ($purchase->balance > 0)
                            <div class="mb-3" style="background-color: #f0f4fa; padding: 15px; border-radius: 5px;">
                                <h6 class="mb-3"><i class="btn-icon-prepend" data-feather="plus-circle"></i> Add Installment Payment</h6>
                                
                                <div class="row mb-2">
                                    <div class="col-md-6">
                                        <label class="form-label">Installment Amount (UGX)</label>
                                        <input type="number" name="installment_amount" placeholder="Enter installment amount"
                                            class="form-control" min="0" step="0.01" max="{{ $purchase->balance }}">
                                        <small class="text-muted">Maximum: {{ number_format($purchase->balance, 2) }} UGX</small>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Installment Date</label>
                                        <input type="date" name="installment_date"
                                            value="{{ get_todays_date() ?? '' }}" placeholder="Enter Installment Date"
                                            class="form-control">
                                    </div>
                                </div>
                            </div>
                        @endif
                        {{-- End of Installment Payments --}}

                        <div class="mb-3">
                            <label class="form-label">Notes</label>
                            <textarea class="form-control" name="notes" rows="3">{{ $purchase->notes }}</textarea>
                        </div>

                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary">Update Purchase</button>
                            <a href="{{ route('purchases.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('extra_scripts')
<script src="{{ asset('assets/backend_assets/bower_components/select2/select2.min.js') }}"></script>
<script>
$(document).ready(function() {
    $('.select_searchable').select2({ width: '100%' });
    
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
    
    // Same JavaScript as create view for calculations
    function calculateSubtotal($row) {
        const price = parseFloat($row.find('.price-input').val()) || 0;
        const quantity = parseFloat($row.find('.quantity-input').val()) || 0;
        const subtotal = price * quantity;
        $row.find('.subtotal-input').val(subtotal.toFixed(2));
        calculateTotals();
    }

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

    $(document).on('input', '.quantity-input, .price-input', function() {
        calculateSubtotal($(this).closest('.product-row'));
    });

    // Handle discount type, discount and paid amount changes
    $('#discount_type, #discount, #paid_amount').on('change input', function() {
        calculateTotals();
    });
    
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
    $(document).on('click', '.remove-product', function() {
        if ($('.product-row').length > 1) {
            $(this).closest('.product-row').remove();
            calculateTotals();
        }
    });
    calculateTotals();
});
</script>
@endsection
