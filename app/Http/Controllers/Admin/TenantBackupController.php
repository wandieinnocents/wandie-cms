<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Services\Platform\TenantBackups;
use Illuminate\Http\Request;

/** Platform console: a tenant's backups. */
class TenantBackupController extends Controller
{
    public function __construct(private TenantBackups $backups) {}

    public function store(Tenant $tenant)
    {
        $file = $this->backups->backup($tenant);

        return back()->with('status', 'Backup '.basename($file).' created.');
    }

    public function download(Tenant $tenant, string $backup)
    {
        return response()->download($this->backups->path($tenant, $backup), $tenant->getTenantKey().'-'.$backup);
    }

    public function restore(Request $request, Tenant $tenant, string $backup)
    {
        $request->validate(['confirm_id' => ['required', 'in:'.$tenant->getTenantKey()]], [
            'confirm_id.in' => 'Type the tenant id exactly to confirm the restore.',
        ]);

        $safety = $this->backups->backup($tenant);
        $this->backups->restore($tenant, $backup);

        return back()->with('status', "Restored {$backup}. The previous state was saved as ".basename($safety).'.');
    }
}
