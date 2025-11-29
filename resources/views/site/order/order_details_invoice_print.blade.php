
@php
    $detail = $orderDetails->first();

@endphp
@if (isActive('Shop'))
    @php $shop = true; @endphp
@endif

<div id="invoice-view-container" class="order-detail__invoice-container">
    <div id="printTable">
        <div class="invoice-header-top">


            <div class="address-side">
                @if (isset($user) && !empty($user->name))
                    <p class="name">{{ $user->name }}</p>
                @endif
            </div>
        </div>
        <div>
            <div class="invoice-sides">
                <div class="invoice-side">
                    <p class="order-invoice">{{ __('Order Invoice:') }} <span class="order-reference">{{ $order->reference }}</span></p>

                </div>
                <div class="invoice-side">
                    <p class="order-invoice">{{ __('Shop Name: ') }} <span class="order-reference">
                                                    @if ($shop)
                                {{ optional($detail->vendor)->name }}
                            @endif

                        </span>
                    </p>

                </div>
                <div class="invoice-side">
                    <p class="order-invoice">{{ __('Order ID: ') }} <span class="order-reference">{{ $order_detail->code_id }}</span></p>

                </div>
            </div>
        </div>
        <div>
            <div class="table">

                <div class="table-body table-info table-flex">
                    @php

                            $opName = '';
                            if ($detail->payloads != null) {
                                $option = (array) json_decode($detail->payloads);
                                $itemCount = count($option);
                                $i = 0;
                                foreach ($option as $key => $value) {
                                    $opName .= $key . ': ' . $value . (++$i == $itemCount ? '' : ', ');
                                }
                            }
                            $productInfo = $orderAction->getProductInfo($detail);
                    @endphp


                    <div class="table-item footer-information table-item_transparent">
                        <div class="table-body__product table-body__info">
                            <img class="product-image" width="40" height="40"
                                 src="{{ $productInfo['image'] }}"/>
                            <div class="product-name">
                                <p class="op-name">{{ $detail->product_name }}
                                    {{ !empty($opName) ? '( ' . $opName . ' )' : '' }}  </p>
                                    @if(!is_null($detail->product) && !is_null($detail->product->description))
                                        <div class="product-content">
                                            <h3 class="product-description__title">{{__('Description')}}</h3>
                                            <p class="product-description">
                                                {!! $detail->product->description !!}
                                            </p>

                                        </div>
                                @endif


                            </div>
                        </div>
                    </div>
                    <div class="table-body__wrapper">
                        <div class="table-item footer-information table-item_transparent table-item__order">
                            <div class="table-body__label">{{ __('Order date') }} :</div>
                            <div class="table-body__value">
                                {{$order_detail->created_at}}

                            </div>


                        </div>
                        <div class="table-item footer-information ">
                            <div class="table-body__label">{{ __('Quantity') }} :</div>
                            <div class="table-body__value">
                                {{ formatCurrencyAmount($detail->quantity) }}

                            </div>


                        </div>
                        <div class="table-item footer-information">
                            <div class="table-body__label">{{ __('Sub Total') }} :</div>
                            <div class="table-body__value">
                                {{ formatNumber(($order_detail->price * $order_detail->quantity) - $order_detail->discount_amount /*optional($order_detail->order->currency)->symbol*/) }}

                            </div>
                        </div>
                        <div class="table-item footer-information">
                            <div class="table-body__label">{{ __('Shipping') }}{{ !is_null($order_detail->shipping_title) ? '( ' . $order_detail->shipping_title . ' )' : null }}
                                :</div>
                            <div class="table-body__value">
                                {{ formatNumber($order_detail->shipping_charge /*optional($order_detail->currency)->symbol*/) }}

                            </div>
                        </div>
                        <div class="table-item footer-information">
                            <div class="table-body__label">{{ __('Tax') }} :</div>
                            <div class="table-body__value">
                                {{ formatNumber($order_detail->tax_charge /*optional($order_detail->order->currency)->symbol*/) }}

                            </div>
                        </div>
                        @if ($order->other_discount_amount > 0 && isActive('Coupon'))

                            <div class="table-item footer-information">
                                <div class="table-body__label">{{ __('Discount') }} :</div>
                                <div class="table-body__value">
                                    {{ formatNumber($order_detail->discount_amount /* optional($order_detail->order->currency)->symbol*/) }}

                                </div>
                            </div>
                        @endif
                        <div class="table-item footer-information">
                            <div class="line" style="position:static!important;"></div>
                        </div>
                        <div class="table-item footer-information table-item__total">
                            <div class="table-body__label">{{ __('Total') }} :</div>
                            <div class="table-body__value">
                                {{ formatNumber(($order_detail->price * $order_detail->quantity) - $order_detail->discount_amount
    + ($order_detail->shipping_charge + $order_detail->tax_charge) /*optional($order_detail->order->currency)->symbol*/) }}

                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div class="delivery-side">
            <p class="delivery-details">{{ __('Delivery Details') }}</p>
                @php
                    $shippingAddress = $order->getShippingAddress();
                    $billingAddress = $order->getBillingAddress();
                @endphp
                <div class="delivery-details__block">
                <div class="addresses">
                    <p class="shipping-address">{{ __('Shipping Address') }} :</p>
                    <p class="shipping-information">
                        <span>{{ __('Name') }}:</span> {{ $shippingAddress->first_name . ' ' . $shippingAddress->last_name }}</p>
                    <p class="shipping-information"><span>{{ __('Street Address') }}:</span>
                        {{ $shippingAddress->address_1 }}{{ !empty($shippingAddress->address_2) ? ', ' . $shippingAddress->address_2 : '' }}
                    </p>
                    <p class="shipping-information"><span>{{ __('City') }}:</span> {{ $shippingAddress->city }}</p>
                    <p class="shipping-information">
                        <span>{{ __('Postcode') . ' / ' . __('ZIP') }}:</span> {{ $shippingAddress->zip }}
                    </p>
                    <p class="shipping-information"><span>{{ __('Country') }}:</span> {{ $shippingAddress->country }}</p>
                    <p class="shipping-information">
                        <span>{{ __('State') . ' / ' . __('Province') }}:</span> {{ $shippingAddress->state }}
                    </p>

                </div>
                <div class="payment">
                    <div>
                        <p class="shipping-address">{{ __('ESTIMATED DELIVERY TIME') }}</p>
                        <p class="shipping-information">{{ __('Office Days') }}</p>
                    </div>
                    <div>
                        <p class="shipping-address">{{ __('PAYMENT') }}</p>
                        @if (!empty(optional($order->paymentMethod)->gateway))
                            <p class="shipping-information">{{ optional($order->paymentMethod)->gateway }}</p>
                        @endif
                    </div>
                </div>
                </div>
        </div>
    </div>
</div>
