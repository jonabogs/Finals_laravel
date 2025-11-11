<aside class="w-64 bg-white dark:bg-zinc-900 dark:text-white border-r dark:border-zinc-700">
    <div class="p-4 border-b dark:border-zinc-700 font-bold text-lg">
        Barangay Information System
    </div>

    <nav class="p-4 space-y-1">
        <a href="{{ route('dashboard') }}" class="block py-2 px-2 rounded hover:bg-gray-200 dark:hover:bg-zinc-700">
            Dashboard
        </a>

        <a href="{{ route('residents.index') }}"
            class="block py-2 px-2 rounded hover:bg-gray-200 dark:hover:bg-zinc-700">
            Residents
        </a>

        <a href="{{ route('certificates.index') }}"
            class="block py-2 px-2 rounded hover:bg-gray-200 dark:hover:bg-zinc-700">
            Certificates
        </a>

        <a href="{{ route('activity-logs.index') }}"
            class="block py-2 px-2 rounded hover:bg-gray-200 dark:hover:bg-zinc-700">
            Activity Logs
        </a>

        @if(auth()->user()->role && auth()->user()->role->name !== 'Staff')
        <hr class="my-2 border-zinc-300 dark:border-zinc-600">
        <div class="text-xs text-gray-500 dark:text-gray-400 uppercase px-2">
            System Management
        </div>

        <a href="{{ route('towns.index') }}" class="block py-2 px-2 rounded hover:bg-gray-200 dark:hover:bg-zinc-700">
            Towns
        </a>

        <a href="{{ route('barangays.index') }}"
            class="block py-2 px-2 rounded hover:bg-gray-200 dark:hover:bg-zinc-700">
            Barangays
        </a>

        <a href="{{ route('puroks.index') }}" class="block py-2 px-2 rounded hover:bg-gray-200 dark:hover:bg-zinc-700">
            Puroks
        </a>

        <a href="{{ route('users.index') }}" class="block py-2 px-2 rounded hover:bg-gray-200 dark:hover:bg-zinc-700">
            Users
        </a>
        @endif

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="w-full text-left py-2 px-2 rounded hover:bg-red-100 text-red-600 dark:hover:bg-red-900 dark:text-red-400 mt-4">
                Logout
            </button>
        </form>
    </nav>
</aside>