@php
    $component = isset($component) ? $component : null;
@endphp

<div class="card dd-content {{ $editorClosed ?? 'card-hide' }}">
    <div class="card-body">
        <form action="{{ route('builder.update', ['id' => '__id']) }}" data-type="component" method="post"
              class="component_form form-parent silent-form" novalidate>
            @csrf
            @include('cms::hidden_fields')
            <div class="form-group row">
                <label class="col-sm-3 control-label">
                    <dt>{{ __('Select Slider') }}</dt>
                </label>
                <div class="col-sm-8">
                    <select type="text" class="form-control select3" name="slider">
                        @foreach (\Modules\CMS\Service\Homepage::getSliders() as $slider)
                            <option {{ $component && $component->slider == $slider->slug ? 'selected' : '' }}
                                    value="{{ $slider->slug }}">{{ $slider->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <hr>
            <div class="accordion accordion-flush" id="accordionFlushExample">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="flush-headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#flush-collapseOne" aria-expanded="false"
                                aria-controls="flush-collapseOne">
                            Side-boxes
                        </button>
                    </h2>
                    <div id="flush-collapseOne" class="accordion-collapse collapse" aria-labelledby="flush-headingOne"
                         data-bs-parent="#accordionFlushExample">
                        <div class="accordion-body">
                            <div class="row">
                                {{--                                Show left side-box--}}
                                <div>
                                    {{--                                    <div class="col-6">--}}
                                    {{--                                        <input type="hidden" name="show_left_sidebox" value="0">--}}
                                    {{--                                        <div class="form-group form-check form-switch">--}}
                                    {{--                                            <input--}}
                                    {{--                                                type="checkbox"--}}
                                    {{--                                                id="{{ $sw = uniqid('sw_') }}"--}}
                                    {{--                                                value="1"--}}
                                    {{--                                                {{ $component && $component->show_left_sidebox == 1 ? 'checked' : '' }}--}}
                                    {{--                                                name="show_left_sidebox"--}}
                                    {{--                                                class="form-check-input"--}}
                                    {{--                                                role="switch"--}}
                                    {{--                                            >--}}
                                    {{--                                            <label class="form-check-label" for="{{ $sw }}">Show left side-box</label>--}}
                                    {{--                                        </div>--}}
                                    {{--                                    </div>--}}
                                </div>
                                {{--                                END Show left side-box--}}
                                <div class="col-6">
                                    <input type="hidden" name="show_right_sidebox" value="0">
                                    <div class="form-group form-check form-switch">
                                        <input
                                            type="checkbox"
                                            id="{{ $sw = uniqid('sw_') }}"
                                            value="1"
                                            {{ $component && $component->show_right_sidebox == 1 ? 'checked' : '' }}
                                            name="show_right_sidebox"
                                            class="form-check-input"
                                            role="switch"
                                        >
                                        <label class="form-check-label" for="{{ $sw }}">Show right side-box</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <span>Settings for side-boxes</span>
                                </div>
                                {{--                            START LEFT SIDE-BOX              --}}
                                <div>
                                    {{--                                    <div class="col-6 border border-1 ">--}}
                                    {{--                                        <div class="row">--}}
                                    {{--                                            --}}{{--                                        Left TOP --}}
                                    {{--                                            <div class="form-group col-md-6 ">--}}
                                    {{--                                                <label class="col-md-12 control-label">{{ __('Top Sidebox') }}</label>--}}
                                    {{--                                                <div class="col-md-12">--}}
                                    {{--                                                    @php--}}
                                    {{--                                                        $left_top_sidebox = $component && is_array($component->left_top_sidebox) ? miniCollection($component->left_top_sidebox) : miniCollection([]);--}}
                                    {{--                                                    @endphp--}}
                                    {{--                                                    <div class="form-group row">--}}
                                    {{--                                                        <div class="col-md-12">--}}
                                    {{--                                                            <div class="form-group row">--}}
                                    {{--                                                                <div class="col-md-12">--}}
                                    {{--                                                                    <div class="preview-image">--}}
                                    {{--                                                                        @if ($left_top_sidebox['image'])--}}
                                    {{--                                                                            <div class="d-flex flex-wrap mt-2">--}}
                                    {{--                                                                                <div--}}
                                    {{--                                                                                    class="position-relative border boder-1 media-box p-1 mr-2 rounded mt-2">--}}
                                    {{--                                                                                    <div--}}
                                    {{--                                                                                        class="position-absolute rounded-circle text-center img-remove-icon">--}}
                                    {{--                                                                                        <i class="fa fa-times"></i>--}}
                                    {{--                                                                                    </div>--}}
                                    {{--                                                                                    <img--}}
                                    {{--                                                                                        class="upl-img neg-transition-scale p-1"--}}
                                    {{--                                                                                        src="{{ asset('uploads') . DIRECTORY_SEPARATOR . $left_top_sidebox['image'] }}"--}}
                                    {{--                                                                                        alt="{{ __('Image') }}">--}}
                                    {{--                                                                                    <input type="hidden"--}}
                                    {{--                                                                                           name="left_top_sidebox[image]"--}}
                                    {{--                                                                                           id="validatedCustomFile"--}}
                                    {{--                                                                                           value="{{ $left_top_sidebox['image'] }}">--}}
                                    {{--                                                                                </div>--}}
                                    {{--                                                                            </div>--}}
                                    {{--                                                                        @endif--}}
                                    {{--                                                                    </div>--}}
                                    {{--                                                                </div>--}}
                                    {{--                                                                <label--}}
                                    {{--                                                                    class="col-sm-12 control-label">{{ __('Icon') }}</label>--}}
                                    {{--                                                                @php--}}
                                    {{--                                                                    $rand = uniqid();--}}
                                    {{--                                                                @endphp--}}
                                    {{--                                                                <div class="col-md-12">--}}
                                    {{--                                                                    <div class="custom-file media-manager"--}}
                                    {{--                                                                         data-name="left_top_sidebox[image]"--}}
                                    {{--                                                                         data-val="single" id="image-status">--}}
                                    {{--                                                                        <input class="custom-file-input form-control d-none"--}}
                                    {{--                                                                               id="validatedCustomFile{{ $rand }}"--}}
                                    {{--                                                                               maxlength="50"--}}
                                    {{--                                                                               accept="image/*">--}}
                                    {{--                                                                        <label--}}
                                    {{--                                                                            class="custom-file-label overflow_hidden position-relative d-flex align-items-center"--}}
                                    {{--                                                                            for="validatedCustomFile{{ $rand }}">{{ __('Upload image') }}</label>--}}
                                    {{--                                                                    </div>--}}
                                    {{--                                                                </div>--}}
                                    {{--                                                            </div>--}}
                                    {{--                                                        </div>--}}
                                    {{--                                                        <div class="col-md-6">--}}
                                    {{--                                                            <div class="form-group row">--}}
                                    {{--                                                                <label--}}
                                    {{--                                                                    class="col-sm-12 control-label">{{ __('Title') }}</label>--}}
                                    {{--                                                                <div class="col-sm-12">--}}
                                    {{--                                                                    <input type="text" class="form-control inputFieldDesign"--}}
                                    {{--                                                                           value="{{ $left_top_sidebox->title }}"--}}
                                    {{--                                                                           name="left_top_sidebox[title]">--}}

                                    {{--                                                                </div>--}}
                                    {{--                                                            </div>--}}
                                    {{--                                                        </div>--}}
                                    {{--                                                        <div class="col-md-6">--}}
                                    {{--                                                            <div class="form-group row">--}}
                                    {{--                                                                <label--}}
                                    {{--                                                                    class="col-sm-12 control-label">{{ __('Sidetext') }}</label>--}}
                                    {{--                                                                <div class="col-sm-12">--}}
                                    {{--                                                                    <input type="text" class="form-control inputFieldDesign"--}}
                                    {{--                                                                           value="{{ $left_top_sidebox->sidetext }}"--}}
                                    {{--                                                                           name="left_top_sidebox[sidetext]">--}}
                                    {{--                                                                </div>--}}
                                    {{--                                                            </div>--}}
                                    {{--                                                        </div>--}}
                                    {{--                                                        <div class="col-md-12">--}}
                                    {{--                                                            <div class="form-group row">--}}
                                    {{--                                                                <label--}}
                                    {{--                                                                    class="col-sm-12 control-label">{{ __('Description') }}</label>--}}
                                    {{--                                                                <div class="col-sm-12">--}}
                                    {{--                                                                <textarea class="form-control"--}}
                                    {{--                                                                          name="left_top_sidebox[description]">{{ $left_top_sidebox->description }}--}}
                                    {{--                                                                </textarea>--}}
                                    {{--                                                                </div>--}}
                                    {{--                                                            </div>--}}
                                    {{--                                                        </div>--}}
                                    {{--                                                    </div>--}}
                                    {{--                                                </div>--}}
                                    {{--                                                <div class="col-md-12">--}}
                                    {{--                                                    <div--}}
                                    {{--                                                        class="accordion iconbox-accordion {{ $accordId = uniqid('accord_') }}"--}}
                                    {{--                                                        id="accordionExample">--}}
                                    {{--                                                        @php--}}
                                    {{--                                                            $iconboxes = $component && is_array($component->iconbox) ? $component->iconbox : [];--}}
                                    {{--                                                            $totalIconBoxes = count($iconboxes);--}}
                                    {{--                                                        @endphp--}}
                                    {{--                                                    </div>--}}
                                    {{--                                                </div>--}}
                                    {{--                                            </div>--}}
                                    {{--                                            --}}{{--                                        End Left TOP--}}

                                    {{--                                            --}}{{--                                        Left BOTTOM--}}
                                    {{--                                            <div class="form-group col-md-6">--}}
                                    {{--                                                <label class="col-md-12 control-label">{{ __('Bottom Sidebox') }}</label>--}}
                                    {{--                                                <div class="col-md-12">--}}
                                    {{--                                                    @php--}}
                                    {{--                                                        $left_bottom_sidebox = $component && is_array($component->left_bottom_sidebox) ? miniCollection($component->left_bottom_sidebox) : miniCollection([]);--}}
                                    {{--                                                    @endphp--}}
                                    {{--                                                    <div class="form-group row">--}}
                                    {{--                                                        <div class="col-md-12">--}}
                                    {{--                                                            <div class="form-group row">--}}
                                    {{--                                                                <div class="col-md-12">--}}
                                    {{--                                                                    <div class="preview-image">--}}
                                    {{--                                                                        @if ($left_bottom_sidebox['image'])--}}
                                    {{--                                                                            <div class="d-flex flex-wrap mt-2">--}}
                                    {{--                                                                                <div--}}
                                    {{--                                                                                    class="position-relative border boder-1 media-box p-1 mr-2 rounded mt-2">--}}
                                    {{--                                                                                    <div--}}
                                    {{--                                                                                        class="position-absolute rounded-circle text-center img-remove-icon">--}}
                                    {{--                                                                                        <i class="fa fa-times"></i>--}}
                                    {{--                                                                                    </div>--}}
                                    {{--                                                                                    <img--}}
                                    {{--                                                                                        class="upl-img neg-transition-scale p-1"--}}
                                    {{--                                                                                        src="{{ asset('uploads') . DIRECTORY_SEPARATOR . $left_bottom_sidebox['image'] }}"--}}
                                    {{--                                                                                        alt="{{ __('Image') }}">--}}
                                    {{--                                                                                    <input type="hidden"--}}
                                    {{--                                                                                           name="left_bottom_sidebox[image]"--}}
                                    {{--                                                                                           id="validatedCustomFile"--}}
                                    {{--                                                                                           value="{{ $left_bottom_sidebox['image'] }}">--}}
                                    {{--                                                                                </div>--}}
                                    {{--                                                                            </div>--}}
                                    {{--                                                                        @endif--}}
                                    {{--                                                                    </div>--}}
                                    {{--                                                                </div>--}}
                                    {{--                                                                <label--}}
                                    {{--                                                                    class="col-sm-12 control-label">{{ __('Icon') }}</label>--}}
                                    {{--                                                                @php--}}
                                    {{--                                                                    $rand = uniqid();--}}
                                    {{--                                                                @endphp--}}
                                    {{--                                                                <div class="col-md-12">--}}
                                    {{--                                                                    <div class="custom-file media-manager"--}}
                                    {{--                                                                         data-name="left_bottom_sidebox[image]"--}}
                                    {{--                                                                         data-val="single" id="image-status">--}}
                                    {{--                                                                        <input class="custom-file-input form-control d-none"--}}
                                    {{--                                                                               id="validatedCustomFile{{ $rand }}"--}}
                                    {{--                                                                               maxlength="50" accept="image/*">--}}
                                    {{--                                                                        <label--}}
                                    {{--                                                                            class="custom-file-label overflow_hidden position-relative d-flex align-items-center"--}}
                                    {{--                                                                            for="validatedCustomFile{{ $rand }}">{{ __('Upload image') }}</label>--}}
                                    {{--                                                                    </div>--}}
                                    {{--                                                                </div>--}}
                                    {{--                                                            </div>--}}
                                    {{--                                                        </div>--}}
                                    {{--                                                        <div class="col-md-6">--}}
                                    {{--                                                            <div class="form-group row">--}}
                                    {{--                                                                <label--}}
                                    {{--                                                                    class="col-sm-12 control-label">{{ __('Title') }}</label>--}}
                                    {{--                                                                <div class="col-sm-12">--}}
                                    {{--                                                                    <input type="text" class="form-control inputFieldDesign"--}}
                                    {{--                                                                           value="{{ $left_bottom_sidebox->title }}"--}}
                                    {{--                                                                           name="left_bottom_sidebox[title]">--}}

                                    {{--                                                                </div>--}}
                                    {{--                                                            </div>--}}
                                    {{--                                                        </div>--}}
                                    {{--                                                        <div class="col-md-6">--}}
                                    {{--                                                            <div class="form-group row">--}}
                                    {{--                                                                <label--}}
                                    {{--                                                                    class="col-sm-12 control-label">{{ __('Sidetext') }}</label>--}}
                                    {{--                                                                <div class="col-sm-12">--}}
                                    {{--                                                                    <input type="text" class="form-control inputFieldDesign"--}}
                                    {{--                                                                           value="{{ $left_bottom_sidebox->sidetext }}"--}}
                                    {{--                                                                           name="left_bottom_sidebox[sidetext]">--}}
                                    {{--                                                                </div>--}}
                                    {{--                                                            </div>--}}
                                    {{--                                                        </div>--}}
                                    {{--                                                        <div class="col-md-12">--}}
                                    {{--                                                            <div class="form-group row">--}}
                                    {{--                                                                <label--}}
                                    {{--                                                                    class="col-sm-12 control-label">{{ __('Description') }}</label>--}}
                                    {{--                                                                <div class="col-sm-12">--}}
                                    {{--                                                                <textarea--}}
                                    {{--                                                                    class="form-control"--}}
                                    {{--                                                                    name="left_bottom_sidebox[description]">{{ $left_bottom_sidebox->description }}--}}
                                    {{--                                                                </textarea>--}}
                                    {{--                                                                </div>--}}
                                    {{--                                                            </div>--}}
                                    {{--                                                        </div>--}}
                                    {{--                                                    </div>--}}
                                    {{--                                                </div>--}}
                                    {{--                                                <div class="col-md-8">--}}
                                    {{--                                                    <div--}}
                                    {{--                                                        class="accordion iconbox-accordion {{ $accordId = uniqid('accord_') }}"--}}
                                    {{--                                                        id="accordionExample">--}}
                                    {{--                                                        @php--}}
                                    {{--                                                            $iconboxes = $component && is_array($component->iconbox) ? $component->iconbox : [];--}}
                                    {{--                                                            $totalIconBoxes = count($iconboxes);--}}
                                    {{--                                                        @endphp--}}
                                    {{--                                                    </div>--}}
                                    {{--                                                </div>--}}
                                    {{--                                            </div>--}}
                                    {{--                                            --}}{{--                                        End Left BOTTOM--}}
                                    {{--                                        </div>--}}
                                    {{--                                    </div>--}}
                                </div>

                                {{--                            END LEFT SIDE-BOX              --}}

                                {{--                            START RIGHT SIDE-BOX              --}}
                                <div class="col-md-12 border border-1">
                                    <div class="row">
                                        {{--                                        Right TOP --}}
                                        <div class="form-group col-md-6">
                                            <label class="col-md-12 control-label">{{ __('Top Sidebox') }}</label>
                                            <div class="col-md-12">
                                                @php
                                                    $right_top_sidebox = $component && is_array($component->right_top_sidebox) ? miniCollection($component->right_top_sidebox) : miniCollection([]);
                                                @endphp
                                                <div class="form-group row">
                                                    <div class="col-md-12">
                                                        <div class="form-group row">
                                                            <label
                                                                class="col-sm-12 control-label">{{ __('Route name') }}
                                                            </label>
                                                            <div class="col-sm-12">
                                                                <input type="text" class="form-control inputFieldDesign"
                                                                       value="{{ $right_top_sidebox->name_route }}"
                                                                       name="right_top_sidebox[name_route]">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group row">
                                                            <label
                                                                class="col-sm-12 control-label">{{ __('Title') }}</label>
                                                            <div class="col-sm-12">
                                                                <input type="text" class="form-control inputFieldDesign"
                                                                       value="{{ $right_top_sidebox->title }}"
                                                                       name="right_top_sidebox[title]">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group row">
                                                            <label
                                                                class="col-sm-12 control-label">{{ __('Sidetext') }}</label>
                                                            <div class="col-sm-12">
                                                                <input type="text" class="form-control inputFieldDesign"
                                                                       value="{{ $right_top_sidebox->sidetext }}"
                                                                       name="right_top_sidebox[sidetext]">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group row">
                                                            <label
                                                                class="col-sm-12 control-label">{{ __('Description') }}</label>
                                                            <div class="col-sm-12">
                                        <textarea class="form-control"
                                                  name="right_top_sidebox[description]">{{ $right_top_sidebox->description }}</textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-12">
                                                        <label for="footer-main-title" class="col-sm-4 text-left col-form-label ">{{ __('Title text color') }}</label>
                                                        <input
                                                            style="max-width: 100px"
                                                            type="color" class="form-control demo inputFieldDesign" data-control="hue"
                                                               name="right_top_sidebox[title_text_color]"
                                                               value="{{ isset($right_top_sidebox['title_text_color']) ? $right_top_sidebox['title_text_color'] : '' }}">
                                                        <span>{{ isset($right_top_sidebox['title_text_color']) ? $right_top_sidebox['title_text_color'] : '' }}</span>
                                                    </div>
                                                    <div class="col-sm-12">
                                                        <label for="footer-main-title" class="col-sm-4 text-left col-form-label ">{{ __('Description text color') }}</label>
                                                        <input
                                                            style="max-width: 100px"
                                                            type="color" class="form-control demo inputFieldDesign" data-control="hue"
                                                               name="right_top_sidebox[description_text_color]"
                                                               value="{{ isset($right_top_sidebox['description_text_color']) ? $right_top_sidebox['description_text_color'] : '' }}">
                                                        <span>{{ isset($right_top_sidebox['description_text_color']) ? $right_top_sidebox['description_text_color'] : '' }}</span>
                                                    </div>
                                                    <div class="col-sm-12">
                                                        <label for="footer-main-title" class="col-sm-4 text-left col-form-label ">{{ __('Border color') }}</label>
                                                        <input
                                                            style="max-width: 100px"
                                                            type="color" class="form-control demo inputFieldDesign" data-control="hue"
                                                               name="right_top_sidebox[border_color]"
                                                               value="{{ isset($right_top_sidebox['border_color']) ? $right_top_sidebox['border_color'] : '' }}">
                                                        <span>{{ isset($right_top_sidebox['border_color']) ? $right_top_sidebox['border_color'] : '' }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        {{--                                        End Right TOP--}}
                                        {{--                                        Right BOTTOM--}}
                                        <div class="form-group col-md-6">
                                            <label class="col-md-12 control-label">{{ __('Bottom Sidebox') }}</label>
                                            <div class="col-md-12">
                                                @php
                                                    $right_bottom_sidebox = $component && is_array($component->right_bottom_sidebox) ? miniCollection($component->right_bottom_sidebox) : miniCollection([]);
                                                @endphp
                                                <div class="form-group row">
                                                    <div class="col-md-12">
                                                        <div class="form-group row">
                                                            <div class="col-md-12">
                                                                <div class="preview-image">
                                                                    @if ($right_bottom_sidebox['image'])
                                                                        <div class="d-flex flex-wrap mt-2">
                                                                            <div
                                                                                class="position-relative border border-1 media-box p-1 mr-2 rounded mt-2">
                                                                                <div
                                                                                    class="position-absolute rounded-circle text-center img-remove-icon">
                                                                                    <i class="fa fa-times"></i>
                                                                                </div>
                                                                                <img
                                                                                    class="upl-img neg-transition-scale p-1"
                                                                                    src="{{ asset('uploads') . DIRECTORY_SEPARATOR . $right_bottom_sidebox['image'] }}"
                                                                                    alt="{{ __('Image') }}">
                                                                                <input type="hidden"
                                                                                       name="right_bottom_sidebox[image]"
                                                                                       id="validatedCustomFile"
                                                                                       value="{{ $right_bottom_sidebox['image'] }}">
                                                                            </div>
                                                                        </div>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                            <label
                                                                class="col-sm-12 control-label">{{ __('Icon') }}</label>
                                                            @php
                                                                $rand = uniqid();
                                                            @endphp
                                                            <div class="col-md-12">
                                                                <div class="custom-file media-manager"
                                                                     data-name="right_bottom_sidebox[image]"
                                                                     data-val="single" id="image-status">
                                                                    <input class="custom-file-input form-control d-none"
                                                                           id="validatedCustomFile{{ $rand }}"
                                                                           maxlength="50" accept="image/*">
                                                                    <label
                                                                        class="custom-file-label overflow_hidden position-relative d-flex align-items-center"
                                                                        for="validatedCustomFile{{ $rand }}">{{ __('Upload image') }}</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group row">
                                                            <label
                                                                class="col-sm-12 control-label">{{ __('Cupon url') }}</label>
                                                            <div class="col-sm-12">
                                                                <input type="text" class="form-control inputFieldDesign"
                                                                       value="{{ $right_bottom_sidebox->url }}"
                                                                       name="right_bottom_sidebox[url]">

                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group row">
                                                            <label
                                                                class="col-sm-12 control-label">{{ __('Title') }}</label>
                                                            <div class="col-sm-12">
                                                                <input type="text" class="form-control inputFieldDesign"
                                                                       value="{{ $right_bottom_sidebox->title }}"
                                                                       name="right_bottom_sidebox[title]">

                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group row">
                                                            <label
                                                                class="col-sm-12 control-label">{{ __('Sidetext') }}</label>
                                                            <div class="col-sm-12">
                                                                <input type="text" class="form-control inputFieldDesign"
                                                                       value="{{ $right_bottom_sidebox->sidetext }}"
                                                                       name="right_bottom_sidebox[sidetext]">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group row">
                                                            <label
                                                                class="col-sm-12 control-label">{{ __('Description') }}</label>
                                                            <div class="col-sm-12">
                                        <textarea class="form-control"
                                                  name="right_bottom_sidebox[description]">{{ $right_bottom_sidebox->description }}</textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <div
                                                    class="accordion iconbox-accordion {{ $accordId = uniqid('accord_') }}"
                                                    id="accordionExample">
                                                    @php
                                                        $iconboxes = $component && is_array($component->iconbox) ? $component->iconbox : [];
                                                        $totalIconBoxes = count($iconboxes);
                                                    @endphp
                                                </div>
                                            </div>
                                        </div>
                                        {{--                                        End Right BOTTOM--}}
                                    </div>
                                </div>
                                {{--                            END RIGHT SIDE-BOX              --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @include('cms::edit.sub.appearance', ['fields' => ['width', 'margin', 'rounded', 'height']])
            @include('cms::pieces.submit-btn')
        </form>
    </div>
</div>
