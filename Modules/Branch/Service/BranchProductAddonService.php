<?php

namespace Modules\Branch\Service;

use Modules\Product\Entities\AddonValue;
use Modules\Branch\Entities\BranchProductAddonValue;

class BranchProductAddonService
{
    public function findAll($branch, $product, $data = [], $relations = [])
    {
        $branchProductAddonValues = BranchProductAddonValue::with(['addon', 'addonValue'])
            ->where('branch_id', $branch->id)
            ->where('product_id', $product->id)
            ->get();

        $addons = $branchProductAddonValues->groupBy('addon_id')->map(function ($addonValues) {
            $addon = $addonValues->first()->addon;
            $values = $addonValues->map(function ($item) {
                return $item->addonValue;
            });

            return [
                'id' => $addon->id,
                'addon' => $addon,
                'values' => $values,
                'multi_select' => $addon->multi_select ?? 0,
            ];
        })->values();

        return $addons;
    }

    public function findById($branch, $product, $addon)
    {
        return BranchProductAddonValue::where('branch_id', $branch->id)
            ->where('product_id', $product->id)
            ->where('addon_id', $addon->id)
            ->with('addonValue')
            ->get();
    }

    public function findAvailable($branch, $product)
    {
        $usedAddonValueIds = BranchProductAddonValue::where('branch_id', $branch->id)
            ->where('product_id', $product->id)
            ->pluck('addon_value_id')->toArray();

        return AddonValue::with(['addon' => function ($query) {
            $query->active();
        }])
            ->whereNotIn('id', $usedAddonValueIds)
            ->get()
            ->groupBy('addon.id')
            ->map(fn($values) => [
                'addon' => $values->first()->addon,
                'values' => $values
            ])->values();
    }

    public function save($branch, $product, $data)
    {
        foreach ($data['addon_values'] as $addonValue) {
            BranchProductAddonValue::create([
                'branch_id' => $branch->id,
                'product_id' => $product->id,
                'addon_id' => $addonValue['addon_id'],
                'addon_value_id' => $addonValue['addon_value_id'],
                'price' => $addonValue['price'],
            ]);
        }
    }

    public function update($branch, $product, $addonId, $data)
    {
        if (isset($data['prices'])) {
            foreach ($data['prices'] as $addonValueId => $price) {
                BranchProductAddonValue::where('branch_id', $branch->id)
                    ->where('product_id', $product->id)
                    ->where('addon_id', $addonId)
                    ->where('id', $addonValueId)
                    ->update(['price' => $price]);
            }
        }
    }

    public function deleteAddonValue($branch, $product, $addonId, $addonValueId)
    {
        return BranchProductAddonValue::where('branch_id', $branch->id)
            ->where('product_id', $product->id)
            ->where('addon_id', $addonId)
            ->where('id', $addonValueId)
            ->delete();
    }
}
