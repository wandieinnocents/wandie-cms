<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The contact form asks for a phone number and makes the email optional, but
 * the column required one, so messages without an email failed to save.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE contact_inquiries MODIFY email VARCHAR(255) NULL');
    }

    public function down(): void
    {
        DB::statement("UPDATE contact_inquiries SET email = '' WHERE email IS NULL");
        DB::statement('ALTER TABLE contact_inquiries MODIFY email VARCHAR(255) NOT NULL');
    }
};
