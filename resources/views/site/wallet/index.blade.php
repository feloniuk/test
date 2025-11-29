@extends('../site/layouts.app')
@section('page_title', __('Wallet'))
@section('content')
    @php
    $commission = \Modules\Commission\Http\Models\CommissionTransaction::getAll()->first();
    @endphp
    <div class="mb-10  mx-auto my-12">
        <div class="grid grid-cols-1 justify-items-center">
            <div id="tabs" class="col w-1/2">
                <ul class="flex items-center">
                    <li class="{{languageDirection() == 'ltr' ? '' : 'order-last'}}"><a href="#tab-1">Transfer</a></li>
                    <li><a href="#tab-2">Setting</a></li>
                    <li><a href="#tab-3">Withdrawl</a></li>
                    <li id="balance"
                        class="flex justify-between items-center {{languageDirection() == 'ltr' ? 'ml-auto' : 'mr-auto order-first'}}">
                        <span class="{{languageDirection() == 'ltr' ? 'mr-5' : 'ml-5'}}">
                            <svg fill="#2C2C2C" height="32" width="32" version="1.1" id="Capa_1"
                                 xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                 viewBox="0 0 405.867 405.867" xml:space="preserve"><g id="SVGRepo_bgCarrier"
                                                                                       stroke-width="0"></g><g
                                    id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g
                                    id="SVGRepo_iconCarrier"> <g> <path
                                            d="M389.887,0H58.973C26.996,0,0.98,26.016,0.98,57.993v287.823c0,33.112,26.938,60.051,60.051,60.051h328.855 c8.284,0,15-6.716,15-15V15C404.887,6.716,398.171,0,389.887,0z M58.973,30h315.914v55.985h-23.314V57.993c0-5.523-4.478-10-10-10 H32.834C36.869,37.483,47.061,30,58.973,30z M331.572,85.985h-272.6c-11.912,0-22.104-7.483-26.139-17.992h298.738V85.985z M61.031,375.867c-16.57,0-30.051-13.481-30.051-30.051V108.761c8.305,4.598,17.846,7.224,27.992,7.224h315.914v74.778h-63.772 c-30.417,0-55.163,24.746-55.163,55.163s24.746,55.163,55.163,55.163h63.772v74.778H61.031z M374.887,281.089h-63.772 c-19.389,0-35.163-15.774-35.163-35.163c0-19.389,15.774-35.163,35.163-35.163h63.772V281.089z"></path> <path
                                            d="M297.166,245.922c0,3.95,1.601,7.82,4.391,10.61s6.66,4.39,10.609,4.39c3.95,0,7.811-1.6,10.601-4.39 c2.8-2.79,4.399-6.66,4.399-10.61c0-3.95-1.6-7.81-4.399-10.6c-2.79-2.8-6.65-4.4-10.601-4.4c-3.949,0-7.819,1.6-10.609,4.4 C298.767,238.112,297.166,241.982,297.166,245.922z"></path> </g> </g></svg>

                        </span>
                        @foreach (Auth::user()->wallets as $wallet)
                            {{ Cookie::has('currency') ? currency()->symbol : $wallet->currency->symbol }} {{ formatCurrencyAmount(convertPrice($wallet->balance)) }}
                        @endforeach

                    </li>
                </ul>
                <div id="tab-1">
                    <form action="{{ route('user.wallet.transfer') }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 lg:gap-5 px-10">
                            <div
                                class="mb-0 flex flex-wrap flex-col {{languageDirection() == 'ltr' ? 'mr-2' : 'ml-2'}}">
                                <div class="mb-3">
                                    <label for="receiver_id"
                                           class="text-sm dm-sans font-medium capitalize text-gray-12">Receiver
                                        Wallet:</label>
                                    <input type="text"
                                           class="border-gray-2 rounded w-full lg:h-46p h-10 roboto-medium font-medium text-sm text-gray-10 form-control border focus:border-gray-12 pr-3 pl-18p"
                                           id="receiver_id" placeholder="Email" name="receiver_id" required>
                                </div>
                                <div class="mb-3">
                                    <label for="amount" class="text-sm dm-sans font-medium capitalize text-gray-12">Amount:</label>
                                    <input type="number"
                                           class="border-gray-2 rounded w-full lg:h-46p h-10 roboto-medium font-medium text-sm text-gray-10 form-control border focus:border-gray-12 pr-3 pl-18p"
                                           id="amount" name="amount" required oninput="calculateTotal()">

                                    <div id="total-amount">
                                    </div>
                                    <div style="color: #db0c0c; margin-top: 10px;">
                                        {{ __('Note. Your wallet will be charged a Cool Orca transfer fee of ' . $commission->amount . '%.Transaction fees + ' . currency()->symbol . '0.45') }}
                                    </div>
                                </div>
                            </div>
                            <div class="mb-0 col-span-2 justify-self-end">
                                <div class="flex gap-1 items-center">
                                    <button type="submit" class=" transfer__btn {{languageDirection() == 'ltr' ? 'order-last' : ''}} transition ease-in-out delay-150 rounded border px-4 py-2 ">{{__('Transfer')}}</button>
                                    <a href="{{ route('user.wallet') }}" class=" back__btn px-4 py-2 border rounded border-blue-600 text-blue-600 hover:bg-blue-600">{{__('Back')}}</a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div id="tab-2">
                    <div class="list-container" id="vendor-wallet-withdraw-container">
                        <div class="card">
                            <div class="card-body p-0">
                                <div class="card-block pt-2 p-4">
                                    @foreach ($methods as $method)
                                        <div class="card col-md-8 col-12 rounded-lg mb-5 payment-custom__form">
                                            <div
                                                class="card-header cursor-pointer mb-3 border-gray-300 border-b rounded-t-lg "
                                                data-body="collapseExample-{{ $method->id }}" aria-expanded="false">
                                                <h5 class="font-bold p-4 text-lg text-black">{{ $method->method_name }}</h5>
                                            </div>
                                            <div class="card-body p-3 card-body__hide"
                                                 id="collapseExample-{{ $method->id }}">

                                                <form action="{{ route('userWithdrawal.setting') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="id" value="{{ $method->id }}">
                                                    @php
                                                        $withdrawalSetting = auth()->user()->withdrawalSettings()->where('withdrawal_method_id', $method->id)->first(['param', 'is_default']);
                                                        $param = isset($withdrawalSetting['param']) ? (array) json_decode($withdrawalSetting['param']) : null;
                                                    @endphp
                                                    @if ($method->method_name == 'Paypal')
                                                        <div class="form-group row">
                                                            <label class="col-sm-3 font-bold texl-md require"
                                                                   for="email">{{ __('Email') }}</label>
                                                            <div class="col-sm-8">
                                                                <input type="email"
                                                                       placeholder="{{ __('Email') }}"
                                                                       maxlength="100"
                                                                       class="form-control w-full inputFieldDesign"
                                                                       id="email" name="email"
                                                                       required
                                                                       oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')"
                                                                       data-type-mismatch="{{ __('Enter a valid :x.', [ 'x' => strtolower(__('Email'))]) }}"
                                                                       value="{{ !empty($param) ? $param['email'] : '' }}">
                                                            </div>
                                                        </div>
                                                        <div class="form-group row">
                                                            <label class="col-3 mt-2 mt-md-0 control-label"
                                                                   for="is_default">{{ __('Default') }}</label>
                                                            <div class="col-8">
                                                                <input type="hidden" name="is_default" value="0">
                                                                <div class="switch switch-bg d-inline m-r-10">
                                                                    <input class="status" type="checkbox" value="1"
                                                                           name="is_default"
                                                                           id="is_default" {{ isset($withdrawalSetting) && $withdrawalSetting['is_default'] == 1 ? 'checked' : '' }} >
                                                                    <label for="is_default" class="cr"></label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif

                                                    @if ($method->method_name == 'Bank')
                                                        <div class="form-group row">
                                                            <label class="col-sm-3 control-label require text-left"
                                                                   for="account_holder_name">{{ __("Bank Account Holder's name") }}</label>
                                                            <div class="col-sm-8">
                                                                <input type="text"
                                                                       placeholder="{{ __("Bank Account Holder's name") }}"
                                                                       class="form-control inputFieldDesign w-full"
                                                                       id="account_holder_name" maxlength="191"
                                                                       name="account_holder_name" required
                                                                       oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')"
                                                                       value="{{ !empty($param) ? $param['account_holder_name'] : '' }}">
                                                            </div>
                                                        </div>
                                                        <div class="form-group row">
                                                            <label class="col-sm-3 control-label require text-left"
                                                                   for="bank_account_number">{{ __("Bank Account Number") . '/IBAN' }}</label>
                                                            <div class="col-sm-8">
                                                                <input type="text"
                                                                       placeholder="{{ __("Bank Account Number") . '/IBAN' }}"
                                                                       class="form-control inputFieldDesign w-full"
                                                                       id="bank_account_number"
                                                                       name="bank_account_number" maxlength="50"
                                                                       required
                                                                       oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')"
                                                                       value="{{ !empty($param) ? $param['bank_account_number'] : '' }}">
                                                            </div>
                                                        </div>
                                                        <div class="form-group row">
                                                            <label class="col-sm-3 control-label require text-left"
                                                                   for="routing_number">{{ __("Routing Number") }}</label>
                                                            <div class="col-sm-8">
                                                                <input type="text" placeholder="{{ __("Routing Number") }}"
                                                                       class="form-control inputFieldDesign w-full"
                                                                       id="routing_number" name="routing_number" maxlength="15"
                                                                       required
                                                                       oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')"
                                                                       value="{{ !empty($param) ? $param['routing_number'] : '' }}">
                                                            </div>
                                                        </div>
                                                        <div class="form-group row">
                                                            <label class="col-sm-3 control-label require text-left"
                                                                   for="swift_code">{{ __("SWIFT Code") }}</label>
                                                            <div class="col-sm-8">
                                                                <input type="text" placeholder="{{ __("SWIFT Code") }}"
                                                                       class="form-control inputFieldDesign w-full"
                                                                       id="swift_code" name="swift_code" maxlength="15"
                                                                       required
                                                                       oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')"
                                                                       value="{{ !empty($param) ? $param['swift_code'] : '' }}">
                                                            </div>
                                                        </div>
                                                        <div class="form-group row">
                                                            <label class="col-sm-3 control-label require text-left"
                                                                   for="branch_name">{{ __("Branch Name") }}</label>
                                                            <div class="col-sm-8">
                                                                <input type="text" placeholder="{{ __("Branch Name") }}"
                                                                       class="form-control inputFieldDesign w-full"
                                                                       id="branch_name" name="branch_name"
                                                                       maxlength="50" required
                                                                       oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')"
                                                                       value="{{ !empty($param) ? $param['branch_name'] : '' }}">
                                                            </div>
                                                        </div>
                                                        <div class="form-group row">
                                                            <label class="col-sm-3 control-label require text-left"
                                                                   for="branch_city">{{ __("Branch City") }}</label>
                                                            <div class="col-sm-8">
                                                                <input type="text" placeholder="{{ __("Branch City") }}"
                                                                       class="form-control inputFieldDesign w-full"
                                                                       id="branch_city" name="branch_city"
                                                                       maxlength="30" required
                                                                       oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')"
                                                                       value="{{ !empty($param) ? $param['branch_city'] : '' }}">
                                                            </div>
                                                        </div>
                                                        <div class="form-group row">
                                                            <label class="col-sm-3 control-label require text-left"
                                                                   for="branch_address">{{ __("Branch Address") }}</label>
                                                            <div class="col-sm-8">
                                                                <input type="text"
                                                                       placeholder="{{ __("Branch Address") }}"
                                                                       class="form-control inputFieldDesign w-full"
                                                                       id="branch_address" name="branch_address"
                                                                       maxlength="191" required
                                                                       oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')"
                                                                       value="{{ !empty($param) ? $param['branch_address'] : '' }}">
                                                            </div>
                                                        </div>
                                                        <div class="form-group row">
                                                            <label class="col-sm-3 control-label require text-left"
                                                                   for="bank_name">{{ __("Bank Name") }}</label>
                                                            <div class="col-sm-8">
                                                                <input type="text" placeholder="{{ __("Bank Name") }}"
                                                                       class="form-control inputFieldDesign w-full"
                                                                       id="bank_name" name="bank_name" maxlength="60"
                                                                       required
                                                                       oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')"
                                                                       value="{{ !empty($param) ? $param['bank_name'] : '' }}">
                                                            </div>
                                                        </div>
                                                        <div class="form-group row">
                                                            <label class="col-sm-3 control-label require text-left"
                                                                   for="country">{{ __("Country") }}</label>
                                                            <div class="col-sm-8">
                                                                <input type="text" placeholder="{{ __("Country") }}"
                                                                       class="form-control inputFieldDesign w-full"
                                                                       id="country" name="country" maxlength="60"
                                                                       required
                                                                       oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')"
                                                                       value="{{ !empty($param) ? $param['country'] : '' }}">
                                                            </div>
                                                        </div>

                                                        <div class="form-group row">
                                                            <label class="col-3 mt-2 mt-md-0 control-label"
                                                                   for="is_default">{{ __('Default') }}</label>
                                                            <div class="col-8">
                                                                <input type="hidden" name="is_default" value="0">
                                                                <div class="switch switch-bg d-inline m-r-10">
                                                                    <input class="status" type="checkbox" value="1"
                                                                           name="is_default"
                                                                           id="is_default_bank" {{ isset($withdrawalSetting) && $withdrawalSetting['is_default'] == 1 ? 'checked' : '' }} >
                                                                    <label for="is_default_bank" class="cr"></label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif

                                                    <div class="col-11 mb-4 mt-n4 px-0 d-flex justify-content-end">
                                                        <button class="btn custom-btn-submit" type="submit"
                                                                id="submitBtn"><i
                                                                class="comment_spinner spinner fa fa-spinner fa-spin custom-btn-small display_none"></i><span
                                                                id="spinnerText">{{ __('Save') }}</span></button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    @endforeach

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="tab-3">
                    <div class="list-container" id="vendor-wallet-withdraw-container">
                        <div class="card">
                            <div class="card-body p-0">
                                <div class="card-block pt-2 p-4">
                                    <div class="row form-group mb-5">
                                        <div class="col-sm-7">
                                            @if ($methods->count())
                                                <h5 class="text-secondary mb-4">{{ ucwords(__('Send withdrawal request')) }}</h5>
                                                <form action="{{ route('userWithdrawal.money') }}" method="post"
                                                      class="form-horizontal ">
                                                    @csrf
                                                    <input type="hidden" name="currency_id"
                                                           value="{{ preference('dflt_currency_id') }}">
                                                    <div class="form-group row">
                                                        <label class="col-sm-4 font-bold control-label require"
                                                               for="payment_method">{{ __('Payment Method') }}</label>
                                                        <div class="col-sm-6">
                                                            <select
                                                                class="form-control select2 select2-hide-search float-none w-full"
                                                                id="payment_method" name="withdrawal_method_id" required
                                                                oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')">
                                                                >
                                                                @foreach ($methods as $method)
                                                                    <option
                                                                        {{ optional($method->withdrawalSetting)->is_default ? 'selected' : '' }} value="{{ $method->id }}">{{ $method->method_name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <label class="col-sm-4 control-label font-bold require"
                                                               for="amount">{{ __('Amount') }}</label>
                                                        <div class="col-sm-6">
                                                            <input type="text"
                                                                   class="form-control positive-float-number inputFieldDesign w-full"
                                                                   name="amount" id="amount"
                                                                   required
                                                                   oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')">
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-8 px-0">
                                                        <button class="btn custom-btn-submit" type="submit"
                                                                id="submitBtn"><i
                                                                class="comment_spinner spinner fa fa-spinner fa-spin custom-btn-small display_none"></i><span
                                                                id="spinnerText">{{ __('Submit') }}</span></button>
                                                    </div>
                                                </form>
                                            @else
                                                <h4 class="py-5 text-right">{{ __('No payment method found. Please contact with admin.') }}</h4>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@php
$user= auth()->user();
$userId = $user->id;
@endphp
    <div class="grid grid-cols-1 justify-items-center">
        <table>
            <thead>
            <tr>
                <th>{{ __('Sender') }}</th>
                <th>{{ __('Recipient') }}</th>
                <th>{{ __('Amount') }}</th>
                <th>{{ __('Commission') }}</th>
            </tr>
            </thead>
            <tbody>
            @foreach($transactions as $transaction)
                <tr>
                    <td>{{$transaction->name_from}}</td>
                    <td>{{$transaction->name_to}}</td>
                    <td>{{$transaction->amount}}</td>
                    <td>
                        @if($userId == $transaction->from_user_id)
                            {{$transaction->commissions}}
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

    </div>

@endsection

@push('scripts')
    <script src="{{ asset('datta-able/plugins/select2/js/select2.full.min.js') }}"></script>
    <script>
        function calculateTotal() {
            var amount = parseFloat(document.getElementById('amount').value) || 0;
            var commission = parseFloat('{{ $commission->amount }}') || 0;
            var calculatedAmount = amount - (amount * commission / 100) - 0.45;
            document.getElementById('total-amount').textContent = 'The recipient will receive this amount:' + calculatedAmount.toFixed(2);
        }
    </script>
    <script>
        $(document).ready(function () {
            $('#payment_method').select2({
                minimumResultsForSearch: Infinity,
                // containerCssClass: 'payment-select__container',
            });
            $('#tabs').tabs();
            let paymentCustomFormHeaders = document.querySelectorAll('.payment-custom__form .card-header'),
                clickedItem = null,
                classTriger = 'card-body__hide',
                cardBody = null;
            paymentCustomFormHeaders.forEach(function (header) {
                header.addEventListener('click', clickHeaderHandler);
            });


            function clickHeaderHandler(evt) {
                clickedItem = this;
                cardBody = document.querySelector("#" + clickedItem.dataset.body);
                if (cardBody !== null && cardBody !== undefined) {
                    if (cardBody.classList.contains(classTriger)) {
                        cardBody.classList.remove(classTriger)
                    } else {
                        cardBody.classList.add(classTriger)

                    }
                }


            }


        });
    </script>
@endpush
@section('css')
    <link rel="stylesheet" href="{{ asset('datta-able/plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('dist/css/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('css/wallet.css') }}">

@endsection
