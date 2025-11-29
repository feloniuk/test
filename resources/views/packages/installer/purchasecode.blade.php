@extends('packages.installer.layout')

@section('content')
    <div class="card">
        <div class="card-content black-text">
            <div class="center-align">
                <p class="card-title">{{ __("Verify Coolorca Purchase Code") }}</p>
                <hr>
            </div>
            @if(isset($responseError))
                <div class="center-align red-text">
                    {{ $responseError }}
                </div>
            @endif
            <form class="form-horizontal" action="{{ url('install/verify-coolorca-purchase-code?bypass=' . $bypass) }}" method="post">
                {{ csrf_field() }}
                <div class="input-field">
                    <input type="text" id="username" class="form-control" id="coolorcaUsername" name="coolorcaUsername" value="{{ old('coolorcaUsername') }}">
                    <label for="username">
                        {{ __("Coolorca username") }}
                    </label>
                    @if (isset($errors) && $errors->has('coolorcaUsername'))
                        <small class="red-text text-lighten-2">{{$errors->first('coolorcaUsername')}}</small>
                    @endif
                </div>

                <div class="input-field">
                    <input type="text" id="coolorcapurchasecode" class="form-control" id="coolorcapurchasecode" name="coolorcapurchasecode" value="{{ old('coolorcapurchasecode') }}">
                    <label for="coolorcapurchasecode">
                        {{ env('APP_NAME', '') }} {{ __("purchase code") }}
                    </label>
                    @if (isset($errors) && $errors->has('coolorcapurchasecode'))
                        <small class="red-text text-lighten-2">{{$errors->first('coolorcapurchasecode')}}</small>
                    @endif
                </div>

                <div class="card-action">
                    <div class="row">
                        <div class="left">
                            <a class="btn waves-effect blue waves-light" href="{{ url('install/permissions') }}">
                                {{ __("BACK") }}
                                <i class="material-icons left">arrow_back</i>
                            </a>
                        </div>
                        <div class="right">
                            <button type="submit" class="btn waves-effect blue waves-light">
                                {{ __("VERIFY PURCHASE CODE") }}
                                <i class="material-icons right">send</i>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
