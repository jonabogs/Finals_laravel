<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use Illuminate\Http\Request;
use App\Models\ActivityLog;

class ResidentController extends Controller
{
    public function index()
    {
        $residents = Resident::with('purok.barangay.town')->paginate(10);
        return view('residents.index', compact('residents'));
    }
    public function create()
    {
        return view('residents.create');
    }
    public function store(Request $r)
    {
        $r->validate(['first_name' => 'required', 'last_name' => 'required', 'birth_date' => 'required|date', 'gender' => 'required', 'civil_status' => 'required', 'purok_id' => 'required|exists:puroks,id']);
        $data = $r->only(['first_name', 'middle_name', 'last_name', 'birth_date', 'gender', 'civil_status', 'contact_number', 'email', 'purok_id']);
        $res = Resident::create($data);
        ActivityLog::create(['user_id' => auth()->id(), 'resident_id' => $res->id, 'action' => 'created', 'details' => 'Resident created']);
        return redirect()->route('residents.index')->with('success', 'Resident added.');
    }
    public function edit(Resident $resident)
    {
        return view('residents.edit', compact('resident'));
    }
    public function update(Request $r, Resident $resident)
    {
        $r->validate(['first_name' => 'required', 'last_name' => 'required', 'birth_date' => 'required|date', 'gender' => 'required', 'civil_status' => 'required', 'purok_id' => 'required|exists:puroks,id']);
        $old = $resident->toArray();
        $resident->update($r->only(['first_name', 'middle_name', 'last_name', 'birth_date', 'gender', 'civil_status', 'contact_number', 'email', 'purok_id']));
        ActivityLog::create(['user_id' => auth()->id(), 'resident_id' => $resident->id, 'action' => 'updated', 'details' => json_encode(['before' => $old, 'after' => $resident->toArray()])]);
        return redirect()->route('residents.index')->with('success', 'Resident updated.');
    }
    public function archive(Resident $resident)
    {
        $resident->archived = true;
        $resident->save();
        ActivityLog::create(['user_id' => auth()->id(), 'resident_id' => $resident->id, 'action' => 'archived', 'details' => 'Resident archived']);
        return redirect()->route('residents.index')->with('success', 'Resident archived.');
    }
}
