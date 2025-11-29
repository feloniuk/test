@extends('../site/layouts.app')
@section('page_title', __('Order Details'))
@section('css')
    <link rel="stylesheet" href="{{ asset('css/order_card.min.css') }}">
    <link rel="stylesheet" href="{{ asset('bootstrap/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('dist/css/pdf-invoice.min.css') }}">

@endsection

@section('content')
    <div class="dark:bg-red-1 h-full xl:px-74p px-5 pt-30p xl:pt-14">
        <div class="flex justify-between">
            <div>
                <div class="flex items-center">
                    <span class="lg:mt-0 mt-1  {{ languageDirection() == 'ltr' ? 'mr-2' : 'ml-2' }}">
                        <svg class="h-30p w-10 xl:w-53p xl:h-11 neg-transition-scale" xmlns="http://www.w3.org/2000/svg" width="53" height="44" viewBox="0 0 53 44" fill="none">
                            <rect x="36.1779" y="27.377" width="16.6222" height="16.6222" rx="2" fill="#F37012" />
                            <rect width="32.2667" height="32.2667" rx="2" fill="#F37012" />
                        </svg>
                    </span>
                    <h1 class="dark:text-gray-2 dm-sans font-medium lg:pt-0 text-2xl xl:text-4xl text-gray-12 mb-1 dark:text-gray-2">
                        {{ __('Order Details') }}
                    </h1>
                </div>
                <p class="dark:text-gray-2 lg:mt-1.5 roboto-medium font-medium text-base xl:text-xl mt-2 text-20 text-gray-10 leading-6"> {{ __('Take a look at all the orders you made, their status and much more..') }}</p>
            </div>
            <div class="lg:block hidden">
                <a href="{{ route('site.order') }}" class="flex relative mt-2 arrow-hover font-medium dm-sans text-gray-10 text-base {{ languageDirection() == 'ltr' ? 'pl-4' : 'pr-4' }} rounded-sm">
                    <svg class="mt-2 absolute {{ languageDirection() == 'ltr' ? 'mr-3' : 'ml-3 neg-transition-scale' }}" width="15" height="10" viewBox="0 0 15 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M4.70711 0L6.12132 1.41421L3.82843 3.70711H13.4142C13.9665 3.70711 14.4142 4.15482 14.4142 4.70711C14.4142 5.25939 13.9665 5.70711 13.4142 5.70711H3.82843L6.12132 8L4.70711 9.41421L0 4.70711L4.70711 0Z" fill="currentColor"/>
                    </svg>
                    <span class="dm-sans font-medium {{ languageDirection() == 'ltr' ? 'ml-4' : 'mr-4' }}">{{ __('Back') }}</span>
                </a>
            </div>
        </div>
        <div class="lg:mt-70p mt-8 xl:flex justify-between gap-30p">
            <div class="xl:w-1/5 w-full">
                <div class="flex flex-row xl:flex-col justify-between">
                    <div>
                        <div class="flex flex-col justify-start gap-3" style="max-width: 220px;">
                            <a class="invoice-button dm-sans border py-2 px-4 rounded flex items-center font-medium" target="_blank" href="{{ route('site.invoice.print', ['id' => $order->id,  'type' => 'pdf', 'detail_id' => $order_detail->id]) }}">
                                <span class="pdf-inv-btn">{{ __('Download Invoice') }}</span>
                            </a>
                            <a class="invoice-button dm-sans border py-2 px-4 rounded flex items-center font-medium" target="_blank" href="{{ route('site.invoice.print', ['id' => $order->id,'detail_id' => $order_detail->id]) }}">
                                <span class="pdf-inv-btn">{{ __('Open Invoice') }}</span>
                            </a>
                        </div>
                    </div>

                    <div class="xl:mt-10">
                        <p class="uppercase roboto-medium font-medium xl:text-lg text-15 text-gray-10 {{ languageDirection() == 'ltr' ? 'lg:text-left text-right' : 'text-left lg:text-right' }}">{{ __('Status') }}</p>
                        <h3 class="uppercase dm-bold font-bold text-gray-12 2xl:text-28 xl:text-2xl text-xl {{ languageDirection() == 'ltr' ? 'xl:text-left text-right' : 'text-left xl:text-right' }}">{{ $order->orderStatus->name }}</h3>
                    </div>
                    <div class="xl:mt-10">
                        <p class="uppercase roboto-medium font-medium xl:text-lg text-15 text-gray-10 {{ languageDirection() == 'ltr' ? 'lg:text-left text-right' : 'text-left lg:text-right' }}">{{ __('Payment method') }}</p>
                        <h3 class="uppercase dm-bold font-bold text-gray-12 2xl:text-28 xl:text-2xl text-xl {{ languageDirection() == 'ltr' ? 'xl:text-left text-right' : 'text-left xl:text-right' }}">{{ !empty($order->paymentMethod->gateway) ? paymentRenamed($order->paymentMethod->gateway) : __('Unknown') }}</h3>
                    </div>
                </div>
                @if(!is_null($order->shipping_title))
                    <div class="flex flex-row xl:flex-col justify-between">
                        <div class="mt-10">
                            <p class="uppercase roboto-medium font-medium xl:text-lg text-15 text-gray-10">{{ __('Shipping method') }}</p>
                            <h3 class="uppercase dm-bold font-bold text-gray-12 2xl:text-28 xl:text-2xl text-xl">
                                {{ $order->shipping_title }}
                            </h3>
                        </div>
                    </div>
                @endif
            </div>
            <div class="grid 2xl:grid-cols-3 xl:w-4/5 w-full lg:grid-cols-2 grid-cols-1 lg:gap-50p gap-5 mt-50p xl:mt-0">
                <div class="xl:px-8 px-6 border border-gray-2 pb-6">
                    <div class="flex lg:mt-11 mt-6">
                        <span class="{{ languageDirection() == 'ltr' ? 'mr-4' : 'ml-4' }}">
                            <svg class="neg-transition-scale" xmlns="http://www.w3.org/2000/svg" width="54" height="38" viewBox="0 0 54 38" fill="none">
                                <rect x="23.3567" y="22.9004" width="10.7315" height="10.7315" rx="2" fill="#F37012"/>
                                <rect y="5.22559" width="20.8318" height="20.8318" rx="2" fill="#F37012"/>
                                <path d="M17.8648 0.0810509C16.9844 0.260738 16.1668 0.934566 15.8793 1.72519C15.7805 1.98574 15.2324 4.95058 14.6484 8.31973L13.5793 14.4561H11.7734H9.95859L9.41055 14.7346C8.82656 15.0221 8.52109 15.3275 8.19766 15.9295L8 16.2978V26.1357V35.9736L8.24258 36.4318C8.52109 36.9619 8.99727 37.4021 9.56328 37.6717L9.97656 37.8604H27.3613H44.7461L45.2582 37.6088C45.8332 37.3213 46.2555 36.89 46.534 36.2971C46.7137 35.9018 46.7227 35.7221 46.7496 32.3709L46.7766 28.858L47.2437 28.9389C48.0344 29.0916 49.0137 28.9928 49.4898 28.7143C50.0199 28.3998 50.4961 27.8338 50.6758 27.3127C50.7477 27.0881 51.5203 22.8115 52.3918 17.8252C53.6586 10.5389 53.9641 8.66113 53.9191 8.2748C53.7934 7.22363 53.0027 6.28926 52.0145 6.01972C51.691 5.92988 47.6121 5.20214 29.9219 2.04863C20.2637 0.332615 18.341 -0.00879288 18.2871 0.000190735C18.2602 0.00917816 18.0715 0.0451126 17.8648 0.0810509ZM35.0969 4.48339C46.2105 6.46894 51.7898 7.49316 51.9426 7.59199C52.2391 7.78965 52.4277 8.16699 52.4277 8.58926C52.4277 8.77793 52.3199 9.56855 52.1852 10.3412C51.9605 11.6709 51.9336 11.7518 51.7629 11.7158C51.6551 11.6889 48.5016 11.1228 44.7461 10.458C40.9906 9.78418 36.6871 9.02051 35.1777 8.75097C20.2906 6.0916 16.7148 5.45371 16.6879 5.42675C16.616 5.35488 17.218 2.27324 17.3438 2.08457C17.5234 1.80605 17.9996 1.51855 18.2691 1.51855C18.3859 1.51855 25.9598 2.84824 35.0969 4.48339ZM34.0098 10.0537C43.4703 11.7428 51.3227 13.1443 51.4484 13.1803L51.682 13.2432L50.532 19.8467C49.9031 23.4764 49.3371 26.6029 49.2832 26.7916C49.1125 27.3936 48.5555 27.5912 47.4684 27.4564L46.7676 27.3756V22.0568C46.7676 16.1541 46.7676 16.19 46.1836 15.4174C45.977 15.1479 45.6895 14.9232 45.3211 14.7346L44.7641 14.4561H29.9488C15.2684 14.4561 15.1426 14.4561 15.1426 14.2764C15.1426 14.1236 16.2207 7.86152 16.3645 7.15175C16.4094 6.94511 16.4543 6.90019 16.607 6.94511C16.7148 6.96308 24.5492 8.36465 34.0098 10.0537ZM44.5574 16.0193C44.7191 16.0822 44.9348 16.2529 45.0426 16.3877L45.2402 16.6393V26.1088C45.2402 34.8775 45.2313 35.6053 45.0875 35.8479C44.7461 36.4139 46.0309 36.3779 27.3164 36.3779C12.2676 36.3779 10.2551 36.36 10.0215 36.2432C9.45547 35.9467 9.48242 36.5037 9.48242 26.1178C9.48242 15.651 9.4375 16.4416 10.0574 16.0643C10.327 15.9025 10.7582 15.8936 27.2984 15.8936C41.5117 15.8936 44.3059 15.9115 44.5574 16.0193Z" fill="#2C2C2C"/>
                                <path d="M13.2558 23.8268C12.7886 23.9795 12.2316 24.5814 12.1058 25.0756C11.971 25.5967 11.9621 27.7709 12.0968 28.2291C12.2136 28.6693 12.6628 29.1725 13.121 29.3791C13.4445 29.5318 13.7769 29.5498 16.589 29.5498C19.6706 29.5498 19.6976 29.5498 20.0929 29.3432C20.3085 29.2264 20.614 28.9568 20.7578 28.7502L21.0273 28.3639L21.0542 26.8275C21.0722 25.8932 21.0453 25.1564 20.9913 24.9588C20.8656 24.5455 20.2097 23.9346 19.7605 23.8088C19.2843 23.674 13.6781 23.692 13.2558 23.8268ZM19.5269 25.3451C19.5988 25.417 19.6347 25.8303 19.6347 26.6209C19.6347 27.5732 19.6078 27.8158 19.482 27.9506C19.3472 28.1033 19.1406 28.1123 16.607 28.1123C14.891 28.1123 13.8038 28.0764 13.696 28.0225C13.5433 27.9326 13.5253 27.8158 13.5253 26.6389C13.5253 25.9381 13.5523 25.3271 13.5882 25.3002C13.6152 25.2643 14.9449 25.2373 16.5351 25.2373C18.6554 25.2373 19.446 25.2643 19.5269 25.3451Z" fill="#2C2C2C"/>
                                <path d="M12.5551 32.1822C12.2856 32.4697 12.2946 32.91 12.5821 33.1885L12.7977 33.4131H15.1606C17.7211 33.4131 17.8379 33.3951 18.0176 32.91C18.1165 32.6494 17.9727 32.1822 17.7481 32.0654C17.6493 32.0115 16.5711 31.9756 15.1606 31.9756C12.7528 31.9756 12.7438 31.9756 12.5551 32.1822Z" fill="#2C2C2C"/>
                                <path d="M20.632 32.2092C20.3804 32.5326 20.3894 32.9189 20.6679 33.1885L20.8835 33.4131H23.2734H25.6722L25.9417 33.1436C26.1663 32.91 26.2023 32.8201 26.1574 32.5775C26.0406 31.9846 25.9956 31.9756 23.2734 31.9756H20.8117L20.632 32.2092Z" fill="#2C2C2C"/>
                                <path d="M28.7179 32.2092C28.5023 32.4787 28.4843 32.7033 28.6371 32.9908C28.8527 33.3951 28.9066 33.4041 31.4312 33.4131H33.839L34.0546 33.1795C34.3242 32.883 34.3421 32.5236 34.0906 32.2092L33.9109 31.9756H31.4043H28.8976L28.7179 32.2092Z" fill="#2C2C2C"/>
                                <path d="M36.8937 32.1283C36.7949 32.2182 36.6781 32.4158 36.6512 32.5775C36.6062 32.8201 36.6422 32.91 36.8668 33.1436L37.1363 33.4131H39.5351H41.925L42.1406 33.1885C42.4371 32.901 42.4461 32.4428 42.1586 32.1732C41.9519 31.9846 41.889 31.9756 39.5172 31.9756C37.334 31.9756 37.0644 31.9936 36.8937 32.1283Z" fill="#2C2C2C"/>
                            </svg>
                        </span>

                        <h3 class="dm-sans font-medium text-lg text-gray-12">{{ __('Payment Information') }}</h3>
                    </div>
                    @php
                        $currentTime = \Illuminate\Support\Carbon::now();
                        $hoursDiff = $order->created_at->diffInHours($currentTime);
                    @endphp
                    <div class="flex flex-wrap gap-2 items-center mt-11 lg:mb-38p mb-3">
                        <p class="roboto-medium font-medium text-gray-10 capitalize text-base">{{ __('status') }}:</p>
                         <span class="{{ $order->payment_status == 'Paid' ? 'bg-green-2 text-green-1' : 'bg-pinks-2 text-reds-3' }}  px-3 text-lg w-max py-2 rounded-sm dm-sans font-medium {{ languageDirection() == 'ltr' ? 'ml-2 mr-1' : 'mr-2 ml-1' }}">{{$order->payment_status }}</span>
                            @if($hoursDiff <= 24 && $order->order_status_id == 1)
                            <a class="text-sm primary-bg-color px-30p py-3 rounded text-white"href="{{ route('site.orderPayment.guest', ['reference' => $order->reference]) }}">{{ __('Pay Now') }}</a>
                            @endif
                        @if(($order_detail->order_status_id == 8) && ($order_detail->order_status_id !== 9) && $order_detail->track_code != null )
                            <form action="{{ route('orders.receive', $order_detail->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                        style="background-color: #1ab860; color: #f2f2f2; border: none; padding: 8px 16px; cursor: pointer; transition: background-color 0.3s;"
                                        onmouseover="this.style.backgroundColor='#00cc00'; this.style.color='#fff';"
                                        onmouseout="this.style.backgroundColor='#1ab860'; this.style.color='#f2f2f2';">
                                    {{__('Confirm Order')}}
                                </button>
                            </form>
                        @endif

                        @if ((($order_detail->isRefundable()) && ($order_detail->order_status_id == 9) && (\Carbon\Carbon::parse($order_detail->received_at) -> diffInDays(now()) <= 15)) || ((\Carbon\Carbon::parse($order_detail->created_at) -> diffInMonths(now()) >= 2) && !empty($order_detail->received_at)))
                            <form action="{{route('site.orderRefund.all', ['order_id' => $order->id, 'product_id' => $order_detail->product_id])}}" method="post">
                                <input type="hidden" name="id" value="{{$order_detail->id}}">
                                @csrf
                                <button  type="submit" class="text-white text-sm roboto-medium font-medium  items-center justify-center order-card-btn bg-orange-5 py-1.5 rounded-sm px-2 w-full flex" style="margin-top: 10px; margin-bottom: 10px;">
                                    {{ __('Open dispute') }}
                                </button>
                            </form>
                        @endif
                        @if ((optional($order_detail->refund)->status == 'Declined') && (\Carbon\Carbon::parse(optional($order_detail->refund)->updated_at) -> diffInHours(now()) <= 24))
                            <a class="text-sm roboto-medium font-medium items-center justify-center  order-card-btn w-24 bg-green-500 text-white py-1.5 rounded-sm px-2 flex" style="margin-bottom: 5px"
                               href="{{ route('site.createRefundRequest', ['order_id' => $order->id, 'product_id' => $order_detail->product_id]) }}">
                                {{ __('Сhallenge') }}
                            </a>
                        @endif
                        
                        @if(auth()->user() && auth()->user()->review()->where('product_id', $order->product_id)->count() == 0 && preference('review_left') == 0 && $order->order_status_id == 9)
                            <div class="edit-modal-parent w-full" x-data="{ showModalEdit: false,
                                showModal: false}"
                                :class="{'overflow-y-hidden': showModalEdit}" x-cloak
                                @keydown.window.escape="showModalEdit = false" id="item-details-container">
                                <main class="w-full flex flex-col sm:flex-row justify-start items-center max-w-xs mt-5">
                                    <button id="review-open-modal-btn" class="w-full dm-sans flex flex-row justify-between transition duration-200 items-center cursor-pointer font-medium text-base text-white hover:bg-white bg-yellow-1 hover:text-gray-12 hover:border-gray-12 border py-2 px-4 rounded"
                                        @click="showModalEdit = true">
                                        {{ __('Add review') }}
                                        <span class="text-xl pt-1">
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
                                                    <input type="hidden" id="product_id" value="{{ $order->id }}">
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
                        @endif
                    </div>
                    <div class="flex flex-wrap gap-2 items-center justify-center mt-11 lg:mb-38p mb-3">
                        @php
                            $code = $order_detail->productAll->code;
                        @endphp

                    @if($order_detail->productAll->deleted_at == null && $order->payment_status == 'Paid' && ($order_detail->vendorAll->status == 'Active'))
                            @include('site.layouts.includes.orders.add_to_cart_button')
                        @endif

                    </div>
                </div>

                @php
                    $shippingAddress = $order->getShippingAddress();
                    $billingAddress = $order->getBillingAddress();
                @endphp
                <div class="xl:px-30p px-5 border border-gray-2 pb-6">
                    <div class="flex mt-11">
                        <span class="{{ languageDirection() == 'ltr' ? 'mr-4' : 'ml-4' }}">
                            <svg class="neg-transition-scale" xmlns="http://www.w3.org/2000/svg" width="56" height="41" viewBox="0 0 56 41" fill="none">
                                <rect x="23.3569" y="17.9004" width="10.7315" height="10.7315" rx="2" fill="#F37012"/>
                                <rect y="0.225586" width="20.8318" height="20.8318" rx="2" fill="#F37012"/>
                                <path d="M13.1786 2.07299C12.8971 2.1877 12.7928 2.68824 12.5425 5.38904L12.2714 8.20455L7.34947 8.23583L2.42754 8.25668L2.21898 8.52781C2.09385 8.68422 2 8.87193 2 8.94492C2 9.24733 2.2607 9.6123 2.55267 9.71658C2.7508 9.77914 4.53396 9.82086 7.49545 9.82086H12.1254L12.0733 10.2588C12.0316 10.5091 11.823 12.6781 11.5936 15.0869C11.3642 17.4957 11.1556 19.5291 11.1243 19.5917C11.093 19.696 10.6864 19.7273 9.59144 19.7273C7.83957 19.7273 7.63102 19.8003 7.63102 20.4468C7.63102 21.1455 7.83957 21.2289 9.51845 21.2706C10.6238 21.3019 10.9679 21.3436 10.9679 21.4479C10.9679 21.5209 10.6864 24.4824 10.3422 28.0174C9.99813 31.5524 9.71658 34.6495 9.71658 34.8997C9.71658 35.1813 9.78957 35.4316 9.91471 35.588C10.1128 35.8278 10.165 35.8382 12.042 35.8695L13.9607 35.9008L14.0858 36.4743C14.2631 37.3711 14.8783 38.4556 15.6604 39.2273C17.9128 41.4693 21.3749 41.5735 23.7733 39.4775C24.6805 38.685 25.4521 37.3711 25.619 36.3283L25.692 35.8904H31.9904H38.2888L38.3513 36.1719C38.7476 37.9968 39.9259 39.561 41.4797 40.3535C42.1888 40.7184 43.388 41 44.1805 41C44.973 41 46.1722 40.7184 46.8813 40.3535C48.4037 39.5818 49.6134 37.9655 50.0096 36.1824L50.0722 35.8904H51.7824C53.5968 35.8904 54.0452 35.807 54.2225 35.442C54.3997 35.0874 55.2131 27.8193 55.3487 25.3479C55.4217 23.9401 55.3278 23.0329 54.9524 21.7607C54.0035 18.4759 51.3965 15.8898 48.0179 14.8575C47.1628 14.5968 46.923 14.5759 44.4933 14.5238L41.8864 14.4612L41.9176 14.0441C41.9281 13.8147 42.1471 11.1973 42.4078 8.21497C42.6684 5.24305 42.877 2.74037 42.877 2.65695C42.877 2.58396 42.7623 2.39626 42.6163 2.2607L42.366 2H34.0864C25.911 2 25.8171 2 25.5877 2.20856C25.254 2.52139 25.2749 3.06364 25.6294 3.34519C25.9005 3.56417 25.9735 3.56417 33.5545 3.56417C40.7706 3.56417 41.2086 3.5746 41.2086 3.74144C41.2086 4.10642 39.3211 25.7233 39.2794 25.8484C39.2481 25.9527 36.4222 25.984 25.6607 25.984H12.0941L12.1463 25.5356C12.188 25.2957 12.2922 24.2425 12.3861 23.1997L12.5634 21.3019L15.3059 21.2706C17.819 21.2393 18.0588 21.2184 18.257 21.0412C18.4029 20.9056 18.4759 20.7179 18.4759 20.4468C18.4759 19.7481 18.3821 19.7273 15.3789 19.7273C13.4289 19.7273 12.7406 19.696 12.7406 19.6021C12.7406 19.4249 13.5644 10.8949 13.6374 10.3214L13.7 9.83128L17.9545 9.8C21.9693 9.76872 22.2195 9.75829 22.4281 9.57059C22.7096 9.30989 22.7201 8.74679 22.4385 8.46524C22.2404 8.26711 22.0944 8.25668 18.0588 8.25668H13.8877V7.93342C13.8877 7.54759 14.1797 4.3984 14.2631 3.89786L14.3152 3.56417H18.7262C23.0329 3.56417 23.1476 3.56417 23.4187 3.34519C23.7733 3.06364 23.7941 2.52139 23.4604 2.20856C23.2414 2 23.1267 2 18.2778 2.01043C15.5457 2.01043 13.2516 2.04171 13.1786 2.07299ZM44.7332 18.2882C44.6289 19.5083 44.5246 20.5719 44.4933 20.6345C44.462 20.7388 44.0449 20.7701 42.877 20.7701C42.0219 20.7701 41.3128 20.7492 41.3128 20.7179C41.3128 20.5928 41.6257 17.1099 41.6778 16.6198L41.7404 16.0775H43.3254H44.9104L44.7332 18.2882ZM48.0283 16.5051C50.5623 17.3497 52.7521 19.6856 53.5134 22.3342C53.7636 23.1997 53.9305 25.692 53.7532 25.8067C53.7011 25.838 53.3987 25.7545 53.0858 25.6086C52.6479 25.4 52.1473 24.962 50.8021 23.596C49.2797 22.0422 48.9877 21.8024 48.2995 21.4583C47.8719 21.2602 47.215 21.0099 46.8396 20.916C46.4642 20.8222 46.1409 20.7283 46.1305 20.7179C46.0783 20.6762 46.4225 16.5051 46.485 16.2965C46.5372 16.1193 47.1003 16.1922 48.0283 16.5051ZM46.8083 22.5219C47.7676 22.8243 48.2473 23.1893 50.0201 24.9933C51.4487 26.4428 51.7928 26.7348 52.3767 27.0163C52.7626 27.1936 53.1693 27.3396 53.2944 27.3396C53.4195 27.3396 53.5447 27.4021 53.5759 27.4751C53.6385 27.642 52.9294 34.0655 52.8356 34.2219C52.7939 34.2845 52.1995 34.3262 51.4278 34.3262H50.093L49.9158 33.6171C49.457 31.6984 47.8406 29.9882 45.9636 29.3939C44.9313 29.0706 43.4297 29.0706 42.3973 29.3939C40.5203 29.9882 38.904 31.6984 38.4452 33.6171L38.2679 34.3262L32.0008 34.3053L25.7233 34.2741L25.5981 33.711C25.0246 31.104 22.5219 29.1123 19.8316 29.1123C17.162 29.1123 14.6385 31.1249 14.065 33.711L13.9398 34.2741H12.6364C11.5414 34.2741 11.3329 34.2532 11.3433 34.1176C11.3433 34.0342 11.4893 32.5222 11.6561 30.7495L11.9586 27.5481H25.9422C35.8799 27.5481 40.0198 27.5168 40.2596 27.4334C40.4369 27.3709 40.6246 27.2353 40.6767 27.1414C40.7289 27.0476 40.854 26.0361 40.9479 24.889C41.0417 23.742 41.1356 22.6992 41.1668 22.5636L41.2086 22.3342H43.7008C45.8176 22.3342 46.2869 22.3655 46.8083 22.5219ZM21.3644 30.9684C23.4187 31.7505 24.6075 33.9925 24.0652 36.0989C23.2206 39.4045 19.1642 40.5307 16.7553 38.1324C13.9398 35.3168 16.0671 30.5096 20.0401 30.7182C20.4676 30.739 21.062 30.8537 21.3644 30.9684ZM45.2024 30.8329C47.2254 31.3543 48.5289 33.0123 48.5289 35.0561C48.5289 36.2971 48.1848 37.1417 47.3193 38.0594C45.5987 39.8738 42.7623 39.8738 41.0417 38.0594C40.1762 37.1417 39.8321 36.2971 39.8321 35.0561C39.8321 33.8048 40.2909 32.7412 41.1981 31.8965C42.3139 30.8537 43.7842 30.4575 45.2024 30.8329Z" fill="#2C2C2C"/>
                                <path d="M18.6846 32.46C17.6314 32.9293 17.0161 33.8991 17.0161 35.0566C17.0265 36.6833 18.2153 37.8721 19.8316 37.8721C21.4479 37.8721 22.6367 36.6833 22.6471 35.0566C22.6471 33.4403 21.4584 32.2411 19.8316 32.2411C19.3728 32.2411 18.9974 32.314 18.6846 32.46ZM20.718 34.1702C21.0412 34.4935 21.083 34.6082 21.083 35.0566C21.083 35.505 21.0412 35.6197 20.718 35.9429C20.3947 36.2662 20.28 36.3079 19.8316 36.3079C19.3832 36.3079 19.2685 36.2662 18.9453 35.9429C18.622 35.6197 18.5803 35.505 18.5803 35.0566C18.5803 34.6082 18.622 34.4935 18.9453 34.1702C19.2685 33.8469 19.3832 33.8052 19.8316 33.8052C20.28 33.8052 20.3947 33.8469 20.718 34.1702Z" fill="#2C2C2C"/>
                                <path d="M43.169 32.3864C42.585 32.5949 42.0115 33.1059 41.6674 33.7211C41.4067 34.1904 41.365 34.3885 41.365 35.0559C41.365 35.7233 41.4067 35.9214 41.6674 36.3907C42.2096 37.3709 43.0752 37.8818 44.1805 37.8818C45.2858 37.8818 46.1514 37.3709 46.6936 36.3907C46.9543 35.9214 46.996 35.7233 46.996 35.0559C46.996 34.3885 46.9543 34.1904 46.6936 33.7211C46.1409 32.7409 45.3171 32.2508 44.1805 32.2508C43.8364 32.2508 43.3776 32.3134 43.169 32.3864ZM44.8687 33.9818C45.192 34.1695 45.484 34.6805 45.484 35.0559C45.484 35.4313 45.192 35.9423 44.8479 36.1404C44.2014 36.5158 43.3463 36.276 43.0334 35.619C42.8353 35.2019 42.8353 34.9099 43.0334 34.4928C43.3358 33.8463 44.2222 33.6064 44.8687 33.9818Z"  fill="#2C2C2C"/>
                                <path d="M5.02399 14.7431C4.58602 15.2227 4.86757 15.9005 5.57666 16.0257C5.77479 16.0674 6.77586 16.0778 7.80821 16.057C9.9772 16.0257 10.1336 15.9631 10.1336 15.2332C10.1336 14.5449 9.99805 14.5136 7.45367 14.5136C5.31597 14.5136 5.23254 14.5241 5.02399 14.7431Z" fill="#2C2C2C"/>
                            </svg>
                        </span>
                        <h3 class="dm-sans font-medium text-lg text-gray-12">{{ __('Shipping Address') }}</h3>
                    </div>
                    <div class="mt-8">
                        <p class="roboto-medium text-black mb-1.5 break-all"> <span class="font-bold">{{ __('Name') }}:</span> {{ $shippingAddress->first_name . ' ' . $shippingAddress->last_name }}</p>
                        <p class="roboto-medium text-black mb-1.5 break-all"><span class="font-bold">{{ __('Street address') }}:</span> {{ $shippingAddress->address_1 }}
                            {{ !empty($shippingAddress->address_2) ? ', ' . $shippingAddress->address_2 . ',' : '' }}</p>
                        <p class="roboto-medium text-black mb-1.5 break-all"><span class="font-bold">{{ __('City') }}:</span> {{ $shippingAddress->city }}</p>
                        <p class="roboto-medium text-black mb-1.5 break-all"><span class="font-bold">{{ __('Postcode') }}:</span> {{ $shippingAddress->zip }}</p>
                        <p class="roboto-medium text-black mb-1.5 break-all"><span class="font-bold">{{ __('State') }}:</span> {{ $shippingAddress->state }}</p>
                        <p class="roboto-medium text-black mb-1.5 break-all"><span class="font-bold">{{ __('Country') }}:</span> {{ $shippingAddress->country }}</p>
                    </div>
                    @if(!empty($order->note))
                    <div>
                        <p class="mt-30p dm-sans font-medium text-gray-12">{{ __('Delivery Instructions') }}:</p>
                        <p class="mt-2 roboto-medium font-medium text-gray-10 text-sm break-all {{ languageDirection() == 'ltr' ? 'pr-5' : 'pl-5' }}">{{ $order->note }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    <div class="my-16">


            <br>
            @if (!empty($order->note))
                {{ __('Note') }}: {{ $order->note }}
            @endif

                @include('site.order.order_details_invoice_print')

    </div>
    </div>
@endsection
@section('js')
    <script>
        const itemId = {{ $order_detail->product_id}}

        const openModalBtn = document.getElementById('openModalBtn');
        const modal = document.getElementById('modal');
        const confirmBtn = document.getElementById('confirmBtn');
        const cancelBtn = document.getElementById('cancelBtn');

        openModalBtn.addEventListener('click', () => {
            modal.style.display = 'flex';
        });

        confirmBtn.addEventListener('click', () => {
            alert('Действие подтверждено');
            modal.style.display = 'none';
        });

        cancelBtn.addEventListener('click', () => {
            modal.style.display = 'none';
        });

    </script>
@endsection
