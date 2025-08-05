<?php

namespace App\Http\Requests\Admin;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class ManufacturerRequest extends FormRequest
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
     * @return array
     */
    public function rules()
    {
        return [
            'name' => ['required','unique:manufacturers,name', 'max:255'],
            // 'type' => ['required','exists:manufacturer_types,id', 'max:255'],

            'plant_id' => 'required|array',
'plant_id.*' => 'exists:plants,id',
            'address' => ['required','max:255'],
            'contact_person' => ['required','max:255'],
            'email' => ['required','unique:manufacturers,email', 'max:255'],
            'mobile' => ['required','unique:manufacturers,mobile'],
            // 'account_no' => ['required','unique:manufacturer_banks,account_no', 'max:255'],
            
            // 'bank_name' => ['required','max:255'],
            // 'account_name' => ['required','unique:manufacturer_banks,account_name','max:255'],
            // 'ifsc_code' => 'required|regex:/^[A-Z]{4}0[A-Z0-9]{6}$/',
            // 'manufacturer_code' => 'required',

        ];
    }
}
