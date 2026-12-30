@extends('layouts.app')

@section('titulo', 'Editar artículo')

@section('content')
    <form action="{{ route('articulos.update', $articulo->id) }}" method="post">
        @csrf
        @method('PUT')

        <label for="titulo">Titulo</label><br>
        <input type="text" name="titulo" id="titulo" value="{{ old('titulo', $articulo->titulo) }}">

        @error('titulo')
            <p>{{ $message }}</p>
        @enderror
        <br><br>
    
        <label for="contenido">Contenido:</label><br>
        <textarea name="contenido" id="contenido">{{ old('contenido', $articulo->contenido) }}</textarea><br>

        @error('contenido')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <button type="submit">Actualizar Articulo</button>
    </form>
@endsection