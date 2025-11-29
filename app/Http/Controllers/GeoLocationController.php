<?php

namespace App\Http\Controllers;

use App\Models\Option;
use Illuminate\Http\Request;

class GeoLocationController extends Controller
{
    /**
     * Show or hide choosing location block for user on menu.
     *
     * @param Request $request
     * @return void
     */
    public function toggleShowMenuLocation( Request $request )
    {

        $optionName = 'show_geolocation_menu';
        $optionValue = [ 'display' => $request->optionValue ];

        Option::updateOrCreate(
            ['name' => $optionName],
            ['value' => json_encode($optionValue)],
        );

    }
}
