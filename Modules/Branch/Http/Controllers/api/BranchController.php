<?php

namespace Modules\Branch\Http\Controllers\api;

use Illuminate\Routing\Controller;
use Modules\Branch\Service\BranchService;
use Modules\Branch\Http\Requests\BranchScanQrCodeRequest;

class BranchController extends Controller
{
    private $branchService;
    public function __construct(BranchService $branchService)
    {
        $this->branchService = $branchService;
    }
    public function scanQrCode(BranchScanQrCodeRequest $request)
    {
        $branch = $this->branchService->findByQrCode($request->qr_code);
        if (!$branch) {
            return return_msg(false, 'Branch not found', null, 'not_found');
        }
        return return_msg(true, 'Branch found', $branch);
    }
}
