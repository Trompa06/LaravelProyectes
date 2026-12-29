<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    {{/*}}
    @if (session('exito'))
        <div>
            {{ session('exito') }}
        </div>
    @endif
    {{*/}}


    {{ /* }}
    @isset ($mensajeDeExito)
        <div>{{ $mensajeDeExito }}</div>
    @endisset

    @empty($posts)
        <p>No hay artículos para mostrar.</p>
    @endempty

    {{*/}}

    <ul>
        @forelse ($articulos as $articulo)
            <li>{{ $articulo->titulo }}</li>
        @empty
            <li>No se encontraron articulos.</li>
        @endforelse
    </ul>
</body>
</html>