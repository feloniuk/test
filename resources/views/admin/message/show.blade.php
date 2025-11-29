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
                        <h3>Email Details</h3>
                    </div>
                    <div class="card-body">
                        <table class="table">
                            <tbody>
                            <tr>
                                <td><strong>Name:</strong></td>
                                <td>{{ $email->name }}</td>
                            </tr>
                            <tr>
                                <td><strong>From:</strong></td>
                                <td>{{ $email->email }}</td>
                            </tr>
{{--                            <tr>--}}
{{--                                <td><strong>To:</strong></td>--}}
{{--                                <td>{{ $email->to }}</td>--}}
{{--                            </tr>--}}
                            <tr>
                                <td><strong>Purpose:</strong></td>
                                <td>{{ $email->subject }}</td>
                            </tr>
                            <tr>
                                <td><strong>Message:</strong></td>
                                <td>{{ $email->msg }}</td>
                            </tr>
                            <tr>
                                <td><strong>Received at:</strong></td>
                                <td>{{ $email->created_at }}</td>
                            </tr>
                            </tbody>
                        </table>
                        <a href="{{ route('emails.index') }}" class="btn btn-secondary">Back</a>
                        <a href="{{ route('emails.edit', $email->id) }}" class="btn btn-secondary">Reply</a>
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
