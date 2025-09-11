<?php

namespace Modules\Product\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Modules\Product\Entities\ProductImage;

class ProductRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(Request $request)
    {
        // dd($this->route('product'));

        if (Request::isMethod('post'))
            {
                $rules = [
                'title_ar' => 'required|max:191',
                'title_en' => 'required|max:191',
                'category_id' => 'required|exists:categories,id',
                'price' => 'required|numeric',
                'slider_image' => 'required_if:is_slider,==,1'
                ];
            }
        else{
            $rules = [
                'title_ar' => 'required|max:191',
                'title_en' => 'required|max:191',
                'category_id' => 'required|exists:categories,id',
                'price' => 'required|numeric',
                ];

            if(ProductImage::whereProductId($this->route('product'))->count() == 0){
                $rules +=['images' => 'required'];
            }
            

        }


        return $rules;
    }

    public function messages()
    {

        return [

            'slider_image.required_if' => '  رجاء ادخال صورة السلايد عند اختيار عرض فى معرض الصور ',

        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }
}
