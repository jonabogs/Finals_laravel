<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Town;
use App\Models\Barangay;
use App\Models\Purok;

class LocationSelector extends Component
{
    public $towns;
    public $barangays = [];
    public $puroks = [];

    public $selectedTown = null;
    public $selectedBarangay = null;
    public $selectedPurok = null;

    public function mount()
    {
        $this->towns = Town::orderBy('name')->get();
    }

    public function updatedSelectedTown($value)
    {
        $this->barangays = Barangay::where('town_id', $value)->orderBy('name')->get();
        $this->selectedBarangay = null;
        $this->puroks = [];
    }

    public function updatedSelectedBarangay($value)
    {
        $this->puroks = Purok::where('barangay_id', $value)->orderBy('name')->get();
        $this->selectedPurok = null;
    }

    public function render()
    {
        return view('livewire.location-selector');
    }
}
