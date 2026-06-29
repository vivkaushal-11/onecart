<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="app-url" content="{{ url('/') }}">
    <title>OneCart | Admin Portal</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="admin-shell">
    <aside class="admin-sidebar">
        <a class="brand admin-brand" href="{{ route('admin.dashboard') }}">OneCart</a>
        <nav class="admin-nav">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.products') }}">Products</a>
            <a href="{{ route('admin.customers') }}">Customers</a>
            <a href="{{ route('admin.categories') }}">Categories</a>
            <a href="{{ route('admin.brands') }}">Brands</a>
            <a href="{{ route('admin.legal') }}">Legal Contents</a>
            <a href="{{ route('admin.transactions') }}">Transactions</a>
            <a href="{{ route('admin.orders') }}">Orders</a>
            <a href="{{ route('admin.users') }}">Users</a>
            <a href="{{ route('admin.settings') }}">Settings</a>
        </nav>
    </aside>
    <main class="admin-main">
        @yield('content')
    </main>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
