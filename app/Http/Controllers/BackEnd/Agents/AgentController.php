<?php

namespace App\Http\Controllers\BackEnd\Agents;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use Illuminate\Http\Request;
use App\Models\County;
use App\Models\District;
use App\Models\Job;
use App\Models\Parish;
use App\Models\SubCounty;
use App\Models\Village;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Agents\StoreAgentRequest;
use App\Http\Requests\Agents\UpdateAgentRequest;

class AgentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $agents = Agent::orderBy('created_at', 'desc')->with('district', 'county', 'sub_county', 'parish', 'village')->get();
        // return $agents;
        return view('backend.pages_backend.agents.index', compact('agents'));
    }

    // public function get_counties_from_district(Request $request)
    // {
    //     $district_id = $request->district_id;
    //     $counties = County::whereHas('districts', function ($query) use ($district_id) { //         $query->where('id', $district_id);
    //     })->get();

    //     return response()->json(['data' => $counties]);
    // }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $districts = District::orderBy('name', 'asc')->get();
        $counties = County::orderBy('county_name', 'asc')->get();
        $sub_counties = SubCounty::orderBy('sub_county_name', 'asc')->get();
        $parishes = Parish::orderBy('parish_name', 'asc')->get();
        $villages = Village::orderBy('village_name', 'asc')->get();

        // return $counties;


        return view('backend.pages_backend.agents.create', compact('villages', 'districts', 'sub_counties', 'counties', 'parishes'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response */
    public function store(StoreAgentRequest $request)
    {
        $user_id = Auth::user()->id;

        $agent = new Agent();
        $agent->district_id = $request->district_id;
        $agent->county_id = $request->county_id;
        $agent->sub_county_id = $request->sub_county_id;
        $agent->parish_id = $request->parish_id;
        $agent->village_id = $request->village_id;
        $agent->fullname = $request->fullname;
        $agent->phone = $request->phone;
        $agent->email = $request->email;
        $agent->created_by = $user_id;
        $agent->updated_by = $user_id;
        // return $agent;
        $agent->save();

        return redirect('/admin/agents')->with('messagesave', 'Agent added successfuly');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $agent = Agent::findOrFail($id);
        return view('backend.pages_backend.agents.show', compact('agent'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $agent = Agent::findOrFail($id);
        $districts = District::orderBy('name', 'asc')->get();
        $counties = County::orderBy('county_name', 'asc')->get();
        $sub_counties = SubCounty::orderBy('sub_county_name', 'asc')->get();
        $parishes = Parish::orderBy('parish_name', 'asc')->get();
        $villages = Village::orderBy('village_name', 'asc')->get();

        // return $counties;


        return view('backend.pages_backend.agents.edit', compact('villages', 'districts', 'sub_counties', 'counties', 'parishes', 'agent'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateAgentRequest $request, $id)
    {
        // dd($request->all());
        $user_id = Auth::user()->id;

        $agent =  Agent::findOrFail($id);
        $agent->district_id = $request->district_id;
        $agent->county_id = $request->county_id;
        $agent->sub_county_id = $request->sub_county_id;
        $agent->parish_id = $request->parish_id;
        $agent->village_id = $request->village_id;
        $agent->fullname = $request->fullname;
        $agent->phone = $request->phone;
        $agent->email = $request->email;
        $agent->created_by = $user_id;
        $agent->updated_by = $user_id;
        // return $agent;
        $agent->save();

        return redirect('/admin/agents')->with('messageupdate', 'Agent updated successfuly');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $agent = Agent::findOrFail($id);
        $agent->delete();
        return redirect('/admin/agents')->with('messagedelete', 'Agent deleted successfuly');
    }

    public function print_agent_report($id)
    {
        // dd("print report");
        $agent = Agent::findOrFail($id);
        $imagePath   =  public_path('img/logo.png');

        $headd = '<html><body><h1>Main Content Goes Here</h1></body></html>';

        $pdf = \PDF::loadView('backend.pages_backend.agents.print_agent_report', compact('agent', 'imagePath'))
            ->setPaper('A4', 'portrait')
            ->setOptions([
                'margin_top' => 10,
                'margin_bottom' => 10,
                'margin_left' => 15,
                'margin_right' => 15,
                'font_size' => 12,
                'font_family' => 'Arial',
                // 'header_html' => '<div style="text-align: center; font-size: 12px;">Header</div>',
                // 'footer_html' => '<div style="text-align: center; font-size: 10px;">Page: {PAGE_NUM} of {PAGE_COUNT}</div>',
                'encoding' => 'utf-8'
            ]);


        return $pdf->stream('AGENT REPORT FOR ' . $agent->fullname . '.pdf', ['Attachment' => false]);
        //  download pdf
        // return $pdf->download('AGENT REPORT FOR ' .$data->fullname . '.pdf');
    }
}
