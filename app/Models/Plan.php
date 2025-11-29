<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\ModelTraits\Cachable;

class Plan extends Model
{
    use HasFactory, Cachable;
    protected $fillable = [
        'name',
        'cost',
        'team_size',
        'stock_limit',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_plan', 'plan_id', 'user_id');
    }

    public function vendors()
    {
        return $this->hasMany(Vendor::class, 'plan_id');
    }
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'plan_categories', 'plan_id', 'category_id');
    }

    public function planTransactions()
    {
        return $this->hasMany('App\Models\PlanTransaction', 'plan_id');
    }
}
