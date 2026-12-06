<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Warehouse Management')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f3f5f8; }
        .navbar { background: #17263c; }
        .card { border: 0; }
        .table td { vertical-align: middle; }
    </style>
</head>
<body>
<nav class="navbar navbar-dark mb-4">
    <div class="container d-flex flex-wrap gap-3">
        <a class="navbar-brand" href="{{ route('home') }}">Warehouse Management</a>
        <div class="d-flex gap-3">
            <a class="text-white text-decoration-none" href="{{ route('catalog.index') }}">Products</a>
            <a class="text-white text-decoration-none" href="{{ route('category-ui.index') }}">Categories</a>
            <a class="text-white text-decoration-none" href="{{ route('supplier-ui.index') }}">Suppliers</a>
        </div>
    </div>
        <div class="d-flex align-items-center gap-3">
            @guest
                <a class="text-white" href="{{ route('login') }}">Login</a>
                <a class="text-white" href="{{ route('register') }}">Register</a>
            @endguest
            @auth
                <span class="text-white">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-sm btn-outline-light">Logout</button>
                </form>
            @endauth
        </div>
</nav>
<main class="container pb-5">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @yield('content')
</main>
</body>
</html>