@extends('admin.layout')
@section('title','Message templates')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px"><h1>Message templates</h1><a class="btn" href="{{ route('admin.templates.create') }}">Add template</a></div>
@if(session('success'))<div class="card" style="margin-bottom:16px;color:#067647">{{ session('success') }}</div>@endif
<div class="panel"><table class="table"><thead><tr><th>Name</th><th>Sender</th><th>Scope</th><th>Status</th><th>Actions</th></tr></thead><tbody>@forelse($templates as $template)<tr><td>{{ $template->name }}</td><td>{{ $template->sender }}</td><td>{{ $template->phoneNumber?->phone_number ?? ($template->country?->name ?? 'Global') }}</td><td>{{ $template->is_active?'Active':'Inactive' }}</td><td><a href="{{ route('admin.templates.edit',$template) }}">Edit</a> <form method="POST" action="{{ route('admin.templates.destroy',$template) }}" style="display:inline">@csrf @method('DELETE')<button class="logout">Delete</button></form></td></tr>@empty<tr><td colspan="5" class="empty">No templates found.</td></tr>@endforelse</tbody></table></div><div style="margin-top:16px">{{ $templates->links() }}</div>
@endsection
