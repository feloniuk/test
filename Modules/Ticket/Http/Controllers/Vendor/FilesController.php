<?php

namespace Modules\Ticket\Http\Controllers\Vendor;

use Illuminate\Routing\Controller;
use App\Models\File;
use Session;
use Response;

class FilesController extends Controller
{
    public function downloadAttachment($id)
    {
       return (new File)->downloadAttachment($id);

    }
}
