<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>POS Pintar</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background-color: #243949;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%239C92AC' fill-opacity='0.12'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            color: #fff; text-align: center; padding: 24px;
        }
        h1 { font-size: clamp(36px, 7vw, 56px); font-weight: 800; letter-spacing: -.03em; }
        p { margin: 10px 0 32px; opacity: .85; font-size: 18px; }
        a {
            display: inline-block; padding: 14px 44px; border-radius: 12px;
            background: #fff; color: #243949; font-weight: 700; font-size: 17px;
            text-decoration: none; transition: transform .15s ease, box-shadow .15s ease;
        }
        a:hover { transform: translateY(-2px); box-shadow: 0 10px 24px rgba(0,0,0,.2); }
    </style>
</head>
<body>
    <main>
        <h1>POS Pintar</h1>
        <p>Aplikasi kasir &amp; manajemen toko</p>
        @if(Auth::check())
            <a href="{{ route('home') }}">Dashboard</a>
        @else
            <a href="{{ route('login') }}">Masuk</a>
        @endif
    </main>
</body>
</html>
