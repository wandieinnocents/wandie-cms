<?php

namespace App\Services\Website\Faqs;

use App\Http\Requests\Cms\FaqRequest;
use App\Models\Faq;
use App\Services\Website\Content\ContentService;

/** Frequently asked questions. */
class FaqService extends ContentService
{
    protected string $key = 'faqs';

    protected string $model = Faq::class;

    protected string $module = 'faqs';

    protected array $with = ['category:id,name,slug'];

    protected array $filters = ['category' => 'category.slug'];

    protected array $search = ['question', 'answer'];

    protected ?string $request = FaqRequest::class;

    protected string $folder = 'faqs';
}
