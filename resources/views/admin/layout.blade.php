<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Fleet admin') | Northline Rentals</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/car-rental.css') }}">
</head>
<body class="admin-body">
    <header class="admin-header">
        <div class="container admin-header-inner">
            <a class="brand" href="{{ route('home') }}">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 40 40" fill="none"><path d="M7 25.5h26l-2.7-8.2a3 3 0 0 0-2.9-2.1H12.6a3 3 0 0 0-2.9 2.1L7 25.5Z" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round"/><path d="M7 25.5v4.2h4.2m21.8-4.2v4.2h-4.2M12 25.5h16M13 30h14" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/><circle cx="13" cy="25.5" r="1.5" fill="currentColor"/><circle cx="27" cy="25.5" r="1.5" fill="currentColor"/></svg>
                </span>
                <span class="brand-name">NORTHLINE<span>FLEET ADMIN</span></span>
            </a>
            @auth
                <div class="admin-header-actions">
                    <span>{{ auth()->user()->name }}</span>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button class="btn btn-outline-dark btn-sm" type="submit">Log out</button>
                    </form>
                </div>
            @endauth
        </div>
    </header>
    <main class="container admin-main">
        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>
