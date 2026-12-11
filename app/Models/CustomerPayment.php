<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerPayment extends Model
{
    use HasFactory;

    protected $fillables = [
        'first_name',
    ];

    protected $casts = [
        'customer_amount' => 'float',
        'verified_at' => 'datetime',
    ];
}
