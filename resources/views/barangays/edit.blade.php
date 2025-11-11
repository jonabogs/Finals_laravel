@extends('layouts.app') @section('content')
<div class="bg-white p-6 rounded shadow">
<h1 class="text-xl mb-4">Edit Barangay</h1>
<form method="POST" action="{{ route('barangays.update',$barangay) }}">@csrf @method('PUT')
<label>Town</label>
<select name="town_id" class="border p-2 w-full mb-4">@foreach($towns as $t)<option value="{{ $t->id }}" {{ $barangay->town_id==$t->id?'selected':'' }}>{{ $t->name }}</option>@endforeach</select>
<label>Barangay Name</label><input name="name" value="{{ $barangay->name }}" class="border p-2 w-full" required>
<div class="mt-4"><button class="px-4 py-2 bg-green-600 text-white rounded">Update</button></div>
</form></div>
@endsection
