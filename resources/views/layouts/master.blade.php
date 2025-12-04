<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; }
        header { background: #333; color: white; padding: 15px; }
        nav a { color: white; margin-right: 15px; text-decoration: none; }
        main { padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table, th, td { border: 1px solid #ccc; }
        th, td { padding: 10px; text-align: left; }
        a.button { padding: 5px 10px; background: #28a745; color: white; text-decoration: none; border-radius: 3px; }
        a.button.delete { background: #dc3545; }
    </style>
</head>
<body>
    <header>
        <h1>Admin Panel</h1>
        <nav>
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.stores.index') }}">Stores</a>
            <a href="{{ route('admin.items.index') }}">Items</a>
            <a href="{{ route('admin.ads.index') }}">Marketing</a>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>
</body>
</html>
