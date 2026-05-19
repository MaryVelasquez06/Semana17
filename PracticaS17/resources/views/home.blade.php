@extends('layouts.app')

@section('title', 'Librería')

@section('content')
    <div class="top-bar">
        <a href="{{ route('books.create') }}" class="btn">Registrar libro</a>
    </div>

    @if($books->isEmpty())
        <p>Aún no hay libros registrados.</p>
    @else
        <div class="book-grid">
            @foreach($books as $book)
                <article class="book-card">
                    <div class="cover-wrapper">
                        <img src="{{ $book->cover_url }}" alt="{{ $book->title }}" class="cover">
                    </div>
                    <div class="book-info">
                        <h2>{{ $book->title }}</h2>
                        <p>{{ $book->author }}</p>
                        <p><small>{{ $book->category->name }}</small></p>
                        <p>{{ $book->publisher ?? 'Editorial no especificada' }}</p>
                        <p>{{ $book->edition ? 'Edición: ' . $book->edition : '' }}</p>
                        <p>{{ $book->release_date ? 'Lanzamiento: ' . $book->release_date->format('d/m/Y') : '' }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
@endsection
