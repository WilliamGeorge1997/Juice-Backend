<?php

namespace Modules\Order\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Admin\Entities\Admin;
use Modules\Client\Entities\Client;
use Modules\Client\Service\ClientService;
use Modules\Common\Helper\FCMService;
use Modules\Driver\Service\DriverService;
use Modules\Notification\Service\NotificationService;
use Modules\Order\Entities\Order;
use Modules\Order\Entities\OrderDetails;
use Modules\Order\Http\Requests\OrderRequest;
use Modules\Order\Service\OrderService;
use Modules\Order\Service\OrderStatusService;
use Modules\Order\ViewModel\OrderViewModel;

class OrderController extends Controller
{
    private $orderService;
    public function __construct(OrderService $orderService)
    {
        $this->middleware(['auth:admin','prevent-back-history']);
        $this->orderService = $orderService;
        $this->middleware('permission:Index-order|Edit-order', ['only' => ['index']]);
        $this->middleware('permission:Edit-order', ['only' => ['edit','update']]);
    }

    public function index(Request $request)
    {
        $relation =['paymentMethod','branch','orderStatus'];
        if ($request->has('order_status_id')){
            $orders = $this->orderService->findBy('order_status_id',$request['order_status_id'],$relation);
        }else{
            $orders = $this->orderService->findAll($relation);
        }
        if($request->ajax()){
            return response()->json(['data' => $orders]);
        }
        $viewModel = new OrderViewModel();
        return view('order::orders.index',['orders' => $orders, 'viewModel' => $viewModel]);
    }


    public function show($id)
    {
        $relation =[
            'paymentMethod','branch','rate',
            // 'statuses.employee:id,name','statuses.status',
            'orderStatus','branch','details.product',
            'details.attributes.attribute','details.attributes.attributeValue',
            'histories.historible','histories.status',
            'client'
        ];
        $order = $this->orderService->findById($id,$relation);
        return view('order::orders.show',compact('order'));
    }

    public function edit($id)
    {
        $viewModel = new OrderViewModel();
        $order = $this->orderService->findById($id);
        return view('order::orders.edit', compact('viewModel','order'));
    }

    // to change status from Admin Panel
    public function update(OrderRequest $request, $id)
    {
        if (!empty($request->order_id))  $id = $request->order_id;
        $order = $this->orderService->update($id, ['order_status_id'=>$request['order_status_id'],'duration_time'=>$request['duration_time'],'driver_id'=>@$request['driver_id']]);
        $data = [
            'order_status_id' => $request['order_status_id'],
            'order_id' => $id,
            'notes' => @$request['notes'],
            'client_id' => Auth::id()
        ];
        saveHistory($data,Admin::class);
        $this->sendNotificationToClient($id,$order->client_id,$request['order_status_id'],$order->order_method_id);
        return redirect('admin/orders')->with('updated', 'updated');
    }

    function sendNotificationToClient($order_id,$client_id,$status_id,$order_method_id)
    {
        if($status_id == 7){
            // if order is Done then rate order 
            $status = (new OrderStatusService())->findById($status_id);
            $data['title'] = ['en' => 'Rate Service','ar' => 'تقيم الخدمة'];
            $data['description'] = ['en' => 'Please Rate Service for order number ' . $order_id,'ar' => ' نرجو منك تقييم الخدمة للطلب رقم ' . $order_id];
            $data['order_id'] = $order_id;
            $data['user_id'] = $client_id;
            $data['type'] = 2; // refer to rate
            (new NotificationService())->save($data,Client::class);
        }else{
            $status = (new OrderStatusService())->findById($status_id);
            $data['title'] = ['en' => 'Change Order Status','ar' => 'تغير حالة الطلب'];
            $data['description'] = ['en' => 'Change Order Status Number ' . $order_id . ' to ' . $status->getTranslation('title', 'en'),'ar' => 'تغير حالة الطلب رقم ' . $order_id . 'الي ' . $status->title];
            $data['order_id'] = $order_id;
            $data['order_method_id'] = $order_method_id;
            $data['user_id'] = $client_id;
            $data['type'] = 1; // refer to normal order status
            (new NotificationService())->save($data,Client::class);
        }

        $fcm = new FCMService;
        $client_token = (new ClientService())->findToken($client_id);
		if($client_token?? null)$fcm->sendNotification($data,[$client_token]);
          
       
        
    }


    public function destroy($id)
    {
        $data = ['order_status_id'=>5,'notes'=> $request['notes'] ?? null];
        $this->orderService->update($id,$data);
        // $this->orderService->delete($id);
        return response()->json(['data' => 'success'],200);
    }



    public function ajax_order_time(Request $request)
    {
        return view('order::orders.ajax.order_time', ['order' => $this->orderService->findById($request->id), 'viewModel' =>  new OrderViewModel()]);
    }

    public function ajax_order_status(Request $request)
    {
        return view('order::orders.ajax.order_status', ['order' => $this->orderService->findById($request->id), 'viewModel' =>  new OrderViewModel()]);
    }

    public function ajax_driver(Request $request)
    {
        $order = $this->orderService->findById($request->id);
        $order->getdistance = $order->getdistance();
        return view('order::orders.ajax.driver', ['order' => $order, 'viewModel' =>  new OrderViewModel()]);
    }
   
}
