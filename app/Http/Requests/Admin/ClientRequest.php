<?php

namespace App\Http\Requests\Admin;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class ClientRequest extends FormRequest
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
            'name' => ['required','unique:clients,name', 'max:255'],
          
            'address' => ['required','max:255'],
            'contact_person' => ['required','max:255'],
            'email' => ['required','unique:clients,email', 'max:255'],
            'mobile' => ['required','unique:clients,mobile'],
            // 'account_no' => ['required','unique:client_banks,account_no', 'max:255'],
            // 'bank_name' => ['required','max:255'],
            // 'account_name' => ['required','unique:client_banks,account_name','max:255'],
            // 'ifsc_code' => 'required|regex:/^[A-Z]{4}0[A-Z0-9]{6}$/',
            // 'client_code' => ['required','max:255'],

        ];
    }
}
