@extends('admin.layout')
@section('title',$template->exists?'Edit template':'Create template')
@section('content')
<h1>{{ $template->exists?'Edit template':'Create template' }}</h1>
<form method="POST" action="{{ $template->exists?route('admin.templates.update',$template):route('admin.templates.store') }}" class="card" style="max-width:720px">@csrf @if($template->exists) @method('PUT') @endif
<label>Name<br><input name="name" value="{{ old('name',$template->name) }}" required></label>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:16px"><label>Sender<br><input name="sender" value="{{ old('sender',$template->sender) }}" required></label><label>Country scope<br><select name="country_id" style="width:100%;padding:10px"><option value="">Global</option>@foreach($countries as $country)<option value="{{ $country->id }}" {{ old('country_id',$template->country_id)==$country->id?'selected':'' }}>{{ $country->name }}</option>@endforeach</select></label></div>
<label style="display:block;margin-top:16px">Number scope<br><select name="phone_number_id" style="width:100%;padding:10px"><option value="">Any number</option>@foreach($numbers as $number)<option value="{{ $number->id }}" {{ old('phone_number_id',$template->phone_number_id)==$number->id?'selected':'' }}>{{ $number->phone_number }} · {{ $number->country->name }}</option>@endforeach</select></label>
<label style="display:block;margin-top:16px">Message body<br><textarea name="body" rows="5" style="width:100%" required>{{ old('body',$template->body) }}</textarea></label>
<label style="display:flex;gap:8px;margin-top:16px"><input type="checkbox" name="is_active" value="1" {{ old('is_active',$template->is_active)?'checked':'' }}> Active</label>
@if($errors->any())<div style="color:#b42318;margin-top:12px">{{ $errors->first() }}</div>@endif
<button class="btn" style="margin-top:18px">Save template</button></form>
@endsection
