<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanTransaction extends Model
{
    use HasFactory;

    protected $table = 'plan_transactions';

    protected $fillable = [
        'vendor_id',
        'plan_id',
        'total',
        'commission',
        'paid',
        'payment_status',
        'trial_period',
    ];

    public function vendor()
    {
        return $this->belongsTo('App\Models\Vendor', 'vendor_id');
    }

    public function plan()
    {
        return $this->belongsTo('App\Models\Plan', 'plan_id');
    }

    public function store($data = [])
    {
        if (parent::insert($data)) {
            return true;
        }
        return false;
    }
}
