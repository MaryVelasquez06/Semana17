<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Librería')</title>
    @vite(['resources/css/app.css'])
</head>
<body>
    <div class="container">
        <header class="header">
            <h1>@yield('title', 'Librería')</h1>
            <a href="{{ route('home') }}" class="btn">Inicio</a>
        </header>

        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @yield('content')
    </div>
</body>
</html>
