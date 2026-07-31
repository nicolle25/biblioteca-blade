@extends('layouts.app')
@section('title', 'Editar libro')
@section('content')
    <h1 class="h3 mb-3">Editar libro</h1>
    <form action="{{ route('libros.update', $libro) }}" method="POST" class="bg-white p-4 rounded shadow-sm">
        @csrf
        @method('PUT')
        @include('libros._form')
        <button class="btn btn-primary">Actualizar</button>
    </form>
@endsection
