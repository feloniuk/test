<?php

namespace App\Models;


class ListingQuantity extends Model
{
    protected $table = 'listing_quantitys';

    protected $fillable = [
        'vendor_id',
        'premium_tool_id',
        'premium_tool_transaction_id',
        'stock_limit',
        'sold_limit',
    ];

    public function listingQuantity()
    {
        return $this->hasMany('App\Models\ListingQuantity', 'premium_tool_id');
    }
    public function premiumToolTransaction()
    {
        return $this->belongsTo(PremiumToolTransaction::class, 'premium_tool_transaction_id');
    }
    public function vendor() {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }
    public function store($data = [])
    {
        if (parent::insert($data)) {
            return true;
        }
        return false;
    }

}
