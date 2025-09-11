<?php

namespace Modules\Order\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class OrderRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        if (Request::isMethod('post'))
            {
                return [
                    'order_method_id' => 'required',
                    'payment_method_id' => 'required',
                    'car_id' => 'required_if:order_method_id,==,2|exists:cars,id',
                    'address_id' => 'required_if:order_method_id,==,3|exists:addresses,id',
                    'details' => 'required|array',
                    'details.*.quantity' => 'required',
                    'details.*.product_id' => 'required|exists:products,id',
                ];
            }
        else{
            return [
                'order_id' => 'sometimes',
                'order_status_id'=>'required',
                'driver_id'=>'required_if:order_status_id,==,4',
            ];

        }
        
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }
}
