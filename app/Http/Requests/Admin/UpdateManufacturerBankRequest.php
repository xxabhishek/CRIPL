<?php

namespace App\Http\Requests\Admin;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use App\Models\ManufacturerBank;
class UpdateManufacturerBankRequest extends FormRequest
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
       $manufacturerBank = ManufacturerBank::find($this->manufacturerBank);
          return [
        // 'account_no' => ['required', 'unique:manufacturer_banks,account_no,' . $manufacturerBank->id, 'max:255'],
        // 'bank_name' => ['required', 'max:255'],
        // 'account_name' => ['required', 'unique:manufacturer_banks,account_name,' . $manufacturerBank->id, 'max:255'],
        // 'ifsc_code' => ['required', 'max:255'],
    ];
    }
}
