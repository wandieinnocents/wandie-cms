<?php

namespace App\Services\Website\Resources;

use App\Http\Requests\Cms\DownloadResourceRequest;
use App\Models\DownloadResource;
use App\Services\Website\Content\ContentService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/** Downloadable resources (reports, guides, forms). */
class ResourceService extends ContentService
{
    protected string $key = 'resources';

    protected string $model = DownloadResource::class;

    protected string $module = 'resources';

    protected array $with = ['resourceCategory:id,name,slug'];

    protected array $filters = ['category' => 'resourceCategory.slug'];

    protected array $search = ['title', 'description'];

    protected array $sortable = ['sort_order', 'title', 'download_count', 'id'];

    protected ?string $request = DownloadResourceRequest::class;

    protected array $uploads = ['featured_image', 'file'];

    protected string $folder = 'resources';

    /** A public resource and the path of its file; null when there is no such record or file. */
    public function file(string $key): ?array
    {
        $record = $this->find($key);
        $path = $record ? owned_upload_file($record->file) : null;

        return $path ? [$record, $path] : null;
    }

    /** Adds one download. Not an edit: updated_at stays, and no content webhook is sent. */
    public function countDownload(DownloadResource $record): void
    {
        DownloadResource::query()->whereKey($record->getKey())->toBase()->increment('download_count');
    }

    /** Also records the type and size of an uploaded file. */
    protected function attributes(Request $form, Model $record): array
    {
        $data = parent::attributes($form, $record);

        if ($form->hasFile('file')) {
            $data['file_type'] = strtolower((string) $form->file('file')->extension());
            $data['file_size'] = $form->file('file')->getSize();
        }

        return $data;
    }
}
