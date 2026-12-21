<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h1>Iniciar sesion en Aules</h1>

    @if (session('error'))
        <p>{{ session('error') }}</p>
    @endif

    <form action="{{ route('login.store') }}" method="post">
        @csrf

        <label for="email">Email:</label>
        <input type="text" name="email" id="email" value="{{ old('email') }}">
        @error('email')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <label for="password">Contraseña:</label><br>
        <input type="password" name="password" id="password">
        @error('password')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <input type="checkbox" name="recordar" id="recordar">
        <label for="recordar">Recordar sesion</label>
        <br><br>

        <button type="submit">INICIAR SESIO</button>
    </form>

    <p>Alumno: m.vidal@ies.es / alumno123</p>
    <p>Profesor: b.llopis@ies.es / profe123</p>
    <p>Cambio de contraseña obligatorio: l.perez@ies.es / alumno123</p>
</body>
</html>