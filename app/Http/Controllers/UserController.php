<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('role')->paginate(10);
        return view('users.index', compact('users'));
    }
    public function create()
    {
        $roles = Role::all();
        return view('users.create', compact('roles'));
    }
    public function store(Request $r)
    {
        $r->validate(['name' => 'required', 'email' => 'required|email|unique:users', 'role_id' => 'required', 'password' => 'required|min:4']);
        User::create(['name' => $r->name, 'email' => $r->email, 'password' => Hash::make($r->password), 'role_id' => $r->role_id]);
        return redirect()->route('users.index')->with('success', 'User created.');
    }
}
