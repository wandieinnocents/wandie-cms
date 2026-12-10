<?php

namespace App\Http\Controllers\Api\Platform;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Services\Api\ApiResponse;
use App\Services\Platform\TenantBackups;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use RuntimeException;

/** Platform API: a site's backups (database + files, one zip each). */
class TenantBackupController extends Controller
{
    public function __construct(private TenantBackups $backups) {}

    public function index(Tenant $tenant)
    {
        return ApiResponse::success(array_map(fn (array $b) => $this->present($b), $this->backups->list($tenant)));
    }

    public function store(Tenant $tenant)
    {
        $file = $this->backups->backup($tenant);

        return ApiResponse::success($this->present([
            'name' => basename($file), 'size' => filesize($file), 'created_at' => filemtime($file),
        ]), 'Backup created.', 201);
    }

    public function download(Tenant $tenant, string $backup)
    {
        try {
            $path = $this->backups->path($tenant, $backup);
        } catch (RuntimeException $e) {
            abort(404, $e->getMessage());
        }

        return response()->download($path, $tenant->getTenantKey().'-'.$backup);
    }

    /** Restores a backup. A safety backup of the current state is made first. Send confirm_id = the site id. */
    public function restore(Request $request, Tenant $tenant, string $backup)
    {
        $request->validate(['confirm_id' => ['required', Rule::in([$tenant->getTenantKey()])]], [
            'confirm_id.in' => 'Send the site id as confirm_id to confirm the restore.',
        ]);

        try {
            $this->backups->path($tenant, $backup);
        } catch (RuntimeException $e) {
            abort(404, $e->getMessage());
        }

        $safety = $this->backups->backup($tenant);
        $this->backups->restore($tenant, $backup);

        return ApiResponse::success(['restored' => $backup, 'safety_backup' => basename($safety)],
            "Restored {$backup}. The previous state was saved as ".basename($safety).'.');
    }

    private function present(array $backup): array
    {
        return [
            'name' => $backup['name'],
            'size_bytes' => $backup['size'],
            'created_at' => date(DATE_ATOM, $backup['created_at']),
        ];
    }
}
