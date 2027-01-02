@extends('admin.layout')
@section('title','Dashboard')
@section('content')
<div class="cards">
@foreach(['countries'=>'Countries','numbers'=>'Phone numbers','active_numbers'=>'Active numbers','inactive_numbers'=>'Inactive numbers','messages'=>'Messages','articles'=>'Articles','pages'=>'Pages'] as $key=>$label)<div class="card"><div class="label">{{ $label }}</div><div class="stat">{{ $stats[$key] }}</div></div>@endforeach
</div>
<div class="panel"><h2>Recent activity</h2>@if($recentMessages->isEmpty())<div class="empty">No messages generated yet.</div>@else<table class="table"><thead><tr><th>Sender</th><th>Number</th><th>Country</th><th>Received</th></tr></thead><tbody>@foreach($recentMessages as $message)<tr><td>{{ $message->sender }}</td><td>{{ $message->phoneNumber->phone_number }}</td><td>{{ $message->phoneNumber->country->name }}</td><td>{{ $message->received_at->diffForHumans() }}</td></tr>@endforeach</tbody></table>@endif</div>
@endsection
