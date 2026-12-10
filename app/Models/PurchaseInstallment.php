<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseInstallment extends Model
{
    use HasFactory;

    protected $table = 'purchase_installments';
    protected $fillable = ['purchase_id', 'installment_amount', 'installment_date', 'created_by', 'updated_by'];

    protected $casts = [
        'installment_date' => 'date',
        'installment_amount' => 'decimal:2',
    ];

    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
