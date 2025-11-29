<?php

namespace Modules\Paypal\Scope;

use Illuminate\Database\Eloquent\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PaypalScope implements Scope
{

    public function apply(Builder $builder, Model $model)
    {
        $builder->where('alias', 'paypal');
    }
}
