<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div>
        <label class="block text-sm font-medium mb-1">Town</label>
        <select wire:model.live="selectedTown" class="w-full border rounded p-2">
            <option value="">-- Choose Town --</option>
            @foreach($towns as $town)
            <option value="{{ $town->id }}">{{ $town->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Barangay</label>
        <select wire:model.live="selectedBarangay" class="w-full border rounded p-2" @disabled(empty($barangays))>
            <option value="">-- Choose Barangay --</option>
            @foreach($barangays as $barangay)
            <option value="{{ $barangay->id }}">{{ $barangay->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Purok</label>
        <select wire:model.live="selectedPurok" name="purok_id" class="w-full border rounded p-2"
            @disabled(empty($puroks))>
            <option value="">-- Choose Purok --</option>
            @foreach($puroks as $p)
            <option value="{{ $p->id }}">{{ $p->name }}</option>
            @endforeach
        </select>
    </div>
</div>