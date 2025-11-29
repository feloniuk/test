@if (count($orders) > 0)
    @foreach ($orders as $order)
        @if($order->order_status_id === 4 || $order->order_status_id === 9)
            @include('site.layouts.includes.orders.order')
        @endif
    @endforeach
@endif
