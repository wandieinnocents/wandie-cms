<?php

namespace App\Http\Controllers\Api\V1\Admin\Configuration;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\ContentResource;
use App\Services\Admin\Configuration\SettingsService;
use App\Services\Api\ApiResponse;
use Illuminate\Http\Request;

/**
 * Back-office API for the single-record settings screens:
 *   GET        /api/v1/admin/settings          the groups this user may read
 *   GET        /api/v1/admin/settings/{group}  website | contact | footer | background | mission-vision
 *   PUT|PATCH  /api/v1/admin/settings/{group}  fields left out keep their value
 * Logic: App\Services\Admin\Configuration\SettingsService (shared with the admin screens).
 */
class SettingsController extends Controller
{
    public function __construct(private SettingsService $settings) {}

    public function index(Request $request)
    {
        return ApiResponse::success($this->settings->available($request->user()));
    }

    public function show(Request $request, string $group)
    {
        $this->settings->authorize($request->user(), $group, 'list');

        return ApiResponse::success($this->present($request, $group, $this->settings->values($group)));
    }

    public function update(Request $request, string $group)
    {
        $this->settings->authorize($request->user(), $group, 'edit');
        $values = $this->settings->save($group, $request);

        return ApiResponse::success($this->present($request, $group, $values), 'Saved.');
    }

    /** Every field of the group (null when not set), with absolute file URLs. */
    private function present(Request $request, string $group, array $values): array
    {
        $fields = array_fill_keys(array_keys(array_filter(
            $this->settings->rules($group), fn ($rule, $field) => ! str_contains($field, '.'), ARRAY_FILTER_USE_BOTH
        )), null);

        return array_map(fn ($value) => ContentResource::value($value, $request->getSchemeAndHttpHost()), array_merge($fields, $values));
    }
}
