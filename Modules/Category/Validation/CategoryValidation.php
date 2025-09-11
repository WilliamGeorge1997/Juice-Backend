<?php


namespace Modules\Category\Validation;


trait CategoryValidation
{
    protected function validateStore($data){
        return validator($data,[
            'title_ar'=>'required|max:191',
            'title_en'=>'required|max:191',
            'image'=>'required',
            'category_id'=>'sometimes|nullable|exists:categories,id',
        ]);

    }

    protected function validateUpdate($data){
        return validator($data,[
            'title_ar'=>'required|max:191',
            'title_en'=>'required|max:191',
            'category_id'=>'sometimes|nullable|exists:categories,id',
        ]);

    }

}
