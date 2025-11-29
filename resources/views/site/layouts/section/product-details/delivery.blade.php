<div class="border rounded-md border-black mt-2 md:mt-0">
    <div class="px-2">
        @if(!$product->isVirtual() && !$product->isExternalProduct() && !$product->isGroupedProduct())
        <div class="py-3">
            <p class="font-bold dm-bold text-17 text-gray-12 text-center underline">{{ __('Delivery Options') }}</p>
        </div>
        <a class="flex title-font font-medium text-gray-900">
            <div>
                <svg width="16" height="18" viewBox="0 0 16 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M8 2C4.68629 2 2 4.68629 2 8C2 10.1458 3.09211 11.9159 4.45503 13.2906C5.77773 14.6248 7.27659 15.5032 8 15.8837C8.72341 15.5032 10.2223 14.6248 11.545 13.2906C12.9079 11.9159 14 10.1458 14 8C14 4.68629 11.3137 2 8 2ZM0 8C0 3.58172 3.58172 0 8 0C12.4183 0 16 3.58172 16 8C16 10.8706 14.5326 13.1178 12.9653 14.6987C11.397 16.2805 9.64481 17.2838 8.85847 17.6917C8.31691 17.9726 7.68309 17.9726 7.14153 17.6917C6.35519 17.2838 4.60299 16.2805 3.03474 14.6987C1.46741 13.1178 0 10.8706 0 8ZM8 6C6.89543 6 6 6.89543 6 8C6 9.10457 6.89543 10 8 10C9.10457 10 10 9.10457 10 8C10 6.89543 9.10457 6 8 6ZM4 8C4 5.79086 5.79086 4 8 4C10.2091 4 12 5.79086 12 8C12 10.2091 10.2091 12 8 12C5.79086 12 4 10.2091 4 8Z" fill="#00B14F" />
                </svg>
            </div>
            <p id="address-view" class="show-address -mt-0.5 hover:text-orange-500 cursor-pointer transition-all rtl-direction-space-location text-gray-10 roboto-medium font-medium text-13 {{ languageDirection() == 'ltr' ? 'ml-4' : 'mr-4' }}">
{{--                @if(!empty($defaultAddresses))--}}
{{--                 {{ optional($defaultAddresses->geoLocalCountry)->name }}, {{ optional($defaultAddresses->geoLocalState)->name }}, {{ $defaultAddresses->city }}--}}
{{--                @else--}}
{{--                    {{ __('Please select one') }}--}}
{{--                @endif--}}
            </p>
        </a>
        <div>
            <div class="-mt-1 wrap {{ languageDirection() == 'ltr' ? 'ml-8' : 'mr-8' }}">
                <a class="text-gray-12 cursor-pointer change-toggle-button dm-bold font-bold text-11 border-gray-12 border-b">{{ __('Change') }}</a>
                <div class="delivery-content z-30">
                    <p class="text-gray-12 text-sm roboto-medium font-medium px-5 flex my-2">
                        <span class="flex cursor-pointer view-country"></span>
                        <span class="flex cursor-pointer view-state"></span>
                        <span class="flex cursor-pointer view-city"></span>
                    </p>
                    <div>
                        <div class="country-list" id="addressForm">
                            <div class="search-country relative">
                                <svg class="absolute {{ languageDirection() == 'ltr' ? 'right-7' : 'left-7 neg-transition-scale' }} top-7 bg-white" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M7.11111 1.77778C4.16559 1.77778 1.77778 4.16559 1.77778 7.11111C1.77778 10.0566 4.16559 12.4444 7.11111 12.4444C10.0566 12.4444 12.4444 10.0566 12.4444 7.11111C12.4444 4.16559 10.0566 1.77778 7.11111 1.77778ZM0 7.11111C0 3.18375 3.18375 0 7.11111 0C11.0385 0 14.2222 3.18375 14.2222 7.11111C14.2222 11.0385 11.0385 14.2222 7.11111 14.2222C3.18375 14.2222 0 11.0385 0 7.11111Z" fill="#898989" />
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M11.816 11.8159C12.1631 11.4688 12.726 11.4688 13.0731 11.8159L15.7398 14.4826C16.0869 14.8297 16.0869 15.3925 15.7398 15.7396C15.3926 16.0868 14.8298 16.0868 14.4827 15.7396L11.816 13.073C11.4689 12.7258 11.4689 12.163 11.816 11.8159Z" fill="#898989" />
                                </svg>
                                <input type="text" placeholder="{{ __('Search your country') }}" class="h-10 w-60 {{ languageDirection() == 'ltr' ? 'pr-10' : 'pl-10 text-right' }} m-4 rounded-sm border-gray-2 roboto-medium text-sm text-gray-10 font-normal search-name-country">
                            </div>

                            <ul class="list list-country text-gray-10 text-sm list-select font-medium roboto-medium mt-4 delivery-scrollbar overflow-y-scroll h-60 mx-3 w-60" id="country">

                            </ul>

                        </div>
                        <div class="state-list hidden">
                            <div class="search-state relative">
                                <svg class="absolute {{ languageDirection() == 'ltr' ? 'right-7' : 'left-7 neg-transition-scale' }} top-7 bg-white" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M7.11111 1.77778C4.16559 1.77778 1.77778 4.16559 1.77778 7.11111C1.77778 10.0566 4.16559 12.4444 7.11111 12.4444C10.0566 12.4444 12.4444 10.0566 12.4444 7.11111C12.4444 4.16559 10.0566 1.77778 7.11111 1.77778ZM0 7.11111C0 3.18375 3.18375 0 7.11111 0C11.0385 0 14.2222 3.18375 14.2222 7.11111C14.2222 11.0385 11.0385 14.2222 7.11111 14.2222C3.18375 14.2222 0 11.0385 0 7.11111Z" fill="#898989" />
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M11.816 11.8159C12.1631 11.4688 12.726 11.4688 13.0731 11.8159L15.7398 14.4826C16.0869 14.8297 16.0869 15.3925 15.7398 15.7396C15.3926 16.0868 14.8298 16.0868 14.4827 15.7396L11.816 13.073C11.4689 12.7258 11.4689 12.163 11.816 11.8159Z" fill="#898989" />
                                </svg>
                                <input type="text" placeholder="{{ __('Search your state') }}" class="h-10 w-60 {{ languageDirection() == 'ltr' ? 'pr-10' : 'pl-10 text-right' }} m-4 rounded-sm border-gray-2 roboto-medium text-sm text-gray-10 font-normal search-name-state">
                            </div>
                            <ul class="list list-state text-gray-10 text-sm list-select font-medium roboto-medium mt-4 delivery-scrollbar overflow-y-scroll h-60 mx-3" id="state">

                            </ul>
                        </div>
                        <div class="city-list hidden">
                            <div class="search-city relative">
                                <svg class="absolute {{ languageDirection() == 'ltr' ? 'right-7' : 'left-7 neg-transition-scale' }} top-7 bg-white" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16"fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M7.11111 1.77778C4.16559 1.77778 1.77778 4.16559 1.77778 7.11111C1.77778 10.0566 4.16559 12.4444 7.11111 12.4444C10.0566 12.4444 12.4444 10.0566 12.4444 7.11111C12.4444 4.16559 10.0566 1.77778 7.11111 1.77778ZM0 7.11111C0 3.18375 3.18375 0 7.11111 0C11.0385 0 14.2222 3.18375 14.2222 7.11111C14.2222 11.0385 11.0385 14.2222 7.11111 14.2222C3.18375 14.2222 0 11.0385 0 7.11111Z" fill="#898989" />
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M11.816 11.8159C12.1631 11.4688 12.726 11.4688 13.0731 11.8159L15.7398 14.4826C16.0869 14.8297 16.0869 15.3925 15.7398 15.7396C15.3926 16.0868 14.8298 16.0868 14.4827 15.7396L11.816 13.073C11.4689 12.7258 11.4689 12.163 11.816 11.8159Z" fill="#898989" />
                                </svg>
                                <input type="text" placeholder="{{ __('Search your city') }}" class="h-10 w-60 {{ languageDirection() == 'ltr' ? 'pr-10' : 'pl-10 text-right' }} m-4 rounded-sm border-gray-2 roboto-medium text-sm text-gray-10 font-normal search-name-city">
                            </div>
                            <ul class="list list-city text-gray-10 text-sm list-select font-medium roboto-medium mt-4 delivery-scrollbar overflow-y-scroll h-60 mx-3" id="city">

                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="border-b pb-4">
            <div>
                <a class="flex title-font font-medium items-center md:justify-start text-gray-900 mt-18p">

                    <div>
                        <svg width="22" height="14" viewBox="0 0 22 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M7.3631 12.8182C7.84532 12.8182 8.30778 12.6266 8.64875 12.2857C8.98973 11.9447 9.18129 11.4822 9.18129 11C9.18129 10.5178 8.98973 10.0553 8.64875 9.71436C8.30778 9.37338 7.84532 9.18182 7.3631 9.18182C6.88089 9.18182 6.41843 9.37338 6.07745 9.71436C5.73648 10.0553 5.54492 10.5178 5.54492 11C5.54492 11.4822 5.73648 11.9447 6.07745 12.2857C6.41843 12.6266 6.88089 12.8182 7.3631 12.8182V12.8182Z" stroke="#ff6e26" stroke-width="1.5" stroke-miterlimit="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M16.4549 12.8182C16.9371 12.8182 17.3996 12.6266 17.7405 12.2857C18.0815 11.9447 18.2731 11.4822 18.2731 11C18.2731 10.5178 18.0815 10.0553 17.7405 9.71436C17.3996 9.37338 16.9371 9.18182 16.4549 9.18182C15.9727 9.18182 15.5102 9.37338 15.1693 9.71436C14.8283 10.0553 14.6367 10.5178 14.6367 11C14.6367 11.4822 14.8283 11.9447 15.1693 12.2857C15.5102 12.6266 15.9727 12.8182 16.4549 12.8182V12.8182Z" stroke="#ff6e26" stroke-width="1.5" stroke-miterlimit="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M9.22727 11H13.7273V1.54545C13.7273 1.40079 13.6698 1.26205 13.5675 1.15976C13.4652 1.05747 13.3265 1 13.1818 1H1" stroke="#ff6e26" stroke-width="1.5" stroke-linecap="round" />
                            <path d="M5.22745 11H3.36381C3.29218 11 3.22126 10.9859 3.15508 10.9585C3.0889 10.9311 3.02877 10.8909 2.97812 10.8402C2.92747 10.7896 2.88729 10.7295 2.85988 10.6633C2.83247 10.5971 2.81836 10.5262 2.81836 10.4545V6" stroke="#ff6e26" stroke-width="1.5" stroke-linecap="round" />
                            <path d="M1.90918 3.72729H5.54554" stroke="#ff6e26" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M13.7275 3.72729H18.8275C18.933 3.72732 19.0361 3.7579 19.1246 3.81534C19.213 3.87278 19.2828 3.95461 19.3257 4.05093L20.953 7.71275C20.984 7.78228 21.0001 7.85753 21.0003 7.93366V10.4546C21.0003 10.5262 20.9862 10.5971 20.9587 10.6633C20.9313 10.7295 20.8912 10.7896 20.8405 10.8403C20.7899 10.8909 20.7297 10.9311 20.6635 10.9585C20.5974 10.9859 20.5264 11 20.4548 11H18.7275" stroke="#ff6e26" stroke-width="1.5" stroke-linecap="round" />
                            <path d="M13.7275 11H14.6366" stroke="#ff6e26" stroke-width="1.5" stroke-linecap="round" />
                        </svg>
                    </div>
                   @php
                           $shippingDetails = \App\Models\Product::getMaxShipping($id);
                  @endphp
                    <div class="flex justify-between items-center w-full">
                        <span class="hover:text-orange-500 cursor-pointer transition-all rtl-direction-space-location text-gray-12 text-15 dm-bold font-bold {{ languageDirection() == 'ltr' ? 'ml-2.5' : 'mr-2.5' }}" id="shipping-name">{{ $shippingDetails['name'] ?? __('Free Shipping') }}
                        </span>
                        <p class="font-bold dm-bold text-gray-12 text-15" id="shippingAmount"> {{ isset($shippingDetails['amount']) ? formatNumber($shippingDetails['amount']) : formatNumber(0) }} </p>
                    </div>
                </a>
                <div class="flex justify-between">
                    @if(!empty($estimated_delivery))
                    <p class="mx-4 mt-0.5 text-sm text-gray-10 roboto-medium font-medium {{ languageDirection() == 'ltr' ? 'ml-8' : 'mr-8' }}">{{ $estimated_delivery }} {{ $estimated_delivery_unit }}</p>
                    @endif
                </div>
                <div class="border-b pb-4">
                    <div>
                        <a class="flex title-font font-medium items-center md:justify-start text-gray-900 mt-18p">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 640 512" transform="scale(-1, 1)"><path d="M0 48C0 21.5 21.5 0 48 0H368c26.5 0 48 21.5 48 48V96h50.7c17 0 33.3 6.7 45.3 18.7L589.3 192c12 12 18.7 28.3 18.7 45.3V256v32 64c17.7 0 32 14.3 32 32s-14.3 32-32 32H576c0 53-43 96-96 96s-96-43-96-96H256c0 53-43 96-96 96s-96-43-96-96H48c-26.5 0-48-21.5-48-48V48zM416 256H544V237.3L466.7 160H416v96zM160 464a48 48 0 1 0 0-96 48 48 0 1 0 0 96zm368-48a48 48 0 1 0 -96 0 48 48 0 1 0 96 0zM257 95c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l39 39H96c-13.3 0-24 10.7-24 24s10.7 24 24 24H262.1l-39 39c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l80-80c9.4-9.4 9.4-24.6 0-33.9L257 95z"/></svg>
                            </div>
                            <div class="flex justify-between items-center w-full">
                        <span class="hover:text-orange-500 cursor-pointer transition-all rtl-direction-space-location text-gray-12 text-15 dm-bold font-bold {{ languageDirection() == 'ltr' ? 'ml-2.5' : 'mr-2.5' }}" id="shipping-name">{{ $product->shipping_refund  }}
                        </span>
                            </div>
                        </a>
{{--                        <div class="flex justify-between">--}}
{{--                            <p class="mx-4 mt-0.5 text-sm text-gray-10 roboto-medium font-medium {{ languageDirection() == 'ltr' ? 'ml-8' : 'mr-8' }}">{{ $estimated_delivery }} {{ $estimated_delivery_unit }}</p>--}}
{{--                        </div>--}}
                    </div>
                </div>
            </div>
        </div>
        @endif
        <div class="my-4">
            @if(!$product->isGroupedProduct())
            <div>
                <p class="font-bold dm-bold text-base text-gray-12">{{ __('Warranty') }}</p>
            </div>
            @if (!empty($warranty_policy))

                <a class="flex title-font font-medium items-center md:justify-start text-gray-900 mt-5">
                    <div>
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M9.00002 1C9.00002 0.447715 9.44773 0 10 0C12.3136 0 14.5555 0.802193 16.3439 2.2699C18.1323 3.7376 19.3565 5.78 19.8079 8.0491C20.2592 10.3182 19.9098 12.6736 18.8192 14.714C17.7286 16.7543 15.9643 18.3534 13.8268 19.2388C11.6894 20.1242 9.3111 20.241 7.09717 19.5694C4.88323 18.8978 2.97066 17.4793 1.68532 15.5557C0.399978 13.6321 -0.1786 11.3222 0.0481687 9.01982C0.274937 6.71741 1.29302 4.56486 2.92895 2.92893C3.31947 2.53841 3.95264 2.53841 4.34316 2.92893C4.73369 3.31945 4.73369 3.95262 4.34316 4.34314C3.03442 5.65189 2.21995 7.37393 2.03854 9.21586C1.85712 11.0578 2.31998 12.9056 3.34826 14.4446C4.37653 15.9835 5.90659 17.1182 7.67774 17.6555C9.44888 18.1928 11.3515 18.0993 13.0615 17.391C14.7714 16.6828 16.1829 15.4035 17.0554 13.7712C17.9279 12.1389 18.2074 10.2546 17.8463 8.43928C17.4852 6.624 16.5059 4.99008 15.0752 3.81592C13.6444 2.64175 11.8509 2 10 2C9.44773 2 9.00002 1.55228 9.00002 1Z" fill="#ff6e26" />
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M3.29304 3.29289C3.68357 2.90237 4.31673 2.90237 4.70726 3.29289L10.7073 9.29289C11.0978 9.68342 11.0978 10.3166 10.7073 10.7071C10.3167 11.0976 9.68357 11.0976 9.29304 10.7071L3.29304 4.70711C2.90252 4.31658 2.90252 3.68342 3.29304 3.29289Z" fill="#ff6e26" />
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M10 0C10.5523 0 11 0.447715 11 1V3C11 3.55228 10.5523 4 10 4C9.44772 4 9 3.55228 9 3V1C9 0.447715 9.44772 0 10 0Z" fill="#ff6e26" />
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M20 10C20 10.5523 19.5523 11 19 11L17 11C16.4477 11 16 10.5523 16 10C16 9.44772 16.4477 9 17 9L19 9C19.5523 9 20 9.44772 20 10Z" fill="#ff6e26" />
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M10 16C10.5523 16 11 16.4477 11 17V19C11 19.5523 10.5523 20 10 20C9.44772 20 9 19.5523 9 19V17C9 16.4477 9.44772 16 10 16Z" fill="#ff6e26" />
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M4 10C4 10.5523 3.55228 11 3 11L1 11C0.447715 11 -6.78525e-08 10.5523 -4.37114e-08 10C-1.95703e-08 9.44772 0.447715 9 1 9L3 9C3.55228 9 4 9.44772 4 10Z"
                                fill="#ff6e26" />
                        </svg>
                    </div>
                    <span class="hover:text-orange-500 cursor-pointer transition-all rtl-direction-space-location text-gray-12 text-15 dm-bold font-bold {{ languageDirection() == 'ltr' ? 'ml-2.5' : 'mr-2.5' }}">{{ $warranty_period . __(' (Months)') }}</span>
                </a>
                <div id="policy-details">
                    <div id="policy-details-section" class="overflow-hidden relative policy-full-details">
                        @if (strlen($warranty_policy) > 30)
                            <p class="mx-4 text-sm text-gray-10 roboto-medium font-medium mt-1 {{ languageDirection() == 'ltr' ? 'ml-8' : 'mr-8' }}" title="{{ $warranty_policy }}">{{ trimWords($warranty_policy, 28) }}</p>
                        @else
                            <p class="mx-4 text-sm text-gray-10 roboto-medium font-medium mt-1 {{ languageDirection() == 'ltr' ? 'ml-8' : 'mr-8' }}">{{ $warranty_policy }}</p>
                        @endif
                    </div>
                </div>
            @endif
            <a class="flex title-font font-medium items-center md:justify-start text-gray-900 mt-18p">
                <div>
                    <svg width="18" height="21" viewBox="0 0 18 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M15.712 3.78862L9.78784 1.24968C9.28474 1.03406 8.71526 1.03406 8.21216 1.24968L2.28797 3.78862C1.47806 4.13572 0.990735 4.972 1.08804 5.84777L1.73939 11.7099C1.93906 13.5069 2.8263 15.157 4.21529 16.3144L7.71963 19.2347C8.46132 19.8528 9.53868 19.8528 10.2804 19.2347L13.7847 16.3144C15.1737 15.157 16.0609 13.5069 16.2606 11.7099L16.912 5.84777C17.0093 4.972 16.5219 4.13572 15.712 3.78862Z" stroke="#dc2626" stroke-width="2" stroke-linecap="round" />
                    </svg>
                </div>
                <span class="hover:text-orange-500 cursor-pointer transition-all rtl-direction-space-location text-gray-12 text-15 dm-bold font-bold {{ languageDirection() == 'ltr' ? 'ml-2.5' : 'mr-2.5' }}"> {{ __('Warranty') }}: <span class="text-15 text-gray-10 {{ languageDirection() == 'ltr' ? 'ml-0.5' : 'mr-0.5' }} dm-sans font-medium">{{ (!empty($warranty_type) && $warranty_type != 'Default 15 days') ? $warranty_type : __('15 days') }}</span>
                </span>
            </a>
            @endif
            @if(is_array($gateways) && count($gateways) > 0)
            <a class="flex title-font font-medium items-center md:justify-start text-gray-900 mt-5">
                <div>
                    <svg width="20" height="15" viewBox="0 0 20 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M4.93417 2.43991e-06C4.95604 3.63201e-06 4.97799 4.8241e-06 5 4.8241e-06L15.0658 2.43991e-06C15.9523 -4.73896e-05 16.7161 -9.01893e-05 17.3278 0.0821453C17.9833 0.170277 18.6117 0.369022 19.1213 0.878684C19.631 1.38835 19.8297 2.0167 19.9179 2.67221C20.0001 3.28388 20.0001 4.0477 20 4.9342V10.0658C20.0001 10.9523 20.0001 11.7161 19.9179 12.3278C19.8297 12.9833 19.631 13.6117 19.1213 14.1213C18.6117 14.631 17.9833 14.8297 17.3278 14.9179C16.7161 15.0001 15.9523 15.0001 15.0658 15H4.93417C4.04769 15.0001 3.28387 15.0001 2.67221 14.9179C2.0167 14.8297 1.38835 14.631 0.878684 14.1213C0.369022 13.6117 0.170277 12.9833 0.0821453 12.3278C-9.01893e-05 11.7161 -4.73896e-05 10.9523 2.43991e-06 10.0658L4.8241e-06 5C4.8241e-06 4.97799 3.63201e-06 4.95604 2.43991e-06 4.93417C-4.73896e-05 4.04769 -9.01893e-05 3.28387 0.0821453 2.67221C0.170277 2.0167 0.369022 1.38835 0.878684 0.878684C1.38835 0.369022 2.0167 0.170277 2.67221 0.0821453C3.28387 -9.01893e-05 4.04769 -4.73896e-05 4.93417 2.43991e-06ZM2.93871 2.06431C2.50497 2.12263 2.36902 2.21677 2.2929 2.2929C2.21677 2.36902 2.12263 2.50497 2.06431 2.93871C2.00213 3.40122 2 4.02893 2 5V10C2 10.9711 2.00213 11.5988 2.06431 12.0613C2.12263 12.495 2.21677 12.631 2.2929 12.7071C2.36902 12.7832 2.50497 12.8774 2.93871 12.9357C3.40122 12.9979 4.02893 13 5 13H15C15.9711 13 16.5988 12.9979 17.0613 12.9357C17.495 12.8774 17.631 12.7832 17.7071 12.7071C17.7832 12.631 17.8774 12.495 17.9357 12.0613C17.9979 11.5988 18 10.9711 18 10V5C18 4.02893 17.9979 3.40122 17.9357 2.93871C17.8774 2.50497 17.7832 2.36902 17.7071 2.2929C17.631 2.21677 17.495 2.12263 17.0613 2.06431C16.5988 2.00213 15.9711 2 15 2H5C4.02893 2 3.40122 2.00213 2.93871 2.06431Z" fill="#00B14F" />
                        <path fill-rule="evenodd" clip-rule="evenodd "d="M4 10C4 9.44772 4.44772 9 5 9H5.01C5.56228 9 6.01 9.44772 6.01 10C6.01 10.5523 5.56228 11 5.01 11H5C4.44772 11 4 10.5523 4 10Z" fill="#00B14F" />
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M1 6C1 5.44772 1.44772 5 2 5H19C19.5523 5 20 5.44772 20 6C20 6.55228 19.5523 7 19 7H2C1.44772 7 1 6.55228 1 6Z" fill="#00B14F" />
                    </svg>
                </div>
                <span class="hover:text-orange-500 cursor-pointer transition-all rtl-direction-space-location text-gray-12 text-15 dm-bold font-bold {{ languageDirection() == 'ltr' ? 'ml-2.5' : 'mr-2.5' }}">{{ __('Secure Online Payment') }}
                </span>
            </a>
            @endif
        </div>
    </div>
</div>
