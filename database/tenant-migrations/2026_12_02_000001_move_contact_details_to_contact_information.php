<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Email, phones, WhatsApp number, address and website address move from Website Settings
 * (group "general") to Contact Information (group "contact"). A value already set in
 * Contact Information wins. The WhatsApp number defaults to +256706382817.
 */
return new class extends Migration
{
    private array $keys = ['company_email', 'company_phones', 'whatsapp_number', 'company_address', 'company_website_url'];

    public function up()
    {
        foreach ($this->keys as $key) {
            $general = DB::table('website_settings')->where('group', 'general')->where('key', $key)->value('value');
            $contact = DB::table('website_settings')->where('group', 'contact')->where('key', $key)->value('value');
            $value = filled($contact) ? $contact : ($general ?: ($key === 'whatsapp_number' ? '+256706382817' : null));

            if ($value !== null) {
                DB::table('website_settings')->updateOrInsert(
                    ['group' => 'contact', 'key' => $key],
                    ['value' => $value, 'created_at' => now(), 'updated_at' => now()]
                );
            }
            DB::table('website_settings')->where('group', 'general')->where('key', $key)->delete();
        }
    }

    public function down()
    {
        foreach ($this->keys as $key) {
            $value = DB::table('website_settings')->where('group', 'contact')->where('key', $key)->value('value');
            if ($key !== 'whatsapp_number' && $value !== null) {
                DB::table('website_settings')->updateOrInsert(['group' => 'general', 'key' => $key], ['value' => $value]);
                DB::table('website_settings')->where('group', 'contact')->where('key', $key)->delete();
            }
        }
    }
};
