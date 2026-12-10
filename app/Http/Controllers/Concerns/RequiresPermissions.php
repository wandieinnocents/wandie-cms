<?php

namespace App\Http\Controllers\Concerns;

/**
 * Declares which permission each controller action needs, in one place:
 *
 *   $this->requirePermissions([
 *       'brand-list' => ['index'],
 *       'brand-create' => ['create', 'store', 'storeAjax'],
 *   ]);
 *
 * A key may list alternatives with "|" (any one is enough). Super Admins pass
 * every check through Gate::before (AuthServiceProvider).
 */
trait RequiresPermissions
{
    protected function requirePermissions(array $map): void
    {
        foreach ($map as $permission => $methods) {
            $this->middleware('permission:'.$permission, ['only' => (array) $methods]);
        }
    }
}
