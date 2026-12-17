<?php

namespace App\Services\Website\Shop;

use App\Services\Website\Site\FrontendContent;

/** The shop catalogue for front-ends: categories, products, the "popular" row and payment methods. */
class CatalogService
{
    public function __construct(private ShopCatalog $catalog, private FrontendContent $content) {}

    public function enabled(): bool
    {
        return is_module_active(ShopProducts::MODULE);
    }

    public function get(): array
    {
        abort_unless($this->enabled(), 404);

        return $this->catalog->payload() + [
            'payment_methods' => $this->content->paymentMethods(),
        ];
    }
}
