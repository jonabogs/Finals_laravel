<?php
namespace App\Http\Controllers;
use App\Models\Purok;
use App\Models\Barangay;
use Illuminate\Http\Request;
class PurokController extends Controller {
    public function index(){ $puroks = Purok::with('barangay.town')->paginate(10); return view('puroks.index', compact('puroks')); }
    public function create(){ $barangays = Barangay::with('town')->get(); return view('puroks.create', compact('barangays')); }
    public function store(Request $r){ $r->validate(['barangay_id'=>'required','name'=>'required']); Purok::create($r->only('barangay_id','name')); return redirect()->route('puroks.index')->with('success','Purok added.'); }
    public function edit(Purok $purok){ $barangays = Barangay::with('town')->get(); return view('puroks.edit', compact('purok','barangays')); }
    public function update(Request $r, Purok $purok){ $r->validate(['barangay_id'=>'required','name'=>'required']); $purok->update($r->only('barangay_id','name')); return redirect()->route('puroks.index')->with('success','Purok updated.'); }
}
