<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
| Online payments: the payment state of each order, and the Pesapal payment method
| (system data, so existing databases get it without seeding again).
*/
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('payment_status', 20)->default('unpaid')->index()->after('payment_method'); // unpaid | pending | paid | failed
            $table->string('payment_reference', 100)->nullable()->index()->after('payment_status'); // the provider's tracking id
            $table->json('payment_details')->nullable()->after('payment_reference');
            $table->timestamp('paid_at')->nullable()->after('payment_details');
        });

        if (! DB::table('payment_methods')->where('slug', 'pesapal')->exists()) {
            DB::table('payment_methods')->insert([
                'name' => 'Pesapal (Mobile Money & Card)',
                'slug' => 'pesapal',
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['payment_status']);
            $table->dropIndex(['payment_reference']);
            $table->dropColumn(['payment_status', 'payment_reference', 'payment_details', 'paid_at']);
        });
        // The pesapal payment method is left: orders may refer to it.
    }
};
