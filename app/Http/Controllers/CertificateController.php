<?php
namespace App\Http\Controllers;
use App\Models\Certificate;
use App\Models\Resident;
use App\Models\PrintTemplate;
use Illuminate\Http\Request;
use App\Models\ActivityLog;
class CertificateController extends Controller {
    public function index(){ $certs = Certificate::with('resident')->paginate(10); return view('certificates.index', compact('certs')); }
    public function create(){ $residents = Resident::orderBy('last_name')->get(); $templates = PrintTemplate::all(); return view('certificates.create', compact('residents','templates')); }
    public function store(Request $r){
        $r->validate(['resident_id'=>'required','type'=>'required']);
        $cert = Certificate::create([
            'resident_id'=>$r->resident_id,
            'type'=>$r->type,
            'purpose'=>$r->purpose,
            'issued_by_user_id'=>auth()->id(),
            'issued_date'=>now()
        ]);
        ActivityLog::create(['user_id'=>auth()->id(),'resident_id'=>$cert->resident_id,'action'=>'issued_certificate','details'=>'Type: '.$cert->type]);
        return redirect()->route('certificates.index')->with('success','Certificate issued.');
    }
}
