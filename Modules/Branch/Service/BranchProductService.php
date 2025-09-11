<?php


namespace Modules\Branch\Service;

use Modules\Branch\Entities\BranchProduct;
use Modules\Branch\Entities\DeliveryCharge;
use Modules\Product\Service\ProductService;
use Modules\Branch\Entities\BranchProductAddonValue;
use Modules\Branch\Entities\BranchProductAttributeValue;

class BranchProductService
{

    function findAll($branch, $data = [], $relations = [])
    {
        $branchProducts =  BranchProduct::with($relations)->where('branch_id', $branch->id)->latest();
        return getCaseCollection($branchProducts, $data);
    }

    function active()
    {
        return BranchProduct::active()->get();
    }

    function findAvailable($branch, $relations = [])
    {
        $branchProductsIds = $branch->products()->pluck('product_id')->toArray();
        return (new ProductService)->activeWhereNotIn('id', $branchProductsIds, $relations);
    }

    function filter($data)
    {
        $BranchProducts = BranchProduct::active();
        if ($data['query'] ?? null) {
            $BranchProducts = $BranchProducts->whereTranslationLike('title', '%' . $data['query'] . '%');
        }
        return $BranchProducts->get();
    }

    function findById($id)
    {
        return BranchProduct::findOrFail($id);
    }

    function findBy($key, $value)
    {
        return BranchProduct::where($key, $value)->get();
    }

    function save($branch, $data)
    {
        foreach ($data['products'] as $product) {
            if ($product['selected'] == 1) {
                $branch->products()->attach($product['product_id'], ['price' => $product['price'], 'is_active' => isset($product['is_active']) ? 1 : 0]);
            }
        }
    }

    function update($branch, $product_id, $data)
    {
        $BranchProduct = $branch->products()->updateExistingPivot($product_id, $data);
        return $BranchProduct;
    }

    function activate($branch, $product_id)
    {
        $branch->products()->updateExistingPivot($product_id, [
            'is_active' => !$branch->products()->where('product_id', $product_id)->first()->pivot->is_active
        ]);
    }
    function delete($branch, $product_id)
    {
        BranchProductAddonValue::where('branch_id', $branch->id)
            ->where('product_id', $product_id)
            ->delete();
        BranchProductAttributeValue::where('branch_id', $branch->id)
            ->where('product_id', $product_id)
            ->delete();
        $branch->products()->detach($product_id);
    }

    function saveBranchDeliveryCharge($branch_id, $delivery_charges)
    {
        foreach ($delivery_charges as $delivery_charge) {
            if ($delivery_charge['distance'] == null || $delivery_charge['price'] == null) continue;
            DeliveryCharge::create([
                'branch_id' => $branch_id,
                'distance' => $delivery_charge['distance'],
                'price' => $delivery_charge['price']
            ]);
        }
    }

    function deliveryCharges($branch_id)
    {
        return DeliveryCharge::whereBranchId($branch_id)->get();
    }

    function branchProductAttributes($branch, $product)
    {
        $branchAttributeValues = BranchProductAttributeValue::with([
            'productAttribute' => function ($query) {
                $query->select('id', 'title', 'required', 'multi_select', 'override_price', 'product_id');
            },
            'productAttributeValue' => function ($query) {
                $query->select('id', 'attribute_value', 'price', 'product_attribute_id');
            }
        ])
            ->where('branch_id', $branch->id)
            ->where('product_id', $product->id)
            ->get();

        $groupedAttributes = [];
        foreach ($branchAttributeValues as $branchValue) {
            $attributeId = $branchValue->product_attribute_id;
            $attribute = $branchValue->productAttribute;

            if (!isset($groupedAttributes[$attributeId])) {
                $groupedAttributes[$attributeId] = [
                    'id' => $attributeId,
                    'title' => $attribute->title,
                    'required' => $attribute->required,
                    'multi_select' => $attribute->multi_select,
                    'override_price' => $attribute->override_price,
                    'values' => []
                ];
            }

            $groupedAttributes[$attributeId]['values'][] = [
                'id' => $branchValue->productAttributeValue->id,
                'attribute_value' => $branchValue->productAttributeValue->attribute_value,
                'base_price' => $branchValue->productAttributeValue->price,
                'branch_price' => $branchValue->price,
                'branch_attribute_id' => $branchValue->id
            ];
        }
        return collect($groupedAttributes)->values();
    }

    public function findBranchAttributeWithValues($branch, $attributeId)
    {

        $branchAttributeValues = BranchProductAttributeValue::with([
            'productAttribute',
            'productAttributeValue'
        ])
            ->where('branch_id', $branch->id)
            ->where('product_attribute_id', $attributeId)
            ->get();

        if ($branchAttributeValues->isEmpty()) {
            return null;
        }

        $firstValue = $branchAttributeValues->first();
        $attribute = $firstValue->productAttribute;

        return [
            'id' => $attribute->id,
            'title' => $attribute->title,
            'required' => $attribute->required,
            'multi_select' => $attribute->multi_select,
            'override_price' => $attribute->override_price,
            'product_id' => $attribute->product_id,
            'values' => $branchAttributeValues->map(function ($branchValue) {
                return [
                    'id' => $branchValue->productAttributeValue->id,
                    'attribute_value' => $branchValue->productAttributeValue->attribute_value,
                    'base_price' => $branchValue->productAttributeValue->price,
                    'branch_price' => $branchValue->price,
                    'branch_attribute_id' => $branchValue->id
                ];
            })
        ];
    }

    public function updateBranchAttributeValues($branch, $attributeId, $valuesData)
    {
        foreach ($valuesData as $valueData) {
            if (isset($valueData['branch_attribute_id'])) {

                BranchProductAttributeValue::where('id', $valueData['branch_attribute_id'])
                    ->update(['price' => $valueData['branch_price']]);
            }
        }
    }

    public function deleteBranchAttribute($branch, $attributeId)
    {

        return BranchProductAttributeValue::where('branch_id', $branch->id)
            ->where('product_attribute_id', $attributeId)
            ->delete();
    }
}
