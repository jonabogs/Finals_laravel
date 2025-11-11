@extends('layouts.app') @section('content')
<div class="bg-white p-6 rounded shadow"><h1 class="text-xl mb-4">Edit Town</h1>
<form method="POST" action="{{ route('towns.update', $town) }}">@csrf @method('PUT')
<input name="name" value="{{ $town->name }}" class="border p-2 w-full" required>
<div class="mt-4"><button class="px-4 py-2 bg-green-600 text-white rounded">Update</button></div></form></div>
@endsection
