@extends('layouts.app')
@section('title', 'Nuevo autor')
@section('content')
    <h1 class="h3 mb-3">Nuevo autor</h1>
    <form action="{{ route('autores.store') }}" method="POST" class="bg-white p-4 rounded shadow-sm">
        @csrf
        @include('autores._form')
        <button class="btn btn-primary">Guardar</button>
    </form>
@endsection
