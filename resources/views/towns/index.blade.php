@extends('layouts.app')
@section('content')
<div class="bg-white p-6 rounded shadow">
  <div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">Towns</h1>
    <a href="{{ route('towns.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">Add</a>
  </div>
  <table class="w-full">
    <thead><tr><th class="p-2">Name</th><th class="p-2">Actions</th></tr></thead>
    <tbody>@foreach($towns as $t)<tr class="border-t"><td class="p-2">{{ $t->name }}</td><td class="p-2"><a href="{{ route('towns.edit',$t) }}" class="text-blue-600">Edit</a></td></tr>@endforeach</tbody>
  </table>
  <div class="mt-4">{{ $towns->links() }}</div>
</div>
@endsection
