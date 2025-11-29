<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CurrencyCourse extends Model
{
    use HasFactory;

    protected $fillable = ['base_currency', 'converted_currency', 'exchange_rate', 'index_value', 'last_update'];
    public $timestamps = false;

    public function baseCurrency() {
        return $this->belongsTo(Currency::class, 'base_currency', 'name');
    }
    public function convertedCurrency() {
        return $this->belongsTo(Currency::class, 'converted_currency', 'name');
    }
}
