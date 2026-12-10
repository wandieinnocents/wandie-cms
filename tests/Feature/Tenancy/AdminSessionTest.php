<?php

namespace Tests\Feature\Tenancy;

use Spatie\Permission\Models\Role;
use Tests\TenancyTestCase;

class AdminSessionTest extends TenancyTestCase
{
    public function test_get_logout_does_not_sign_out(): void
    {
        $user = $this->tenantUser('alpha', 'Super Admin');

        $this->actingAs($user)->get($this->url('alpha', 'logout'))->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_post_logout_signs_out(): void
    {
        $user = $this->tenantUser('alpha', 'Super Admin');

        $this->actingAs($user)->post($this->url('alpha', 'logout'))->assertRedirect();
        $this->assertGuest();
    }

    public function test_admin_pages_need_a_login(): void
    {
        $this->get($this->url('alpha', 'admin/dashboard'))->assertRedirect();
    }

    public function test_a_permission_protects_its_screen(): void
    {
        $this->actingAs($this->tenantUser('alpha'))->get($this->url('alpha', 'admin/brands'))->assertForbidden();
    }

    public function test_user_and_role_forms_render(): void
    {
        $admin = $this->tenantUser('alpha', 'Super Admin');
        $roleId = $this->inTenant('alpha', fn () => Role::where('name', 'Super Admin')->value('id'));

        foreach (['admin/users/create', "admin/users/{$admin->id}/edit", 'admin/roles/create', "admin/roles/$roleId/edit"] as $page) {
            $this->actingAs($admin)->get($this->url('alpha', $page))->assertOk()->assertSee('name="_token"', false);
        }
    }
}
