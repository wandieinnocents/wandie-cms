<?php

namespace App\Services\Admin\Sales;

use App\Models\PaymentMethod;
use App\Services\Admin\AdminRecordService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Payment methods offered at checkout. */
class PaymentMethodRecordService extends AdminRecordService
{
    protected string $key = 'payment-methods';

    protected string $model = PaymentMethod::class;

    protected string $permission = 'payment-method';

    protected array $filters = ['status' => 'status'];

    protected array $search = ['name', 'slug'];

    protected array $sortable = ['id', 'name'];

    protected function rules(?Model $record): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'alpha_dash', 'max:100', Rule::unique('payment_methods', 'slug')->ignore($record?->getKey())],
            'status' => ['nullable'],
        ];
    }

    /** A slug is made from the name when none is sent. */
    protected function validate(Request $request, ?Model $record): array
    {
        $data = parent::validate($request, $record);
        $data['slug'] = ! empty($data['slug'])
            ? strtolower($data['slug'])
            : ($record?->slug ?: PaymentMethod::uniqueSlug($data['name'], $record?->getKey()));

        return $data;
    }
}
