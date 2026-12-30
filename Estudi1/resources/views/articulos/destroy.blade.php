@extends('layouts.app')

@section('titulo', 'destroy')

@section('content')
    <form action="{{ route('articulos.destroy') }}" method="post">
        @csrf
        @method('DELETE')

        <button type="submit">Eliminar articulo</button>
    </form>
@endsection