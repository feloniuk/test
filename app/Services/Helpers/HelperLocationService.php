<?php

namespace App\Services\Helpers;

use App\Http\Controllers\Site\GeoLocationController;
use Exception;
use GuzzleHttp\Client;
use Illuminate\Http\Request;

class HelperLocationService
{
    /**
     * Check if user use VPN and prevent error if server not use REMOTE_ADDR
     *
     * @param Request $request
     *
     * @return string
     */
    public static function getClientIP(Request $request)
    {
        if ($request->headers->has('X-Forwarded-For')) {
            // Get the client IP address from X-Forwarded-For header if client in VPN
            $ip_addresses = $request->headers->get('X-Forwarded-For');
            $client_ip = explode(',', $ip_addresses)[0];
        } elseif ($request->headers->has('X-Real-IP')) {
            // Get client IP from X-Real-IP header
            $client_ip = $request->headers->get('X-Real-IP');
        } else {
            // Use REMOTE_ADDR as fallback
            $client_ip = $_SERVER['REMOTE_ADDR'];
        }

        return $client_ip;
    }

    /**
     * Getting all possible user`s data, using his IP
     *
     * @param        $client_ip
     * @param string $source_api
     *
     * @return mixed|string
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    public static function getUserDataByIP($client_ip, $source_api = GeoLocationController::FIRST_API_SOURCE)
    {
        $client = new Client();
        $result = null;

        switch ($source_api) {
            case GeoLocationController::FIRST_API_SOURCE:
                $fields = 'status,message,country,countryCode,region,regionName,city,zip,lat,lon,timezone,currency,isp,org,as,query';
                $response = $client->get('http://ip-api.com/json/' . $client_ip . '?fields=' . $fields);
                $content = $response->getBody()->getContents();
                $data = json_decode($content, true);
                if (!isset($data['status']) || !isset($data['country']) || $data['status'] == 'fail') {
                    $result = null;
                    //self::getUserDataByIP($client_ip, GeoLocationController::SECOND_API_SOURCE);
                } else {
                    $result = [
                        'source_api'               => GeoLocationController::FIRST_API_SOURCE,
                        'country'                  => $data['country'],
                        'currency'                 => $data['currency'],
                        'country_code'             => $data['countryCode'],
                        'region'                   => $data['region'],
                        'region_name'              => $data['regionName'],
                        'city'                     => $data['city'],
                        'zip'                      => $data['zip'],
                        'latitude'                 => $data['lat'],
                        'longitude'                => $data['lon'],
                        'time_zone'                => $data['timezone'],
                        'provider_short_data'      => $data['isp'],
                        'provider_full_data'       => $data['org'],
                        'provider_additional_data' => $data['as'],
                        'query_id'                 => $data['query'],
                    ];
                }
                break;

            case GeoLocationController::SECOND_API_SOURCE:
                // add second api resource if limit from first is out below
//                $response = $client->get('http://ip-api.com/json/' . $client_ip);
//                $content = $response->getBody()->getContents();
//                $data = json_decode($content, true);
                break;

//            case GeoLocationController::THIRD_API_SOURCE:
//                $result = null;
            default:
                $result = null;
                throw new Exception('Unknown source API');
        }

        return $result;
    }
}
