@extends('layouts.app') @section('content')
<div class="bg-white p-6 rounded shadow"><h1 class="text-xl mb-4">Add Town</h1>
<form method="POST" action="{{ route('towns.store') }}">@csrf
<input name="name" class="border p-2 w-full" required>
<div class="mt-4"><button class="px-4 py-2 bg-blue-600 text-white rounded">Save</button></div>
</form></div>
@endsection
