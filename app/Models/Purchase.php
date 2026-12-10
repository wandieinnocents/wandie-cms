<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Purchase extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'purchase_reference',
        'supplier_id',
        'branch_id',
        'products',
        'purchase_date',
        'purchase_total_amount',
        'purchase_discount',
        'discount_type',
        'purchase_final_total',
        'paid_amount',
        'balance',
        'payment_status',
        'purchase_status',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'products' => 'array',
        'purchase_date' => 'date',
        'purchase_total_amount' => 'decimal:2',
        'purchase_discount' => 'decimal:2',
        'purchase_final_total' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'balance' => 'decimal:2',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function purchase_installments()
    {
        return $this->hasMany(PurchaseInstallment::class);
    }

    /**
     * Get payment status label
     */
    public function getPaymentStatusLabelAttribute()
    {
        return match($this->payment_status) {
            0 => 'Unpaid',
            1 => 'Partial',
            2 => 'Paid',
            default => 'Unknown'
        };
    }

    /**
     * Get payment status badge color
     */
    public function getPaymentStatusBadgeAttribute()
    {
        return match($this->payment_status) {
            0 => 'danger',
            1 => 'warning',
            2 => 'success',
            default => 'secondary'
        };
    }

    /**
     * Get purchase status label
     */
    public function getPurchaseStatusLabelAttribute()
    {
        return match($this->purchase_status) {
            0 => 'Ordered',
            1 => 'Received',
            2 => 'Cancelled',
            default => 'Unknown'
        };
    }

    /**
     * Calculate payment status based on paid amount
     */
    public function calculatePaymentStatus()
    {
        if ($this->paid_amount == 0) {
            return 0; // Unpaid
        } elseif ($this->paid_amount > 0 && $this->paid_amount < $this->purchase_final_total) {
            return 1; // Partial
        } else {
            return 2; // Paid
        }
    }
}
