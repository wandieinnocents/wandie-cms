<?php

namespace App\Services\Modules;

use App\Models\PermissionCategory;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\PermissionRegistrar;

/**
 * Activate Modules: the sidebar items a site switches on or off. Shared by the
 * admin screen and /api/v1/admin/module-switches. Only Admins and Super Admins.
 */
class ModuleSwitchService
{
    public function __construct(private ModuleCatalog $catalog) {}

    /** Admins and Super Admins only; an API token needs settings:read / settings:write. */
    public function authorize(User $user, bool $write): void
    {
        $token = $user->currentAccessToken();
        $abilityOk = ! $token || ! method_exists($token, 'can')
            || $token->can('settings:write') || (! $write && $token->can('settings:read'));
        abort_unless($abilityOk, 403, 'This token may not '.($write ? 'change' : 'read').' the module switches.');
        abort_unless($user->hasAnyRole(['Admin', 'Super Admin']), 403, 'Only an Admin can switch modules on or off.');
    }

    /** @return array<string, array{key: string, label: string, icon: string, section: string, ids: list<int>, active: bool}> */
    public function toggles(): array
    {
        $activeIds = PermissionCategory::where('is_module_active', 1)->pluck('id')->map(fn ($id) => (int) $id)->all();

        $toggles = [];
        foreach ($this->catalog->menuToggles() as $key => $toggle) {
            // On when any module behind the item is on (the item then shows in the sidebar).
            $toggles[$key] = ['key' => $key] + $toggle + ['active' => (bool) array_intersect($toggle['ids'], $activeIds)];
        }

        return $toggles;
    }

    /** The keys of the items that are on. */
    public function activeKeys(): array
    {
        return array_keys(array_filter($this->toggles(), fn ($toggle) => $toggle['active']));
    }

    /**
     * Turns on exactly the items in $turnedOn and off the others. An item that was
     * already on keeps its sub-modules as they were.
     */
    public function save(array $turnedOn): void
    {
        $turnedOn = array_map('strval', $turnedOn);

        foreach ($this->catalog->menuToggles() as $key => $toggle) {
            $categories = PermissionCategory::whereIn('id', $toggle['ids'])->get();

            if (! in_array($key, $turnedOn, true)) {
                // Off: the item and everything under it.
                $categories->each->update(['is_module_active' => 0]);
            } elseif (! $categories->contains('is_module_active', 1)) {
                // Turned on from off: everything under it.
                $categories->each->update(['is_module_active' => 1]);
            }
        }
        app()->make(PermissionRegistrar::class)->forgetCachedPermissions();

        // Core modules stay available for Admins.
        PermissionCategory::whereIn('id', $this->catalog->alwaysActiveIds())->update(['is_module_active' => 1]);
        PermissionCategory::whereIn('id', $this->catalog->superAdminOnlyIds())->update(['is_module_active' => 0]);
    }

    /**
     * API: {modules: [keys]} sets the full list; {on: [keys], off: [keys]} changes only those.
     *
     * @throws ValidationException
     */
    public function apply(array $input): void
    {
        $keys = array_keys($this->catalog->menuToggles());
        $data = Validator::make($input, [
            'modules' => ['required_without_all:on,off', 'array'],
            'modules.*' => ['string', 'in:'.implode(',', $keys)],
            'on' => ['nullable', 'array'],
            'on.*' => ['string', 'in:'.implode(',', $keys)],
            'off' => ['nullable', 'array'],
            'off.*' => ['string', 'in:'.implode(',', $keys)],
        ])->validate();

        $active = array_key_exists('modules', $data)
            ? $data['modules']
            : array_values(array_diff(array_unique(array_merge($this->activeKeys(), $data['on'] ?? [])), $data['off'] ?? []));

        $this->save($active);
    }
}
