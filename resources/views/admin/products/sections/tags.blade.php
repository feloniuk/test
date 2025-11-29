<div class="card mini-form-holder">
    <div class="order-sec-head cursor-pointer d-flex justify-content-between align-items-center px-3 head-click" href="#Product_Taged"
        aria-expanded="false" data-bs-toggle="collapse">
        <span class="add-title text-lg">{{ __('Product Tags') }}</span>
          <span class="toggle-btn mt-0 arrow-circle-icon icon-up_circle_icon {{ languageDirection() == 'ltr' ? 'ms-3' : 'me-3' }}">
          </span>
    </div>

    <div id="Product_Taged" class="form-group mb-0 collapse show blockable border-top pb-4p">
        <div class="mt-20p mx-3 d-flx justify-content-between">
            <div>
                <input type="hidden" name="has-tags" value="1">
                <select class="form-control select-ajax-tags" multiple="multiple" name="product_tags[]">
                    @isset($tags)
                        @foreach ($tags as $tagId => $tagName)
                            <option value="{{ $tagId }}" selected>{{ $tagName }}</option>
                        @endforeach
                    @endisset
                </select>
            </div>
        </div>
        <p class="sp-tag mt-14p mx-3"></p>
    </div>
</div>
