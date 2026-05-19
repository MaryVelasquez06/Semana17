@extends('layouts.app')

@section('content')
  <div class="container">
    <h2>Registrar libro</h2>
    <div id="app">
      <BookForm action="{{ route('books.store') }}" :categories='@json($categories)' csrf="{{ csrf_token() }}"></BookForm>
    </div>
  </div>
@endsection
