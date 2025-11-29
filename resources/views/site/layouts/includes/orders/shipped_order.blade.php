@if (count($orders) > 0)
    @foreach ($orders as $order)
        @if($order->order_status_id === 8)
            @include('site.layouts.includes.orders.order')
        @endif
    @endforeach
@endif
