<?php

namespace App\Livewire\Residents;

use App\Models\Resident;
use App\Models\Purok;
use App\Models\ActivityLog;
use Livewire\Component;

class ResidentCreate extends Component
{
    public $first_name = '';
    public $middle_name = '';
    public $last_name = '';
    public $birth_date = '';
    public $gender = '';
    public $civil_status = '';
    public $contact_number = '';
    public $email = '';
    public $purok_id = '';
    public $puroks = [];

    public function mount()
    {
        $this->puroks = Purok::with('barangay.town')->get();
    }

    public function save()
    {
        $validated = $this->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'birth_date' => 'required|date',
            'gender' => 'required',
            'civil_status' => 'required',
            'purok_id' => 'required|exists:puroks,id',
        ]);

        $resident = Resident::create([
            'first_name' => $this->first_name,
            'middle_name' => $this->middle_name,
            'last_name' => $this->last_name,
            'birth_date' => $this->birth_date,
            'gender' => $this->gender,
            'civil_status' => $this->civil_status,
            'contact_number' => $this->contact_number,
            'email' => $this->email,
            'purok_id' => $this->purok_id,
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'resident_id' => $resident->id,
            'action' => 'created',
            'details' => 'Resident created'
        ]);

        $this->dispatch('notify', message: 'Resident added successfully.');
        return redirect()->route('residents.index');
    }

    public function render()
    {
        return view('livewire.residents.resident-create');
    }
}
