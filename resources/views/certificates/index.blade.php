@extends('layouts.app') @section('content')
<div class="flex justify-between mb-4"><h1 class="text-2xl">Certificates</h1><a href="{{ route('certificates.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">Issue</a></div>
<table class="w-full bg-white rounded shadow"><thead class="bg-gray-100"><tr><th>Resident</th><th>Type</th><th>Issued By</th><th>Date</th></tr></thead><tbody>@foreach($certs as $c)<tr class="border-t"><td class="p-2">{{ $c->resident->last_name }}, {{ $c->resident->first_name }}</td><td class="p-2">{{ $c->type }}</td><td class="p-2">{{ $c->issuer->name ?? '-' }}</td><td class="p-2">{{ $c->issued_date }}</td></tr>@endforeach</tbody></table><div class="mt-4">{{ $certs->links() }}</div>
@endsection
