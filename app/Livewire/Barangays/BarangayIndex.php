<?php

namespace App\Livewire\Barangays;

use App\Models\Barangay;
use App\Models\Town;
use Livewire\Component;
use Livewire\WithPagination;

class BarangayIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $showCreateModal = false;
    public $name = '';
    public $town_id = '';
    public $towns = [];
    public $editingId = null;

    public function mount()
    {
        $this->towns = Town::orderBy('name')->get();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function openCreateModal()
    {
        $this->reset(['name', 'town_id', 'editingId']);
        $this->showCreateModal = true;
    }

    public function closeModal()
    {
        $this->showCreateModal = false;
    }

    public function save()
    {
        $validated = $this->validate([
            'town_id' => 'required',
            'name' => 'required',
        ]);

        if ($this->editingId) {
            $barangay = Barangay::find($this->editingId);
            $barangay->update(['town_id' => $this->town_id, 'name' => $this->name]);
            $this->dispatch('notify', message: 'Barangay updated successfully.');
        } else {
            Barangay::create(['town_id' => $this->town_id, 'name' => $this->name]);
            $this->dispatch('notify', message: 'Barangay added successfully.');
        }

        $this->closeModal();
        $this->resetPage();
    }

    public function edit(Barangay $barangay)
    {
        $this->editingId = $barangay->id;
        $this->name = $barangay->name;
        $this->town_id = $barangay->town_id;
        $this->showCreateModal = true;
    }

    public function delete(Barangay $barangay)
    {
        $barangay->delete();
        $this->dispatch('notify', message: 'Barangay deleted successfully.');
    }

    public function render()
    {
        $barangays = Barangay::with('town')
            ->where('name', 'like', '%' . $this->search . '%')
            ->paginate(10);

        return view('livewire.barangays.barangay-index', compact('barangays'));
    }
}
