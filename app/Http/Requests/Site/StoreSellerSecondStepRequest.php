<?php

namespace App\Http\Requests\Site;

use App\Rules\CheckValidEmail;
use App\Rules\CheckValidFile;
use App\Rules\CheckValidPhone;
use App\Rules\StrengthPassword;
use App\Rules\UniqueEmailWithoutDeletedAt;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Modules\Shop\Http\Models\Shop;

class StoreSellerSecondStepRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name'      => ['required','min:3', 'max:191'],
            'plan_id'   => ['required'],
            'currency_id'   => ['required'],
            'plan_name'   => ['required'],
            'business_type'   => ['required'],
            'email'     => ['required',new UniqueEmailWithoutDeletedAt , new CheckValidEmail],
            'phone'     => ['required', 'min:10', 'max:45', new CheckValidPhone],
            'logo'      => ['nullable', new CheckValidFile(getFileExtensions(3))],
            'city'      => ['required', 'max:100'],
            'post_code' => ['required', 'max:10'],
            'country'   => ['required', 'max:100'],
            'state'     => ['required', 'max:100'],
            'shop_name' => ['required', 'max:100', 'unique:shops,name'],
            'address'   => ['required', 'max:191'],
            'agree' => ['required', 'accepted'],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array
     */
    public function attributes()
    {
        return [
            'email' => __('Email Address'),
        ];
    }

    /**
     * Prepare the data for validation.
     *
     * @return void
     */
    protected function prepareForValidation()
    {
        $alias = Shop::whereAlias($alias = Str::slug($this->f_name . ' ' . $this->l_name))->exists() ? $alias . strtolower(Str::random(4)) : $alias;
        $this->merge([
            'status' => 'Pending',
            'activation_code' => Str::random(10),
            'activation_otp' => random_int(1111, 9999),
            'alias' => $alias,
        ]);
    }
}
