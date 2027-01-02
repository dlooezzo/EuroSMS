@extends('admin.layout')
@section('title',$message->exists?'Edit message':'Create message')
@section('content')
<h1>{{ $message->exists?'Edit message':'Create demonstration message' }}</h1>
<form method="POST" action="{{ $message->exists?route('admin.messages.update',$message):route('admin.messages.store') }}" class="card" style="max-width:720px">@csrf @if($message->exists) @method('PUT') @endif
<label>Phone number<br><select name="phone_number_id" required style="width:100%;padding:10px">@foreach($numbers as $number)<option value="{{ $number->id }}" {{ old('phone_number_id',$message->phone_number_id)==$number->id?'selected':'' }}>{{ $number->phone_number }} · {{ $number->country->name }}</option>@endforeach</select></label>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:16px"><label>Sender<br><input name="sender" value="{{ old('sender',$message->sender) }}" required></label><label>Verification code<br><input name="verification_code" value="{{ old('verification_code',$message->verification_code) }}" pattern="[0-9]{6}" maxlength="6"></label></div>
<label style="display:block;margin-top:16px">Message body<br><textarea name="body" rows="5" style="width:100%" required>{{ old('body',$message->body) }}</textarea></label>
<div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;margin-top:16px"><label>Status<br><select name="status" style="width:100%;padding:10px">@foreach(['delivered','pending','expired'] as $status)<option value="{{ $status }}" {{ old('status',$message->status)=='delivered'?'selected':'' }}>{{ ucfirst($status) }}</option>@endforeach</select></label><label>Received at<br><input type="datetime-local" name="received_at" value="{{ old('received_at',($message->received_at?->format('Y-m-d\TH:i') ?? now()->format('Y-m-d\TH:i'))) }}" required></label><label>Expires at<br><input type="datetime-local" name="expires_at" value="{{ old('expires_at',$message->expires_at?->format('Y-m-d\TH:i')) }}"></label></div>
@if($errors->any())<div style="color:#b42318;margin-top:12px">{{ $errors->first() }}</div>@endif
<button class="btn" style="margin-top:18px">Save message</button></form>
@endsection
