@extends('admin.layouts.app')
@section('css')
    <link rel="stylesheet" href="{{ asset('dist/css/user-list.min.css') }}">
@endsection
@section('page_title', __('Users'))
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-11">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h4>{{trans('theme.contact_us.contact_form')}}</h4>
                                    <a href="{{ route('message.vendors') }}" class="btn btn-success">Send Email All Vendor</a>
                                </div>

                                <div class="card-body">
                                    @if (session('success'))
                                        <div class="alert alert-success" role="alert">
                                            {{ session('sent!')}}
                                        </div>
                                    @endif

                                    <form method="POST" action="{{ route('message.vendor.create') }}">
                                        @csrf

                                        {{--                                        <div class="form-group row">--}}
                                        {{--                                            <label for="name"--}}
                                        {{--                                                   class="col-md-4 col-form-label text-md-right">{{trans('theme.contact_us.name')}}</label>--}}

                                        {{--                                            <div class="col-md-6">--}}
                                        {{--                                                <input id="name" type="text"--}}
                                        {{--                                                       class="form-control @error('name') is-invalid @enderror"--}}
                                        {{--                                                       name="name" placeholder="{{trans('theme.placeholder.name')}}"--}}
                                        {{--                                                       value="{{ old('name') }}" required autofocus>--}}

                                        {{--                                                @error('name')--}}
                                        {{--                                                <span class="invalid-feedback" role="alert">--}}
                                        {{--                                    <strong>{{ $message }}</strong>--}}
                                        {{--                                </span>--}}
                                        {{--                                                @enderror--}}
                                        {{--                                            </div>--}}
                                        {{--                                        </div>--}}

                                        <div class="form-group row">
                                            <label for="email"
                                                   class="col-md-4 col-form-label text-md-right">{{trans('theme.contact_us.email')}}</label>
                                            @php
                                                $email_configs = \App\Models\Vendor::all();
                                            @endphp

                                            <div class="col-md-6">
                                                <select id="email"
                                                        class="form-select @error('email') is-invalid @enderror"
                                                        name="email" aria-label="Default select example">
                                                    <option selected>Open this email</option>
                                                    @foreach($email_configs as $email_config)
                                                        <option value="{{ $email_config->email }}"
                                                                @if($email_config->email == old('email')) selected @endif >{{ $email_config->email}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="subject"
                                                   class="col-md-4 col-form-label text-md-right">{{trans('theme.contact_us.purpose')}}</label>

                                            <div class="col-md-6">
                                                <input id="subject" type="text"
                                                       class="form-control @error('subject') is-invalid @enderror"
                                                       name="subject"
                                                       placeholder="{{trans('theme.placeholder.purpose')}}"
                                                       value="{{ old('subject') }}" required autofocus>

                                                @error('subject')
                                                <span class="invalid-feedback" role="alert">
{{--                                    <strong>{{ $message }}</strong>--}}
                                </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="message"
                                                   class="col-md-4 col-form-label text-md-right">{{trans('theme.contact_us.message')}}</label>

                                            <div class="col-md-6">
                                                <textarea id="msg"
                                                          class="form-control @error('msg') is-invalid @enderror"
                                                          name="msg"
                                                          placeholder="{{trans('theme.placeholder.message')}}"
                                                          required>{{ old('msg') }}</textarea>

                                                @error('msg')
                                                <span class="invalid-feedback" role="alert">
{{--                                    <strong>{{ $msg }}</strong>--}}
                                </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="form-group row mb-0">
                                            <div class="col-md-6 offset-md-4">
                                                <button type="submit" class="btn btn-primary">
                                                    {{trans('theme.contact_us.send_email')}}
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                    <a href="{{ route('emails.index') }}" class="btn btn-secondary">Back</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script type="text/javascript">
        'use strict';
        var pdf = "{{ in_array('App\Http\Controllers\UserController@pdf', $prms ?? [] ) ? '1' : '0' }}";
        var csv = "{{ in_array('App\Http\Controllers\UserController@csv', $prms ?? [] ) ? '1' : '0' }}";
    </script>

    <script src="{{ asset('dist/js/custom/permission.min.js') }}"></script>
    <script src="{{ asset('dist/js/custom/user.min.js') }}"></script>
@endsection
