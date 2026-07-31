@extends('layouts.app')
@section('title', 'Nuevo préstamo')
@section('content')
    <h1 class="h3 mb-3">Nuevo préstamo</h1>
    <form action="{{ route('prestamos.store') }}" method="POST" class="bg-white p-4 rounded shadow-sm">
        @csrf
        <div class="mb-3">
            <label class="form-label">Libro</label>
            <select name="libro_id" class="form-select" required>
                <option value="">Selecciona un libro disponible</option>
                @foreach ($libros as $libro)
                    <option value="{{ $libro->id }}" @selected(old('libro_id') == $libro->id)>{{ $libro->titulo }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Nombre del prestatario</label>
            <input type="text" name="nombre_prestatario" class="form-control" value="{{ old('nombre_prestatario') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Fecha de préstamo</label>
            <input type="date" name="fecha_prestamo" class="form-control" value="{{ old('fecha_prestamo', now()->format('Y-m-d')) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Fecha estimada de devolución</label>
            <input type="date" name="fecha_devolucion_estimada" class="form-control" value="{{ old('fecha_devolucion_estimada') }}" required>
        </div>
        <button class="btn btn-primary">Registrar préstamo</button>
    </form>
@endsection
