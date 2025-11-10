@extends('layouts.app')
@section('content')
<h3>Your Cart</h3>
@if($items->isEmpty()) <p>Cart empty.</p> @else
<table class="table">
  <thead><tr><th>Product</th><th>Qty</th><th>Unit</th><th>Total</th><th></th></tr></thead>
  <tbody>
  @foreach($items as $item)
    <tr>
      <td>{{ $item->product->name }}</td>
      <td>
        <form method="POST" action="{{ route('cart.update', $item) }}" class="d-flex">
          @csrf
          <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="form-control me-2" style="width:100px;">
          <button class="btn btn-sm btn-primary">Update</button>
        </form>
      </td>
      <td>₹{{ number_format($item->product->price,2) }}</td>
      <td>₹{{ number_format($item->quantity * $item->product->price,2) }}</td>
      <td>
        <form method="POST" action="{{ route('cart.remove', $item) }}">
          @csrf
          <button class="btn btn-sm btn-danger">Remove</button>
        </form>
      </td>
    </tr>
  @endforeach
  </tbody>
</table>

<form method="POST" action="{{ route('orders.place') }}">
  @csrf
  <button class="btn btn-success">Place Order</button>
</form>
@endif
@endsection
