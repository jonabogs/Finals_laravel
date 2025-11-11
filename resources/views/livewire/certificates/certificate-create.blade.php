<div class="space-y-6">
    <div class="flex items-center">
        <a href="{{ route('certificates.index') }}" class="text-blue-600 hover:text-blue-900">&larr; Back to Certificates</a>
    </div>

    <div class="bg-white shadow rounded-lg p-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Issue New Certificate</h1>

        <form wire:submit.prevent="save" class="space-y-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Resident *</label>
                <select wire:model="resident_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">Select a resident</option>
                    @foreach($residents as $resident)
                        <option value="{{ $resident->id }}">
                            {{ $resident->first_name }} {{ $resident->last_name }}
                        </option>
                    @endforeach
                </select>
                @error('resident_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Certificate Type *</label>
                <select wire:model="type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">Select a type</option>
                    <option value="Barangay Clearance">Barangay Clearance</option>
                    <option value="Certificate of Residence">Certificate of Residence</option>
                    <option value="Certificate of Good Moral">Certificate of Good Moral</option>
                    <option value="Barangay ID">Barangay ID</option>
                </select>
                @error('type') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Purpose</label>
                <textarea wire:model="purpose" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
            </div>

            <div class="flex justify-end space-x-3 pt-6 border-t">
                <a href="{{ route('certificates.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                    Cancel
                </a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Issue Certificate
                </button>
            </div>
        </form>
    </div>
</div>
