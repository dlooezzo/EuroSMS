@extends('admin.layout')
@section('title','Backups')
@section('content')
<div style="display:flex;justify-content:space-between;margin-bottom:20px"><h1>Database backups</h1><form method="POST" action="{{ route('admin.backups.store') }}">@csrf<button class="btn">Create backup</button></form></div>
@if(session('success'))<div class="card" style="color:#067647;margin-bottom:16px">{{ session('success') }}</div>@endif
@if($errors->any())<div class="card" style="color:#b42318;margin-bottom:16px">{{ $errors->first() }}</div>@endif
<div class="panel"><table class="table"><thead><tr><th>Name</th><th>Size</th><th>Status</th><th>Created</th><th>Actions</th></tr></thead><tbody>@foreach($backups as $backup)<tr><td>{{ $backup->name }}</td><td>{{ number_format($backup->size) }} bytes</td><td>{{ ucfirst($backup->status) }}</td><td>{{ $backup->created_at->format('Y-m-d H:i') }}</td><td><a href="{{ route('admin.backups.download',$backup) }}">Download</a> <form method="POST" action="{{ route('admin.backups.restore',$backup) }}" style="display:inline" onsubmit="return confirm('Restore this backup?')">@csrf<input type="hidden" name="confirmation" value="RESTORE"><button class="logout">Restore</button></form> <form method="POST" action="{{ route('admin.backups.destroy',$backup) }}" style="display:inline" onsubmit="return confirm('Delete backup?')">@csrf @method('DELETE')<button class="logout">Delete</button></form></td></tr>@endforeach</tbody></table></div>
@endsection
