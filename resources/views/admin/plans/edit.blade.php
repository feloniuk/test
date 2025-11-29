@extends('admin.layouts.app')
@section('page_title', __('Edit'))

@section('content')
    <!-- Main content -->
    <div class="col-sm-12 list-container" id="user-list-container">
        <div class="card">
            <div class="card-header d-md-flex justify-content-between align-items-center">
                <h5><a href="{{route('plan-all')}}">Plans</a>>>Edit</h5>
            </div>
            <div class="card-body p-0 faq-list-processing-message need-batch-operation">
                <div>
                <div>
                <div class="row form-tabs">
                    <form action="{{route('plan-update')}}" method="post" id="userAdd">
                        @csrf
                        <div class="col-sm-12 tab-content form-edit-con" id="myTabContent">
                            <div class="tab-pane fade show active form-con" id="home" role="tabpanel"
                                aria-labelledby="home-tab">
                                <div class="row">
                                    <div class="col-sm-9">
                                        <div class="form-group row">
                                            <label for="name" class="control-label require {{ languageDirection() == 'ltr' ? 'ps-3' : 'pe-3' }}">{{ __('Title') }}
                                            </label>
                                            <div class="col-sm-12">
                                                <input type="text" placeholder="{{ __('Title') }}"
                                                    class="form-control form-width inputFieldDesign"
                                                    name="name" minlength="3" value="{{ $plan->name }}"
                                                    oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')"
                                                    data-min-length="{{ __(':x should contain at least :y characters.', ['x' => __('title'), 'y' => 3]) }}">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="cost"
                                                class="control-label require {{ languageDirection() == 'ltr' ? 'ps-3' : 'pe-3' }}">{{ __('Cost') }}</label>
                                            <div class="col-sm-12">
                                                <input name="cost" value="{{ $plan->cost }}"  placeholder="{{ __('Cost') }}" data-type-mismatch="{{ __('Enter a valid :x.', ['x' => strtolower(__('Email'))]) }}"
                                                 onfocus="this.removeAttribute('readonly');" class="form-control form-width textareaFieldDesign bg-white" oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="team_size"
                                                class="control-label require {{ languageDirection() == 'ltr' ? 'ps-3' : 'pe-3' }}">{{ __('Team Size') }}</label>
                                            <div class="col-sm-12">
                                                <input name="team_size" value="{{ $plan->team_size }}" placeholder="{{ __('Team Size') }}" data-type-mismatch="{{ __('Enter a valid :x.', ['x' => strtolower(__('Email'))]) }}"
                                                 onfocus="this.removeAttribute('readonly');" class="form-control form-width textareaFieldDesign bg-white" oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="stock_limit"
                                                class="control-label require {{ languageDirection() == 'ltr' ? 'ps-3' : 'pe-3' }}">{{ __('Stock Limit') }}</label>
                                            <div class="col-sm-12">
                                                <input name="stock_limit" value="{{ $plan->stock_limit }}"  placeholder="{{ __('Stock Limit') }}" data-type-mismatch="{{ __('Enter a valid :x.', ['x' => strtolower(__('Email'))]) }}"
                                                 onfocus="this.removeAttribute('readonly');" class="form-control form-width textareaFieldDesign bg-white" oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="products" class="form-label">Categories:</label>
                                            <select class="product" id="categories" name="categories[]" multiple aria-label="multiple select example">
                                                <option value="">{{ __('Select Product') }}</option>
                                                @foreach($categories as $category)
                                                    <option value="{{ $category->id ?? old('name')}}">{{ $category->name }} </option>
                                                @endforeach
                                            </select>

                                        </div>

                                    </div>
                                </div>
                            </div>

                            <div class="d-flex btn-align mt-3">
                                <a href="{{ route('users.index') }}"
                                    class="btn custom-btn-cancel all-cancel-btn">{{ __('Cancel') }}</a>
                                <button name="id" value="{{$plan->id}}" class="btn custom-btn-submit" type="submit" id="btnSubmit"><i
                                        class="comment_spinner spinner fa fa-spinner fa-spin custom-btn-small display_none"></i><span
                                        id="spinnerText">{{ __('Update') }}</span></button>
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
@section('js')
    <script>
        $(document).ready(function() {
            $('#categories').select2({
                placeholder:'Select Product'
            });
        });
    </script>
@endsection
