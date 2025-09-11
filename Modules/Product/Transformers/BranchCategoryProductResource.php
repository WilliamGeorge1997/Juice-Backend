<?php

namespace Modules\Product\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;

class BranchCategoryProductResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'title' => [
                'ar' => $this->getTranslation('title', 'ar'),
                'en' => $this->getTranslation('title', 'en'),
            ],
            'description' => [
                'ar' => $this->getTranslation('description', 'ar'),
                'en' => $this->getTranslation('description', 'en'),
            ],
            'price' => $this->branch_price,
            'is_active' => $this->is_active,
            'category' => [
                'id' => $this->category->id,
                'title' => [
                    'ar' => $this->category->getTranslation('title', 'ar'),
                    'en' => $this->category->getTranslation('title', 'en'),
                ],
                'image' => $this->category->image,
            ],
            'images' => $this->images->map(fn($img) => [
                'id' => $img->id,
                'image' => $img->image,
            ]),
            'attributes' => $this->transformAttributes(),
            'addons' => $this->transformAddons(),
            'created_at' => $this->created_at?->format('Y-m-d H:i A'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i A'),
        ];
    }
    private function transformAddons()
    {
        $branchPrices = $this->branch_addon_prices ?? [];

        return $this->addons->map(function ($addon) use ($branchPrices) {
            return [
                'id' => $addon->id,
                'title' => [
                    'ar' => $addon->getTranslation('title', 'ar'),
                    'en' => $addon->getTranslation('title', 'en'),
                ],
                'values' => $addon->values->map(function ($value) use ($branchPrices) {
                    return [
                        'id' => $value->id,
                        'title' => [
                            'ar' => $value->getTranslation('title', 'ar'),
                            'en' => $value->getTranslation('title', 'en'),
                        ],
                        'image' => $value->image,
                        'price' => $branchPrices[$value->id] ?? null
                    ];
                }),
            ];
        });
    }

    private function transformAttributes()
    {
        $branchPrices = $this->branch_attribute_prices ?? [];

        return $this->attributes->map(function ($attribute) use ($branchPrices) {
            return [
                'id' => $attribute->id,
                'title' => [
                    'ar' => $attribute->getTranslation('title', 'ar'),
                    'en' => $attribute->getTranslation('title', 'en'),
                ],
                'required' => $attribute->required,
                'multi_select' => $attribute->multi_select,
                'override_price' => $attribute->override_price,
                'values' => $attribute->values->map(function ($value) use ($branchPrices) {
                    return [
                        'id' => $value->id,
                        'title' => [
                            'ar' => $value->getTranslation('attribute_value', 'ar'),
                            'en' => $value->getTranslation('attribute_value', 'en'),
                        ],
                        'price' => $branchPrices[$value->id] ?? null
                    ];
                }),
            ];
        });
    }
}
