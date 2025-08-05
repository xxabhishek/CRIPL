<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class InwardRequest extends FormRequest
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
            'vehicle_no' => ['required'],
            'client_id' => ['required', 'exists:clients,id'],
            'invoice_date' => ['required', 'date', 'before_or_equal:today'],
            'manufacturer_id' => ['required', 'exists:manufacturers,id'],
            'plant_id' => ['required'],
            'challan_date' => ['required', 'date', 'before_or_equal:today'],
        ];
    }
}
