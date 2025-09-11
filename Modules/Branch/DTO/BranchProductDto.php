<?php

namespace Modules\Branch\DTO;


class BranchProductDto
{
    public $price;
    public $is_active;

    public function __construct($request)
    {
        $this->price = $request->get('price');
        $this->is_active   = isset($request['is_active']) ? 1 :0;
    }

    public function dataFromRequest()
    {
        $data =  json_decode(json_encode($this), true);
        return $data;
    }


}
