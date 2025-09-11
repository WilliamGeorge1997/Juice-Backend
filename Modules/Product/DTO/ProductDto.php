<?php

namespace Modules\Product\DTO;


class ProductDto
{

    public $title;
    public $description;
    public $is_active;
    public $price;
    public $category_id;
    public $addons;

    public function __construct($request)
    {

        $this->title = ['en' => $request->get('title_en'), 'ar' => $request->get('title_ar')];
        $this->description = ['en' => $request->get('description_en'), 'ar' => $request->get('description_ar')];
        $this->price = $request->get('price');
        $this->category_id = $request->get('category_id');
        $this->is_active   = isset($request['is_active']) ? 1 : 0;
        $this->addons = $request->get('addons');
    }

    public function dataFromRequest()
    {
        $data =  json_decode(json_encode($this), true);
        if ($data['addons'] == null) unset($data['addons']);
        return $data;
    }
}
