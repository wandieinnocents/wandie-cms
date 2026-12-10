<?php

namespace App\Http\Controllers\BackEnd\Clients;

use App\Http\Controllers\Controller;
use App\Http\Requests\Clients\StoreClientRequest;
use App\Http\Requests\Clients\UpdateClientRequest;
use App\Models\Client;
use App\Models\Country;
use App\Models\EducationHistory;
use App\Models\EmploymentHistory;
use App\Models\VolunteerHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\County;
use App\Models\User;
use App\Models\District;
use App\Models\Job;
use App\Models\Parish;
use App\Models\SubCounty;
use App\Models\Village;
use App\Services\Clients\ClientService;
use Illuminate\Pagination\LengthAwarePaginator;


class ClientController extends Controller
{
    protected $clientService;

    public function __construct(ClientService $clientService)
    {
        $this->clientService = $clientService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $clients = Client::latest()->paginate(100);
        $clients_count = Client::all()->count();
        $user_ids = $clients->pluck('created_by')->merge($clients->pluck('updated_by'))->unique();
        $users_array = User::whereIn('id', $user_ids)->get()->keyBy('id');

        $data = [
            'clients' => $clients,
            'clients_count' => $clients_count,
            'users_array' => $users_array,
        ];
        return view('backend.pages_backend.clients.index', $data);
    }


    public function search_clients(Request $request)
    {
        $query = Client::query();
        $searched_data_string = null;
        $search_query = $request->input('dates');

        if (isset($request['client_name']) && !empty($request['client_name'])) {
            $query->where(function ($q) use ($request) {
                $q->where('first_name', 'like', '%' . $request['client_name'] . '%')
                    ->orWhere('last_name', 'like', '%' . $request['client_name'] . '%')
                    ->orWhere('other_names', 'like', '%' . $request['client_name'] . '%');
            });
            $searched_data_string = "Showing Clients 🚀 with name like " . $request['client_name'];
        } elseif (!empty($request['dates'])) {
            switch ($request['dates']) {
                case 'today':
                    $query->whereDate('created_at', Carbon::today());
                    $searched_data_string = "Showing  records of all clients 🚀 registered today ";
                    break;
                case 'yesterday':
                    $query->whereDate('created_at', Carbon::yesterday());
                    $searched_data_string = "Showing  records of all clients 🚀 registered yesterday ";
                    break;
                case 'custom_date':
                    if (!empty($request['custom_date'])) {
                        $query->whereDate('created_at', $request['custom_date']);
                        $searched_data_string = "Showing  records of all clients 🚀 registered on  " . long_date($request['custom_date']);
                    }
                    break;
                case 'custom_date_range':
                    if (!empty($request['start_date']) && !empty($request['end_date'])) {
                        $query->whereBetween('created_at', [$request['start_date'], $request['end_date']]);
                        $searched_data_string = "Showing  records of all clients  🚀 registered between " . long_date($request['start_date']) . " and " . long_date($request['end_date']);
                    }
                    break;
            }
        }

        // $clients = $query->get();
        $clients_searched_all = $query->get();
        $searched_clients = $query->paginate(200);
        session()->put('searched_clients_session', $searched_clients);
        $data = [
            'searched_data_string' => $searched_data_string,
            'searched_clients' => $searched_clients,
            'searched_clients_count' => $clients_searched_all->count(),
        ];

        return view('backend.pages_backend.clients.searched_clients', $data);
    }

    /**
     * Select2-compatible JSON search-as-you-type endpoint, for pickers that
     * shouldn't dump the entire client table into the page.
     */
    public function ajaxSearch(Request $request)
    {
        $term = trim((string) $request->input('q', ''));
        $page = max(1, (int) $request->input('page', 1));

        $query = Client::query();

        if ($term !== '') {
            $query->where(function ($q) use ($term) {
                $q->where('first_name', 'like', "%{$term}%")
                    ->orWhere('last_name', 'like', "%{$term}%")
                    ->orWhere('other_names', 'like', "%{$term}%")
                    ->orWhere('organization', 'like', "%{$term}%");
            });
        }

        $clients = $query->orderBy('first_name')->paginate(20, ['*'], 'page', $page);

        return response()->json([
            'results' => $clients->map(fn (Client $client) => [
                'id' => $client->id,
                'text' => $client->picker_label,
            ])->values(),
            'pagination' => [
                'more' => $clients->hasMorePages(),
            ],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $countries = Country::orderBy('country_name', 'asc')->get();
        return view('backend.pages_backend.clients.create', compact('countries'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->clientService->create($request);

        return redirect()->route('clients.index')->with('messagesave', 'Client  Created successfully.');
    }

    /**
     * Store a client via AJAX (returns JSON).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function storeAjax(Request $request)
    {
        $client = $this->clientService->create($request);

        return response()->json([
            'success' => true,
            'client' => [
                'id' => $client->id,
                'first_name' => $client->first_name,
                'last_name' => $client->last_name,
                'other_names' => $client->other_names ?? '',
                'phone' => $client->phone ?? '',
                'email' => $client->email ?? '',
                'organization' => $client->organization ?? '',
                'client_type' => $client->client_type,
                'display_name' => $client->display_name,
                'display_meta' => $client->display_meta,
            ],
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $client = Client::findOrFail($id);
        $countries = Country::orderBy('country_name', 'asc')->get();
        $user_record = [
            'created_by' => User::where('id', $client->created_by)->first(),
            'updated_by' => User::where('id', $client->updated_by)->first(),
        ];

        $data = [
            'client' => $client,
            'countries' => $countries,
            'user_record' => $user_record,
        ];

        return view('backend.pages_backend.clients.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $countries = Country::orderBy('country_name', 'asc')->get();
        $client = Client::findOrFail($id);
        return view('backend.pages_backend.clients.edit', compact('countries', 'client'));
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
        $validatedData = $request->validate($this->clientService->validationRules($request, $id));

        $client =  Client::findOrFail($id);
        $client->first_name = $request->first_name;
        $client->last_name = $request->last_name;
        $client->other_names = $request->other_names;
        $client->age = $request->age;
        $client->email = $request->email;
        $client->profession = $request->profession;
        $client->phone = $request->phone;
        $client->organization = $request->organization;
        $client->client_type = $request->client_type ?: Client::TYPE_INDIVIDUAL;
        $client->tin = $request->tin;
        $client->business_registration_number = $request->business_registration_number;
        $client->country_id = $request->country_id;
        $client->address = $request->address;
        $client->client_status = $request->client_status;
        $client->website = $request->website;
        $client->description = $request->description;
        $client->created_by = $request->created_by;
        $client->updated_by = Auth::user()->id;


        // client_photo
        if ($request->hasfile('client_photo')) {
            $file_featured = $request->file('client_photo');
            $extension = $file_featured->getClientOriginalExtension();  //get image extension
            $filename_featured = time() . '.' . $extension;
            $file_featured->move(public_upload_path('client_photos'), $filename_featured);
            $client->client_photo = public_upload_url('client_photos', $filename_featured);
        }

        $client->save();
        // generate supplier code
        $client_unique_id = $client->id;
        $client_code = Client::find($client_unique_id);
        $client_code->client_code = 'CLI-' . $client_unique_id;
        $client_code->save();
        return redirect()->route('clients.index')->with('messagesave', 'Client  Updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $client = Client::findOrFail($id);
        $client->delete();
        return redirect()->route('clients.index')->with('messagedelete', 'Client  Deleted successfully.');
    }
}
