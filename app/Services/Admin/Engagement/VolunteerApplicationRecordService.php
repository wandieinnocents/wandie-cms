<?php

namespace App\Services\Admin\Engagement;

use App\Models\VolunteerApplication;
use App\Services\Admin\AdminRecordService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/** Volunteer applications. The CV is personal data: only has_cv is returned, and cv() needs the show permission. */
class VolunteerApplicationRecordService extends AdminRecordService
{
    protected string $key = 'volunteer-applications';

    protected string $model = VolunteerApplication::class;

    protected string $permission = 'volunteer-application';

    /** Trash permissions, as on the admin screen. */
    protected array $trash = ['trash' => 'volunteer-application-restore', 'restore' => 'volunteer-application-restore', 'force-delete' => 'volunteer-application-force-delete'];

    protected ?int $moduleId = 57;

    protected array $filters = ['status' => 'status'];

    protected array $search = ['full_name', 'email', 'phone', 'area_of_interest'];

    protected array $sortable = ['id', 'created_at'];

    protected array $hidden = ['cv_file'];

    protected array $actions = ['edit', 'delete'];

    protected function rules(?Model $record): array
    {
        return [
            'status' => ['required', 'in:new,reviewing,accepted,declined'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ];
    }

    /** The path of the CV on the private disk, or null when none was sent. */
    public function cv(string|int $id): ?string
    {
        $file = $this->find($id)->cv_file;

        return $file && Storage::disk('local')->exists($file) ? $file : null;
    }

    /** The CV is a private file: delete it with the record, as the admin does. */
    protected function purged(Model $record): void
    {
        if ($record->cv_file) {
            Storage::disk('local')->delete($record->cv_file);
        }
    }
}
