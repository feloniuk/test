@extends('admin.layouts.app')
@section('page_title', __('FAQ'))

@section('content')
    <!-- Main content -->
    <div class="col-sm-12 list-container" id="user-list-container">
        <div class="card">
            <div class="card-header d-md-flex justify-content-between align-items-center">
                <h5><a href="{{route('faq-list')}}">FAQ</a>>>Edit</h5>
            </div>
            <div class="card-body p-0 faq-list-processing-message need-batch-operation">
                <div>
                <div>
                <div class="row form-tabs">
                    <form action="{{route('faq-update')}}" method="post" id="userAdd">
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
                                                    name="title" required minlength="3" value="{{ $faq->title}}"
                                                    oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')"
                                                    data-min-length="{{ __(':x should contain at least :y characters.', ['x' => __('title'), 'y' => 3]) }}">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="Description"
                                                class="control-label require {{ languageDirection() == 'ltr' ? 'ps-3' : 'pe-3' }}">{{ __('Description') }}</label>
                                            <div class="col-sm-12">
                                                <textarea name="description"  placeholder="{{ __('Description') }}" data-type-mismatch="{{ __('Enter a valid :x.', ['x' => strtolower(__('Email'))]) }}"
                                                 onfocus="this.removeAttribute('readonly');" required class="form-control form-width textareaFieldDesign bg-white" oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')">{{$faq->description}}</textarea>
                                            </div>
                                        </div>

                                        @if(!empty($topics))
                                        <div class="form-group row">
                                            <label for="Description"
                                                class="control-label require {{ languageDirection() == 'ltr' ? 'ps-3' : 'pe-3' }}">{{ __('Topics') }}</label>
                                            <div class="col-sm-12">
                                                <select class="form-control form-width form-select" name="topics_id">
                                                    <option value=""></option>
                                                    @foreach($topics as $topic)
                                                    <option @if($faq->topics_id == $topic->id) selected @endif value="{{$topic->id}}">{{$topic->title}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex btn-align mt-3">
                                <a href="{{ route('users.index') }}"
                                    class="btn custom-btn-cancel all-cancel-btn">{{ __('Cancel') }}</a>
                                <button name="id" value="{{$faq->id}}" class="btn custom-btn-submit" type="submit" id="btnSubmit"><i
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