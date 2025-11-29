<?php

namespace App\Models;
use DB;
use Cache;
use App\Models\Model;
use Illuminate\Support\Facades\Cookie;
use Validator;

class Currency extends Model
{
    /**
     * timestamps
     * @var boolean
     */
    public $timestamps = false;

    protected $attributes = [
        'is_base' => false,
        'for_seller' => false,
    ];


    /**
     * Relation with Transaction model
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function courses() {
        return $this->hasMany(CurrencyCourse::class, 'base_currency', 'name');
    }    public function convertedCourses() {
        return $this->hasMany(CurrencyCourse::class, 'converted_currency', 'name');
    }

    public function userTransactions()
    {
        return $this->hasMany(UserTransaction::class);
    }

    public function vendors() {
        return $this->hasMany(Vendor::class);
    }


    /**
     * Get default currency
     * @return object $data
     */
    public static function getDefault()
    {
        $data = Cache::get(config('cache.prefix') . '-defaultCurrency');
        if (empty($data)) {
            $data = self::getAll()->where('id', preference('dflt_currency_id'))->first();
			if (empty($data)) {
				$data = self::getAll()->first();
				Preference::where('field', 'dflt_currency_id')->update(['field' => 'dflt_currency_id', 'value' => $data->id]);
				Cache::clear(config('cache.prefix') . '-preferences');
			}
            Cache::put(config('cache.prefix') . '-defaultCurrency', $data, 30 * 86400);
        }
        return $data;
    }

    /**
     * Get Exchange Rate
     * @param string $toCurrency
     * @param string $fromCurrency
     * @return number
     */
    public function getExchangeRate($toCurrency = null, $fromCurrency = null)
    {
        $preference = Preference::getAll()->pluck('value', 'field')->toArray();
        $currencies = $this->whereIn('id', [$preference['dflt_currency_id'], $fromCurrency, $toCurrency])->get();

        $to = $currencies->where('id', $toCurrency)->first();
        $from = $currencies->where('id', $fromCurrency)->first();
        if (empty($to) || empty($from)) {
            return 1;
        }
        $default = $currencies->where('id', $preference['dflt_currency_id'])->first();
        if ($to->id == $from->id) {
            return 1;
        }
        $fromExchangeRate = $from->exchange_from == 'api' ? getCurrencyRate($default->name, $from->name) : $from->exchange_rate ;
        $toExchangeRate = $to->exchange_from == 'api' ? getCurrencyRate($default->name, $to->name) : $to->exchange_rate;
        if ($fromExchangeRate == 0 || $toExchangeRate == 0) {
            return 0;
        }
        return number_format((float)($toExchangeRate / $fromExchangeRate), 2 , '.', '');
    }

    /**
     * Store Validation Rules
     * @param  array $data
     * @return object
     */
    protected static function storeValidation($data = [])
    {
        $validator = Validator::make($data, [
            'name'          => 'required|min:2|max:191|unique:currencies,name',
            'symbol'        => 'required|max:10',
            'is_base'       => 'boolean',
            'for_seller'       => 'boolean',
        ]);

        return $validator;
    }

    /**
     * Currency update validation rules
     * @param array $data
     * @return object
     */
    protected static function updateValidation($id, array $data = []): object
    {
        $validator = Validator::make($data, [
            'name'          => ['required','min:2', 'max:191','unique:currencies,name,' . $id],
            'symbol'        => 'required|max:10',
            'is_base'       => 'boolean',
            'for_seller'       => 'boolean',

        ]);

        return $validator;
    }

    /**
     * Store Currency
     * @param  array $data
     * @return object
     */
    public function store($data = [])
    {
        if (parent::insert($data)) {
            self::forgetCache();
            return true;
        } else {
            return false;
        }
    }

    /**
     * Currency Update
     * @param array $data
     * @return object
     */
    public function currencyUpdate($id, array $data = []): object|bool
    {
        if (parent::where('id', $id)->update($data)) {
            self::forgetCache();
            return true;
        };
        return false;
    }

    /**
     * Currency Delete
     * @param null $id
     * @return array
     */
    public function remove($id = null)
    {
        $data = ['type' => 'fail', 'message' => __('Something went wrong, please try again.')];
        $currencyInfo = Currency::find($id);
        if (!empty($currencyInfo)) {
            $pref = Preference::getAll()->where('category', 'company')->where('field', 'dflt_currency_id')->pluck('value', 'field')->toArray();
            if ($pref['dflt_currency_id'] != $id) {
                $currencyInfo->courses()->delete();
                $currencyInfo->convertedCourses()->delete();
                $currencyInfo->delete();
                $data = ['type'    => 'success', 'message' => __('The :x has been successfully deleted.', ['x' => __('Currency')])];

            } else {
                $data = [ 'type' => 'fail', 'message' => __('Can not be deleted. This is default currency.')];
            }

        }
        return $data;
    }

    /**
     * Currency Delete
     * @param null $id
     * @return array
     */
    public function removeCourse($id = null)
    {
        $data = ['type' => 'fail', 'message' => __('Something went wrong, please try again.')];
        $currencyCourseInfo = CurrencyCourse::find($id);
        if (!empty($currencyCourseInfo)) {

            $currencyCourseInfo->delete();

            $data = ['type'    => 'success', 'message' => __('The :x has been successfully deleted.', ['x' => __('Currency course')])];

            } else {
                $data = [ 'type' => 'fail', 'message' => __('Can not be deleted. This is default currency course.')];
            }

        return $data;

        }


    public static function getBaseCurrencies() {
        return Currency::whereIn('is_base', [true])->get();
    }

    public static function getCurrentCurrency(){
        return Cookie::has('currency') ? Currency::where('name', Cookie::get('currency'))->first()
            : Currency::getDefault();
    }

    public static function getSellerCurrencies() {
        return Currency::whereIn('for_seller', [true])->get();
    }
}
