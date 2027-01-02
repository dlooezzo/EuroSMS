@extends('admin.layout')
@section('title','FAQ')
@section('content')
<h1>{{ $faq->exists?'Edit FAQ':'Create FAQ' }}</h1>
<form method="POST" action="{{ $faq->exists?route('admin.faqs.update',$faq):route('admin.faqs.store') }}" class="card">@csrf @if($faq->exists) @method('PUT') @endif
<label>Question<br><input name="question" value="{{ old('question',$faq->question) }}" required></label><label style="display:block;margin-top:12px">Answer<br><textarea name="answer" rows="5" style="width:100%" required>{{ old('answer',$faq->answer) }}</textarea></label>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:12px"><label>Category<br><input name="category" value="{{ old('category',$faq->category) }}" required></label><label>Display order<br><input type="number" name="display_order" value="{{ old('display_order',$faq->display_order) }}" min="0" required></label></div>
<label style="display:block;margin-top:12px"><input type="checkbox" name="is_active" value="1" {{ old('is_active',$faq->is_active)?'checked':'' }}> Active</label>
@if($errors->any())<div style="color:#b42318">{{ $errors->first() }}</div>@endif<button class="btn" style="margin-top:16px">Save FAQ</button></form>
@endsection
