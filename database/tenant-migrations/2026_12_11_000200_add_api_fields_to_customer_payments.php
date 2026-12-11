<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
| Flutterwave payments started through the API (/api/v1/admin/payments) can send the
| payer back to a separate front-end (return_url). The verified Flutterwave
| transaction id and the time it was confirmed are kept with the payment.
*/
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customer_payments', function (Blueprint $table) {
            if (! Schema::hasColumn('customer_payments', 'return_url')) {
                $table->string('return_url', 500)->nullable()->after('currency');
            }
            if (! Schema::hasColumn('customer_payments', 'transaction_id')) {
                $table->string('transaction_id')->nullable()->after('transaction_reference');
            }
            if (! Schema::hasColumn('customer_payments', 'verified_at')) {
                $table->timestamp('verified_at')->nullable()->after('payment_status');
            }
        });
    }

    public function down(): void
    {
        foreach (['return_url', 'transaction_id', 'verified_at'] as $column) {
            if (Schema::hasColumn('customer_payments', $column)) {
                Schema::table('customer_payments', fn (Blueprint $table) => $table->dropColumn($column));
            }
        }
    }
};
