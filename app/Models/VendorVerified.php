<?php

namespace App\Models;

use App\Traits\ModelTraits\hasFiles;

class VendorVerified extends Model
{
    use hasFiles;

    protected $fillable = [
        'vendor_id',
        'verified',
        'phone',
        'address',
        'image',
    ];

    public function vendor()
    {
        return $this->belongsTo('App\Models\Vendor', 'vendor_id', 'id');
    }
}
