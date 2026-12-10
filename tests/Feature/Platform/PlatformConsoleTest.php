<?php

namespace Tests\Feature\Platform;

use App\Services\Platform\TenantBackups;
use Illuminate\Support\Facades\File;
use Tests\TenancyTestCase;

class PlatformConsoleTest extends TenancyTestCase
{
    private function console(string $path): string
    {
        return 'http://'.self::BASE.'/'.ltrim($path, '/');
    }

    public function test_the_console_needs_a_platform_login(): void
    {
        $this->get($this->console('admin/tenants'))->assertRedirect();
    }

    public function test_a_tenant_user_cannot_open_the_console(): void
    {
        $this->actingAs($this->tenantUser('alpha', 'Super Admin'))->get($this->console('admin/tenants'))->assertRedirect();
    }

    public function test_platform_admins_see_every_site(): void
    {
        $this->actingAs($this->platformAdmin(), 'platform')
            ->get($this->console('admin/tenants'))
            ->assertOk()->assertSee('Alpha Site')->assertSee('Beta Site');

        $this->actingAs($this->platformAdmin(), 'platform')
            ->get($this->console('admin/tenants/alpha'))->assertOk();
    }

    public function test_signup_is_off_unless_enabled(): void
    {
        $this->get($this->console('signup'))->assertNotFound();
    }

    public function test_a_backup_is_written_and_listed(): void
    {
        $backups = app(TenantBackups::class);
        $tenant = $this->tenant('beta');

        $file = $backups->backup($tenant);

        try {
            $this->assertFileExists($file);
            $this->assertContains(basename($file), array_column($backups->list($tenant), 'name'));
        } finally {
            File::delete($file);
        }
    }
}
