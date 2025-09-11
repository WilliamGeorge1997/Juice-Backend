<?php

namespace Modules\Product\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Category\Entities\Category;
use Modules\Order\Entities\OrderDetails;
use Spatie\Translatable\HasTranslations;
use Modules\Product\Entities\ProductImage;
use Spatie\Activitylog\Traits\LogsActivity;
use Modules\Product\Entities\ProductAttribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Branch\Entities\Branch;

class Product extends Model
{
    use HasFactory, HasTranslations, LogsActivity;


    protected $fillable = ['title', 'description', 'price', 'is_active', 'category_id'];
    public $translatable = ['title', 'description'];
    protected $appends = ['first_image', 'last_image'];

    protected static $logName  = 'Product';
    protected static $logAttributes = ['*'];
    protected static $ignoreChangedAttributes = ['updated_at'];
    protected static $logOnlyDirty = true;

    //Serialize Date
    protected function serializeDate(\DateTimeInterface $date)
    {
        return $date->format('Y-m-d h:i A');
    }

    //Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }


    //Relations
    public function attributes()
    {
        return $this->hasMany(ProductAttribute::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function orderDetails()
    {
        return $this->hasMany(orderDetails::class);
    }

    public function branches()
    {
        return $this->belongsToMany(Branch::class, 'branch_products')->withPivot('price', 'is_active')->withTimestamps();
    }

    public function addons()
    {
        return $this->belongsToMany(Addon::class)->where('is_active', 1);
    }

    //Gets

    public function getFirstImageAttribute()
    {
        return $this->hasOne(ProductImage::class)->orderBy('id', 'asc');
    }

    public function getLastImageAttribute()
    {
        return $this->hasOne(ProductImage::class)->latest();
    }
}
