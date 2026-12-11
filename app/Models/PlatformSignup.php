<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Stancl\Tenancy\Database\Concerns\CentralConnection;

/**
 * A request for a new site (central database): a self-service sign-up, or a site a
 * platform admin asked for in the console or through the platform API. Every request
 * waits for approval before anything is created. How it went:
 *   awaiting_approval  sent, waiting for a platform admin (nothing is created yet)
 *   rejected           refused by a platform admin (review_note says why)
 *   pending            approved, the site is being created in the background
 *   ready              the site exists and the sign-in details were emailed
 *   email_failed       the site exists but the email did not go out
 *   failed             creating the site failed (rolled back)
 */
class PlatformSignup extends Model
{
    use CentralConnection;

    public const AWAITING_APPROVAL = 'awaiting_approval';

    public const REJECTED = 'rejected';

    public const PENDING = 'pending';

    public const STATUSES = [self::AWAITING_APPROVAL, self::REJECTED, self::PENDING, 'ready', 'email_failed', 'failed'];

    /** Statuses that still hold their subdomain (no one else may ask for it). */
    public const OPEN = [self::AWAITING_APPROVAL, self::PENDING];

    public const SOURCE_SELF_SERVICE = 'self_service';

    public const SOURCE_CONSOLE = 'console';

    public const SOURCE_API = 'api';

    protected $guarded = ['id'];

    protected $hidden = ['admin_password'];

    /** admin_password is the Super Admin's chosen password, encrypted, and wiped once the site exists. */
    protected $casts = ['reviewed_at' => 'datetime', 'admin_password' => 'encrypted', 'send_credentials' => 'boolean'];

    public function requester()
    {
        return $this->belongsTo(CentralUser::class, 'requested_by');
    }

    public function isFromAdmin(): bool
    {
        return in_array($this->source, [self::SOURCE_CONSOLE, self::SOURCE_API], true);
    }

    public function reviewer()
    {
        return $this->belongsTo(CentralUser::class, 'reviewed_by');
    }

    public function isAwaitingApproval(): bool
    {
        return $this->status === self::AWAITING_APPROVAL;
    }
}
