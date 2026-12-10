<?php

namespace App\Http\Requests\Counties;

use App\Models\County;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCountyRequest extends FormRequest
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
        $county = County::find($this->county);
        return [
            'county_name' => ['required','max:255',Rule::unique('counties')->ignore($county->id),],
            'district_id' => 'required',
            
        ];
    }

    public function messages(): array
     {
         return [
             'county_name.required' => 'Please enter the county name',
             'county_name.unique' => 'County name already being used',
             'district_id.required' => 'Please select a district',
             
             
         ];
     }
}
