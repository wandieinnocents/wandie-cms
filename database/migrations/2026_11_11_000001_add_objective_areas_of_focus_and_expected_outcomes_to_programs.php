<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
| Programs get a written objective, plus two lists edited row by row in the admin:
| areas of focus and expected outcomes. Rows are removed with their program.
*/
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('programs', function (Blueprint $table) {
            $table->text('objective')->nullable()->after('summary');
        });

        foreach (['program_areas_of_focus', 'program_expected_outcomes'] as $tableName) {
            Schema::create($tableName, function (Blueprint $table) {
                $table->id();
                $table->foreignId('program_id')->constrained('programs')->cascadeOnDelete();
                $table->string('title', 1000);
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
                $table->index(['program_id', 'sort_order']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('program_expected_outcomes');
        Schema::dropIfExists('program_areas_of_focus');

        Schema::table('programs', function (Blueprint $table) {
            $table->dropColumn('objective');
        });
    }
};
