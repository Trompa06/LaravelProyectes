@extends('layouts.app')

@section('titulo', 'Productos')

@section('content')
    <table border="1">
        <tr>
            <th>Nombre</th>
            <th>Precio</th>
        </tr>
        @forelse ($productos as $producto)
            <tr>
                <td>{{ $producto['nombre'] }}</td>
                <td>{{ $producto['precio'] }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="2">No hay productos</td>
            </tr>
        @endforelse
    </table>
@endsection