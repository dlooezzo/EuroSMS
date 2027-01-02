@extends('admin.layout')
@section('title','Articles')
@section('content')
<div style="display:flex;justify-content:space-between;margin-bottom:20px"><h1>Blog articles</h1><a class="btn" href="{{ route('admin.articles.create') }}">Create article</a></div>
<div class="panel"><table class="table"><thead><tr><th>Title</th><th>Category</th><th>Status</th><th>Actions</th></tr></thead><tbody>@foreach($articles as $article)<tr><td>{{ $article->title }}</td><td>{{ $article->category?->name }}</td><td>{{ ucfirst($article->status) }}</td><td><a href="{{ route('admin.articles.edit',$article) }}">Edit</a></td></tr>@endforeach</tbody></table></div>
@endsection
