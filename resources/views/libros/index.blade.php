@extends('layouts.app')
@section('title', 'Libros')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3">Libros</h1>
        <a href="{{ route('libros.create') }}" class="btn btn-primary">Nuevo libro</a>
    </div>

    <form method="GET" class="mb-3">
        <input type="text" name="buscar" value="{{ request('buscar') }}" class="form-control" placeholder="Buscar por título...">
    </form>

    <table class="table table-striped bg-white">
        <thead>
            <tr>
                <th>Título</th>
                <th>Autor</th>
                <th>Año</th>
                <th>Disponible</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($libros as $libro)
                <tr>
                    <td><a href="{{ route('libros.show', $libro) }}">{{ $libro->titulo }}</a></td>
                    <td>{{ $libro->autor->nombre }}</td>
                    <td>{{ $libro->anio_publicacion ?? '—' }}</td>
                    <td>
                        @if ($libro->disponible)
                            <span class="badge bg-success">Sí</span>
                        @else
                            <span class="badge bg-secondary">No</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="{{ route('libros.edit', $libro) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                        <form action="{{ route('libros.destroy', $libro) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar libro?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted">Sin libros registrados.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $libros->links() }}
@endsection
