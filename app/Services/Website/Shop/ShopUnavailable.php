<?php

namespace App\Services\Website\Shop;

use Illuminate\Http\JsonResponse;
use RuntimeException;

/**
 * A shop request that cannot be completed (ordering switched off, products no
 * longer available, online payment could not start). Rendered as JSON with
 * its status code, for the website's script and API clients alike.
 */
class ShopUnavailable extends RuntimeException
{
    public function __construct(string $message, private int $status = 503, private array $extra = [])
    {
        parent::__construct($message);
    }

    public function status(): int
    {
        return $this->status;
    }

    /** An expected answer to the customer, not an application error: not logged. */
    public function report(): void {}

    public function render($request): JsonResponse
    {
        if ($request->is('api/*')) {
            return response()->json([
                'success' => false,
                'status_code' => $this->status,
                'message' => $this->getMessage(),
            ] + ($this->extra ? ['errors' => $this->extra] : []), $this->status);
        }

        return response()->json(['message' => $this->getMessage()] + $this->extra, $this->status);
    }
}
