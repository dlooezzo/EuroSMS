@extends('layout')
@section('title',$phoneNumber->phone_number.' Inbox - GearSMS')
@section('content')
<div class="page-head"><div class="container"><div class="eyebrow">{{ $phoneNumber->country->flag }} {{ $phoneNumber->country->name }}</div><h1>{{ $phoneNumber->phone_number }}</h1><p>Public demonstration SMS inbox · <span class="live">● Active</span></p></div></div>
<section><div class="container"><div class="inbox-card"><div class="inbox-top"><div><strong>Messages</strong><div class="muted">Newest first</div></div><button class="button secondary" onclick="navigator.clipboard.writeText('{{ $phoneNumber->phone_number }}')">Copy number</button></div>
@forelse($messages as $message)<div class="inbox-message"><div class="avatar">{{ strtoupper(substr($message->sender,0,1)) }}</div><div><strong>{{ $message->sender }}</strong><div>{{ $message->body }}</div></div><div><time>{{ $message->received_at->diffForHumans() }}</time>@if($message->verification_code)<div class="code" style="margin-top:8px">{{ $message->verification_code }}</div>@endif</div></div>@empty<div class="inbox-message"><div>No messages yet.</div></div>@endforelse
</div><div class="pagination">{{ $messages->links() }}</div></div></section>
@endsection
