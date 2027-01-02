@extends('admin.layout')
@section('title','Inquiries')
@section('content')
<h1>Contact inquiries</h1>
<form method="GET" style="display:flex;gap:8px;margin:16px 0"><input name="search" value="{{ request('search') }}" placeholder="Search" style="padding:10px"><select name="status" style="padding:10px"><option value="">All</option><option value="read" {{ request('status')==='read'?'selected':'' }}>Read</option><option value="unread" {{ request('status')==='unread'?'selected':'' }}>Unread</option></select><button class="btn">Filter</button></form>
<div class="panel"><table class="table"><thead><tr><th>Name</th><th>Email</th><th>Subject</th><th>Status</th><th>Actions</th></tr></thead><tbody>@foreach($inquiries as $inquiry)<tr><td>{{ $inquiry->name }}</td><td>{{ $inquiry->email }}</td><td>{{ $inquiry->subject }}</td><td>{{ $inquiry->is_read?'Read':'Unread' }}</td><td><a href="{{ route('admin.contacts.show',$inquiry) }}">View</a></td></tr>@endforeach</tbody></table></div><div style="margin-top:16px">{{ $inquiries->links() }}</div>
@endsection
