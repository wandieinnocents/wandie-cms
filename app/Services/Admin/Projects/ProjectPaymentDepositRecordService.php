<?php

namespace App\Services\Admin\Projects;

use App\Models\ProjectPaymentDeposits;
use App\Models\User;
use App\Services\Admin\AdminRecordService;
use App\Services\Projects\ProjectPaymentDepositService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/** Payments received for projects. */
class ProjectPaymentDepositRecordService extends AdminRecordService
{
    protected string $key = 'project-payment-deposits';

    protected string $model = ProjectPaymentDeposits::class;

    protected string $permission = 'project-payment-deposit';

    protected ?int $moduleId = 17;

    protected array $filters = ['project' => 'project_id'];

    protected array $search = ['reference_code', 'payment_method'];

    protected array $sortable = ['id', 'payment_date', 'deposit_amount'];

    protected function rules(?Model $record): array
    {
        return [
            'project_id' => ['required', 'integer', 'exists:projects,id'],
            'deposit_amount' => ['required', 'numeric', 'min:0'],
            'payment_method' => ['nullable', 'string', 'max:255'],
            'payment_date' => ['required', 'date'],
            'received_by' => ['nullable'],
        ];
    }

    public function store(Request $request, User $user): Model
    {
        $this->validate($request, null);

        return app(ProjectPaymentDepositService::class)->store_project_payment_deposit($request);
    }

    public function change(Model $record, Request $request, User $user): Model
    {
        $this->validate($request, $record);

        return app(ProjectPaymentDepositService::class)->update_project_payment_deposit($request, $record->getKey());
    }

    public function remove(Model $record, User $user): void
    {
        app(ProjectPaymentDepositService::class)->delete_project_payment_deposit($record->getKey());
    }
}
