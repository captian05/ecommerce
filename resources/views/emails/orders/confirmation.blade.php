@component('mail::message')
# Order Confirmation

Thanks for your order. Order #{{ $order->id }} placed on {{ $order->created_at->toDayDateTimeString() }}

**Order summary**

@component('mail::table')
| Product | Qty | Unit price | Total |
|---|---:|---:|---:|
@foreach($order->items as $item)
| {{ $item->product->name }} | {{ $item->quantity }} | ₹{{ number_format($item->unit_price,2) }} | ₹{{ number_format($item->total_price,2) }} |
@endforeach
@endcomponent

**Total paid:** ₹{{ number_format($order->total_price,2) }}

Thanks,<br>
{{ config('app.name') }}
@endcomponent
