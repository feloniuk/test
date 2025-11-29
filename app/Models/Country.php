<?php

namespace App\Models;
use App\Models\Model;

class Country extends Model
{
    /**
     * timestamps
     * @var boolean
     */
    public $timestamps = false;

    /**
     * Get Country
     * @param int $id
     * @return string
     */
    public static function getCountry($id = null)
    {
        $country = self::getAll()->where('id', $id)->first();
        return $country->name;
    }
}
