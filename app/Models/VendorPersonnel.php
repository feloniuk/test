<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Model;
use App\Traits\ModelTraits\Cachable;

class VendorPersonnel extends Model
{
    use HasFactory, Cachable;

    protected $table = 'vendor_personnel_id';

    protected $fillable = [
        'user_id',
        'vendor_id',
    ];

    public function getVendorId()
    {
        $vendor_id = \Auth::user()->vendor()->vendor_id;

        if($vendor_id == null)
        {
            $user_id = \Auth::user()->id;

            $vendor_id = VendorPersonnel::where('user_id', $user_id)->value('vendor_id');
        }

        return $vendor_id;
    }
}
