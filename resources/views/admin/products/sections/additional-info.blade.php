<div class="card blockable">
    <div class="order-sec-head cursor-pointer d-flex justify-content-between align-items-center border-bottom px-3 head-click" data-bs-toggle="collapse" href="#additional_info">
        <span class="add-title text-lg">{{ __('Additional Info') }}</span>
            <span class="toggle-btn mt-0 arrow-circle-icon icon-up_circle_icon {{ languageDirection() == 'ltr' ? 'ms-3' : 'me-3' }}">
            </span>
    </div>

    <div id="additional_info" class="mini-form-holder form-group row px-7 mb-0 collapse show">
        <div class="col-md-12">
            <div class="mx-8p">
                <label for="brand" class="sp-title mt-20p">{{ __('Brand') }}</label>
                <select class="form-control select2clearable" name="brand_id">
                    <option value="">{{ __('Select Brand') }}</option>
                    @foreach ($brands as $brand)
                        <option value="{{ $brand->id }}"
                            {{ isset($product) && $product->brand_id == $brand->id ? 'selected' : '' }}>
                            {{ $brand->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        @if ($isAdmin)
        <div class="col-md-12">
            <div class="mx-8p">
                <label for="vendor" class="sp-title mt-16p">{{ __('Vendor') }}</label>
                <select class="form-control select2clearable sl_common_bx" name="vendor_id" id="vendor_id">
                    <option value="">{{ __('Select Vendor') }}</option>
                    @foreach ($vendors as $vendor)
                        <option value="{{ $vendor->id }}"
                            {{ isset($product) && $product->vendor_id == $vendor->id ? 'selected' : '' }}>
                            {{ $vendor->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        @endif

        <div class="d-flx {{ languageDirection() == 'ltr' ? 'ms-2' : 'me-2' }} align-items-center b-res t-25-res pb-25p">
            <a class="btn-confirms save-brand-info rounded-3">{{ __('Save') }}</a>
        </div>
    </div>


</div>
