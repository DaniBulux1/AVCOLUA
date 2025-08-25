<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitud</title>
    <link rel="icon" href="{{ asset('logo.ico') }}" type="image/x-icon">

    @vite('resources/css/app.css')
    @vite('resources/js/app.js')

    @livewireStyles
</head>
<body class="bg-gray-100 font-sans p-6 min-h-screen flex justify-center items-start">

    @yield('content')

    @livewireScripts
</body>
</html>
