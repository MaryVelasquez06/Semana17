<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title', 'Librería')</title>
  @vite(['resources/js/app.js','resources/css/app.css'])
</head>
<body>
  <div class="container">
    @if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
    @yield('content')
  </div>
</body>
</html>
