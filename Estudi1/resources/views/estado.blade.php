<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>estado</title>
</head>
<body>
    @if ($usuario->tienePedidos())
        <p>El usuario ha realizado pedidos.</p>
    @elseif ($usuario->esNuevo())
        <p>Es un usuario nuevo.</p>
    @else
        <p>No tiene pedidos.</p>
    @endif

    @unless ($usuario->estaSuscrito())
        <p>¡Suscríbete a nuestro boletín!</p>
    @endunless    
</body>
</html>