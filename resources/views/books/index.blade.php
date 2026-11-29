@extends('layouts.app')

@section('title', 'Libros')

@section('content')
    <div class="page-head">
        <div>
            <h1>Libros</h1>
            <p class="page-subtitle">
                {{ $books->count() }} {{ $books->count() === 1 ? 'libro' : 'libros' }} en el catálogo
            </p>
        </div>
        <div class="page-actions">
            <a href="{{ route('categories.index') }}" class="btn btn-secondary">Categorías</a>
            <a href="{{ route('books.create') }}" class="btn btn-primary">Nuevo libro</a>
        </div>
    </div>

    <form method="GET" action="{{ route('books.index') }}" class="toolbar">
        <label for="category" class="sr-only">Filtrar por categoría</label>
        <select name="category" id="category" class="select" onchange="this.form.submit()">
            <option value="">Todas las categorías</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        <noscript>
            <button type="submit" class="btn btn-secondary btn-sm">Filtrar</button>
        </noscript>
        @if (request()->filled('category'))
            <a href="{{ route('books.index') }}" class="clear-filter">Limpiar filtro</a>
        @endif
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Autor</th>
                    <th>Categoría</th>
                    <th>Año</th>
                    <th class="col-desc">Descripción</th>
                    <th class="th-actions">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($books as $book)
                    <tr>
                        <td class="cell-strong">{{ $book->title }}</td>
                        <td>{{ $book->author }}</td>
                        <td><span class="badge">{{ $book->category->name }}</span></td>
                        <td class="cell-muted">{{ $book->published_year }}</td>
                        <td class="cell-muted col-desc">
                            <span class="clamp" title="{{ $book->description }}">{{ $book->description ?: '—' }}</span>
                        </td>
                        <td class="cell-actions">
                            <div class="actions">
                                <a href="{{ route('books.edit', $book->id) }}" class="btn btn-secondary btn-sm">Editar</a>

                                <form class="inline-form" method="POST" action="{{ route('books.destroy', $book->id) }}"
                                      onsubmit="return confirm('¿Eliminar este libro?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">No hay libros registrados con este criterio.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
