<?php

namespace App\Http\Requests\Admin;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class GradeRequest extends FormRequest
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
        //    'plant_id' => ['required'],
            'name' => [
                'required',
             Rule::unique('grades')->where(function ($query) {
                    $query->where('plant_id', $this->plant_id);
                }), 'max:255'
            ]
        ];
    }
}
