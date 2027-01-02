@extends('admin.layout')
@section('title',$country->exists?'Edit country':'Create country')
@section('content')
<h1>{{ $country->exists ? 'Edit country' : 'Create country' }}</h1>
<form method="POST" action="{{ $country->exists ? route('admin.countries.update',$country) : route('admin.countries.store') }}" class="card" style="max-width:720px">@csrf @if($country->exists) @method('PUT') @endif
<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
<label>Name<br><input name="name" value="{{ old('name',$country->name) }}" required></label>
<label>ISO code<br><input name="iso_code" value="{{ old('iso_code',$country->iso_code) }}" maxlength="2" required></label>
<label>Dialing code<br><input name="dialing_code" value="{{ old('dialing_code',$country->dialing_code) }}" required></label>
<label>Flag / emoji<br><input name="flag" value="{{ old('flag',$country->flag) }}" required></label>
<label>Display order<br><input type="number" name="display_order" value="{{ old('display_order',$country->display_order) }}" min="0" required></label>
<label style="display:flex;gap:8px;align-items:center"><input type="checkbox" name="is_active" value="1" {{ old('is_active',$country->is_active) ? 'checked' : '' }}> Active</label>
</div><label style="display:block;margin-top:16px">Description<br><textarea name="description" rows="4" style="width:100%">{{ old('description',$country->description) }}</textarea></label>
@if($errors->any())<div style="color:#b42318;margin-top:12px">{{ $errors->first() }}</div>@endif
<button class="btn" style="margin-top:18px">Save country</button></form>
@endsection
