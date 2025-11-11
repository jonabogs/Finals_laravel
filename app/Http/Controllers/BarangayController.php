<?php
namespace App\Http\Controllers;
use App\Models\Barangay;
use App\Models\Town;
use Illuminate\Http\Request;
class BarangayController extends Controller {
    public function index(){ $barangays = Barangay::with('town')->paginate(10); return view('barangays.index', compact('barangays')); }
    public function create(){ $towns = Town::orderBy('name')->get(); return view('barangays.create', compact('towns')); }
    public function store(Request $r){ $r->validate(['town_id'=>'required','name'=>'required']); Barangay::create($r->only('town_id','name')); return redirect()->route('barangays.index')->with('success','Barangay added.'); }
    public function edit(Barangay $barangay){ $towns = Town::orderBy('name')->get(); return view('barangays.edit', compact('barangay','towns')); }
    public function update(Request $r, Barangay $barangay){ $r->validate(['town_id'=>'required','name'=>'required']); $barangay->update($r->only('town_id','name')); return redirect()->route('barangays.index')->with('success','Barangay updated.'); }
}
