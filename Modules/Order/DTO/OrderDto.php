<?php


namespace Modules\Order\DTO;


use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Modules\Order\Entities\Order;

class OrderDto
{

    public $payment_method_id;
    public $client_id;
    public $branch_id;
    public $address_id;
    public $car_id;
    public $coupon;
    public $order_method_id;
    public $payment_status;
    public $details;
    public $notes;
    public $points_discount;

    public function __construct($request)
    {

        $this->client_id = Auth::id();
        if ($request->get('branch_id'))$this->branch_id = $request->get('branch_id');
        if ($request->get('payment_method_id'))$this->payment_method_id = $request->get('payment_method_id');
        if ($request->get('coupon'))$this->coupon = $request->get('coupon');
        if ($request->get('notes'))$this->notes = $request->get('notes');
        if ($request->get('address_id'))$this->address_id = $request->get('address_id');
        if ($request->get('car_id'))$this->car_id = $request->get('car_id');
        $this->order_method_id = $request->get('order_method_id');
        $this->points_discount = (isset($request['points_discount']) && $request['points_discount'] == 1 ) ? 1 : 0 ;
        $this->details = $request->get('details');
    }

    public function dataFromRequest()
    {
        $data =  json_decode(json_encode($this), true);
        $data['uuid'] = $this->getOrderNumber();
        $data['order_status_id'] = 1;
        return array_filter($data);
    }

  

    private function getOrderNumber()
    {
        $latestOrder = Order::orderBy('created_at','DESC')->first();
        $lastId = $latestOrder != null ? $latestOrder->id+1 : 1;
        return '#' . str_pad($lastId, 6, "0", STR_PAD_LEFT);
    }


}
