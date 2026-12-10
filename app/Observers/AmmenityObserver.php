<?php

namespace App\Observers;

use App\Models\Amenity;

class AmmenityObserver
{
    /**
     * Handle the Ammenity "created" event.
     *
     * @param  \App\Models\Ammenity  $ammenity
     * @return void
     */

    public function creating(Amenity $ammenity)
    {
        $ammenity->created_by = 1;
    }

    public function created(Amenity $ammenity)
    {
        //
    }

    /**
     * Handle the Ammenity "updated" event.
     *
     * @param  \App\Models\Ammenity  $ammenity
     * @return void
     */
     public function updating(Amenity $ammenity)
     {
        $ammenity->updated_by = 1;
     }


    public function updated(Amenity $ammenity)
    {
        //
    }

    /**
     * Handle the Ammenity "deleted" event.
     *
     * @param  \App\Models\Amenity  $ammenity
     * @return void
     */
    public function deleted(Amenity $ammenity)
    {
        //
    }

    /**
     * Handle the Ammenity "restored" event.
     *
     * @param  \App\Models\Amenity  $Amenity
     * @return void
     */
    public function restored(Amenity $Amenity)
    {
        //
    }

    /**
     * Handle the Amenity "force deleted" event.
     *
     * @param  \App\Models\Amenity  $Amenity
     * @return void
     */
    public function forceDeleted(Amenity $ammenity)
    {
        //
    }
}
