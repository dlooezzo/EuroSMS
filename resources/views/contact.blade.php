@extends('layout')
@section('title','Contact - GearSMS')
@section('content')
<div class="page-head"><div class="container"><div class="eyebrow">Get in touch</div><h1>Contact us</h1><p>Send a message to the GearSMS team.</p></div></div>
<section><div class="container" style="max-width:720px">
@if(session('success'))<div class="card" style="color:#067647;margin-bottom:16px">{{ session('success') }}</div>@endif
<form method="POST" action="{{ route('contact.submit') }}" class="card">@csrf
<div style="display:none" aria-hidden="true"><label>Website<input name="website" tabindex="-1"></label></div>
<label>Name<br><input name="name" value="{{ old('name') }}" required style="width:100%;padding:12px"></label>
<label style="display:block;margin-top:16px">Email<br><input type="email" name="email" value="{{ old('email') }}" required style="width:100%;padding:12px"></label>
<label style="display:block;margin-top:16px">Subject<br><input name="subject" value="{{ old('subject') }}" required style="width:100%;padding:12px"></label>
<label style="display:block;margin-top:16px">Message<br><textarea name="message" rows="7" required style="width:100%;padding:12px">{{ old('message') }}</textarea></label>
@if($errors->any())<div style="color:#b42318;margin-top:12px">{{ $errors->first() }}</div>@endif
<button class="button primary" style="margin-top:16px">Send message</button></form></div></section>
@endsection
