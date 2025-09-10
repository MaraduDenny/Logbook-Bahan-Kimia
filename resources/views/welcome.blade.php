<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logbook Bahan Kimia</title>
    <link rel="icon" type="image/png" href="{{ asset('images/KEMNAKER.png') }}">
    @vite('resources/css/app.css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-blue-100 via-white to-blue-50 text-gray-800 min-h-screen flex items-center justify-center px-4">

    <div class="bg-white/90 backdrop-blur-md p-10 md:p-12 rounded-3xl shadow-xl max-w-xl w-full text-center transition-transform transform hover:scale-[1.02] border border-blue-200">

        {{-- Logo --}}
        <div class="mb-8 flex justify-center">
            <img src="{{ asset('images/KEMNAKER.png') }}" alt="Logo Kemnaker" class="h-28 w-auto drop-shadow-md">
        </div>

        <h1 class="text-3xl md:text-4xl font-extrabold text-blue-700 mb-3 tracking-tight">
            Logbook Bahan Kimia
        </h1>

        <p class="text-md md:text-lg text-gray-600 mb-10">
            Sistem Pencatatan dan Manajemen Bahan Kimia
        </p>

        @auth
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}"
                    class="block w-full mb-4 px-6 py-3 bg-blue-600 text-white font-semibold text-lg rounded-xl shadow-lg hover:bg-blue-700 transition duration-300 transform hover:-translate-y-1">
                    Masuk Dashboard Admin
                </a>
            @elseif(auth()->user()->role === 'staff')
                <a href="{{ route('staff.dashboard') }}"
                    class="block w-full mb-4 px-6 py-3 bg-green-600 text-white font-semibold text-lg rounded-xl shadow-lg hover:bg-green-700 transition duration-300 transform hover:-translate-y-1">
                    Masuk Dashboard Staff
                </a>
            @else
                {{-- Fallback untuk user tanpa role atau role null --}}
                <a href="{{ route('staff.dashboard') }}"
                    class="block w-full mb-4 px-6 py-3 bg-indigo-600 text-white font-semibold text-lg rounded-xl shadow-lg hover:bg-indigo-700 transition duration-300 transform hover:-translate-y-1">
                    Masuk Dashboard
                </a>
            @endif
        @else
            <div class="flex flex-col md:flex-row gap-4 mt-6">
                <a href="{{ route('login') }}"
                    class="flex-1 px-6 py-3 bg-blue-500 text-white font-semibold text-lg rounded-xl shadow-lg hover:bg-blue-600 transition duration-300 transform hover:-translate-y-1">
                    Login
                </a>
                <a href="{{ route('register') }}"
                    class="flex-1 px-6 py-3 bg-gray-500 text-white font-semibold text-lg rounded-xl shadow-lg hover:bg-gray-600 transition duration-300 transform hover:-translate-y-1">
                    Register
                </a>
            </div>
        @endauth
    </div>

</body>

</html>
