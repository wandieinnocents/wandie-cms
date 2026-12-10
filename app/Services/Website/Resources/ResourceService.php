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

    protected array $sortable = ['sort_order', 'title', 'id'];

    protected array $hidden = ['download_count'];

    protected ?string $request = DownloadResourceRequest::class;

    protected array $uploads = ['featured_image', 'file'];

    protected string $folder = 'resources';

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
