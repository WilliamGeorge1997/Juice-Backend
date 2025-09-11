<?php

namespace Modules\Branch\Entities;

use Modules\Branch\Entities\Branch;
use Modules\Product\Entities\Product;
use Illuminate\Database\Eloquent\Model;
use Modules\Product\Entities\ProductAttribute;
use Modules\Product\Entities\ProductAttributeValue;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BranchProductAttributeValue extends Model
{
    use HasFactory;

    protected $fillable = ['branch_id', 'product_id', 'product_attribute_id', 'product_attribute_value_id', 'price'];

    //Relations
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function productAttribute()
    {
        return $this->belongsTo(ProductAttribute::class);
    }

    public function productAttributeValue()
    {
        return $this->belongsTo(ProductAttributeValue::class);
    }
}
