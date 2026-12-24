<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Brutal Bikes</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body>

    {{-- Header --}}
    <header class="site-header text-center">
        <h1>Welcome to Brutal <span class="accent">Bikes</span></h1>
        <p>Find your next ride.</p>
    </header>

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-dark site-nav">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('home') }}">B<span class="accent">B</span></a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                    aria-controls="menu" aria-expanded="false" aria-label="Open the menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link @if (request()->routeIs('home')) active @endif" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link @if (request()->routeIs('gallery')) active @endif" href="{{ route('gallery') }}">Gallery</a></li>
                    <li class="nav-item"><a class="nav-link @if (request()->routeIs('contact')) active @endif" href="{{ route('contact') }}">Contact</a></li>

                    <!--Admin-->
                    <li class="nav-item admin-label">Admin:</li>
                    <li class="nav-item"><a class="nav-link @if (request()->routeIs('orders.*')) active @endif" href="{{ route('orders.index') }}">Orders</a></li>
                    <li class="nav-item"><a class="nav-link @if (request()->routeIs('motorcycles.*')) active @endif" href="{{ route('motorcycles.index') }}">Motorcycles</a></li>
                    <li class="nav-item"><a class="nav-link @if (request()->routeIs('categories.*')) active @endif" href="{{ route('categories.index') }}">Categories</a></li>
                </ul>
            </div>
        </div>
    </nav>

    {{-- The content of each page goes here --}}
    <main class="container py-5">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="site-footer text-center">
        <strong>Brutal Bikes</strong> &copy; {{ date('Y') }} Brutal Bikes. All rights reserved.
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>