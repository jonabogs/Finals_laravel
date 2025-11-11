@extends('layouts.app') @section('content')
<div class="bg-white p-6 rounded shadow"><h1 class="text-xl mb-4">Edit Resident</h1>
<form method="POST" action="{{ route('residents.update',$resident) }}">@csrf @method('PUT')
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<input name="first_name" value="{{ $resident->first_name }}" class="border p-2" required>
<input name="middle_name" value="{{ $resident->middle_name }}" class="border p-2">
<input name="last_name" value="{{ $resident->last_name }}" class="border p-2" required>
<input name="birth_date" value="{{ $resident->birth_date->format('Y-m-d') }}" type="date" class="border p-2">
<select name="gender" class="border p-2"><option {{ $resident->gender=='Male'?'selected':'' }}>Male</option><option {{ $resident->gender=='Female'?'selected':'' }}>Female</option><option {{ $resident->gender=='Other'?'selected':'' }}>Other</option></select>
<select name="civil_status" class="border p-2"><option {{ $resident->civil_status=='Single'?'selected':'' }}>Single</option><option {{ $resident->civil_status=='Married'?'selected':'' }}>Married</option></select>
<input name="contact_number" value="{{ $resident->contact_number }}" class="border p-2"><input name="email" value="{{ $resident->email }}" class="border p-2">
</div>
<div class="mt-4">@livewire('location-selector')</div>
<div class="mt-4"><button class="px-4 py-2 bg-green-600 text-white rounded">Update Resident</button></div>
</form></div>
@endsection
