@extends('admin.layout')
@section('title','Inquiry')
@section('content')
<h1>{{ $inquiry->subject }}</h1>
<div class="card"><p><strong>From:</strong> {{ $inquiry->name }} ({{ $inquiry->email }})</p><p><strong>Received:</strong> {{ $inquiry->created_at->format('Y-m-d H:i') }}</p><p style="white-space:pre-wrap">{{ $inquiry->message }}</p></div>
<form method="POST" action="{{ route('admin.contacts.update',$inquiry) }}" style="margin-top:16px">@csrf @method('PUT')<input type="hidden" name="is_read" value="{{ $inquiry->is_read?0:1 }}"><button class="btn">Mark {{ $inquiry->is_read?'unread':'read' }}</button></form>
<form method="POST" action="{{ route('admin.contacts.destroy',$inquiry) }}" style="margin-top:12px" onsubmit="return confirm('Delete this inquiry?')">@csrf @method('DELETE')<button class="logout">Delete inquiry</button></form>
@endsection
