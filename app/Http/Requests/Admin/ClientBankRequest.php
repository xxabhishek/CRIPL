<?php

namespace App\Http\Requests\Admin;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class ClientBankRequest extends FormRequest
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
            // 'account_no' => ['required','unique:client_banks,name', 'max:255'],
            
            // 'bank_name' => ['required','max:255'],
            // 'account_name' => ['required','max:255'],
            // 'ifsc_code' => 'required|regex:/^[A-Z]{4}0[A-Z0-9]{6}$/',
            // 'cheque_photo' => ['required']
            
        ];
    }
}
