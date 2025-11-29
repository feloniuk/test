@extends('vendor.layouts.app')
@section('page_title', __('Create Manager'))

@section('content')
    <!-- Main content -->
    <div class="col-sm-12 list-container" id="user-list-container">
        <div class="card">
            <div class="card-header d-md-flex justify-content-between align-items-center">
                <h5><a href="{{route('vendor.user.list')}}">Personnel</a>>>Create</h5>
            </div>
            <div class="card-body p-0 need-batch-operation">
                <div>
                <div>
                <div class="row form-tabs">
                    <form action="{{route('vendor.users.create')}}" method="post" id="userAdd">
                        @csrf
                        <input type="hidden" name="agree" value="1">
                        <div class="col-sm-12 tab-content form-edit-con" id="myTabContent">
                            <div class="tab-pane fade show active form-con" id="home" role="tabpanel"
                                aria-labelledby="home-tab">
                                <div class="row">
                                    <div class="col-sm-9">
                                        <div class="form-group row">
                                            <label for="name" class="control-label require {{ languageDirection() == 'ltr' ? 'ps-3' : 'pe-3' }}">{{ __('Name') }}
                                            </label>
                                            <div class="col-sm-12">
                                                <input type="text" placeholder="{{ __('Name') }}"
                                                    class="form-control form-width inputFieldDesign"
                                                    name="name" required minlength="3" value="{{ old('name') }}"
                                                    oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')"
                                                    data-min-length="{{ __(':x should contain at least :y characters.', ['x' => __('title'), 'y' => 3]) }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="name" class="control-label require {{ languageDirection() == 'ltr' ? 'ps-3' : 'pe-3' }}">{{ __('Email') }}
                                            </label>
                                            <div class="col-sm-12">
                                                <input type="email" placeholder="{{ __('Email') }}"
                                                    class="form-control form-width inputFieldDesign"
                                                    name="email" required minlength="3" value="{{ old('email') }}"
                                                    oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')"
                                                    data-min-length="{{ __(':x should contain at least :y characters.', ['x' => __('title'), 'y' => 3]) }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="password" class="control-label require {{ languageDirection() == 'ltr' ? 'ps-3' : 'pe-3' }}">{{ __('Password') }}
                                            </label>
                                            <div class="col-sm-12">
                                                <input type="password" placeholder="{{ __('Password') }}"
                                                    class="form-control form-width inputFieldDesign"
                                                    name="password" required minlength="3" value="{{ old('password]') }}"
                                                    oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')"
                                                    data-min-length="{{ __(':x should contain at least :y characters.', ['x' => __('title'), 'y' => 3]) }}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="password" class="control-label require {{ languageDirection() == 'ltr' ? 'ps-3' : 'pe-3' }}">{{ __('Password') }}
                                            </label>
                                            <div class="col-sm-12">
                                                <input type="password" placeholder="{{ __('Password') }}"
                                                    class="form-control form-width inputFieldDesign"
                                                    name="password_confirmation" required minlength="3" value="{{ old('password_confirmation]') }}"
                                                    oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')"
                                                    data-min-length="{{ __(':x should contain at least :y characters.', ['x' => __('title'), 'y' => 3]) }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex btn-align mt-3">
                                <a href="{{ route('vendor.user.list') }}"
                                    class="btn custom-btn-cancel all-cancel-btn">{{ __('Cancel') }}</a>
                                <button class="btn custom-btn-submit" type="submit" id="btnSubmit"><i
                                        class="comment_spinner spinner fa fa-spinner fa-spin custom-btn-small display_none"></i><span
                                        id="spinnerText">{{ __('Create') }}</span></button>
                            </div>
                        </div>
                        <!-- Modal -->
                    </form>
                </div>
            </div>
                </div>
            </div>
        </div>
    </div>
@endsection
