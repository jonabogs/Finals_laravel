<?php

namespace App\Livewire\Certificates;

use App\Models\Certificate;
use App\Models\Resident;
use App\Models\PrintTemplate;
use App\Models\ActivityLog;
use Livewire\Component;

class CertificateCreate extends Component
{
    public $resident_id = '';
    public $type = '';
    public $purpose = '';
    public $residents = [];
    public $templates = [];

    public function mount()
    {
        $this->residents = Resident::orderBy('last_name')->get();
        $this->templates = PrintTemplate::all();
    }

    public function save()
    {
        $validated = $this->validate([
            'resident_id' => 'required',
            'type' => 'required',
        ]);

        $cert = Certificate::create([
            'resident_id' => $this->resident_id,
            'type' => $this->type,
            'purpose' => $this->purpose,
            'issued_by_user_id' => auth()->id(),
            'issued_date' => now()
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'resident_id' => $cert->resident_id,
            'action' => 'issued_certificate',
            'details' => 'Type: ' . $cert->type
        ]);

        $this->dispatch('notify', message: 'Certificate issued successfully.');
        return redirect()->route('certificates.index');
    }

    public function render()
    {
        return view('livewire.certificates.certificate-create');
    }
}
