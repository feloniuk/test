<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StripeStateTokens extends Model
{
    use HasFactory;

    protected $table = 'stripe_state_tokens';

    protected $fillable = [
        'vendor_id',
        'token',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}
