@extends('vendor.layouts.app')
@section('page_title', __('Vendor Profile'))
@section('css')
<link rel="stylesheet" href="{{ asset('datta-able/plugins/select2/css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('dist/plugins/lightbox/css/lightbox.min.css') }}">
<link rel="stylesheet" href="{{ asset('Modules/MediaManager/Resources/assets/css/media-manager.min.css') }}">
<link rel="stylesheet" href="{{ asset('bootstrap/css/font-awesome.min.css') }}">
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
        $id = $vendor->id_verified;
        $phone = $vendor->phone_verified;
        $address = $vendor->address_verified;
        $certifikate = $vendor->certifikate_l;
        $tax_r = $vendor->property_tax_receipt;
        $ein = $vendor->irs_ein;
    @endphp
    <!-- Main content -->
    <div class="col-sm-12" id="user-edit-container">
        <div class="card">
            <div class="card-header">
                <h5><a href="{{ url('vendor/dashboard') }}">{{ __('Dashboard') }}</a> >> {{ $user->name }} >> {{ __('Profile') }}</h5>
                <div class="d-md-flex justify-content-end align-items-center">

                <a href="{{ route('vendor.profile.user.information') }}" class="btn btn-outline-primary mb-0 custom-btn-small">
                    {{ __('User Information') }}
                </a>
            </div>
            </div>
            <div class="card-body px-4" id="no_shadow_on_card">
                @if($user->roleUser->role_id != 1)
                @if($id != 1 && $phone != 1 && $address != 1 && $certifikate != 1 && $tax_r != 1 && $ein != 1)
                    <p style="color: #9a4644; background-color: #f8d7da">{!! __('Once your account is verified, you cannot change your details.') !!}</p>
                @endif
                @endif
                <div class="col-sm-12 m-t-20 form-tabs">
                    <ul class="nav nav-tabs " id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active text-uppercase fragment-url font-bold" id="vendor-info-tab" data-bs-toggle="tab"
                               data-rel="{{ $user->id }}" href="#vendor-info" role="tab" aria-controls="vendor-info"
                               aria-selected="false">{{ __(':x Information',['x' => __('Shop')]) }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-uppercase fragment-url font-bold" id="billing-tab" data-bs-toggle="tab" data-rel="{{ $user->id }}" href="#billing" role="tab" aria-controls="billing" aria-selected="false">{{ __('Billing') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-uppercase fragment-url font-bold" id="kyc-tab" data-bs-toggle="tab" data-rel="{{ $user->id }}" href="#kyc" role="tab" aria-controls="kyc" aria-selected="false">{{ __('Verification') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-uppercase fragment-url font-bold" id="password-tab" data-bs-toggle="tab" data-rel="{{ $user->id }}" href="#password" role="tab" aria-controls="password" aria-selected="false">{{ __('Update Password') }}</a>
                        </li>
                    </ul>
                    <div class="col-sm-12 tab-content" id="myTabContent">
                        <div class="tab-pane fade" id="password" role="tabpanel" aria-labelledby="password-tab">
                            <div class="row">
                                <div class="col-sm-12">
                                    <form action='{{ route("vendor.password", ["id" => Auth::user()->id]) }}' class="form-horizontal" id="password-form" method="POST">
                                        @csrf
                                        <div class="form-group row">
                                            <label for="password" class="col-sm-2 text-left col-form-label require">{{ __('Password') }}</label>
                                            <div class="col-sm-6">
                                                <input type="password" class="form-control inputFieldDesign" id="password" name="password"  placeholder="{{ __('Password') }}" value="{{ old('password') }}" required minlength="5" oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')" data-min-length="{{ __(':x should contain at least :y characters.', ['x' => __('Password'), 'y' => 5]) }}">
                                            </div>
                                        </div>

                                    <div class="form-group row mb-1">
                                        <label for="password" class="col-sm-2 text-left col-form-label require">{{ __('Confirm Password') }}</label>
                                        <div class="col-sm-6">
                                            <input type="password" class="form-control inputFieldDesign" id="confirm_password" name="confirm_password" placeholder="{{ __('Confirm Password') }}" value="{{ old('confirm_password') }}" required minlength="5" oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')">
                                        </div>
                                    </div>
                                    <div class="col-sm-10 px-0 m-l-5">
                                        <button class="btn custom-btn-submit" type="submit" id="btnSubmit1">{{ __('Save') }}</button>
                                    </div>
                                </form>
                                <form action="{{ route('vendor.accountDelete') }}" method="post" class="{{ languageDirection() == 'ltr' ? 'lg:pr-6 pr-0' : 'lg:pl-6 pl-0' }}">
                                    @csrf
                                    <div class="lg:mt-30p mt-6 {{ languageDirection() == 'ltr' ? 'lg:pr-6 pr-0' : 'lg:pl-6 pl-0' }}">
                                        <button class="btn custom-btn-submit" type="submit" id="btnSubmit1">{{ __('Delete Account') }}</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="kyc" role="tabpanel" aria-labelledby="kyc-tab">
                        <div class="row">
                            <div class="col-sm-12">
                                <form action="{{route('vendor.verify.document')}}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-8">
                                            <div class="box">
                                                <div class="box-header with-border">
                                                    <h3 class="box-title">{{ __('Verification') }}</h3>
                                                    <hr>
                                                </div> <!-- /.box-header -->
                                                <div class="box-body">

                                                    <h3>{!! __('How Identity Verification Helps') !!}</h3>
                                                    <p>{!! __('Once you are verified, we will show the VERIFIED badge on your business and on your store profile page.
                                                        This lets your business build trust on the marketplace.') !!}</p>

                                                    <h3>{{ __('Your business name will be shown like this') }}: </h3>
                                                    <p class="lead">
                                                        {{ $shop->name }}
                                                    </p>

                                                    <h3>{!! __('How the process works') !!}</h3>
                                                    <p>
                                                    <ul class="fs-16">
                                                        <li>{{ __('You take a picture or scan your ID (passport, driving license or government issued ID) using a HD camera and upload') }}</li>
                                                        <li>{{ __('Upload proof of your address (certifikate of lincorporation, property tax receipt, utility bill or lease agreement)') }}</li>
                                                        <li>{{ __('Proof tax id of IRS EIN confirmation') }}</li>
                                                        <li>{{ __('We will check that they are pictures of the same person.') }}</li>
                                                        <li>{{ __('You can not use same documentation(driving license) for ID and Address verification.') }}</li>
                                                    </ul>
                                                    </p>

                                                    <h3>{!! __('What formal identity documents do I need?') !!}</h3>
                                                    <p>
                                                        {{ __('You can use:') }}
                                                    <ul class="fs-16">
                                                        <li>{{ __('your passport') }}</li>
                                                        <li>{{ __('certifikate of lincorporation') }}</li>
                                                        <li>{{ __('a government issued ID.') }}</li>
                                                        <li>{{ __('property tax receipt') }}</li>
                                                        <li>{{ __('utility bill') }}</li>
                                                        <li>{{ __('lease agreement') }}</li>
                                                        <li>{{ __('proof tax id of IRS EIN confirmation') }}</li>
                                                    </ul>
                                                    <p class="fs-16">{{ __('Government issued IDs must be made out of plastic. All IDs must be valid.') }}</p>
                                                    </p>

                                                    <span class="spacer30"></span>
                                                </div> <!-- /.box-body -->
                                            </div> <!-- /.box -->
                                        </div> <!-- /.col-md-8 -->

                                        <div class="col-md-4 nopadding-left">
                                            <div class="box">
                                                <div class="box-header with-border">
                                                    <h3 class="box-title">{{ __('Upload Documents') }}</h3>
                                                    <hr>
                                                </div> <!-- /.box-header -->
                                                <div class="box-body">

                                                    <div class="form-group">
                                                        <label>{{ __('Upload Documents') }}</label>
                                                        <ul class="list-group">
                                                            <li class="list-group-item small">
                                                                @if(isset($vendor_verifieds))
                                                                @foreach ($vendor_verifieds as $vendor_verified)
                                                                <a href="{{ route('vendor.document.edit',['id'=>$vendor_verified->id]) }}" id="openModalBtn">
                                                                    <img class="w-full h-full object-cover" src="{{ $vendor_verified->image }}" style="width: 100px; height: 75px; border-radius: 10px;">
                                                                </a>
                                                                @endforeach
                                                                @endif
                                                            </li>
                                                        </ul>
                                                    </div>

                                                    <span class="spacer10"></span>

                                                    <div class="row">
                                                        <div class="refund-image w-full">
                                                            <div id="refund_image" class="flex flex-wrap gap-2">
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <div class="form-group">
                                                                <div class="input-with-preview">
                                                                    <input type="file" id="image" name="image" style="width: 300px;">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <span class="spacer10"></span>
                                                    <button class="btn custom-btn-submit" type="submit">{{ __('Add') }}</button>

                                                    <span class="spacer30"></span>
                                                </div> <!-- /.box-body -->
                                            </div> <!-- /.box -->
                                        </div> <!-- /.col-md-4 -->
                                    </div>

                                </form>

                                </div>
                            </div>
                        </div>
                        @php
                            $vendorPlanIds = $vendor->activePlanTransactions->pluck('plan_id')->all();
                            $vendorPlanTransaction = $vendor->activePlanTransactions->first();
                        @endphp
                        <div class="tab-pane fade" id="billing" role="tabpanel" aria-labelledby="billing-tab">
                            <div class="row">
                                <div class="col-sm-12">
                                    <table class="table">
                                        <tbody>
                                        @foreach($plans as $plan)
                                            <tr>
                                                @if($plan->name != 'Admin plan' && $plan->cost >= $vendor->plan->cost )
                                                <td>{{$plan->name}}</td>
                                            <td>${{number_format($plan->cost, 2, ',')}}/month</td>
                                            <td>
                                                @if(in_array($plan->id, $vendorPlanIds))
                                                    {{ __('Paid up to ' . $vendorPlanTransaction->trial_period) }}
                                                @else
                                                    <form action="{{ route('update.vendor.billing', $vendor->id) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                                                        <button type="submit" class="btn btn-sm btn-primary" ><i class="fa fa-leaf"></i>{{ __(' Select this plan') }}</button>
                                                    </form>
{{--                                                @else--}}
{{--                                                    <form action="{{ route('update.vendor.billing', $vendor->id) }}" method="POST">--}}
{{--                                                        @csrf--}}
{{--                                                        <input type="hidden" name="plan_id" value="{{ $plan->id }}">--}}
{{--                                                        <button type="submit" class="btn btn-sm btn-primary" ><i class="fa fa-leaf"></i>{{ __(' Select this plan') }}</button>--}}
{{--                                                    </form>--}}
                                                @endif
                                            </td>
                                            @endif
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade show active" id="vendor-info" role="tabpanel" aria-labelledby="vendor-info-tab">
                        @php
                        if ($vendor->status === 'Active') {
                        $buttonText = 'OFF';
                        } elseif ($vendor->status === 'Inactive') {
                        $buttonText = 'ON';
                        } else {
                        $buttonText = 'OFF';
                        }
                        if ($vendor->id_verified === 1)
                        {$color = 'text-success';
                        $color_l = 'check';
                        }
                        else{
                        $color = 'text-red';
                        $color_l = 'times';
                        }

                        if ($vendor->phone_verified === 1)
                        {$color_phone = 'text-success';
                        $color_phone_l = 'check';
                        }
                        else{
                        $color_phone = 'text-red';
                        $color_phone_l = 'times';

                        }
                        if ($vendor->address_verified === 1)
                        {$color_address = 'text-success';
                        $color_address_l = 'check';
                        }
                        else{
                        $color_address = 'text-red';
                        $color_address_l = 'times';
                        }
                        if ($vendor->certifikate_l === 1)
                        {$color_c = 'text-success';
                        $color_c_l = 'check';
                        }
                        else{
                        $color_c = 'text-red';
                        $color_c_l = 'times';
                        }

                        if ($vendor->property_tax_receipt === 1)
                        {$color_tax = 'text-success';
                        $color_tax_l = 'check';
                        }
                        else{
                        $color_tax = 'text-red';
                        $color_tax_l = 'times';

                        }
                        if ($vendor->irs_ein === 1)
                        {$color_irs_ein = 'text-success';
                        $color_irs_ein_l = 'check';
                        }
                        else{
                        $color_irs_ein = 'text-red';
                        $color_irs_ein_l = 'times';
                        }
                        @endphp
                        <div class="col-sm-4" style="float: right;width: 20%; ">
                            <p style="display: inline;">{{ __('Maintenance mode') }} <span>
                                    <div class="tooltips cursor-pointer neg-transition-scale  {{ languageDirection() == 'ltr' ? 'ms-2' : 'me-2' }}">
                                        <svg width="15" height="15" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M12 6C12 9.31371 9.31371 12 6 12C2.68629 12 0 9.31371 0 6C0 2.68629 2.68629 0 6 0C9.31371 0 12 2.68629 12 6ZM6.66667 10C6.66667 10.3682 6.36819 10.6667 6 10.6667C5.63181 10.6667 5.33333 10.3682 5.33333 10C5.33333 9.63181 5.63181 9.33333 6 9.33333C6.36819 9.33333 6.66667 9.63181 6.66667 10ZM6 1.33333C4.52724 1.33333 3.33333 2.52724 3.33333 4H4.66667C4.66667 3.26362 5.26362 2.66667 6 2.66667H6.06287C6.76453 2.66667 7.33333 3.23547 7.33333 3.93713V4.27924C7.33333 4.62178 7.11414 4.92589 6.78918 5.03421C5.91976 5.32402 5.33333 6.13765 5.33333 7.05409V8.66667H6.66667V7.05409C6.66667 6.71155 6.88586 6.40744 7.21082 6.29912C8.08024 6.00932 8.66667 5.19569 8.66667 4.27924V3.93713C8.66667 2.49909 7.50091 1.33333 6.06287 1.33333H6Z" fill="var(--bs-red)" />
                                        </svg>
                                        <span class="tooltiptexts">{{ __('If maintenance mode is on, the shop will be offline and all listings will be down from the marketplace until maintenance off.') }}</span>
                                    </div>
                                </span></p>
                            <form action="{{ route('update.vendor.status', $vendor->id) }}" method="POST">
                                @csrf
                                @if($vendor->status != 'Pending')
                                <button type="submit" class="btn btn-sm btn-primary">{{ $buttonText }}</button>
                                @endif
                            </form>
                            <div class="form-group" style="margin-top: 20px">

                                    <ul class="list-unstyled lead">
                                        @if($user->roleUser->role_id != 1)
                                            <label>{{ __('Verified') }}</label>
                                        <li class="{{ $color }}">
                                            <i class="fa fa-{{ $color_l }}-circle-o"></i>
                                            {{ __('Id Verified') }}
                                            <i class="fa-regular fa-circle-check"></i>
                                        </li>
                                        <li class="{{ $color_phone}}">
                                            <i class="fa fa-{{ $color_phone_l }}-circle-o"></i>
                                            {{ __('Phone Verified') }}
                                        </li>
                                        <li class="{{ $color_address }}">
                                            <i class="fa fa-{{ $color_address_l }}-circle-o"></i>
                                            {{ __('Address Verified') }}
                                        </li>
                                        <li class="{{ $color_c }}">
                                            <i class="fa fa-{{ $color_c_l }}-circle-o"></i>
                                            {{ __('Сertifiсate  Verified') }}
                                            <i class="fa-regular fa-circle-check"></i>
                                        </li>
                                        <li class="{{ $color_tax}}">
                                            <i class="fa fa-{{ $color_tax_l }}-circle-o"></i>
                                            {{ __('Tax Verified') }}
                                        </li>
                                        <li class="{{ $color_irs_ein }}">
                                            <i class="fa fa-{{ $color_irs_ein_l }}-circle-o"></i>
                                            {{ __('IRS EIN Verified') }}
                                        </li>
                                        @endif
                                            <li style="margin-top: 10px">
                                                <p style="display: block; font-weight: bold;">{{ __('Please add your shipping policy') }}</p>
                                            </li>
                                            <li>
                                            <div class="d-flex mt-2 mt-md-0" style="text-align: right">
                                                <a href="{{route('vendor.policy.edit',['id'=>$policy_shipping->id])}}" class="btn mb-0 btn-outline-primary custom-btn-small" style="display: block;margin-top: 10px;">
                                                    <i class="feather icon-plus"></i>{{ __('Add') }}</a>
                                                <div class="tooltips cursor-pointer neg-transition-scale  {{ languageDirection() == 'ltr' ? 'ms-2' : 'me-2' }}" style="margin-top: 13px">
                                                    <svg width="15" height="15" viewBox="0 0 12 12" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                              d="M12 6C12 9.31371 9.31371 12 6 12C2.68629 12 0 9.31371 0 6C0 2.68629 2.68629 0 6 0C9.31371 0 12 2.68629 12 6ZM6.66667 10C6.66667 10.3682 6.36819 10.6667 6 10.6667C5.63181 10.6667 5.33333 10.3682 5.33333 10C5.33333 9.63181 5.63181 9.33333 6 9.33333C6.36819 9.33333 6.66667 9.63181 6.66667 10ZM6 1.33333C4.52724 1.33333 3.33333 2.52724 3.33333 4H4.66667C4.66667 3.26362 5.26362 2.66667 6 2.66667H6.06287C6.76453 2.66667 7.33333 3.23547 7.33333 3.93713V4.27924C7.33333 4.62178 7.11414 4.92589 6.78918 5.03421C5.91976 5.32402 5.33333 6.13765 5.33333 7.05409V8.66667H6.66667V7.05409C6.66667 6.71155 6.88586 6.40744 7.21082 6.29912C8.08024 6.00932 8.66667 5.19569 8.66667 4.27924V3.93713C8.66667 2.49909 7.50091 1.33333 6.06287 1.33333H6Z"
                                                              fill="var(--bs-red)" />
                                                    </svg>
                                                    <span class="tooltiptexts">{{ __('In accordance with e-commerce rules, every seller is required to specify their delivery policies.') }}</span>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                    <span class="spacer30"></span>
                                </div>
                            </div>

                        <form action='{{ route("vendor.update", ["id" => $vendor->id]) }}' method="post" class="form-horizontal" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-sm-8">
                                    <div class="form-group row">
                                        <label for="address" class="col-sm-3 col-form-label require">{{ __('Business Address') }}</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control inputFieldDesign" name="address" value="{{ !empty(old('address')) ? old('address') : $shop->address }}" placeholder="{{ __('Enter Your :x', ['x' => __('Address')]) }}" required oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="country" class="col-sm-3 col-form-label require">{{ __('Country ') }}</label>
                                        <div class="col-sm-9">
                                            <select class="form-control select2" name="country" id="country">
                                                <option value="">{{ __('Select City') }}</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="state" class="col-sm-3 col-form-label require">{{ __('State') . ' / ' . __('Province') }}</label>
                                        <div class="col-sm-9">
                                            <select class="form-control select2" name="state" id="state">
                                                <option value="">{{ __('Select City') }}</option>
                                            </select>
                                        </div>
                                        @if(!is_null($vendor->plan)&& $vendor->plan->name != 'Individual')
                                            <div class="form-group row">
                                                <label for="tax_n" class="col-sm-3 col-form-label require">{{ __('EIN') . ' / ' . __('TVA'). ' / ' . __('VAT'). ' / ' . __('Tax.N.') }}</label>
                                                <div class="col-sm-9">
                                                    <input type="text" class="form-control inputFieldDesign" name="tax_n" value="{{ !empty(old('tax_n')) ? old('tax_n') : $shop->tax_n }}" placeholder="{{ __('Enter Your :x', ['x' => __('EIN / TVA / VAT / Tax.N.')]) }}" >
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="company_registration_number" class="col-sm-3 col-form-label require">{{ __('Company Registration Number')}}</label>
                                                <div class="col-sm-9">
                                                    <input type="text" class="form-control inputFieldDesign" name="company_registration_number" value="{{ !empty(old('company_registration_number')) ? old('company_registration_number') : $shop->company_registration_number }}" placeholder="{{ __('Enter Your :x', ['x' => __('Company Registration Number')]) }}" >
                                                </div>
                                            </div>
                                        @endif
                                        <div class="form-group row">
                                            <label for="phone" class="col-sm-3 col-form-label require">{{ __('Phone') }}</label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control inputFieldDesign" name="phone" value="{{ !empty(old('phone')) ? old('phone') : $vendor->phone }}" placeholder="{{ __('Phone') }}" required oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="post_code" class="col-sm-3 col-form-label require">{{ __('Postcode') . ' / ' . __('ZIP') }}</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control inputFieldDesign" name="post_code" value="{{ !empty(old('post_code')) ? old('post_code') : $shop->post_code }}" placeholder="{{ __('Enter Your :x', ['x' => __('Postcode')]) }}" required oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')">
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="nameInput" class="col-sm-3 col-form-label require pr-0">{{ __('Business Name') }}</label>
                                        <div class="col-sm-9">
                                            <input type="text" placeholder="{{ __('Name') }}" class="form-control inputFieldDesign" name="name" id="nameInput" required minlength="3" value="{{ !empty(old('name')) ? old('name') : $shop->name }}" oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')" data-min-length="{{ __(':x should contain at least :y characters.', ['x' => __('Name'), 'y' => 3]) }}">
                                        </div>
                                    </div>

                                        <div class="form-group row">
                                            <label for="linkInput" class="col-sm-3 col-form-label require pr-0">{{ __('Link Shop') }}</label>
                                            <div class="col-sm-9">
                                                <input type="text" placeholder="{{ __('Link') }}" class="form-control inputFieldDesign" name="website" id="linkInput" value="{{ !empty(old('website')) ? old('website') : $shop->website }}">
                                            </div>
                                        </div>
                                        @if(!is_null($vendor->plan)&& $vendor->plan->name != env('PLAN_INDIVIDUAL'))
                                            <div class="form-group row">
                                                <label for="tax_n" class="col-sm-3 col-form-label require">{{ __('EIN') . ' / ' . __('TVA'). ' / ' . __('VAT'). ' / ' . __('Tax.N.') }}</label>
                                                <div class="col-sm-9">
                                                    <input type="text" class="form-control inputFieldDesign" name="tax_n" value="{{ !empty(old('tax_n')) ? old('tax_n') : $shop->tax_n }}" placeholder="{{ __('Enter Your :x', ['x' => __('EIN / TVA / VAT / Tax.N.')]) }}" disabled>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="company_registration_number" class="col-sm-3 col-form-label">{{ __('Company Registration Number')}}</label>
                                                <div class="col-sm-9">
                                                    <input type="text" class="form-control inputFieldDesign" name="company_registration_number" value="{{ !empty(old('company_registration_number')) ? old('company_registration_number') : $shop->company_registration_number }}" placeholder="{{ __('Enter Your :x', ['x' => __('Company Registration Number')]) }}" disabled>
                                                </div>
                                            </div>
                                        @endif
                                        <div class="form-group row">
                                            <label for="phone" class="col-sm-3 col-form-label require">{{ __('Phone') }}</label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control inputFieldDesign" name="phone" value="{{ !empty(old('phone')) ? old('phone') : $vendor->phone }}" placeholder="{{ __('Phone') }}" required oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="email" class="col-sm-3 col-form-label require">{{ __('Email') }}</label>
                                            <div class="col-sm-9">
                                                <input type="email" class="form-control inputFieldDesign" name="email" value="{{ !empty(old('email')) ? old('email') : $vendor->email }}" placeholder="{{ __('Email') }}" required oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')" data-type-mismatch="{{ __('Enter a valid :x.', [ 'x' => strtolower(__('Email'))]) }}">
                                            </div>
                                        </div>

                                    {{-- <div class="form-group row">--}}
                                    {{-- <label for="phone" class="col-sm-3 col-form-label">{{ __('Commission') }}(%)</label>--}}
                                    {{-- <div class="col-sm-9">--}}
                                    {{-- <span class="form-control inputFieldDesign">{{ $vendor->sell_commissions }}</span>--}}
                                    {{-- </div>--}}
                                    {{-- </div>--}}

                                    <div class="form-group row">
                                        <label for="Status" class="col-sm-3 col-form-label require">{{ __('Status') }}</label>
                                        <div class="col-sm-9">
                                            <select class="form-control select2" disabled name="status">
                                                <option value="Pending" {{ old('status', $vendor->status) == 'Pending' ? 'selected' : ''}}>{{ __('Pending') }}</option>
                                                <option value="Active" {{ old('status', $vendor->status) == 'Active' ? 'selected' : ''}}>{{ __('Active') }}</option>
                                                <option value="Inactive" {{ old('status', $vendor->status) == 'Inactive' ? 'selected' : ''}}>{{ __('Inactive') }}</option>
                                            </select>
                                        </div>
                                    </div>
                                    <input type="hidden" name="status" value="{{ $vendor->status }}">
                                    <div class="form-group row">
                                        <label class="col-sm-3 control-label">{{ __('Description') }}</label>
                                        <div class="col-sm-9">
                                            <textarea class="form-control" name="description" id="v-description">{{ $vendor->description }}</textarea>
                                        </div>
                                    </div>

                                    <div class="form-group row preview-parent">
                                        <label class="col-sm-3 control-label">{{ __('Logo') }}</label>
                                        <div class="col-sm-9">
                                            <div class="custom-file media-manager-img position-relative" data-val="single" data-returntype="ids" id="image-status">
                                                <input class="custom-file-input is-image form-control" name="vendor_logo" value="{{ $vendor->vendor_logo }}">

                                                <label class="custom-file-label overflow_hidden" for="validatedCustomFile">{{ __('Upload Logo') }}</label>
                                            </div>

                                            <div class="preview-image" id="#">
                                                <!-- img will be shown here -->
                                                <div class="d-flex flex-wrap mt-2">
                                                    <div class="position-relative border boder-1 p-1 mr-2 rounded mt-2">
                                                        <img class="upl-img p-1 neg-transition-scale" src="{{ optional($vendor->logo)->fileUrl() ?? $vendor->fileUrl() }}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-sm-3 control-label"></label>
                                        <div class="col-sm-9" id='note_txt_1'>
                                            <div class="d-flex">
                                                <span class="badge badge-danger h-100 mt-1">{{ __('Note') }}!</span>
                                                <ul>
                                                    <li>{{__('Allowed File Extensions: jpg, png, gif, bmp and Maximum File Size :x MB',['x' => preference('file_size')]) }}</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row conditional preview-parent">
                                        <label class="col-sm-3 control-label">{{ __('Cover Photo') }}</label>
                                        <div class="col-sm-9">
                                            <div class="custom-file media-manager-img position-relative" data-val="single" data-returntype="ids" id="image-status">
                                                <input class="custom-file-input is-image form-control" name="cover_photo">

                                                <label class="custom-file-label overflow_hidden" for="validatedCustomFile">{{ __('Upload Logo') }}</label>
                                            </div>
                                            <div class="preview-image" id="#">
                                                <!-- img will be shown here -->
                                                <div class="d-flex flex-wrap mt-2">
                                                    <div class="position-relative border boder-1 p-1 mr-2 rounded mt-2">
                                                        <img class="upl-img p-1 neg-transition-scale" src="{{ optional($vendor->cover)->fileUrl() ?? $vendor->fileUrl() }}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-sm-3 control-label"></label>
                                        <div class="col-sm-9" id='note_txt_1'>
                                            <div class="d-flex">
                                                <span class="badge badge-danger h-100 mt-1">{{ __('Note') }}!</span>
                                                <ul>
                                                    <li>{{ __('Allowed File Extensions: jpg, png, gif, bmp and Maximum File Size :x MB',['x' => preference('file_size')]) }}</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="col-sm-10 px-0 m-l-5">
                                <a href="{{ route('vendor-dashboard') }}" class="btn custom-btn-cancel all-cancel-btn">{{ __('Cancel') }}</a>
                                <button class="btn custom-btn-submit" type="submit">{{ __('Update') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@include('mediamanager::image.modal_image')
@endsection

@section('js')
<script type="text/javascript">
    "use strict";
    var user_id = '{{ $user->id }}';
</script>
<script>
    'use strict';
    var uppercase = "{!! $uppercase !!}";
    var lowercase = "{!! $lowercase !!}";
    var number = "{!! $number !!}";
    var symbol = "{!! $symbol !!}";
    var length = "{!! $length !!}";
    var oldCountry = "{!! $country !!}";
    var oldState = "{!! $state !!}";
    var oldCity = "{!! $city !!}";
</script>
<script>
    var nameInput = document.getElementById('nameInput');
    var linkInput = document.getElementById('linkInput');

    nameInput.addEventListener('input', function() {
        var businessName = nameInput.value;
        var generatedLink = generateLinkFromName(businessName);

        linkInput.value = generatedLink;
    });

    function generateLinkFromName(name) {
        var baseUrl = "{{ env('APP_URL_VENDOR_SHOP') }}";
        var sanitizedName = name.toLowerCase().replace(/\s+/g, '-');
        return baseUrl + sanitizedName;
    }
</script>
<script src="{{ asset('dist/plugins/lightbox/js/lightbox.min.js') }}"></script>
<script src="{{ asset('datta-able/plugins/select2/js/select2.full.min.js') }}"></script>
<script src="{{ asset('dist/js/custom/user.min.js') }}"></script>
<script src="{{ asset('dist/js/custom/validation.min.js') }}"></script>
<script src="{{ asset('datta-able/plugins/select2/js/select2.full.min.js') }}"></script>
<script src="{{ asset('/dist/js/custom/site/seller.min.js') }}"></script>
<script src="{{ asset('Modules/Refund/Resources/assets/js/refund.min.js') }}"></script>
@endsection