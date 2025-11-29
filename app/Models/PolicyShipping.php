<?php

namespace App\Models;

use Validator;
use Cart;
use Str;
use Auth;

class PolicyShipping extends Model
{
    protected $table = 'policy_shippings';

    protected $fillable = [
        'vendor_id',
        'title',
        'slug',
        'description',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

}
