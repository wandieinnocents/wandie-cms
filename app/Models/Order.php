<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** An order placed through the website checkout. */
class Order extends Model
{
    use SoftDeletes;

    public const STATUSES = [
        'pending' => 'Pending',
        'confirmed' => 'Confirmed',
        'processing' => 'Processing',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
    ];

    public const STATUS_BADGES = [
        'pending' => 'bg-warning text-dark',
        'confirmed' => 'bg-info',
        'processing' => 'bg-primary',
        'completed' => 'bg-success',
        'cancelled' => 'bg-secondary',
    ];

    /** Payment state. Online payments (Pesapal, ...) set it themselves; cash and bank start unpaid. */
    public const PAYMENT_STATUSES = [
        'unpaid' => 'Unpaid',
        'pending' => 'Awaiting payment',
        'paid' => 'Paid',
        'failed' => 'Payment failed',
    ];

    public const PAYMENT_STATUS_BADGES = [
        'unpaid' => 'bg-secondary',
        'pending' => 'bg-warning text-dark',
        'paid' => 'bg-success',
        'failed' => 'bg-danger',
    ];

    protected $fillable = [
        'order_number', 'first_name', 'last_name', 'phone', 'email', 'company',
        'delivery_method', 'address', 'city', 'notes', 'payment_method',
        'payment_status', 'payment_reference', 'payment_details', 'paid_at',
        'subtotal', 'delivery_fee', 'total', 'status', 'admin_notes', 'ip_address', 'return_url',
    ];

    protected $casts = [
        'payment_details' => 'array',
        'paid_at' => 'datetime',
    ];

    public function getPaymentStatusLabelAttribute(): string
    {
        return self::PAYMENT_STATUSES[$this->payment_status] ?? ucfirst((string) $this->payment_status);
    }

    public function getPaymentStatusBadgeAttribute(): string
    {
        return self::PAYMENT_STATUS_BADGES[$this->payment_status] ?? 'bg-secondary';
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getCustomerNameAttribute(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }

    public function getPaymentLabelAttribute(): string
    {
        // payment_method holds the payment method's slug.
        if ($this->payment_method === PaymentMethod::CASH) {
            return $this->delivery_method === 'pickup' ? 'Cash on Pickup' : 'Cash on Delivery';
        }

        return PaymentMethod::withTrashed()->where('slug', $this->payment_method)->value('name')
            ?? ($this->payment_method === PaymentMethod::BANK ? 'Bank Transfer' : ucfirst((string) $this->payment_method));
    }

    /** BMX-YYMMDD-#### : unique, readable order number. */
    public static function newNumber(): string
    {
        do {
            $number = 'BMX-'.now()->format('ymd').'-'.random_int(1000, 9999);
        } while (static::withTrashed()->where('order_number', $number)->exists());

        return $number;
    }
}
