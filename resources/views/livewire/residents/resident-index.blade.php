<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-900">Residents</h1>
        <a href="{{ route('residents.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            Add Resident
        </a>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <div class="mb-4">
            <input wire:model.live="search" 
                   type="text" 
                   placeholder="Search residents..." 
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Location</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($residents as $resident)
                        <tr>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $resident->first_name }} {{ $resident->last_name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $resident->email }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                {{ $resident->purok->name ?? '' }} / 
                                {{ $resident->purok?->barangay?->name ?? '' }} / 
                                {{ $resident->purok?->barangay?->town?->name ?? '' }}
                            </td>
                            <td class="px-6 py-4 text-sm space-x-2">
                                <a href="{{ route('residents.edit', $resident) }}" class="text-blue-600 hover:text-blue-900">Edit</a>
                                <button wire:click="archive({{ $resident->id }})" onclick="confirm('Archive this resident?') || event.stopImmediatePropagation()" class="text-red-600 hover:text-red-900">Archive</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">No residents found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $residents->links() }}
        </div>
    </div>
</div>
