<?php

namespace App\Http\Controllers\BackEnd\Parishes;

use App\Http\Controllers\Controller;
use App\Http\Requests\Parishes\StoreParishRequest;
use App\Http\Requests\Parishes\UpdateParishRequest;
use App\Models\County;
use App\Models\Parish;
use App\Models\SubCounty;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ParishController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $parishes = Parish::orderBy('created_at', 'desc')->with('sub_county')->get();
        // return $parishes;
        return view('backend.pages_backend.parishes.index',compact('parishes'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $sub_counties = SubCounty::orderBy('sub_county_name', 'asc')->get();
        return view('backend.pages_backend.parishes.create',compact('sub_counties'));
        
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreParishRequest $request)
    {
        $user_id = Auth::user()->id;

        $parish = new Parish();
        $parish->sub_county_id = $request->sub_county_id;
        $parish->parish_name = $request->parish_name;
        $parish->created_by = $user_id;
        $parish->updated_by = $user_id;
        $parish->save();

        return redirect('/admin/parishes')->with('messagesave', 'Parish added successfuly');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $parish = Parish::findOrFail($id);
        return view('backend.pages_backend.parishes.show',compact('parish'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $parish = Parish::findOrFail($id);
        $sub_counties = SubCounty::orderBy('sub_county_name', 'asc')->get();
        return view('backend.pages_backend.parishes.edit',compact('parish','sub_counties'));


    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateParishRequest $request, $id)
    {
        $user_id = Auth::user()->id;

        $parish = Parish::findOrFail($id);
        $parish->sub_county_id = $request->sub_county_id;
        $parish->parish_name = $request->parish_name;
        $parish->created_by = $user_id;
        $parish->updated_by = $user_id;
        $parish->save();

        return redirect('/admin/parishes')->with('messageupdate', 'Parish updated successfuly');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $parish = Parish::findOrFail($id);
        $parish->delete();
        return redirect('/admin/parishes')->with('messagedelete', 'Parish deleted successfuly');

    }
}
