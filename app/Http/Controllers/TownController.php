<?php

namespace App\Http\Controllers;

use App\Models\Town;
use Illuminate\Http\Request;

class TownController extends Controller
{
    public function index()
    {
        $towns = Town::paginate(10);
        return view('towns.index', compact('towns'));
    }
    public function create()
    {
        return view('towns.create');
    }
    public function store(Request $r)
    {
        $r->validate(['name' => 'required']);
        Town::create(['name' => $r->name]);
        return redirect()->route('towns.index')->with('success', 'Town added.');
    }
    public function edit(Town $town)
    {
        return view('towns.edit', compact('town'));
    }
    public function update(Request $r, Town $town)
    {
        $r->validate(['name' => 'required']);
        $town->update(['name' => $r->name]);
        return redirect()->route('towns.index')->with('success', 'Town updated.');
    }
}
