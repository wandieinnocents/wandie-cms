<?php

use Database\Seeders\PaymentMethodSeeder;
use Illuminate\Database\Migrations\Migration;

/*
| Pesapal's API addresses live in General Settings > Payment Service Providers
| (payment_providers.pesapal.sandbox_url / live_url). This fills in Pesapal's
| published addresses where none are saved yet; admins change them there.
*/
return new class extends Migration
{
    public function up(): void
    {
        PaymentMethodSeeder::fillPesapalUrls();
    }

    public function down(): void
    {
        // Saved settings are kept.
    }
};
