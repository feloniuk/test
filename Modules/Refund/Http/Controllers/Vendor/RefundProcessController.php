<?php

namespace Modules\Refund\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Modules\Refund\Http\Requests\RefundProcessRequest;

use Modules\Refund\Entities\{
    RefundProcess
};

class RefundProcessController extends Controller
{
    /**
     * Store Refund Process
     * @param RefundProcessRequest $request
     * @return \Illuminate\Routing\Redirector
     */
    public function process(RefundProcessRequest $request)
    {
        $data = [
            'refund_id' => $request->get('refund_id'),
            'note' => $request->get('note'),
            'image' => $this->uploadImage($request)
        ];
        $this->setSessionValue((new RefundProcess)->store($data));
        return redirect()->back();
    }
    private function uploadImage(RefundProcessRequest $request)
    {

        if (!$request->file('image')) {
            return '';
        }
        $path = $request->file('image')->store('refund', 'public');
        return Storage::url($path);
    }
}
