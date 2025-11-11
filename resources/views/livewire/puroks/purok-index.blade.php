<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-900">Puroks</h1>
        <button wire:click="openCreateModal" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            Add Purok
        </button>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <div class="mb-4">
            <input wire:model.live="search" 
                   type="text" 
                   placeholder="Search puroks..." 
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Purok</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Barangay</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Town</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($puroks as $purok)
                        <tr>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $purok->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $purok->barangay->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $purok->barangay->town->name }}</td>
                            <td class="px-6 py-4 text-sm space-x-2">
                                <button wire:click="edit({{ $purok->id }})" class="text-blue-600 hover:text-blue-900">Edit</button>
                                <button wire:click="delete({{ $purok->id }})" onclick="confirm('Delete this purok?') || event.stopImmediatePropagation()" class="text-red-600 hover:text-red-900">Delete</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">No puroks found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $puroks->links() }}
        </div>
    </div>

    @if($showCreateModal)
        <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
            <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
                <h3 class="text-lg font-bold text-gray-900 mb-4">
                    {{ $editingId ? 'Edit Purok' : 'Add New Purok' }}
                </h3>

                <form wire:submit.prevent="save" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Barangay</label>
                        <select wire:model="barangay_id" class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="">Select a barangay</option>
                            @foreach($barangays as $barangay)
                                <option value="{{ $barangay->id }}">
                                    {{ $barangay->name }} - {{ $barangay->town->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('barangay_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Purok Name</label>
                        <input wire:model="name" type="text" class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex justify-end space-x-3 mt-6">
                        <button type="button" wire:click="closeModal" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
