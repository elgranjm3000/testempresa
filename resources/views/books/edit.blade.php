@extends('layouts.app')

@section('title', 'Editar libro')

@section('content')
    <div class="page-head">
        <div>
            <a href="{{ route('books.index') }}" class="back-link">← Volver a libros</a>
            <h1>Editar libro</h1>
            <p class="page-subtitle">Actualiza la información del libro.</p>
        </div>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('books.update', $book->id) }}" class="form">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="title">Título <span class="req">*</span></label>
                <input type="text" id="title" name="title" value="{{ old('title', $book->title) }}"
                       class="input @error('title') input-invalid @enderror" required autofocus>
                @error('title') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="author">Autor <span class="req">*</span></label>
                <input type="text" id="author" name="author" value="{{ old('author', $book->author) }}"
                       class="input @error('author') input-invalid @enderror" required>
                @error('author') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="category_id">Categoría <span class="req">*</span></label>
                <select id="category_id" name="category_id"
                        class="select @error('category_id') input-invalid @enderror" required>
                    <option value="">Selecciona una categoría</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            @selected((string) old('category_id', $book->category_id) === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="published_year">Año de publicación <span class="req">*</span></label>
                <input type="number" id="published_year" name="published_year"
                       value="{{ old('published_year', $book->published_year) }}" min="1000" max="{{ date('Y') }}"
                       class="input @error('published_year') input-invalid @enderror" required>
                @error('published_year') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="description">Descripción <span class="req">(opcional)</span></label>
                <textarea id="description" name="description" rows="4"
                          class="textarea @error('description') input-invalid @enderror">{{ old('description', $book->description) }}</textarea>
                @error('description') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Guardar cambios</button>
                <a href="{{ route('books.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
@endsection
