<?php

namespace Modules\Branch\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Branch\Entities\Branch;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\BranchProductsImport;
use Modules\Product\Entities\Product;
use Modules\Branch\DTO\BranchProductDto;
use Modules\Common\Helper\UploaderHelper;
use Modules\Branch\Service\BranchProductService;
use Modules\Branch\Validation\BranchProductValidation;
use Modules\Branch\Entities\BranchProductAttributeValue;
use Modules\Branch\Validation\BranchProductAttributeValidation;
use Illuminate\Support\Facades\Validator;

class BranchProductController extends Controller
{
    use UploaderHelper, BranchProductValidation, BranchProductAttributeValidation;

    private $branchProductService;
    public function __construct(BranchProductService $branchProductService)
    {
        $this->middleware(['auth:admin', 'prevent-back-history']);
        $this->branchProductService = $branchProductService;
        $this->middleware('permission:Index-branchproduct|Create-branchproduct|Edit-branchproduct|Delete-branchproduct', ['only' => ['index', 'store']]);
        $this->middleware('permission:Create-branchproduct', ['only' => ['create', 'store']]);
        $this->middleware('permission:Edit-branchproduct', ['only' => ['edit', 'update', 'activate']]);
        $this->middleware('permission:Delete-branchproduct', ['only' => ['destroy']]);
    }

    public function index(Request $request, Branch $branch)
    {
        $data = $request->all();
        $data['paginated'] = 50;
        $relations = ['product.category', 'product.images'];
        $branchProducts = $this->branchProductService->findAll($branch, $data, $relations);
        if ($request->ajax()) {
            return response()->json(['data' => $branchProducts->items()]);
        }
        return view('branch::branch-products.index', ['branchProducts' => $branchProducts, 'branch' => $branch]);
    }


