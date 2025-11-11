<?php

namespace App\Livewire\Certificates;

use App\Models\Certificate;
use App\Models\ActivityLog;
use Livewire\Component;
use Livewire\WithPagination;

class CertificateIndex extends Component
{
    use WithPagination;

    public $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $certs = Certificate::with('resident')
            ->whereHas('resident', function ($query) {
                $query->where('first_name', 'like', '%' . $this->search . '%')
                    ->orWhere('last_name', 'like', '%' . $this->search . '%');
            })
            ->paginate(10);

        return view('livewire.certificates.certificate-index', compact('certs'));
    }
}
