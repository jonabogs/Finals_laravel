@extends('layouts.app') @section('content')
<div class="bg-white p-6 rounded shadow"><h1 class="text-xl mb-4">Add User</h1>
<form method="POST" action="{{ route('users.store') }}">@csrf
<label>Name</label><input name="name" class="border p-2 w-full" required>
<label>Email</label><input name="email" class="border p-2 w-full" required>
<label>Role</label><select name="role_id" class="border p-2 w-full">@foreach($roles as $role)<option value="{{ $role->id }}">{{ $role->name }}</option>@endforeach</select>
<label>Password</label><input type="password" name="password" class="border p-2 w-full" required>
<div class="mt-4"><button class="px-4 py-2 bg-blue-600 text-white rounded">Save</button></div>
</form></div>
@endsection
