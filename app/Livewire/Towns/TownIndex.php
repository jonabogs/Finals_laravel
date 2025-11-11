<?php

namespace App\Livewire\Towns;

use App\Models\Town;
use Livewire\Component;
use Livewire\WithPagination;

class TownIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $showCreateModal = false;
    public $name = '';
    public $editingId = null;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function openCreateModal()
    {
        $this->reset(['name', 'editingId']);
        $this->showCreateModal = true;
    }

    public function closeModal()
    {
        $this->showCreateModal = false;
    }

    public function save()
    {
        $validated = $this->validate([
            'name' => 'required',
        ]);

        if ($this->editingId) {
            $town = Town::find($this->editingId);
            $town->update(['name' => $this->name]);
            $this->dispatch('notify', message: 'Town updated successfully.');
        } else {
            Town::create(['name' => $this->name]);
            $this->dispatch('notify', message: 'Town added successfully.');
        }

        $this->closeModal();
        $this->resetPage();
    }

    public function edit(Town $town)
    {
        $this->editingId = $town->id;
        $this->name = $town->name;
        $this->showCreateModal = true;
    }

    public function delete(Town $town)
    {
        $town->delete();
        $this->dispatch('notify', message: 'Town deleted successfully.');
    }

    public function render()
    {
        $towns = Town::where('name', 'like', '%' . $this->search . '%')
            ->paginate(10);

        return view('livewire.towns.town-index', compact('towns'));
    }
}
