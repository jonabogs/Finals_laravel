<div class="space-y-6">
    <h1 class="text-3xl font-bold text-gray-900">My Profile</h1>

    <div class="bg-white shadow rounded-lg p-8">
        <div class="space-y-6">
            <div>
                <label class="block text-sm font-medium text-gray-700">Name</label>
                <p class="mt-1 text-gray-900">{{ auth()->user()->name }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <p class="mt-1 text-gray-900">{{ auth()->user()->email }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Role</label>
                <p class="mt-1 text-gray-900">{{ auth()->user()->role->name ?? 'N/A' }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Member Since</label>
                <p class="mt-1 text-gray-900">{{ auth()->user()->created_at->format('F d, Y') }}</p>
            </div>
        </div>
    </div>
</div>
