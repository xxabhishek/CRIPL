<?php

namespace App\Http\Requests\Admin;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class LineRequest extends FormRequest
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
           // 'name' => ['required','unique:lines,name', 'max:255'],
             'name' => [
                'required',
             Rule::unique('lines')->where(function ($query) {
                    $query->where('plant_id', $this->plant_id);
                }), 'max:255'
            ]
        ];
    }
}
