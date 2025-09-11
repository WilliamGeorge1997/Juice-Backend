<?php


namespace Modules\Branch\Validation;


trait BranchValidation
{
    protected function validateStore($data){
        return validator($data,[
            'title_ar'=>'required|max:191',
            'title_en'=>'required|max:191',
            // 'image'=>'required',
            // 'tables_number'=>'required',
        ]);

    }

    protected function validateUpdate($data){
        return validator($data,[
            'title_ar'=>'required|max:191',
            'title_en'=>'required|max:191',
        ]);

    }

}
