<?php

namespace App\Services\Admin\Organisation;

use App\Models\StaffPosition;
use App\Services\Admin\AdminRecordService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

/** Staff positions (job titles). */
class StaffPositionRecordService extends AdminRecordService
{
    protected string $key = 'staff-positions';

    protected string $model = StaffPosition::class;

    protected string $permission = 'staff-position';

    protected array $filters = ['status' => 'status'];

    protected array $search = ['name'];

    protected array $sortable = ['id', 'name'];

    protected function rules(?Model $record): array
    {
        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('staff_positions', 'name')->ignore($record?->getKey())],
            'status' => ['nullable'],
        ];
    }
}
