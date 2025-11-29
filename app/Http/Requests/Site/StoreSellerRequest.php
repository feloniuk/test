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

class StoreSellerRequest extends FormRequest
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
            'name'      => ['required', 'min:3', 'max:191'],
            'plan_id'   => ['required'],
            'currency_id'   => ['required'],
            'email'     => ['required',new UniqueEmailWithoutDeletedAt  , new CheckValidEmail],
            'password'  => ['required', 'max:191', 'confirmed', new StrengthPassword],
            'password_confirmation'  => ['required'],
            'logo'      => ['nullable', new CheckValidFile(getFileExtensions(3))],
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
