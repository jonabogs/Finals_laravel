@extends('layouts.app') @section('content')
<div class="bg-white p-6 rounded shadow">
<div class="flex justify-between mb-4"><h1 class="text-2xl">Barangays</h1><a href="{{ route('barangays.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">Add</a></div>
<table class="w-full"><thead><tr><th class="p-2">Barangay</th><th class="p-2">Town</th><th class="p-2">Actions</th></tr></thead><tbody>@foreach($barangays as $b)<tr class="border-t"><td class="p-2">{{ $b->name }}</td><td class="p-2">{{ $b->town->name }}</td><td class="p-2"><a href="{{ route('barangays.edit',$b) }}" class="text-blue-600">Edit</a></td></tr>@endforeach</tbody></table><div class="mt-4">{{ $barangays->links() }}</div></div>
@endsection
