<?php

namespace App\Http\Controllers\Api\V1\Admin\Engagement;

use App\Http\Controllers\Api\V1\Admin\AdminApiController;
use App\Services\Admin\AdminRecordService;
use App\Services\Admin\Engagement\VolunteerApplicationRecordService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * /api/v1/admin/volunteer-applications: logic in VolunteerApplicationRecordService. Also:
 *   GET /api/v1/admin/volunteer-applications/{id}/cv   the CV file (has_cv says whether there is one)
 */
class VolunteerApplicationController extends AdminApiController
{
    protected string $service = VolunteerApplicationRecordService::class;

    public function cv(Request $request, VolunteerApplicationRecordService $applications, string $id): StreamedResponse
    {
        $applications->authorize($request->user(), 'show');
        $file = $applications->cv($id);
        abort_unless($file, 404, 'No CV was sent with this application.');

        return Storage::disk('local')->download($file, 'cv-'.$id.'.'.pathinfo($file, PATHINFO_EXTENSION));
    }

    protected function present(Request $request, Model $record, AdminRecordService $service): array
    {
        return parent::present($request, $record, $service) + ['has_cv' => (bool) $record->cv_file];
    }
}
