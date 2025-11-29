<?php

namespace App\Models;

use App\Traits\ModelTraits\hasFiles;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Packaging extends Model
{
    use HasFactory, SoftDeletes,hasFiles;

    const FREE_PACKAGING_ID = 1;

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'packagings';

    /**
     * The attributes that should be casted to boolean types.
     *
     * @var array
     */
    protected $casts = [
        'default' => 'boolean',
        'active' => 'boolean',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'vendor_id',
        'name',
        'price',
        'height',
        'width',
        'depth',
        'status',
        'image',
        'description',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class,'vendor_id');
    }

    public function orderDetails()
    {
        return $this->belongsToMany(OrderDetail::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_packaging', 'packaging_id', 'product_id');
    }
}
