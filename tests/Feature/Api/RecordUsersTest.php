<?php

namespace Tests\Feature\Api;

use App\Models\CoreValue;
use App\Models\FaqCategory;
use Illuminate\Support\Facades\DB;
use Tests\TenancyTestCase;

/** created_by and updated_by in API responses: the user's id and name, nothing else. */
class RecordUsersTest extends TenancyTestCase
{
    public function test_content_shows_who_created_and_last_updated_it(): void
    {
        $base = $this->url('alpha', 'api/v1/faq-categories');
        $creator = $this->tenantUser('alpha', 'Super Admin');
        $editor = $this->tenantUser('alpha', 'Super Admin');
        $this->inTenant('alpha', fn () => DB::table('users')->where('id', $editor->id)->update(['first_name' => 'Edith', 'last_name' => 'Editor']));
        $createdBy = ['id' => $creator->id, 'name' => 'Test User'];
        $updatedBy = ['id' => $editor->id, 'name' => 'Edith Editor'];

        $id = $this->api($this->token('alpha', $creator))->postJson($base, ['name' => 'Who', 'slug' => 'who-'.uniqid(), 'is_active' => true])
            ->assertCreated()->assertJsonPath('data.created_by', $createdBy)->assertJsonPath('data.updated_by', $createdBy)->json('data.id');
        // Sending the fields changes nothing: they follow the token's user.
        $this->api($this->token('alpha', $editor))->patchJson("$base/$id", ['name' => 'Who 2', 'created_by' => $editor->id])->assertOk();

        $this->api()->getJson("$base/$id")->assertOk()
            ->assertJsonPath('data.created_by', $createdBy)->assertJsonPath('data.updated_by', $updatedBy);
        $row = collect($this->api()->getJson("$base?per_page=100")->assertOk()->json('data'))->firstWhere('id', $id);
        $this->assertSame([$createdBy, $updatedBy], [$row['created_by'], $row['updated_by']]);

        $this->inTenant('alpha', fn () => FaqCategory::withTrashed()->find($id)->forceDelete());
    }

    public function test_a_record_nobody_signed_in_saved_has_null(): void
    {
        $id = $this->inTenant('alpha', function () {
            $category = new FaqCategory;
            $category->forceFill(['name' => 'Nobody', 'slug' => 'nobody-'.uniqid(), 'is_active' => true, 'created_by' => null, 'updated_by' => null])->save();

            return $category->id;
        });

        $data = $this->api()->getJson($this->url('alpha', "api/v1/faq-categories/$id"))->assertOk()->json('data');
        $this->assertArrayHasKey('created_by', $data);
        $this->assertNull($data['created_by']);

        $this->inTenant('alpha', fn () => FaqCategory::withTrashed()->find($id)->forceDelete());
    }

    /** Records inside /about are presented like everywhere else (they used to be raw). */
    public function test_the_about_page_shows_them_and_no_internal_columns(): void
    {
        $user = $this->tenantUser('alpha');
        $id = $this->inTenant('alpha', function () use ($user) {
            $value = new CoreValue;
            $value->forceFill(['title' => 'Honesty', 'is_active' => true, 'created_by' => $user->id, 'updated_by' => $user->id])->save();

            return $value->id;
        });

        $value = collect($this->api()->getJson($this->url('alpha', 'api/v1/about'))->assertOk()->json('data.core_values'))->firstWhere('id', $id);
        $this->assertSame(['id' => $user->id, 'name' => 'Test User'], $value['created_by']);
        $this->assertArrayNotHasKey('deleted_at', $value);

        $this->inTenant('alpha', fn () => CoreValue::withTrashed()->find($id)->forceDelete());
    }
}
