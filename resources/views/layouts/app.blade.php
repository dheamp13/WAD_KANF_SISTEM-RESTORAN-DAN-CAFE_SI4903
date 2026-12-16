<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <p>
        <a href="{{ route('staff.index') }}">Beranda</a>
        <a href="{{ route('staff.detail') }}">| Data Lengkap</a>
    </p>
    <hr>

    @if (session('success'))
        <p style="background:#27ae60;color:white;padding:10px;border-radius:4px">{{ session('success') }}</p>
    @endif

    @yield('content')
</body>
</html>