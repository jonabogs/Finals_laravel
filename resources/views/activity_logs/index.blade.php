@extends('layouts.app') @section('content')
<div class="bg-white p-6 rounded shadow"><h1 class="text-2xl mb-4">Activity Logs</h1>
<table class="w-full"><thead><tr><th>User</th><th>Action</th><th>Details</th><th>Date</th></tr></thead><tbody>@foreach($logs as $l)<tr class="border-t"><td class="p-2">{{ $l->user->name }}</td><td class="p-2">{{ $l->action }}</td><td class="p-2">{{ Str::limit($l->details,80) }}</td><td class="p-2">{{ $l->created_at }}</td></tr>@endforeach</tbody></table><div class="mt-4">{{ $logs->links() }}</div></div>
@endsection
