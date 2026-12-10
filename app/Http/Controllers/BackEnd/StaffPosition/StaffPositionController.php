<?php

namespace App\Http\Controllers\BackEnd\StaffPosition;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StaffPosition;
use Illuminate\Support\Facades\Auth;
use App\Models\User;


class StaffPositionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $staff_positions = StaffPosition::orderBy('created_at','desc')->get();
        $users_array = User::select('id','first_name','last_name')->get();
        $data = [
            'staff_positions' => $staff_positions,
            'users_array' => $users_array,
        ];
        return view('backend.pages_backend.staff_positions.index',$data);

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('backend.pages_backend.staff_positions.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // validate data fields
        $validatedData = $request->validate([
            'name' => 'required|string|unique:staff_positions,name|max:255',
            'status' => 'nullable',
        ]);

        // create brand
       $staff_position = new StaffPosition();
       $staff_position->name    = $request->name;
       $staff_position->status    = $request->status;
       $staff_position->created_by     =  Auth::user()->id;
       //$staff_position->updated_by     =  Auth::user()->id;
        // save brand
       $staff_position->save();
         return redirect()->route('staff_positions.index')->with('messagesave', 'Staff Position has been added successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $staff_position = StaffPosition::findOrFail($id);
       
        $data = [
            'staff_position' => $staff_position,
        ];
        return view('backend.pages_backend.staff_positions.edit',$data);

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
         // validate data fields
         $validatedData = $request->validate([
            'name' => 'required|string|unique:staff_positions,name,' . $id . '|max:255',
            'status' => 'nullable',
        ]);

        // create brand
       $staff_position =  StaffPosition::findOrFail($id);
       $staff_position->name    = $request->name;
       $staff_position->status    = $request->status;
    //    $staff_position->created_by     =  Auth::user()->id;
       $staff_position->updated_by     =  Auth::user()->id;
        // save brand
       $staff_position->save();
         return redirect()->route('staff_positions.index')->with('messageupdate', 'Staff Position has been updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $staff_position = StaffPosition::findOrFail($id);
        $staff_position->delete();
        return redirect()->route('staff_positions.index')->with('messagedelete', 'Staff Position has been deleted successfully.');
    }
}
