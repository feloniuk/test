<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Services\Import\VendorProductImportService as ProductImportService;
use Illuminate\Http\Request;

class ImportController extends Controller
{
    public function productImport(Request $request)
    {
        if ($request->isMethod('get')) {
            return view('vendor.epz.import.product');
        }

        $importer = new ProductImportService($request);

        if (!$importer->process()) {
            $response = $this->messageArray($importer->getError(), 'fail');
            $this->setSessionValue($response);
            return redirect()->back();
        }

        return $importer->getResponse();
    }
}
