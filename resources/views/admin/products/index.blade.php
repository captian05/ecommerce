@extends('layouts.app')
@section('content')
<h3>Products</h3>
<a href="{{ route('admin.products.create') }}" class="btn btn-success mb-2">Add Product</a>
<table class="table">
<thead><tr><th>ID</th><th>Name</th><th>Price</th><th>Stock</th><th>Actions</th></tr></thead>
<tbody>
@foreach($products as $p)
<tr>
 <td>{{ $p->id }}</td>
 <td>{{ $p->name }}</td>
 <td>₹{{ number_format($p->price,2) }}</td>
 <td>{{ $p->stock_quantity }}</td>
 <td>
   <a href="{{ route('admin.products.edit', $p) }}" class="btn btn-sm btn-primary">Edit</a>
   <form action="{{ route('admin.products.destroy', $p) }}" method="POST" style="display:inline">
     @csrf @method('DELETE')
     <button class="btn btn-sm btn-danger">Delete</button>
   </form>
 </td>
</tr>
@endforeach
</tbody>
</table>
{{ $products->links() }}
@endsection
