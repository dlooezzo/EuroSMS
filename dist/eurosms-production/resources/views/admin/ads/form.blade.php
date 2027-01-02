@extends('admin.layout')
@section('title','Ad placement')
@section('content')
<h1>{{ $placement->exists?'Edit placement':'Create placement' }}</h1>
<form method="POST" action="{{ $placement->exists?route('admin.ads.update',$placement):route('admin.ads.store') }}" class="card">@csrf @if($placement->exists) @method('PUT') @endif
<label>Name<br><input name="name" value="{{ old('name',$placement->name) }}" required></label><label style="display:block;margin-top:12px">Location<br><input name="location" value="{{ old('location',$placement->location) }}" required></label>
<label style="display:block;margin-top:12px">Custom HTML / ad code<br><textarea name="code" rows="8" style="width:100%">{{ old('code',$placement->code) }}</textarea></label>
<label style="display:block;margin-top:12px"><input type="checkbox" name="is_enabled" value="1" {{ old('is_enabled',$placement->is_enabled)?'checked':'' }}> Enabled</label>
<label style="display:block;margin-top:12px"><input type="checkbox" name="desktop" value="1" {{ old('desktop',$placement->desktop)?'checked':'' }}> Desktop</label>
<label style="display:block;margin-top:12px"><input type="checkbox" name="mobile" value="1" {{ old('mobile',$placement->mobile)?'checked':'' }}> Mobile</label>
<button class="btn" style="margin-top:16px">Save placement</button></form>
@endsection
