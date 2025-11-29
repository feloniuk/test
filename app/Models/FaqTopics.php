<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use App\Traits\ModelTraits\Cachable;

class FaqTopics extends Model
{
    use HasFactory, Cachable;

    protected $fillable = ['title'];

    public function faq(): HasMany
    {
        return $this->hasMany(Faq::class, 'topics_id');
    }

}
