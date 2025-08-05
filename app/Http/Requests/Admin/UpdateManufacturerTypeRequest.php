<?php

namespace App\Http\Requests\Admin;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateManufacturerTypeRequest extends FormRequest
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
                        Rule::unique('manufacturer_types', 'name')->where(function ($query) {
                            return $query->whereNotNull('deleted_at');
                        })->ignore($this->brand),
                    ]

        ];
    }
}
