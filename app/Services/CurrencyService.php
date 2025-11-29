<?php

namespace App\Services;

use App\Models\Currency;
use App\Models\CurrencyCourse;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\DB;

const EXCHANGE_API_KEY = '008dbd2d8cbe40ebbbb646725f2cb903';

class CurrencyService
{

    /**
     * Get and type currency exchange
     * true if have data from API
     * false is lose data from API
     * @return bool
     * @throws GuzzleException
     */

    public static function getCurrencyData()
    {
        $success = true;
        try {
            $client = new Client();
            //                $response = $client->request('GET', 'https://anyapi.io/api/v1/exchange/convert?apiKey=8u1uiakdbigaooc7jn2begusfv7japkft0jsh4gha1o5qg4kopgvko&base=USD&to='.$old_currency->name.'&amount=1');
//                    $response = $client->request('GET', 'https://api.apilayer.com/exchangerates_data/convert?apikey=hfRLI9X8InZVDdzkwhyO0SddkHHUXbjs&to='.$old_currency->name.'&from=USD&amount=1');
            $baseCurrencies = Currency::getBaseCurrencies();
            if($baseCurrencies->isEmpty()) throw new \Exception('You must specify base currencies');
            DB::table('currency_courses')->truncate();
            foreach ($baseCurrencies as $baseCurrency) {
                $response = $client->request('GET', 'https://openexchangerates.org/api/latest.json?app_id='.EXCHANGE_API_KEY. '&base='. $baseCurrency->name);
                $get_data_api = json_decode($response->getBody(), true);
                $currency_data = $get_data_api['rates'];

                foreach ($currency_data as $currency_name => $exchange_rate) {
                    $currency = Currency::where('name', $currency_name)->first();
                    $currencyCourse = new CurrencyCourse();
                    if ($currency) {
                        $currencyCourse->baseCurrency()->associate($baseCurrency);
                        $currencyCourse->convertedCurrency()->associate($currency);
                        $currencyCourse->exchange_rate = $exchange_rate * 1.03; // set 4% as buffer for changes of daily rates
                        $currencyCourse->index_value = $exchange_rate;
                        $currencyCourse->last_update = now();
                        $currencyCourse->save();
                    }
                }



            }


        } catch (RequestException | \Exception $e) {
            report($e);
            $data = null;
            $success = false;
        }

        return $success;
    }
}
