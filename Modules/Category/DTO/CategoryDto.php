<?php


namespace Modules\Category\DTO;


class CategoryDto
{

    public $title;
    public $category_id;
    public $image;
    public $is_active;

    public function __construct($request)
    {

        $this->title = ['en' => $request->get('title_en'),'ar' => $request->get('title_ar')];
        $this->category_id = $request->get('category_id') ?? null;
        if ($request->hasFile('image')) $this->image   = $request->file('image');
        $this->is_active   = isset($request['is_active']) ? 1 :0;
    }

    public function dataFromRequest()
    {
        $data =  json_decode(json_encode($this), true);
        if ($data['image'] == null) unset($data['image']);
        if ($data['category_id'] == null) unset($data['category_id']);
        return $data;
    }

}
