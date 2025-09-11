<?php

namespace Modules\Product\ViewModel;

use Modules\Product\Service\AddonService;
use Modules\Category\Service\CategoryService;


class ProductViewModel
{
    public function categories()
    {
        return (new CategoryService())->active();
    }
    public function addons()
    {
        return (new AddonService())->active();
    }
}
