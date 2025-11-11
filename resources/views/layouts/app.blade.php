<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bri System - Admin</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    @livewireStyles
</head>

<body class="bg-gray-100">
    <div class="min-h-screen flex">
        <aside class="w-64 bg-white border-r">
            <div class="p-6 font-bold text-lg border-b">Barangay Information System</div>
            <nav class="p-4 space-y-1">
                <a href="{{ route('dashboard') }}" class="block py-2 px-2 rounded hover:bg-gray-100">Dashboard</a>
                <a href="{{ route('residents.index') }}" class="block py-2 px-2 rounded hover:bg-gray-100">Residents</a>
                <a href="{{ route('certificates.index') }}"
                    class="block py-2 px-2 rounded hover:bg-gray-100">Certificates</a>
                <a href="{{ route('activity-logs.index') }}" class="block py-2 px-2 rounded hover:bg-gray-100">Activity
                    Logs</a>

                @if(auth()->user() && auth()->user()->role && auth()->user()->role->name === 'System Super Admin')
                <hr class="my-2" />
                <div class="text-xs text-gray-500 uppercase px-2">System</div>
                <a href="{{ route('towns.index') }}" class="block py-2 px-2 rounded hover:bg-gray-100">Towns</a>
                <a href="{{ route('barangays.index') }}" class="block py-2 px-2 rounded hover:bg-gray-100">Barangays</a>
                <a href="{{ route('puroks.index') }}" class="block py-2 px-2 rounded hover:bg-gray-100">Puroks</a>
                <a href="{{ route('users.index') }}" class="block py-2 px-2 rounded hover:bg-gray-100">Users</a>
                @endif
            </nav>
        </aside>

        <main class="flex-1">
            <header class="flex items-center justify-between bg-white p-4 border-b">
                <div>Welcome, {{ auth()->user()->name ?? 'Guest' }}</div>
                <div>
                    @auth
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button type="submit" class="text-sm text-gray-700">Logout</button>
                    </form>
                    @endauth
                </div>
            </header>

            <div class="p-6">
                @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded border">{{ session('success') }}</div>
                @endif
                @yield('content')
            </div>
        </main>
    </div>
    @livewireScripts
</body>

</html>