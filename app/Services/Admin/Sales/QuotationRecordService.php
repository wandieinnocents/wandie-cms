<?php

namespace App\Services\Admin\Sales;

use App\Models\Quotation;
use App\Services\Admin\AdminRecordService;
use App\Services\Website\Shop\QuotationService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

/** Quotation requests. The API can change their status and notes. */
class QuotationRecordService extends AdminRecordService
{
    protected string $key = 'quotations';

    protected string $model = Quotation::class;

    protected string $permission = 'quotation';

    protected ?int $moduleId = QuotationService::MODULE;

    protected array $filters = ['status' => 'status'];

    protected array $search = ['quotation_number', 'name', 'company', 'phone', 'email'];

    protected array $sortable = ['id', 'created_at', 'valid_until'];

    protected array $hidden = ['ip_address'];

    protected array $actions = ['edit', 'delete'];

    protected function rules(?Model $record): array
    {
        return [
            'status' => ['required', Rule::in(array_keys(Quotation::STATUSES))],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
