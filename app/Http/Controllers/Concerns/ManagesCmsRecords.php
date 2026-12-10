<?php

namespace App\Http\Controllers\Concerns;

use App\Services\Uploads\UploadService;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Trash, restore, permanent delete, status toggle and upload handling shared by
 * the website module controllers.
 *
 * A controller using this sets: $modelClass, $viewPath, $routeBase, $label, $uploadFields.
 */
trait ManagesCmsRecords
{
    public function trash()
    {
        $records = ($this->modelClass)::onlyTrashed()->latest('deleted_at')->paginate(20);

        return view($this->viewPath.'.trash', compact('records'));
    }

    public function restore($id)
    {
        $record = ($this->modelClass)::onlyTrashed()->findOrFail($id);
        $record->restore();

        return redirect()->route($this->routeBase.'.trash')->with('messageupdate', $this->label.' restored successfully.');
    }

    public function forceDelete($id)
    {
        $record = ($this->modelClass)::onlyTrashed()->findOrFail($id);
        $files = array_map(fn ($field) => $record->{$field}, $this->uploadFields);

        try {
            $record->forceDelete();
        } catch (QueryException $e) {
            return redirect()->route($this->routeBase.'.trash')
                ->with('messagedelete_error', $this->label.' is still linked to other records and cannot be permanently deleted.');
        }

        array_map('delete_public_upload', $files);

        return redirect()->route($this->routeBase.'.trash')->with('messagedelete', $this->label.' permanently deleted.');
    }

    public function toggle($id)
    {
        $record = ($this->modelClass)::findOrFail($id);
        $record->is_active = ! $record->is_active;
        $record->updated_by = Auth::id();
        $record->save();

        return back()->with('messageupdate', $this->label.($record->is_active ? ' activated.' : ' deactivated.'));
    }

    /**
     * Copies a record with its own slug and upload files, then opens the copy for editing.
     * $changes are applied to the copy so it cannot go live by accident.
     * $afterSave can copy related records, and is saved together with the copy.
     */
    protected function duplicateRecord($id, string $titleField, array $changes, string $message, ?callable $afterSave = null)
    {
        $source = ($this->modelClass)::findOrFail($id);
        $folder = 'website/'.Str::after($this->routeBase, 'cms.');
        $files = [];

        foreach ($this->uploadFields as $field) {
            $files[$field] = copy_public_upload($source->{$field}, $folder);
        }

        try {
            $copy = $source->replicate();
            $copy->{$titleField} = Str::limit((string) $source->{$titleField}, 248, '').' (Copy)';

            if ($source->slug !== null) {
                $copy->slug = $this->uniqueCopySlug($source->slug);
            }

            foreach ($files + $changes as $attribute => $value) {
                $copy->{$attribute} = $value;
            }

            $copy->created_by = Auth::id();
            $copy->updated_by = Auth::id();

            DB::transaction(function () use ($copy, $source, $afterSave) {
                $copy->save();

                if ($afterSave) {
                    $afterSave($source, $copy);
                }
            });
        } catch (\Throwable $e) {
            array_map('delete_public_upload', $files);

            throw $e;
        }

        // The API (ContentService::duplicate) runs this same action and takes the copy itself.
        if (app()->bound(self::class.'::capture')) {
            return $copy;
        }

        return redirect()->route($this->routeBase.'.edit', $copy->id)->with('messagesave', $message);
    }

    private function uniqueCopySlug(string $slug): string
    {
        $base = Str::limit($slug, 240, '').'-copy';
        $candidate = $base;
        $number = 2;

        // Includes trashed records, because the slug must stay free for them to be restored.
        while (($this->modelClass)::withTrashed()->where('slug', $candidate)->exists()) {
            $candidate = $base.'-'.$number++;
        }

        return $candidate;
    }

    /**
     * Moves any uploaded files into the tenant's upload folder and replaces their
     * entries in $data with URLs (App\Services\Uploads\UploadService).
     */
    protected function handleUploads(Request $request, array $data, array $fields, string $folder, array $current = []): array
    {
        return app(UploadService::class)->apply($request, $data, $fields, $folder, $current);
    }
}
