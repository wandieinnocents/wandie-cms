<?php

namespace App\Services\Uploads;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * Saves uploaded files under the tenant's public upload folder
 * (public/uploads/tenants/<id>/<folder>) and removes the files they replace.
 * Used by the admin controllers and the API alike.
 */
class UploadService
{
    /**
     * Moves the uploaded files named in $fields into $folder and puts their URLs
     * into $data. Fields with no new file are left out of $data, so they keep
     * their current value. A replaced file is deleted.
     */
    public function apply(Request $request, array $data, array $fields, string $folder, array $current = []): array
    {
        foreach ($fields as $field) {
            unset($data[$field]);

            if (! $request->hasFile($field)) {
                continue;
            }

            $data[$field] = $this->store($request->file($field), $folder);

            if (! empty($current[$field])) {
                $this->delete($current[$field]);
            }
        }

        return $data;
    }

    /** Stores one file and returns its public URL. */
    public function store(UploadedFile $file, string $folder): string
    {
        $name = Str::random(32).'.'.$file->extension();
        $file->move(public_path(public_upload_path($folder)), $name);

        return public_upload_url($folder, $name);
    }

    /** Deletes a file this tenant owns (files of other tenants are never touched). */
    public function delete(?string $url): void
    {
        if ($url) {
            delete_public_upload($url);
        }
    }
}
