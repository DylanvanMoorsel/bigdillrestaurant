<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Big Dill Restaurant</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f9f9f9; color: #333; }
        nav { background: #2c2c2c; padding: 1rem 2rem; display: flex; gap: 1.5rem; align-items: center; }
        nav a { color: #fff; text-decoration: none; font-size: 0.95rem; }
        nav a:hover { color: #f0a500; }
        nav .spacer { flex: 1; }
        .container { max-width: 900px; margin: 2rem auto; padding: 0 1rem; }
        .btn { display: inline-block; padding: 0.5rem 1rem; background: #2c2c2c; color: #fff;
               text-decoration: none; border: none; cursor: pointer; border-radius: 4px; font-size: 0.9rem; }
        .btn:hover { background: #f0a500; }
        .btn-danger { background: #c0392b; }
        .btn-danger:hover { background: #a93226; }
        .alert-success { background: #d4edda; color: #155724; padding: 0.75rem 1rem;
                         border-radius: 4px; margin-bottom: 1rem; }
        .alert-error { background: #f8d7da; color: #721c24; padding: 0.75rem 1rem;
                       border-radius: 4px; margin-bottom: 1rem; }
        form input, form textarea, form select {
            display: block; width: 100%; padding: 0.5rem; margin-bottom: 0.75rem;
            border: 1px solid #ccc; border-radius: 4px; font-size: 0.95rem; }
        form label { display: block; margin-bottom: 0.25rem; font-weight: bold; font-size: 0.9rem; }
        table { width: 100%; border-collapse: collapse; background: #fff; }
        table th, table td { padding: 0.75rem 1rem; border-bottom: 1px solid #eee; text-align: left; }
        table th { background: #2c2c2c; color: #fff; }
        h1 { margin-bottom: 1.25rem; }
        h2 { margin-bottom: 1rem; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ route('home') }}">🍔 Big Dill</a>
        <a href="{{ route('menu.index') }}">Menukaart</a>
        <a href="{{ route('contact.index') }}">Contact</a>
        <div class="spacer"></div>
        @auth
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit" class="btn">Uitloggen</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="btn">Inloggen</a>
        @endauth
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert-error">
                <ul style="list-style:none;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>
