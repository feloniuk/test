@extends('admin.layouts.app')
@section('page_title', __('Categories'))
@section('css')

{{--  custom css --}}
    <link rel="stylesheet" href="{{ asset('dist/plugins/jstree/jstree.min.css') }}">

    <link rel="stylesheet" href="{{ asset('Modules/MediaManager/Resources/assets/css/media-manager.min.css') }}">
@endsection
@section('content')
    <!-- Main content -->
    <div class="col-sm-12" id="category-info-container">
        <div class="card">
            <div class="card-header d-md-flex justify-content-between align-items-center">
                <h5><a href="{{ route('categories.index') }}">{{ __('Categories') }} </a></h5>
                <div class="d-md-flex justify-content-end align-items-center">
                    <div>
                        <button
                            class="btn btn-outline-primary mb-0 custom-btn-small category-refresh">{{ __(':x', ['x' => __('Refresh title')]) }}</button>
                    </div>
                    <div>
                        <button
                            class="btn btn-outline-primary mb-0 custom-btn-small root-category">{{ __('New :x', ['x' => __('Root Category')]) }}</button>
                    </div>
                    <div>
                        <button
                            class="btn btn-outline-primary mb-0 {{ languageDirection() == 'ltr' ? 'me-0' : 'ms-0' }} custom-btn-small sub-category">{{ __('New :x', ['x' => __('Sub Category')]) }}</button>
                    </div>
                </div>
            </div>

            <div class="card-block table-border-style">
                <div class="row form-tabs" id="add-category">
                    <form action="{{ route('categories.store') }}" method="post" id="categoryFrom"
                          class="form-horizontal col-sm-12" enctype="multipart/form-data">
                        @csrf
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active text-uppercase fw-bold" id="home-tab" data-bs-toggle="tab"
                                   href="#home" role="tab" aria-controls="home"
                                   aria-selected="true">{{ __('Category Information') }}</a>
                            </li>
                            {{--                            <div class="legends">--}}
                            {{--                                <div class="bg-legend">BG</div>--}}
                            {{--                                <div class="cj-legend">CJ</div>--}}
                            {{--                                <div class="custom-legend">added</div>--}}
                            {{--                            </div>--}}
                            {{--                            <li class="mass-redaction-block">--}}
                            {{--                                <a href="{{ route('categories.set.percent') }}"--}}
                            {{--                                    class="btn btn-outline-warning mb-0 custom-btn-small root-category" target="_blank">{{ __('go to bunch % redaction ⇗')}}</a>--}}
                            {{--                            </li>--}}
                            {{--                            technical button for adding banggood categories array into queue--}}
                            {{--                            <div>--}}
                            {{--                                <a href="{{ route('categories.banggood') }}"--}}
                            {{--                                    class="btn btn-outline-danger mb-0 custom-btn-small root-category">{{ __('Run Cats API')}}</a>--}}
                            {{--                            </div>--}}
                        </ul>
                        <div class="col-sm-12 tab-content form-edit-con mt-5" id="myTabContent">
                            <div class="tab-pane fade show active" id="home" role="tabpanel"
                                 aria-labelledby="home-tab">
                                <div class="row category_left_block relative items-start">
                                    <div class="col-sm-4">
                                        <div id="evts" class="demo"></div>
                                    </div>

                                    <div class="col-sm-6 main-form-block align-self-start"  id="formBlock">
                                        <div class="inline-inputs {{--ps-4--}}  justify-content-between">
                                            <div class="form-group row w-50 mr-5 form-item">
                                                <label for="name"
                                                       class="control-label require category-label">{{ __('Name') }}
                                                </label>
                                                <div class="col-sm-12">
                                                    <input type="text" placeholder="{{ __('Name') }}"
                                                           class="form-control form-width inputFieldDesign custom-width increased-width"
                                                           id="name"
                                                           name="name" required minlength="3"
                                                           oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')"
                                                           data-min-length="{{ __(':x should contain at least :y characters.', ['x' => __('Name'), 'y' => 3]) }}"
                                                           data-related="slug" value="{{ old('name') }}">
                                                </div>
                                            </div>
                                            <input type="hidden" name="type" id="type" value="store">

                                                <input type="hidden" name="edit_id" id="edit_id">

                                            <div class="form-group row w-50  form-item">
                                                <label for="slug"
                                                       class="control-label require category-label">{{ __('Slug') }}
                                                </label>
                                                <div class="col-sm-12">
                                                    <input type="text" placeholder="{{ __('Slug') }}"
                                                           class="form-control form-width inputFieldDesign custom-width increased-width"
                                                           id="slug"
                                                           name="slug"
                                                           {{--                                                       required pattern="^[a-zA-Z\-]*$"--}}
                                                           oninvalid="this.setCustomValidity('{{ __('This field is required.') }}')"
                                                           data-pattern="{{ __('Only alphabet and white space are allowed.') }}"
                                                           value="{{ old('slug') }}">
                                                </div>
                                            </div>
                                        </div>


                                        <div class="form-group row ps-3 inline parent-block w-100" id="parentBlock">
                                            <label for="parent_id"
                                                   class="control-label ps-3">{{ __('Parent Category') }}</label>
                                            <div class="col-sm-12">
                                                <select class="form-control select2 inputFieldDesign"
                                                        name="parent_id"
                                                        id="parent_id">
                                                    <option value="">{{ __('Select One') }}</option>
                                                </select>
                                            </div>
                                        </div>


                                        <div class="inline-inputs {{--ps-4--}} ">

                                            @if (!empty($commission) && $commission->is_category_based == 1)
                                                <div class="form-group row from-item mr-10">
                                                    <label for="sell_commissions"
                                                           class="control-label ps-3">
                                                        {{--                                                            {{ __('Commission') }}--}}
                                                        (%)</label>
                                                    <div class="col-sm-12">
                                                        <input type="text"
                                                               class=" sell-commission ps-1 pe-0 positive-float-number custom-form-width  inputFieldDesign percentage"
                                                               name="sell_commissions" id="sell_commissions">
                                                    </div>
                                                </div>
                                            @endif


                                            <div class="form-group row form-item "
                                                 style="margin-left: 20px !important;">
                                                <label for="status"
                                                       class="control-label ps-3">{{ __('Status') }}</label>
                                                <div class="col-sm-12">
                                                    <select
                                                        class="form-control select2-hide-search inputFieldDesign"
                                                        name="status" id="status">
                                                        <option value="Active"
                                                            {{ old('status') == 'Active' ? 'selected' : '' }}>
                                                            {{ __('Active') }}</option>
                                                        <option value="Inactive"
                                                            {{ old('status') == 'Inactive' ? 'selected' : '' }}>
                                                            {{ __('Inactive') }}</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group row form-item">
                                                <label for="is_searchable"
                                                       class="control-label ps-3">{{ __('Search') }}?</label>
                                                <div class="col-sm-12">
                                                    <select
                                                        class="form-control select2-hide-search inputFieldDesign"
                                                        name="is_searchable" id="is_searchable">
                                                        <option value=1>{{ __('Yes') }}</option>
                                                        <option value=0>{{ __('No') }}</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group row form-item">
                                                <label for="is_features"
                                                       class="control-label ps-3">{{ __('Featured') }}?</label>
                                                <div class="col-sm-12">
                                                    <select
                                                        class="form-control select2-hide-search inputFieldDesign"
                                                        name="is_featured" id="is_featured">
                                                        <option value=0>{{ __('No') }}</option>
                                                        <option value=1>{{ __('Yes') }}</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group row form-item ">
                                                <label for="appear_on_page"
                                                       class="control-label ps-3">{{ __('Show') }}?</label>
                                                <div class="col-sm-12">
                                                    <select
                                                        class="form-control select2-hide-search inputFieldDesign"
                                                        name="appear_on_page" id="appear_on_page">
                                                        <option value=0>{{ __('No') }}</option>
                                                        <option value=1>{{ __('Yes') }}</option>
                                                    </select>
                                                </div>
                                            </div>


                                            {{--                                            </div>--}}
                                            {{--                                            <div class="inline-inputs">--}}

                                        </div>

                                        <div
                                            class="inline-inputs d-flex align-items-start justify-content-between w-100">
                                            <div class="form-group row mr-10 {{--ps-4--}}"
                                                 style="width: 65% !important;">
                                                <label class="control-label ps-3">{{ __('Upload Image') }}</label>
                                                <div class="col-sm-12">
                                                    <div class="position-relative" data-val="single"
                                                         id="image-status">
                                                        <input
                                                            class="custom-file-input form-control d-none inputFieldDesign"
                                                            name="attachments" id="validatedCustomFile"
                                                            accept="image/*">
                                                        <label
                                                            class="custom-file-label overflow_hidden position-relative d-flex align-items-center upload"
                                                            for="validatedCustomFile">{{ __('Upload Image') }}</label>
                                                    </div>
                                                </div>
                                                <div class="ps-3" id="img-container">
                                                    <!-- img will be shown here -->
                                                </div>
                                            </div>
                                            <div class="col-sm-3 image_category_admin_block" id="imageBlock">
                                                <div class="form-group">
                                                    <div class="col-sm-9">
                                                        <div class="fixSize">
                                                            <a class="cursor_pointer" href="javascript:void(0)"
                                                               data-lightbox="image-1"> <img
                                                                    class="profile-user-img img-responsive fixSize"
                                                                    src=''
                                                                    alt="{{ __('Image') }}"
                                                                    class="img-thumbnail attachment-styles"></a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>


                                        </div>


                                        {{--                                            <div class="form-group row" id="divNote">--}}
                                        {{--                                                <label class="control-label"></label>--}}
                                        {{--                                                <div class="col-sm-12" id='note_txt_1'>--}}
                                        {{--                                                    <span class="badge badge-danger">{{ __('Note') }}!</span>--}}
                                        {{--                                                    {{ __('Allowed File Extensions: jpg, jpeg, png') }}--}}
                                        {{--                                                </div>--}}
                                        {{--                                                <div class="col-md-8" id='note_txt_2'>--}}
                                        {{--                                                </div>--}}
                                        {{--                                            </div>--}}


                                        <div class="form-group row ">
                                            <!--  add custom meta data -->
                                            <label for="name"
                                                   class="control-label require category-label">{{ __('SEO Meta Title ') }}
                                            </label>
                                            <div class="col-sm-12">
                                                <input type="text" placeholder="{{ __('enter Meta Title') }}"
                                                       class="form-control form-width inputFieldDesign category-meta-title-block inputFieldDesign"
                                                       id="title"
                                                       name="title"
                                                       {{--                                                       required minlength="3"--}}
                                                       oninvalid="this.setCustomValidity('{{ __('title for seo is required.') }}')"
                                                       data-min-length="{{ __(':x should contain at least :y characters.', ['x' => __('SEO Meta Title'), 'y' => 3]) }}"
                                                       value="{{ old('title') }}"
                                                    {{--                                                       maxlength="90"--}}
                                                >
                                            </div>
                                        </div>

                                        <div class="form-group mb-10" id="meta_description_admin_block">
                                            <label for="meta_description"
                                                   class="control-label require category-label">{{ __('SEO Meta Description') }}
                                            </label>
                                            <div class="col-sm-12">
                                                <textarea placeholder="{{ __('enter Meta Description') }}"
                                                          class="form-control form-width"
                                                          id="meta_description"
                                                          name="meta_description"
                                                          {{-- required minlength="3" --}}
                                                          oninvalid="this.setCustomValidity('{{ __('description for seo is required.') }}')"
                                                          data-min-length="{{ __(':x should contain at least :y characters.', ['x' => __('SEO Meta Description'), 'y' => 3]) }}"
{{--                                                          maxlength="290"--}}
                                                >{{ old('meta_description') }}</textarea>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                              <label for="name" class="control-label require ps-3">{{ __('SEO Meta Keywords  (recommended 10 words)') }}
                                                                                    </label>
                                                                                    <div class="col-sm-12">
                                                                                        <input type="text" placeholder="{{ __('enter Meta Keywords by comma "," ') }}"
                                                                                               class="form-control inputFieldDesign" id="meta_keywords"
                                                                                               name="meta_keywords"
                                                                                               required minlength="3"
                                                                                               oninvalid="this.setCustomValidity('{{ __('Keywords for seo is required.') }}')"
                                                                                               data-min-length="{{ __(':x should contain at least :y characters.', ['x' => __('SEO Meta Keywords'), 'y' => 3]) }}"
                                                                                               value="{{ old('meta_keywords') }}"
                                                                                        ></input>
                                                                                    </div>
                                                                                </div>

                                        <!--  end custom meta  -->

                                        <div class="inline-buttons">
                                            <button class="btn btn-success " type="submit"
                                                    id="btnSubmit"><i
                                                    class="comment_spinner spinner fa fa-spinner fa-spin custom-btn-small display_none"></i><span
                                                    id="spinnerText">{{ __('Save') }}</span></button>


                                            <a href="javascript:void(0)"
                                               class="btn btn-outline-danger custom-btn-cancel delete all-cancel-btn ">{{ __('Delete') }}</a>



                                        </div>

                                    </div>


                                    <div class="col-sm-10 px-0 m-l-5">

                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{--    <script>--}}
    {{--        const form = document.querySelector('.main-form-block');--}}

    {{--        window.addEventListener('scroll', () => {--}}
    {{--            const formOffsetTop = form.offsetTop;--}}
    {{--            const currentPosition = window.pageYOffset;--}}
    {{--            const formHeight = form.offsetHeight;--}}

    {{--            if (currentPosition >= formOffsetTop && currentPosition <= formOffsetTop + formHeight) {--}}
    {{--                form.classList.add('nonfixed');--}}
    {{--            } else {--}}
    {{--                form.classList.remove('nonfixed');--}}
    {{--            }--}}
    {{--        });--}}
    {{--    </script>--}}

    @include('mediamanager::image.modal_image')

@endsection
@section('js')
    <script src="{{ asset('dist/plugins/jstree/jstree.min.js') }}"></script>
    <script src="{{ asset('datta-able/plugins/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('dist/js/custom/common.min.js') }}"></script>
    <script src="{{ asset('dist/js/custom/validation.min.js') }}"></script>
    <script src="{{ asset('dist/js/custom/category.min.js') }}"></script>
@endsection
