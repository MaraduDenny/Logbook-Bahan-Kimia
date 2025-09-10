<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logbook Kimia</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100">
    <style>
        @media print {
            /* Hide user name and logout button */
            nav div {
                display: none !important;
            }
            /* Hide Logbook Kimia title and adjust nav */
            nav h1 {
                display: none !important; /* Hide the Logbook Kimia title */
            }
            nav {
                display: none !important; /* Hide the entire nav bar */
            }
        }
    </style>

    <nav class="bg-white shadow-md px-6 py-3 flex justify-between items-center">
        <h1 class="text-lg font-bold text-blue-700">Logbook Kimia</h1>
        <div>
            <span class="mr-4">{{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="px-3 py-1 bg-red-500 text-white rounded-md hover:bg-red-600">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <main class="p-6">
        @yield('content')
    </main>

</body>

</html>