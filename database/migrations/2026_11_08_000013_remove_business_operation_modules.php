<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\PermissionRegistrar;

/*
| Removes these modules: Documents (9), Finance (13), Studio (14), Sales (15),
| Reports (16), Loans (18), Assets Hiring (20), Invoicing (21), Quotations (22)
| and Agency Banking & Mobile Money (23).
|
| Their migrations were deleted from the project, so a fresh install never makes
| these tables. This cleans up databases that already have them.
*/
return new class extends Migration
{
    private array $moduleIds = [9, 13, 14, 15, 16, 18, 20, 21, 22, 23];

    private array $tables = [
        // approvals (invoice approval workflow)
        'approval_request_approvers', 'approval_activities', 'approval_requests', 'approval_rule_approvers', 'approval_rules',
        // invoicing and quotations
        'invoice_payments', 'invoice_payment_sequences', 'invoice_status_histories', 'invoice_items', 'invoices', 'invoice_sequences',
        'quotation_status_histories', 'quotation_items', 'quotations', 'quotation_sequences', 'currencies',
        // agency banking & mobile money
        'mobile_money_records', 'mobile_money_service_providers',
        // asset hiring and studio
        'asset_hire_payments', 'studio_asset_hirings', 'assets', 'asset_categories', 'studio_job_rollouts', 'studio_business_bookings',
        // sales
        'point_of_sale_installments', 'point_of_sales',
        // loans
        'loan_repayments', 'loans', 'loan_categories', 'loan_scopes', 'borrower_types',
        // finance
        'expenses', 'expense_categories',
        // documents
        'cvs', 'reciepts',
    ];

    // Dashboard widgets that only showed figures from the removed modules.
    private array $dashboardPermissions = [
        'admin-dashboard-search-time-period-records', 'admin-dashboard-sales-counter', 'admin-dashboard-sales-graph',
        'admin-dashboard-studio-asset-hire-counter', 'admin-dashboard-studio-asset-hire-graph',
        'admin-dashboard-expenses-counter', 'admin-dashboard-expenses-graph',
        'admin-dashboard-revenue-vs-expenses-graph', 'admin-dashboard-revenue-vs-revenue-balances-graph',
        'admin-dashboard-revenue-vs-net-profit-graph', 'admin-dashboard-total-counters', 'admin-dashboard-total-graphs',
    ];

    // General settings that only configured the removed modules.
    private array $settingPrefixes = ['invoice_', 'quotation_'];

    private array $settingKeys = [
        'bookings_on_pos', 'sale_notes_on_pos', 'stock_on_pos', 'interest_rate_calculations',
        'enable_invoice_approvals', 'require_approval_before_completion',
    ];

    private array $removedMigrations = [
        '2024_06_22_201152_create_cvs_table',
        '2024_07_05_035123_add_completed_to_cvs_table',
        '2024_10_05_200149_create_expense_categories_table',
        '2024_10_05_204119_create_expenses_table',
        '2024_10_12_151312_create_loans_table',
        '2024_10_14_201141_create_loan_repayments_table',
        '2025_02_23_233149_create_studio_business_bookings_table',
        '2025_03_02_222759_create_point_of_sales_table',
        '2025_03_04_111532_create_reciepts_table',
        '2025_03_07_000426_create_studio_asset_hirings_table',
        '2025_03_07_073302_create_studio_job_rollouts_table',
        '2025_03_09_000000_add_discount_type_to_point_of_sales_table',
        '2025_03_09_000001_modify_discount_column_precision_point_of_sales',
        '2025_09_17_180422_create_point_of_sale_installments_table',
        '2025_12_09_063954_create_loan_categories_table',
        '2025_12_09_063959_create_loan_scopes_table',
        '2025_12_09_064004_create_borrower_types_table',
        '2025_12_09_064039_add_new_fields_to_loans_table',
        '2025_12_09_093035_remove_table_name_from_borrower_types_table',
        '2025_12_09_095525_remove_borrower_record_fields_from_loans_table',
        '2025_12_11_091237_add_interest_rate_fields_to_loans_table',
        '2025_12_12_204422_add_order_status_and_delivery_note_to_point_of_sales_table',
        '2026_05_16_100003_create_currencies_table',
        '2026_05_16_100004_create_invoice_sequences_table',
        '2026_05_16_100005_create_invoices_table',
        '2026_05_16_100006_create_invoice_items_table',
        '2026_05_16_100007_create_invoice_status_histories_table',
        '2026_05_30_200001_create_quotation_sequences_table',
        '2026_05_30_200002_create_quotations_table',
        '2026_05_30_200003_create_quotation_items_table',
        '2026_05_30_200004_create_quotation_status_histories_table',
        '2026_05_30_200005_add_source_quotation_id_to_invoices_table',
        '2026_08_15_000001_add_sent_at_to_invoices_table',
        '2026_08_15_000002_create_invoice_payment_sequences_table',
        '2026_08_15_000003_create_invoice_payments_table',
        '2026_08_16_000001_create_mobile_money_service_providers_table',
        '2026_08_16_000002_create_mobile_money_records_table',
        '2026_08_17_000001_add_opening_closing_to_mobile_money_records_table',
        '2026_08_19_000001_add_branch_to_mobile_money_records_table',
        '2026_08_20_000001_fix_mobile_money_records_unique_index_for_soft_deletes',
        '2026_08_21_000001_create_asset_categories_table',
        '2026_08_21_000002_create_assets_table',
        '2026_08_21_000003_add_asset_id_to_studio_asset_hirings_table',
        '2026_08_25_000001_create_approval_rules_table',
        '2026_08_25_000002_create_approval_rule_approvers_table',
        '2026_08_25_000003_create_approval_requests_table',
        '2026_08_25_000004_create_approval_activities_table',
        '2026_08_27_000001_add_narration_and_sort_order_to_approval_rule_approvers_table',
        '2026_08_27_000002_drop_is_any_amount_from_approval_rules_table',
        '2026_08_27_000003_create_approval_request_approvers_table',
        '2026_09_04_000001_create_asset_hire_payments_table',
        '2026_09_04_000002_backfill_asset_hire_payments_table',
    ];

    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        foreach ($this->tables as $table) {
            Schema::dropIfExists($table);
        }
        Schema::enableForeignKeyConstraints();

        // Permissions in the removed modules, plus the dashboard widgets built on them.
        // Role and user links go with them through the permission tables' foreign keys.
        DB::table('permissions')
            ->whereIn('permission_category_id', $this->moduleIds)
            ->orWhereIn('name', $this->dashboardPermissions)
            ->delete();

        DB::table('permission_categories')->whereIn('id', $this->moduleIds)->delete();

        $this->removeSettings();

        // The deleted migration files should not be listed as run.
        DB::table('migrations')->whereIn('migration', $this->removedMigrations)->delete();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    private function removeSettings(): void
    {
        if (! Schema::hasTable('general_settings')) {
            return;
        }

        foreach (DB::table('general_settings')->get(['id', 'settings']) as $row) {
            $settings = json_decode((string) $row->settings, true);
            if (! is_array($settings)) {
                continue;
            }

            $kept = array_filter($settings, function ($key) {
                if (in_array($key, $this->settingKeys, true)) {
                    return false;
                }
                foreach ($this->settingPrefixes as $prefix) {
                    if (str_starts_with((string) $key, $prefix)) {
                        return false;
                    }
                }

                return true;
            }, ARRAY_FILTER_USE_KEY);

            if ($kept !== $settings) {
                DB::table('general_settings')->where('id', $row->id)->update(['settings' => $kept ? json_encode($kept) : null]);
            }
        }
    }

    public function down(): void
    {
        //
    }
};
