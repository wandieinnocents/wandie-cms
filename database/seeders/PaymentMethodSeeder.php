<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * The payment methods the website knows, by slug. Existing ones (and their names and
 * status set in the admin) are left alone. "pesapal" is an online provider: it shows at
 * checkout once its credentials are entered in General Settings > Payment Service Providers.
 */
class PaymentMethodSeeder extends Seeder
{
    /**
     * Pesapal's published API addresses, saved into General Settings > Payment Service
     * Providers where none are set. The site reads them from there; change them there.
     */
    public const PESAPAL_URLS = [
        'sandbox_url' => 'https://cybqa.pesapal.com/pesapalv3',
        'live_url' => 'https://pay.pesapal.com/v3',
    ];

    public function run(): void
    {
        $methods = [
            PaymentMethod::CASH => 'Cash',
            PaymentMethod::BANK => 'Bank Transfer',
            PaymentMethod::PESAPAL => 'Pesapal (Mobile Money & Card)',
        ];

        foreach ($methods as $slug => $name) {
            if (! PaymentMethod::withTrashed()->where('slug', $slug)->exists()) {
                PaymentMethod::create(['name' => $name, 'slug' => $slug, 'status' => 1]);
            }
        }

        static::fillPesapalUrls();
    }

    /** Saves the Pesapal API addresses into General Settings where they are blank. */
    public static function fillPesapalUrls(): void
    {
        $record = DB::table('general_settings')->orderBy('id')->first();
        $userId = $record ? null : DB::table('users')->orderBy('id')->value('id');
        if (! $record && ! $userId) {
            return; // No settings record yet and no user to create it for: the seeder fills it in later.
        }

        $settings = $record && $record->settings ? (json_decode($record->settings, true) ?: []) : [];
        $pesapal = is_array($settings['payment_providers']['pesapal'] ?? null) ? $settings['payment_providers']['pesapal'] : [];
        foreach (static::PESAPAL_URLS as $key => $url) {
            if (trim((string) ($pesapal[$key] ?? '')) === '') {
                $pesapal[$key] = $url;
            }
        }
        $settings['payment_providers']['pesapal'] = $pesapal;

        if ($record) {
            DB::table('general_settings')->where('id', $record->id)->update(['settings' => json_encode($settings), 'updated_at' => now()]);
        } else {
            DB::table('general_settings')->insert([
                'settings' => json_encode($settings),
                'created_by' => $userId,
                'updated_by' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
