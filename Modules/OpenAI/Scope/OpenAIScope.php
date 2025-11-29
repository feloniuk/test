<?php

namespace Modules\OpenAI\Scope;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class OpenAIScope implements Scope
{

    public function apply(Builder $builder, Model $model)
    {
        $builder->where('alias', 'openai');
    }
}
