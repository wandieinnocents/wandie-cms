<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Stancl\Tenancy\Database\Concerns\CentralConnection;

class County extends Model
{
    /** @var string */
    // Shared reference data: always on the CENTRAL database, for every tenant.
    // (Loggable removed: its `logs` table only exists in tenant databases.)
    use HasFactory, CentralConnection;

    public function district(){
        //local_key_id //foreign_key_id
        return $this->belongsTo(District::class,'district_id','id');
    }
}

