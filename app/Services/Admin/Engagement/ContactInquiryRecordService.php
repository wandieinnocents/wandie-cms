<?php

namespace App\Services\Admin\Engagement;

use App\Models\ContactInquiry;
use App\Services\Admin\AdminRecordService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/** Messages from the contact form. */
class ContactInquiryRecordService extends AdminRecordService
{
    protected string $key = 'contact-inquiries';

    protected string $model = ContactInquiry::class;

    protected string $permission = 'contact-inquiry';

    /** Trash permissions, as on the admin screen. */
    protected array $trash = ['trash' => 'contact-inquiry-restore', 'restore' => 'contact-inquiry-restore', 'force-delete' => 'contact-inquiry-force-delete'];

    protected ?int $moduleId = 55;

    protected array $filters = ['status' => 'status'];

    protected array $search = ['name', 'email', 'phone', 'subject', 'message'];

    protected array $sortable = ['id', 'created_at'];

    protected array $actions = ['edit', 'delete'];

    protected function rules(?Model $record): array
    {
        return [
            'status' => ['required', 'in:new,read,replied,closed'],
            'internal_notes' => ['nullable', 'string', 'max:10000'],
        ];
    }

    /** Marks when the message was first answered. */
    protected function validate(Request $request, ?Model $record): array
    {
        $data = parent::validate($request, $record);
        if ($data['status'] === 'replied' && ! $record?->replied_at) {
            $data['replied_at'] = now();
        }

        return $data;
    }
}
