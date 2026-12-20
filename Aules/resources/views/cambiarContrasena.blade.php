<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cambio de contraseña</title>
</head>
<body>
    <h1>Cambio obligatorio de contraseña</h1>
    <p>Hola, {{ $usuario->name }}. Debes cambiar tu contraseña antes de cuinar.</p>

    @if (session('error'))
        <p>{{ session('error') }}</p>
    @endif

    <form action="{{ route('contrasena.update') }}" method="post">
        @csrf

        <label for="password_actual">Contraseña actual:</label>
        <input type="password" name="password_actual" id="password_actual">
        @error('password_actual')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <label for="password">Nueva contraseña (minimo 8 caracteres):</label><br>
        <input type="password" name="password" id="password">
        @error('password')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <label for="password_confirmation">Repite la nueva contraseña:</label><br>
        <input type="password" name="password_confirmation" id="password_confirmation">
        @error('password_confirmation')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <button type="submit">Actualizar y entrar</button>        
    </form>

    <form action="{{ route('logout') }}" method="post">
            @csrf
            <button type="submit">Cerrar sesión</button>
        </form>
</body>
</html>