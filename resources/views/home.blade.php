<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Librería - Inicio</title>
  @vite(['resources/js/app.js','resources/css/app.css'])
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>Librería</h1>
      <a href="{{ route('books.create') }}" class="btn">Registrar libro</a>
    </div>

    <div id="app">
      <BookList :books='@json($books)'></BookList>
    </div>
  </div>
</body>
</html>
