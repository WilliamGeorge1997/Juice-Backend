<?php


namespace Modules\Product\Service;


use Illuminate\Support\Facades\DB;
use Modules\Branch\Entities\Branch;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Cache;
use Modules\Product\Entities\Product;
use Modules\Branch\Service\BranchService;
use Modules\Common\Helper\UploaderHelper;
use Modules\Branch\Entities\BranchProduct;
use Modules\Product\Entities\ProductImage;
use Modules\Product\Entities\ProductAttribute;
use Modules\Product\Entities\ProductAttributeValue;
use Modules\Branch\Entities\BranchProductAddonValue;
use Modules\Branch\Entities\BranchProductAttributeValue;

class ProductService
{
    use UploaderHelper;
    function findAll($data = [], $relation = [])
    {
        $products = Product::with($relation);
        return getCaseCollection($products, $data);
    }

    function active()
    {
        return Product::active()->get();
    }

    function filter($data)
    {
        $products = Product::active();
        if ($data['query'] ?? null) {
            $products = $products->whereTranslationLike('title', '%' . $data['query'] . '%');
        }
        return $products->get();
    }

    function findById($id, $relation = [])
    {
        return Product::with($relation)->findOrFail($id);
    }

    function findBy($key, $value)
    {
        return Product::where($key, $value)->get();
    }

    function save($data)
    {
        $product = Product::create($data);
        if (request()->hasFile('images')) {
            $images = request()->file('images');
            foreach ($images as $image) {
                $imageName = $this->upload($image, 'product');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => $imageName
                ]);
            }
        }
        if (isset($data['addons']) && count($data['addons']) >= 1) {
            $product->addons()->sync($data['addons']);
        }

        return $product;
    }

    function update($id, $data)
    {
        $Product = $this->findById($id);
        if (request()->hasFile('images')) {
            $images = request()->file('images');
            foreach ($images as $image) {
                $imageName = $this->upload($image, 'product');
                ProductImage::create([
                    'product_id' => $id,
                    'image' => $imageName
                ]);
            }
        }
        $Product->update($data);
        $Product->addons()->sync(@$data['addons']);
        return $Product;
    }

    function activate($id)
    {
        $Product = $this->findById($id);
        $Product->is_active = !$Product->is_active;
        $Product->save();
    }
    function delete($id)
    {
        $Product = $this->findById($id);
        foreach ($Product->images as $row) {
            File::delete(public_path('uploads/product/' . $this->getImageName('product', $row->image)));
        }
        $Product->delete();
    }

    function attributeStore($data)
    {
        return ProductAttribute::create($data);
    }

    function attributeUpdate($id, $data)
    {
        $attribute = $this->findAttribute($id);
        return $attribute->update($data);
    }

    function attributeValuesStore($data)
    {
        foreach ($data['attribute_values'] as $attribute_value) {
            ProductAttributeValue::create($attribute_value);
        }
    }

    function attributeValuesUpdate($id, $data)
    {
        $ids = array_column($data['attribute_values'], 'id');
        ProductAttributeValue::where('product_attribute_id', $id)->whereNotIn('id', $ids)->delete();
        foreach ($data['attribute_values'] as $attribute_value) {
            ProductAttributeValue::updateOrCreate(['id' => $attribute_value['id']], $attribute_value);
        }
    }

    function findAttribute($id, $relation = [])
    {
        return ProductAttribute::with($relation)->findOrFail($id);
    }
    function productAttributes($id)
    {
        return ProductAttribute::whereProductId($id)->get();
    }

    function deleteProductAttributes($id)
    {
        $product_Attribute = $this->findAttribute($id);
        return $product_Attribute->delete();
    }

    function branchCategoryProducts($branch_id, $category_id)
    {
        $branchProducts = BranchProduct::active()
            ->where('branch_id', $branch_id)
            ->with([
                'product' => function ($query) use ($category_id) {
                    $query->active()
                        ->where('category_id', $category_id)
                        ->with(['images', 'category' => function ($query) {
                            $query->active();
                        }, 'attributes' => function ($query) {
                            $query->active()->with('values');
                        }, 'addons' => function ($query) {
                            $query->active()->with('values');
                        }]);
                }
            ])
            ->whereHas('product', function ($query) use ($category_id) {
                $query->active()->where('category_id', $category_id);
            })
            ->active()
            ->get();

        $productIds = $branchProducts->pluck('product_id');

        $branchAttributePrices = BranchProductAttributeValue::where('branch_id', $branch_id)
            ->whereIn('product_id', $productIds)
            ->pluck('price', 'product_attribute_value_id');

        $branchAddonPrices = BranchProductAddonValue::where('branch_id', $branch_id)
            ->whereIn('product_id', $productIds)
            ->pluck('price', 'addon_value_id');

        return $branchProducts->map(function ($branchProduct) use ($branchAttributePrices, $branchAddonPrices) {
            $product = $branchProduct->product;
            $product->branch_price = $branchProduct->price;
            $product->branch_attribute_prices = $branchAttributePrices;
            $product->branch_addon_prices = $branchAddonPrices;
            return $product;
        });
    }


    function checkOverridePriceAttribute($product_id)
    {
        return ProductAttribute::whereProductId($product_id)->whereOverridePrice(1)->exists();
    }
    function deleteProductPhotos($id)
    {
        $productImage =  ProductImage::where('id', $id)->firstorfail();
        File::delete(public_path('uploads/product/' . $this->getImageName('product', $productImage->image)));
        return $productImage->delete();
    }

    public function activeWhereNotIn($key, $values, $relations = [])
    {
        return Product::active()->whereNotIn($key, $values)->with($relations)->get();
    }
}
