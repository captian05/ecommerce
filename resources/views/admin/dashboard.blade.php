@extends('layouts.app')
@section('content')
<h3>Admin Dashboard</h3>
<div class="row">
  <div class="col-md-6"><div class="card p-3">Total Orders: {{ $totalOrders }}</div></div>
  <div class="col-md-6"><div class="card p-3">Total Revenue: ₹{{ number_format($totalRevenue,2) }}</div></div>
</div>

<a href="{{ route('admin.products.index') }}" class="btn btn-primary mt-3">Manage Products</a>
@endsection
