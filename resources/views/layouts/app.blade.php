<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TopUpKu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/topupku.css') }}" rel="stylesheet">
</head>
<body>
@auth
@php
    // [route, label, ikon, pola route aktif]
    $menu = [
        'Penjualan' => [['home', 'Dashboard', 'grid-1x2', 'home'], ['orders.index', 'Pesanan', 'receipt', 'orders.*']],
        'Master data' => [['customers.index', 'Pelanggan', 'people', 'customers.*'], ['products.index', 'Produk', 'box-seam', 'products.*'], ['games.index', 'Game', 'controller', 'games.*']],
    ];
@endphp
<div class="d-flex shell">
    <aside class="sidebar">
        <a class="brand" href="{{ route('home') }}">TopUpKu</a>
        <nav class="nav flex-column">
            @foreach ($menu as $group => $items)
                <div class="nav-label">{{ $group }}</div>
                @foreach ($items as [$route, $label, $icon, $pattern])
                    <a class="nav-link {{ request()->routeIs($pattern) ? 'active' : '' }}" href="{{ route($route) }}" @if (request()->routeIs($pattern)) aria-current="page" @endif>
                        <i class="bi bi-{{ $icon }}"></i>{{ $label }}
                    </a>
                @endforeach
            @endforeach
        </nav>
        <div class="sidebar-user">
            <div>
                <div class="name">{{ Auth::user()->name }}</div>
                <div class="role">{{ ucfirst(Auth::user()->role) }}</div>
            </div>
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button class="btn btn-outline-secondary btn-sm w-100"><i class="bi bi-box-arrow-right"></i>Keluar</button>
            </form>
        </div>
    </aside>
    <main class="content">
@else
    <main class="guest">
        <div class="guest-brand">TopUpKu</div>
@endauth
        @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
        @if ($errors->any() && !request()->routeIs('login'))
            <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        @endif
        @yield('content')
    </main>
@auth
</div>
@endauth
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
