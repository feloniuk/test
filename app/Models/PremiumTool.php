<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PremiumTool extends Model
{
    use HasFactory;

    const TYPE_GPT_ADD_PRODUCT = 1;
    const TYPE_PREMIUM_ANALYTIC = 2;
    const TYPE_LISTING = 3;
//    const TYPE_GPT = 4;
//    const TYPE_GPT = 5;

    protected $table = 'premium_tools';

    protected $fillable = [
        'name',
        'description',
        'price',
        'stock_limit',
        'status',
        'type'
    ];

    public function premiumToolTransactions()
    {
        return $this->hasMany('App\Models\PremiumToolTransaction', 'premium_tool_id');
    }
}
