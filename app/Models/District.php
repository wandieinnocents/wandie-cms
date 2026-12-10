<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Stancl\Tenancy\Database\Concerns\CentralConnection;
// use Illuminate\Database\Eloquent\SoftDeletes;

class District extends Model
{
    /** @var string */
    // Shared reference data: always on the CENTRAL database, for every tenant.
    // (Loggable removed: its `logs` table only exists in tenant databases.)
    use HasFactory, CentralConnection;
    // protected $dates = ['deleted_at'];

    public function counties()
    {
        return $this->hasMany(County::class);
    }
}

