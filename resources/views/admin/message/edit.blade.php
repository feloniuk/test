@extends('admin.layouts.app')
@section('css')
    <link rel="stylesheet" href="{{ asset('dist/css/user-list.min.css') }}">
@endsection
@section('page_title', __('Users'))
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3>Reply Email</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('message.store') }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label for="email">
                                <u>User:</u>
                                </label>
                                <span>
                                    <u>{{ $email->email }}</u>
                                </span>
                            </div>
                            <div class="form-group">
                                <label for="email">Purpose:</label>
                                <span>
                                    {{ $email->subject }}
                                </span>
                            </div>
                            <div class="form-group">
                                <label for="email">Message:</label>
                                <span>
                                    {{ $email->msg }}
                                </span>
                            </div>
                            <hr>
                            <input type="hidden" class="form-control" id="email" name="email" value="{{ $email->email }}" required>
                            <div class="form-group">
                                <label for="subject">Purpose:</label>
                                <input type="text" class="form-control" id="subject" name="subject"
                                       value="" required>
                            </div>
                            <div class="form-group">
                                <label for="message">Message:</label>
                                <textarea class="form-control" id="msg" name="msg" rows="5"
                                          required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Send</button>
                            <a href="{{ route('emails.index') }}" class="btn btn-secondary">Cancel</a>
                        </form>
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
