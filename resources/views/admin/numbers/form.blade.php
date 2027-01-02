@extends('admin.layout')
@section('title',$number->exists?'Edit number':'Create number')
@section('content')
<h1>{{ $number->exists?'Edit number':'Create number' }}</h1>
<form method="POST" action="{{ $number->exists?route('admin.numbers.update',$number):route('admin.numbers.store') }}" class="card" style="max-width:720px">@csrf @if($number->exists) @method('PUT') @endif
<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
<label>Country<br><select name="country_id" required style="width:100%;padding:10px">@foreach($countries as $country)<option value="{{ $country->id }}" {{ old('country_id',$number->country_id)==$country->id?'selected':'' }}>{{ $country->name }}</option>@endforeach</select></label>
<label>Phone number<br><input name="phone_number" value="{{ old('phone_number',$number->phone_number) }}" required></label>
<label>Status<br><select name="status" required style="width:100%;padding:10px">@foreach(['active','inactive','maintenance','hidden'] as $status)<option value="{{ $status }}" {{ old('status',$number->status)==$status?'selected':'' }}>{{ ucfirst($status) }}</option>@endforeach</select></label>
<label>Display order<br><input type="number" name="display_order" value="{{ old('display_order',$number->display_order) }}" min="0" required></label>
</div><label style="display:flex;gap:8px;align-items:center;margin-top:16px"><input type="checkbox" name="is_featured" value="1" {{ old('is_featured',$number->is_featured)?'checked':'' }}> Featured number</label>
@if($errors->any())<div style="color:#b42318;margin-top:12px">{{ $errors->first() }}</div>@endif
<button class="btn" style="margin-top:18px">Save number</button></form>
@endsection
