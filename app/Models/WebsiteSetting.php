<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

/** Single-record website settings, such as Mission & Vision and Footer, kept as group + key rows. */
class WebsiteSetting extends Model
{
    protected $fillable = ['group', 'key', 'value', 'updated_by'];

    public static function group(string $group): array
    {
        return static::where('group', $group)->pluck('value', 'key')->all();
    }

    public static function saveGroup(string $group, array $values): void
    {
        foreach ($values as $key => $value) {
            static::updateOrCreate(
                ['group' => $group, 'key' => $key],
                ['value' => $value, 'updated_by' => Auth::id()]
            );
        }
    }
}
