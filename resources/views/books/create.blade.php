@extends('layouts.app')

@section('title', 'Nuevo libro')

@section('content')
    <div class="page-head">
        <div>
            <a href="{{ route('books.index') }}" class="back-link">← Volver a libros</a>
            <h1>Nuevo libro</h1>
            <p class="page-subtitle">Completa los datos para agregar un libro al catálogo.</p>
        </div>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('books.store') }}" class="form">
            @csrf

            <div class="field">
                <label for="title">Título <span class="req">*</span></label>
                <input type="text" id="title" name="title" value="{{ old('title') }}"
                       class="input @error('title') input-invalid @enderror"  autofocus>
                @error('title') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="author">Autor <span class="req">*</span></label>
                <input type="text" id="author" name="author" value="{{ old('author') }}"
                       class="input @error('author') input-invalid @enderror" >
                @error('author') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="category_id">Categoría <span class="req">*</span></label>
                <select id="category_id" name="category_id"
                        class="select @error('category_id') input-invalid @enderror" >
                    <option value="">Selecciona una categoría</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('category_id') === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="published_year">Año de publicación <span class="req">*</span></label>
                <input type="number" id="published_year" name="published_year"
                       value="{{ old('published_year') }}" min="1000" max="{{ date('Y') }}"
                       class="input @error('published_year') input-invalid @enderror" >
                @error('published_year') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="description">Descripción <span class="req">(opcional)</span></label>
                <textarea id="description" name="description" rows="4"
                          class="textarea @error('description') input-invalid @enderror">{{ old('description') }}</textarea>
                @error('description') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Guardar libro</button>
                <a href="{{ route('books.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
@endsection
