<?php

namespace Modules\Branch\Entities;

use Modules\Branch\Entities\Branch;
use Modules\Product\Entities\Addon;
use Modules\Product\Entities\Product;
use Illuminate\Database\Eloquent\Model;
use Modules\Product\Entities\AddonValue;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BranchProductAddonValue extends Model
{
    use HasFactory;

    protected $fillable = ['branch_id','product_id','addon_id','addon_value_id','price'];

    //Relations
    public function branch(){
        return $this->belongsTo(Branch::class);
    }

    public function product(){
        return $this->belongsTo(Product::class);
    }

    public function addon(){
        return $this->belongsTo(Addon::class);
    }

    public function addonValue(){
        return $this->belongsTo(AddonValue::class);
    }
}
