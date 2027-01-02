@extends('admin.layout')
@section('title','Activity')
@section('content')
<h1>Activity history</h1>
<form method="GET" style="display:flex;gap:8px;margin:16px 0"><input name="search" value="{{ request('search') }}" placeholder="Search action" style="padding:10px"><input name="module" value="{{ request('module') }}" placeholder="Module" style="padding:10px"><input name="action" value="{{ request('action') }}" placeholder="Action" style="padding:10px"><button class="btn">Filter</button></form>
<div class="panel"><table class="table"><thead><tr><th>Administrator</th><th>Action</th><th>Module</th><th>Record</th><th>Time</th></tr></thead><tbody>@foreach($logs as $log)<tr><td>{{ $log->user?->email ?? 'System' }}</td><td>{{ $log->action }}</td><td>{{ $log->subject_type }}</td><td>{{ $log->subject_id }}</td><td>{{ $log->created_at->format('Y-m-d H:i') }}</td></tr>@endforeach</tbody></table></div><div style="margin-top:16px">{{ $logs->links() }}</div>
@endsection
