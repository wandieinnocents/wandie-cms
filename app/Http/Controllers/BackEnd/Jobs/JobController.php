<?php

namespace App\Http\Controllers\BackEnd\Jobs;

use App\Http\Controllers\Controller;
use App\Http\Requests\Jobs\StoreJobRequest;
use App\Http\Requests\Jobs\UpdateJobRequest;
use App\Models\County;
use App\Models\District;
use App\Models\Job;
use App\Models\Parish;
use App\Models\SubCounty;
use App\Models\Village;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $jobs = Job::orderBy('created_at', 'desc')->get();
        
        return view('backend.pages_backend.jobs.index',compact('jobs'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('backend.pages_backend.jobs.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreJobRequest $request)
    {
        $user_id = Auth::user()->id;
        $job = new Job();
        $job->job_name = $request->job_name;
        $job->job_description = $request->job_description;
        $job->created_by = $user_id;
        $job->updated_by = $user_id;
        $job->save();
        return redirect('/admin/jobs')->with('messagesave', 'Job added successfuly');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $job = Job::findOrFail($id);
        return view('backend.pages_backend.jobs.show',compact('job'));
        
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $job = Job::findOrFail($id);
        return view('backend.pages_backend.jobs.edit',compact('job'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateJobRequest $request, $id)
    {
        $user_id = Auth::user()->id;
        $job = Job::findOrFail($id);
        $job->job_name = $request->job_name;
        $job->job_description = $request->job_description;
        $job->created_by = $user_id;
        $job->updated_by = $user_id;
        $job->save();
        return redirect('/admin/jobs')->with('messagesave', 'Job added successfuly');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $job = Job::findOrFail($id);
        $job->delete();
        return redirect('/admin/jobs')->with('messagedelete', $job->job_name . ' ' . 'Job Deleted Successfully');
    }
}
