<?php

namespace App\Http\Controllers\BackEnd\ActivityLogs;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class ActivityLogsController extends Controller
{
    public function all_activity_logs(){

        $all_activity_logs = Activity::all();
        // dd($all_activity_logs);


        return view('backend.pages_backend.activity_logs.all_activity_logs',
       [
        'all_activity_logs' => $all_activity_logs ,


    ]);

    }

    // last logged activity
    public function last_logged_activity(){

        $last_activity_logs = Activity::all()->last();

        $subject            = $last_activity_logs->subject;
        $causer             = $last_activity_logs->causer;
        $description        = $last_activity_logs->description;
        $created_at         = $last_activity_logs->created_at;

        // dd($created_at);

        return view('backend.pages_backend.activity_logs.last_logged_activity',
       [
        'last_activity_logs' => $last_activity_logs ,
        'subject' => $subject ,
        'causer' => $causer ,
        'description' => $description ,
        'created_at' => $created_at ,
    //    'count_districts' => $count_districts


    ]);

    }
}