    public function import(Request $request, Branch $branch)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        try {
            $file = $request->file('file');
            Excel::import(new BranchProductsImport($branch), $file);

            return redirect()->back()->with('created', 'Branch product attributes imported successfully');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['file' => 'Error importing file: ' . $e->getMessage()]);
        }
    }

    public function create(Branch $branch)
    {
        $relations = ['images'];
        $products = $this->branchProductService->findAvailable($branch, $relations);
        return view('branch::branch-products.create', compact('branch', 'products'));
    }

    public function store(Request $request, Branch $branch)
    {
        $data = $request->except('_token');
        $this->branchProductService->save($branch, $data);
        return redirect('admin/branchs/' . $branch->id . '/products')->with('created', 'created');
    }

    public function edit(Branch $branch, $product_id)
    {
        $product = $branch->products()->where('product_id', $product_id)->first();
        return view('branch::branch-products.edit', compact('product', 'branch'));
    }


    public function update(Request $request, Branch $branch, $product_id)
    {
        $data = $request->except('_token');
        $validation = $this->validateUpdate($data);
        if ($validation->fails()) return redirect()->back()->withErrors($validation);
        $data = (new BranchProductDto($request))->dataFromRequest();
        $this->branchProductService->update($branch, $product_id, $data);
        return redirect('admin/branchs/' . $branch->id . '/products')->with('updated', 'updated');
    }

    public function destroy(Branch $branch, $product_id)
    {
        $this->branchProductService->delete($branch, $product_id);
        return response()->json(['data' => 'success'], 200);
    }

    public function activate(Branch $branch, $product_id)
    {
        $this->branchProductService->activate($branch, $product_id);
        return redirect('admin/branchs/' . $branch->id . '/products')->with('updated', 'updated');
    }








    public function branchProductAttributes(Branch $branch, Product $product)
    {
        $product->load(['attributes.values']);
        $branch_product_attributes = $this->branchProductService->branchProductAttributes($branch, $product);
        return view('branch::branch-product-attributes.index', [
            'branch' => $branch,
            'product' => $product,
            'branch_product_attributes' => $branch_product_attributes
        ]);
    }

    public function getAvailableAttributes(Branch $branch, Product $product)
    {
        $assignedAttributeValueIds = BranchProductAttributeValue::where('branch_id', $branch->id)
            ->where('product_id', $product->id)
            ->pluck('product_attribute_value_id')
            ->toArray();

        $product->load(['attributes.values']);
        $availableAttributes = [];
        foreach ($product->attributes as $attribute) {
            $availableValues = $attribute->values->filter(function ($value) use ($assignedAttributeValueIds) {
                return !in_array($value->id, $assignedAttributeValueIds);
            });

            if ($availableValues->count() > 0) {
                $availableAttributes[] = [
                    'attribute' => $attribute,
                    'values' => $availableValues
                ];
            }
        }
        return view('branch::branch-product-attributes.available', [
            'branch' => $branch,
            'product' => $product,
            'availableAttributes' => $availableAttributes
        ]);
    }

    public function storeAttribute(Request $request, Branch $branch, Product $product)
    {
        $data = $request->validate([
            'product_attribute_value_id' => 'required|exists:product_attribute_values,id',
            'price' => 'required|numeric|min:0'
        ], [
            'product_attribute_value_id.required' => 'يجب اختيار خاصية',
            'product_attribute_value_id.exists' => 'الخاصية المختارة غير صحيحة',
            'price.required' => 'السعر مطلوب',
            'price.numeric' => 'السعر يجب أن يكون رقم',
            'price.min' => 'السعر يجب أن يكون أكبر من أو يساوي صفر',
        ]);
        $productAttributeValue = \Modules\Product\Entities\ProductAttributeValue::findOrFail($data['product_attribute_value_id']);
        $data['branch_id'] = $branch->id;
        $data['product_id'] = $product->id;
        $data['product_attribute_id'] = $productAttributeValue->product_attribute_id;

        $exists = BranchProductAttributeValue::where('branch_id', $branch->id)
            ->where('product_attribute_value_id', $data['product_attribute_value_id'])
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'هذه الخاصية مضافة بالفعل لهذا الفرع');
        }

        BranchProductAttributeValue::create($data);
        return redirect()->route('admin.branch.product.attributes', [$branch->id, $product->id])
            ->with('created', 'تم إضافة الخاصية بنجاح');
    }


    public function editBranchAttribute(Branch $branch, Product $product, $attributeId)
    {
        $branchAttribute = $this->branchProductService->findBranchAttributeWithValues($branch, $attributeId);
        if (!$branchAttribute) {
            return redirect()->back()->with('error', 'الخاصية غير موجودة');
        }
        return view('branch::branch-product-attributes.edit', [
            'branch' => $branch,
            'product' => $product,
            'branch_attribute' => $branchAttribute
        ]);
    }


    public function updateBranchAttribute(Request $request, Branch $branch, Product $product, $attributeId)
    {
        $data = $request->except('_token');
        $rules = [];
        if (isset($data['attribute_values'])) {
            foreach ($data['attribute_values'] as $key => $value) {
                $rules["attribute_values.{$key}.branch_price"] = 'required|numeric|min:0';
            }
        }
        $validation = Validator::make($data, $rules, [
            'attribute_values.*.branch_price.required' => 'سعر الفرع مطلوب',
            'attribute_values.*.branch_price.numeric' => 'سعر الفرع يجب أن يكون رقم',
            'attribute_values.*.branch_price.min' => 'سعر الفرع يجب أن يكون أكبر من أو يساوي صفر',
        ]);
        if ($validation->fails()) {
            return redirect()->back()->withErrors($validation)->withInput();
        }
        $this->branchProductService->updateBranchAttributeValues($branch, $attributeId, $data['attribute_values']);
        return redirect()->route('admin.branch.product.attributes', [$branch->id, $product->id])
            ->with('updated', 'تم تحديث أسعار الخاصية بنجاح');
    }

    public function destroyBranchAttribute(Branch $branch, Product $product, $attributeId)
    {
        $this->branchProductService->deleteBranchAttribute($branch, $attributeId);
        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'تم حذف الخاصية بنجاح'], 200);
        }
        return redirect()->back()->with('updated', 'تم حذف الخاصية بنجاح');
    }
}
