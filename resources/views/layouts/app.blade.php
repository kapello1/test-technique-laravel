<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.name', 'Mon Projet Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-100 text-gray-900 min-h-screen flex flex-col">

    {{-- Top navigation (uses the Breeze-style navigation already in the project) --}}
    @include('layouts.navigation')

    {{-- Main content --}}
    <main class="flex-1 max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-8">
        @if (session('status'))
            <div class="mb-6">
                <div class="rounded-md bg-green-50 p-4">
                    <div class="text-sm text-green-700">{{ session('status') }}</div>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-secondary text-white text-center p-4">
        © {{ date('Y') }} - {{ config('app.name', 'Mon Projet Laravel') }}
    </footer>

    @livewireScripts
    <script>
        window.addEventListener('notify', event => {
            // simple notification handler — replace with toaster if available
            alert(event.detail.message || 'Notification');
        });
    </script>
</body>
</html>
