<div class="tab-pane fade" id="v-pills-topNav" role="tabpanel" aria-labelledby="v-pills-topNav-tab">


    <div class="form-group row">
        <label for="meta_title" class="col-sm-4 text-left col-form-label ">{{ __('Show Top Header') }}</label>
        <div class="col-sm-6 -mt-6">
            <input type="hidden" name="{{ $layout }}_template_header[top][show_header]" value="0">
            <div class="switch switch-bg d-inline m-r-10">
                <input type="checkbox" name="{{ $layout }}_template_header[top][show_header]" {{ $header['top']['show_header'] ? 'checked' : '' }} value="{{ $header['top']['show_header'] }}" id="show-top-nav">
                <label for="show-top-nav" class="cr"></label>
            </div>
        </div>
    </div>
    {{-- Color Icons --}}
    <h4 class="text-gray-12 font-bold mb-2">Color Icons</h4>
    <div class="row mb-30">
        <div class="col-sm-12">
            <div class="form-group row">
                <label for="footer-main-title" class="col-sm-4 text-left col-form-label ">{{ __('Be a seller Color') }}</label>
                <div class="col-sm-5">
                    <input type="text" class="form-control demo inputFieldDesign" data-control="hue"
                           name="{{ $layout }}_template_header[top][be_seller_color]"
                           value="{{ isset($header['top']['be_seller_color']) ? $header['top']['be_seller_color'] : '' }}">
                </div>
            </div>
            <div class="form-group row">
                <label for="footer-main-title" class="col-sm-4 text-left col-form-label ">{{ __('Compare Color') }}</label>
                <div class="col-sm-5">
                    <input type="text" class="form-control demo inputFieldDesign" data-control="hue"
                           name="{{ $layout }}_template_header[top][compare_color]"
                           value="{{ isset($header['top']['compare_color']) ? $header['top']['compare_color'] : '' }}">
                </div>
            </div>
            <div class="form-group row">
                <label for="footer-main-title" class="col-sm-4 text-left col-form-label ">{{ __('Currency Color') }}</label>
                <div class="col-sm-5">
                    <input type="text" class="form-control demo inputFieldDesign" data-control="hue"
                           name="{{ $layout }}_template_header[top][currency_color]"
                           value="{{ isset($header['top']['currency_color']) ? $header['top']['currency_color'] : '' }}">
                </div>
            </div>
            <div class="form-group row">
                <label for="footer-bottom-title" class="col-sm-4 text-left col-form-label ">{{ __('Language Color') }}</label>
                <div class="col-sm-5">
                    <input type="text" class="form-control demo inputFieldDesign" data-control="hue"
                           name="{{ $layout }}_template_header[top][lang_color]"
                           value="{{ isset($header['top']['lang_color']) ? $header['top']['lang_color'] : '' }}">
                </div>
            </div>
        </div>
    </div>

    <div class="row conditional" data-if="#show-top-nav">
        <div class="col-sm-12">
            <div class="form-group row">
                <label for="footer-bottom-title" class="col-sm-4 text-left col-form-label ">{{ __('Text Color') }}</label>
                <div class="col-sm-5">
                    <input type="text" class="form-control demo inputFieldDesign" data-control="hue"
                        name="{{ $layout }}_template_header[top][text_color]"
                        value="{{ isset($header['top']['text_color']) ? $header['top']['text_color'] : '' }}">
                </div>
            </div>
            <div class="form-group row">
                <label for="footer-bottom-title" class="col-sm-4 text-left col-form-label ">{{ __('Background Color') }}</label>
                <div class="col-sm-5">
                    <input type="text" class="form-control demo inputFieldDesign" data-control="hue"
                        name="{{ $layout }}_template_header[top][bg_color]"
                        value="{{ isset($header['top']['bg_color']) ? $header['top']['bg_color'] : '' }}">
                </div>
            </div>
        </div>
    </div>
    <div class="row conditional" data-if="#show-top-nav">
        <div class="col-sm-12">
            <div class="form-group row">
                <label class="col-sm-4 text-left col-form-label">{{ __('Show be a seller') }}</label>
                <div class="col-sm-6 -mt-6">
                    <input type="hidden" name="{{ $layout }}_template_header[top][show_seller]" value="0">
                    <div class="switch switch-bg d-inline m-r-10">
                        <input type="checkbox" name="{{ $layout }}_template_header[top][show_seller]" {{ $header['top']['show_seller'] ? 'checked' : '' }} value="{{ $header['top']['show_seller'] }}" id="show_be_seller">
                        <label for="show_be_seller" class="cr"></label>
                    </div>
                </div>
            </div>
            <div class="form-group row">
                <label for="meta_title" class="col-sm-4 text-left col-form-label ">{{ __('Show Compare') }}</label>
                <div class="col-sm-6 -mt-6">
                    <input type="hidden" name="{{ $layout }}_template_header[top][show_compare]" value="0">
                    <div class="switch switch-bg d-inline m-r-10">
                        <input class="is_default" name="{{ $layout }}_template_header[top][show_compare]" {{ $header['top']['show_compare'] ? 'checked' : '' }} value="{{ $header['top']['show_compare'] }}" type="checkbox" id="show-compare">
                        <label for="show-compare" class="cr"></label>
                    </div>
                </div>
            </div>
            <div class="form-group row">
                <label for="meta_title" class="col-sm-4 text-left col-form-label ">{{ __('Show Currency') }}</label>
                <div class="col-sm-6 -mt-6">
                    <input type="hidden" name="{{ $layout }}_template_header[top][show_currency]" value="0">
                    <div class="switch switch-bg d-inline m-r-10">
                        <input type="checkbox" name="{{ $layout }}_template_header[top][show_currency]" {{ $header['top']['show_currency'] ? 'checked' : '' }} value="{{ $header['top']['show_currency'] }}" id="show-currency">
                        <label for="show-currency" class="cr"></label>
                    </div>
                </div>
            </div>

            <div class="form-group row">
                <label for="meta_title" class="col-sm-4 text-left col-form-label ">{{ __('Show Language') }}</label>
                <div class="col-sm-6 -mt-6">
                    <input type="hidden" name="{{ $layout }}_template_header[top][show_language]" value="0">
                    <div class="switch switch-bg d-inline m-r-10">
                        <input type="checkbox" name="{{ $layout }}_template_header[top][show_language]" {{ $header['top']['show_language'] ? 'checked' : '' }} value="{{ $header['top']['show_language'] }}" id="show-language">
                        <label for="show-language" class="cr"></label>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
