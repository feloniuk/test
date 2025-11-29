 @php
    $catId = 0;
    $specificCat = 0;
    $specificSubCat = 1;
@endphp
<div class="ajax-loader">
    <img src="{{ asset('dist/img/loader/loader.gif') }}"
         class="img-responsive" />
</div>
<div class="form-group row form-h mt-25p">
    <label for="category_id"
           class="col-md-2 label-title control-label js-event-add-star-for-cat-id">{{ __('Category') }}</label>
    <div class="col-md-10 relative">
        <input class="form-control inputFieldDesign" id="custom-show"
               placeholder="{{ __('Select Category') }}"
               value="{{ $parentCategory ?? null }}" autocomplete="off">

        <div class="Content">
            <div class="d-flex">
                <div class="drop-main custom-scroll shadow-sm" id="myDIV">
                    <ul class="Menu -vertical">
                        <div class="input-group p-2">
                            <input
                                class="form-control border m-border input-height category-search {{ languageDirection() == 'ltr' ? 'border-end-0' : 'border-start-0' }}"
                                type="search"
                                placeholder="{{ __('Search') }}"
                                data-seId={{ $catId }}>
                            <span class="input-group-append input-height">
                                <button
                                    class="btn text-secondary bg-white border input-height {{ languageDirection() == 'ltr' ? ' border-start-0 rounded-end' : 'border-end-0 rounded-start' }}"
                                    type="button">
                                    <div class="icon-height">
                                        <i class="fa fa-search"></i>
                                    </div>
                                </button>
                            </span>
                        </div>
                        <div class="custom-overflow" id="categorySearchDiv-{{ $catId++ }}">
                        @foreach ($categories as $category)
                            @if (count($category->childrenCategories))
                            <li class="-hasSubmenu category-list categorySearchDiv-{{ $specificCat }}"
                                id="list-{{ $category->id }}"
                                data-catId="{{ $category->id }}"
                                data-name="{{ $category->name }}">
                                <a
                                    href="javascript:void(0)">{{ wrapIt($category->name, 20, ['columns' => 3, 'trim' => true, 'trimLength' => 25]) }}</a>
                                <ul>
                                    <div class="input-group p-2">
                                        <input
                                            class="form-control {{ languageDirection() == 'ltr' ? 'border-end-0' : 'border-start-0' }} border m-border input-height category-search"
                                            type="search"
                                            placeholder="{{ __('Search') }}"
                                            data-seId={{ $catId }}>
                                        <span
                                            class="input-group-append input-height">
                                            <button
                                                class="btn text-secondary bg-white {{ languageDirection() == 'ltr' ? ' border-start-0 rounded-end' : 'border-end-0 rounded-start' }} input-height border ms-n5"
                                                type="button">
                                                <div
                                                    class="icon-height">
                                                    <i
                                                        class="fa fa-search"></i>
                                                </div>
                                            </button>
                                        </span>
                                    </div>
                                    <div class="custom-overflow" id="categorySearchDiv-{{ $catId++ }}">

                                    </div>
                                </ul>
                            </li>
                                                                        @else
                            <li class="category-list clicked categorySearchDiv-{{ $specificCat }}"
                                id="list-{{ $category->id }}"
                                data-catId="{{ $category->id }}"
                                data-name="{{ $category->name }}">
                                <a
                                    href="javascript:void(0)">{{ wrapIt($category->name, 20, ['columns' => 3, 'trim' => true, 'trimLength' => 25]) }}</a>
                            </li>
                            @endif
                        @endforeach
                        </div>
                    </ul>

                    <nav aria-label="breadcrumb"
                         class="mt-2 current-section">
                        <ol class="breadcrumb custom-breadcrumb text-sm">
                            <span
                                class="inline-block {{ languageDirection() == 'ltr' ? 'me-2' : 'ms-2' }}">{{ __('Current section') }}:
                            </span>
                        </ol>
                    </nav>

                    <div class="d-flx align-items-center">
                        <a class="btn-confirms h-33p w-88p" disabled
                           id="categorySubmit">{{ __('Confirm') }}</a>
                        <a class="btn-add"
                           id="categoryCancel">{{ __('Cancel') }}</a>
                        <a class="f-14 color-2c {{ languageDirection() == 'ltr' ? 'ms-2' : 'me-2' }} text-black cursor-pointer font-weight-500"
                           id="categoryClear">{{ __('Clear') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<input type="hidden" name="category_id" id="category_id"
       value="{{ isset($product) ? optional($product->productCategory)->category_id ?? 1 : 1 }}">
