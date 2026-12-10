<?php

namespace App\Services\Api\Docs;

/** @internal Carries the captured validation rules out of the action ApiFieldCatalog runs. */
final class CapturedRules extends \RuntimeException
{
    public function __construct(public array $rules)
    {
        parent::__construct('rules captured');
    }
}
