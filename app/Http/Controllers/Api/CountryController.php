<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    /**
     * Country List
     *
     * @param Request $request
     * @return json $data
     */
    public function index(Request $request)
    {
        return $this->response(Country::getAll());
    }
}
