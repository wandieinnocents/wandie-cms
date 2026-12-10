<?php

namespace App\Services\Clients;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

/**
 * Single implementation of client creation, shared by the web form and the POS
 * in-page AJAX modal, so both validate and save identically.
 */
class ClientService
{
    /**
     * Shared by create() and ClientController::update() so the two never drift
     * from each other the way they used to (each had its own copy-pasted rules).
     */
    public function validationRules(Request $request, ?int $ignoreClientId = null): array
    {
        $phoneRule = is_client_phone_required() ? 'required' : 'nullable';
        $phoneRule .= '|unique:clients,phone'.($ignoreClientId ? ','.$ignoreClientId : '');

        $isOrganization = $request->input('client_type') === Client::TYPE_ORGANIZATION;

        return [
            // Not "required": every write path already falls back to Individual
            // when this is missing, and the modal's radio can legitimately arrive
            // unchecked if the reset/change-detection JS misfires — that shouldn't
            // block an otherwise-valid submission.
            'client_type' => 'nullable|in:'.Client::TYPE_INDIVIDUAL.','.Client::TYPE_ORGANIZATION,
            // Organization Name is the only field this feature makes required —
            // everything else keeps behaving exactly as it did before Customer
            // Type existed.
            'first_name' => $isOrganization ? 'nullable' : 'required',
            'organization' => $isOrganization ? 'required' : 'nullable',
            'phone' => $phoneRule,
            'client_photo' => 'nullable|mimes:jpeg,jpg,png',
        ];
    }

    /**
     * @throws ValidationException
     */
    public function create(Request $request): Client
    {
        $request->validate($this->validationRules($request));

        $client = new Client;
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
        $client->created_by = Auth::user()->id;

        if ($request->hasfile('client_photo')) {
            $file_featured = $request->file('client_photo');
            $extension = $file_featured->getClientOriginalExtension();
            $filename_featured = time().'.'.$extension;
            $file_featured->move(public_path(public_upload_path('client_photos')), $filename_featured);
            $client->client_photo = public_upload_url('client_photos', $filename_featured);
        }

        $client->save();

        // The code is derived from the id, so it can only be set after saving.
        $client->client_code = 'CLI-'.$client->id;
        $client->save();

        return $client;
    }

    /**
     * @throws ValidationException
     */
    public function update(Request $request, $id): Client
    {
        $request->validate($this->validationRules($request, (int) $id));

        $client = Client::findOrFail($id);
        foreach (['first_name', 'last_name', 'other_names', 'age', 'email', 'profession', 'phone', 'organization', 'tin',
            'business_registration_number', 'country_id', 'address', 'client_status', 'website', 'description'] as $field) {
            $client->{$field} = $request->input($field);
        }
        $client->client_type = $request->client_type ?: Client::TYPE_INDIVIDUAL;
        $client->updated_by = Auth::id();

        if ($request->hasfile('client_photo')) {
            $file = $request->file('client_photo');
            $filename = time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path(public_upload_path('client_photos')), $filename);
            $client->client_photo = public_upload_url('client_photos', $filename);
        }

        $client->client_code = 'CLI-'.$client->id;
        $client->save();

        return $client;
    }

    public function delete($id): Client
    {
        $client = Client::findOrFail($id);
        $client->delete();

        return $client;
    }
}
