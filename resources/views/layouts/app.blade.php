<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/js/app.js'])
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light mb-3">
  <div class="container">
    <a class="navbar-brand" href="{{ url('/') }}">{{ config('app.name') }}</a>
    <div>
      <a href="{{ route('products.list') }}" class="btn btn-link">Products</a>
      <a href="{{ route('cart.index') }}" class="btn btn-link">Cart</a>
      @auth
        <a href="{{ route('orders.index') }}" class="btn btn-link">My Orders</a>
        @if(auth()->user()->isAdmin())
          <a href="{{ route('admin.dashboard') }}" class="btn btn-link">Admin</a>
        @endif
        <form method="POST" action="{{ route('logout') }}" style="display:inline">@csrf<button class="btn btn-link">Logout</button></form>
      @else
        <a href="{{ route('login') }}" class="btn btn-link">Login</a>
      @endauth
    </div>
  </div>
</nav>

<div class="container">
    @include('partials.alerts')
    @yield('content')
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
@stack('scripts')
</body>
</html>
