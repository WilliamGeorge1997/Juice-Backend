<?php

namespace Modules\Branch\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Branch\DTO\BranchDto;
use Illuminate\Routing\Controller;
use Modules\Branch\Service\BranchService;
use Modules\Common\Helper\UploaderHelper;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Contracts\Support\Renderable;
use Modules\Branch\Validation\BranchValidation;

class BranchController extends Controller
{
    use UploaderHelper, BranchValidation;
    private $branchService;
    public function __construct(BranchService $branchService)
    {
        $this->middleware(['auth:admin']);
        $this->middleware('prevent-back-history')->except('generateQrCode');
        $this->branchService = $branchService;
        $this->middleware('permission:Index-branch|Create-branch|Edit-branch|Delete-branch', ['only' => ['index', 'store']]);
        $this->middleware('permission:Create-branch', ['only' => ['create', 'store']]);
        $this->middleware('permission:Edit-branch', ['only' => ['edit', 'update', 'activate']]);
        $this->middleware('permission:Delete-branch', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $branches = $this->branchService->findAll();
        if ($request->ajax()) {
            return response()->json(['data' => $branches]);
        }
        return view('branch::branches.index', ['branches' => $branches]);
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        // $order_methods = (new OrderMethodService())->findAll();
        return view('branch::branches.create');
    }

    public function store(Request $request)
    {

        $data = $request->except('_token');
        $validation = $this->validateStore($data);
        if ($validation->fails()) return redirect()->back()->withInput()->withErrors($validation);
        //create branch
        $data = (new BranchDto($request))->dataFromRequest();
        $branch = $this->branchService->save($data);

        return redirect('/admin/branches')->with('created', 'created');
    }


    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    // public function show($id)
    // {
    //     $branch = Branch::where('id',$id)->with('admins:id,name,email,created_at,image','orderMethods:id,title_ar','coupon','printers','employees')->first();
    //     $table_sections = TableSection::whereHas('tables',function($query) use ($id){
    //         $query->where('branch_id',$id);
    //     })->withCount(['tables' => function ($query) use ($id){
    //         $query->where('branch_id',$id);
    //     }])->get();

    //     return view('branch::branches.details',compact('branch','table_sections'));
    // }

    public function edit($id)
    {
        $branch = $this->branchService->findById($id);
        $branch_delivery_charges = $this->branchService->deliveryCharges($id);
        // $order_methods = (new OrderMethodService())->findAll();
        // $branch_methods = $branch->orderMethods()->pluck('id');
        return view('branch::branches.edit', compact('branch', 'branch_delivery_charges'));
    }


    public function update(Request $request, $id)
    {
        $data = $request->except('_token');
        $validation = $this->validateUpdate($data);
        if ($validation->fails()) return redirect()->back()->withErrors($validation);
        $data = (new BranchDto($request))->dataFromRequest();
        $this->branchService->update($id, $data);
        return redirect('admin/branches')->with('updated', 'updated');
    }

    public function destroy($id, Request $request)
    {
        $this->branchService->delete($id);
        return response()->json(['data' => 'success'], 200);
    }

    public function activate($id)
    {
        $this->branchService->activate($id);
        return redirect('admin/branches')->with('updated', 'updated');
    }



    public function generateQrCode($id)
    {
        $branch = $this->branchService->findById($id);

        $html = $this->branchService->generateQrCodeHtml($branch->qr_code);

        return response($html)
            ->header('Content-Type', 'text/html')
            ->header('Content-Disposition', 'attachment; filename="branch-' . $id . '-qrcode.html"');
    }
}
