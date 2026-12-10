<?php

namespace App\Services\Website\Content;

/**
 * Defaults for the category-style modules (blog categories, service categories,
 * FAQ categories, placements, ...): a name, a slug, a description and an image.
 */
abstract class CategoryService extends ContentService
{
    protected ?string $slug = 'slug';

    protected array $search = ['name', 'description'];

    protected array $sortable = ['sort_order', 'name', 'id'];

    protected array $uploads = ['image'];
}
