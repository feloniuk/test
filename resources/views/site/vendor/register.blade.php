@extends('.site.layouts.app')
@section('page_title', __('Vendor Resigtration'))
@section('css')
    <link rel="stylesheet" href="{{ asset('datta-able/plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/seller_registration.css') }}">
@endsection
@section('content')
@php
    $uppercase = $lowercase = $number = $symbol = $length = 0;
    if (env('PASSWORD_STRENGTH') != null && env('PASSWORD_STRENGTH') != '') {
        $length = filter_var(env('PASSWORD_STRENGTH'), FILTER_SANITIZE_NUMBER_INT);
        $conditions = explode('|', env('PASSWORD_STRENGTH'));
        $uppercase = in_array('UPPERCASE', $conditions);
        $lowercase = in_array('LOWERCASE', $conditions);
        $number = in_array('NUMBERS', $conditions);
        $symbol = in_array('SYMBOLS', $conditions);
    }
@endphp
<style>
    .disabled-button {
        background-color: #ccc;
        color: #999;
        cursor: not-allowed;
    }
</style>
    <!-- component -->
    <div class="bg-gray-23 lg:bg-cover bg-center">
        <span><img class="3xl:h-full h-36" src="{{ asset('frontend/assets/img/be-seller/registration-header-bg.svg') }}" alt="{{ __('Image') }}"></span>
    </div>
    <div class="3xl:mx-470p 2xl:mx-64 xl:mx-32 md:mx-20 mx-5 mb-70p 3xl:-mt-132p -mt-28 relative border border-gray-2 bg-white rounded-lg">
        <p class="lg:mt-12 mt-6 text-gray-10 lg:text-lg text-xs dm-sans font-medium text-center">
            {{ __('Register now with few easy steps!') }}</p>
        <p class="lg:mt-2.5 mt-2 text-gray-12 lg:text-28 text-19 dm-bold font-bold uppercase text-center px-5 lg:px-0">
            {{ __('Business Registration Form') }}</p>
        <div class="primary-bg-color lg:h-1 h-3p rounded-lg lg:w-93p w-60p mx-auto lg:mt-3.5 mt-3"></div>
        <p class="lg:mt-8 mt-22p roboto-medium font-medium text-gray-10 lg:text-sm text-xs text-center lg:px-52 px-15p">
            {{ __('Note: Please make sure to fill in the form with your actual information or else your account may become banned or suspended.') }}
        </p>
        @error('fail')
            <div class="flex justify-center">
                <p class="password-validation-error block text-center text-11 mt-1 text-red-500 p-2 font-bold text-sm mb-2">{{ $message }}</p>
            </div>
        @enderror
        @php
            $colors = ['fail' => 'text-red-500', 'info' => 'text-red-500', 'success' => 'text-green-1']
        @endphp
        @foreach (['success', 'fail', 'info'] as $msg)
            @if ($message = Session::get($msg))
                <div class="flex justify-center">
                    <p class="{{ $colors[$msg] }} block text-center text-11 mt-1 p-2 font-bold text-sm mb-2">{{ $message }}</p>
                </div>
            @endif
        @endforeach
        @php
        $user = session()->get('coolorca-seller');
        $plan_id = session()->get('plan-id');
        $currency_id = session()->get('currency-id');
        $plan = \App\Models\Plan::where('id', $plan_id)->first();
        $planName = $plan->name;
        $name = $user->name;
        $email = $user->email;
        @endphp
        <form method="post" action="{{ route('site.seller.signUpStore.second') }}"
            class="lg:mt-8 mt-30p xl:mx-130p lg:mx-70p mx-15p" onsubmit="return formValidation()">
            @csrf
            <input type="hidden" name="name" value="{{$name}}">
            <input type="hidden" name="email" value="{{$email}}">
            <input type="hidden" name="plan_id" value="{{$plan_id}}">
            <input type="hidden" name="currency_id" value="{{$currency_id}}">
            <input type="hidden" name="plan_name" value="{{$planName}}">
            @error('name')
                <div class="flex justify-center">
                    <p class="password-validation-error block text-center text-11 text-red-500 p-2 font-bold text-sm">{{ $message }}</p>
                </div>
            @enderror
            <div class="flex">
                <div class="primary-bg-color w-2p lg:h-23p h-5 mt-2p {{ languageDirection() == 'ltr' ? 'mr-2' : 'ml-2' }}"> </div>
                <p class="text-gray-12 mb-5 uppercase dm-bold font-bold lg:text-lg text-base">{{ __('Basic Details') }}
                </p>
            </div>
            <div class="grid lg:grid-cols-2 grid-cols-1 lg:gap-3 gap-15p">
                <div class="w-full">
                    <label class="text-sm dm-sans font-medium capitalize text-gray-12 require-profile">{{ __('Country ') }}
                    </label>
                    <select name="country" id="country" value="{{ old('country') }}" class="border-gray-2 mt-1.5 lg:mt-1p rounded-sm w-full h-46p roboto-medium pl-18p font-medium text-sm text-gray-10 form-control border focus:border-gray-12 addressSelect sl_common_bx"  required>
                        <option value="">{{ __('Select Country') }}</option>
                    </select>
                    @error('country')
                    <span class="password-validation-error block text-11 mt-1 text-red-500">{{ $message }}</span>
                    @enderror
                </div>
                <div class="w-full">
                    <label class="text-sm dm-sans font-medium capitalize text-gray-12 require-profile">{{ __('State') . ' / ' . __('Province') }}
                    </label>
                    <select name="state" id="state" value="{{ old('state') }}" class="border-gray-2 mt-1.5 lg:mt-1p rounded-sm w-full h-46p roboto-medium pl-18p font-medium text-sm text-gray-10 form-control border focus:border-gray-12 addressSelect sl_common_bx" required>
                        <option value="">{{ __('Select State') }}</option>
                    </select>
                    @error('state')
                    <span class="password-validation-error block text-11 mt-1 text-red-500">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            <div class="grid lg:grid-cols-2 grid-cols-1 lg:gap-3 gap-15p">
                <div class="lg:mb-3 mt-3.5">
                    <label class="text-sm dm-sans font-medium capitalize text-gray-12 require-profile">{{ __('City ') }}</label>
                    <select name="city" id="city" value="{{ old('city') }}" class="border-gray-2 rounded-sm w-full h-46p mt-1.5 lg:mt-1p roboto-medium pl-18p font-medium text-sm text-gray-10 form-control border focus:border-gray-12 addressSelect sl_common_bx" required>
                        <option value="">{{ __('Select City') }}</option>
                    </select>
                    @error('city')
                    <span class="password-validation-error block text-11 mt-1 text-red-500">{{ $message }}</span>
                    @enderror
                </div>
                <div class="lg:mb-3 mt-3.5">
                    <label class="mt-3p text-sm dm-sans font-medium capitalize text-gray-12 require-profile">
                        {{ __('Postcode') . ' / ' . __('ZIP') }}</label>
                    <input type="text" class="border-gray-2 rounded-sm w-full h-46p mt-1.5 lg:mt-1p roboto-medium pl-18p font-medium text-sm text-gray-10 form-control border focus:border-gray-12" name="post_code" required  value="{{ old('post_code') }}" placeholder="{{ __('Enter Your :x', ['x' => __('Postcode')]) }}">
                    @error('post_code')
                    <span class="password-validation-error block text-11 mt-1 text-red-500">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            <div class="mt-3">
                <label class="text-sm dm-sans font-medium capitalize text-gray-12 require-profile">{{ __('Business type') }}
                </label>
                <select class="border-gray-2 w-full text-gray-10 rounded-sm  mt-1.5 lg:mt-1p h-46p roboto-medium pl-18p font-medium form-control text-sm focus:border-gray-12" name="business_type" required>
                    <option value="">{{ __('Select an entity type') }}</option>
                    @if($plan->cost > 0)
                    <option value="State-owned business">{{ __('State-owned business') }}</option>
                    <option value="Publicly-listed business">{{ __('Publicly-listed business') }}</option>
                    <option value="Privately-owned business">{{ __('Privately-owned business') }}</option>
                    <option value="Charity">{{ __('Charity') }}</option>
                    @else
                    <option value="None, I am an individual">{{ __('None, I am an individual') }}</option>
                @endif
                </select>
                @error('business_type')
                    <span class="password-validation-error block text-11 mt-1 text-red-500">{{ $message }}</span>
                @enderror
            </div>
            <div class="mb-3">
                <label class="text-sm dm-sans font-medium capitalize text-gray-12 require-profile">{{ __('Business Name') }}
                </label>
                <input class="border-gray-2 rounded-sm w-full mt-1.5 lg:mt-1p h-46p roboto-medium pl-18p font-medium text-sm text-gray-10 form-control focus:border-gray-12" type="text" name="shop_name" maxlength="191" required
                        value="{{ old('shop_name') }}"
                       placeholder="{{ __('Enter Your :x', ['x' => __('Business Name')]) }}">
                @error('shop_name')
                <span class="password-validation-error block text-11 mt-1 text-red-500">{{ $message }}</span>
                @enderror
            </div>
            @if($plan->cost > 0)
            <div class="flex">
                <div class="grid lg:grid-cols-2 grid-cols-1 lg:gap-3 gap-15p w-4/5">
                    <div class="mt-3.5">
                        <label class="mt-3p text-sm dm-sans font-medium capitalize text-gray-12">
                        {{ __('Company registration number') }}</label>
                        <input type="text" id="com_n" class="border-gray-2 rounded-sm w-full h-46p mt-1.5 lg:mt-1p roboto-medium pl-18p font-medium text-sm text-gray-10 form-control border focus:border-gray-12" name="company_registration_number" value="{{ old('company_registration_number') }}" placeholder="{{ __('Enter Your :x', ['x' => __('Company registration number')]) }}">
                        @error('company_registration_number')
                        <span id="com_result" class="password-validation-error block text-11 mt-1 text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mt-3.5">
                        <label class="mt-3p text-sm dm-sans font-medium capitalize text-gray-12 ">
                            {{ __('EIN') . ' / ' . __('TVA'). ' / ' . __('VAT'). ' / ' . __('Tax.N.') }}</label>
                        <div class="tooltip">
                            <span id="tooltip_text" class="tooltipText">{{ __('If you do not have a VAT, enter the company registration number, and enter 0 in this field.') }}</span>
                            <span id="info_icon" class="info-icon inline-flex">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-question-circle" viewBox="0 0 16 16"> <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/> <path d="M5.255 5.786a.237.237 0 0 0 .241.247h.825c.138 0 .248-.113.266-.25.09-.656.54-1.134 1.342-1.134.686 0 1.314.343 1.314 1.168 0 .635-.374.927-.965 1.371-.673.489-1.206 1.06-1.168 1.987l.003.217a.25.25 0 0 0 .25.246h.811a.25.25 0 0 0 .25-.25v-.105c0-.718.273-.927 1.01-1.486.609-.463 1.244-.977 1.244-2.056 0-1.511-1.276-2.241-2.673-2.241-1.267 0-2.655.59-2.75 2.286zm1.557 5.763c0 .533.425.927 1.01.927.609 0 1.028-.394 1.028-.927 0-.552-.42-.94-1.029-.94-.584 0-1.009.388-1.009.94z"/> </svg>
                            </span>
                        </div>
                        <input type="text" id="tax_n" class="border-gray-2 rounded-sm w-full h-46p mt-1.5 lg:mt-1p roboto-medium pl-18p font-medium text-sm text-gray-10 form-control border focus:border-gray-12" name="tax_n" required  value="{{ old('tax_n') }}" placeholder="{{ __('Enter Your :x', ['x' => __('EIN') . ' / ' . __('TVA'). ' / ' . __('VAT'). ' / ' . __('Tax.N.')]) }}">
                        @error('tax_n')
                        <span id="tax_result" class="password-validation-error block text-11 mt-1 text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="mt-3.5 verify-button w-1/5 lg:ml-3 ml-15p">
                    <button id="verify_button" type="button" class="flex md:mx-0 process-goto relative mx-auto text-base w-full h-46p transition duration-150 ease-in-out h-50p justify-center text-center rounded-sm 2 items-center bg-gray-12 primary-bg-hover dm-bold font-bold text-white hover:text-gray-12">
                        {{ __('Verify') }}
                    </button>
                </div>
            </div>
            <span id="com_result" class="lg:mb-3 block text-11 mt-1 text-red-500"></span>
            @endif
            <div class="lg:order-none lg:mb-3 mb-3.5">
                <label class="text-sm dm-sans font-medium capitalize text-gray-12 require-profile">{{ __('Phone Number') }}</label>
                <input class="border-gray-2 mt-1.5 lg:mt-1p rounded-sm w-full h-46p roboto-medium pl-18p font-medium text-sm text-gray-10 form-control border focus:border-gray-12" type="text" name="phone" required value="{{ old('phone') }}" placeholder="{{ __('Enter Your :x', ['x' => __('Phone Number')]) }}">
                @error('phone')
                    <span class="password-validation-error block text-11 mt-1 text-red-500">{{ $message }}</span>
                @enderror
            </div>
            <div class="lg:mb-3 mb-3.5">
                <label class="text-sm dm-sans font-medium capitalize text-gray-12 require-profile">{{  __('Company Address') }}</label>
                <input class="border-gray-2 rounded-sm w-full mt-1.5 lg:mt-1p h-46p roboto-medium pl-18p font-medium text-sm text-gray-10 form-control focus:border-gray-12" type="text" name="address" required value="{{ old('address') }}" placeholder="{{ __('Enter Your :x', ['x' => __('Address')]) }}">
                @error('address')
                    <span class="password-validation-error block text-11 mt-1 text-red-500">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="agree" name="agree" value="1" onchange="toggleRegisterButton()">
                    <label class="form-check-label" for="agree" style="font-size: 13px;">
                        {{ __('I confirm my business location and type are correct and I understand that this information cannot be changed later.') }}
                    </label>
                </div>
            </div>
            <div class="lg:mb-3 mb-3.5">
                <span class="block text-14 mt-1 text-black-500">
                    {!! __("By clicking on Agree and continue, you agree to the Coo Orca Services, <a href='" . route('site.agreement.policy') . "' target='_blank' style='color:#0505ff'>Business Agreement</a> and <a href='" . route('site.privacy.policy') . "' target='_blank' style='color:#0505ff'>Privacy Note</a> & <a href='" . route('policy.site.sellers') . "' target='_blank' style='color:#0505ff'>Sellers Policies</a>") !!}
                </span>
            </div>
            <span id="form_result" class="lg:mb-3 block text-11 mt-1 text-red-500"></span>
            <div class="flex justify-center items-center mb-8 lg:mt-10 mt-8">
                <button class="flex xl:mr-8 md:mx-0 process-goto relative mx-auto text-base w-52 transition duration-150 ease-in-out h-50p justify-center text-center rounded-sm 2 items-center bg-gray-12 primary-bg-hover dm-bold font-bold text-white hover:text-gray-12 disabled-button" onclick="formValidation()" id="btnSubmits" disabled>
                    {{ __('Register') }}
                    <svg class="{{ languageDirection() == 'ltr' ? 'ml-1.5' : 'mr-1.5' }} neg-transition-scale relative" xmlns="http://www.w3.org/2000/svg" width="13" height="8"
                         viewBox="0 0 13 8" fill="none">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                              d="M8.92948 0L7.75346 1.20177L9.66016 3.15022H1.68894C1.22968 3.15022 0.857371 3.53068 0.857371 4C0.857371 4.46932 1.22968 4.84978 1.68894 4.84978H9.66016L7.75346 6.79823L8.92948 8L12.8438 4L8.92948 0Z"
                              fill="currentColor" />
                    </svg>
                </button>
            </div>
        </form>
    </div>
