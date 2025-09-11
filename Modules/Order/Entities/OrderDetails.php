<?php

namespace Modules\Order\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Product\Entities\Product;

class OrderDetails extends Model
{
    use HasFactory;

    protected $fillable = ['total', 'price', 'quantity', 'order_id', 'product_id', 'note'];


    protected function serializeDate(\DateTimeInterface $date)
    {
        return $date->format('Y-m-d h:i A');
    }
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function attributes()
    {
        return $this->hasMany(OrderDetailsAttribute::class);
    }
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
