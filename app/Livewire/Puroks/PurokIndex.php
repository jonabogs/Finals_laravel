<?php

namespace App\Livewire\Puroks;

use App\Models\Purok;
use App\Models\Barangay;
use Livewire\Component;
use Livewire\WithPagination;

class PurokIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $showCreateModal = false;
    public $name = '';
    public $barangay_id = '';
    public $barangays = [];
    public $editingId = null;

    public function mount()
    {
        $this->barangays = Barangay::with('town')->get();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function openCreateModal()
    {
        $this->reset(['name', 'barangay_id', 'editingId']);
        $this->showCreateModal = true;
    }

    public function closeModal()
    {
        $this->showCreateModal = false;
    }

    public function save()
    {
        $validated = $this->validate([
            'barangay_id' => 'required',
            'name' => 'required',
        ]);

        if ($this->editingId) {
            $purok = Purok::find($this->editingId);
            $purok->update(['barangay_id' => $this->barangay_id, 'name' => $this->name]);
            $this->dispatch('notify', message: 'Purok updated successfully.');
        } else {
            Purok::create(['barangay_id' => $this->barangay_id, 'name' => $this->name]);
            $this->dispatch('notify', message: 'Purok added successfully.');
        }

        $this->closeModal();
        $this->resetPage();
    }

    public function edit(Purok $purok)
    {
        $this->editingId = $purok->id;
        $this->name = $purok->name;
        $this->barangay_id = $purok->barangay_id;
        $this->showCreateModal = true;
    }

    public function delete(Purok $purok)
    {
        $purok->delete();
        $this->dispatch('notify', message: 'Purok deleted successfully.');
    }

    public function render()
    {
        $puroks = Purok::with('barangay.town')
            ->where('name', 'like', '%' . $this->search . '%')
            ->paginate(10);

        return view('livewire.puroks.purok-index', compact('puroks'));
    }
}
