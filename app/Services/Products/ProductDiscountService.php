<?php

namespace App\Services\Products;

use App\Models\Product;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * A product's discount (Products > Discounts). Used by the admin screen and the
 * API (/api/v1/admin/product-discounts), so both validate and save the same way.
 */
class ProductDiscountService
{
    public function rules(Product $product, array $input): array
    {
        $price = (int) $product->product_selling_price;
        $type = $input['discount_type'] ?? null;

        return [
            'discount_category_id' => ['required', 'integer', Rule::exists('discount_categories', 'id')->whereNull('deleted_at')],
            'discount_type' => ['required', Rule::in(array_keys(Product::DISCOUNT_TYPES))],
            'discount_value' => array_values(array_filter(['required', 'integer', 'min:1',
                $type === 'percent' ? 'max:100' : null,
                $type === 'fixed' && $price > 0 ? 'max:'.($price - 1) : null])),
            'discount_starts_at' => ['nullable', 'date'],
            'discount_ends_at' => ['nullable', 'date', 'after_or_equal:discount_starts_at'],
        ];
    }

    /**
     * Validates $input and puts the discount on the product.
     *
     * @throws ValidationException
     */
    public function save(Product $product, array $input, ?int $userId): Product
    {
        $price = (int) $product->product_selling_price;

        $data = Validator::make($input, $this->rules($product, $input), [
            'discount_value.max' => ($input['discount_type'] ?? null) === 'fixed'
                ? 'A fixed discount must be less than the selling price (UGX '.number_format($price).').'
                : 'A percentage discount can be at most 100.',
        ])->validate();

        $product->forceFill([
            'discount_category_id' => (int) $data['discount_category_id'],
            'discount_type' => $data['discount_type'],
            'discount_value' => (int) $data['discount_value'],
            'discount_starts_at' => $data['discount_starts_at'] ?? null,
            'discount_ends_at' => $data['discount_ends_at'] ?? null,
        ]);
        $product->updated_by = $userId;
        $product->save();

        return $product;
    }

    /** Takes the discount off the product. */
    public function clear(Product $product, ?int $userId): Product
    {
        $product->forceFill(['discount_category_id' => null, 'discount_type' => null, 'discount_value' => null, 'discount_starts_at' => null, 'discount_ends_at' => null]);
        $product->updated_by = $userId;
        $product->save();

        return $product;
    }
}
