<?php

namespace Modules\Branch\Entities;

use Modules\Order\Entities\Order;
use Modules\Product\Entities\Product;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Modules\Branch\Entities\DeliveryCharge;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Branch extends Model
{
    use HasFactory, HasTranslations, LogsActivity;

    protected $fillable = ['title', 'phone', 'address', 'is_active', 'image', 'lat', 'long', 'qr_code'];
    public $translatable = ['title'];
    protected static $logName  = 'Branch';
    protected static $logAttributes = ['*'];
    protected static $ignoreChangedAttributes = ['updated_at'];
    protected static $logOnlyDirty = true;

    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }
    protected function serializeDate(\DateTimeInterface $date)
    {
        return $date->format('Y-m-d h:i A');
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function getImageAttribute($value)
    {
        if ($value != null && $value != '') {
            return asset('uploads/branch/' . $value);
        }
        return $value;
    }

    public function deliveryCharges()
    {
        return $this->hasMany(DeliveryCharge::class);
    }
    public function products()
    {
        return $this->belongsToMany(Product::class, 'branch_products')->withPivot('price', 'is_active')->withTimestamps();
    }
}
