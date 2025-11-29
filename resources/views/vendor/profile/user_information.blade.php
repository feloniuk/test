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
                <h5><a href="{{ url('vendor/profile') }}">{{ __('Profile') }}</a> >> {{ $user->name }} >> {{ __('User Information') }}</h5>
            </div>

            <div class="card-body px-4" id="no_shadow_on_card">
                @if($user->roleUser->role_id != 1)
                    @if($id != 1 && $phone != 1 && $address != 1 && $certifikate != 1 && $tax_r != 1 && $ein != 1)
                        <p style="color: #9a4644; background-color: #f8d7da">{!! __('Once your account is verified, you cannot change your details.') !!}</p>
                    @endif
                @endif
                <div class="col-sm-12 m-t-20 form-tabs">
                    <ul class="nav nav-tabs " id="myTab" role="tablist">
                        <li class="nav-item" id="kk">
                            <a class="nav-link active text-uppercase fragment-url font-bold" id="user-info-tab" data-bs-toggle="tab" href="#user-info" role="tab" aria-controls="user-info" aria-selected="true">{{ __(':x Information',['x' => __('User')]) }}</a>
                        </li>
                    </ul>
                    <div class="col-sm-12 tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="user-info" role="tabpanel" aria-labelledby="user-info-tab">
                            <form action='{{ route("user.update", ["id" => Auth::user()->id]) }}' method="post" class="form-horizontal" id="userEdit" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-sm-8">
                                        <div class="form-group row">
                                            <label for="first_name" class="col-sm-2 col-form-label require pr-0">
                                                {{ __('Name') }}
                                            </label>
                                            <div class="col-sm-10">
                                                <input type="text" placeholder="{{ __('Name') }}" class="form-control inputFieldDesign" id="name" name="name" required minlength="3" value="{{ !empty(old('name')) ? old('name') : $user->name }}" oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')" data-min-length="{{ __(':x should contain at least :y characters.', ['x' => __('Name'), 'y' => 3]) }}">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            {{--                                            <label for="email" class="col-sm-2 col-form-label require">{{ __('Email') }}</label>--}}
                                            <div class="col-sm-10">
                                                <input type="hidden"  id="email" name="email" value="{{$user->email}}" placeholder="{{ __('Email') }}" data-type-mismatch="{{ __('Enter a valid :x.', [ 'x' => strtolower(__('Email'))]) }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="first_name" class="col-sm-2 col-form-label require pr-0">
                                                {{ __('Address') }}
                                            </label>
                                            <div class="col-sm-10">
                                                <input type="text" placeholder="{{ __('Address') }}" class="form-control inputFieldDesign" id="address" name="address" required minlength="3" value="{{ !empty(old('address')) ? old('address') : $user->address }}" oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')" data-min-length="{{ __(':x should contain at least :y characters.', ['x' => __('Address'), 'y' => 3]) }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="country" class="col-sm-2 col-form-label require pr-0">{{ __('Country ') }}</label>
                                            <div class="col-sm-10">
                                                <select class="form-control select2"  name="country" id="country">
                                                    <option value="">{{ __('Select City') }}</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="state" class="col-sm-2 col-form-label require pr-0">{{ __('State') . ' / ' . __('Province') }}</label>
                                            <div class="col-sm-10">
                                                <select class="form-control select2"  name="state" id="state">
                                                    <option value="">{{ __('Select City') }}</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="city" class="col-sm-2 col-form-label require pr-0">{{ __('City ') }}</label>
                                            <div class="col-sm-10">
                                                <select class="form-control select2"  name="city" id="city">
                                                    <option value="">{{ __('Select City') }}</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="post_code" class="col-sm-2 col-form-label require pr-0">{{ __('Postcode') . ' / ' . __('ZIP') }}</label>
                                            <div class="col-sm-10">
                                                <input type="text" class="form-control inputFieldDesign" name="post_code" value="{{ !empty(old('post_code')) ? old('post_code') : $user->post_code }}" placeholder="{{ __('Enter Your :x', ['x' => __('Postcode')]) }}" required oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="Date" class="col-sm-2 col-form-label require pr-0">
                                                {{ __('Date of Birth') }}</label>
                                            <div class="col-sm-10">
                                                <input
                                                    class="form-control inputFieldDesign"
                                                    type="date" name="birthday"  onkeydown="return false"
                                                    value="{{ $user->birthday }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="role_id" class="col-sm-2 control-label">{{ __('Role') }}</label>
                                            <div class="col-sm-10">
                                                <select class="form-control select2" disabled name="role_ids[]" id="role_id">
                                                    @foreach ($roles as $key => $role)
                                                        <option value="{{ $role->id }}" {{ in_array($role->id, $roleIds) ? 'selected' : '' }}>
                                                            @if($user->role()->slug == 'vendor-admin')
                                                                {{ __('Vendor ' . $vendor->plan->name) }}
                                                            @else
                                                                {{ $user->role()->name }}
                                                            @endif
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="Status" class="col-sm-2 col-form-label require">{{ __('Status') }}</label>
                                            <div class="col-sm-10">
                                                <select class="form-control select2" disabled name="status" id="status">
                                                    <option value="Pending" {{ old('status', $user->status) == 'Pending' ? 'selected' : ''}}>{{ __('Pending') }}</option>
                                                    <option value="Active" {{ old('status', $user->status) == 'Active' ? 'selected' : ''}}>{{ __('Active') }}</option>
                                                    <option value="Inactive" {{ old('status', $user->status) == 'Inactive' ? 'selected' : ''}}>{{ __('Inactive') }}</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="Gender" class="col-sm-2 col-form-label require">{{ __('Gender') }}</label>
                                            <div class="col-sm-10">
                                                <select class="form-control select2"  name="gender" >
                                                    <option value="Male" {{ old('gender', $user->gender) == 'Male' ? 'selected' : ''}}>{{ __('Male') }}</option>
                                                    <option value="Female" {{ old('gender', $user->gender) == 'Female' ? 'selected' : ''}}>{{ __('Female') }}</option>
                                                    <option value="Transgender" {{ old('gender', $user->gender) == 'Transgender' ? 'selected' : ''}}>{{ __('Transgender') }}</option>
                                                    <option value="Genderqueer" {{ old('gender', $user->gender) == 'Genderqueer' ? 'selected' : ''}}>{{ __('Genderqueer') }}</option>
                                                    <option value="Genderfluid" {{ old('gender', $user->gender) == 'Genderfluid' ? 'selected' : ''}}>{{ __('Genderfluid') }}</option>
                                                    <option value="Agender" {{ old('gender', $user->gender) == 'Agender' ? 'selected' : ''}}>{{ __('Agender') }}</option>
                                                    <option value="Bigender" {{ old('gender', $user->gender) == 'Bigender' ? 'selected' : ''}}>{{ __('Bigender') }}</option>
                                                    <option value="Two-Spirit" {{ old('gender', $user->gender) == 'Two-Spirit' ? 'selected' : ''}}>{{ __('Two-Spirit') }}</option>
                                                    <option value="Demigender" {{ old('gender', $user->gender) == 'Demigender' ? 'selected' : ''}}>{{ __('Demigender') }}</option>
                                                    <option value="Other/Prefer Not to Say" {{ old('gender', $user->gender) == 'Other/Prefer Not to Say' ? 'selected' : ''}}>{{ __('Other/Prefer Not to Say') }}</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="designation"
                                                   class="col-sm-2 col-form-label pr-0">{{ __('Designation') }}
                                            </label>
                                            <div class="col-sm-10">
                                                <input type="text" placeholder="{{ __('Designation') }}"
                                                       class="form-control inputFieldDesign" id="designation" name="designation"
                                                       value="{{ $user->designation }}">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="description"
                                                   class="col-sm-2 col-form-label pr-0">{{ __('Description') }}
                                            </label>
                                            <div class="col-sm-10 editor">
                                                <textarea class="form-control" name="description" id="description">{{ $user->description }}</textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="facebook"
                                                   class="col-sm-2 col-form-label pr-0">{{ __('facebook') }}
                                            </label>
                                            <div class="col-sm-10">
                                                <input type="url" placeholder="https://www.facebook.com"
                                                       class="form-control inputFieldDesign" id="facebook" name="facebook"
                                                       value="{{ $user->facebook }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="twitter" class="col-sm-2 col-form-label pr-0">{{ __('twitter') }}
                                            </label>
                                            <div class="col-sm-10">
                                                <input type="url" placeholder="https://www.twitter.com"
                                                       class="form-control inputFieldDesign" id="twitter" name="twitter"
                                                       value="{{ $user->twitter }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="instagram"
                                                   class="col-sm-2 col-form-label pr-0">{{ __('Instagram') }}
                                            </label>
                                            <div class="col-sm-10">
                                                <input type="url" placeholder="https://www.instagram.com"
                                                       class="form-control inputFieldDesign" id="instagram" name="instagram"
                                                       value="{{ $user->instagram }}">
                                            </div>
                                        </div>

                                        <div class="form-group row conditional preview-parent">
                                            <label class="col-sm-2 control-label">{{ __('Picture') }}</label>
                                            <div class="col-sm-10">
                                                <div class="custom-file position-relative media-manager-img" data-val="single" data-returntype="ids" id="image-status" data-type="{{ implode(',', getFileExtensions(2)) }}">
                                                    <input class="custom-file-input is-image form-control">
                                                    <label class="custom-file-label overflow_hidden"
                                                           for="validatedCustomFile">{{ __('Upload Image') }}</label>
                                                </div>
                                                <div class="preview-image" id="#">
                                                    <!-- img will be shown here -->
                                                    <div class="d-flex flex-wrap mt-2">
                                                        <div class="position-relative border boder-1 p-1 mr-2 rounded mt-2">
                                                            <img class="upl-img p-1 neg-transition-scale"
                                                                 src="{{ $user->fileUrl() }}">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row" id="divNote">
                                            <label class="col-sm-2 control-label"></label>
                                            <div class="col-sm-10" id='note_txt_1'>
                                                <span class="badge badge-danger">{{ __('Note') }}!</span> {{ __('Allowed File Extensions: jpg, png, gif, bmp') }}
                                            </div>
                                            <div class="col-md-9" id='note_txt_2'>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-10 px-0 m-l-5">
                                    <a href="{{ route('vendor.profile') }}" class="btn custom-btn-cancel all-cancel-btn">{{ __('Cancel') }}</a>
                                    <button class="btn custom-btn-submit" type="submit" id="btnSubmit">{{ __('Update') }}</button>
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

        nameInput.addEventListener('input', function () {
            var businessName = nameInput.value;
            var generatedLink = generateLinkFromName(businessName);

            linkInput.value = generatedLink;
        });

        function generateLinkFromName(name) {
            var baseUrl = "{{ env('APP_URL_VENDOR_SHOP') }}"  ;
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
