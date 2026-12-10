<?php

namespace App\Services\Modules;

use App\Models\PermissionCategory;
use App\Services\Platform\PlanLimits;
use Illuminate\Contracts\Auth\Authenticatable;

/**
 * Reads config/website_modules.php and answers "can this user reach this
 * module?" for hub pages and the sidebar. Active module ids are loaded once per
 * request so the sidebar does not run one query per module.
 */
class WebsiteModules
{
    private ?array $activeIds = null;

    public function all(): array
    {
        return config('website_modules.modules', []);
    }

    public function sections(): array
    {
        return config('website_modules.sections', []);
    }

    public function inSection(string $section): array
    {
        return array_filter($this->all(), fn (array $module) => $module['section'] === $section);
    }

    public function isActive(int $moduleId): bool
    {
        if ($this->activeIds === null) {
            try {
                $this->activeIds = PermissionCategory::query()
                    ->where('is_module_active', 1)
                    ->pluck('id')
                    ->map(fn ($id) => (int) $id)
                    ->all();
            } catch (\Throwable $e) {
                $this->activeIds = [];
            }
        }

        return in_array($moduleId, $this->activeIds, true)
            && app(PlanLimits::class)->allowsModule($moduleId);
    }

    public function forgetActive(): void
    {
        $this->activeIds = null;
    }

    public function canAccess(array $module, ?Authenticatable $user): bool
    {
        if (! $user) {
            return false;
        }

        // A module unticked on Activate Modules is hidden from menus for everyone,
        // Super Admin included, and its pages are blocked (EnsureModuleActive).
        if (! $this->isActive((int) $module['id'])) {
            return false;
        }

        return $user->can($module['permission'].'-list');
    }

    public function accessibleInSection(string $section, ?Authenticatable $user): array
    {
        return array_filter($this->inSection($section), fn (array $module) => $this->canAccess($module, $user));
    }

    /**
     * What a section's menu page lists. A module grouped under another is reached
     * from that module's buttons, so it only gets its own entry for someone who
     * cannot open the parent.
     */
    public function hubModules(string $section, ?Authenticatable $user): array
    {
        $modules = $this->all();

        return array_filter(
            $this->accessibleInSection($section, $user),
            function (array $module) use ($modules, $user) {
                $parent = $modules[$module['grouped_under'] ?? ''] ?? null;

                return ! $parent || ! $this->canAccess($parent, $user);
            }
        );
    }

    /**
     * The sidebar entries this user can see, each with its accessible modules
     * (keyed by sidebar token) in the configured order. Every item has a 'url'.
     *
     * A token is a module key, or "module:scope" for a link that opens the module
     * filtered to one website page (e.g. "call_to_actions:about" inside About Us).
     */
    public function sidebarGroups(?Authenticatable $user): array
    {
        $modules = $this->all();
        $groups = [];

        foreach (config('website_modules.sidebar', []) as $key => $group) {
            // A group built around its own modules (Programs, Events, ...) is hidden when they are all
            // switched off, so its Hero Section / Call To Action links do not keep it in the sidebar.
            $ownModules = array_filter($group['modules'], fn (string $token) => ! str_contains($token, ':') && isset($modules[$token]));
            if ($ownModules !== [] && ! array_filter($ownModules, fn (string $token) => $this->isActive((int) $modules[$token]['id']))) {
                continue;
            }

            $accessible = [];

            foreach ($group['modules'] as $token) {
                [$moduleKey, $scope] = array_pad(explode(':', $token, 2), 2, null);

                if (isset($modules[$moduleKey]) && $this->canAccess($modules[$moduleKey], $user)) {
                    $module = $modules[$moduleKey];
                    $module['url'] = $scope === null ? route($module['route']) : route($module['route'], ['for' => $scope]);
                    if ($scope !== null) {
                        $module['label'] = $module['scoped_label'] ?? $module['label'];
                    }
                    $accessible[$token] = $module;
                }
            }

            if ($accessible !== []) {
                $groups[$key] = $group + ['items' => $accessible];
            }
        }

        return $groups;
    }

    public function moduleIsCurrent(string $token): bool
    {
        [$moduleKey, $scope] = array_pad(explode(':', $token, 2), 2, null);

        if (! request()->routeIs('cms.'.$moduleKey.'.*')) {
            return false;
        }

        // A page-scoped link is only current while working on that page's records.
        return $scope === null || request()->query('for') === $scope;
    }

    public function sidebarGroupIsCurrent(array $group): bool
    {
        foreach (array_keys($group['items']) as $moduleKey) {
            if ($this->moduleIsCurrent($moduleKey)) {
                return true;
            }
        }

        return false;
    }

    public function sectionIsCurrent(string $section): bool
    {
        if (request()->routeIs($this->sections()[$section]['route'] ?? '')) {
            return true;
        }

        foreach ($this->inSection($section) as $key => $module) {
            if (request()->routeIs('cms.'.$key.'.*')) {
                return true;
            }
        }

        return false;
    }
}
