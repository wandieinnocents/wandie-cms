<?php

namespace App\Services\Website\Shop;

use App\Models\Quotation;

/** Quotation requests from the website's quote form or the API. */
class QuotationService
{
    /** Permission category that switches quotation requests on and off. */
    public const MODULE = 78;

    public function enabled(): bool
    {
        return is_module_active(self::MODULE);
    }

    /** @throws ShopUnavailable when the module is switched off */
    public function ensureEnabled(): void
    {
        if (! $this->enabled()) {
            throw new ShopUnavailable('Quotation requests are not available right now. Please call us.');
        }
    }

    /**
     * @param  array  $data  validated App\Http\Requests\Website\QuotationRequest data
     *
     * @throws ShopUnavailable
     */
    public function request(array $data, ?string $ip = null): array
    {
        $this->ensureEnabled();

        $c = $data['customer'];
        $quotation = Quotation::create([
            'quotation_number' => Quotation::newNumber(),
            'name' => $c['name'],
            'company' => $c['company'] ?? null,
            'phone' => $c['phone'],
            'email' => $c['email'] ?? null,
            'request_type' => $c['type'],
            'location' => $c['location'] ?? null,
            'budget' => $c['budget'] ?? null,
            'preferred_date' => $c['start'] ?? null,
            'details' => $c['notes'],
            'valid_until' => now()->addDays((int) config('shop.quote_validity_days', 14))->toDateString(),
            'status' => 'new',
            'ip_address' => $ip,
        ]);

        return $this->present($quotation);
    }

    /** The saved request in the shape the website's confirmation reads. */
    public function present(Quotation $quotation): array
    {
        return [
            'number' => $quotation->quotation_number,
            'date' => $quotation->created_at->toIso8601String(),
            'validUntil' => $quotation->valid_until->toIso8601String(),
            'customer' => [
                'name' => $quotation->name, 'company' => (string) $quotation->company, 'phone' => $quotation->phone,
                'email' => (string) $quotation->email, 'type' => $quotation->request_type, 'location' => (string) $quotation->location,
                'budget' => (string) $quotation->budget, 'start' => optional($quotation->preferred_date)->toDateString() ?? '',
                'notes' => $quotation->details,
            ],
        ];
    }
}
