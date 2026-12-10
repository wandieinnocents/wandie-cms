<?php

namespace App\Models;

use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Stancl\Tenancy\Database\Concerns\HasDatabase;
use Stancl\Tenancy\Database\Concerns\HasDomains;
use Stancl\Tenancy\Database\Models\Tenant as BaseTenant;

/**
 * A client site on the Wandie CMS platform. Lives in the central database.
 *
 * Real columns: id, name, status, plan, created_at, updated_at.
 * Anything else set on the model is stored in the `data` JSON column
 * (e.g. contact_email, or the internal `tenancy_db_name` for imported legacy sites).
 */
class Tenant extends BaseTenant implements TenantWithDatabase
{
    use HasDatabase, HasDomains;

    public const STATUS_ACTIVE = 'active';

    public const STATUS_SUSPENDED = 'suspended';

    public static function getCustomColumns(): array
    {
        return [
            'id',
            'name',
            'status',
            'plan',
        ];
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    /**
     * The tenant's primary domain (first one attached).
     */
    public function primaryDomain(): ?string
    {
        return $this->domains()->orderBy('id')->value('domain');
    }
}
