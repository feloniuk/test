<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Services\Helpers\HelperLocationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class GeoLocationController extends Controller
{
    const CACHE_GEOLOCATION = 'selected_geoLocation';
    const CACHE_TIME = 60; // minutes
    const FIRST_API_SOURCE = 'ip-api.com';
    const HANDLE_CHOOSE = 'selected_by_user';
    const USER_IP_DATA = 'selected_by_user';
    const SECOND_API_SOURCE = '';
    const THIRD_API_SOURCE = '';

    /**
     * Setting to cache selected country, state, city by user
     *
     * @param Request $request
     */
    public function setSessionSelectedGeoLocation(Request $request)
    {
//        $client_ip = HelperLocationService::getClientIP( $request );
//        $cache_key = self::CACHE_GEOLOCATION . '_' . $client_ip;
        $session_key = 'user_data_' . session()->getId();

        $result = [
            'source_api'               => self::HANDLE_CHOOSE,
            'country'                  => $request->get('selectedCountry'), // required
            'country_code'             => '',
            'region'                   => '',
            'region_name'              => $request->get('selectedState'), // required
            'city'                     => $request->get('selectedCity'), // required
            'zip'                      => '',
            'latitude'                 => '',
            'longitude'                => '',
            'time_zone'                => '',
            'provider_short_data'      => '',
            'provider_full_data'       => '',
            'provider_additional_data' => '',
            'query_id'                 => '',
            'change'                   => 'handle',
        ];

//        Cache::put( $cache_key, $result, self::CACHE_TIME );
        Session::put($session_key, $result);
    }

    public function getLocationOfName(Request $request)
    {
        $result = DB::select("SELECT code FROM geolocale_countries WHERE name = ?", [$request->name]);
        return response()->json($result);
    }

    /**
     * Getting from cache selected country, state, city by user
     * there are necessary value with next keys:
     *  - country
     *  - region_name
     *  - city
     *  - zip
     * other keys are optionally
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\JsonResponse
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    public function getLocation(Request $request)
    {
        $session_key = 'user_data_' . session()->getId();
        $user_data = Session::get($session_key);

        if (!$user_data || empty($user_data->zip)) {
            $userId = Auth::user()->id ?? null;

            /** @var Address $default_addresses */
            $default_addresses = $userId
                ? Address::getAll()->where('user_id', $userId)->where('is_default', 1)->first()
                : null;
            if ($default_addresses) {
                $user_data = [
                    'userId'                   => $userId,
                    'change'                   => 'default',
                    'source_api'               => self::HANDLE_CHOOSE,
                    'country'                  => optional($default_addresses->geoLocalCountry)->name, // required
                    'country_code'             => '',
                    'region'                   => '',
                    'region_name'              => optional($default_addresses->geoLocalState)->name, // required
                    'city'                     => $default_addresses->city, // required
                    'zip'                      => '',
                    'latitude'                 => '',
                    'longitude'                => '',
                    'time_zone'                => '',
                    'provider_short_data'      => '',
                    'provider_full_data'       => '',
                    'provider_additional_data' => '',
                    'query_id'                 => '',
                ];
            } else {
                $clientIp = HelperLocationService::getClientIP($request);
                //$clientIp = '94.226.55.118'; // as example Belgium

                $user_data = [
                    'userId'   => $userId,
                    'change'   => 'IP',
                    'clientIp' => $clientIp,
                ];
                if ($clientIp == '127.0.0.1') {
                    $user_data = $user_data + ['country' => 'Ukraine',];
                } else {
                    $user_data = $user_data + HelperLocationService::getUserDataByIP($clientIp);
                    if ($user_data) {
                        Session::put($session_key . self::USER_IP_DATA, $user_data);
                    }
                }
            }
        }

        $countryName = $user_data['country'] ?? null;

        if ($countryName) {
            $user_data['zip'] = DB::select("SELECT name, code FROM geolocale_countries WHERE name = ?", [$countryName]);
        }

        Session::put($session_key, $user_data);
        return response()->json($user_data);
    }
}
