<?php

namespace App\Models;

use App\Traits\ModelTraits\hasFiles;

class BrandRequest extends Model
{
    use hasFiles;

    protected $fillable = [
        'name',
        'vendor_id',
        'brand_id',
        'description',
        'status',
        'verify',
        'created_at',
        'updated_at',

    ];
    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

}
