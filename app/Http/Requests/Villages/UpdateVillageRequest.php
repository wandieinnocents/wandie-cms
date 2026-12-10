<?php

namespace App\Http\Requests\Villages;

use App\Models\Village;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateVillageRequest extends FormRequest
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
        $village = Village::find($this->village);
        return [
            // 'village_name' => 'required|unique:villages',
            'village_name' => ['required','string','max:255',Rule::unique('villages')->ignore($village->id),],
            'parish_id' => 'required',
            
        ];
    }

    public function messages(): array
     {
         return [
             'village_name.required' => 'Please enter the a village name',
             'village_name.unique' => 'Village  name already in use',
             'parish_id.required' => 'Please select a parish',
             
             
         ];
     }
}
