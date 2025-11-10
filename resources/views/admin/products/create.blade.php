@extends('layouts.app')
@section('content')
<h3>Add Product</h3>
<form method="POST" action="{{ route('admin.products.store') }}">
  @csrf
  <div class="mb-3"><label>Name</label><input name="name" class="form-control" value="{{ old('name') }}"></div>
  <div class="mb-3"><label>Description</label><textarea name="description" class="form-control">{{ old('description') }}</textarea></div>
  <div class="mb-3"><label>Price</label><input name="price" class="form-control" value="{{ old('price') }}"></div>
  <div class="mb-3"><label>Stock</label><input name="stock_quantity" class="form-control" value="{{ old('stock_quantity',0) }}"></div>
  <button class="btn btn-primary">Save</button>
</form>
@endsection
