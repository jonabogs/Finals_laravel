@extends('layouts.app') @section('content')
<div class="bg-white p-6 rounded shadow">
<h1 class="text-xl mb-4">Add Barangay</h1>
<form method="POST" action="{{ route('barangays.store') }}">@csrf
<label>Town</label>
<select name="town_id" class="border p-2 w-full mb-4" required><option value="">--Select Town--</option>@foreach($towns as $t)<option value="{{ $t->id }}">{{ $t->name }}</option>@endforeach</select>
<label>Barangay Name</label><input name="name" class="border p-2 w-full" required>
<div class="mt-4"><button class="px-4 py-2 bg-blue-600 text-white rounded">Save</button></div>
</form></div>
@endsection
