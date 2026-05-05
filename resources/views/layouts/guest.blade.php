<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'E-School') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen
             bg-gradient-to-br from-fuchsia-600 via-purple-600 to-indigo-700
             flex items-center justify-center">

    {{ $slot }}

</body>
</html>
