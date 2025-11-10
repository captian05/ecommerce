@extends('layouts.app')
@section('content')
<h3>Products</h3>
<form class="row g-2 mb-3">
  <div class="col-auto"><input name="min_price" class="form-control" placeholder="Min price" value="{{ request('min_price') }}"></div>
  <div class="col-auto"><input name="max_price" class="form-control" placeholder="Max price" value="{{ request('max_price') }}"></div>
  <div class="col-auto"><select name="in_stock" class="form-select">
    <option value="">Any</option>
    <option value="1" {{ request('in_stock')=='1'?'selected':'' }}>In Stock</option>
  </select></div>
  <div class="col-auto"><button class="btn btn-primary">Filter</button></div>
</form>

<div class="row">
@foreach($products as $product)
  <div class="col-md-4 mb-3">
    <div class="card h-100">
      <div class="card-body">
        <h5>{{ $product->name }}</h5>
        <p>{{ Str::limit($product->description,80) }}</p>
        <p>Price: ₹{{ number_format($product->price,2) }}</p>
        <p>Stock: {{ $product->stock_quantity }}</p>
        <form method="POST" action="{{ route('cart.add') }}">
          @csrf
          <input type="hidden" name="product_id" value="{{ $product->id }}">
          <div class="input-group">
            <input type="number" name="quantity" value="1" min="1" class="form-control" style="max-width:90px;">
            <button class="btn btn-success">Add to Cart</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endforeach
</div>

{{ $products->withQueryString()->links() }}
@endsection
