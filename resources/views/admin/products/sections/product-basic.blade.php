
<div id="item-edit-container">
    <div id="home" class="card section">
        <div class="card-h pt-24p pl-3-res flex flex-row">
            <div class="d-flex justify-content-between">
            <h4 class="basis-1/4"> <a class="text-dark" href="{{ str_contains(url()->current(), '/admin') ? route('product.index') : route('vendor.products') }}">{{ __('Product') }} </a> /
                <span
                    class="f-13">{{ isset($product) ? __('Edit :x', ['x' => __('Product')]) : __('Create :x', ['x' => __('Product')]) }}</span>
            </h4>
        </div>
            @if($vendor_role->slug == 'super-admin' ||(isset($gpt_chat) && $gpt_chat->payment_status == 'Paid' && \Carbon\Carbon::parse($gpt_chat->trial_period)->isFuture()))
            <div class="basis-1/4 mb-3">
                <button class="btn btn-outline-primary-cool mb-0 custom-btn-small update-product rounded-3"><span class="fa fa-plus"> &nbsp;</span>{{ __(':x', ['x' => __('AI assistant')]) }}</button>
            </div>
            @endif

            <div class="d-none m-2 f-16" id="product-info">
                <span>
                    In this example, when creating a product card, specific essential fields are marked with an asterisk, indicating they are mandatory. If any of these mandatory fields are left blank, the product entry will be automatically placed in a draft status and will not be visible to customers. This ensures that all crucial product information is provided before it can be displayed to potential buyers.
                </span>
            </div>
        </div>

        <div class="table-border-style blockable pb-11p">
            <div class="row form-tabs pb-20-res">
                <div class="col-md-12 mt-7p" id="myTabContent">
                    <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                        <div class="row">
                            <div class="col-md-12 p-1">
                                <div class="card-border">
                                    <div class="card-body px-3-res px-32p">
                                        <div class="form-group row">
                                            <label for="name"
                                                class="label-title col-md-2 control-label js-event-add-star-for-name">{{ __('Name') }}
                                                <span class="red-star js-event-star" data-star-item="name">*</span>
                                            </label>
                                            <div class="col-md-10">
                                                <input type="text" placeholder="{{ __('Name') }}"
                                                    class="form-control inputFieldDesign" id="item_name" name="name"
                                                    value="{{ isset($product) ? $product->name : '' }}"  maxlength="250">
                                                <div
                                                    class="align-items-center mt-12p permalink-section close-parent {!! isset($product) ? ' d-md-flex flex-wrap ' : 'd-none' !!}">
                                                    <span class="color-2c">{{ __('Permalink') }}:</span>
                                                    <a class="m-change {{ languageDirection() == 'ltr' ? 'ms-1' : 'me-1' }} preview-link word-break" target="_blank"
                                                        href="{{ isset($product) ? route('site.productDetails', ['slug' => $product->slug]) : '' }}"
                                                        data-url="{{ url('/products') }}">{{ url('/products') }}/<span
                                                            class="permalink-msg"></span>
                                                    </a>
                                                    <input
                                                        class="border-0 edit-input bg-white edit-permalink customs-permalink d-none"
                                                        type="text" disabled
                                                        value="{{ isset($product) ? $product->slug : '' }}" />
                                                    <a
                                                        class="options-add px-2 t-10-res {{ languageDirection() == 'ltr' ? 'ms-1' : 'me-1' }} f-12 edit-button bg-white">
                                                        {{ __('Edit') }}
                                                    </a>
                                                    <a
                                                        class="btn-add save-button save-permalink">{{ __('Ok') }}</a>
                                                    <a
                                                        class="cancel-button f-14 font-weight-500 color-2c {{ languageDirection() == 'ltr' ? 'ms-2' : 'me-2' }} cursor-pointer border-b-2c">{{ __('Cancel') }}</a>
                                                </div>
                                            </div>
                                        </div>

                                        @include('../admin/layouts.includes.categories', ['categories' => $categories])
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
