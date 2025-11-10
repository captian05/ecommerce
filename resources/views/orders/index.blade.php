@extends('layouts.app')
@section('content')
<h3>Your Orders</h3>
@foreach($orders as $order)
 <div class="card mb-2">
  <div class="card-body">
    <h5>Order #{{ $order->id }} — ₹{{ number_format($order->total_price,2) }} — {{ $order->created_at->toDayDateTimeString() }}</h5>
    <ul>
      @foreach($order->items as $item)
        <li>{{ $item->product->name }} — {{ $item->quantity }} × ₹{{ number_format($item->unit_price,2) }}</li>
      @endforeach
    </ul>
  </div>
 </div>
@endforeach
@endsection
