@extends('admin.layout')
@section('title','Categories')
@section('content')
<div style="display:flex;justify-content:space-between;margin-bottom:20px"><h1>Blog categories</h1><a class="btn" href="{{ route('admin.categories.create') }}">Create category</a></div>
<form method="GET" style="margin-bottom:16px"><input name="search" value="{{ request('search') }}" placeholder="Search" style="padding:10px"></form>
<div class="panel"><table class="table"><thead><tr><th>Name</th><th>Slug</th><th>Actions</th></tr></thead><tbody>@foreach($categories as $category)<tr><td>{{ $category->name }}</td><td>{{ $category->slug }}</td><td><a href="{{ route('admin.categories.edit',$category) }}">Edit</a></td></tr>@endforeach</tbody></table></div>
@endsection
