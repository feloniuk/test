<?php

namespace App\Http\Controllers;

use App\Http\Resources\AjaxCurrencyCourseResource;
use App\Http\Resources\AjaxCurrencyResource;
use App\Models\Currency;
use App\Models\CurrencyCourse;
use App\Services\CurrencyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class CurrencyController extends Controller
{
    /**
     * Currency List
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function index()
    {
        $data['list_menu'] = 'currency';
        $data['currencyData'] = Currency::getAll();

        return view('admin.currency.index', $data);
    }

    public function courses()
    {
        $data['list_menu'] = 'currency';
        $data['currencyData'] = CurrencyCourse::all();

        return view('admin.currency.courses', $data);
    }

    /**
     * Currency Store
     *
     * @param Request $request
     */
    public function store(Request $request)
    {
        $response = $this->messageArray(__('Something went wrong, please try again.'), 'fail');
        $validator = Currency::storeValidation($request->all());
        $fields = ['name', 'symbol', 'is_base', 'for_seller'];
        if (!$request->has('is_base')) {
            $request->merge(['is_base' => false]);
        }
        if (!$request->has('for_seller')) {
            $request->merge(['for_seller' => false]);
        }
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
        if ((new Currency)->store($request->only($fields))) {
            $response = $this->messageArray(__('The :x has been successfully saved.', ['x' => __('Currency')]),
                'success');
        }
        $this->setSessionValue($response);
        return redirect()->back();
    }

    /**
     * Currency edit
     *
     * @param Request $request
     */
    public function edit(Request $request)
    {
        $result = [];
        if (isset($request->id) && !empty($request->id)) {
            $currData = Currency::getAll()->where('id', $request->id)->first();
            $result['name'] = $currData->name;
            $result['symbol'] = $currData->symbol;
            $result['id'] = $currData->id;
            $result['is_base'] = $currData->is_base;
            $result['for_seller'] = $currData->for_seller;
        }
        echo json_encode($result);
    }

    /**
     * Currency Update
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        $response = $this->messageArray(__('Something went wrong, please try again.'), 'fail');
        $validator = Currency::updateValidation($request->curr_id, $request->all());
        $fields = ['name', 'symbol', 'is_base', 'for_seller'];
        if (!$request->has('is_base')) {
            $request->merge(['is_base' => false]);
        }
        if (!$request->has('for_seller')) {
            $request->merge(['for_seller' => false]);
        }

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
        if ((new Currency)->currencyUpdate($request->curr_id, $request->only($fields))) {
            $response = $this->messageArray(__('The :x has been successfully saved.', ['x' => __('Currency')]),
                'success');
        }
        $this->setSessionValue($response);
        return redirect()->back();
    }

    /**
     * Currency destroy
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Request $request)
    {
        $id = $request->id;
        $language = (new Currency())->remove($id);
        $response = $this->messageArray($language['message'], $language['type']);
        $this->setSessionValue($response);
        return redirect()->back();
    }

    public function destroyCourse(Request $request)
    {
        $id = $request->id;
        $language = (new Currency())->removeCourse($id);
        $response = $this->messageArray($language['message'], $language['type']);
        $this->setSessionValue($response);
        return redirect()->back();
    }

    /**
     * Currency Validate
     *
     * @param Request $request
     */
    public function validCurrencyName(Request $request)
    {
        $query = Currency::where('name', $request->name);
        if (isset($request->currency_id) && !empty($request->currency_id)) {
            $query->where('id', '!=', $request->currency_id);
        }
        $result = $query->first();

        if (!empty($result)) {
            echo json_encode(__('Currency name is already taken.'));
        } else {
            echo 'true';
        }
    }

    /**
     * currency List
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function findCurrencyAjaxQuery(Request $request)
    {
        $currencies = Currency::select('id', 'name')
            ->where('name', 'LIKE', "%{$request->q}%")
            ->where('exchange_from', 'api')
            ->limit(10)->get();

        return AjaxCurrencyResource::collection($currencies);
    }

    public function findCurrencyCourseAjaxQuery(Request $request)
    {
        $currenciesCourses = CurrencyCourse::select('id', 'base_currency', 'converted_currency')
            ->where('base_currency', 'LIKE', "%{$request->q}%")
            ->orWhere('converted_currency', 'LIKE', "%{$request->q}%")
            ->limit(10)->get();

        return AjaxCurrencyCourseResource::collection($currenciesCourses);
    }

    public function getInfo(Request $request)
    {
        if ($request->ajax()) {
            $currency = Currency::where('name', $request->name)->firstOrFail();
            if ($currency !== null) {
                Cookie::queue(Cookie::make('currency', $request->name, 60 * 60 * 24 * 30));

                return response()->json($currency);
            }
            return response()->json('currency not found', 404);
        }
    }

    public function getExchangeRate()
    {
        $success = CurrencyService::getCurrencyData();

        if ($success == false) {
            $response = $this->messageArray(__('The :x has been nod updated. API problems.', ['x' => __('Currencies')]),
                'danger');
        } else {
            $response = $this->messageArray(__('The :x has been successfully updated.', ['x' => __('Currencies')]),
                'success');
        }

        $this->setSessionValue($response);
        return redirect()->back();
    }
}
