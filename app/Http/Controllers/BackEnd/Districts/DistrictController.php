<?php

namespace App\Http\Controllers\BackEnd\Districts;

use App\Http\Controllers\Controller;
use App\Models\District;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Districts\StoreDistrictRequest;
use App\Http\Requests\Districts\UpdateDistrictRequest;


class DistrictController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $districts = District::orderBy('created_at', 'desc')->get();
        // return $districts;
        return view('backend.pages_backend.districts.index',compact('districts'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // dd("create districts");
        return view('backend.pages_backend.districts.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreDistrictRequest $request)
    {
        $user_id = Auth::user()->id;

        $district = new District();
        $district->name = $request->name;
        $district->created_by = $user_id;
        $district->updated_by = $user_id;
        $district->save();

        return redirect('/admin/districts')->with('messagesave', 'District added successfuly');

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $district = District::findOrFail($id);
        return view('backend.pages_backend.districts.show', compact('district'));

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $district = District::findOrFail($id);
        return view('backend.pages_backend.districts.edit', compact('district'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateDistrictRequest $request, $id)
    {
        $user_id = Auth::user()->id;

        $district =  District::findOrFail($id);
        $district->name = $request->name;
        $district->created_by = $user_id;
        $district->updated_by = $user_id;
        $district->save();

        return redirect('/admin/districts')->with('messagesave', 'District Updated successfuly');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $district = District::findOrFail($id);
        // dd($district);counties
        // $district->counties()->delete();
        $district->delete();
        return redirect('/admin/districts')->with('messagedelete', $district->name . ' ' . 'District Deleted Successfully');
    }
}
