@foreach ($order->order_details as $orderDetail)
    <div id="order-{{ $orderDetail->id }}" class="border my-5 rounded vendor-parent mx-1.5 md:mx-0 vendor-parent__styles"
        data-order-id="{{ $orderDetail->id }}" data-created-at="{{ $orderDetail->created_at }}">
        <?php
        [$r, $g, $b] = sscanf($orderDetail->orderStatus->color, '#%02x%02x%02x');
        ?>
        <div class="vendor-area rounded-t px-5 py-1 flex items-center {{-- justify-between --}} shop-box bg-gray-11">
            <label class="flex items-center c-check">
                <span class="ml-3 text-sm dm-sans font-medium text-gray-12"
                    style="color: {{ $orderDetail->orderStatus->color }}; background: rgba({{ $r . ',' . $g . ',' . $b . ', 0.1' }});">
                    {{ $orderDetail->orderStatus->name }}
                </span>
            </label>
            @if ($orderDetail->order_status_id == 1)
                <div class="billing-information-container">
                    <div class="order-detail">
                        <div class="timer" data-created-at="{{ $orderDetail->created_at }}" style="color: red"></div>
                    </div>
                </div>
            @endif
            @php
                $currentTime = \Illuminate\Support\Carbon::now();
                $hoursDiff = $orderDetail->created_at->diffInHours($currentTime);
            @endphp


            <p class="font-16 text-black dm-sans ml-auto">
                {{ __('Order date:') }} {{ $orderDetail->created_at->format('H:i, d M, Y') }}<br>
                {{ __('Order ID:') }} {{ $orderDetail->code_id }}
            </p>
            <span class="ml-auto flex items-center">
                <form action="{{ route('site.orderDetails', ['reference' => $order->reference]) }}" method="GET"
                    target="_blank">
                    @csrf
                    <input type="hidden" name="detail_id" value="{{ $orderDetail->id }}">
                    <button
                        class="btn btn-xs ml-3 text-black font-bold py-2 px-4 rounded flex items-center text-blue-900"
                        type="submit" target="_blank">{{ __('Order Details') }}
                        <span class="ml-2">
                            <svg width="15" height="15" viewBox="0 0 19 19" fill="none"
                                xmlns="http://www.w3.org/2000/svg" class="external-link neg-transition-scale">
                                <path class="outer" fill-rule="evenodd" clip-rule="evenodd"
                                    d="M3.90036 3.04616C4.39908 3.00096 5.04698 3 6 3C6.55229 3 7 2.55229 7 2C7 1.44772 6.55229 1 6 1L5.95396 1C5.05849 0.999985 4.31952 0.999972 3.71983 1.05432C3.09615 1.11085 2.52564 1.23242 2 1.5359C1.39192 1.88697 0.886973 2.39192 0.535898 3C0.232418 3.52564 0.11085 4.09615 0.0543234 4.71983C-2.83718e-05 5.31953 -1.50204e-05 6.05851 2.38419e-07 6.95399V12.0705C-3.60012e-05 13.4247 -6.65188e-05 14.5413 0.118752 15.4251C0.243496 16.3529 0.515463 17.1723 1.17157 17.8284C1.82768 18.4845 2.64711 18.7565 3.57494 18.8812C4.4587 19.0001 5.57532 19 6.92946 19H12.046C12.9415 19 13.6805 19 14.2802 18.9457C14.9039 18.8892 15.4744 18.7676 16 18.4641C16.6081 18.113 17.113 17.6081 17.4641 17C17.7676 16.4744 17.8891 15.9039 17.9457 15.2802C18 14.6805 18 13.9415 18 13.046L18 13C18 12.4477 17.5523 12 17 12C16.4477 12 16 12.4477 16 13C16 13.953 15.999 14.6009 15.9538 15.0996C15.9099 15.5846 15.8305 15.8295 15.732 16C15.5565 16.304 15.304 16.5565 15 16.732C14.8295 16.8305 14.5846 16.9099 14.0996 16.9538C13.6009 16.999 12.953 17 12 17H7C5.55752 17 4.57625 16.9979 3.84143 16.8991C3.13538 16.8042 2.80836 16.6368 2.58579 16.4142C2.36322 16.1916 2.19584 15.8646 2.10092 15.1586C2.00212 14.4237 2 13.4425 2 12V7C2 6.04698 2.00096 5.39908 2.04616 4.90036C2.09011 4.41539 2.16951 4.17051 2.26795 4C2.44349 3.69596 2.69596 3.44349 3 3.26795C3.17051 3.16951 3.41539 3.09011 3.90036 3.04616Z"
                                    fill="currentColor"></path>
                                <path class="inner" fill-rule="evenodd" clip-rule="evenodd"
                                    d="M19 0H10V2H15.5858L7.2929 10.2929C6.90237 10.6834 6.90237 11.3166 7.2929 11.7071C7.68342 12.0976 8.31658 12.0976 8.70711 11.7071L17 3.41421V9H19V0Z"
                                    fill="currentColor"></path>
                            </svg>

                        </span>
                    </button>
                </form>
                @if ($orderDetail->created_at <= now()->subDay(1))
                    <span class="vertical-line"
                        style="display: inline-block;
                                          height: 20px;
                                          width: 1px;
                                          background-color: #ccc;
                                          margin: 0 10px;
                                          vertical-align: middle;"></span>
                    <form action="{{ route('orders.destroy', $orderDetail->id) }}" method="POST"
                        style="display: inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger"
                            onclick="return confirm('Are you sure you want to delete the order?')">
                            <svg width="16" height="17" viewBox="0 0 16 17" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M6.02924 12.0576C5.55357 12.0576 5.16797 11.672 5.16797 11.1963L5.16797 8.61252C5.16797 8.13685 5.55357 7.75124 6.02924 7.75124C6.50491 7.75124 6.89052 8.13685 6.89052 8.61252L6.89052 11.1963C6.89052 11.672 6.50491 12.0576 6.02924 12.0576Z"
                                    fill="#898989" />
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M9.47456 12.0576C8.99889 12.0576 8.61328 11.672 8.61328 11.1963L8.61328 8.61252C8.61328 8.13685 8.99889 7.75124 9.47456 7.75124C9.95022 7.75124 10.3358 8.13685 10.3358 8.61252L10.3358 11.1963C10.3358 11.672 9.95023 12.0576 9.47456 12.0576Z"
                                    fill="#898989" />
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M0.883875 5.18226C0.67977 5.16833 0.413088 5.16786 0 5.16786V3.44531C0.00921245 3.44531 0.0183945 3.44531 0.0275462 3.44531C0.0460398 3.44531 0.0644092 3.44531 0.082654 3.44531H15.4203C15.4385 3.44531 15.4569 3.44531 15.4754 3.44531L15.5029 3.44531V5.16786C15.0899 5.16786 14.8232 5.16833 14.6191 5.18226C14.4227 5.19565 14.3479 5.21858 14.3121 5.23342C14.101 5.32084 13.9334 5.48851 13.846 5.69954C13.8311 5.73538 13.8082 5.81017 13.7948 6.00654C13.7809 6.21064 13.7804 6.47732 13.7804 6.89041L13.7804 12.1147C13.7804 12.8783 13.7805 13.5361 13.7097 14.0629C13.6337 14.6275 13.4626 15.1687 13.0236 15.6077C12.5847 16.0466 12.0435 16.2178 11.4789 16.2937C10.9521 16.3645 10.2942 16.3645 9.53072 16.3644H5.97222C5.20871 16.3645 4.55086 16.3645 4.02406 16.2937C3.45948 16.2178 2.91829 16.0466 2.47933 15.6077C2.04037 15.1687 1.8692 14.6275 1.7933 14.0629C1.72247 13.5361 1.7225 12.8783 1.72255 12.1148L1.72255 6.89041C1.72255 6.47732 1.72208 6.21064 1.70816 6.00654C1.69476 5.81017 1.67183 5.73538 1.65699 5.69954C1.56957 5.48851 1.40191 5.32084 1.19087 5.23342C1.15503 5.21858 1.08024 5.19565 0.883875 5.18226ZM12.2067 5.16786H3.29627C3.37705 5.40696 3.41026 5.64815 3.42671 5.88928C3.44512 6.15908 3.44511 6.48506 3.4451 6.86286L3.4451 12.0581C3.4451 12.8944 3.44693 13.4351 3.50048 13.8334C3.55071 14.207 3.6318 14.3241 3.69736 14.3896C3.76292 14.4552 3.88001 14.5363 4.25358 14.5865C4.65193 14.6401 5.19256 14.6419 6.02892 14.6419H9.47402C10.3104 14.6419 10.851 14.6401 11.2494 14.5865C11.6229 14.5363 11.74 14.4552 11.8056 14.3896C11.8711 14.3241 11.9522 14.207 12.0025 13.8334C12.056 13.4351 12.0578 12.8944 12.0578 12.0581V6.86286C12.0578 6.48506 12.0578 6.15908 12.0762 5.88928C12.0927 5.64815 12.1259 5.40696 12.2067 5.16786Z"
                                    fill="#898989" />
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M8.96309 0.104413C8.59794 0.0343653 8.17358 0 7.75221 0C7.33084 5.1336e-08 6.90648 0.0343654 6.54133 0.104413C6.35878 0.139431 6.18006 0.185421 6.01815 0.246001C5.87108 0.301027 5.6705 0.39238 5.5008 0.550715C5.153 0.875213 5.13412 1.42022 5.45862 1.76801C5.76482 2.0962 6.26738 2.13152 6.61529 1.8618C6.61728 1.86102 6.61944 1.8602 6.62178 1.85932C6.66773 1.84213 6.74756 1.81881 6.86585 1.79612C7.10237 1.75074 7.4152 1.72255 7.75221 1.72255C8.08922 1.72255 8.40205 1.75074 8.63857 1.79612C8.75686 1.81881 8.83669 1.84213 8.88264 1.85932C8.88498 1.8602 8.88714 1.86102 8.88913 1.8618C9.23704 2.13152 9.7396 2.0962 10.0458 1.76801C10.3703 1.42021 10.3514 0.875212 10.0036 0.550714C9.83392 0.392379 9.63334 0.301026 9.48627 0.246001C9.32436 0.185421 9.14564 0.13943 8.96309 0.104413Z"
                                    fill="#898989" />
                            </svg>
                        </button>
                    </form>
                @endif
            </span>
        </div>
        @php
            $currentVendorId = null;
        @endphp
        {{--    @foreach ($order->order_details as $orderDetail) --}}

        <div class="vendor-block">
            <div class="rounded-t-none w-full rounded px-2.5 md:px-5 items-center grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 cart-item-header pb-15p md:pb-0"
                id="cart-item">
                <div class="col-span-1 md:col-span-2 grid grid-cols-3 md:grid-cols-3 pb-2 md:pb-4 items-end">
                    <div class="c-check mt-2">
                        @if (empty($currentVendorId) || $orderDetail->vendor_id !== $currentVendorId)
                            <span style="display: flex; align-items: center;">
                                <a href="{{ route('site.shop.profile', ['alias' => optional($orderDetail->vendorAll->shop)->alias]) }}"
                                    target="_blank" class="flex items-center">
                                    <span class="narrow-small hover:underline decoration-current primary-text-color"
                                        style="display: flex; align-items: center;">
                                        <svg version="1.1" id="_x32_" xmlns="http://www.w3.org/2000/svg"
                                            width="24" height="24" xmlns:xlink="http://www.w3.org/1999/xlink"
                                            viewBox="0 0 512 512" xml:space="preserve" fill="currentColor"
                                            class="mr-2">
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                stroke-linejoin="round"></g>
                                            <g id="SVGRepo_iconCarrier">
                                                <style type="text/css">
                                                    .st0 {
                                                        fill: currentColor;
                                                    }
                                                </style>
                                                <g>
                                                    <path class="st0"
                                                        d="M147.244,207.801c21.256,0,38.485-17.237,38.485-38.485l14.052-147.244h-61.569l-29.454,147.244 C108.759,190.564,125.988,207.801,147.244,207.801z">
                                                    </path>
                                                    <path class="st0"
                                                        d="M256.004,207.801c21.248,0,38.477-17.237,38.477-38.485l-7.689-147.244h-61.576l-7.697,147.244 C217.518,190.564,234.748,207.801,256.004,207.801z">
                                                    </path>
                                                    <path class="st0"
                                                        d="M364.763,207.801c21.249,0,38.478-17.237,38.478-38.485L373.794,22.071h-61.568l14.052,147.244 C326.278,190.564,343.507,207.801,364.763,207.801z">
                                                    </path>
                                                    <path class="st0"
                                                        d="M460.798,22.071h-61.569l35.808,147.244c0,17.988,12.391,32.972,29.075,37.188V457.73h-57.997V287.744H259.818 V457.73H47.896V206.504c16.675-4.216,29.074-19.201,29.074-37.188l35.801-147.244H51.202L0,169.316 c0,12.687,6.218,23.85,15.698,30.864v289.75H496.31v-289.75c9.471-7.014,15.69-18.177,15.69-30.864L460.798,22.071z M381.969,457.73h-98.006V311.896h98.006V457.73z">
                                                    </path>
                                                    <rect x="109.404" y="276.338" class="st0" width="85.577"
                                                        height="85.577"></rect>
                                                </g>
                                            </g>
                                        </svg>
                                        {{ optional($orderDetail->vendorAll)->name }}
                                    </span>
                                    <span class="ml-2 primary-text-color">
                                        <svg width="15" height="15" viewBox="0 0 19 19" fill="none"
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="external-link neg-transition-scale">
                                            <path class="outer" fill-rule="evenodd" clip-rule="evenodd"
                                                d="M3.90036 3.04616C4.39908 3.00096 5.04698 3 6 3C6.55229 3 7 2.55229 7 2C7 1.44772 6.55229 1 6 1L5.95396 1C5.05849 0.999985 4.31952 0.999972 3.71983 1.05432C3.09615 1.11085 2.52564 1.23242 2 1.5359C1.39192 1.88697 0.886973 2.39192 0.535898 3C0.232418 3.52564 0.11085 4.09615 0.0543234 4.71983C-2.83718e-05 5.31953 -1.50204e-05 6.05851 2.38419e-07 6.95399V12.0705C-3.60012e-05 13.4247 -6.65188e-05 14.5413 0.118752 15.4251C0.243496 16.3529 0.515463 17.1723 1.17157 17.8284C1.82768 18.4845 2.64711 18.7565 3.57494 18.8812C4.4587 19.0001 5.57532 19 6.92946 19H12.046C12.9415 19 13.6805 19 14.2802 18.9457C14.9039 18.8892 15.4744 18.7676 16 18.4641C16.6081 18.113 17.113 17.6081 17.4641 17C17.7676 16.4744 17.8891 15.9039 17.9457 15.2802C18 14.6805 18 13.9415 18 13.046L18 13C18 12.4477 17.5523 12 17 12C16.4477 12 16 12.4477 16 13C16 13.953 15.999 14.6009 15.9538 15.0996C15.9099 15.5846 15.8305 15.8295 15.732 16C15.5565 16.304 15.304 16.5565 15 16.732C14.8295 16.8305 14.5846 16.9099 14.0996 16.9538C13.6009 16.999 12.953 17 12 17H7C5.55752 17 4.57625 16.9979 3.84143 16.8991C3.13538 16.8042 2.80836 16.6368 2.58579 16.4142C2.36322 16.1916 2.19584 15.8646 2.10092 15.1586C2.00212 14.4237 2 13.4425 2 12V7C2 6.04698 2.00096 5.39908 2.04616 4.90036C2.09011 4.41539 2.16951 4.17051 2.26795 4C2.44349 3.69596 2.69596 3.44349 3 3.26795C3.17051 3.16951 3.41539 3.09011 3.90036 3.04616Z"
                                                fill="currentColor"></path>
                                            <path class="inner" fill-rule="evenodd" clip-rule="evenodd"
                                                d="M19 0H10V2H15.5858L7.2929 10.2929C6.90237 10.6834 6.90237 11.3166 7.2929 11.7071C7.68342 12.0976 8.31658 12.0976 8.70711 11.7071L17 3.41421V9H19V0Z"
                                                fill="currentColor"></path>
                                        </svg>
                                    </span>
                                </a>
                                @auth
                                    @if (isActive('Ticket') &&
                                            preference('chat') &&
                                            $orderDetail->productAll->deleted_at == null &&
                                            $orderDetail->vendorAll->status == 'Active')
                                        <a href="{{ route('chat.user', ['code' => $orderDetail->productAll->code]) }}"
                                            data-vendor="{{ route('chat.send-product-details', ['code' => $orderDetail->productAll->code]) }}"
                                            class="{{-- send-item-message --}} text-gray-10 ml-2">
                                            <svg width="25" height="25" xmlns="http://www.w3.org/2000/svg"
                                                fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#0e59e6">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" />
                                            </svg>
                                        </a>
                                    @endif
                                @endauth
                            </span>

                            @php
                                $currentVendorId = $orderDetail->vendor_id;
                            @endphp
                        @endif
                        <div class="flex items-center check-bg">
                            <div
                                class="flex items-center sm:w-24 sm:h-24 w-68p h-68p md:w-20 md:h-20 md:m-3 border ml-2 md:ml-3 rounded">
                                <a href="{{ route('site.productDetails', ['slug' => $orderDetail->productAll->slug]) }}"
                                    target="_blank">

                                    <img class="w-full h-full object-cover"
                                        src="{{ $orderDetail->productAll->getFeaturedImage('small') }}"
                                        class="w-full p-2">
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-span-2 mt-2">
                        <div
                            class="x:pl-4 xs:pl-0 xxs:-ml-19% xxs:pl-6 sm:-ml-19% pl-4 md:ml-0 md:pl-8 lg:pl-5 xl:pl-6 2xl:pl-2">
                            <a href="{{ route('site.productDetails', ['slug' => $orderDetail->productAll->slug]) }}"
                                target="_blank">
                                <h3
                                    class="text-xs font-bold md:text-lg dm-sans font-medium text-gray-12 leading-5 hover:underline decoration-current inline-block mb-5 flex items-center">
                                    {{ $orderDetail->productAll->name }}
                                    <span class="ml-2">
                                        <svg width="15" height="15" viewBox="0 0 19 19" fill="none"
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="external-link neg-transition-scale text-blue-900">
                                            <path class="outer" fill-rule="evenodd" clip-rule="evenodd"
                                                d="M3.90036 3.04616C4.39908 3.00096 5.04698 3 6 3C6.55229 3 7 2.55229 7 2C7 1.44772 6.55229 1 6 1L5.95396 1C5.05849 0.999985 4.31952 0.999972 3.71983 1.05432C3.09615 1.11085 2.52564 1.23242 2 1.5359C1.39192 1.88697 0.886973 2.39192 0.535898 3C0.232418 3.52564 0.11085 4.09615 0.0543234 4.71983C-2.83718e-05 5.31953 -1.50204e-05 6.05851 2.38419e-07 6.95399V12.0705C-3.60012e-05 13.4247 -6.65188e-05 14.5413 0.118752 15.4251C0.243496 16.3529 0.515463 17.1723 1.17157 17.8284C1.82768 18.4845 2.64711 18.7565 3.57494 18.8812C4.4587 19.0001 5.57532 19 6.92946 19H12.046C12.9415 19 13.6805 19 14.2802 18.9457C14.9039 18.8892 15.4744 18.7676 16 18.4641C16.6081 18.113 17.113 17.6081 17.4641 17C17.7676 16.4744 17.8891 15.9039 17.9457 15.2802C18 14.6805 18 13.9415 18 13.046L18 13C18 12.4477 17.5523 12 17 12C16.4477 12 16 12.4477 16 13C16 13.953 15.999 14.6009 15.9538 15.0996C15.9099 15.5846 15.8305 15.8295 15.732 16C15.5565 16.304 15.304 16.5565 15 16.732C14.8295 16.8305 14.5846 16.9099 14.0996 16.9538C13.6009 16.999 12.953 17 12 17H7C5.55752 17 4.57625 16.9979 3.84143 16.8991C3.13538 16.8042 2.80836 16.6368 2.58579 16.4142C2.36322 16.1916 2.19584 15.8646 2.10092 15.1586C2.00212 14.4237 2 13.4425 2 12V7C2 6.04698 2.00096 5.39908 2.04616 4.90036C2.09011 4.41539 2.16951 4.17051 2.26795 4C2.44349 3.69596 2.69596 3.44349 3 3.26795C3.17051 3.16951 3.41539 3.09011 3.90036 3.04616Z"
                                                fill="currentColor"></path>
                                            <path class="inner" fill-rule="evenodd" clip-rule="evenodd"
                                                d="M19 0H10V2H15.5858L7.2929 10.2929C6.90237 10.6834 6.90237 11.3166 7.2929 11.7071C7.68342 12.0976 8.31658 12.0976 8.70711 11.7071L17 3.41421V9H19V0Z"
                                                fill="currentColor"></path>
                                        </svg>

                                    </span>

                                </h3>

                            </a>
                            @if ($orderDetail->packaging_id !== null)
                                <div class="md:-mt-0 -mt-1.5">
                                    <span class="text-gray-10 text-xss md:text-xs roboto-medium pr-1">
                                        {{ __('Gift Wrapping :') }}
                                    </span>
                                    <span class="text-gray-10 text-xss md:text-xs roboto-medium pr-1 pl-1.5">
                                        {{ $orderDetail->packaging->name }} -
                                        {{ optional($order->currency)->symbol . round($orderDetail->packaging->price, 2) }}
                                    </span>
                                </div>
                            @endif
                            <h4 class="text-sm font-medium dm-sans text-gray-12">
                                <span></span>
                                <span
                                    class="cart-item-price">{{ (Cookie::has('currency') ? currency()->symbol : optional($order->currency)->symbol) . round(convertPrice($orderDetail->price), 2) . 'x' . formatCurrencyAmount($orderDetail->quantity) }}
                                    <div>
                                        <p class="text-green-700 font-bold font-18">{{ __('Total:') }}
                                            {{ formatNumber($orderDetail->price * $orderDetail->quantity + $orderDetail->shipping_charge + $orderDetail->tax_charge - $orderDetail->discount_amount) }}
                                        </p>
                                    </div>
                                </span>
                            </h4>
                        </div>
                    </div>
                </div>
                <div class="w-full flex justify-between items-center md:justify-center md:mt-4">
                    <div
                        class="flex flex-wrap pl-6 ml-28% xxs:pl-2.5 xxs:ml-23% sm:pl-0 sm:ml-23% md:ml-0 md:pl-0 justify-start space-x-5">
                        @if ($orderDetail->track_code)
                            <h3 class="text-xs md:text-15 dm-sans font-medium text-gray-12 leading-5">
                                {{ __('Tracking Number:') }}<br>
                                {{ $orderDetail->track_code }}
                            </h3>
                        @endif
                    </div>
                </div>
                <div class="pl-8">
                    @if ($orderDetail->order_status_id == 8 && $orderDetail->order_status_id !== 9 && $orderDetail->track_code != null)
                        <div class="flex items-center justify-end mb-2">
                            <form action="{{ route('orders.receive', $orderDetail->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    style="background-color: #1ab860; color: #f2f2f2; border: none; padding: 8px 16px; cursor: pointer; transition: background-color 0.3s;"
                                    onmouseover="this.style.backgroundColor='#00cc00'; this.style.color='#fff';"
                                    onmouseout="this.style.backgroundColor='#1ab860'; this.style.color='#f2f2f2';"
                                    class="order-card-btn">
                                    {{ __('Confirm Order') }}
                                </button>
                            </form>

                        </div>
                    @endif
                    <div class="md:flex md:items-end lg:flex-col items-center w-full md:-ml-14 lg:ml-0">
                        @if ($orderDetail->productAll->deleted_at !== null)
                            <h3 class="text-xs md:text-15 dm-sans font-medium text-gray-12 leading-5"
                                style="color: red">
                                {{ __('Product unavailable') }}
                            </h3>
                        @endif
                        @if (
                            $orderDetail->productAll->deleted_at == null &&
                                $order->payment_status == 'Paid' &&
                                $orderDetail->vendorAll->status == 'Active')
                            @includeIf('site.layouts.section.product-details.add_to_cart_only_btns', [
                                'code' => $orderDetail->productAll->code,
                                'id' => $orderDetail->productAll->id,
                            ])
                        @endif
                        @php
                            if ($orderDetail->order->extend == 1) {
                                $days = 5;
                            } else {
                                $days = 3;
                            }
                        @endphp
                        @if ($hoursDiff <= 24 && $orderDetail->order_status_id == 1)
                            <a class="btn-animation btn-animation-btn font-bold py-2 px-2 rounded flex justify-center text-white items-center pay-now"
                                href="{{ route('site.orderPayment.guest', ['reference' => $order->reference]) }}"
                                style="margin-bottom: 5px; margin-left: 10px">
                                <i class="fa fa-credit-card mr-2"></i>
                                {{ __('Pay Now') }}
                            </a>
                        @endif

                        @if (
                            $orderDetail->order->payment_status == 'Paid' &&
                                $orderDetail->created_at->diffInDays(now()) <= $days &&
                                $orderDetail->order_status_id == 3)
                            <form
                                action="{{ route('site.orderRefund.all', ['order_id' => $order->id, 'product_id' => $orderDetail->product_id]) }}"
                                method="post" class="w-full">
                                <input type="hidden" name="id" value="{{ $orderDetail->id }}">
                                @csrf
                                <button type="submit"
                                    class="text-white add-to-cart text-sm roboto-medium text-lg add-to-cart__button  w-full ml-auto justify-center items-center h-full order-card-btn font-bold bg-red-600 py-1.5 rounded-sm px-2.5 flex"
                                    style="margin-top: 10px;">
                                    <svg class="mr-2.5" xmlns="http://www.w3.org/2000/svg" width="14"
                                        height="16" viewBox="0 0 14 16" fill="none">
                                        <path
                                            d="M6.54542 0.395768C6.34304 0.613717 6.17491 0.800529 6.17491 0.809871C6.17491 0.822325 6.42399 1.06829 6.72912 1.35785C7.03113 1.64742 7.28022 1.89961 7.28022 1.91518C7.28022 1.93386 7.19615 1.93698 7.0685 1.92452C6.83809 1.90273 6.26831 1.9432 5.83242 2.01793C3.64359 2.38533 1.73187 3.79576 0.741764 5.76664C0.200006 6.85016 -0.0335097 7.9181 0.00385293 9.15418C0.0349884 10.2159 0.243596 11.0566 0.710629 12.0093C2.28608 15.2318 6.00989 16.7388 9.39432 15.5214C9.83644 15.3657 10.456 15.0512 10.8764 14.771C12.6417 13.6003 13.7471 11.7664 13.9775 9.63367C14.021 9.204 13.9993 8.27616 13.9308 7.8496C13.8716 7.48221 13.7315 6.93422 13.6007 6.5606C13.3703 5.90364 12.8877 5.05052 12.4238 4.48386C12.1 4.08532 11.3527 3.38166 11.2967 3.41591C11.2811 3.42525 11.1037 3.6432 10.9044 3.90162L10.5401 4.37177L10.7394 4.54613C12.9749 6.4921 13.4108 9.71462 11.7637 12.165C11.1441 13.0897 10.207 13.8463 9.15769 14.2697C7.63516 14.8862 5.94762 14.8208 4.44689 14.086C3.51594 13.6315 2.67216 12.8686 2.12107 11.9844C1.02821 10.219 0.950372 8.07689 1.91557 6.23367C2.65037 4.83258 3.98608 3.76774 5.51795 3.36921C5.71099 3.31628 6.00677 3.25401 6.17802 3.2291C6.47381 3.18551 7.28022 3.16371 7.28022 3.20108C7.28022 3.21042 7.05293 3.45639 6.77582 3.74595C6.4956 4.03862 6.2652 4.2877 6.25897 4.30016C6.24963 4.32818 6.99688 5.05052 7.03425 5.05052C7.07161 5.05052 9.47527 2.52544 9.47527 2.48496C9.47527 2.46317 8.99267 1.98679 8.40109 1.42635C7.80952 0.862801 7.23351 0.311703 7.12143 0.202728L6.91593 0.000347137L6.54542 0.395768Z"
                                            fill="#FFFFFF" />
                                        <path
                                            d="M6.56442 6.0743C6.56442 6.41679 6.57687 6.395 6.34024 6.43547C6.02577 6.49152 5.61167 6.70012 5.36882 6.91807C4.9516 7.30104 4.81772 7.958 5.04189 8.54957C5.12596 8.77997 5.41552 9.07888 5.66772 9.2003C5.91991 9.32173 6.35892 9.43071 6.82907 9.48675C7.80673 9.60818 8.18346 9.78876 8.18346 10.1344C8.18346 10.4395 7.9624 10.645 7.53585 10.7477C7.3179 10.7976 6.87266 10.8007 6.65783 10.7477C6.27175 10.6606 5.90435 10.4177 5.7798 10.1748C5.74556 10.1063 5.71131 10.041 5.70508 10.0347C5.70197 10.0285 5.47156 10.1188 5.19757 10.234C4.83951 10.3866 4.69629 10.4613 4.69629 10.4955C4.69629 10.5236 4.7679 10.6606 4.85197 10.8007C5.05123 11.1245 5.34391 11.3922 5.67706 11.5573C5.91991 11.6756 6.34647 11.8063 6.49281 11.8063C6.56131 11.8063 6.56131 11.8157 6.57065 12.1551L6.57999 12.5069L7.1342 12.5162L7.6853 12.5225V12.1519V11.7814L7.83475 11.7628C8.40453 11.6818 8.98053 11.2988 9.20471 10.8474C9.33548 10.5827 9.37595 10.3523 9.35727 10.0161C9.33236 9.5677 9.18603 9.25635 8.88401 9.00726C8.55398 8.73327 8.13053 8.6025 7.15599 8.46239C6.38383 8.35031 6.20947 8.29115 6.11295 8.10122C5.9635 7.81166 6.20013 7.51276 6.6516 7.41935C7.21515 7.30104 7.83163 7.45672 8.13053 7.78675L8.26442 7.93932L8.73768 7.72137L9.21094 7.50031L9.12376 7.34463C9.00544 7.12979 8.73145 6.83712 8.51661 6.69701C8.34537 6.58804 8.12742 6.50086 7.81918 6.4199L7.6853 6.38566V6.07741V5.76606H7.12486H6.56442V6.0743Z"
                                            fill="#FFFFFF" />
                                    </svg>{{ __('Refund') }}
                                </button>
                            </form>
                        @endif
                        @if ($orderDetail->order->extend == 1 && $orderDetail->order_status_id == 3)
                            <h3 class="text-xs md:text-15 dm-sans font-medium text-gray-12 leading-5"
                                style="color: red; margin-left: 50px; margin-top: 5px; font-size: 13px;">
                                {{ __('The seller extended the order shipment deadline by 2 days.') }}
                            </h3>
                        @endif
                        @if(preference('review_left') == 0 && $orderDetail->order_status_id == 9 )
                            @if(auth()->user() && auth()->user()->review()->where('product_id', $orderDetail->product_id)->count() == 0)
                            <div class="edit-modal-parent" x-data="{ showModalEdit: false,
                                showModal: false}"
                                :class="{'overflow-y-hidden': showModalEdit}" x-cloak
                                @keydown.window.escape="showModalEdit = false" id="item-details-container">
                                <main class="w-full flex flex-col sm:flex-row justify-start items-center">
                                    <button id="review-open-modal-btn" class="dm-sans flex flex-row justify-between transition duration-200 items-center cursor-pointer font-medium lg:text-sm text-white lg:h-46p hover:bg-white bg-yellow-1 hover:text-gray-12 hover:border-gray-12 border text-xs w-max px-8 h-10 rounded"
                                        @click="showModalEdit = true">
                                        {{ __('Add review') }}
                                        <span class="ml-2">
                                            <i class="fa fa-edit browse-tooltip neg-transition-scale" aria-hidden="true"></i>
                                        </span>
                                    </button>
                                </main>

                                <!-- Modal1 -->
                                <div class="edit-modal fixed z-50 scrollbar-w-2 inset-0 w-full h-full bg-black bg-opacity-50 duration-300 overflow-y-auto"
                                x-show="showModalEdit" x-transition:enter="transition duration-300"
                                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                                x-transition:leave="transition duration-300" x-transition:leave-start="opacity-100"
                                x-transition:leave-end="opacity-0">
                                    <div class="relative sm:w-3/4 md:w-1/2 lg:w-2/3 mx-2 sm:mx-auto top-20 opacity-100">
                                        <div class="relative bg-white shadow-lg rounded-md text-gray-900 z-50 p-6 dark:bg-gray-800 dark:text-white"
                                            @click.away="showModalEdit = false" x-show="showModalEdit"
                                            x-transition:enter="transition transform duration-300"
                                            x-transition:enter-start="scale-0" x-transition:enter-end="scale-100"
                                            x-transition:leave="transition transform duration-300"
                                            x-transition:leave-start="scale-100" x-transition:leave-end="scale-0">
                                            <header class="flex items-center justify-between p-2">
                                                <div class="flex">
                                                    <div class="flex flex-col justify-center bg-yellow-5 items-center mt-1 h-10 w-10 rounded-full dark:text-gray-2">
                                                        <span class="primary-text-color text-xl">
                                                            <i class="fa fa-edit browse-tooltip neg-transition-scale" aria-hidden="true"></i>
                                                        </span>
                                                    </div>
                                                    <span class="inline-block mt-3 ml-2">{{ __('Add review') }}</span>
                                                </div>

                                                <button class="review-close-modal-btn focus:outline-none p-2" @click="showModalEdit = false">
                                                    <svg class="fill-current" xmlns="http://www.w3.org/2000/svg" width="18"
                                                        height="18" viewBox="0 0 18 18">
                                                        <path
                                                            d="M14.53 4.53l-1.06-1.06L9 7.94 4.53 3.47 3.47 4.53 7.94 9l-4.47 4.47 1.06 1.06L9 10.06l4.47 4.47 1.06-1.06L10.06 9z">
                                                        </path>
                                                    </svg>
                                                </button>
                                            </header>

                                            <section class="text-gray-600 body-font mt-4 review-store-section">
                                                <form method="post" id="reviewFrom" enctype="multipart/form-data">
                                                    @csrf
                                                    <input type="hidden" id="deleted-files" name="deleted_files">
                                                    @if(preference('rating_enable'))
                                                        <div class="flex flex-col justify-center items-center gap-1 my-6 ">
                                                            <div class="flex items-center justify-center w-full mt-4">
                                                                <p class="text-sm md:text-base dm-sans">{{ __('Item Rating') }} : </p>
                                                                <div class='rating-stars text-center'>
                                                                    <ul id='stars' class="text-xs">
                                                                        <li class='star' title="{{ __('Poor') }}" data-value='1'>
                                                                            <i class='fa fa-star fa-fw'></i>
                                                                        </li>
                                                                        <li class='star' title="{{ __('Fair') }}" data-value='2'>
                                                                            <i class='fa fa-star fa-fw'></i>
                                                                        </li>
                                                                        <li class='star' title="{{ __('Good') }}" data-value='3'>
                                                                            <i class='fa fa-star fa-fw'></i>
                                                                        </li>
                                                                        <li class='star' title="{{ __('Excellent') }}" data-value='4'>
                                                                            <i class='fa fa-star fa-fw'></i>
                                                                        </li>
                                                                        <li class='star' title="{{ __('WOW') }}" data-value='5'>
                                                                            <i class='fa fa-star fa-fw'></i>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                            <div class="flex items-center justify-center w-full mt-4">
                                                                <p class="text-sm md:text-base dm-sans">{{ __('Shop Rating') }} : </p>
                                                                <div class='rating-stars text-center'>
                                                                    <ul id='stars' class="text-xs">
                                                                        <li class='star' title="{{ __('Poor') }}" data-value='1'>
                                                                            <i class='fa fa-star fa-fw'></i>
                                                                        </li>
                                                                        <li class='star' title="{{ __('Fair') }}" data-value='2'>
                                                                            <i class='fa fa-star fa-fw'></i>
                                                                        </li>
                                                                        <li class='star' title="{{ __('Good') }}" data-value='3'>
                                                                            <i class='fa fa-star fa-fw'></i>
                                                                        </li>
                                                                        <li class='star' title="{{ __('Excellent') }}" data-value='4'>
                                                                            <i class='fa fa-star fa-fw'></i>
                                                                        </li>
                                                                        <li class='star' title="{{ __('WOW') }}" data-value='5'>
                                                                            <i class='fa fa-star fa-fw'></i>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                            <div class="flex items-center justify-start mt-4">
                                                                <p class="text-sm md:text-base dm-sans">{{ __('Communication Rating') }} : </p>
                                                                <div class='rating-stars text-center'>
                                                                    <ul id='stars' class="text-xs">
                                                                        <li class='star' title="{{ __('Poor') }}" data-value='1'>
                                                                            <i class='fa fa-star fa-fw'></i>
                                                                        </li>
                                                                        <li class='star' title="{{ __('Fair') }}" data-value='2'>
                                                                            <i class='fa fa-star fa-fw'></i>
                                                                        </li>
                                                                        <li class='star' title="{{ __('Good') }}" data-value='3'>
                                                                            <i class='fa fa-star fa-fw'></i>
                                                                        </li>
                                                                        <li class='star' title="{{ __('Excellent') }}" data-value='4'>
                                                                            <i class='fa fa-star fa-fw'></i>
                                                                        </li>
                                                                        <li class='star' title="{{ __('WOW') }}" data-value='5'>
                                                                            <i class='fa fa-star fa-fw'></i>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif
                                                    <input type="hidden" id="product_id" value="{{ $orderDetail->id }}">
                                                        <label class="block {{ languageDirection() == 'ltr' ? 'text-left' : 'text-right' }} mt-3 col-span-2 c-label">
                                                            <span class="text-sm text-gray-12 dm-sans">{{ __('Write Your Review') }}</span>
                                                            <textarea class="form-control form-textarea block w-full rounded text-13 roboto-medium h-32 mt-2.5"
                                                                id="comments" name="comments" rows="3" placeholder="{{ __('Your review') }}"
                                                                value="{{ old('name') }}"></textarea>
                                                        </label>
                                                    <div id="message" class="mt-4">

                                                    </div>
                                                    <div id="imgs" class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 mt-2.5">

                                                    </div>
                                                    <div class="grid grid-cols-2 justify-between">
                                                        <button type="submit" class="dm-sans transition flex flex-row duration-200 items-center cursor-pointer font-medium lg:text-sm text-white lg:h-46p hover:bg-white bg-yellow-1 hover:text-gray-12 hover:border-gray-12 border text-xs w-max px-3 lg:px-8 h-10 rounded save-review">
                                                            {{ __('Submit Review') }}
                                                        </button>
                                                        <label class="flex text-right w-full justify-end">
                                                            {{-- <span class="text-sm text-gray-600 dm-sans">{{ __('Attachments') }}</span> --}}
                                                            <div class="relative rounded-lg border-dashed py-2 border-2 border-gray-200 bg-white flex justify-center items-center">
                                                                <div class="absolute flex items-center group">
                                                                    <div class="flex flex-row items-center">
                                                                        <div class="text-xl mr-2">
                                                                            <i class="fa fa-cloud-upload text-blue-400"></i>
                                                                        </div>
                                                                        <span class="flex items-center text-blue-400  font-normal text-sm">{{ __('Attach your files here') }} </span>
                                                                        {{-- <span class="block text-gray-400 font-normal text-sm">{{ __('or') }} </span>
                                                                        <span class="block text-blue-400 font-normal text-sm">{{ __('Browse files') }}</span> --}}
                                                                    </div>
                                                                </div>
                                                                <input type="file" id="image" name="image[]" multiple class="h-full w-full opacity-0">
                                                            </div>
                                                        </label>
                                                    </div>
                                                </form>
                                            </section>
                                        </div>
                                    </div>
                                </div>
                            </div>
                                @else
                                    <main class="w-full flex flex-col sm:flex-row justify-end items-center">
                                        <a href="{{ route('site.review')}}" class="dm-sans flex flex-row transition duration-200 items-center font-medium lg:text-sm lg:h-46p hover:bg-white border-yellow-1 text-yellow-1 hover:border-gray-12 border text-xs w-max px-8 h-10 rounded">
                                            <svg class="md:block hidden {{ languageDirection() == 'ltr' ? 'mr-1.5' : 'ml-1.5' }}" width="15" height="15" viewBox="0 0 9 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M6.36258 0.0294199C6.27472 0.0448675 6.1283 0.0815535 6.03835 0.114378C5.67439 0.243747 5.79362 0.141411 3.14125 2.58589C1.71676 3.89694 0.645768 4.89906 0.599749 4.96085C0.557914 5.01878 0.501436 5.11532 0.476334 5.17711C0.449141 5.23696 0.332002 5.7023 0.216955 6.21012C-0.0277824 7.27403 -0.0403331 7.38602 0.0558884 7.63703C0.120733 7.80502 0.233689 7.96721 0.361287 8.07147C0.536996 8.21436 0.840303 8.32056 1.06831 8.32056C1.14779 8.32056 2.93835 8.00196 3.24584 7.93245C3.30232 7.91894 3.41737 7.87839 3.50313 7.8417C3.65792 7.77412 3.70394 7.73357 6.13248 5.49377C8.73883 3.08791 8.7221 3.10529 8.85388 2.8118C8.94801 2.59747 8.98566 2.43335 8.99821 2.1804C9.01495 1.78458 8.91454 1.43895 8.68445 1.12422C8.53593 0.917618 7.90421 0.336428 7.72851 0.243747C7.3227 0.0294199 6.82904 -0.0478144 6.36258 0.0294199ZM6.86251 1.00451C7.07797 1.04119 7.1951 1.11457 7.52351 1.42351C7.85192 1.73244 7.91677 1.82513 7.9586 2.03945C7.98579 2.18813 7.94605 2.3928 7.86029 2.52603C7.82682 2.58009 6.87506 3.47795 5.42547 4.82569L3.04503 7.03653L2.05981 7.18907C1.52013 7.27403 1.07249 7.33775 1.06831 7.33388C1.06412 7.33002 1.14779 6.91875 1.25447 6.42252L1.44692 5.51694L3.81899 3.32734C5.89611 1.40806 6.2057 1.13001 6.31656 1.07981C6.5111 0.98906 6.65752 0.969752 6.86251 1.00451Z" fill="var(--primary-color)"/>
                                                <path d="M0.327299 8.96316C0.00725832 9.07129 -0.0931467 9.47677 0.141132 9.72392C0.1746 9.76061 0.243629 9.80888 0.289647 9.83205L0.37541 9.87453L4.42299 9.88032C8.92866 9.88418 8.60862 9.89384 8.77806 9.75288C8.82617 9.71426 8.88055 9.64668 8.90147 9.6042C8.94749 9.51152 8.95376 9.33002 8.91193 9.23927C8.868 9.1408 8.75296 9.03267 8.63791 8.9844L8.53332 8.93806L4.46482 8.93999C1.38783 8.93999 0.379594 8.94578 0.327299 8.96316Z" fill="var(--primary-color)"/>
                                            </svg>

                                            <svg class="mr-1.5 md:hidden" width="9" height="10" viewBox="0 0 9 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M6.36258 0.0294204C6.27473 0.0448673 6.1283 0.0815537 6.03835 0.114378C5.67439 0.243746 5.79362 0.141411 3.14125 2.58589C1.71676 3.89694 0.645768 4.89906 0.599749 4.96085C0.557914 5.01878 0.501436 5.11532 0.476334 5.17711C0.449141 5.23696 0.332002 5.7023 0.216955 6.21012C-0.0277824 7.27403 -0.0403331 7.38602 0.0558884 7.63703C0.120733 7.80502 0.233689 7.96721 0.361287 8.07147C0.536996 8.21436 0.840303 8.32056 1.06831 8.32056C1.14779 8.32056 2.93835 8.00196 3.24584 7.93245C3.30232 7.91894 3.41737 7.87839 3.50313 7.8417C3.65792 7.77412 3.70394 7.73357 6.13248 5.49377C8.73883 3.08791 8.7221 3.10529 8.85388 2.8118C8.94801 2.59747 8.98566 2.43335 8.99821 2.1804C9.01495 1.78458 8.91454 1.43895 8.68445 1.12422C8.53593 0.917618 7.90422 0.336428 7.72851 0.243746C7.3227 0.0294204 6.82904 -0.0478143 6.36258 0.0294204ZM6.86251 1.00451C7.07797 1.04119 7.1951 1.11457 7.52351 1.42351C7.85192 1.73244 7.91677 1.82513 7.9586 2.03945C7.98579 2.18813 7.94605 2.3928 7.86029 2.52603C7.82682 2.58009 6.87506 3.47795 5.42547 4.82569L3.04503 7.03653L2.05981 7.18907C1.52013 7.27403 1.07249 7.33775 1.06831 7.33388C1.06412 7.33002 1.14779 6.91875 1.25447 6.42252L1.44692 5.51694L3.81899 3.32734C5.89611 1.40806 6.2057 1.13001 6.31656 1.07981C6.5111 0.98906 6.65752 0.969752 6.86251 1.00451Z" fill="var(--primary-color)"/>
                                                <path d="M0.327299 8.96316C0.00725832 9.07129 -0.0931467 9.47677 0.141132 9.72392C0.1746 9.76061 0.243628 9.80888 0.289647 9.83205L0.37541 9.87453L4.42299 9.88032C8.92866 9.88418 8.60862 9.89384 8.77806 9.75288C8.82617 9.71426 8.88055 9.64668 8.90147 9.6042C8.94749 9.51152 8.95377 9.33002 8.91193 9.23927C8.868 9.1408 8.75296 9.03267 8.63791 8.9844L8.53332 8.93806L4.46482 8.93999C1.38783 8.93999 0.379594 8.94578 0.327299 8.96316Z" fill="var(--primary-color)"/>
                                            </svg>
                                            {{ __('Edit review') }}
                                        </a>
                                    </main>
                                @endif
                        @endif
                    </div>
                </div>

            </div>
        </div>
        {{--    @endforeach --}}
        <hr>
    </div>
    <script>
        var itemId = {{ $orderDetail->product_id}}
        var allowExtension = ['jpg', 'jpeg', 'png', 'bmp', 'gif'];
    </script>
@endforeach
