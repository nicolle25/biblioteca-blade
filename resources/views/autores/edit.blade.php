@extends('layouts.app')
@section('title', 'Editar autor')
@section('content')
    <h1 class="h3 mb-3">Editar autor</h1>
    <form action="{{ route('autores.update', $autor) }}" method="POST" class="bg-white p-4 rounded shadow-sm">
        @csrf
        @method('PUT')
        @include('autores._form')
        <button class="btn btn-primary">Actualizar</button>
    </form>
@endsection
