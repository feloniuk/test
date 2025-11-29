<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserTransaction extends Model
{
    use HasFactory;

    protected $table = 'user_transactions';

    protected $fillable = [
        'from_user_id',
        'to_user_id',
        'before_balance_from',
        'after_balance_from',
        'before_balance_to',
        'after_balance_to',
        'amount',
        'email_to',
        'email_from',
        'name_to',
        'name_from',
        'currency_id',
        'commissions',
    ];

    public function fromUser()
    {
        return $this->hasOne(User::class, 'id', 'from_user_id');
    }

    public function toUser()
    {
        return $this->hasOne(User::class, 'id', 'to_user_id');
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }
}
