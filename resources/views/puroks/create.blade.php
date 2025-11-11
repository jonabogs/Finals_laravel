@extends('layouts.app') @section('content')
<div class="bg-white p-6 rounded shadow"><h1 class="text-xl mb-4">Add Purok</h1>
<form method="POST" action="{{ route('puroks.store') }}">@csrf
<label>Barangay</label><select name="barangay_id" class="border p-2 w-full mb-4">@foreach($barangays as $b)<option value="{{ $b->id }}">{{ $b->name }} ({{ $b->town->name }})</option>@endforeach</select>
<label>Purok Name</label><input name="name" class="border p-2 w-full" required>
<div class="mt-4"><button class="px-4 py-2 bg-blue-600 text-white rounded">Save</button></div></form></div>
@endsection
