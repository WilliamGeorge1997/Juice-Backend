<?php

namespace Modules\Product\Http\Controllers\api;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Product\Service\ProductService;
use Modules\Product\Transformers\BranchCategoryProductResource;


class ProductController extends Controller
{
    private $productService;
    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    public function branchCategoryProducts($branch_id, $category_id){
        $products = $this->productService->branchCategoryProducts($branch_id, $category_id);
        return return_msg(true,'Products', BranchCategoryProductResource::collection($products));
    }
}
