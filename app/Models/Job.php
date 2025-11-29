<?php

namespace App\Models;
use App\Models\Model;
use App\Rules\CheckAttributeValue;
use App\Rules\CheckChildCategory;
use App\Traits\ModelTrait;
use Validator;

class Job extends Model
{
    use ModelTrait;

    protected $guarded = null;

}
