<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
| Structure only.
|  - Homepage hero (page_heroes, page "home"): description, rotating words and two buttons.
|  - seed_key: a stable id the WebsiteDemoDataSeeder service uses to recognise the records it
|    supplies, on tables with no natural unique field. Records an administrator adds have none,
|    so the seeder never touches them.
*/
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('page_heroes', function (Blueprint $table) {
            $table->text('description')->nullable()->after('subtitle');
            $table->string('highlight_words', 500)->nullable()->after('description');
            foreach ([1, 2] as $n) {
                $table->string("button{$n}_text")->nullable();
                $table->string("button{$n}_url", 2048)->nullable();
            }
        });

        foreach (['call_to_actions', 'how_we_work_steps', 'core_values', 'products'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->string('seed_key', 100)->nullable()->unique();
            });
        }
    }

    public function down(): void
    {
        foreach (['call_to_actions', 'how_we_work_steps', 'core_values', 'products'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                $table->dropUnique($tableName.'_seed_key_unique');
                $table->dropColumn('seed_key');
            });
        }

        Schema::table('page_heroes', function (Blueprint $table) {
            $table->dropColumn(['description', 'highlight_words', 'button1_text', 'button1_url', 'button2_text', 'button2_url']);
        });
    }
};
