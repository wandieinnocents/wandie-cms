<?php

namespace App\Http\Requests\Districts;

use Illuminate\Foundation\Http\FormRequest;

class StoreDistrictRequest extends FormRequest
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
            'name' => 'required|unique:districts',
        ];
    }

    public function messages(): array
     {
         return [
             'name.required' => 'Please enter the district name',
             'name.unique' => 'District name already taken',
             
             
         ];
     }
}
