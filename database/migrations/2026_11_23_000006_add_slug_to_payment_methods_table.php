<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
| Structure only. A payment method's slug is the stable key the website and orders use
| ("cash", "bank"), so its name can be changed freely in the admin.
*/
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payment_methods', function (Blueprint $table) {
            $table->string('slug', 100)->nullable()->unique()->after('name');
        });
    }

    public function down(): void
    {
        Schema::table('payment_methods', function (Blueprint $table) {
            $table->dropUnique('payment_methods_slug_unique');
            $table->dropColumn('slug');
        });
    }
};
