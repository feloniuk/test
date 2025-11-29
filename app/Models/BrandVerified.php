<?php

namespace App\Models;

use App\Traits\ModelTraits\hasFiles;

class BrandVerified extends Model
{
    use hasFiles;

    protected $fillable = [
        'brand_id',
        'vendor_id',
        'verified',
        'path',
        'file_name',
    ];

    public function brand()
    {
        return $this->belongsTo('App\Models\Brand', 'brand_id', 'id');
    }
    public function vendor()
    {
        return $this->belongsTo('App\Models\Vendor', 'vendor_id', 'id');
    }
}
