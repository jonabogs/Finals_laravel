<?php

namespace App\Livewire\Residents;

use App\Models\Resident;
use App\Models\ActivityLog;
use Livewire\Component;
use Livewire\WithPagination;

class ResidentIndex extends Component
{
    use WithPagination;

    public $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function archive(Resident $resident)
    {
        $resident->archived = true;
        $resident->save();
        
        ActivityLog::create([
            'user_id' => auth()->id(),
            'resident_id' => $resident->id,
            'action' => 'archived',
            'details' => 'Resident archived'
        ]);

        $this->dispatch('notify', message: 'Resident archived successfully.');
    }

    public function render()
    {
        $residents = Resident::with('purok.barangay.town')
            ->where('first_name', 'like', '%' . $this->search . '%')
            ->orWhere('last_name', 'like', '%' . $this->search . '%')
            ->orWhere('email', 'like', '%' . $this->search . '%')
            ->paginate(10);

        return view('livewire.residents.resident-index', compact('residents'));
    }
}
