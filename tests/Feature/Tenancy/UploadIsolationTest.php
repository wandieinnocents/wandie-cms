<?php

namespace Tests\Feature\Tenancy;

use Illuminate\Support\Facades\File;
use Tests\TenancyTestCase;

class UploadIsolationTest extends TenancyTestCase
{
    public function test_uploads_go_to_the_site_folder(): void
    {
        $this->assertSame('uploads', upload_root());
        $this->assertSame('uploads/tenants/alpha', $this->inTenant('alpha', fn () => upload_root()));
        $this->assertSame('uploads/tenants/beta/website/', $this->inTenant('beta', fn () => public_upload_path('website')));
    }

    public function test_a_site_cannot_reach_another_sites_files(): void
    {
        $name = 'isolation-'.uniqid().'.txt';
        $alphaFile = public_path("uploads/tenants/alpha/test/$name");
        $betaFile = public_path("uploads/tenants/beta/test/$name");
        File::ensureDirectoryExists(dirname($alphaFile));
        File::ensureDirectoryExists(dirname($betaFile));
        File::put($alphaFile, 'a');
        File::put($betaFile, 'b');

        try {
            $this->inTenant('alpha', function () use ($name) {
                $this->assertNotNull(owned_upload_file("/uploads/tenants/alpha/test/$name"));
                $this->assertNull(owned_upload_file("/uploads/tenants/beta/test/$name"));
                $this->assertNull(owned_upload_file('/uploads/tenants/alpha/../beta/test/'.$name));
                $this->assertNull(owned_upload_file('/../.env'));
            });
        } finally {
            File::delete([$alphaFile, $betaFile]);
        }
    }
}
