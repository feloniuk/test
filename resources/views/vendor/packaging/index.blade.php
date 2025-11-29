@extends('vendor.layouts.app')

@section('page_title', __('Gift Wrapping'))

@section('content')
    <div class="col-sm-12 list-container" id="export-container">
        <div class="card">
            <div class="card-header d-md-flex justify-content-between align-items-center">
                <h5>{{ __('Gift Wrapping') }}</h5>
                <div class="mt-md-0 mt-2">
                    <a href="{{ route('vendor.packaging.create') }}" class="btn btn-outline-primary custom-btn-small mb-0">
                        <span class="fa fa-plus"> &nbsp;</span>{{ __('Gift Wrapping') }}
                    </a>
                </div>
            </div>


            <div class="card-body p-0">
                <div class="card-block px-2">
                    <div class="col-sm-12">
                        <table class="table">
                            <thead>
                            <tr>
                                <th scope="col">Gift Wrapping</th>
                                <th scope="col">Name</th>
                                <th scope="col">Price</th>
                                <th scope="col">Width</th>
                                <th scope="col">Height</th>
                                <th scope="col">Depth</th>
                                <th scope="col">Status</th>
                                <th scope="col">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($packagings as $packaging)
                                <tr>

                                    <td>
                                        <img class="w-full h-full object-cover"
                                             src="{{ $packaging->image }}" style="width: 100px; height: 75px; border-radius: 10px;">
                                    </td>
                                    <td>{{$packaging->name}}</td>
                                    <td>${{number_format($packaging->price, 1) }}</td>
                                    <td>{{number_format($packaging->width, 1)}}cm</td>
                                    <td>{{number_format($packaging->height, 1)}}cm</td>
                                    <td>{{number_format($packaging->depth, 1)}}cm</td>
                                    <td>{{$packaging->status}}</td>
                                    <td>
                                        <form action="{{ route('vendor.packaging.delete', $packaging->id) }}" method="POST">
                                            <a title="Edit" href="{{route('vendor.packaging.edit',['id'=>$packaging->id])}}" target="_blank"
                                               class="btn btn-xs btn-outline-dark"><i class="feather icon-edit"></i></a>
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-xs btn-outline-danger">
                                                <i class="feather icon-trash-2"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                        {{ $packagings->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="{{ asset('dist/js/custom/export.min.js') }}"></script>
@endsection
