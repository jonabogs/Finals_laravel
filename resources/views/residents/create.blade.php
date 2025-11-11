@extends('layouts.app') @section('content')
<div class="bg-white p-6 rounded shadow">
    <h1 class="text-xl mb-4">Add Resident</h1>
    <form method="POST" action="{{ route('residents.store') }}">@csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <input name="first_name" placeholder="First" class="border p-2" required><input name="middle_name"
                placeholder="Middle" class="border p-2">
            <input name="last_name" placeholder="Last" class="border p-2" required><input name="birth_date" type="date"
                class="border p-2" required>
            <select name="gender" class="border p-2">
                <option>Male</option>
                <option>Female</option>
                <option>Other</option>
            </select>
            <select name="civil_status" class="border p-2">
                <option>Single</option>
                <option>Married</option>
                <option>Widowed</option>
            </select>
            <input name="contact_number" placeholder="Contact" class="border p-2"><input name="email"
                placeholder="Email" class="border p-2">
        </div>
        <div class="mt-4">@livewire('location-selector')</div>
        <div class="mt-4"><button class="px-4 py-2 bg-blue-600 text-white rounded">Save Resident</button></div>
    </form>
</div>
@endsection