@extends('layouts.app') @section('content')
<div class="bg-white p-6 rounded shadow">
<div class="flex justify-between mb-4"><h1 class="text-2xl">Puroks</h1><a href="{{ route('puroks.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">Add</a></div>
<table class="w-full"><thead><tr><th>Purok</th><th>Barangay</th><th>Town</th><th>Actions</th></tr></thead><tbody>@foreach($puroks as $p)<tr class="border-t"><td class="p-2">{{ $p->name }}</td><td class="p-2">{{ $p->barangay->name }}</td><td class="p-2">{{ $p->barangay->town->name }}</td><td class="p-2"><a href="{{ route('puroks.edit',$p) }}" class="text-blue-600">Edit</a></td></tr>@endforeach</tbody></table>
<div class="mt-4">{{ $puroks->links() }}</div>
</div>
@endsection
