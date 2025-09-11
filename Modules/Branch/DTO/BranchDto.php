<?php


namespace Modules\Branch\DTO;

use Illuminate\Support\Str;


class BranchDto
{

    public $title;
    public $image;
    public $phone;
    public $address;
    public $lat;
    public $long;
    public $is_active;
    public $qr_code;
    public $delivery_charges;

    public function __construct($request)
    {

        $this->title = ['en' => $request->get('title_en'),'ar' => $request->get('title_ar')];
        $this->phone = $request->get('phone');
        $this->lat = $request->get('lat');
        $this->long = $request->get('long');
        $this->address = $request->get('address');
        $this->delivery_charges = $request->get('delivery_charges');
        if ($request->hasFile('image')) $this->image   = $request->file('image');
        $this->is_active   = isset($request['is_active']) ? 1 :0;
        $this->qr_code = Str::random(60);
    }

    public function dataFromRequest()
    {
        $data =  json_decode(json_encode($this), true);
        if ($data['image'] == null) unset($data['image']);
        if ($data['lat'] == null) unset($data['lat']);
        if ($data['long'] == null) unset($data['long']);
        if ($data['delivery_charges'] == null) unset($data['delivery_charges']);
        return $data;
    }


}
