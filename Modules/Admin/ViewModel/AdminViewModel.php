<?php


namespace Modules\Admin\ViewModel;

use Modules\Branch\Entities\Branch;

use Modules\Order\Entities\OrderMethod;
use Modules\Order\Entities\OrderStatus;
use Modules\Order\Entities\PaymentMethod;

class AdminViewModel
{

    public function orderMethod()
    {
        return (new OrderMethod())->get();
    }
    public function paymentMethod()
    {
        return (new PaymentMethod())->get();
    }
    public function orderStatus()
    {
        return (new OrderStatus())->get();
    }
    public function Branches()
    {
        return (new Branch())->get();
    }
}
