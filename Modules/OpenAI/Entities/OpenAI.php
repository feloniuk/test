<?php

namespace Modules\OpenAI\Entities;

use Modules\Gateway\Entities\Gateway;
use Modules\OpenAI\Scope\OpenAIScope;

class OpenAI extends Gateway
{

    protected $table = 'gateways';
    protected $appends = ['image_url'];

    protected static function booted()
    {
        static::addGlobalScope(new OpenAIScope);
    }
}
