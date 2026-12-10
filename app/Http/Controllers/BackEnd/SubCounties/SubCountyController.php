<?php

namespace App\Http\Controllers\BackEnd\SubCounties;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubCounties\StoreSubCountyRequest;
use App\Http\Requests\SubCounties\UpdateSubCountyRequest;
use App\Models\County;
use App\Models\SubCounty;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubCountyController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $sub_counties = SubCounty::orderBy('created_at', 'desc')->with('county')->get();
        // return $sub_counties;
        return view('backend.pages_backend.sub_counties.index',compact('sub_counties'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $counties = County::orderBy('county_name', 'asc')->get();
        // return $counties;
        return view('backend.pages_backend.sub_counties.create',compact('counties'));
        
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreSubCountyRequest $request)
    {

        $user_id = Auth::user()->id;

        $sub_county = new SubCounty();
        $sub_county->county_id = $request->county_id;
        $sub_county->sub_county_name = $request->sub_county_name;
        $sub_county->created_by = $user_id;
        $sub_county->updated_by = $user_id;
        // dd($sub_county);
        $sub_county->save();

        return redirect('/admin/sub_counties')->with('messagesave', 'Sub County added successfuly');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $sub_county = SubCounty::find($id);
        return view('backend.pages_backend.sub_counties.show',compact('sub_county'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $sub_county = SubCounty::find($id);
        $counties = County::orderBy('county_name', 'asc')->get();
        return view('backend.pages_backend.sub_counties.edit',compact('sub_county','counties'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateSubCountyRequest $request, $id)
    {
        $user_id = Auth::user()->id;

        $sub_county = SubCounty::find($id);
        $sub_county->county_id = $request->county_id;
        $sub_county->sub_county_name = $request->sub_county_name;
        $sub_county->created_by = $user_id;
        $sub_county->updated_by = $user_id;
        $sub_county->save();

        return redirect('/admin/sub_counties')->with('messageupdate', 'Sub County Updated successfuly');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $ub_county = SubCounty::find($id);
        $ub_county->delete();
        return redirect('/admin/sub_counties')->with('messagedelete', 'Sub County Updated successfuly');

    }
}
