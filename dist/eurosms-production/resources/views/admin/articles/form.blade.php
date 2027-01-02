@extends('admin.layout')
@section('title','Article')
@section('content')
<h1>{{ $article->exists?'Edit article':'Create article' }}</h1>
<form method="POST" action="{{ $article->exists?route('admin.articles.update',$article):route('admin.articles.store') }}" class="card">@csrf @if($article->exists) @method('PUT') @endif
<label>Title<br><input name="title" value="{{ old('title',$article->title) }}" required></label><label style="display:block;margin-top:12px">Slug<br><input name="slug" value="{{ old('slug',$article->slug) }}"></label>
<label style="display:block;margin-top:12px">Category<br><select name="blog_category_id" style="width:100%;padding:10px"><option value="">None</option>@foreach($categories as $category)<option value="{{ $category->id }}" {{ old('blog_category_id',$article->blog_category_id)==$category->id?'selected':'' }}>{{ $category->name }}</option>@endforeach</select></label>
<label style="display:block;margin-top:12px">Content<br><textarea name="content" rows="12" style="width:100%" required>{{ old('content',$article->content) }}</textarea></label>
<label style="display:block;margin-top:12px">Status<br><select name="status" style="padding:10px">@foreach(['draft','published','scheduled'] as $status)<option value="{{ $status }}" {{ old('status',$article->status)==$status?'selected':'' }}>{{ ucfirst($status) }}</option>@endforeach</select></label>
<label style="display:block;margin-top:12px">Published at<br><input type="datetime-local" name="published_at" value="{{ old('published_at',$article->published_at?->format('Y-m-d\TH:i')) }}"></label>
@if($errors->any())<div style="color:#b42318">{{ $errors->first() }}</div>@endif<button class="btn" style="margin-top:16px">Save article</button></form>
@endsection
