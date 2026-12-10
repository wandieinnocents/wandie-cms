<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\PermissionRegistrar;

/*
| The organisation's details now live in Website Settings (read with company_profile()),
| and Environment Settings is removed. Copies the old company record across first,
| without overwriting anything already set in Website Settings.
*/
return new class extends Migration
{
    // old company_information column => [website_settings group, key]. Contact details belong to Contact Information.
    private array $companyFields = [
        'company_name' => ['general', 'site_name'],
        'company_logo' => ['general', 'logo'],
        'company_email' => ['contact', 'company_email'],
        'company_phones' => ['contact', 'company_phones'],
        'company_address' => ['contact', 'company_address'],
        'company_website_url' => ['contact', 'company_website_url'],
    ];

    private array $removedMigrations = [
        '2025_03_04_112913_create_company_information_table',
        '2026_05_16_100002_add_company_tax_id_to_company_information_table',
        '2026_05_30_000001_create_environment_variables_table',
        '2026_05_30_100000_create_environment_groups_table',
    ];

    public function up(): void
    {
        $this->copyCompanyDetails();

        Schema::dropIfExists('company_information');
        Schema::dropIfExists('environment_variables');
        Schema::dropIfExists('environment_groups');

        DB::table('permissions')->where('name', 'update-company-information')->delete();
        DB::table('migrations')->whereIn('migration', $this->removedMigrations)->delete();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    private function copyCompanyDetails(): void
    {
        if (! Schema::hasTable('company_information') || ! Schema::hasTable('website_settings')) {
            return;
        }

        $company = DB::table('company_information')->orderBy('id')->first();
        if (! $company) {
            return;
        }

        foreach ($this->companyFields as $column => [$group, $key]) {
            $existing = DB::table('website_settings')->where('group', $group)->pluck('value', 'key');
            $value = trim((string) ($company->{$column} ?? ''));

            // Skip blanks and the placeholder the old installer wrote.
            if ($value === '' || $value === 'Update your company address' || filled($existing[$key] ?? null)) {
                continue;
            }

            DB::table('website_settings')->updateOrInsert(
                ['group' => $group, 'key' => $key],
                ['value' => $value, 'created_at' => now(), 'updated_at' => now()]
            );
        }
    }

    public function down(): void
    {
        //
    }
};
