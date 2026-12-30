@extends('layouts.app')

@section('titulo', 'Crear artículo')

@section('content')
    <form action="{{ route('articulos.store') }}" method="post">
        @csrf
        
        <label for="titulo">Titulo</label><br>
        <input type="text" name="titulo" id="titulo" value="{{ old('titulo') }}"><br>

        @error('titulo')
            <p>{{ $message }}</p>
        @enderror

        <label for="contenido">Contenido</label><br>
        <textarea name="contenido" id="contenido">{{ old('contenido') }}</textarea><br><br>

        @error('contenido')
            <p>{{ $message }}</p>
        @enderror

        <button type="submit">GUARDAR</button>
    </form>
@endsection