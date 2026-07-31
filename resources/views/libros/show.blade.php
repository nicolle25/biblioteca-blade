@extends('layouts.app')
@section('title', $libro->titulo)
@section('content')
    <h1 class="h3 mb-1">{{ $libro->titulo }}</h1>
    <p class="text-muted">por {{ $libro->autor->nombre }} — {{ $libro->anio_publicacion ?? 's/f' }}</p>

    <h2 class="h5 mt-4">Historial de préstamos</h2>
    <table class="table bg-white">
        <thead>
            <tr>
                <th>Prestatario</th>
                <th>Fecha préstamo</th>
                <th>Devolución estimada</th>
                <th>Devolución real</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($libro->prestamos as $prestamo)
                <tr>
                    <td>{{ $prestamo->nombre_prestatario }}</td>
                    <td>{{ $prestamo->fecha_prestamo->format('d-m-Y') }}</td>
                    <td>{{ $prestamo->fecha_devolucion_estimada->format('d-m-Y') }}</td>
                    <td>{{ optional($prestamo->fecha_devolucion_real)->format('d-m-Y') ?? 'Pendiente' }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted">Sin préstamos.</td></tr>
            @endforelse
        </tbody>
    </table>

    <a href="{{ route('libros.index') }}" class="btn btn-secondary">Volver</a>
@endsection
