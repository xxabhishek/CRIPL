<?php

namespace App\Http\Requests\Admin;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use App\Models\ClientBank;


class UpdateClientBankRequest extends FormRequest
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
       $clientBank = ClientBank::find($this->clientBank);
       
          return 
    [
        // 'account_no' => ['required', 'unique:client_banks,account_no,' . $clientBank->id, 'max:255'],
        // 'bank_name' => ['required', 'max:255'],
        // 'account_name' => ['required', 'unique:client_banks,account_name,' . $clientBank->id, 'max:255'],
        // 'ifsc_code' => ['required', 'max:255'],
    ];

    }
}
