<?php

declare(strict_types=1);

namespace App\Services\Modules;

use App\Models\PermissionCategory;
use App\Services\Platform\PlanLimits;

/**
 * Catalog of feature modules (permission categories) for the Activate Modules screen.
 *
 * Category map (maintainers):
 * 2 Dashboard, 3 Users, 4 Roles, 5 Permissions, 6 Residences, 7 Settings,
 * 8 Logs, 10 Inventory, 12 Super Admin,
 * 17 Project Management (not offered on Activate Modules), 19 Stores, 77 Orders and 78 Quotations
 * (website checkout and quote form). Website modules start at 25.
 * Category 1 (Front End) is intentionally excluded from all lists.
 * Removed modules (ids not reused): 9 Documents, 13 Finance, 14 Studio, 15 Sales,
 * 16 Reports, 18 Loans, 20 Assets Hiring, 21 Invoicing, 22 Quotations,
 * 23 Agency Banking & Mobile Money, 11 Administration Customization (its permissions
 * now belong to 7 Settings).
 */
class ModuleCatalog
{
    /**
     * Always on (users/roles/settings must remain available).
     *
     * @return list<int>
     */
    public function alwaysActiveIds(): array
    {
        return [2, 3, 4, 5, 7]; // Dashboard, Users, Roles, Permissions, Settings
    }

    /**
     * Never offered on Activate Modules. Super Admins reach these regardless of the flag.
     *
     * @return list<int>
     */
    public function superAdminOnlyIds(): array
    {
        return [12]; // Super Admin
    }

    /**
     * @return list<int>
     */
    public function hiddenIds(): array
    {
        return [1]; // Front End
    }

    /**
     * Optional modules that can be toggled on Activate Modules.
     *
     * @return list<int>
     */
    public function activatableIds(): array
    {
        // 17 Project Management is not offered: the website Projects module is used instead.
        return array_merge([6, 8, 10, 19, 77, 78], $this->websiteModuleIds());
    }

    /**
     * Optional modules switched on by a fresh install.
     *
     * @return list<int>
     */
    public function defaultActiveIds(): array
    {
        return array_merge([10, 19, 77, 78], $this->websiteModuleIds());
    }

    /**
     * Website modules registered by config/website_modules.php.
     *
     * @return list<int>
     */
    public function websiteModuleIds(): array
    {
        $ids = [];

        foreach (config('website_modules.modules', []) as $module) {
            if ($module['registers'] ?? true) {
                $ids[] = (int) $module['id'];
            }
        }

        return array_values(array_unique($ids));
    }

    /**
     * The switches on Activate Modules: one per main item of the admin sidebar, in sidebar order.
     * Each switch covers every module id behind that item (its sub-modules share the parent's id),
     * so turning it off removes the item, its sub-items and its pages for everyone.
     * Sidebar groups with no modules of their own (Homepage: only Hero Section / Call To Action
     * links) have no switch. Ids not covered here (Residences, Logs, Hero Section, Call To
     * Action) are left as they are when the screen is saved.
     *
     * @return array<string, array{label: string, icon: string, section: string, ids: list<int>}>
     */
    public function menuToggles(): array
    {
        $toggles = [
            'products' => ['label' => 'Products', 'icon' => 'package', 'section' => 'Shop & Stock', 'ids' => [10]],
            'orders' => ['label' => 'Orders', 'icon' => 'shopping-cart', 'section' => 'Shop & Stock', 'ids' => [77]],
            'quotations' => ['label' => 'Quotations', 'icon' => 'file-text', 'section' => 'Shop & Stock', 'ids' => [78]],
            'stock' => ['label' => 'Stock Management', 'icon' => 'archive', 'section' => 'Shop & Stock', 'ids' => [19]],
        ];

        $modules = config('website_modules.modules', []);
        foreach (config('website_modules.sidebar', []) as $key => $group) {
            $ids = [];
            foreach ($group['modules'] as $token) {
                if (! str_contains($token, ':') && isset($modules[$token])) {
                    $ids[] = (int) $modules[$token]['id'];
                }
            }
            if ($ids !== []) {
                $toggles['website_'.$key] = ['label' => $group['label'], 'icon' => $group['icon'] ?? 'circle', 'section' => 'Website', 'ids' => array_values(array_unique($ids))];
            }
        }

        // Only what the tenant's plan includes can be switched on.
        $plan = app(PlanLimits::class);

        return array_filter($toggles, function (array $toggle) use ($plan) {
            foreach ($toggle['ids'] as $id) {
                if ($plan->allowsModule($id)) {
                    return true;
                }
            }

            return false;
        });
    }

    /**
     * Set the module flags a fresh install starts with.
     */
    public function applyDefaults(): void
    {
        PermissionCategory::query()->update(['is_module_active' => 0]);

        PermissionCategory::query()
            ->whereIn('id', array_merge($this->alwaysActiveIds(), $this->defaultActiveIds()))
            ->update(['is_module_active' => 1]);
    }
}
