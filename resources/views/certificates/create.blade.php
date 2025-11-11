@extends('layouts.app') @section('content')
<div class="bg-white p-6 rounded shadow"><h1 class="text-xl mb-4">Issue Certificate</h1>
<form method="POST" action="{{ route('certificates.store') }}">@csrf
<label>Resident</label><select name="resident_id" class="border p-2 w-full">@foreach($residents as $r)<option value="{{ $r->id }}">{{ $r->last_name }}, {{ $r->first_name }}</option>@endforeach</select>
<label class="mt-2">Type</label><input name="type" class="border p-2 w-full" required>
<label class="mt-2">Purpose</label><input name="purpose" class="border p-2 w-full">
<div class="mt-4"><button class="px-4 py-2 bg-blue-600 text-white rounded">Issue</button></div>
</form></div>
@endsection
