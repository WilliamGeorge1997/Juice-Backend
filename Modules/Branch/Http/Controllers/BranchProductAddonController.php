<?php

namespace Modules\Branch\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Branch\Entities\Branch;
use Modules\Product\Entities\Addon;
use Modules\Product\Entities\Product;
use Modules\Branch\Service\BranchProductAddonService;

class BranchProductAddonController extends Controller
{
    private $branchProductAddonService;
    public function __construct(BranchProductAddonService $branchProductAddonService)
    {
        $this->middleware(['auth:admin', 'prevent-back-history']);
        $this->branchProductAddonService = $branchProductAddonService;
        $this->middleware('permission:Index-branchproduct|Create-branchproduct|Edit-branchproduct|Delete-branchproduct', ['only' => ['index', 'store']]);
        $this->middleware('permission:Create-branchproduct', ['only' => ['create', 'store']]);
        $this->middleware('permission:Edit-branchproduct', ['only' => ['edit', 'update', 'activate']]);
        $this->middleware('permission:Delete-branchproduct', ['only' => ['destroy']]);
    }

    public function index(Branch $branch, Product $product)
    {
        $addons = $this->branchProductAddonService->findAll($branch, $product);
        return view('branch::branch-product-addons.index', compact('branch', 'product', 'addons'));
    }

    public function available(Branch $branch, Product $product)
    {
        $addonsWithValues = $this->branchProductAddonService->findAvailable($branch, $product);
        return view('branch::branch-product-addons.available', compact('branch', 'product', 'addonsWithValues'));
    }

    public function store(Request $request, Branch $branch, Product $product)
    {
        $data = $request->except('_token');
        $this->branchProductAddonService->save($branch, $product, $data);
        return redirect()->route('admin.branch.product.addons', ['branch' => $branch, 'product' => $product])->with('success', 'success');
    }

    public function edit(Branch $branch, Product $product, Addon $addon)
    {
        $addonValues = $this->branchProductAddonService->findById($branch, $product, $addon);
        return view('branch::branch-product-addons.edit', compact('branch', 'product', 'addon', 'addonValues'));
    }

    public function update(Request $request, Branch $branch, Product $product, $id)
    {
        $data = $request->except('_token');
        $this->branchProductAddonService->update($branch, $product, $id, $data);
        return redirect()->route('admin.branch.product.addons', ['branch' => $branch, 'product' => $product])->with('success', 'success');
    }

    public function destroy(Branch $branch, Product $product, $id)
    {
        $this->branchProductAddonService->delete($branch, $product, $id);
        return redirect()->route('admin.branch.product.addons', ['branch' => $branch, 'product' => $product])->with('success', 'success');
    }

    public function destroyAddonValue(Branch $branch, Product $product, Addon $addon, $addonValueId)
    {
        $this->branchProductAddonService->deleteAddonValue($branch, $product, $addon->id, $addonValueId);
        return redirect()->back()->with('success', 'تم حذف قيمة الاضافة بنجاح');
    }
}
