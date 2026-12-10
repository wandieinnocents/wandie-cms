<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Stancl\Tenancy\Database\Concerns\CentralConnection;

/** A self-service sign-up (central database) and how its background set-up went. */
class PlatformSignup extends Model
{
    use CentralConnection;

    public const STATUSES = ['pending', 'ready', 'email_failed', 'failed'];

    protected $guarded = ['id'];
}
