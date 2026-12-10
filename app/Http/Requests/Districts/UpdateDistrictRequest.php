<?php

namespace App\Http\Requests\Districts;

use App\Models\District;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDistrictRequest extends FormRequest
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
        $district = District::find($this->district);
        return [
            // 'name' => 'required|unique:districts'.$this->districts->id,
            'name' => ['required','string','max:255',Rule::unique('districts')->ignore($district->id),],

        ];}

        public function messages(): array
        {
            return [
                'name.required' => 'Please enter the district name',
                'name.unique' => 'District name already taken',
                
                
            ];
        }
}
