<?php

namespace App\Http\Controllers\BackEnd\Villages;

use App\Http\Controllers\Controller;
use App\Http\Requests\Villages\StoreVillageRequest;
use App\Http\Requests\Villages\UpdateVillageRequest;
use App\Models\Parish;
use App\Models\Village;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VillageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $villages = Village::orderBy('created_at', 'desc')->with('parish')->get();
        // return $villages;
        return view('backend.pages_backend.villages.index',compact('villages'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $parishes = Parish::orderBy('parish_name','asc')->get();
        // return $parishes;
        return view('backend.pages_backend.villages.create',compact('parishes'));
        
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreVillageRequest $request)
    {
        $user_id = Auth::user()->id;

        $village = new Village();
        $village->parish_id = $request->parish_id;
        $village->village_name = $request->village_name;
        $village->created_by = $user_id;
        $village->updated_by = $user_id;
        $village->save();

        return redirect('/villages')->with('messagesave', 'Village added successfuly');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $village = Village::findOrFail($id);
        return view('backend.pages_backend.villages.show',compact('village'));

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $village = Village::findOrFail($id);
        $parishes = Parish::orderBy('parish_name','asc')->get();
        return view('backend.pages_backend.villages.edit',compact('village','parishes'));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateVillageRequest $request, $id)
    {
        $user_id = Auth::user()->id;

        $village = Village::findOrFail($id);
        $village->parish_id = $request->parish_id;
        $village->village_name = $request->village_name;
        $village->created_by = $user_id;
        $village->updated_by = $user_id;
        $village->save();

        return redirect('/villages')->with('messageupdate', 'Village updated successfuly');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $village = Village::findOrFail($id);
        $village->delete();
        return redirect('/villages')->with('messagedelete', 'Village deleted successfuly');

    }
}
