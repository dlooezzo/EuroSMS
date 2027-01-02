@extends('admin.layout')
@section('title','Settings')
@section('content')
<h1>Website settings</h1>
@if(session('success'))<div class="card" style="color:#067647;margin-bottom:16px">{{ session('success') }}</div>@endif
<form method="POST" action="{{ route('admin.settings.update') }}" class="card" style="max-width:800px">@csrf @method('PUT')
<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
<label>Website name<br><input name="website_name" value="{{ $settings['website_name'] ?? '' }}"></label>
<label>Contact email<br><input type="email" name="contact_email" value="{{ $settings['contact_email'] ?? '' }}"></label>
<label>Primary color<br><input type="color" name="primary_color" value="{{ $settings['primary_color'] ?? '#2563eb' }}"></label>
<label>Secondary color<br><input type="color" name="secondary_color" value="{{ $settings['secondary_color'] ?? '#09111f' }}"></label>
<label>Minimum interval (seconds)<br><input type="number" name="message_min_interval" value="{{ $settings['message_min_interval'] ?? 5 }}" min="5"></label>
<label>Maximum interval (seconds)<br><input type="number" name="message_max_interval" value="{{ $settings['message_max_interval'] ?? 20 }}" min="5"></label>
<label>Message retention (days)<br><input type="number" name="message_retention_days" value="{{ $settings['message_retention_days'] ?? 10 }}" min="1"></label>
</div>
<label style="display:block;margin-top:16px">Website description<br><textarea name="website_description" style="width:100%">{{ $settings['website_description'] ?? '' }}</textarea></label>
<label style="display:block;margin-top:16px"><input type="checkbox" name="auto_message_generation" value="1" {{ ($settings['auto_message_generation'] ?? false)?'checked':'' }}> Enable automatic message generation</label>
@if($errors->any())<div style="color:#b42318">{{ $errors->first() }}</div>@endif
<button class="btn" style="margin-top:16px">Save settings</button></form>
@endsection
