<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="{{ route('articulos.store') }}" method="post">
        @csrf
        <label for="titulo">Titulo</label><br>
        <input type="text" name="titulo" id="titulo"><br>

        <label for="contenido">Contenido</label><br>
        <textarea name="contenido" id="contenido"></textarea><br><br>

        <button type="submit">GUARDAR</button>
    </form>
</body>
</html>