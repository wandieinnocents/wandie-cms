<?php

namespace App\Services\Admin\Sales;

use App\Models\Order;
use App\Services\Admin\AdminRecordService;
use App\Services\Website\Shop\OrderService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

/** Online orders from the website. The API can change their status and notes. */
class OrderRecordService extends AdminRecordService
{
    protected string $key = 'orders';

    protected string $model = Order::class;

    protected string $permission = 'order';

    protected ?int $moduleId = OrderService::MODULE;

    protected array $detail = ['items'];

    protected array $filters = ['status' => 'status', 'payment_status' => 'payment_status', 'payment_method' => 'payment_method'];

    protected array $search = ['order_number', 'first_name', 'last_name', 'phone', 'email', 'company'];

    protected array $sortable = ['id', 'total', 'created_at'];

    protected array $hidden = ['ip_address'];

    protected array $actions = ['edit', 'delete'];

    protected function rules(?Model $record): array
    {
        return [
            'status' => ['required', Rule::in(array_keys(Order::STATUSES))],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
