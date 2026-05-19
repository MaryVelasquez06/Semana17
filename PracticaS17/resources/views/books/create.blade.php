@extends('layouts.app')

@section('title', 'Registrar libro')

@section('content')
    <form action="{{ route('books.store') }}" method="post" enctype="multipart/form-data" class="card form-card">
        @csrf

        <div class="field">
            <label for="title">Título</label>
            <input id="title" name="title" value="{{ old('title') }}" required>
            @error('title') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="author">Autor</label>
            <input id="author" name="author" value="{{ old('author') }}" required>
            @error('author') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="category_id">Categoría</label>
            <select id="category_id" name="category_id" required>
                <option value="">Selecciona una categoría</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="publisher">Editorial</label>
            <input id="publisher" name="publisher" value="{{ old('publisher') }}">
        </div>

        <div class="field">
            <label for="edition">Edición</label>
            <input id="edition" name="edition" value="{{ old('edition') }}">
        </div>

        <div class="field">
            <label for="release_date">Fecha de lanzamiento</label>
            <input id="release_date" type="date" name="release_date" value="{{ old('release_date') }}">
        </div>

        <div class="field">
            <label for="cover">Imagen de portada</label>
            <input id="cover" type="file" name="cover" accept="image/*">
            @error('cover') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="field actions">
            <button type="submit" class="btn">Guardar libro</button>
        </div>
    </form>
@endsection
