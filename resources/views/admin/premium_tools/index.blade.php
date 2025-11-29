@extends('admin.layouts.app')
@section('page_title', __('Premium Tools'))
@section('css')
    <link rel="stylesheet" href="{{ asset('Modules/Blog/Resources/assets/css/blog.min.css') }}">
@endsection
@section('content')

    <div class="col-sm-12 list-container" id="blog-list-container">
        <div class="card">
            <div class="card-header d-md-flex justify-content-between align-items-center">
                <h5><a href="{{ route('admin.premium.tools') }}">{{ __('Premium Tools') }}</a></h5>
                <div class="d-flex mt-2 mt-md-0">
                    <a href="{{ route('admin.premium.tools.create') }}" class="btn mb-0 btn-outline-primary custom-btn-small"><span class="fa fa-plus"> &nbsp;</span>{{ __('Add Premium Tools') }}</a>
                </div>
            </div>
            <div class="card-body px-4 blog-table need-batch-operation"
                 data-namespace="\Modules\Blog\Http\Models\Blog" data-column="id">
                <div class="card-block pt-2 px-0">
                    <div class="col-sm-12">
                        <table class="table">
                            <thead>
                            <tr>
                                <th scope="col">Name</th>
                                <th scope="col">Description</th>
                                <th scope="col">Price</th>
                                <th scope="col">Stock Limit</th>
                                <th scope="col">Status</th>
                                <th scope="col">action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($premium_tools as $premium_tool)
                                <tr>

                                    <td>{{$premium_tool->name}}</td>
                                    <td>{!! $premium_tool->description !!}</td>
                                    <td>{{ currency()->symbol . convertPrice(number_format($premium_tool->price, 2))}}</td>
                                    <td>{{$premium_tool->stock_limit}}</td>
                                    <td>{{$premium_tool->status}}</td>
                                    <td>


                                        <form action="{{ route('admin.premium.tools.delete', $premium_tool->id) }}" method="POST">
{{--                                            <a href="{{ route('policy.site.show', $premium_tool->slug) }}" target="_blank"--}}
{{--                                               class="btn btn-xs btn-outline-success"><i--}}
{{--                                                    class="feather icon-eye"></i></a>--}}
                                            <a title="Edit" href="{{route('admin.premium.tools.edit',['id'=>$premium_tool->id])}}" target="_blank"
                                               class="btn btn-xs btn-outline-dark"><i class="feather icon-edit"></i></a>
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-xs btn-outline-danger"><i
                                                    class="feather icon-trash-2"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                        {{ $premium_tools->links() }}
                    </div>
                </div>
            </div>
        </div>

    </div>
    </div>
@endsection
@section('js')
    <script src="{{ asset('dist/js/moment.min.js') }}"></script>
    <script src="{{ asset('Modules/Blog/Resources/assets/js/blog.min.js') }}"></script>
    <script src="{{ asset('dist/js/custom/yajra-export.min.js') }}"></script>
@endsection
