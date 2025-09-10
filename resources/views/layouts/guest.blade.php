<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Logbook Bahan Kimia</title>
    <link rel="icon" type="image/png" href="{{ asset('images/KEMNAKER.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">
    <!-- Tidak ada background di sini -->
    {{ $slot }}
</body>

</html>