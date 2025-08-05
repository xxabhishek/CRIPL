<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePageUpdateRequest extends FormRequest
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
            
            'no' => ['required', 'max:255'],
            'txt' => ['required'],       
            'brand_id' => ['required', 'exists:brands,id'],
            'model_category_id' => ['required', 'exists:model_categories,id'],
            'model_id' => ['required', 'exists:models,id'],
            'variant_id' => ['required', 'exists:variants,id'],
            'chassis_id' => ['required', 'exists:chassis_masters,id'],
             'chapter_id' => ['required', 'exists:chapters,id'],
             'topic_id' => ['required', 'exists:topics,id'],
              'status' => ['required'],
           
           
        ];
    }
}
