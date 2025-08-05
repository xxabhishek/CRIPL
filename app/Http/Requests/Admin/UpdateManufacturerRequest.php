<?php

namespace App\Http\Requests\Admin;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateManufacturerRequest extends FormRequest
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
            'name' => ['required',
                        'max:250',
                        Rule::unique('manufacturers', 'name')->where(function ($query) {
                            return $query->whereNotNull('deleted_at');
                        })->ignore($this->brand),
                    ],
                    'type' => ['required','exists:manufacturer_types,id', 'max:255'],
            'address' => ['required','max:255'],
            'contact_person' => ['required','max:255'],
            'email' => ['required', 'max:255'],
            'mobile' => ['required', 'max:255'],
            

        ];
    }
}
