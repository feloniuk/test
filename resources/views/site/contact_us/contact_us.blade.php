
@extends('.site.layouts.app')
@section('page_title', __('Vendor Resigtration'))
@section('css')
    <link rel="stylesheet" href="{{ asset('datta-able/plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/seller-plan.css') }}">
    <link rel="stylesheet" href="{{ asset('css/seller-modal.css') }}">
    <link rel="stylesheet" href="{{ asset('css/contact_us.css') }}">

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
    @php

        if(isset($_POST['submit'])){
            $name = $_POST['name'];
            $email = $_POST['email'];
            $msg = $_POST['msg'];

            echo '<script>
                        document.getElementById("myModal").style.display = "block";
                    </script>';
        }
    @endphp
<div class="container">
<div class="row">
    <div class="col-md-8">
        <div class="container">
            <div class="row justify-content-center">

                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">{{trans('theme.contact_us.contact_form')}}</div>

                        <div class="card-body">
                            @if (session('success'))
                                <div class="alert alert-success" role="alert">
                                    {{ session('sent!')}}
                                </div>
                            @endif

                            <form method="POST" action="{{ route('emails.store') }}">
                                @csrf
                                <div class="form-group row">
                                    <label for="name" class="col-md-4 col-form-label text-md-right">{{trans('theme.contact_us.name')}}</label>

                                    <div class="col-md-6">
                                        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" placeholder="{{trans('theme.placeholder.name')}}" value="{{ old('name') }}" required autofocus>

                                        @error('name')
                                        <span class="invalid-feedback" role="alert">
{{--                                    <strong>{{ $msg }}</strong>--}}
                                </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="email" class="col-md-4 col-form-label text-md-right">{{trans('theme.contact_us.email')}}</label>

                                    <div class="col-md-6">
                                        <input id="email" type="text" class="form-control @error('email') is-invalid @enderror" name="email" placeholder="{{trans('theme.placeholder.email')}}" value="{{ old('email') }}" required autofocus>

                                        @error('email')
                                        <span class="invalid-feedback" role="alert">
{{--                                    <strong>{{ $msg }}</strong>--}}
                                </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="subject" class="col-md-4 col-form-label text-md-right">{{trans('theme.contact_us.purpose')}}</label>

                                    <div class="col-md-6">
                                        <input id="subject" type="text" class="form-control @error('subject') is-invalid @enderror" name="subject" placeholder="{{trans('theme.placeholder.purpose')}}" value="{{ old('subject') }}"  required autofocus>

                                        @error('subject')
                                        <span class="invalid-feedback" role="alert">
{{--                                    <strong>{{ $msg }}</strong>--}}
                                </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="message" class="col-md-4 col-form-label text-md-right">{{trans('theme.contact_us.message')}}</label>

                                    <div class="col-md-6">
                                        <textarea id="msg" class="form-control @error('msg') is-invalid @enderror" name="msg" placeholder="{{trans('theme.placeholder.message')}}" required>{{ old('msg') }}</textarea>

                                        @error('msg')
                                        <span class="invalid-feedback" role="alert">
{{--                                    <strong>{{ $msg }}</strong>--}}
                                </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-group row mb-0">
                                    <div class="col-md-6 offset-md-4">
                                        @if (Auth::check())
                                            <button type="submit" class="btn btn-primary">
                                                {{trans('theme.contact_us.send_email')}}
                                            </button>
                                        @else
                                            <p>Please login to send email</p>
                                        @endcan
                                    </div>
                                </div>
                            </form>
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
@endsection


