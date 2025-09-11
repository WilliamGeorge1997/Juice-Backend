<?php

namespace Modules\Admin\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\File;
use Modules\Admin\DTO\AdminDto;
use Modules\Admin\Entities\Admin;
use Modules\Admin\Service\AdminService;
use Modules\Admin\Service\RoleService;
use Modules\Admin\Validation\AdminValidation;
use Modules\Common\Helper\UploaderHelper;
use Modules\Order\Entities\Order;

class AdminController extends Controller
{
    use UploaderHelper,AdminValidation;
    private $adminService;
    public function __construct(AdminService $adminService)
    {
        $this->middleware(['auth:admin','prevent-back-history']);
        $this->adminService = $adminService;
        $this->middleware('permission:Index-admin|Create-admin|Edit-admin|Delete-admin', ['only' => ['index','store']]);
        $this->middleware('permission:Create-admin', ['only' => ['create','store']]);
        $this->middleware('permission:Edit-admin', ['only' => ['edit','update','activate']]);
        $this->middleware('permission:Delete-admin', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function dashboard()
    {
        $orders = Order::with('paymentMethod','orderStatus','branch')->take(5)->latest()->get();

        return view('admin::index',compact('orders'));
    }


    public function index(Request $request)
    {
        $admins = $this->adminService->findAll();
        $roles = (new RoleService())->findAll(['id','name']);
        if($request->ajax()){
            return response()->json(['data' => $admins]);
        }
        return view('admin::admins.index',['admins' => $admins,'roles' => $roles]);
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        $roles = (new RoleService())->findAll(['id','name']);
        return view('admin::admins.create',compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $data = (new AdminDto($request))->dataFromRequest();
        $validation = $this->validateStore($data);
        if ($validation->fails()) return redirect()->back()->withInput()->withErrors($validation);
        $admin = $this->adminService->save($data);
        return redirect('admin/admins')->with('created','created');
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('admin::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        $admin = $this->adminService->findById($id);
        $roles = (new RoleService())->findAll(['id','name']);
        $userRole = $admin->roles->pluck('name','name')->all();
        return view('admin::admins.edit',compact('admin','roles','userRole'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function update(Request $request, $id)
    {
        $data = (new AdminDto($request))->dataFromRequest();
        $validation = $this->validateUpdate($data,$id);
        if ($validation->fails()) return redirect()->back()->withInput()->withErrors($validation);
        $admin = $this->adminService->update($id,$data);
        return redirect('admin/admins')->with('updated','updated');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id,Request $request)
    {
        $this->adminService->delete($id);
        return response()->json(['data' => 'success'],200);
    }

    public function activate($id){
        $this->adminService->activate($id);
        return redirect('admin/admins')->with('updated','updated');
    }
}
