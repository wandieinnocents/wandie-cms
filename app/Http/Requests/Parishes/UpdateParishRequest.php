<?php

namespace App\Http\Requests\Parishes;

use App\Models\Parish;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateParishRequest extends FormRequest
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
        $parish = Parish::find($this->parish);

        return [
            // 'parish_name' => 'required|unique:parishes',
            'parish_name' => ['required','string','max:255',Rule::unique('parishes')->ignore($parish->id),],
            'sub_county_id' => 'required',
            
        ];
    }

    public function messages(): array
     {
         return [
             'parish_name.required' => 'Please enter the a parish name',
             'parish_name.unique' => 'Parish  name already in use',
             'sub_county_id.required' => 'Please select a sub county',
             
             
         ];
     }
}
