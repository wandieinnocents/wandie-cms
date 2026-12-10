<?php

namespace Database\Seeders;

use App\Models\CentralUser;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Platform (super) administrators: they log in on the CENTRAL domain
 * (e.g. http://wandiecms.test/login) and manage tenants and geography.
 *
 *   php artisan db:seed --class=PlatformAdminSeeder
 *
 * - Add one entry per administrator in admins().
 * - 'password' accepts Hash::make('...'), a pre-computed hash string, or null
 *   (null = generate a strong random password and print it ONCE).
 *   Note: Hash::make('plain') still leaves the plain password readable in this
 *   file; pasting a pre-computed hash keeps it out of git.
 * - Safe to re-run: existing accounts keep their password (only name/status sync).
 *   To force a new password for an existing account, set 'reset_password' => true
 *   for one run, then set it back to false.
 */
class PlatformAdminSeeder extends Seeder
{
    protected function admins(): array
    {
        return [
            [
                'name' => 'Engineer Wandie',
                'email' => 'wandieinnocent2@gmail.com',
                'password' => Hash::make('Wandie22#'),
                'is_active' => true,
                'reset_password' => false,
            ],
        ];
    }

    public function run()
    {
        foreach ($this->admins() as $admin) {
            $user = CentralUser::firstOrNew(['email' => strtolower(trim($admin['email']))]);
            $isNew = ! $user->exists;
            $setPassword = $isNew || ($admin['reset_password'] ?? false);

            $user->name = $admin['name'];
            $user->is_active = $admin['is_active'] ?? true;

            $plain = null;
            if ($setPassword) {
                if (! $admin['password']) {
                    $plain = Str::random(20);
                    $user->password = Hash::make($plain);
                } elseif ($this->isHashed($admin['password'])) {
                    $user->password = $admin['password']; // already hashed: store as-is
                } else {
                    $user->password = Hash::make($admin['password']);
                }
            }

            $user->save();

            if (! $setPassword) {
                $this->command?->line("Platform admin {$user->email} already exists (password unchanged).");
            } elseif ($plain === null) {
                $this->command?->info("Platform admin {$user->email} ".($isNew ? 'created' : 'password reset').' with the password set in PlatformAdminSeeder.');
            } else {
                $this->command?->warn("Platform admin {$user->email} ".($isNew ? 'created' : 'password reset')." - password: {$plain}  (shown once, save it now)");
            }
        }
    }

    private function isHashed(string $value): bool
    {
        return password_get_info($value)['algo'] !== null;
    }
}
