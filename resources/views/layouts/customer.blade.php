<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="app-url" content="{{ url('/') }}">
    <title>OneCart | Customer Portal</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="customer-shell">
    <header class="site-header">
        <a class="brand" href="{{ route('customer.home') }}">OneCart</a>
        <form class="header-search" action="{{ route('customer.products') }}">
            <input type="search" name="q" placeholder="Search products">
        </form>
        <nav class="nav-links">
            <a href="{{ route('customer.products') }}">Products</a>
            <a href="{{ route('customer.categories') }}">Categories</a>
            <a href="{{ route('customer.about') }}">About</a>
            <a href="{{ route('customer.contact') }}">Contact</a>
            <a href="{{ route('customer.dashboard') }}">Dashboard</a>
            <a href="{{ route('customer.login') }}">Login</a>
            <a class="cart-link" href="{{ route('customer.cart') }}">Cart</a>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div>
            <a class="brand" href="{{ route('customer.home') }}">OneCart</a>
            <p class="footer-copy">A single-vendor ecommerce store for everyday products.</p>
        </div>
        <div class="footer-links">
            <a href="{{ route('customer.products') }}">Products</a>
            <a href="{{ route('customer.dashboard') }}">My Account</a>
            <a href="{{ route('customer.legal', 'privacy-policy') }}">Privacy</a>
            <a href="{{ route('customer.legal', 'terms-and-conditions') }}">Terms</a>
            <a href="{{ route('customer.faq') }}">FAQ</a>
        </div>
        <div class="social-icons" aria-label="Social media">
            <a href="#" aria-label="Facebook">f</a>
            <a href="#" aria-label="Instagram">ig</a>
            <a href="#" aria-label="X">x</a>
            <a href="#" aria-label="LinkedIn">in</a>
        </div>
    </footer>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
