<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use HasFactory,SoftDeletes;

    const TYPE_INDIVIDUAL = 'individual';
    const TYPE_ORGANIZATION = 'organization';

    /**
     * Single source of truth for how a client is named across every module
     * (POS, invoices, quotations, bookings, loans, projects, asset hires) —
     * avoids each picker re-deriving this independently and inconsistently.
     */
    public function getDisplayNameAttribute(): string
    {
        if ($this->client_type === self::TYPE_ORGANIZATION) {
            $organization = trim((string) $this->organization);
            if ($organization !== '') {
                return $organization;
            }
        }

        $parts = array_filter([$this->first_name, $this->other_names, $this->last_name]);

        return trim(implode(' ', $parts));
    }

    public function getDisplayMetaAttribute(): string
    {
        return implode(' • ', array_filter([$this->phone, $this->email]));
    }

    public function getTypeLabelAttribute(): string
    {
        return $this->client_type === self::TYPE_ORGANIZATION ? 'Organization' : 'Individual';
    }

    public function getPickerLabelAttribute(): string
    {
        $meta = $this->display_meta;

        return $meta !== '' ? "{$this->display_name} — {$meta}" : $this->display_name;
    }
}
