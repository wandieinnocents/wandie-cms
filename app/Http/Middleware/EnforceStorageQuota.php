<?php

namespace App\Http\Middleware;

use App\Services\Platform\PlanLimits;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

/**
 * Rejects a request whose uploaded files would take the tenant over its plan's
 * storage (config/plans.php). One check for every upload: admin screens, the
 * content API and public forms.
 */
class EnforceStorageQuota
{
    public function __construct(private PlanLimits $limits) {}

    public function handle(Request $request, Closure $next)
    {
        if ($request->files->count() > 0) {
            $bytes = 0;
            $files = $request->allFiles();
            array_walk_recursive($files, function ($file) use (&$bytes) {
                if ($file instanceof UploadedFile) {
                    $bytes += (int) $file->getSize();
                }
            });

            $this->limits->assertStorageAvailable($bytes);
        }

        return $next($request);
    }
}
