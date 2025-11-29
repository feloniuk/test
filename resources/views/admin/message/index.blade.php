@extends('admin.layouts.app')
@section('css')
    <link rel="stylesheet" href="{{ asset('dist/css/user-list.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/message.css') }}">
@endsection
@section('page_title', __('Users'))
@section('content')
    <div class="container">
        <div class="row">
            <div class="">
                @include('admin.message.left_nav')
            </div>
            <div class="">
                <div class="card" style="overflow: auto">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3>Received Emails</h3>
                        <a href="{{ route('email.create') }}" class="btn btn-success">Create Email User</a>
                    </div>

                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <table class="table">
                            <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Purpose</th>
                                <th>Message</th>
                                <th>Status</th>
                                <th>Received at</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($emails as $email)
                                <tr>
                                    @if($email->status != 4)
                                    <td>{{ $email->name }}</td>
                                    <td>{{ $email->email }}</td>
                                    <td>{{ $email->subject}}</td>
                                    <td>{{ trimWords($email->msg, 15) }}</td>
                                    <td>
                                        <span>
                                            @if($email->status == 1)
                                                <span class="label label-primary">New</span>
                                            @endif
                                        </span>
                                        <span>
                                            @if($email->status == 3)
                                                <span class="label label-primary">Read</span>
                                            @endif
                                        </span>

                                    </td>
                                    <td>{{ $email->created_at }}</td>
                                    <td>
                                        <form action="{{ route('emails.destroy', $email->id) }}" method="POST">
                                            <a href="{{ route('emails.show', $email->id) }}"
                                               class="btn btn-xs btn-outline-success"><i
                                                    class="far fa-envelope"></i></a>
                                            <a href="{{ route('emails.edit', $email->id) }}"
                                               class="btn btn-xs btn-outline-dark"><i class="feather icon-edit"></i></a>
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-xs btn-outline-danger"><i
                                                    class="feather icon-trash-2"></i></button>
                                        </form>
                                    </td>
                                    @endif

                                </tr>

                            @endforeach
                            </tbody>
                        </table>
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
