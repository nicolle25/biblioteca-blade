@extends('layouts.app')
@section('title', 'Autores')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3">Autores</h1>
        <a href="{{ route('autores.create') }}" class="btn btn-primary">Nuevo autor</a>
    </div>

    <table class="table table-striped bg-white">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Nacionalidad</th>
                <th># Libros</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($autores as $autor)
                <tr>
                    <td>{{ $autor->nombre }}</td>
                    <td>{{ $autor->nacionalidad ?? '—' }}</td>
                    <td>{{ $autor->libros_count }}</td>
                    <td class="text-end">
                        <a href="{{ route('autores.edit', $autor) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                        <form action="{{ route('autores.destroy', $autor) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar autor?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted">Sin autores registrados.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $autores->links() }}
@endsection
