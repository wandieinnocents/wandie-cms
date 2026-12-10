<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

/**
 * A way customers can pay. The slug is the key the website and orders use: "cash" (cash on
 * delivery or pickup), "bank" (bank transfer, which shows the bank accounts from General
 * Settings > Bank Information), and online providers listed in config/payment_gateways.php
 * such as "pesapal" (credentials in General Settings > Payment Service Providers).
 */
class PaymentMethod extends Model
{
    use HasFactory, SoftDeletes;

    public const CASH = 'cash';

    public const BANK = 'bank';

    public const PESAPAL = 'pesapal';

    protected $fillable = [
        'name',
        'slug',
        'status',
        'created_by',
        'updated_by',
    ];

    /** Active methods (status 1), in the order they were added. */
    public function scopeActive($query)
    {
        return $query->where('status', 1)->whereNotNull('slug')->orderBy('id');
    }

    /** A unique slug from the given text, ignoring the record with $ignoreId. */
    public static function uniqueSlug(string $text, ?int $ignoreId = null): string
    {
        $base = Str::slug($text) ?: 'payment-method';
        $slug = $base;
        for ($i = 2; static::withTrashed()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists(); $i++) {
            $slug = $base.'-'.$i;
        }

        return $slug;
    }
}
