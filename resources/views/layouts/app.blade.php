<!DOCTYPE html>
<html lang='id'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>@yield('title', 'CineTix') - CineTix</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        :root { --bg: #0f0d1a; --card: #1b1830; --line: #2e2a4a; --text: #e9e7f5; --muted: #9a96b8; --primary: #7c3aed; --primary2: #6d28d9; }
        body { font-family: system-ui, 'Segoe UI', Arial, sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; }
        a { color: inherit; text-decoration: none; }
        .container { max-width: 1100px; margin: 0 auto; padding: 24px 20px; }
        .navbar { background: #15122a; border-bottom: 1px solid var(--line); }
        .navbar .container { display: flex; align-items: center; justify-content: space-between; padding: 14px 20px; flex-wrap: wrap; gap: 10px; }
        .brand { font-size: 22px; font-weight: 800; color: #a78bfa; }
        .nav-right { display: flex; align-items: center; gap: 16px; font-size: 14px; }
        .nav-right a:hover { color: #a78bfa; }
        .btn { display: inline-block; background: var(--primary); color: #fff; border: none; padding: 10px 18px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; }
        .btn:hover { background: var(--primary2); }
        .btn-sm { padding: 6px 12px; font-size: 13px; }
        .btn-green { background: #16a34a; } .btn-green:hover { background: #15803d; }
        .btn-red { background: #dc2626; } .btn-red:hover { background: #b91c1c; }
        .btn-outline { background: transparent; border: 1px solid var(--line); color: var(--text); }
        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; }
        .alert-success { background: #052e16; color: #86efac; border: 1px solid #166534; }
        .alert-error { background: #3b0a0a; color: #fca5a5; border: 1px solid #7f1d1d; }
        .card { background: var(--card); border: 1px solid var(--line); border-radius: 14px; padding: 22px; }
        h1 { font-size: 26px; margin-bottom: 6px; }
        h2 { font-size: 20px; margin-bottom: 14px; }
        .muted { color: var(--muted); font-size: 14px; }
        label { display: block; font-size: 14px; font-weight: 600; margin-bottom: 6px; }
        input, select { width: 100%; padding: 11px 13px; background: #120f24; color: var(--text); border: 1px solid var(--line); border-radius: 8px; font-size: 15px; margin-bottom: 14px; }
        input:focus, select:focus { outline: none; border-color: var(--primary); }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(190px, 1fr)); gap: 18px; }
        .movie { background: var(--card); border: 1px solid var(--line); border-radius: 14px; overflow: hidden; transition: transform .15s; }
        .movie:hover { transform: translateY(-4px); }
        .poster { height: 240px; display: flex; align-items: center; justify-content: center; font-size: 54px; font-weight: 800; color: rgba(255,255,255,.85); }
        .movie-body { padding: 14px; }
        .movie-title { font-weight: 700; margin-bottom: 4px; }
        .badge { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; }
        .b-PENDING { background: #422006; color: #fbbf24; }
        .b-SUCCESS { background: #052e16; color: #4ade80; }
        .b-FAILED { background: #3b0a0a; color: #f87171; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { padding: 12px 10px; text-align: left; border-bottom: 1px solid var(--line); vertical-align: top; }
        th { color: var(--muted); font-weight: 600; }
        .row { display: flex; gap: 8px; flex-wrap: wrap; }
        .filters a { padding: 7px 14px; border: 1px solid var(--line); border-radius: 999px; font-size: 13px; }
        .filters a.active { background: var(--primary); border-color: var(--primary); }
        .auth-box { max-width: 420px; margin: 40px auto; }
        @media (max-width: 600px) { .poster { height: 190px; } h1 { font-size: 22px; } }
    </style>
</head>
<body>
    <nav class='navbar'>
        <div class='container'>
            <a href='{{ route('home') }}' class='brand'>CineTix</a>
            <div class='nav-right'>
                <a href='{{ route('home') }}'>Film</a>
                @auth
                    <a href='{{ route('transactions.index') }}'>Pesanan</a>
                    <span class='muted'>{{ Auth::user()->name }}</span>
                    <form method='POST' action='{{ route('logout') }}'>
                        @csrf
                        <button type='submit' class='btn btn-sm btn-red'>Logout</button>
                    </form>
                @else
                    <a href='{{ route('login') }}'>Login</a>
                    <a href='{{ route('register') }}' class='btn btn-sm'>Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class='container'>
        @if (session('success'))
            <div class='alert alert-success'>{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class='alert alert-error'>
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @yield('content')
    </main>
    <footer style="text-align:center; padding:24px; margin-top:40px; border-top:1px solid #2e2a47; color:#9d99b8; font-size:14px;">
    &copy; {{ date('Y') }} CineTix.
</footer>
</body>
</html>