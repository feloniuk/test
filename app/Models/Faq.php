<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;
use App\Traits\ModelTraits\Cachable;

class Faq extends Model
{
    use HasFactory, Cachable;

    protected $table = 'faq';

    protected $fillable = ['title', 'description', 'topics_id'];

    public function topics(): BelongsTo
    {
        return $this->belongsTo(FaqTopics::class);
    }

}
