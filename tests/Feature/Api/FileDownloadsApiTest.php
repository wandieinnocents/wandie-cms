<?php

namespace Tests\Feature\Api;

use App\Models\DownloadResource;
use App\Models\PermissionCategory;
use App\Models\ResourceCategory;
use App\Models\VolunteerApplication;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Tests\TenancyTestCase;

/** Files the API answers: counted resource downloads and private volunteer CVs. */
class FileDownloadsApiTest extends TenancyTestCase
{
    public function test_a_resource_download_answers_the_file_and_is_counted(): void
    {
        [$id, $category, $path] = $this->inTenant('alpha', function () {
            $path = public_path(upload_root().'/resources/test-'.Str::random(8).'.txt');
            File::ensureDirectoryExists(dirname($path));
            File::put($path, 'report');
            $category = ResourceCategory::create(['name' => 'Files '.uniqid(), 'slug' => 'files-'.uniqid(), 'is_active' => true]);
            $record = DownloadResource::create([
                'title' => 'Annual Report', 'resource_category_id' => $category->id, 'is_active' => true,
                'file' => '/'.upload_root().'/resources/'.basename($path),
            ]);

            return [$record->id, $category->id, $path];
        });
        $url = $this->url('alpha', "api/v1/resources/$id");

        try {
            $before = $this->api()->getJson($url)->assertOk()->assertJsonPath('data.download_count', 0)->json('data.updated_at');
            $this->api()->get("$url/download")->assertOk()->assertDownload('annual-report.txt');
            $this->api()->get("$url/download")->assertOk();
            $this->api()->call('HEAD', "$url/download")->assertOk();
            $this->api()->getJson($url)->assertJsonPath('data.download_count', 2)->assertJsonPath('data.updated_at', $before);
            $this->api()->getJson($this->url('alpha', 'api/v1/resources?sort=-download_count'))->assertOk();

            // Not on another site, and not once it is switched off.
            $this->api()->getJson($this->url('beta', "api/v1/resources/$id/download"))->assertNotFound();
            $this->inTenant('alpha', fn () => DownloadResource::whereKey($id)->update(['is_active' => false]));
            $this->api()->getJson("$url/download")->assertNotFound();
        } finally {
            File::delete($path);
            $this->inTenant('alpha', function () use ($id, $category) {
                DownloadResource::withTrashed()->whereKey($id)->forceDelete();
                DB::table('resource_categories')->where('id', $category)->delete();
            });
        }
    }

    public function test_staff_see_and_download_a_volunteers_cv(): void
    {
        $name = 'Volunteer '.uniqid();
        $active = $this->inTenant('alpha', fn () => PermissionCategory::whereKey(57)->value('is_module_active'));
        $this->inTenant('alpha', fn () => PermissionCategory::whereKey(57)->update(['is_module_active' => 1]));
        $send = fn (array $more) => $this->api()->post($this->url('alpha', 'api/v1/volunteering/applications'),
            ['full_name' => $name, 'email' => 'v@example.com', 'phone' => '+256700000000'] + $more)->assertCreated();
        $send(['cv_file' => UploadedFile::fake()->create('cv.pdf', 10, 'application/pdf')]);
        $send([]);
        [$with, $without] = $this->inTenant('alpha', fn () => VolunteerApplication::where('full_name', $name)->orderBy('id')->pluck('id')->all());
        $url = $this->url('alpha', 'api/v1/admin/volunteer-applications');

        $staff = $this->token('alpha', $this->tenantUser('alpha', null, ['volunteer-application-show']), ['volunteer-applications:read']);
        $other = $this->token('alpha', $this->tenantUser('alpha', null, ['volunteer-application-list']), ['*']);

        try {
            $this->api($staff)->getJson("$url/$with")->assertOk()->assertJsonPath('data.has_cv', true)->assertJsonMissingPath('data.cv_file');
            $this->api($staff)->getJson("$url/$without")->assertOk()->assertJsonPath('data.has_cv', false);
            $this->api($staff)->get("$url/$with/cv")->assertOk()->assertDownload("cv-$with.pdf");
            $this->api($staff)->getJson("$url/$without/cv")->assertNotFound();
            $this->api($other)->getJson("$url/$with/cv")->assertForbidden();
            $this->api()->getJson("$url/$with/cv")->assertUnauthorized();
        } finally {
            $admin = $this->tenantUser('alpha', 'Super Admin');
            foreach ([$with, $without] as $id) {
                $token = $this->token('alpha', $admin);
                $this->api($token)->deleteJson("$url/$id")->assertOk();
                $this->api($token)->deleteJson("$url/$id/force-delete")->assertOk();    // deletes the CV too
            }
            $this->inTenant('alpha', fn () => PermissionCategory::whereKey(57)->update(['is_module_active' => $active]));
        }
    }
}
