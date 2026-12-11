<?php

namespace App\Services\Admin;

use App\Services\Admin;

/**
 * Every back-office module the API serves under /api/v1/admin, grouped by
 * section. Each is an AdminRecordService in app/Services/Admin/<Section>/.
 */
class AdminRegistry
{
    public const SERVICES = [
        // Inventory
        Inventory\BrandRecordService::class,
        Inventory\UnitRecordService::class,
        Inventory\ParentProductCategoryRecordService::class,
        Inventory\ProductCategoryRecordService::class,
        Inventory\ProductSubCategoryRecordService::class,
        Inventory\ProductRecordService::class,
        Inventory\StockReconciliationRecordService::class,
        Inventory\DiscountCategoryRecordService::class,
        Inventory\ProductDiscountRecordService::class,
        // Purchasing
        Purchasing\SupplierRecordService::class,
        Purchasing\PurchaseRecordService::class,
        // Sales
        Sales\ClientRecordService::class,
        Sales\OrderRecordService::class,
        Sales\QuotationRecordService::class,
        Sales\PaymentMethodRecordService::class,
        Sales\CustomerPaymentRecordService::class,
        // Organisation
        Organisation\BranchRecordService::class,
        Organisation\StaffPositionRecordService::class,
        // Engagement
        Engagement\ContactInquiryRecordService::class,
        Engagement\VolunteerApplicationRecordService::class,
        // Projects
        Projects\ProjectRecordService::class,
        Projects\ProjectCategoryRecordService::class,
        Projects\ProjectTaskRecordService::class,
        Projects\ProjectTaskCategoryRecordService::class,
        Projects\ProjectExpenseRecordService::class,
        Projects\ProjectExpenseCategoryRecordService::class,
        Projects\ProjectPaymentDepositRecordService::class,
        Projects\StatusRecordService::class,
        Projects\ProjectStaffPaymentBudgetRecordService::class,
        Projects\ProjectStaffPaymentRecordService::class,
        // Website configuration
        Configuration\SeoRecordService::class,
        // Administration
        Administration\UserRecordService::class,
        Administration\RoleRecordService::class,
    ];

    /** @return array<string, AdminRecordService> key => service */
    public static function all(): array
    {
        $services = [];
        foreach (self::SERVICES as $class) {
            $service = app($class);
            $services[$service->key()] = $service;
        }

        return $services;
    }
}
