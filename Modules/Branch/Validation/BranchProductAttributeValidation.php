<?php

namespace Modules\Branch\Validation;

use Illuminate\Support\Facades\Validator;

trait BranchProductAttributeValidation
{
    public function validateUpdateAttribute($data)
    {
        return Validator::make($data, [
            'price' => 'required|numeric|min:0',
        ], [
            'price.required' => 'السعر مطلوب',
            'price.numeric' => 'السعر يجب أن يكون رقم',
            'price.min' => 'السعر يجب أن يكون أكبر من أو يساوي صفر',
        ]);
    }
}
