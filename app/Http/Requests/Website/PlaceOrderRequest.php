<?php

namespace App\Http\Requests\Website;

use App\Services\Website\Shop\OrderService;
use App\Services\Website\Site\FrontendContent;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Website checkout (POST /checkout and POST /api/v1/shop/orders). Only product ids
 * and quantities are taken from the client; prices come from the database.
 */
class PlaceOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** A switched-off shop answers 503 before the form is checked. */
    protected function prepareForValidation(): void
    {
        app(OrderService::class)->ensureEnabled();
    }

    public function rules(): array
    {
        $maxQty = (int) config('shop.max_quantity', 9999);
        $pickup = $this->input('delivery') === 'pickup';

        return [
            'customer.firstName' => ['required', 'string', 'max:120'],
            'customer.lastName' => ['required', 'string', 'max:120'],
            'customer.phone' => ['required', 'string', 'max:40', 'regex:/^[+0-9 ()\-]{9,18}$/'],
            'customer.email' => ['required', 'email', 'max:190'],
            'customer.company' => ['nullable', 'string', 'max:190'],
            'customer.address' => [$pickup ? 'nullable' : 'required', 'string', 'max:500'],
            'customer.city' => [$pickup ? 'nullable' : 'required', 'string', 'max:120'],
            'customer.notes' => ['nullable', 'string', 'max:2000'],
            'delivery' => ['required', 'in:delivery,pickup'],
            'payment' => ['required', 'string', Rule::in(array_column(app(FrontendContent::class)->paymentMethods(), 'slug'))],
            // A cart made with /api/v1/shop/cart, or the items themselves.
            'cart' => ['nullable', 'string', 'max:40'],
            'items' => ['required_without:cart', 'array', 'min:1', 'max:100'],
            'items.*.id' => ['required', 'string', 'regex:/^p\d+$/'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:'.$maxQty],
        ];
    }

    public function messages(): array
    {
        return [
            'customer.phone.regex' => 'Please enter a valid phone number.',
            'items.required_without' => 'Your cart is empty.',
        ];
    }

    public function attributes(): array
    {
        return [
            'customer.firstName' => 'first name', 'customer.lastName' => 'last name', 'customer.phone' => 'phone number',
            'customer.email' => 'email address', 'customer.address' => 'delivery address', 'customer.city' => 'town or city',
        ];
    }
}
