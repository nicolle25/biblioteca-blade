@extends('layouts.app')
@section('title', 'Préstamos')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3">Préstamos</h1>
        <a href="{{ route('prestamos.create') }}" class="btn btn-primary">Nuevo préstamo</a>
    </div>

    <table class="table table-striped bg-white">
        <thead>
            <tr>
                <th>Libro</th>
                <th>Prestatario</th>
                <th>Préstamo</th>
                <th>Devolución estimada</th>
                <th>Estado</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($prestamos as $prestamo)
                <tr>
                    <td>{{ $prestamo->libro->titulo }}</td>
                    <td>{{ $prestamo->nombre_prestatario }}</td>
                    <td>{{ $prestamo->fecha_prestamo->format('d-m-Y') }}</td>
                    <td>{{ $prestamo->fecha_devolucion_estimada->format('d-m-Y') }}</td>
                    <td>
                        @if ($prestamo->fecha_devolucion_real)
                            <span class="badge bg-success">Devuelto</span>
                        @else
                            <span class="badge bg-warning text-dark">En curso</span>
                        @endif
                    </td>
                    <td class="text-end">
                        @unless ($prestamo->fecha_devolucion_real)
                            <form action="{{ route('prestamos.devolver', $prestamo) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-sm btn-outline-success">Marcar devuelto</button>
                            </form>
                        @endunless
                        <form action="{{ route('prestamos.destroy', $prestamo) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar préstamo?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted">Sin préstamos registrados.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $prestamos->links() }}
@endsection
