<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Stancl\Tenancy\Database\Concerns\CentralConnection;

/** One platform action (central database). Written by App\Services\Platform\PlatformAudit. */
class PlatformAuditLog extends Model
{
    use CentralConnection;

    public const UPDATED_AT = null;

    protected $guarded = ['id'];

    protected $casts = ['details' => 'array', 'created_at' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(CentralUser::class, 'central_user_id');
    }
}
