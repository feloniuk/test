<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShippingRefund extends Model
{
    protected $table = 'shipping_refund';

    protected $fillable = [
        'name'
    ];

    public function products()
    {
       return $this->hasMany(Product::class);
    }
}
