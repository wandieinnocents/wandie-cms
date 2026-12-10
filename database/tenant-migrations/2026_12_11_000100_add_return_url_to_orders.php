<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
| Orders placed through the API by a separate front-end (React, mobile) can ask to
| send the customer back to that front-end after an online payment.
*/
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('orders', 'return_url')) {
            return;
        }

        Schema::table('orders', function (Blueprint $table) {
            $table->string('return_url', 500)->nullable()->after('ip_address');
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('orders', 'return_url')) {
            Schema::table('orders', fn (Blueprint $table) => $table->dropColumn('return_url'));
        }
    }
};
