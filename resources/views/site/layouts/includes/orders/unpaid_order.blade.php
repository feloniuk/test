@if (count($orders) > 0)
    @foreach ($orders as $order)
        @if($order->order_status_id === 1)
            @include('site.layouts.includes.orders.order')
        @endif
    @endforeach
@endif
