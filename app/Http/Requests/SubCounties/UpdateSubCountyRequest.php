<?php

namespace App\Http\Requests\SubCounties;

use App\Models\SubCounty;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSubCountyRequest extends FormRequest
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
        $sub_county = SubCounty::find($this->sub_county);
        return [
            // 'sub_county_name' => 'required|unique:sub_counties'.$sub_county->id,
            'sub_county_name' => ['required','string','max:255',Rule::unique('sub_counties')->ignore($sub_county->id),],
            'county_id' => 'required',
            
        ];
    }

    public function messages(): array
     {
         return [
             'sub_county_name.required' => 'Please enter the sub county name',
             'sub_county_name.unique' => 'Sub County name already taken',
             'county_id.required' => 'Please select a county',
             
             
         ];
     }
}
