@extends('layouts.app') @section('content')
<div class="flex justify-between mb-4"><h1 class="text-2xl">Users</h1><a href="{{ route('users.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">Add User</a></div>
<table class="w-full bg-white rounded shadow"><thead class="bg-gray-100"><tr><th>Name</th><th>Email</th><th>Role</th></tr></thead><tbody>@foreach($users as $u)<tr class="border-t"><td class="p-2">{{ $u->name }}</td><td class="p-2">{{ $u->email }}</td><td class="p-2">{{ $u->role->name ?? '-' }}</td></tr>@endforeach</tbody></table><div class="mt-4">{{ $users->links() }}</div>
@endsection
