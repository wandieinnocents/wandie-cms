<?php

namespace App\Services\Admin\Organisation;

use App\Models\Branch;
use App\Models\User;
use App\Services\Admin\AdminRecordService;
use App\Services\Branches\BranchService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/** Branches. */
class BranchRecordService extends AdminRecordService
{
    protected string $key = 'branches';

    protected string $model = Branch::class;

    protected string $permission = 'branch';

    /** Trash permissions, as on the admin screen. */
    protected array $trash = ['trash' => 'view-inactive-branches', 'restore' => 'view-inactive-branches', 'force-delete' => 'branch-delete'];

    protected array $filters = ['status' => 'branch_status'];

    protected array $search = ['branch_name', 'branch_code', 'branch_address'];

    protected array $sortable = ['id', 'branch_name', 'created_at'];

    public function store(Request $request, User $user): Model
    {
        return app(BranchService::class)->create_branch($request);
    }

    public function change(Model $record, Request $request, User $user): Model
    {
        return app(BranchService::class)->update_branch($request, $record->getKey());
    }

    public function remove(Model $record, User $user): void
    {
        app(BranchService::class)->delete_branch($record->getKey());
    }
}
