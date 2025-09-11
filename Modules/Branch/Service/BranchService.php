<?php


namespace Modules\Branch\Service;

use Modules\Branch\Entities\Branch;
use Illuminate\Support\Facades\File;
use Modules\Common\Helper\UploaderHelper;
use Modules\Branch\Entities\DeliveryCharge;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class BranchService
{
    use UploaderHelper;
    function findAll()
    {
        return Branch::all();
    }

    function active()
    {
        return Branch::active()->get();
    }

    function filter($data)
    {
        $Branchs = Branch::active();
        if ($data['query'] ?? null) {
            $Branchs = $Branchs->whereTranslationLike('title', '%' . $data['query'] . '%');
        }
        return $Branchs->get();
    }

    function findById($id)
    {
        return Branch::findOrFail($id);
    }

    function findBy($key, $value)
    {
        return Branch::where($key, $value)->get();
    }

    function save($data)
    {
        if (request()->hasFile('image')) {
            $image = request()->file('image');
            $imageName = $this->upload($image, 'branch');
            $data['image'] = $imageName;
        }
        $branch = Branch::create($data);
        if (isset($data['delivery_charges']) && !empty($data['delivery_charges'])) {
            $this->saveBranchDeliveryCharge($branch->id, $data['delivery_charges']);
        }
        // $branch->orderMethods()->sync($data['order_methods']);
        return $branch;
    }

    function update($id, $data)
    {
        $Branch = $this->findById($id);
        if (request()->hasFile('image')) {
            File::delete(public_path('uploads/branch/' . $this->getImageName('branch', $Branch->image)));
            $image = request()->file('image');
            $imageName = $this->upload($image, 'branch');
            $data['image'] = $imageName;
        }
        $Branch->update($data);
        $Branch->deliveryCharges()->delete();
        if (isset($data['delivery_charges']) && !empty($data['delivery_charges'])) {
            $this->saveBranchDeliveryCharge($Branch->id, $data['delivery_charges']);
        }
        // $Branch->orderMethods()->sync($data['order_methods']);
        return $Branch;
    }

    function activate($id)
    {
        $Branch = $this->findById($id);
        $Branch->is_active = !$Branch->is_active;
        $Branch->save();
    }
    function delete($id)
    {
        $Branch = $this->findById($id);
        File::delete(public_path('uploads/branch/' . $this->getImageName('branch', $Branch->image)));
        $Branch->delete();
    }

    function saveBranchDeliveryCharge($branch_id, $delivery_charges)
    {
        foreach ($delivery_charges as $delivery_charge) {
            if ($delivery_charge['distance'] == null || $delivery_charge['price'] == null) continue;
            DeliveryCharge::create([
                'branch_id' => $branch_id,
                'distance' => $delivery_charge['distance'],
                'price' => $delivery_charge['price']
            ]);
        }
    }

    function deliveryCharges($branch_id)
    {
        return DeliveryCharge::whereBranchId($branch_id)->get();
    }

    function generateQrCodeHtml($data, $size = 400)
    {
        $qrCode = QrCode::size($size)->generate($data);

        return '
    <!DOCTYPE html>
    <html>
    <head>
        <style>
            body {
                margin: 0;
                padding: 0;
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
                background: white;
            }
            svg {
                max-width: ' . $size . 'px;
                max-height: ' . $size . 'px;
            }
        </style>
    </head>
    <body>
        ' . $qrCode . '
    </body>
    </html>';
    }

    function findByQrCode($qrCode)
    {
        return Branch::where('qr_code', $qrCode)->first();
    }
}
