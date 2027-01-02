@extends('admin.layout')
@section('title','Page')
@section('content')
<h1>{{ $page->exists?'Edit page':'Create page' }}</h1>
<form method="POST" action="{{ $page->exists?route('admin.pages.update',$page):route('admin.pages.store') }}" class="card">@csrf @if($page->exists) @method('PUT') @endif
<label>Title<br><input name="title" value="{{ old('title',$page->title) }}" required></label><label style="display:block;margin-top:12px">Slug<br><input name="slug" value="{{ old('slug',$page->slug) }}"></label>
<label style="display:block;margin-top:12px">Content<br><textarea name="content" rows="12" style="width:100%" required>{{ old('content',$page->content) }}</textarea></label>
<label style="display:block;margin-top:12px">Meta description<br><textarea name="meta_description" style="width:100%">{{ old('meta_description',$page->meta_description) }}</textarea></label>
<label style="display:block;margin-top:12px"><input type="checkbox" name="is_published" value="1" {{ old('is_published',$page->is_published)?'checked':'' }}> Published</label>
<label style="display:block;margin-top:12px"><input type="checkbox" name="show_in_navigation" value="1" {{ old('show_in_navigation',$page->show_in_navigation)?'checked':'' }}> Show in navigation</label>
@if($errors->any())<div style="color:#b42318">{{ $errors->first() }}</div>@endif<button class="btn" style="margin-top:16px">Save page</button></form>
@endsection
