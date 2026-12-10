<?php

namespace App\Services\Payments;

use App\Models\GeneralSetting;
use App\Services\Payments\Contracts\PaymentGateway;
use Illuminate\Support\Facades\Crypt;

/**
 * The online payment providers listed in config/payment_gateways.php, with their
 * credentials from General Settings (key "payment_providers.<slug>"). Secret fields
 * are stored encrypted.
 */
class PaymentGatewayManager
{
    /** @var array<string, PaymentGateway> */
    private array $gateways = [];

    /** @return array<string, PaymentGateway> */
    public function all(): array
    {
        foreach (array_keys(config('payment_gateways', [])) as $slug) {
            $this->find($slug);
        }

        return $this->gateways;
    }

    /** The provider for a payment method slug, with its credentials, or null. */
    public function find(?string $slug): ?PaymentGateway
    {
        if (! $slug || ! ($class = config('payment_gateways.'.$slug))) {
            return null;
        }
        if (! isset($this->gateways[$slug])) {
            $gateway = app($class);
            $gateway->setCredentials($this->credentials($slug));
            $this->gateways[$slug] = $gateway;
        }

        return $this->gateways[$slug];
    }

    /** True for methods paid online through a provider. */
    public function isOnline(?string $slug): bool
    {
        return $slug !== null && config('payment_gateways.'.$slug) !== null;
    }

    public function isEnabled(string $slug): bool
    {
        return (bool) ($this->stored($slug)['enabled'] ?? false);
    }

    /** Offline methods always; online ones only when the provider is enabled and configured. */
    public function availableAtCheckout(?string $slug): bool
    {
        if (! $this->isOnline($slug)) {
            return true;
        }

        return $this->isEnabled($slug) && $this->find($slug)->isConfigured();
    }

    /** Saved credentials for a provider, secrets decrypted. */
    public function credentials(string $slug): array
    {
        $values = $this->stored($slug);
        $class = config('payment_gateways.'.$slug);
        $fields = $class ? app($class)->fields() : [];
        foreach ($fields as $key => $field) {
            if (($field['type'] ?? 'text') === 'secret' && ! empty($values[$key])) {
                try {
                    $values[$key] = Crypt::decryptString($values[$key]);
                } catch (\Throwable $e) {
                    $values[$key] = '';
                }
            }
        }

        return $values;
    }

    /**
     * Saves what the settings form sent for one provider. An empty secret keeps the
     * saved one. Extra values the provider stores itself (e.g. Pesapal's IPN id) are kept,
     * unless the account or environment changed.
     */
    public function saveCredentials(string $slug, array $input): void
    {
        $gateway = $this->find($slug);
        if (! $gateway) {
            return;
        }
        $old = $this->stored($slug);
        $new = $old;
        $changed = false;
        foreach ($gateway->fields() as $key => $field) {
            $value = trim((string) ($input[$key] ?? ''));
            if (($field['type'] ?? 'text') === 'secret') {
                if ($value === '') {
                    continue;
                }
                $new[$key] = Crypt::encryptString($value);
                $changed = true;
            } else {
                $changed = $changed || ($old[$key] ?? '') !== $value;
                $new[$key] = $value;
            }
        }
        $new['enabled'] = ! empty($input['enabled']);
        if ($changed) {
            // Provider-managed values belong to the old account or environment.
            unset($new['_managed']);
        }

        $this->write($slug, $new);
    }

    /** Values a provider keeps for itself (e.g. a registered notification id). */
    public function managed(string $slug): array
    {
        return $this->stored($slug)['_managed'] ?? [];
    }

    public function saveManaged(string $slug, array $values): void
    {
        $stored = $this->stored($slug);
        $stored['_managed'] = array_merge($stored['_managed'] ?? [], $values);
        $this->write($slug, $stored);
    }

    private function stored(string $slug): array
    {
        $providers = GeneralSetting::values()['payment_providers'] ?? [];

        return is_array($providers[$slug] ?? null) ? $providers[$slug] : [];
    }

    private function write(string $slug, array $values): void
    {
        $record = GeneralSetting::first() ?? new GeneralSetting();
        $settings = $record->settings ? (json_decode($record->settings, true) ?: []) : [];
        $settings['payment_providers'][$slug] = $values;
        $record->settings = json_encode($settings);
        if (! $record->exists) {
            $record->created_by = auth()->id();
        }
        $record->updated_by = auth()->id() ?? $record->updated_by;
        $record->save();

        if (isset($this->gateways[$slug])) {
            $this->gateways[$slug]->setCredentials($this->credentials($slug));
        }
    }
}
