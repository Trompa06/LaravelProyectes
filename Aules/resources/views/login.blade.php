<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h1>Iniciar sesion en Aules</h1>

    @if ($error)
        <p class="error">{{ $error }}</p>
    @endif

    <form action="{{ route('login.store') }}" method="post">
        @csrf

        <label for="email">Email:</label>
        <input type="text" name="email" id="email"><br>

        <label for="password">Contraseña:</label>
        <input type="password" name="password" id="password">

        <button type="submit">INICIAR SESION</button>
    </form>

    <p>
        email: m.vidal@ies.es (alumno)
        email: b.llopis@ies.es (profe)
    </p>
</body>
</html>