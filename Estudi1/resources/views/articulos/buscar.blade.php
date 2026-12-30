@extends('layouts.app')

@section('titulo', 'Crear artículo')

@section('content')
    <form action="{{ route('articulos.buscar') }}" method="get">
        <input type="text" name="q" id="q" value="{{ $q }}" placeholder="Buscar..."><br>
        <button type="submit">Buscar</button>
    </form>

    <ul>
        @foreach ($articulos as $articulo)
            <li>{{ $articulo->titulo }}</li>
        @endforeach
    </ul>
@endsection