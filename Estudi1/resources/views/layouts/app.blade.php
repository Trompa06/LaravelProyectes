<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo')</title>

    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
</head>
<body>
    <header><h1>Mi app</h1></header>
    <main>
        @yield('content')
    </main>

    <link rel="stylesheet" href="{{ asset('css/syle.css') }}">

    <script src="{{ asset('js/main.js') }}"></script>
</body>
</html>