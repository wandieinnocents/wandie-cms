<?php

namespace App\Http\Controllers\BackEnd\Counties;

use App\Http\Controllers\Controller;
use App\Models\County;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\District;
use App\Http\Requests\Counties\StoreCountyRequest;
use App\Http\Requests\Counties\UpdateCountyRequest;



class CountyController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $counties = County::orderBy('created_at', 'desc')->with('district')->get();
        // return $counties;
        return view('backend.pages_backend.counties.index',compact('counties'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $districts = District::orderBy('name', 'asc')->get();
        // dd($distrits);

        return view('backend.pages_backend.counties.create',compact('districts'));

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreCountyRequest $request)
    {
        $user_id = Auth::user()->id;

        $county = new County();
        $county->district_id = $request->district_id;
        $county->county_name = $request->county_name;
        $county->created_by = $user_id;
        $county->updated_by = $user_id;
        $county->save();

        return redirect('/admin/counties')->with('messagesave', 'County added successfuly');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $county = County::findOrFail($id);
        return view('backend.pages_backend.counties.show', compact('county'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $districts = District::orderBy('name', 'asc')->get();
        $county = County::findOrFail($id);
       

        return view('backend.pages_backend.counties.edit',compact('districts','county'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateCountyRequest $request, $id)
    {
        $user_id = Auth::user()->id;

        $county = County::findOrFail($id);
        $county->district_id = $request->district_id;
        $county->county_name = $request->county_name;
        $county->created_by = $user_id;
        $county->updated_by = $user_id;
        $county->save();

        return redirect('/admin/counties')->with('messageupdate', 'County Updated Successfuly');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $county = County::findOrFail($id);
        $county->delete();
        return redirect('/admin/counties')->with('messagedelete', 'County Deleted Successfuly');


    }
}