@endsection

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.getElementById('verify_button').addEventListener('click', function () {
                var com_n = document.getElementById('com_n').value;
                var tax_n = document.getElementById('tax_n').value;

                $.ajax({
                    type: 'POST',
                    url: "{{ route('site.seller.taxNumVerify') }}",
                    data: {
                        _token: '{{ csrf_token() }}',
                        com_n: com_n,
                        tax_n: tax_n
                    },
                    success: function (data) {
                        var resultBlock = document.getElementById('com_result');
                        if (data.result === 'Verified') {
                            resultBlock.textContent = '';
                            resultBlock.textContent = "Success: " + data.result;
                            resultBlock.classList.remove('text-red-500');
                            resultBlock.classList.add('text-green-500');
                        } else {
                            resultBlock.textContent = '';
                            resultBlock.textContent = "Error: " + data.result;
                            resultBlock.classList.remove('text-green-500');
                            resultBlock.classList.add('text-red-500');
                        }
                    },
                    error: function () {}
                });
            });
        });
    </script>
    <script>
        function toggleRegisterButton() {
            let agreeCheckbox = document.getElementById('agree');
            let registerButton = document.getElementById('btnSubmits');

            if (agreeCheckbox.checked) {
                registerButton.removeAttribute('disabled');
                registerButton.classList.remove('disabled-button');
            } else {
                registerButton.setAttribute('disabled', 'disabled');
                registerButton.classList.add('disabled-button');
            }
        }
        toggleRegisterButton();
    </script>
    <script>
        'use strict';
        var uppercase = "{!! $uppercase !!}";
        var lowercase = "{!! $lowercase !!}";
        var number = "{!! $number !!}";
        var symbol = "{!! $symbol !!}";
        var length = "{!! $length !!}";
        var oldCountry = "{!! old('country') ?? 'null' !!}";
        var oldState = "{!! old('state') ?? 'null' !!}";
        var oldCity = "{!! old('city') ?? 'null' !!}";
    </script>
    <script src="{{ asset('datta-able/plugins/select2/js/select2.full.min.js') }}"></script>
    <script src="{{ asset('/dist/js/custom/site/seller.min.js') }}"></script>
    <!-- Sign Up Script -->
    @includeIf ('externalcode::layouts.scripts.signUpScript')
@endsection
