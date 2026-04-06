<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halcon Web System</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        nav { margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #ccc; }
        nav a { margin-right: 15px; text-decoration: none; color: #333; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .alert { padding: 10px; background-color: #d4edda; color: #155724; margin-bottom: 15px; }
    </style>
</head>
<body>

    @auth
    <nav>
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('users.index') }}">Manage Users</a>
        <a href="{{ route('orders.index') }}">Manage Orders</a>
        <a href="{{ route('orders.archived') }}">Archived Orders</a>
        <form action="/logout" method="POST" style="display:inline; float:right;">
            @csrf
            <button type="submit">Logout ({{ auth()->user()->username }})</button>
        </form>
    </nav>
    @endauth

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <main>
        @yield('content')
    </main>

</body>
</html>