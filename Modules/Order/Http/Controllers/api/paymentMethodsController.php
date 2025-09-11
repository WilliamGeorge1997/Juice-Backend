<?php

namespace Modules\Order\Http\Controllers\api;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Common\Helper\PaginatorHelper;
use Modules\Coupon\Entities\Coupon;
use Modules\Order\DTO\OrderDto;
use Modules\Order\Service\OrderService;
use Modules\Order\Service\PaymentMethodService;
use Modules\Order\Transformers\CookerOrdersResource;
use Modules\Order\Validation\OrderValidation;


class paymentMethodsController extends Controller
{
    private $paymentMethodService;
    public function __construct(PaymentMethodService $paymentMethodService)
    {
        $this->paymentMethodService = $paymentMethodService;
    }

    public function index(Request $request)
    {
        $data = $this->paymentMethodService->active();
        return return_msg(true,'Payment Methods',$data);
    }


}
