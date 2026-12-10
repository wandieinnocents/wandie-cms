<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** A quotation request sent from the website quote form. */
class Quotation extends Model
{
    use SoftDeletes;

    public const STATUSES = [
        'new' => 'New',
        'reviewing' => 'Reviewing',
        'quoted' => 'Quoted',
        'closed' => 'Closed',
    ];

    public const STATUS_BADGES = [
        'new' => 'bg-warning text-dark',
        'reviewing' => 'bg-info',
        'quoted' => 'bg-success',
        'closed' => 'bg-secondary',
    ];

    protected $fillable = [
        'quotation_number', 'name', 'company', 'phone', 'email', 'request_type', 'location',
        'budget', 'preferred_date', 'details', 'valid_until', 'status', 'admin_notes', 'ip_address',
    ];

    protected $casts = [
        'preferred_date' => 'date',
        'valid_until' => 'date',
    ];

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }

    /** BMQ-YYMMDD-#### : unique, readable quotation number. */
    public static function newNumber(): string
    {
        do {
            $number = 'BMQ-'.now()->format('ymd').'-'.random_int(1000, 9999);
        } while (static::withTrashed()->where('quotation_number', $number)->exists());

        return $number;
    }
}
