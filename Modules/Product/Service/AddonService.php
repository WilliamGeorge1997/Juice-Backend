<?php


namespace Modules\Product\Service;


use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Modules\Branch\Entities\Branch;
use Modules\Branch\Service\BranchService;
use Modules\Product\Entities\Product;
use Modules\Common\Helper\UploaderHelper;
use Modules\Product\Entities\Addon;
use Modules\Product\Entities\AddonValue;
use Modules\Product\Entities\ProductAttribute;
use Modules\Product\Entities\ProductAttributeValue;
use Modules\Product\Entities\ProductImage;

class AddonService
{
    use UploaderHelper;
    function findAll($data = [],$relation = [])
    {
        $addons = Addon::with($relation)->available();
        
        return getCaseCollection($addons, $data);
    }

    function active()
    {
        return Addon::active()->available()->get();
    }

    function store($data)
    {
        return Addon::create($data);
    }

    function update($id, $data)
    {
        $addon = $this->find($id);
        return $addon->update($data);
    }

    function storeValues($data)
    {
        foreach ($data as $addon_value) {
            if ($addon_value['image'] ?? null){
                $image = $addon_value['image'];
                $sliderImageName = $this->upload($image, 'addons');
                $addon_value['image'] = $sliderImageName;
            }
            AddonValue::create($addon_value);
        }
    }

    function updateValues($id, $data)
    {
        $ids = array_column($data, 'id');
        AddonValue::where('addon_id', $id)->whereNotIn('id', $ids)->delete();
        foreach ($data as $values) {
            if ($values['image'] ?? null){
                $image = $values['image'];
                $sliderImageName = $this->upload($image, 'addons');
                $values['image'] = $sliderImageName;
            }
            AddonValue::updateOrCreate(['id' => $values['id']], $values);
        }
    }

    function find($id, $relation = [])
    {
        return Addon::with($relation)->findOrFail($id);
    }


    function delete($id)
    {
        $product_Attribute = $this->find($id);
        return $product_Attribute->delete();
    }

    function activate($id)
    {
        $addon = $this->find($id);
        $addon->is_active = !$addon->is_active;
        $addon->save();
    }

}
