<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Personnel extends Model
{
    protected $table = 'personnels';

    protected $fillable = [
        'name',
        'vendor_id',
        'user_id',
        'email',
        'profile',
        'withdrawal',
        'refund',
        'shipping',
        'orders',
        'products',
        'transactions',
        'coupons',
        'personnel',
        'vendor_name',
    ];

    public function user()
    {
        return $this->belongsTo('App\Models\User', 'user_id');
    }

    public function vendor()
    {
        return $this->belongsTo('App\Models\Vendor', 'Vendor_id');
    }
}
