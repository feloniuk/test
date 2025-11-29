<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PremiumToolTransaction extends Model
{
    use HasFactory;

    protected $table = 'premium_tool_transactions';

    protected $fillable = [
        'vendor_id',
        'premium_tool_id',
        'total',
        'commission',
        'paid',
        'payment_status',
        'trial_period',
    ];
    public function store($data = [])
    {
        if (parent::insert($data)) {
            return true;
        }
        return false;
    }


    public function vendors()
    {
        return $this->hasOne(Vendor::class, 'id', 'vendor_id');
    }

        public function premiumTool()
    {
        return $this->belongsTo(PremiumTool::class, 'premium_tool_id', 'id');
    }
    public function listingQuantity()
    {
        return $this->hasMany(ListingQuantity::class);
    }
}
