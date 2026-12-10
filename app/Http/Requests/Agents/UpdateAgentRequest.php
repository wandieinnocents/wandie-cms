<?php

namespace App\Http\Requests\Agents;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAgentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'district_id' => 'required',
            'county_id' => 'required',
            'sub_county_id' => 'required',
            'parish_id' => 'required',
            'village_id' => 'required',
            'fullname' => 'required',
            'phone' => 'nullable',
            'email' => 'nullable',

        ];
    }

    public function messages(): array {

        return [
            'district_id.required' => 'District is required',
            'county_id.required' => 'County is required',
            'sub_county_id.required' => 'Sub County is required',
            'parish_id.required' => 'Parish is required',
            'village_id.required' => 'Village is required',
            'fullname.required' => 'Your Full Name  is required',
        ];

    }
}
