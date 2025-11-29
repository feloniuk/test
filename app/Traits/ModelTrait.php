<?php

namespace App\Traits;

use App\Traits\ModelTraits\{
    FormatDateTime,
    Cachable,
    EloquentHelper,
    Filterable
};
use App\Traits\ModelTraits\Metable;

trait ModelTrait
{
    use FormatDateTime, Cachable, EloquentHelper, Filterable;
}
