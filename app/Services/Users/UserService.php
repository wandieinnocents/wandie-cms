<?php

namespace App\Services\Users;

use Illuminate\Support\Facades\DB;

class UserService
{
    public function pluckUserFullName(bool $includeDeleted=false): array
    {
        $query = DB::table('users')
                ->select(DB::raw('CONCAT(first_name, " ", last_name) AS full_name, id'))
                ->orderBy('first_name','asc');
        // If $includeDeleted is true, this condition is skipped, effectively fetching all users (active and soft-deleted).
        if (!$includeDeleted) {
            $query->whereNull('deleted_at');
        }
        return $query->pluck('full_name', 'id')->toArray();
    }
   
}