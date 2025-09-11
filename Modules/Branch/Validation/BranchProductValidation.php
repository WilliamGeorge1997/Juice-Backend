<?php

namespace Modules\Branch\Validation;

trait BranchProductValidation
{
    protected function validateUpdate($data){
        return validator($data,[
            'price'=>'required|numeric',
        ]);
    }

}
