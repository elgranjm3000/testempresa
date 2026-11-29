@extends('layouts.app')

@section('title', 'Categorías')

@section('content')
    <div class="page-head">
        <div>
            <a href="{{ route('books.index') }}" class="back-link">← Volver a libros</a>
            <h1>Categorías</h1>
            <p class="page-subtitle">
                {{ $categories->count() }} {{ $categories->count() === 1 ? 'categoría disponible' : 'categorías disponibles' }}
                para clasificar libros
            </p>
        </div>
    </div>

    <div class="card form-card">
        <form method="POST" action="{{ route('categories.store') }}">
            @csrf

            <div class="field field-last">
                <label for="name">Nombre de la categoría <span class="req">*</span></label>
                <div class="inline-field">
                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                           class="input @error('name') input-invalid @enderror" required autofocus>
                    <button type="submit" class="btn btn-primary">Agregar</button>
                </div>
                @error('name') <p class="field-error">{{ $message }}</p> @enderror
            </div>
        </form>
    </div>

    <h2 class="section-title">Listado <span class="count">({{ $categories->count() }})</span></h2>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Libros asociados</th>
                    <th class="th-actions">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td class="cell-strong">{{ $category->name }}</td>
                        <td>
                            <span class="badge">
                                {{ $category->books_count }} {{ $category->books_count === 1 ? 'libro' : 'libros' }}
                            </span>
                        </td>
                        <td class="cell-actions">
                            @if ($category->books_count === 0)
                                <div class="actions">
                                    <form class="inline-form" method="POST"
                                          action="{{ route('categories.destroy', $category->id) }}"
                                          onsubmit="return confirm('¿Eliminar esta categoría?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                    </form>
                                </div>
                            @else
                                <span class="cell-muted">En uso</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="empty">No hay categorías registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
