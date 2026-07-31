@extends('layouts.app')
@section('title', 'Nuevo libro')
@section('content')
    <h1 class="h3 mb-3">Nuevo libro</h1>
    <form action="{{ route('libros.store') }}" method="POST" class="bg-white p-4 rounded shadow-sm">
        @csrf
        @include('libros._form')
        <button class="btn btn-primary">Guardar</button>
    </form>
@endsection
