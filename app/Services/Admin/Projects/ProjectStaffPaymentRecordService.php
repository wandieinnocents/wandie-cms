<?php

namespace App\Services\Admin\Projects;

use App\Models\ProjectStaffPayment;
use App\Services\Admin\AdminRecordService;
use Illuminate\Database\Eloquent\Model;

/** Payments made to staff on a project (against their budget). */
class ProjectStaffPaymentRecordService extends AdminRecordService
{
    protected string $key = 'project-staff-payments';

    protected string $model = ProjectStaffPayment::class;

    protected string $permission = 'project-staff-payment';

    protected ?int $moduleId = 17;

    protected array $filters = ['project' => 'project_id', 'staff' => 'staff_id'];

    protected array $sort = ['payment_date' => 'desc', 'id' => 'desc'];

    protected array $sortable = ['id', 'payment_date', 'amount_paid', 'created_at'];

    protected function rules(?Model $record): array
    {
        return [
            'project_id' => ['required', 'integer', 'exists:projects,id'],
            'staff_id' => ['required', 'integer', 'exists:users,id'],
            'amount_paid' => ['required', 'numeric', 'min:0'],
            'payment_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
